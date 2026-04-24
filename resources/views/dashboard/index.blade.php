@extends('layouts.app')

@section('title', 'Dashboard - Pharma Control')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Panel de control clínico')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Sales Today -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full font-medium">+12%</span>
            </div>
            <p class="text-sm text-gray-500 mb-1">Total Sales Today</p>
            <p class="text-2xl font-bold text-gray-900">${{ number_format($todaySales, 0, ',', '.') }}</p>
        </div>

        <!-- Today's Dispenses -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded-full font-medium">{{ $todayCount }} hoy</span>
            </div>
            <p class="text-sm text-gray-500 mb-1">Dispensaciones Hoy</p>
            <p class="text-2xl font-bold text-gray-900">{{ $todayCount }}</p>
        </div>

        <!-- Total Products -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <span class="text-xs text-purple-600 bg-purple-50 px-2 py-1 rounded-full font-medium">Activos</span>
            </div>
            <p class="text-sm text-gray-500 mb-1">Productos Activos</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</p>
        </div>

        <!-- Active Batches -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <span class="text-xs text-orange-600 bg-orange-50 px-2 py-1 rounded-full font-medium">Vigentes</span>
            </div>
            <p class="text-sm text-gray-500 mb-1">Lotes Vigentes</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalBatches }}</p>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Weekly Sales Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Weekly Sales Trend</h3>
                    <p class="text-sm text-gray-500">Tendencia de ventas semanal</p>
                </div>
                <div class="flex gap-2">
                    <span class="text-xs bg-blue-50 text-blue-600 px-3 py-1 rounded-full font-medium">Semana actual</span>
                </div>
            </div>
            <div class="chart-container flex items-end justify-between gap-2 px-4" style="height: 200px;">
                @foreach($weeklySales as $day)
                @php
                    $maxSales = collect($weeklySales)->max('total');
                    $height = $maxSales > 0 ? ($day['total'] / $maxSales) * 180 : 0;
                @endphp
                <div class="flex-1 flex flex-col items-center gap-2">
                    <span class="text-xs font-medium text-gray-600">${{ number_format($day['total'], 0, ',', '.') }}</span>
                    <div class="w-full rounded-t-md transition-all duration-500 {{ $loop->last ? 'bg-blue-600' : 'bg-blue-200' }}" style="height: {{ max($height, 8) }}px;"></div>
                    <span class="text-xs text-gray-500">{{ $day['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Navigation -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Navigation</h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('inventory.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-blue-50 hover:bg-blue-100 transition-colors">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span class="text-xs font-medium text-blue-700">Inventario</span>
                </a>
                <a href="{{ route('reports.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-green-50 hover:bg-green-100 transition-colors">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="text-xs font-medium text-green-700">Facturas</span>
                </a>
                <a href="{{ route('inventory.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-purple-50 hover:bg-purple-100 transition-colors">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                    <span class="text-xs font-medium text-purple-700">Formulario</span>
                </a>
                <a href="{{ route('reports.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-orange-50 hover:bg-orange-100 transition-colors">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="text-xs font-medium text-orange-700">Analytics</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Critical Alerts & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Critical Alerts -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Critical Alerts</h3>
            <div class="space-y-3">
                @forelse($expiredBatches as $batch)
                <div class="flex items-start gap-3 p-3 bg-red-50 rounded-lg border border-red-100">
                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-red-800">{{ $batch->product->name }} - EXPIRED</p>
                        <p class="text-xs text-red-600">{{ $batch->batch_number }} | Exp: {{ $batch->expiration_date->format('M d, Y') }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">No hay lotes vencidos</p>
                @endforelse

                @foreach($expiringSoon->take(3) as $batch)
                <div class="flex items-start gap-3 p-3 bg-yellow-50 rounded-lg border border-yellow-100">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-yellow-800">{{ $batch->product->name }} - EXPIRING SOON</p>
                        <p class="text-xs text-yellow-600">{{ $batch->batch_number }} | {{ $batch->days_to_expiry }} días restantes</p>
                    </div>
                </div>
                @endforeach

                @foreach($lowStockProducts->take(2) as $product)
                <div class="flex items-start gap-3 p-3 bg-orange-50 rounded-lg border border-orange-100">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-orange-800">{{ $product->name }} - LOW STOCK</p>
                        <p class="text-xs text-orange-600">{{ $product->total_stock }} unidades | Mínimo: {{ $product->min_stock }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Dispensing Activity -->
        <div class="lg:col-span-2 bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Recent Dispensing Activity</h3>
                <a href="{{ route('reports.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Ver todo</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                            <th class="pb-3 font-medium">ID Venta</th>
                            <th class="pb-3 font-medium">Cajero</th>
                            <th class="pb-3 font-medium">Paciente</th>
                            <th class="pb-3 font-medium">Total</th>
                            <th class="pb-3 font-medium">Hora</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentSales as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 text-sm font-medium text-blue-600">{{ $sale->sale_number }}</td>
                            <td class="py-3 text-sm text-gray-600">{{ $sale->user->name }}</td>
                            <td class="py-3 text-sm text-gray-600">{{ $sale->patient_name ?? 'General' }}</td>
                            <td class="py-3 text-sm font-medium text-gray-900">${{ number_format($sale->total, 0, ',', '.') }}</td>
                            <td class="py-3 text-sm text-gray-500">{{ $sale->created_at->format('h:i A') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-sm text-gray-400">No hay ventas registradas hoy</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
