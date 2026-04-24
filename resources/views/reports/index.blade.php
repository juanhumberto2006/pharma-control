@extends('layouts.app')

@section('title', 'Reportes - Pharma Control')
@section('page-title', 'Reportes')
@section('page-subtitle', 'Informes financieros y sanitarios')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-xl p-5 border border-gray-200">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha Inicio</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha Fin</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Generar Reporte
            </button>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Ventas</p>
                <p class="text-2xl font-bold text-gray-900">${{ number_format($totalSales, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Transacciones</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalTransactions }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Promedio por Venta</p>
                <p class="text-2xl font-bold text-gray-900">${{ $totalTransactions > 0 ? number_format($totalSales / $totalTransactions, 0, ',', '.') : '0' }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sales Table -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                <h3 class="text-sm font-semibold text-gray-700">Detalle de Ventas</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-3 font-medium">Nº Venta</th>
                            <th class="px-4 py-3 font-medium">Cajero</th>
                            <th class="px-4 py-3 font-medium">Total</th>
                            <th class="px-4 py-3 font-medium">Método</th>
                            <th class="px-4 py-3 font-medium">Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($sales as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono text-blue-600">{{ $sale->sale_number }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $sale->user->name }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">${{ number_format($sale->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700">{{ $sale->payment_method_label }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400 text-sm">No hay ventas en el período seleccionado</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($sales->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $sales->withQueryString()->links() }}
            </div>
            @endif
        </div>

        <!-- Side Panels -->
        <div class="space-y-6">
            <!-- Top Products -->
            <div class="bg-white rounded-xl p-5 border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Productos Más Vendidos</h3>
                <div class="space-y-3">
                    @forelse($topProducts as $index => $item)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 bg-blue-100 text-blue-600 text-xs font-bold rounded-full flex items-center justify-center">{{ $index + 1 }}</span>
                            <span class="text-sm text-gray-700">{{ $item->name }}</span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ $item->total_qty }} uds</p>
                            <p class="text-xs text-gray-500">${{ number_format($item->total_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 text-center py-4">No hay datos</p>
                    @endforelse
                </div>
            </div>

            <!-- Sanitary Alerts -->
            <div class="bg-white rounded-xl p-5 border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Alertas Sanitarias</h3>
                <div class="space-y-3">
                    @forelse($expiredBatches as $batch)
                    <div class="flex items-start gap-3 p-2 bg-red-50 rounded-lg">
                        <svg class="w-4 h-4 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-xs font-medium text-red-800">{{ $batch->product->name }}</p>
                            <p class="text-xs text-red-600">Lote: {{ $batch->batch_number }} | Stock: {{ $batch->current_stock }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-green-600 text-center py-4 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Sin alertas sanitarias
                    </p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
