@extends('layouts.app')

@section('title', 'Detalle de Caja')

@section('page-title', 'Detalle de Caja')

@section('page-subtitle', $caja->nombre . ($caja->ubicacion ? ' — ' . $caja->ubicacion : ''))

@section('content')
@php
    $money = fn ($v) => '$' . number_format((float) ($v ?? 0), 0, ',', '.');
@endphp
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">{{ $caja->nombre }}</h2>
                <p class="text-sm text-gray-500">Asignada a: {{ $caja->usuarioAsignado->name ?? 'Sin asignar' }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
                @if($caja->is_open)
                    <span class="px-3 py-1 rounded-full font-medium bg-green-100 text-green-800">Abierta</span>
                @else
                    <span class="px-3 py-1 rounded-full font-medium bg-gray-100 text-gray-800">Cerrada</span>
                @endif
                @if($caja->opened_at)
                    <span>Apertura: {{ $caja->opened_at->format('d/m/Y H:i') }} ({{ $caja->abiertaPor->name ?? '-' }})</span>
                @endif
                @if($caja->closed_at && !$caja->is_open)
                    <span>Cierre: {{ $caja->closed_at->format('d/m/Y H:i') }} ({{ $caja->cerradaPor->name ?? '-' }})</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Monto inicial</p>
                <p class="text-lg font-bold text-gray-800">{{ $money($caja->monto_inicial) }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Total ventas</p>
                <p class="text-lg font-bold text-gray-800">{{ $money($caja->total_ventas) }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Efectivo</p>
                <p class="text-lg font-bold text-gray-800">{{ $money($caja->total_efectivo) }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Tarjeta / Transferencia</p>
                <p class="text-lg font-bold text-gray-800">{{ $money($caja->total_tarjeta) }} / {{ $money($caja->total_transferencia) }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Efectivo esperado</p>
                <p class="text-lg font-bold text-gray-800">{{ $money($caja->efectivo_esperado) }}</p>
            </div>
            @if(!$caja->is_open && $caja->conteo_efectivo_cierre !== null)
                <div class="rounded-lg p-4 {{ $caja->difference >= 0 ? 'bg-green-50' : 'bg-red-50' }}">
                    <p class="text-sm {{ $caja->difference >= 0 ? 'text-green-600' : 'text-red-600' }}">Conteo / Diferencia</p>
                    <p class="text-lg font-bold {{ $caja->difference >= 0 ? 'text-green-700' : 'text-red-700' }}">
                        {{ $money($caja->conteo_efectivo_cierre) }} / {{ $money($caja->difference) }}
                    </p>
                </div>
            @endif
        </div>

        @if($caja->observaciones_cierre)
            <p class="mt-4 text-sm text-gray-600"><span class="font-medium">Observaciones de cierre:</span> {{ $caja->observaciones_cierre }}</p>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Ventas del turno</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Venta</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendedor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pago</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($ventas as $venta)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="{{ route('sales.show', $venta) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">{{ $venta->sale_number }}</a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $venta->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $venta->payment_method_label }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm {{ $venta->status === 'anulada' ? 'text-red-600' : 'text-gray-900' }}">{{ $venta->status_label }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-gray-900">{{ $money($venta->total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">No hay ventas en este turno.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Movimientos de caja</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Monto</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($movimientos as $mov)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mov->tipo_label }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $mov->descripcion }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mov->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-gray-900">{{ $money($mov->monto) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Sin movimientos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <a href="{{ route('cajas.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors text-sm">Volver a cajas</a>
    </div>
</div>
@endsection
