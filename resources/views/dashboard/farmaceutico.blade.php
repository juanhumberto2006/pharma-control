@extends('layouts.app')

@section('title', 'Panel Farmacéutico - Pharma Control')
@section('page-title', 'Panel del Farmacéutico')
@section('page-subtitle', 'Control de inventario y dispensación')

@section('content')
<div class="space-y-6">
    <!-- Top Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Ventas Hoy -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Ventas Hoy</p>
            <p class="text-2xl font-bold text-gray-900">${{ number_format($todaySales, 0, ',', '.') }} COP</p>
        </div>

        <!-- Transacciones Hoy -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Transacciones Hoy</p>
            <p class="text-2xl font-bold text-gray-900">{{ $todayCount }}</p>
        </div>

        <!-- Productos Activos -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Productos Activos</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</p>
        </div>

        <!-- Lotes Vigentes -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Lotes Vigentes</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalBatches }}</p>
        </div>
    </div>

    <!-- Main Content: 2 Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Alertas Sanitarias -->
        <div class="lg:col-span-2 bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Alertas Sanitarias</h3>
            </div>

            <div class="space-y-4">
                <!-- Lotes Vencidos (Red) -->
                <div>
                    <h4 class="text-sm font-semibold text-red-700 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Lotes Vencidos
                    </h4>
                    @forelse($expiredBatches as $batch)
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-100 mb-2">
                        <div>
                            <p class="text-sm font-medium text-red-800">{{ $batch->product->name }}</p>
                            <p class="text-xs text-red-600">Lote: {{ $batch->batch_number }}</p>
                        </div>
                        <span class="text-xs font-semibold text-red-700 bg-red-100 px-2 py-1 rounded-full">Stock: {{ $batch->stock }}</span>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 py-2">No hay lotes vencidos</p>
                    @endforelse
                </div>

                <!-- Próximos a Vencer (Yellow) -->
                <div>
                    <h4 class="text-sm font-semibold text-yellow-700 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Próximos a Vencer
                    </h4>
                    @forelse($expiringSoon as $batch)
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border border-yellow-100 mb-2">
                        <div>
                            <p class="text-sm font-medium text-yellow-800">{{ $batch->product->name }}</p>
                            <p class="text-xs text-yellow-600">Lote: {{ $batch->batch_number }}</p>
                        </div>
                        <span class="text-xs font-semibold text-yellow-700 bg-yellow-100 px-2 py-1 rounded-full">{{ $batch->days_to_expiry }} días</span>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 py-2">No hay lotes próximos a vencer</p>
                    @endforelse
                </div>

                <!-- Stock Bajo (Orange) -->
                <div>
                    <h4 class="text-sm font-semibold text-orange-700 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        Stock Bajo
                    </h4>
                    @forelse($lowStockProducts as $product)
                    <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg border border-orange-100 mb-2">
                        <div>
                            <p class="text-sm font-medium text-orange-800">{{ $product->name }}</p>
                            <p class="text-xs text-orange-600">Stock actual: {{ $product->total_stock }}</p>
                        </div>
                        <span class="text-xs font-semibold text-orange-700 bg-orange-100 px-2 py-1 rounded-full">Mínimo: {{ $product->min_stock }}</span>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 py-2">No hay productos con stock bajo</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="space-y-6">
            <!-- Lotes por Verificar -->
            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 bg-indigo-50 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-gray-800">Lotes por Verificar</h3>
                </div>
                <div class="space-y-3">
                    @forelse($unverifiedBatches as $batch)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $batch->product->name }}</p>
                            <p class="text-xs text-gray-500">Lote: {{ $batch->batch_number }}</p>
                        </div>
                        <a href="{{ route('batches.index') }}" class="text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors">
                            Verificar
                        </a>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 text-center py-3">No hay lotes pendientes de verificación</p>
                    @endforelse
                </div>
            </div>

            <!-- Recetas Pendientes -->
            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 bg-teal-50 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-gray-800">Recetas Pendientes</h3>
                </div>
                <div class="space-y-3">
                    @forelse($pendingPrescriptions as $prescription)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $prescription->prescription_number }}</p>
                            <p class="text-xs text-gray-500">{{ $prescription->patient->name ?? 'Paciente no asignado' }}</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 text-center py-3">No hay recetas pendientes</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="bg-white rounded-xl p-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Accesos Rápidos</h3>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <a href="{{ route('inventory.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-blue-50 hover:bg-blue-100 transition-colors">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span class="text-sm font-medium text-blue-700">Inventario</span>
            </a>
            <a href="{{ route('batches.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-purple-50 hover:bg-purple-100 transition-colors">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <span class="text-sm font-medium text-purple-700">Lotes</span>
            </a>
            <a href="{{ route('caja.pos') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-green-50 hover:bg-green-100 transition-colors">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
                <span class="text-sm font-medium text-green-700">POS (Ventas)</span>
            </a>
            <a href="{{ route('patients.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-orange-50 hover:bg-orange-100 transition-colors">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span class="text-sm font-medium text-orange-700">Pacientes</span>
            </a>
            <a href="{{ route('prescriptions.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-teal-50 hover:bg-teal-100 transition-colors">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="text-sm font-medium text-teal-700">Recetas</span>
            </a>
        </div>
    </div>
</div>
@endsection
