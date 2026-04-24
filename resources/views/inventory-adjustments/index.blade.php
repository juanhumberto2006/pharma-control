@extends('layouts.app')

@section('title', 'Ajustes de Inventario')

@section('page-title', 'Ajustes de Inventario')

@section('page-subtitle', 'Historial de ajustes de stock')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <form method="GET" action="{{ route('inventory-adjustments.index') }}" class="flex items-end gap-4">
                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Motivo</label>
                    <select name="reason" id="reason"
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="">Todos</option>
                        <option value="merma" {{ request('reason') == 'merma' ? 'selected' : '' }}>Merma</option>
                        <option value="robo" {{ request('reason') == 'robo' ? 'selected' : '' }}>Robo</option>
                        <option value="vencimiento" {{ request('reason') == 'vencimiento' ? 'selected' : '' }}>Vencimiento</option>
                        <option value="conteo_fisico" {{ request('reason') == 'conteo_fisico' ? 'selected' : '' }}>Conteo Físico</option>
                        <option value="donacion" {{ request('reason') == 'donacion' ? 'selected' : '' }}>Donación</option>
                        <option value="otro" {{ request('reason') == 'otro' ? 'selected' : '' }}>Otro</option>
                    </select>
                </div>
                <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    Filtrar
                </button>
            </form>
            <a href="{{ route('inventory-adjustments.create') }}"
                class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-medium text-center">
                Nuevo Ajuste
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Antes</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Después</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Ajuste</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Motivo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notas</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($adjustments as $adjustment)
                        @php
                            $diff = $adjustment->quantity_after - $adjustment->quantity_before;
                            $diffClass = $diff > 0 ? 'text-green-600' : ($diff < 0 ? 'text-red-600' : 'text-gray-600');
                            $diffPrefix = $diff > 0 ? '+' : '';
                            $reasonLabels = [
                                'merma' => 'Merma',
                                'robo' => 'Robo',
                                'vencimiento' => 'Vencimiento',
                                'conteo_fisico' => 'Conteo Físico',
                                'donacion' => 'Donación',
                                'otro' => 'Otro',
                            ];
                        @endphp
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($adjustment->created_at)->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $adjustment->product->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $adjustment->batch->batch_number ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $adjustment->user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $adjustment->quantity_before }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $adjustment->quantity_after }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium {{ $diffClass }}">
                                {{ $diffPrefix }}{{ $diff }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $reasonLabels[$adjustment->reason] ?? $adjustment->reason }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $adjustment->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-4 text-center text-sm text-gray-500">No se encontraron ajustes de inventario.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $adjustments->withQueryString()->links() }}
    </div>
</div>
@endsection
