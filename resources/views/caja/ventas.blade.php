@extends('layouts.app')

@section('title', 'Mis Ventas - ' . $caja->nombre)

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Mis Ventas de Hoy</h2>
            <p class="text-sm text-gray-500">{{ $caja->nombre }} - {{ now()->format('d M Y') }}</p>
        </div>
        <a href="{{ route('caja.pos') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
            Volver a Mi Caja
        </a>
    </div>

    @if($ventas->isEmpty())
    <div class="text-center py-12 bg-white rounded-xl border">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No hay ventas hoy</h3>
        <p class="mt-1 text-sm text-gray-500">Aún no has procesado ninguna venta.</p>
    </div>
    @else
    <div class="bg-white rounded-xl border overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr class="text-left text-xs text-gray-500 uppercase">
                    <th class="px-6 py-3">Venta</th>
                    <th class="px-6 py-3">Hora</th>
                    <th class="px-6 py-3">Método</th>
                    <th class="px-6 py-3 text-right">Total</th>
                    <th class="px-6 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($ventas as $venta)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <span class="font-medium text-gray-900">{{ $venta->sale_number }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $venta->created_at->format('h:i A') }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($venta->payment_method === 'efectivo') bg-green-100 text-green-800
                            @elseif($venta->payment_method === 'tarjeta') bg-blue-100 text-blue-800
                            @else bg-purple-100 text-purple-800 @endif">
                            {{ ucfirst($venta->payment_method) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right font-bold text-gray-900">
                        ${{ number_format($venta->total, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('sales.receipt', $venta) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                            Ver Recibo
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex justify-between items-center bg-white rounded-xl border p-4">
        <div>
            <p class="text-sm text-gray-500">Total de ventas</p>
            <p class="text-2xl font-bold text-gray-800">{{ $ventas->count() }}</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-500">Total vendido</p>
            <p class="text-2xl font-bold text-green-600">${{ number_format($ventas->sum('total'), 0, ',', '.') }}</p>
        </div>
    </div>
    @endif
</div>
@endsection
