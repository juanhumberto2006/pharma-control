@extends('layouts.app')

@section('title', 'Ventas - Pharma Control')
@section('page-title', 'Ventas')
@section('page-subtitle', 'Historial de ventas')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-xl p-5 border border-gray-200">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="min-w-[180px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
                <input type="date" name="date" value="{{ request('date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="min-w-[180px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Todos</option>
                    <option value="completada" {{ request('status') == 'completada' ? 'selected' : '' }}>Completada</option>
                    <option value="pendiente" {{ request('status') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="anulada" {{ request('status') == 'anulada' ? 'selected' : '' }}>Anulada</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Filtrar</button>
            <a href="{{ route('sales.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">Limpiar</a>
        </form>
    </div>

    <!-- Sales Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nro. Venta</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Fecha</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Usuario</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Estado</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($sales as $sale)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4 text-sm font-medium text-blue-600">{{ $sale->sale_number }}</td>
                    <td class="px-5 py-4 text-sm text-gray-900">{{ $sale->created_at->format('d/m/Y h:i A') }}</td>
                    <td class="px-5 py-4 text-sm text-gray-900">{{ $sale->user->name }}</td>
                    <td class="px-5 py-4 text-sm font-semibold text-gray-900">${{ number_format($sale->total, 0, ',', '.') }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $sale->status === 'completada' ? 'bg-green-100 text-green-800' : ($sale->status === 'anulada' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($sale->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('sales.show', $sale) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Ver</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-gray-500">No hay ventas registradas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($sales->hasPages())
    <div class="flex justify-center">
        {{ $sales->links() }}
    </div>
    @endif
</div>
@endsection
