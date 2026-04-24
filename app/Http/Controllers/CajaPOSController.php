<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use App\Models\Product;
use App\Models\Batch;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CajaPOSController extends Controller
{
    public function index()
    {
        $caja = CashRegister::where('usuario_asignado_id', auth()->id())
            ->where('estado', 'abierta')
            ->first();

        if (!$caja) {
            return view('caja.no-asignada');
        }

        $caja->load(['sales' => function ($q) {
            $q->whereDate('created_at', now()->toDateString())
              ->where('status', 'completada');
        }]);

        $productos = Product::with(['category', 'batches' => function ($q) {
            $q->notExpired()->orderByFefo();
        }])
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

        return view('caja.pos', compact('caja', 'productos'));
    }

    public function buscarProducto(Request $request)
    {
        $search = $request->input('q');
        $productos = Product::with(['category', 'batches' => function ($q) {
            $q->notExpired()->orderByFefo();
        }])
        ->where('is_active', true)
        ->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('product_code', 'like', "%{$search}%")
              ->orWhere('barcode', 'like', "%{$search}%");
        })
        ->get();

        return response()->json($productos);
    }

    public function procesarVenta(Request $request)
    {
        $caja = CashRegister::where('usuario_asignado_id', auth()->id())
            ->where('estado', 'abierta')
            ->first();

        if (!$caja) {
            return redirect()->route('caja.pos')->with('error', 'No tienes una caja abierta.');
        }

        // Debug: ver qué datos llegan
        // \Log::info('Datos de venta:', $request->all());

        $items = json_decode($request->items, true);
        
        if (empty($items)) {
            return redirect()->route('caja.pos')->with('error', 'No hay productos en el carrito.');
        }

        // Validar datos
        foreach ($items as $item) {
            if (!isset($item['product_id']) || !isset($item['batch_id']) || !isset($item['quantity'])) {
                return redirect()->route('caja.pos')->with('error', 'Datos del producto incompletos.');
            }
        }

        $payment_method = $request->input('payment_method');
        if (!in_array($payment_method, ['efectivo', 'tarjeta', 'transferencia'])) {
            return redirect()->route('caja.pos')->with('error', 'Método de pago inválido.');
        }

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $saleDetails = [];

            foreach ($items as $item) {
                $batch = Batch::findOrFail($item['batch_id']);

                if ($batch->is_expired) {
                    return back()->with('error', "El lote {$batch->batch_number} del producto {$batch->product->name} está vencido.");
                }

                if ($batch->current_stock < $item['quantity']) {
                    return back()->with('error', "Stock insuficiente para {$batch->product->name}.");
                }

                $product = Product::findOrFail($item['product_id']);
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
            $tax = round($subtotal * 0.19, 2);
            $total = $subtotal + $tax - $discount;

            $saleNumber = 'VNT-' . str_pad(Sale::count() + 1, 6, '0', STR_PAD_LEFT);

            $sale = Sale::create([
                'sale_number' => $saleNumber,
                'user_id' => auth()->id(),
                'cash_register_id' => $caja->id,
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

                $batch = Batch::find($detail['batch_id']);
                $previousStock = $batch->current_stock;
                $batch->decrement('current_stock', $detail['quantity']);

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

            $caja->registrarVenta($sale);

            DB::commit();

            return redirect()->route('caja.pos')->with('success', "Venta {$saleNumber} registrada. Total: $" . number_format($total, 2));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar la venta: ' . $e->getMessage());
        }
    }

    public function misVentas()
    {
        $caja = CashRegister::where('usuario_asignado_id', auth()->id())
            ->where('estado', 'abierta')
            ->first();

        if (!$caja) {
            return view('caja.no-asignada');
        }

        $ventas = Sale::with('details.product')
            ->where('cash_register_id', $caja->id)
            ->whereDate('created_at', now()->toDateString())
            ->where('status', 'completada')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('caja.ventas', compact('ventas', 'caja'));
    }
}
