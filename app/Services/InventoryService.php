<?php

namespace App\Services;

use App\Models\ProductBatch;
use App\Models\Batch;
use App\Models\InventoryMovement;
use App\Models\Alert;
use App\Models\WasteRecord;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventoryService
{
    public function obtenerLotesParaVenta(int $productId, int $cantidad): array
    {
        $lotes = ProductBatch::where('product_id', $productId)
            ->conStock()
            ->vigentes()
            ->fefo()
            ->lockForUpdate()
            ->get();

        $lotesAsignados = [];
        $restante = $cantidad;

        foreach ($lotes as $productBatch) {
            if ($restante <= 0) break;

            $disponible = $productBatch->stock_disponible;
            $aTomar = min($restante, $disponible);

            if ($aTomar > 0) {
                $lotesAsignados[] = [
                    'product_batch_id' => $productBatch->id,
                    'batch_id' => $productBatch->batch_id,
                    'cantidad' => $aTomar,
                    'vencimiento' => $productBatch->batch->expiration_date->format('Y-m-d'),
                    'numero_lote' => $productBatch->batch->batch_number,
                    'dias_para_vencer' => $productBatch->dias_para_vencer,
                    'precio_compra' => $productBatch->batch->purchase_price,
                ];
                $restante -= $aTomar;
            }
        }

        if ($restante > 0) {
            throw new \Exception(
                "Stock insuficiente para el producto. Solicitado: {$cantidad}, Disponible: " . ($cantidad - $restante)
            );
        }

        return $lotesAsignados;
    }

    public function descontarStock(int $productBatchId, int $cantidad, string $documentoRef, string $tipo = 'venta'): InventoryMovement
    {
        $productBatch = ProductBatch::where('id', $productBatchId)
            ->lockForUpdate()
            ->firstOrFail();

        $anterior = $productBatch->stock_actual;

        if ($anterior < $cantidad) {
            throw new \Exception("Stock insuficiente en lote. Disponible: {$anterior}, Solicitado: {$cantidad}");
        }

        $productBatch->stock_actual -= $cantidad;
        $productBatch->save();

        if ($productBatch->stock_actual <= 0) {
            $batch = $productBatch->batch;
            $todosAgotados = !ProductBatch::where('batch_id', $batch->id)
                ->where('stock_actual', '>', 0)
                ->exists();

            if ($todosAgotados) {
                $batch->update(['estado' => 'agotado']);
            }
        }

        return InventoryMovement::create([
            'product_id' => $productBatch->product_id,
            'batch_id' => $productBatch->batch_id,
            'tipo' => $tipo,
            'previous_quantity' => $anterior,
            'quantity_moved' => $cantidad,
            'new_quantity' => $productBatch->stock_actual,
            'reference_document' => $documentoRef,
            'user_id' => Auth::id(),
        ]);
    }

    public function incrementarStock(int $productBatchId, int $cantidad, string $documentoRef, string $tipo = 'compra', ?string $motivo = null): InventoryMovement
    {
        $productBatch = ProductBatch::where('id', $productBatchId)
            ->lockForUpdate()
            ->firstOrFail();

        $anterior = $productBatch->stock_actual;
        $productBatch->stock_actual += $cantidad;
        $productBatch->save();

        if ($productBatch->batch->estado === 'agotado') {
            $productBatch->batch->update(['estado' => 'vigente']);
        }

        return InventoryMovement::create([
            'product_id' => $productBatch->product_id,
            'batch_id' => $productBatch->batch_id,
            'tipo' => $tipo,
            'previous_quantity' => $anterior,
            'quantity_moved' => $cantidad,
            'new_quantity' => $productBatch->stock_actual,
            'reference_document' => $documentoRef,
            'user_id' => Auth::id(),
            'reason' => $motivo,
        ]);
    }

    public function registrarMerma(int $productBatchId, int $cantidad, string $motivo, ?string $descripcion = null, ?int $autorizadoPor = null): WasteRecord
    {
        return DB::transaction(function () use ($productBatchId, $cantidad, $motivo, $descripcion, $autorizadoPor) {
            $productBatch = ProductBatch::findOrFail($productBatchId);

            $this->descontarStock($productBatchId, $cantidad, 'MERMA-' . now()->format('YmdHis'), 'merma');

            $merma = WasteRecord::create([
                'product_id' => $productBatch->product_id,
                'batch_id' => $productBatch->batch_id,
                'cantidad' => $cantidad,
                'motivo' => $motivo,
                'descripcion' => $descripcion,
                'user_id' => Auth::id(),
                'authorized_by' => $autorizadoPor,
            ]);

            Alert::create([
                'type' => 'merma',
                'level' => 'advertencia',
                'message' => "Merma registrada: {$productBatch->product->name} - Lote {$productBatch->batch->batch_number} - {$cantidad} unidades - Motivo: {$motivo}",
                'product_id' => $productBatch->product_id,
                'batch_id' => $productBatch->batch_id,
            ]);

            ActivityLog::registrar(
                'merma_registrada',
                'inventario',
                "Merma de {$cantidad} unidades del producto {$productBatch->product->name}",
            );

            return $merma;
        });
    }

    public function verificarStockVigente(int $productId, int $cantidad): bool
    {
        $stockVigente = ProductBatch::where('product_id', $productId)
            ->conStock()
            ->vigentes()
            ->sum('stock_actual');

        return $stockVigente >= $cantidad;
    }

    public function obtenerStockVigente(int $productId): int
    {
        return ProductBatch::where('product_id', $productId)
            ->conStock()
            ->vigentes()
            ->sum('stock_actual');
    }

    public function obtenerDetalleLotesProducto(int $productId)
    {
        return ProductBatch::where('product_id', $productId)
            ->with(['batch.supplier'])
            ->get()
            ->map(function ($pb) {
                return [
                    'id' => $pb->id,
                    'numero_lote' => $pb->batch->batch_number,
                    'fecha_vencimiento' => $pb->batch->expiration_date->format('Y-m-d'),
                    'dias_para_vencer' => $pb->dias_para_vencer,
                    'stock_actual' => $pb->stock_actual,
                    'stock_disponible' => $pb->stock_disponible,
                    'precio_compra' => $pb->batch->purchase_price,
                    'proveedor' => $pb->batch->supplier?->name,
                    'estado' => $pb->batch->estado,
                    'nivel_alerta' => $this->obtenerNivelAlertaVencimiento($pb->dias_para_vencer),
                ];
            });
    }

    private function obtenerNivelAlertaVencimiento(?int $dias): string
    {
        if ($dias === null) return 'gray';
        if ($dias <= 0) return 'red';
        if ($dias <= 7) return 'red';
        if ($dias <= 30) return 'yellow';
        if ($dias <= 90) return 'orange';
        return 'green';
    }
}
