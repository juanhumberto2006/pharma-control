@extends('layouts.app')

@section('title', 'Detalle Orden de Compra')

@section('page-title', 'Detalle Orden de Compra')

@section('page-subtitle', $purchase->po_number)

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-bold text-gray-900">{{ $purchase->po_number }}</h2>
                    @php
                        $badgeColors = [
                            'pendiente' => 'bg-yellow-100 text-yellow-800',
                            'aprobada' => 'bg-blue-100 text-blue-800',
                            'recibida' => 'bg-green-100 text-green-800',
                            'cancelada' => 'bg-red-100 text-red-800',
                        ];
                        $colorClass = $badgeColors[$purchase->status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $colorClass }}">
                        {{ ucfirst($purchase->status) }}
                    </span>
                </div>
                <p class="mt-1 text-sm text-gray-500">Creada el {{ $purchase->created_at->format('d/m/Y H:i') }} por {{ $purchase->user->name }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('purchases.index') }}" class="inline-flex items-center px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-50">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Volver
                </a>
            </div>
        </div>

        {{-- Supplier Info --}}
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Proveedor</p>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ $purchase->supplier->name }}</p>
                @if($purchase->supplier->email)
                    <p class="text-sm text-gray-600">{{ $purchase->supplier->email }}</p>
                @endif
                @if($purchase->supplier->phone)
                    <p class="text-sm text-gray-600">{{ $purchase->supplier->phone }}</p>
                @endif
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Esperada</p>
                <p class="mt-1 text-sm text-gray-900">{{ $purchase->expected_date ? $purchase->expected_date->format('d/m/Y') : 'No especificada' }}</p>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</p>
                <p class="mt-1">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $colorClass }}">
                        {{ ucfirst($purchase->status) }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    {{-- Items Table --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Productos</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Cantidad</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Costo Unitario</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Recibido</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($purchase->items as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->product->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700 text-right">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700 text-right">${{ number_format($item->unit_cost, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 text-right">${{ number_format($item->quantity * $item->unit_cost, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700 text-right">
                                @if($purchase->status === 'recibida')
                                    {{ $item->received_quantity ?? $item->quantity }}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex justify-end">
                <div class="w-72 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal:</span>
                        <span class="font-medium text-gray-900">${{ number_format($purchase->subtotal ?? $purchase->items->sum(fn($i) => $i->quantity * $i->unit_cost), 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">IVA (19%):</span>
                        <span class="font-medium text-gray-900">${{ number_format($purchase->tax ?? (($purchase->subtotal ?? $purchase->items->sum(fn($i) => $i->quantity * $i->unit_cost)) * 0.19), 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-base pt-2 border-t border-gray-300">
                        <span class="font-semibold text-gray-900">Total:</span>
                        <span class="font-bold text-gray-900">${{ number_format($purchase->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions based on status --}}
    @if(in_array($purchase->status, ['pendiente', 'aprobada']))
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Acciones</h3>
            <div class="flex flex-wrap gap-3">
                @if($purchase->status === 'pendiente')
                    <form action="{{ route('purchases.approve', $purchase) }}" method="POST" onsubmit="return confirm('¿Aprobar esta orden de compra?')">
                        @csrf
                        @method('POST')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Aprobar Orden
                        </button>
                    </form>
                @endif

                <button type="button" id="showReceiveForm" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Recibir Mercancía
                </button>

                <form action="{{ route('purchases.cancel', $purchase) }}" method="POST" onsubmit="return confirm('¿Cancelar esta orden de compra? Esta acción no se puede deshacer.')">
                    @csrf
                    @method('POST')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancelar Orden
                    </button>
                </form>
            </div>

            {{-- Receive Form (hidden by default) --}}
            <form action="{{ route('purchases.receive', $purchase) }}" method="POST" id="receiveForm" class="mt-6 hidden">
                @csrf
                @method('POST')
                <div class="border border-gray-200 rounded-lg p-4">
                    <h4 class="text-base font-medium text-gray-900 mb-4">Registrar Recepción de Mercancía</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                                    <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Cantidad</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nº Lote</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Fabricación</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Vencimiento</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($purchase->items as $index => $item)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ $item->product->name }}
                                            <input type="hidden" name="items[{{ $index }}][item_id]" value="{{ $item->id }}">
                                        </td>
                                        <td class="px-4 py-3 text-sm text-center text-gray-700">
                                            <input type="number" name="items[{{ $index }}][received_quantity]" value="{{ $item->quantity - $item->received_quantity }}" min="0" max="{{ $item->quantity - $item->received_quantity }}" class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm text-center">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" name="items[{{ $index }}][batch_number]" required placeholder="Ej: LOTE-001" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="date" name="items[{{ $index }}][manufacture_date]" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="date" name="items[{{ $index }}][expiration_date]" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Confirmar Recepción
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif

    {{-- Received Info --}}
    @if($purchase->status === 'recibida')
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Información de Recepción</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de Recepción</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $purchase->received_at ? $purchase->received_at->format('d/m/Y H:i') : 'No registrada' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Recibido por</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $purchase->receivedBy->name ?? 'No registrado' }}</p>
                </div>
            </div>

            {{-- Linked Batches --}}
            @if($purchase->batches && $purchase->batches->count() > 0)
                <div class="mt-6">
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Lotes Registrados</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nº Lote</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cantidad</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Fabricación</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Vencimiento</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($purchase->batches as $batch)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $batch->product->name }}</td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $batch->batch_number }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $batch->quantity }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $batch->manufacture_date ? $batch->manufacture_date->format('d/m/Y') : '—' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $batch->expiration_date ? $batch->expiration_date->format('d/m/Y') : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Notes --}}
    @if($purchase->notes)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-3">Notas</h3>
            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $purchase->notes }}</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const showReceiveBtn = document.getElementById('showReceiveForm');
        const receiveForm = document.getElementById('receiveForm');

        if (showReceiveBtn && receiveForm) {
            showReceiveBtn.addEventListener('click', function () {
                receiveForm.classList.toggle('hidden');
                if (!receiveForm.classList.contains('hidden')) {
                    receiveForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        }
    });
</script>
@endpush
