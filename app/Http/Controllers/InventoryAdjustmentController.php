<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Batch;
use App\Models\Category;
use App\Models\InventoryAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryAdjustmentController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryAdjustment::with(['product', 'batch', 'user']);

        if ($request->filled('reason')) {
            $query->where('reason', $request->reason);
        }

        $adjustments = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('inventory-adjustments.index', compact('adjustments'));
    }

    public function create()
    {
        $products = Product::with(['batches' => function ($q) {
            $q->where('current_stock', '>', 0);
        }])->where('is_active', true)->orderBy('name')->get();

        return view('inventory-adjustments.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'batch_id' => 'nullable|exists:batches,id',
            'new_quantity' => 'required|integer|min:0',
            'reason' => 'required|in:merma,robo,vencimiento,conteo_fisico,donacion,otro',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $batch = null;
            $validated['batch_id'] = $validated['batch_id'] ?? null;
            if ($validated['batch_id']) {
                $batch = Batch::findOrFail($validated['batch_id']);
                $quantityBefore = $batch->current_stock;
                $adjustment = $validated['new_quantity'] - $quantityBefore;

                $batch->update(['current_stock' => $validated['new_quantity']]);
            } else {
                // Adjust all batches of this product
                $batches = Batch::where('product_id', $validated['product_id'])
                    ->where('current_stock', '>', 0)
                    ->get();

                $quantityBefore = $batches->sum('current_stock');
                $adjustment = $validated['new_quantity'] - $quantityBefore;

                // Distribute the new quantity across batches (FIFO)
                $remaining = $validated['new_quantity'];
                foreach ($batches as $b) {
                    if ($remaining <= 0) {
                        $b->update(['current_stock' => 0]);
                    } else {
                        $take = min($b->current_stock, $remaining);
                        $b->update(['current_stock' => $take]);
                        $remaining -= $take;
                    }
                }
            }

            InventoryAdjustment::create([
                'product_id' => $validated['product_id'],
                'batch_id' => $validated['batch_id'],
                'user_id' => auth()->id(),
                'quantity_before' => $quantityBefore,
                'quantity_after' => $validated['new_quantity'],
                'adjustment' => $adjustment,
                'reason' => $validated['reason'],
                'notes' => $validated['notes'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('inventory-adjustments.index')->with('success', 'Ajuste de inventario registrado exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al realizar el ajuste: ' . $e->getMessage());
        }
    }
}
