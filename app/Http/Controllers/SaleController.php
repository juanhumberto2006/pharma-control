<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $sales = Sale::with('user')
            ->when($request->date, fn($q) => $q->whereDate('created_at', $request->date))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale)
    {
        $sale->load('user', 'details.product', 'details.batch');
        return view('sales.show', compact('sale'));
    }

    public function cancel(Sale $sale)
    {
        if ($sale->status !== 'completada') {
            return back()->with('error', 'Solo se pueden anular ventas completadas.');
        }

        try {
            DB::beginTransaction();

            foreach ($sale->details as $detail) {
                $batch = Batch::find($detail->batch_id);
                if ($batch) {
                    $batch->increment('current_stock', $detail->quantity);
                }
            }

            $sale->update(['status' => 'anulada']);

            DB::commit();

            return redirect()->route('reports.index')->with('success', __('messages.sale_cancelled'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al anular la venta: ' . $e->getMessage());
        }
    }

    public function receipt(Sale $sale)
    {
        $sale->load('user', 'details.product', 'details.batch');
        return view('sales.receipt', compact('sale'));
    }
}
