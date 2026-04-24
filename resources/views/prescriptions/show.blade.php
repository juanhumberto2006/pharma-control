@extends('layouts.app')

@section('title', 'Detalle de Receta')

@section('page-title', 'Detalle de Receta Médica')

@section('page-subtitle', $prescription->prescription_number)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $prescription->prescription_number }}</h2>
                <p class="text-sm text-gray-500 mt-1">Receta médica registrada el {{ $prescription->created_at->format('d/m/Y H:i') }}</p>
            </div>
            @php
                $badgeColors = [
                    'activa' => 'bg-green-100 text-green-800',
                    'usada' => 'bg-blue-100 text-blue-800',
                    'vencida' => 'bg-red-100 text-red-800',
                    'anulada' => 'bg-gray-100 text-gray-800',
                ];
                $colorClass = $badgeColors[$prescription->status] ?? 'bg-gray-100 text-gray-800';
            @endphp
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $colorClass }}">
                {{ ucfirst($prescription->status) }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
            <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Información del Paciente</h3>
            @if($prescription->patient)
                <div class="space-y-2">
                    <div>
                        <span class="text-sm font-medium text-gray-500">Nombre:</span>
                        <a href="{{ route('patients.show', $prescription->patient) }}" class="ml-2 text-indigo-600 hover:text-indigo-800 font-medium">
                            {{ $prescription->patient->name }}
                        </a>
                    </div>
                    @if($prescription->patient->document_number)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Documento:</span>
                            <span class="ml-2 text-gray-900">{{ $prescription->patient->document_number }}</span>
                        </div>
                    @endif
                    @if($prescription->patient->phone)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Teléfono:</span>
                            <span class="ml-2 text-gray-900">{{ $prescription->patient->phone }}</span>
                        </div>
                    @endif
                    @if($prescription->patient->email)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Email:</span>
                            <span class="ml-2 text-gray-900">{{ $prescription->patient->email }}</span>
                        </div>
                    @endif
                </div>
            @else
                <p class="text-gray-500">Paciente no encontrado.</p>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
            <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Información del Doctor</h3>
            <div class="space-y-2">
                <div>
                    <span class="text-sm font-medium text-gray-500">Nombre:</span>
                    <span class="ml-2 text-gray-900">{{ $prescription->doctor_name }}</span>
                </div>
                @if($prescription->doctor_license)
                    <div>
                        <span class="text-sm font-medium text-gray-500">Licencia:</span>
                        <span class="ml-2 text-gray-900">{{ $prescription->doctor_license }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
        <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Diagnóstico</h3>
        <p class="text-gray-700 whitespace-pre-line">{{ $prescription->diagnosis ?? 'Sin diagnóstico registrado.' }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
        <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Medicamentos</h3>
        <p class="text-gray-700 whitespace-pre-line">{{ $prescription->medications ?? 'Sin medicamentos registrados.' }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
            <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Fechas</h3>
            <div class="space-y-2">
                <div>
                    <span class="text-sm font-medium text-gray-500">Fecha de Prescripción:</span>
                    <span class="ml-2 text-gray-900">{{ $prescription->prescribed_date->format('d/m/Y') }}</span>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">Fecha de Vencimiento:</span>
                    <span class="ml-2 text-gray-900">{{ $prescription->expiry_date ? $prescription->expiry_date->format('d/m/Y') : 'No definida' }}</span>
                </div>
            </div>
        </div>

        @if($prescription->sale)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Venta Asociada</h3>
                <div class="space-y-2">
                    <div>
                        <span class="text-sm font-medium text-gray-500">Número de Venta:</span>
                        <a href="{{ route('sales.show', $prescription->sale) }}" class="ml-2 text-indigo-600 hover:text-indigo-800 font-medium">
                            {{ $prescription->sale->sale_number ?? $prescription->sale->id }}
                        </a>
                    </div>
                    @if($prescription->sale->total)
                        <div>
                            <span class="text-sm font-medium text-gray-500">Total:</span>
                            <span class="ml-2 text-gray-900">${{ number_format($prescription->sale->total, 2) }}</span>
                        </div>
                    @endif
                    <div>
                        <span class="text-sm font-medium text-gray-500">Fecha:</span>
                        <span class="ml-2 text-gray-900">{{ $prescription->sale->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if($prescription->photo)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
            <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Foto de la Receta</h3>
            <div>
                <img src="{{ asset('storage/' . $prescription->photo) }}" alt="Foto de receta {{ $prescription->prescription_number }}" class="max-w-full rounded-lg border border-gray-200 shadow-sm cursor-pointer" onclick="window.open(this.src, '_blank')">
                <p class="mt-2 text-xs text-gray-500">Haga clic en la imagen para verla en tamaño completo.</p>
            </div>
        </div>
    @endif

    <div class="flex items-center justify-between">
        <a href="{{ route('prescriptions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver al Listado
        </a>
    </div>
</div>
@endsection
