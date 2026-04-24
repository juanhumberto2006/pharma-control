<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>Receipt - {{ $sale->sale_number }}</title>
    <style>
        body { font-family: 'Courier New', monospace; max-width: 300px; margin: 0 auto; padding: 20px; font-size: 12px; }
        .header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
        .header h1 { margin: 0; font-size: 16px; }
        .header p { margin: 2px 0; font-size: 10px; }
        .info { margin-bottom: 10px; }
        .info p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { text-align: left; padding: 2px 0; font-size: 11px; }
        th { border-bottom: 1px solid #000; }
        .totals { border-top: 1px dashed #000; padding-top: 10px; }
        .totals p { margin: 2px 0; display: flex; justify-content: space-between; }
        .total-final { font-weight: bold; font-size: 14px; }
        .footer { text-align: center; border-top: 1px dashed #000; padding-top: 10px; margin-top: 10px; font-size: 10px; }
        @media print { body { padding: 0; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>Pharma Control</h1>
        <p>Sistema ERP/POS</p>
        <p>{{ __('messages.sale_receipt') ?? 'RECIBO' }}</p>
    </div>

    <div class="info">
        <p><strong>{{ __('messages.sale_number') }}:</strong> {{ $sale->sale_number }}</p>
        <p><strong>{{ __('messages.sale_date') }}:</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>{{ __('messages.sale_cashier') }}:</strong> {{ $sale->user->name }}</p>
        @if($sale->patient_name)
        <p><strong>{{ __('messages.sale_patient') }}:</strong> {{ $sale->patient_name }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>{{ __('messages.sale_item_product') }}</th>
                <th>{{ __('messages.sale_item_qty') }}</th>
                <th style="text-align:right">{{ __('messages.sale_item_subtotal') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->details as $detail)
            <tr>
                <td>{{ Str::limit($detail->product->name, 20) }}</td>
                <td>{{ $detail->quantity }}x${{ number_format($detail->unit_price, 0) }}</td>
                <td style="text-align:right">${{ number_format($detail->subtotal, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <p><span>{{ __('messages.sale_subtotal') }}:</span> <span>${{ number_format($sale->subtotal, 2) }}</span></p>
        <p><span>{{ __('messages.sale_tax') }}:</span> <span>${{ number_format($sale->tax, 2) }}</span></p>
        @if($sale->discount > 0)
        <p><span>{{ __('messages.sale_discount') }}:</span> <span>-${{ number_format($sale->discount, 2) }}</span></p>
        @endif
        <p class="total-final"><span>{{ __('messages.sale_total') }}:</span> <span>${{ number_format($sale->total, 2) }}</span></p>
        <p><span>{{ __('messages.sale_payment') }}:</span> <span>{{ $sale->payment_method_label }}</span></p>
    </div>

    <div class="footer">
        <p>{{ __('messages.app_name') }} - {{ __('messages.app_subtitle') }}</p>
        <p>{{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <script>window.print();</script>
</body>
</html>
