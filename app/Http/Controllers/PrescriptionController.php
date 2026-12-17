<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Sale;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Prescription::with(['patient', 'sale']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('prescription_number', 'like', "%{$search}%")
                  ->orWhere('doctor_name', 'like', "%{$search}%");
            });
        }

        $prescriptions = $query->orderBy('created_at', 'desc')->paginate(15);
        $patients = Patient::where('is_active', true)->orderBy('name')->get();

        return view('prescriptions.index', compact('prescriptions', 'patients'));
    }

    public function create()
    {
        $patients = Patient::where('is_active', true)->orderBy('name')->get();
        return view('prescriptions.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_name' => 'required|string|max:255',
            'doctor_license' => 'nullable|string|max:100',
            'diagnosis' => 'nullable|string',
            'medications' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'prescribed_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:prescribed_date',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('prescriptions', 'public');
        }

        $prescriptionNumber = 'RX-' . str_pad(((int) Prescription::max('id')) + 1, 6, '0', STR_PAD_LEFT);

        Prescription::create([
            'prescription_number' => $prescriptionNumber,
            'patient_id' => $validated['patient_id'],
            'doctor_name' => $validated['doctor_name'],
            'doctor_license' => $validated['doctor_license'] ?? null,
            'diagnosis' => $validated['diagnosis'] ?? null,
            'medications' => $validated['medications'] ?? null,
            'photo_path' => $photoPath,
            'prescribed_date' => $validated['prescribed_date'],
            'expiry_date' => $validated['expiry_date'] ?? null,
            'status' => 'activa',
        ]);

        return redirect()->route('prescriptions.index')->with('success', "Receta {$prescriptionNumber} registrada exitosamente.");
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['patient', 'sale']);
        return view('prescriptions.show', compact('prescription'));
    }
}
