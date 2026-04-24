<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Batch;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\CashRegister;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'batches' => function ($q) {
            $q->notExpired()->orderByFefo();
        }])
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

        // Check if there's an open cash register for this user
        $cashRegister = CashRegister::where('user_id', auth()->id())
            ->where('status', 'abierta')
            ->first();

        return view('pos.index', compact('products', 'cashRegister'));
    }

    public function search(Request $request)
    {
        $search = $request->input('q');
        $products = Product::with(['category', 'batches' => function ($q) {
            $q->notExpired()->orderByFefo();
        }])
        ->where('is_active', true)
        ->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('product_code', 'like', "%{$search}%")
              ->orWhere('barcode', 'like', "%{$search}%");
        })
        ->get();

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.batch_id' => 'required|exists:batches,id',
            'items.*.quantity' => 'required|integer|min:1',
            'patient_name' => 'nullable|string|max:255',
            'patient_id' => 'nullable|string|max:50',
            'payment_method' => 'required|in:efectivo,tarjeta,transferencia',
            'discount' => 'nullable|numeric|min:0',
            'prescription_id' => 'nullable|exists:prescriptions,id',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $saleDetails = [];

            foreach ($request->items as $item) {
                $batch = Batch::findOrFail($item['batch_id']);

                // Verificar que el lote no esté vencido
                if ($batch->is_expired) {
                    return back()->with('error', "El lote {$batch->batch_number} del producto {$batch->product->name} está vencido.");
                }

                // Verificar stock
                if ($batch->current_stock < $item['quantity']) {
                    return back()->with('error', "Stock insuficiente para {$batch->product->name} en el lote {$batch->batch_number}.");
                }

                $product = Product::findOrFail($item['product_id']);

                // Check prescription requirement
                if ($product->requires_prescription && !$request->prescription_id) {
                    return back()->with('error', "El producto {$product->name} requiere receta médica.");
                }

                $itemSubtotal = $product->unit_price * $item['quantity'];
                $subtotal += $itemSubtotal;

                $saleDetails[] = [
                    'product_id' => $product->id,
                    'batch_id' => $batch->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->unit_price,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $discount = $request->input('discount', 0);
            $tax = round($subtotal * 0.19, 2); // IVA 19%
            $total = $subtotal + $tax - $discount;

            $saleNumber = 'VNT-' . str_pad(Sale::count() + 1, 6, '0', STR_PAD_LEFT);

            // Get current cash register
            $cashRegister = CashRegister::where('user_id', auth()->id())
                ->where('status', 'abierta')
                ->first();

            // Link patient if document_id provided
            $patientIdRef = null;
            if ($request->input('patient_id')) {
                $patient = Patient::where('document_id', $request->input('patient_id'))->first();
                if ($patient) {
                    $patientIdRef = $patient->id;
                }
            }

            $sale = Sale::create([
                'sale_number' => $saleNumber,
                'user_id' => auth()->id(),
                'cash_register_id' => $cashRegister?->id,
                'patient_name' => $request->input('patient_name'),
                'patient_id' => $request->input('patient_id'),
                'patient_id_ref' => $patientIdRef,
                'prescription_id' => $request->input('prescription_id'),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $request->input('payment_method'),
                'status' => 'completada',
            ]);

            foreach ($saleDetails as $detail) {
                $detail['sale_id'] = $sale->id;
                SaleDetail::create($detail);

                // Descontar stock del lote (FEFO) y registrar movimiento
                $batch = Batch::find($detail['batch_id']);
                $previousStock = $batch->current_stock;
                $batch->decrement('current_stock', $detail['quantity']);

                // Registrar movimiento de inventario (trazabilidad)
                InventoryMovement::record(
                    $detail['product_id'],
                    $detail['batch_id'],
                    'venta',
                    $previousStock,
                    $detail['quantity'],
                    $batch->fresh()->current_stock,
                    "Venta {$saleNumber}"
                );
            }

            // Update prescription status if linked
            if ($request->input('prescription_id')) {
                Prescription::where('id', $request->input('prescription_id'))
                    ->update(['status' => 'usada', 'sale_id' => $sale->id]);
            }

            DB::commit();

            return redirect()->route('pos.index')->with('success', "Venta {$saleNumber} registrada exitosamente. Total: $" . number_format($total, 2));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar la venta: ' . $e->getMessage());
        }
    }
}
