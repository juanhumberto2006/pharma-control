<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\InventoryMovement;
use App\Models\ActivityLog;
use App\Models\Alert;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SaleService
{
    public function __construct(
        private InventoryService $inventoryService
    ) {}

    public function procesarVenta(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $this->validarVencimientos($data['items'], $data['autorizacion_supervisor'] ?? null);

            $venta = Sale::create([
                'sale_number' => $this->generarNumeroVenta(),
                'user_id' => Auth::id(),
                'patient_id' => $data['cliente_id'] ?? null,
                'payment_method' => $data['metodo_pago'],
                'subtotal' => 0,
                'discount' => $data['descuento'] ?? 0,
                'total' => 0,
                'status' => 'completada',
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {
                $total += $this->procesarItemVenta($venta, $item);
            }

            $descuento = $data['descuento'] ?? 0;
            $totalFinal = $total - $descuento;

            $venta->update([
                'subtotal' => $total,
                'total' => $totalFinal,
            ]);

            ActivityLog::registrar(
                'venta_creada',
                'ventas',
                "Venta {$venta->sale_number} por \${$totalFinal}",
                null,
                $venta->toArray()
            );

            return $venta->load(['details', 'user']);
        });
    }

    private function procesarItemVenta(Sale $venta, array $item): float
    {
        $lotes = $this->inventoryService->obtenerLotesParaVenta(
            $item['product_id'],
            $item['cantidad']
        );

        $subtotalItem = 0;

        foreach ($lotes as $lote) {
            $movimiento = $this->inventoryService->descontarStock(
                $lote['product_batch_id'],
                $lote['cantidad'],
                $venta->sale_number,
                'venta'
            );

            $subtotalParcial = $lote['cantidad'] * $item['precio_unitario'];

            SaleDetail::create([
                'sale_id' => $venta->id,
                'product_id' => $item['product_id'],
                'batch_id' => $lote['batch_id'],
                'quantity' => $lote['cantidad'],
                'unit_price' => $item['precio_unitario'],
                'subtotal' => $subtotalParcial,
            ]);

            $subtotalItem += $subtotalParcial;
        }

        return $subtotalItem;
    }

    private function validarVencimientos(array $items, ?int $autorizacionId): void
    {
        foreach ($items as $item) {
            if (!$this->inventoryService->verificarStockVigente($item['product_id'], $item['cantidad'])) {
                $producto = Product::find($item['product_id']);
                throw new \Exception(
                    "BLOQUEADO: El producto '{$producto->name}' no tiene stock vigente suficiente. " .
                    "Los lotes disponibles pueden estar vencidos o por vencer."
                );
            }

            $lotes = $this->inventoryService->obtenerLotesParaVenta(
                $item['product_id'],
                $item['cantidad']
            );

            foreach ($lotes as $lote) {
                if ($lote['dias_para_vencer'] <= 7 && !$autorizacionId) {
                    $producto = Product::find($item['product_id']);
                    throw new \Exception(
                        "AUTORIZACIÓN REQUERIDA: El producto '{$producto->name}' (Lote {$lote['numero_lote']}) " .
                        "vence en {$lote['dias_para_vencer']} días. Se requiere PIN del supervisor."
                    );
                }
            }
        }
    }

    private function generarNumeroVenta(): string
    {
        $ultimo = Sale::whereDate('created_at', now())
            ->orderBy('id', 'desc')
            ->first();

        $consecutivo = $ultimo ? (int) substr($ultimo->sale_number, -4) + 1 : 1;

        return 'V-' . now()->format('Ymd') . '-' . str_pad($consecutivo, 4, '0', STR_PAD_LEFT);
    }

    public function anularVenta(int $saleId, string $motivo): Sale
    {
        return DB::transaction(function () use ($saleId, $motivo) {
            $venta = Sale::with('details')->findOrFail($saleId);

            if ($venta->status === 'anulada') {
                throw new \Exception('La venta ya fue anulada.');
            }

            foreach ($venta->details as $detail) {
                $productBatch = \App\Models\ProductBatch::where('product_id', $detail->product_id)
                    ->where('batch_id', $detail->batch_id)
                    ->first();

                if ($productBatch) {
                    $this->inventoryService->incrementarStock(
                        $productBatch->id,
                        $detail->quantity,
                        'ANUL-' . $venta->sale_number,
                        'devolucion',
                        "Anulación de venta: {$motivo}"
                    );
                }
            }

            $venta->update([
                'status' => 'anulada',
            ]);

            ActivityLog::registrar(
                'venta_anulada',
                'ventas',
                "Venta {$venta->sale_number} anulada: {$motivo}",
            );

            return $venta;
        });
    }
}
