@extends('layouts.app')

@section('title', 'Caja Registradora')

@section('page-title', 'Caja Registradora')

@section('page-subtitle', 'Gestión de apertura y cierre de caja')

@section('content')
<div class="space-y-6">
    @if($currentRegister)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Caja Actual</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500">Monto de Apertura</p>
                    <p class="text-xl font-bold text-gray-800">${{ number_format($currentRegister->opening_amount, 0, ',', '.') }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500">Fecha de Apertura</p>
                    <p class="text-xl font-bold text-gray-800">{{ $currentRegister->opened_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500">Estado</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        Abierta
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <form action="{{ route('cajas.cerrar', $currentRegister) }}" method="POST" class="bg-red-50 rounded-lg p-4">
                    @csrf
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

                <form action="#" method="POST" class="bg-yellow-50 rounded-lg p-4 opacity-50" title="Funcionalidad no disponible">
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
    @else
        <div class="bg-white rounded-lg shadow p-6 max-w-md mx-auto">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Abrir Caja</h2>
            <form action="{{ route('cajas.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="opening_amount" class="block text-sm font-medium text-gray-700 mb-1">Monto de Apertura</label>
                    <input type="number" name="opening_amount" id="opening_amount" step="0.01" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Ingrese el monto inicial">
                </div>
                <div class="mb-4">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
                    <textarea name="notes" id="notes" rows="3"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Notas adicionales (opcional)"></textarea>
                </div>
                <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                    Abrir Caja
                </button>
            </form>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Historial de Cajas</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Monto Apertura</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Monto Cierre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Ventas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Gastos</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diferencia</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Apertura</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cierre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($registers as $register)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $register->user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($register->opening_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($register->closing_amount !== null)
                                    ${{ number_format($register->closing_amount, 0, ',', '.') }}
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($register->total_sales ?? 0, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($register->total_expenses ?? 0, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm {{ ($register->difference ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                ${{ number_format($register->difference ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($register->status === 'abierta')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Abierta</span>
                                @elseif($register->status === 'cerrada')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Cerrada</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">{{ ucfirst($register->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $register->opened_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $register->closed_at ? $register->closed_at->format('d/m/Y H:i') : '—' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="{{ route('cajas.show', $register) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-6 py-4 text-center text-sm text-gray-500">No hay registros de caja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($registers->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $registers->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
