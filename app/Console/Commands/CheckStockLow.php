<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Batch;
use App\Models\Alert;
use Illuminate\Console\Command;

class CheckStockLow extends Command
{
    protected $signature = 'alerts:check-stock';
    protected $description = 'Verificar productos con stock bajo y crear alertas';

    public function handle(): int
    {
        $minStock = 10;

        $lowStockProducts = Product::where('is_active', true)
            ->whereRaw('(SELECT SUM(current_stock) FROM batches WHERE product_id = products.id) <= ?', [$minStock])
            ->with('category')
            ->get();

        if ($lowStockProducts->count() > 0) {
            $this->warn("⚠️  {$lowStockProducts->count()} productos con stock bajo (menos de {$minStock}):");
            foreach ($lowStockProducts as $product) {
                $totalStock = Batch::where('product_id', $product->id)->sum('current_stock');
                $this->warn("- {$product->name} | Stock total: {$totalStock}");

                Alert::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'type' => 'stock_bajo',
                        'resolved_at' => null
                    ],
                    [
                        'level' => 'advertencia',
                        'message' => "El producto {$product->name} tiene stock bajo ({$totalStock} unidades).",
                        'is_read' => false
                    ]
                );
            }
        } else {
            $this->info("✅ No hay productos con stock bajo.");
        }

        return Command::SUCCESS;
    }
}
