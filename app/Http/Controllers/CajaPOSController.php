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

        $items = json_decode((string) $request->input('items'), true);

        if (!is_array($items) || empty($items)) {
            return redirect()->route('caja.pos')->with('error', 'No hay productos en el carrito.');
        }

        foreach ($items as $item) {
            if (
                !isset($item['product_id'], $item['batch_id'], $item['quantity'])
                || filter_var($item['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false
            ) {
                return redirect()->route('caja.pos')->with('error', 'Datos del producto incompletos o inválidos.');
            }
        }

        $paymentMethod = $request->input('payment_method');
        if (!in_array($paymentMethod, ['efectivo', 'tarjeta', 'transferencia'], true)) {
            return redirect()->route('caja.pos')->with('error', 'Método de pago inválido.');
        }

        $discount = (float) $request->input('discount', 0);
        if ($discount < 0) {
            return redirect()->route('caja.pos')->with('error', 'El descuento no puede ser negativo.');
        }

        try {
            $sale = DB::transaction(function () use ($items, $caja, $paymentMethod, $discount) {
                $subtotal = 0;
                $saleDetails = [];

                foreach ($items as $item) {
                    $quantity = (int) $item['quantity'];
                    $batch = Batch::with('product')->lockForUpdate()->findOrFail($item['batch_id']);

                    if ((int) $batch->product_id !== (int) $item['product_id']) {
                        throw new \RuntimeException('El lote seleccionado no corresponde al producto.');
                    }

                    if ($batch->is_expired) {
                        throw new \RuntimeException("El lote {$batch->batch_number} del producto {$batch->product->name} está vencido.");
                    }

                    if ($batch->current_stock < $quantity) {
                        throw new \RuntimeException("Stock insuficiente para {$batch->product->name} (disponible: {$batch->current_stock}).");
                    }

                    $product = $batch->product;
                    if (!$product->is_active) {
                        throw new \RuntimeException("El producto {$product->name} está inactivo.");
                    }

                    $itemSubtotal = round($product->unit_price * $quantity, 2);
                    $subtotal += $itemSubtotal;

                    $saleDetails[] = [
                        'product_id' => $product->id,
                        'batch_id' => $batch->id,
                        'quantity' => $quantity,
                        'unit_price' => $product->unit_price,
                        'subtotal' => $itemSubtotal,
                    ];
                }

                $tax = round($subtotal * 0.19, 2);
                if ($discount > $subtotal + $tax) {
                    throw new \RuntimeException('El descuento no puede ser mayor que el total de la venta.');
                }
                $total = $subtotal + $tax - $discount;

                $sale = Sale::create([
                    'sale_number' => Sale::nextNumber(),
                    'user_id' => auth()->id(),
                    'cash_register_id' => $caja->id,
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'discount' => $discount,
                    'total' => $total,
                    'payment_method' => $paymentMethod,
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
                        $previousStock - $detail['quantity'],
                        "Venta {$sale->sale_number}"
                    );
                }

                $caja->registrarVenta($sale);

                return $sale;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('caja.pos')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('caja.pos')->with('error', 'Error al procesar la venta. Intenta nuevamente.');
        }

        return redirect()->route('caja.pos')
            ->with('success', "Venta {$sale->sale_number} registrada. Total: $" . number_format((float) $sale->total, 0, ',', '.'))
            ->with('last_sale_id', $sale->id);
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
