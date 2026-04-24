<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();

        $query = Batch::with(['product', 'supplier', 'verifiedBy']);

        if ($request->filled('product')) {
            $query->where('product_id', $request->product);
        }

        if ($request->filled('supplier')) {
            $query->where('supplier_id', $request->supplier);
        }

        if ($request->filled('status')) {
            match ($request->status) {
                'expired' => $query->where('expiration_date', '<', $today)->where('current_stock', '>', 0),
                'critical' => $query->whereBetween('expiration_date', [$today, now()->addDays(30)->toDateString()])->where('current_stock', '>', 0),
                'warning' => $query->whereBetween('expiration_date', [now()->addDays(31)->toDateString(), now()->addDays(90)->toDateString()])->where('current_stock', '>', 0),
                'healthy' => $query->where('expiration_date', '>', now()->addDays(90)->toDateString())->where('current_stock', '>', 0),
                default => null,
            };
        }

        $batches = $query->orderBy('expiration_date', 'asc')->paginate(20);

        // Alertas FEFO
        $fefoCritical = Batch::where('expiration_date', '<=', now()->addDays(30)->toDateString())
            ->where('current_stock', '>', 0)
            ->where('expiration_date', '>=', $today)
            ->count();

        $expiredCount = Batch::where('expiration_date', '<', $today)
            ->where('current_stock', '>', 0)
            ->count();

        $verifiedCount = Batch::where('is_verified', true)->count();
        $totalBatches = Batch::count();

        $products = Product::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        return view('batches.index', compact(
            'batches', 'fefoCritical', 'expiredCount',
            'verifiedCount', 'totalBatches', 'products', 'suppliers'
        ));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        return view('batches.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_number' => 'required|string|unique:batches,batch_number',
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'expiration_date' => 'required|date|after:today',
            'manufacture_date' => 'nullable|date|before:today',
            'purchase_price' => 'required|numeric|min:0',
        ]);

        $validated['current_stock'] = $validated['quantity'];
        Batch::create($validated);

        return redirect()->route('batches.index')->with('success', 'Lote creado exitosamente.');
    }

    public function verify(Batch $batch)
    {
        $batch->update([
            'is_verified' => true,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('batches.index')->with('success', 'Lote verificado exitosamente.');
    }

    public function destroy(Batch $batch)
    {
        if ($batch->current_stock > 0) {
            return redirect()->route('batches.index')->with('error', 'No se puede eliminar un lote con stock disponible.');
        }
        $batch->delete();
        return redirect()->route('batches.index')->with('success', 'Lote eliminado exitosamente.');
    }
}
