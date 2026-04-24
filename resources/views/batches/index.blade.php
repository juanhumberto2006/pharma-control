@extends('layouts.app')

@section('title', 'Lotes - Pharma Control')
@section('page-title', 'Control de Lotes')
@section('page-subtitle', 'Gestión FEFO y trazabilidad de medicamentos')

@section('content')
<div class="space-y-6">
    <!-- FEFO Alerts -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-red-50 rounded-xl p-5 border border-red-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-red-600 font-medium">Expired Items</p>
                <p class="text-2xl font-bold text-red-800">{{ $expiredCount }}</p>
            </div>
        </div>
        <div class="bg-yellow-50 rounded-xl p-5 border border-yellow-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-yellow-600 font-medium">FEFO Critical</p>
                <p class="text-2xl font-bold text-yellow-800">{{ $fefoCritical }}</p>
            </div>
        </div>
        <div class="bg-blue-50 rounded-xl p-5 border border-blue-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-blue-600 font-medium">Verified Batches</p>
                <p class="text-2xl font-bold text-blue-800">{{ $verifiedCount }} / {{ $totalBatches }}</p>
            </div>
        </div>
        <div class="bg-green-50 rounded-xl p-5 border border-green-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-green-600 font-medium">Compliance Status</p>
                <p class="text-2xl font-bold text-green-800">{{ $totalBatches > 0 ? round(($verifiedCount / $totalBatches) * 100) : 0 }}%</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl p-5 border border-gray-200">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="min-w-[180px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Producto</label>
                <select name="product" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Todos</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ request('product') == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-[180px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Proveedor</label>
                <select name="supplier" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Todos</option>
                    @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ request('supplier') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-[180px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Todos</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Vencidos</option>
                    <option value="critical" {{ request('status') === 'critical' ? 'selected' : '' }}>Crítico (≤30 días)</option>
                    <option value="warning" {{ request('status') === 'warning' ? 'selected' : '' }}>Próximo (≤90 días)</option>
                    <option value="healthy" {{ request('status') === 'healthy' ? 'selected' : '' }}>Saludable</option>
                </select>
            </div>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Filtrar
            </button>
            <a href="{{ route('batches.index') }}" class="px-5 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                Limpiar
            </a>
            @if(auth()->user()->isAdmin() || auth()->user()->isFarmaceutico())
            <a href="{{ route('batches.create') }}" class="px-5 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nuevo Lote
            </a>
            @endif
        </form>
    </div>

    <!-- Batches Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                        <th class="px-6 py-4 font-medium">Nº Lote</th>
                        <th class="px-6 py-4 font-medium">Producto</th>
                        <th class="px-6 py-4 font-medium">Proveedor</th>
                        <th class="px-6 py-4 font-medium">Stock</th>
                        <th class="px-6 py-4 font-medium">Fecha Vencimiento</th>
                        <th class="px-6 py-4 font-medium">Días Restantes</th>
                        <th class="px-6 py-4 font-medium">Estado</th>
                        <th class="px-6 py-4 font-medium">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($batches as $batch)
                    <tr class="hover:bg-gray-50 {{ $batch->is_expired ? 'bg-red-50' : '' }}">
                        <td class="px-6 py-4 text-sm font-mono text-blue-600">{{ $batch->batch_number }}</td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $batch->product->name }}</p>
                                <p class="text-xs text-gray-500">{{ $batch->product->presentation ?? '' }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $batch->supplier->name }}</td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold {{ $batch->current_stock <= 0 ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $batch->current_stock }} / {{ $batch->quantity }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $batch->expiration_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold {{ $batch->days_to_expiry < 0 ? 'text-red-600' : ($batch->days_to_expiry <= 30 ? 'text-yellow-600' : 'text-green-600') }}">
                                {{ $batch->days_to_expiry < 0 ? 'Vencido (' . abs($batch->days_to_expiry) . 'd)' : $batch->days_to_expiry . ' días' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $batch->expiry_status_color }}">
                                {{ $batch->expiry_status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @if(!$batch->is_verified && (auth()->user()->isAdmin() || auth()->user()->isFarmaceutico()))
                                <form method="POST" action="{{ route('batches.verify', $batch) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-green-600 rounded hover:bg-green-50" title="Verificar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </button>
                                </form>
                                @endif
                                @if($batch->is_verified)
                                <span class="p-1.5 text-green-500" title="Verificado por {{ $batch->verifiedBy?->name ?? 'N/A' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <p class="text-sm">No se encontraron lotes</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($batches->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $batches->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
