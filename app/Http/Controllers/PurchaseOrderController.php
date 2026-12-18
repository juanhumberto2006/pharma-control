<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::with(['supplier', 'user', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('po_number', 'like', "%{$search}%");
        }

        $purchaseOrders = $query->orderBy('created_at', 'desc')->paginate(15);
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        // Stats
        $pendingCount = PurchaseOrder::where('status', 'pendiente')->count();
        $approvedCount = PurchaseOrder::where('status', 'aprobada')->count();
        $receivedCount = PurchaseOrder::where('status', 'recibida')->count();
        $totalPurchases = PurchaseOrder::where('status', 'recibida')->sum('total');

        return view('purchases.index', compact(
            'purchaseOrders', 'suppliers',
            'pendingCount', 'approvedCount', 'receivedCount', 'totalPurchases'
        ));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'expected_date' => 'nullable|date|after_or_equal:today',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $lastId = (int) PurchaseOrder::max('id');
            $poNumber = 'OC-' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);

            foreach ($validated['items'] as $item) {
                $subtotal += $item['quantity'] * $item['unit_cost'];
            }

            $tax = round($subtotal * 0.19, 2);
            $total = $subtotal + $tax;

            $po = PurchaseOrder::create([
                'po_number' => $poNumber,
                'supplier_id' => $validated['supplier_id'],
                'user_id' => auth()->id(),
                'status' => 'pendiente',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'notes' => $validated['notes'] ?? null,
                'expected_date' => $validated['expected_date'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'subtotal' => $item['quantity'] * $item['unit_cost'],
                ]);
            }

            DB::commit();

            return redirect()->route('purchases.show', $po)->with('success', "Orden de compra {$poNumber} creada exitosamente.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al crear la orden: ' . $e->getMessage());
        }
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'user', 'receivedBy', 'items.product', 'batches']);
        return view('purchases.show', compact('purchaseOrder'));
    }

    public function approve(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'pendiente') {
            return back()->with('error', 'Solo se pueden aprobar órdenes pendientes.');
        }

        $purchaseOrder->update(['status' => 'aprobada']);
        return back()->with('success', 'Orden de compra aprobada.');
    }

    public function receive(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (!in_array($purchaseOrder->status, ['pendiente', 'aprobada'])) {
            return back()->with('error', 'Esta orden no puede recibir mercadería.');
        }

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:purchase_order_items,id',
            'items.*.received_quantity' => 'required|integer|min:0',
            'items.*.batch_number' => 'required|string|max:255|distinct|unique:batches,batch_number',
            'items.*.expiration_date' => 'required|date|after:today',
            'items.*.manufacture_date' => 'nullable|date|before:today',
        ]);

        try {
            DB::beginTransaction();

            foreach ($validated['items'] as $itemData) {
                $item = $purchaseOrder->items()->findOrFail($itemData['item_id']);
                $receivedQty = (int) $itemData['received_quantity'];

                if ($receivedQty <= 0) continue;

                // Update received quantity on the PO item
                $item->increment('received_quantity', $receivedQty);

                // Create batch automatically
                Batch::create([
                    'batch_number' => $itemData['batch_number'],
                    'product_id' => $item->product_id,
                    'supplier_id' => $purchaseOrder->supplier_id,
                    'quantity' => $receivedQty,
                    'current_stock' => $receivedQty,
                    'expiration_date' => $itemData['expiration_date'],
                    'manufacture_date' => $itemData['manufacture_date'] ?? null,
                    'purchase_price' => $item->unit_cost,
                    'purchase_order_id' => $purchaseOrder->id,
                ]);
            }

            // Update PO status
            $purchaseOrder->update([
                'status' => 'recibida',
                'received_at' => now(),
                'received_by' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('purchases.show', $purchaseOrder)->with('success', 'Mercadería recibida exitosamente. Lotes creados automáticamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al recibir mercadería: ' . $e->getMessage());
        }
    }

    public function cancel(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'recibida') {
            return back()->with('error', 'No se puede cancelar una orden ya recibida.');
        }

        $purchaseOrder->update(['status' => 'cancelada']);
        return back()->with('success', 'Orden de compra cancelada.');
    }
}
