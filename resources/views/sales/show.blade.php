@extends('layouts.app')

@section('title', __('messages.sale_title') . ' - Pharma Control')
@section('page-title', __('messages.sale_title'))
@section('page-subtitle', $sale->sale_number)

@section('content')
<div class="max-w-4xl space-y-6">
    <!-- Sale Info -->
    <div class="bg-white rounded-xl p-6 border border-gray-200">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div>
                <p class="text-sm text-gray-500">{{ __('messages.sale_number') }}</p>
                <p class="text-lg font-bold text-blue-600">{{ $sale->sale_number }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">{{ __('messages.sale_date') }}</p>
                <p class="text-lg font-semibold text-gray-900">{{ $sale->created_at->format('M d, Y h:i A') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">{{ __('messages.sale_cashier') }}</p>
                <p class="text-lg font-semibold text-gray-900">{{ $sale->user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">{{ __('messages.sale_status') }}</p>
                <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $sale->status === 'completada' ? 'bg-green-100 text-green-800' : ($sale->status === 'anulada' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                    {{ $sale->status_label }}
                </span>
            </div>
        </div>
        @if($sale->patient_name)
        <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500">{{ __('messages.sale_patient') }}</p>
                <p class="text-sm font-medium text-gray-900">{{ $sale->patient_name }}</p>
            </div>
            @if($sale->patient_id)
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="text-sm font-medium text-gray-900">{{ $sale->patient_id }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>

    <!-- Products -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
            <h3 class="text-sm font-semibold text-gray-700">{{ __('messages.sale_products') }}</h3>
        </div>
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-3 font-medium">{{ __('messages.sale_item_product') }}</th>
                    <th class="px-6 py-3 font-medium">{{ __('messages.sale_item_batch') }}</th>
                    <th class="px-6 py-3 font-medium">{{ __('messages.sale_item_qty') }}</th>
                    <th class="px-6 py-3 font-medium">{{ __('messages.sale_item_price') }}</th>
                    <th class="px-6 py-3 font-medium">{{ __('messages.sale_item_subtotal') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($sale->details as $detail)
                <tr>
                    <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $detail->product->name }}</td>
                    <td class="px-6 py-3 text-sm font-mono text-gray-600">{{ $detail->batch->batch_number }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $detail->quantity }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">${{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-sm font-medium text-gray-900">${{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Totals -->
    <div class="bg-white rounded-xl p-6 border border-gray-200">
        <div class="max-w-sm ml-auto space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">{{ __('messages.sale_subtotal') }}</span>
                <span class="font-medium">${{ number_format($sale->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">{{ __('messages.sale_tax') }}</span>
                <span class="font-medium">${{ number_format($sale->tax, 0, ',', '.') }}</span>
            </div>
            @if($sale->discount > 0)
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">{{ __('messages.sale_discount') }}</span>
                <span class="font-medium text-red-600">-${{ number_format($sale->discount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="border-t pt-3 flex justify-between">
                <span class="font-semibold text-gray-900">{{ __('messages.sale_total') }}</span>
                <span class="text-xl font-bold text-green-600">${{ number_format($sale->total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">{{ __('messages.sale_payment') }}</span>
                <span class="font-medium">{{ $sale->payment_method_label }}</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex gap-3">
        <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            {{ __('messages.sale_print') }}
        </a>
        @if($sale->status === 'completada' && !auth()->user()->isCajero())
        <form method="POST" action="{{ route('sales.cancel', $sale) }}" onsubmit="return confirm('{{ __('messages.sale_confirm_cancel') }}')" class="inline">
            @csrf
            <button type="submit" class="px-5 py-2.5 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                {{ __('messages.sale_cancel') }}
            </button>
        </form>
        @endif
        <a href="{{ route('sales.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors text-sm">{{ __('messages.sale_back') }}</a>
    </div>
</div>
@endsection
