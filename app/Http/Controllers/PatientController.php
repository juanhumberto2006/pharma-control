<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::withCount(['sales', 'prescriptions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('document_id', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $patients = $query->orderBy('name')->paginate(15);

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_id' => 'required|string|unique:patients,document_id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'nullable|in:masculino,femenino,otro',
            'address' => 'nullable|string',
            'allergies' => 'nullable|string',
            'medical_notes' => 'nullable|string',
        ]);

        $validated['is_active'] = true;
        Patient::create($validated);

        return redirect()->route('patients.index')->with('success', 'Paciente registrado exitosamente.');
    }

    public function show(Patient $patient)
    {
        $patient->load(['sales.details.product', 'prescriptions']);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'document_id' => 'required|string|unique:patients,document_id,' . $patient->id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'nullable|in:masculino,femenino,otro',
            'address' => 'nullable|string',
            'allergies' => 'nullable|string',
            'medical_notes' => 'nullable|string',
        ]);

        $patient->update($validated);

        return redirect()->route('patients.index')->with('success', 'Paciente actualizado exitosamente.');
    }

    public function destroy(Patient $patient)
    {
        $patient->update(['is_active' => false]);
        return redirect()->route('patients.index')->with('success', 'Paciente desactivado exitosamente.');
    }

    public function search(Request $request)
    {
        $search = $request->input('q');
        $patients = Patient::where('is_active', true)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('document_id', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get();

        return response()->json($patients);
    }
}
