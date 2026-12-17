<?php

namespace App\Http\Controllers;

use App\Models\WasteRecord;
use App\Models\Batch;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;

class WasteRecordController extends Controller
{
    public function index(Request $request)
    {
        $wasteRecords = WasteRecord::with(['product', 'batch', 'user', 'authorizedBy'])
            ->when($request->reason, fn($q, $reason) => $q->where('reason', $reason))
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('waste-records.index', compact('wasteRecords'));
    }

    public function create()
    {
        $batches = Batch::where('current_stock', '>', 0)->with('product')->get();
        return view('waste-records.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|in:vencido,dannado,deteriorado,error_ingreso,otro',
            'description' => 'nullable|string',
        ]);

        $batch = Batch::findOrFail($request->batch_id);

        if ($batch->current_stock < $request->quantity) {
            return back()->withInput()->with('error', 'La cantidad excede el stock disponible.');
        }

        $previous = $batch->current_stock;

        WasteRecord::create([
            'product_id' => $batch->product_id,
            'batch_id' => $batch->id,
            'quantity' => $request->quantity,
            'reason' => $request->reason,
            'description' => $request->description,
            'user_id' => auth()->id(),
            'authorized_by' => auth()->user()->isCajero() ? null : auth()->id(),
        ]);

        $batch->decrement('current_stock', $request->quantity);

        InventoryMovement::record(
            $batch->product_id,
            $batch->id,
            'merma',
            $previous,
            (int) $request->quantity,
            $previous - (int) $request->quantity,
            'Merma: ' . $request->reason
        );

        return redirect()->route('waste-records.index')->with('success', 'Merma registrada correctamente.');
    }

    public function destroy(WasteRecord $wasteRecord)
    {
        $wasteRecord->batch?->increment('current_stock', $wasteRecord->quantity);
        $wasteRecord->delete();

        return back()->with('success', 'Registro de merma eliminado.');
    }
}
