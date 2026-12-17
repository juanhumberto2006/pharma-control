<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\CashRegister;
use App\Models\InventoryMovement;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $sales = Sale::with('user')
            ->when(auth()->user()->isCajero(), fn ($q) => $q->where('user_id', auth()->id()))
            ->when($request->date, fn ($q) => $q->whereDate('created_at', $request->date))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale)
    {
        $this->authorizeView($sale);
        $sale->load('user', 'details.product', 'details.batch');

        return view('sales.show', compact('sale'));
    }

    public function cancel(Sale $sale)
    {
        if ($sale->status !== 'completada') {
            return back()->with('error', 'Solo se pueden anular ventas completadas.');
        }

        try {
            DB::transaction(function () use ($sale) {
                $sale->load('details');

                foreach ($sale->details as $detail) {
                    $batch = Batch::lockForUpdate()->find($detail->batch_id);
                    if (!$batch) {
                        continue;
                    }

                    $previous = $batch->current_stock;
                    $batch->increment('current_stock', $detail->quantity);

                    InventoryMovement::record(
                        $detail->product_id,
                        $detail->batch_id,
                        'devolucion',
                        $previous,
                        $detail->quantity,
                        $previous + $detail->quantity,
                        "Anulación venta {$sale->sale_number}"
                    );
                }

                // Si la caja donde se hizo la venta sigue abierta, se descuenta de sus totales.
                if ($sale->cash_register_id) {
                    $caja = CashRegister::find($sale->cash_register_id);
                    if ($caja && $caja->is_open && $caja->opened_at && $sale->created_at->gte($caja->opened_at)) {
                        $caja->registrarAnulacion($sale, auth()->user());
                    }
                }

                $sale->update(['status' => 'anulada']);
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Error al anular la venta. Intenta nuevamente.');
        }

        return redirect()->route('sales.show', $sale)->with('success', __('messages.sale_cancelled'));
    }

    public function receipt(Sale $sale)
    {
        $this->authorizeView($sale);
        $sale->load('user', 'details.product', 'details.batch');

        return view('sales.receipt', compact('sale'));
    }

    /**
     * El cajero solo puede ver sus propias ventas.
     */
    private function authorizeView(Sale $sale): void
    {
        $user = auth()->user();
        if ($user->isCajero() && $sale->user_id !== $user->id) {
            abort(403, 'No tienes permisos para ver esta venta.');
        }
    }
}
