<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'batches' => function ($q) {
            $q->where('current_stock', '>', 0)
              ->where('expiration_date', '>', now()->toDateString())
              ->orderBy('expiration_date', 'asc');
        }]);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $status = $request->status;
            $query->where('is_active', true);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('product_code', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // Load total stock explicitly via subquery to avoid accessor conflicts
        $query->withSum([
            'batches as total_stock_sum' => function ($q) {
                $q->where('current_stock', '>', 0)
                  ->where('expiration_date', '>', now()->toDateString());
            }
        ], 'current_stock');

        $products = $query->where('is_active', true)->paginate(15);
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        // Estadísticas de salud del stock
        $allProducts = Product::where('is_active', true)->get();
        $healthyCount = $allProducts->filter(fn($p) => $p->stock_status === 'optimo')->count();
        $warningCount = $allProducts->filter(fn($p) => $p->stock_status === 'reorden')->count();
        $criticalCount = $allProducts->filter(fn($p) => in_array($p->stock_status, ['critico', 'sin_stock']))->count();

        return view('inventory.index', compact(
            'products', 'categories', 'suppliers',
            'healthyCount', 'warningCount', 'criticalCount'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'product_code' => 'required|string|unique:products,product_code',
            'category_id' => 'required|exists:categories,id',
            'presentation' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'unit_price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'max_stock' => 'required|integer|gte:min_stock',
            'barcode' => 'nullable|string|unique:products,barcode',
            'requires_prescription' => 'boolean',
        ]);

        $validated['requires_prescription'] = $request->boolean('requires_prescription');
        $validated['is_active'] = true;
        Product::create($validated);

        return redirect()->route('inventory.index')->with('success', 'Producto creado exitosamente.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('inventory.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'product_code' => 'required|string|unique:products,product_code,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'presentation' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'unit_price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'max_stock' => 'required|integer|gte:min_stock',
            'barcode' => 'nullable|string|unique:products,barcode,' . $product->id,
            'requires_prescription' => 'boolean',
        ]);

        $validated['requires_prescription'] = $request->boolean('requires_prescription');
        $product->update($validated);

        return redirect()->route('inventory.index')->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Product $product)
    {
        $product->update(['is_active' => false]);
        return redirect()->route('inventory.index')->with('success', 'Producto desactivado exitosamente.');
    }
}
