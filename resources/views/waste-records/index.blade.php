@extends('layouts.app')

@section('title', 'Mermas')

@section('page-title', 'Mermas')

@section('page-subtitle', 'Productos dados de baja por vencimiento, daño u otros motivos')

@section('content')
@php
    $reasonLabels = [
        'vencido' => 'Vencido',
        'dannado' => 'Dañado',
        'deteriorado' => 'Deteriorado',
        'error_ingreso' => 'Error de ingreso',
        'otro' => 'Otro',
    ];
@endphp
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <form method="GET" action="{{ route('waste-records.index') }}" class="flex items-end gap-4">
                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Motivo</label>
                    <select name="reason" id="reason" class="rounded-md border border-gray-300 px-3 py-2 text-sm">
                        <option value="">Todos</option>
                        @foreach($reasonLabels as $value => $label)
                            <option value="{{ $value }}" @selected(request('reason') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    Filtrar
                </button>
            </form>
            <a href="{{ route('waste-records.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-medium text-center">
                Registrar Merma
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lote</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Cantidad</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Motivo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registrado por</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($wasteRecords as $record)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $record->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $record->product->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $record->batch->batch_number ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-red-600">-{{ $record->quantity }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $reasonLabels[$record->reason] ?? $record->reason }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $record->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $record->description ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <form method="POST" action="{{ route('waste-records.destroy', $record) }}" class="inline"
                                    onsubmit="return confirm('¿Eliminar este registro? El stock se devolverá al lote.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">No hay mermas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $wasteRecords->withQueryString()->links() }}
    </div>
</div>
@endsection
