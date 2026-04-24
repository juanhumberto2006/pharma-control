<?php

namespace App\Console\Commands;

use App\Models\Batch;
use App\Models\Product;
use App\Models\Alert;
use Illuminate\Console\Command;

class CheckExpirations extends Command
{
    protected $signature = 'alerts:check-expirations';
    protected $description = 'Verificar lotes próximos a vencer y vencidos, y crear alertas';

    public function handle(): int
    {
        $today = now()->toDateString();
        $warningDate = now()->addDays(30)->toDateString();
        $criticalDate = now()->addDays(7)->toDateString();

        $expiredBatches = Batch::where('expiration_date', '<', $today)
            ->where('current_stock', '>', 0)
            ->with('product')
            ->get();

        if ($expiredBatches->count() > 0) {
            $this->warn("⚠️  {$expiredBatches->count()} lotes VENCIDOS encontrados:");
            foreach ($expiredBatches as $batch) {
                $this->error("- {$batch->product->name} | Lote: {$batch->batch_number} | Stock: {$batch->current_stock} | Venció: {$batch->expiration_date}");

                Alert::updateOrCreate(
                    [
                        'batch_id' => $batch->id,
                        'type' => 'vencimiento',
                        'resolved_at' => null
                    ],
                    [
                        'level' => 'critico',
                        'message' => "Lote {$batch->batch_number} del producto {$batch->product->name} está VENCIDO. Stock: {$batch->current_stock} unidades.",
                        'product_id' => $batch->product_id,
                        'is_read' => false
                    ]
                );
            }
        }

        $criticalBatches = Batch::whereBetween('expiration_date', [$today, $criticalDate])
            ->where('current_stock', '>', 0)
            ->with('product')
            ->get();

        if ($criticalBatches->count() > 0) {
            $this->warn("🔴 {$criticalBatches->count()} lotes vencen en 7 días o menos:");
            foreach ($criticalBatches as $batch) {
                $days = now()->diffInDays($batch->expiration_date);
                $this->warn("- {$batch->product->name} | Lote: {$batch->batch_number} | Stock: {$batch->current_stock} | Vencerá en {$days} días");

                Alert::updateOrCreate(
                    [
                        'batch_id' => $batch->id,
                        'type' => 'vencimiento',
                        'resolved_at' => null
                    ],
                    [
                        'level' => 'critico',
                        'message' => "Lote {$batch->batch_number} del producto {$batch->product->name} vence en {$days} días. Stock: {$batch->current_stock}.",
                        'product_id' => $batch->product_id,
                        'is_read' => false
                    ]
                );
            }
        }

        $warningBatches = Batch::whereBetween('expiration_date', [$criticalDate, $warningDate])
            ->where('current_stock', '>', 0)
            ->with('product')
            ->get();

        if ($warningBatches->count() > 0) {
            $this->warn("🟡 {$warningBatches->count()} lotes vencen en 8-30 días:");
            foreach ($warningBatches as $batch) {
                $days = now()->diffInDays($batch->expiration_date);
                $this->warn("- {$batch->product->name} | Lote: {$batch->batch_number} | Stock: {$batch->current_stock} | Vencerá en {$days} días");

                Alert::updateOrCreate(
                    [
                        'batch_id' => $batch->id,
                        'type' => 'vencimiento',
                        'resolved_at' => null
                    ],
                    [
                        'level' => 'advertencia',
                        'message' => "Lote {$batch->batch_number} del producto {$batch->product->name} vence en {$days} días.",
                        'product_id' => $batch->product_id,
                        'is_read' => false
                    ]
                );
            }
        }

        $this->info("✅ Verificación completada.");

        return Command::SUCCESS;
    }
}
