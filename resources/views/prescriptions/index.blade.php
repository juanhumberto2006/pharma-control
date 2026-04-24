@extends('layouts.app')

@section('title', 'Recetas Médicas')

@section('page-title', 'Recetas Médicas')

@section('page-subtitle', 'Gestión de recetas médicas')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <form method="GET" action="{{ route('prescriptions.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1">
            <select name="status" class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Todos los estados</option>
                <option value="activa" {{ request('status') === 'activa' ? 'selected' : '' }}>Activa</option>
                <option value="usada" {{ request('status') === 'usada' ? 'selected' : '' }}>Usada</option>
                <option value="vencida" {{ request('status') === 'vencida' ? 'selected' : '' }}>Vencida</option>
                <option value="anulada" {{ request('status') === 'anulada' ? 'selected' : '' }}>Anulada</option>
            </select>

            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por número, paciente o doctor..."
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 pl-10">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                Filtrar
            </button>
        </form>

        <a href="{{ route('prescriptions.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors whitespace-nowrap">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva Receta
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Número</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Paciente</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Doctor</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Fecha Prescripción</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Fecha Vencimiento</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($prescriptions as $prescription)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $prescription->prescription_number }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $prescription->patient->name ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $prescription->doctor_name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $prescription->prescribed_date->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $prescription->expiry_date ? $prescription->expiry_date->format('d/m/Y') : '—' }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $badgeColors = [
                                        'activa' => 'bg-green-100 text-green-800',
                                        'usada' => 'bg-blue-100 text-blue-800',
                                        'vencida' => 'bg-red-100 text-red-800',
                                        'anulada' => 'bg-gray-100 text-gray-800',
                                    ];
                                    $colorClass = $badgeColors[$prescription->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorClass }}">
                                    {{ ucfirst($prescription->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('prescriptions.show', $prescription) }}" class="text-indigo-600 hover:text-indigo-900 transition-colors" title="Ver detalle">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                No se encontraron recetas médicas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-center">
        {{ $prescriptions->withQueryString()->links() }}
    </div>
</div>
@endsection
