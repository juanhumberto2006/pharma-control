<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Batch;
use App\Models\Product;

class BlockExpiredProducts
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('api/*') || ($request->is('pos') && $request->method() === 'POST')) {
            $items = $request->input('items', []);

            if (empty($items)) {
                return $next($request);
            }

            foreach ($items as $index => $item) {
                $productId = $item['product_id'] ?? null;
                $quantity = $item['quantity'] ?? 0;

                if (!$productId) {
                    continue;
                }

                $product = Product::find($productId);
                if (!$product) {
                    return response()->json([
                        'error' => "Producto no encontrado en el índice {$index}"
                    ], 422);
                }

                $availableBatches = Batch::where('product_id', $productId)
                    ->where('expiration_date', '>', now()->toDateString())
                    ->where('current_stock', '>', 0)
                    ->orderBy('expiration_date', 'asc')
                    ->get();

                if ($availableBatches->isEmpty()) {
                    return response()->json([
                        'error' => "El producto '{$product->name}' no tiene stock vigente (todos los lotes están vencidos o sin stock)."
                    ], 422);
                }

                $totalAvailable = $availableBatches->sum('current_stock');

                if ($totalAvailable < $quantity) {
                    return response()->json([
                        'error' => "Stock insuficiente para '{$product->name}'. Disponible: {$totalAvailable}, solicitado: {$quantity}"
                    ], 422);
                }

                $hasExpiringSoon = $availableBatches->where('expiration_date', '<=', now()->addDays(30))->isNotEmpty();

                if ($hasExpiringSoon) {
                    $warningBatch = $availableBatches->first();
                    $daysToExpire = now()->diffInDays($warningBatch->expiration_date);

                    if ($daysToExpire <= 7) {
                        return response()->json([
                            'error' => "El producto '{$product->name}' tiene lotes próximos a vencer (menos de 7 días). Se requiere autorización del farmacéutico.",
                            'requires_supervisor' => true,
                            'product_id' => $productId,
                            'batch_id' => $warningBatch->id
                        ], 422);
                    }
                }
            }
        }

        return $next($request);
    }
}
