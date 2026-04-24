<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Alert;
use App\Models\ProductBatch;
use Illuminate\Support\Facades\Log;

class ExpirationAlertService
{
    public function verificarVencimientos(): array
    {
        $resultados = [
            'vencidos' => 0,
            'por_vencer_7' => 0,
            'por_vencer_30' => 0,
            'por_vencer_90' => 0,
        ];

        $hoy = now()->toDateString();

        $vencidos = Batch::where('expiration_date', '<=', $hoy)
            ->where('estado', 'vigente')
            ->get();

        foreach ($vencidos as $lote) {
            $lote->update(['estado' => 'vencido']);
            $resultados['vencidos']++;

            $stockRestante = ProductBatch::where('batch_id', $lote->id)
                ->sum('stock_actual');

            if ($stockRestante > 0) {
                Alert::create([
                    'type' => 'vencimiento',
                    'level' => 'critico',
                    'message' => "LOTE VENCIDO CON STOCK: {$lote->batch_number} - {$stockRestante} unidades deben ser retiradas inmediatamente",
                    'batch_id' => $lote->id,
                ]);

                Log::critical("LOTE VENCIDO CON STOCK: {$lote->batch_number} - {$stockRestante} unidades");
            } else {
                Alert::create([
                    'type' => 'vencimiento',
                    'level' => 'info',
                    'message' => "Lote {$lote->batch_number} vencido. Sin stock restante.",
                    'batch_id' => $lote->id,
                ]);
            }
        }

        $proximos7 = Batch::where('expiration_date', '>', $hoy)
            ->where('expiration_date', '<=', now()->addDays(7))
            ->where('estado', 'vigente')
            ->get();

        foreach ($proximos7 as $lote) {
            $dias = now()->diffInDays($lote->expiration_date);
            $stock = ProductBatch::where('batch_id', $lote->id)->sum('stock_actual');

            if ($stock > 0) {
                Alert::create([
                    'type' => 'vencimiento',
                    'level' => 'critico',
                    'message' => "Vence en {$dias} dia(s): Lote {$lote->batch_number} - {$stock} unidades",
                    'batch_id' => $lote->id,
                ]);
                $resultados['por_vencer_7']++;
                $lote->update(['estado' => 'por_vencer']);
            }
        }

        $proximos30 = Batch::where('expiration_date', '>', now()->addDays(7))
            ->where('expiration_date', '<=', now()->addDays(30))
            ->where('estado', 'vigente')
            ->get();

        foreach ($proximos30 as $lote) {
            $dias = now()->diffInDays($lote->expiration_date);
            $stock = ProductBatch::where('batch_id', $lote->id)->sum('stock_actual');

            if ($stock > 0) {
                Alert::create([
                    'type' => 'vencimiento',
                    'level' => 'advertencia',
                    'message' => "Vence en {$dias} dias: Lote {$lote->batch_number} - {$stock} unidades",
                    'batch_id' => $lote->id,
                ]);
                $resultados['por_vencer_30']++;
                $lote->update(['estado' => 'por_vencer']);
            }
        }

        $proximos90 = Batch::where('expiration_date', '>', now()->addDays(30))
            ->where('expiration_date', '<=', now()->addDays(90))
            ->where('estado', 'vigente')
            ->get();

        foreach ($proximos90 as $lote) {
            $dias = now()->diffInDays($lote->expiration_date);
            $stock = ProductBatch::where('batch_id', $lote->id)->sum('stock_actual');

            if ($stock > 0) {
                Alert::create([
                    'type' => 'vencimiento',
                    'level' => 'info',
                    'message' => "Vence en {$dias} dias: Lote {$lote->batch_number} - {$stock} unidades",
                    'batch_id' => $lote->id,
                ]);
                $resultados['por_vencer_90']++;
            }
        }

        Log::info('Verificacion de vencimientos completada', $resultados);

        return $resultados;
    }

    public function verificarStockBajo(int $minimoStock = 10): array
    {
        $resultados = [];

        $productosStockBajo = \App\Models\Product::where('is_active', true)
            ->whereHas('batches', function ($q) {
                $q->where('current_stock', '>', 0)
                  ->where('expiration_date', '>', now())
                  ->where('estado', 'vigente');
            })
            ->with(['batches' => function ($q) {
                $q->where('current_stock', '>', 0)
                  ->where('expiration_date', '>', now())
                  ->where('estado', 'vigente');
            }])
            ->get()
            ->filter(function ($product) use ($minimoStock) {
                $stockTotal = $product->batches->sum('current_stock');
                return $stockTotal < $minimoStock;
            });

        foreach ($productosStockBajo as $producto) {
            $stockTotal = $producto->batches->sum('current_stock');

            Alert::create([
                'type' => 'stock_bajo',
                'level' => 'advertencia',
                'message' => "Stock bajo: {$producto->name} - Actual: {$stockTotal}",
                'product_id' => $producto->id,
            ]);

            $resultados[] = [
                'producto' => $producto->name,
                'actual' => $stockTotal,
                'minimo' => $minimoStock,
            ];
        }

        return $resultados;
    }
}
