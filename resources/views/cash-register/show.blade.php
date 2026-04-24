@extends('layouts.app')

@section('title', 'Detalle de Caja')

@section('page-title', 'Detalle de Caja')

@section('page-subtitle', 'Información completa del registro de caja')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">
                    Caja #{{ $register->id }}
                </h2>
                <p class="text-sm text-gray-500">Usuario: {{ $register->user->name }}</p>
            </div>
            <div class="mt-2 md:mt-0 flex items-center gap-4">
                @if($register->status === 'abierta')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">Abierta</span>
                @elseif($register->status === 'cerrada')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">Cerrada</span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">{{ ucfirst($register->status) }}</span>
                @endif
                <span class="text-sm text-gray-500">Apertura: {{ $register->opened_at->format('d/m/Y H:i') }}</span>
                @if($register->closed_at)
                    <span class="text-sm text-gray-500">Cierre: {{ $register->closed_at->format('d/m/Y H:i') }}</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Monto de Apertura</p>
                <p class="text-lg font-bold text-gray-800">${{ number_format($register->opening_amount, 0, ',', '.') }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Total Ventas</p>
                <p class="text-lg font-bold text-gray-800">${{ number_format($register->total_sales ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Total Gastos</p>
                <p class="text-lg font-bold text-gray-800">${{ number_format($register->total_expenses ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Monto Esperado</p>
                <p class="text-lg font-bold text-gray-800">${{ number_format($register->expected_amount ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Monto de Cierre</p>
                <p class="text-lg font-bold text-gray-800">
                    @if($register->closing_amount !== null)
                        ${{ number_format($register->closing_amount, 0, ',', '.') }}
                    @else
                        <span class="text-gray-400">—</span>
                    @endif
                </p>
            </div>
            <div class="rounded-lg p-4 {{ ($register->difference ?? 0) >= 0 ? 'bg-green-50' : 'bg-red-50' }}">
                <p class="text-sm {{ ($register->difference ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">Diferencia</p>
                <p class="text-lg font-bold {{ ($register->difference ?? 0) >= 0 ? 'text-green-700' : 'text-red-700' }}">${{ number_format($register->difference ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Ventas</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Número de Venta</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Método de Pago</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($register->sales as $sale)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $sale->sale_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($sale->total, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ucfirst($sale->payment_method) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No hay ventas registradas en esta caja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Gastos</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Monto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoría</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($register->expenses as $expense)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $expense->description }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($expense->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ucfirst($expense->category) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $expense->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $expense->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No hay gastos registrados en esta caja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($register->status === 'abierta')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <form action="{{ route('cajas.cerrar', $register) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <h3 class="text-md font-semibold text-gray-800 mb-3">Cerrar Caja</h3>
                    <div class="mb-3">
                        <label for="closing_amount" class="block text-sm font-medium text-gray-700 mb-1">Monto de Cierre</label>
                        <input type="number" name="closing_amount" id="closing_amount" step="0.01" required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Ingrese el monto de cierre">
                    </div>
                    <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">
                        Cerrar Caja
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <form action="#" method="POST" class="opacity-50" title="Funcionalidad no disponible">
                    @csrf
                    <h3 class="text-md font-semibold text-gray-800 mb-3">Agregar Gasto</h3>
                    <div class="mb-3">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                        <input type="text" name="description" id="description" required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Descripción del gasto">
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Monto</label>
                        <input type="number" name="amount" id="amount" step="0.01" required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Monto del gasto">
                    </div>
                    <div class="mb-3">
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                        <select name="category" id="category" required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="servicios">Servicios</option>
                            <option value="suministros">Suministros</option>
                            <option value="cambio">Cambio</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 transition">
                        Agregar Gasto
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
