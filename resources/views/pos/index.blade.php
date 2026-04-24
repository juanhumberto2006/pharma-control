@extends('layouts.app')

@section('title', 'POS - Pharma Control')
@section('page-title', 'Punto de Venta')
@section('page-subtitle', 'Sistema de dispensación rápida')

@section('content')
<!-- Cash Register Status -->
@if(!$cashRegister)
<div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg flex items-center gap-3">
    <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
    <div class="flex-1">
        <p class="text-sm font-medium">No tienes una caja abierta</p>
        <p class="text-xs">Abre una caja antes de procesar ventas para un correcto arqueo.</p>
    </div>
    <a href="{{ route('cash-register.index') }}" class="px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 transition-colors">
        Abrir Caja
    </a>
</div>
@else
<div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-center gap-3">
    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <div class="flex-1">
        <p class="text-sm font-medium">Caja Abierta</p>
        <p class="text-xs">Monto inicial: ${{ number_format($cashRegister->opening_amount, 0, ',', '.') }} | Abierta: {{ $cashRegister->opened_at->format('h:i A') }}</p>
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6" id="pos-app">
    <!-- Left Column: Scanner & Product List -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Scanner Input -->
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <div class="flex gap-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <input type="text" id="barcode-input" placeholder="Escanear código de barras o buscar producto..." class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500" onkeyup="handleBarcodeInput(event)">
                </div>
                <button onclick="searchProduct()" class="px-6 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Buscar
                </button>
            </div>
        </div>

        <!-- Quick Search Results -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                <h3 class="text-sm font-semibold text-gray-700">Búsqueda Rápida</h3>
            </div>
            <div class="max-h-96 overflow-y-auto" id="product-list">
                <table class="w-full">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2 font-medium">Nombre del Producto</th>
                            <th class="px-4 py-2 font-medium">Stock Disponible</th>
                            <th class="px-4 py-2 font-medium">Lote</th>
                            <th class="px-4 py-2 font-medium">Exp</th>
                            <th class="px-4 py-2 font-medium">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50" id="products-tbody">
                        @foreach($products as $product)
                        @foreach($product->batches as $batch)
                        @if($batch->current_stock > 0 && !$batch->is_expired)
                        <tr class="hover:bg-gray-50 product-row" data-product-id="{{ $product->id }}" data-batch-id="{{ $batch->id }}" data-name="{{ strtolower($product->name) }}" data-code="{{ strtolower($product->product_code) }}" data-barcode="{{ strtolower($product->barcode ?? '') }}">
                            <td class="px-4 py-3">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->product_code }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm font-medium {{ $batch->current_stock <= 10 ? 'text-yellow-600' : 'text-green-600' }}">
                                {{ $batch->current_stock }}
                            </td>
                            <td class="px-4 py-3 text-xs font-mono text-gray-600">{{ $batch->batch_number }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs {{ $batch->days_to_expiry <= 30 ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
                                    {{ $batch->expiration_date->format('M d, Y') }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <button onclick="addToCart({{ $product->id }}, {{ $batch->id }}, '{{ addslashes($product->name) }}', '{{ $batch->batch_number }}', {{ $product->unit_price }}, {{ $batch->current_stock }}, {{ $batch->days_to_expiry }})" class="px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded hover:bg-green-700 transition-colors">
                                    + Agregar
                                </button>
                            </td>
                        </tr>
                        @endif
                        @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Active Transaction -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                <h3 class="text-sm font-semibold text-gray-700">Transacción Activa</h3>
            </div>
            <div class="p-5">
                <div id="cart-empty" class="text-center py-8 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                    </svg>
                    <p class="text-sm">Ningún producto seleccionado</p>
                </div>
                <div id="cart-items" class="space-y-3 hidden"></div>
            </div>
        </div>

        <!-- Cart Summary -->
        <div class="bg-white rounded-xl border border-gray-200 p-5" id="cart-summary" style="display:none;">
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium" id="cart-subtotal">$0</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">IVA (19%)</span>
                    <span class="font-medium" id="cart-tax">$0</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Descuento</span>
                    <input type="number" id="cart-discount" value="0" min="0" step="1" class="w-24 text-right text-sm border border-gray-300 rounded px-2 py-1" onchange="updateCartTotals()">
                </div>
                <div class="border-t pt-3 flex justify-between">
                    <span class="font-semibold text-gray-900">Total</span>
                    <span class="text-xl font-bold text-green-600" id="cart-total">$0</span>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Método de Pago</label>
                <select id="payment-method" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="efectivo">Efectivo</option>
                    <option value="tarjeta">Tarjeta</option>
                    <option value="transferencia">Transferencia</option>
                </select>
            </div>

            <!-- Patient Info -->
            <div class="mt-4 space-y-3">
                <input type="text" id="patient-name" placeholder="Nombre del paciente (opcional)" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                <input type="text" id="patient-id" placeholder="ID del paciente (opcional)" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>

            <!-- Process Sale Button -->
            <form method="POST" action="{{ route('pos.store') }}" id="sale-form" class="mt-4">
                @csrf
                <input type="hidden" name="payment_method" id="form-payment-method" value="efectivo">
                <input type="hidden" name="patient_name" id="form-patient-name">
                <input type="hidden" name="patient_id" id="form-patient-id">
                <input type="hidden" name="discount" id="form-discount" value="0">
                <div id="form-items"></div>
                <button type="submit" onclick="prepareSale()" class="w-full py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-colors flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Procesar Venta
                </button>
                <button type="button" onclick="clearCart()" class="w-full mt-2 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors text-sm">
                    Cancelar Venta
                </button>
            </form>
        </div>

        <!-- Patient Safety Check -->
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <div>
                    <p class="text-sm font-medium text-blue-800">Verificación de Seguridad</p>
                    <p class="text-xs text-blue-600 mt-1">El sistema aplica automáticamente la lógica FEFO. Los productos vencidos están bloqueados.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let cart = [];

    function formatCOP(value) {
        var parts = Math.round(value).toString().split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return '$' + parts.join('.');
    }

    function handleBarcodeInput(event) {
        if (event.key === 'Enter') {
            searchProduct();
        }
    }

    function searchProduct() {
        const query = document.getElementById('barcode-input').value.toLowerCase();
        const rows = document.querySelectorAll('.product-row');
        rows.forEach(row => {
            const name = row.dataset.name;
            const code = row.dataset.code;
            const barcode = row.dataset.barcode;
            if (name.includes(query) || code.includes(query) || barcode.includes(query) || query === '') {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function addToCart(productId, batchId, name, batchNumber, price, maxStock, daysToExpiry) {
        const existing = cart.find(item => item.batchId === batchId);
        if (existing) {
            if (existing.quantity < maxStock) {
                existing.quantity++;
            } else {
                alert('Stock máximo alcanzado para este lote.');
                return;
            }
        } else {
            cart.push({ productId, batchId, name, batchNumber, price, quantity: 1, maxStock, daysToExpiry });
        }
        renderCart();
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function updateQuantity(index, delta) {
        cart[index].quantity += delta;
        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        } else if (cart[index].quantity > cart[index].maxStock) {
            cart[index].quantity = cart[index].maxStock;
            alert('Stock máximo alcanzado.');
        }
        renderCart();
    }

    function renderCart() {
        const empty = document.getElementById('cart-empty');
        const items = document.getElementById('cart-items');
        const summary = document.getElementById('cart-summary');

        if (cart.length === 0) {
            empty.classList.remove('hidden');
            items.classList.add('hidden');
            summary.style.display = 'none';
            return;
        }

        empty.classList.add('hidden');
        items.classList.remove('hidden');
        summary.style.display = 'block';

        let html = '';
        cart.forEach((item, index) => {
            const expWarning = item.daysToExpiry <= 30 ? '<span class="text-xs text-red-600 font-medium ml-2">⚠ ' + item.daysToExpiry + 'd</span>' : '';
            html += '<div class="cart-item flex items-center gap-3 p-3 bg-gray-50 rounded-lg">';
            html += '<div class="flex-1 min-w-0">';
            html += '<p class="text-sm font-medium text-gray-900 truncate">' + item.name + expWarning + '</p>';
            html += '<p class="text-xs text-gray-500">' + item.batchNumber + ' | ' + formatCOP(item.price) + '</p>';
            html += '</div>';
            html += '<div class="flex items-center gap-1">';
            html += '<button onclick="updateQuantity(' + index + ', -1)" class="w-7 h-7 flex items-center justify-center bg-white border border-gray-300 rounded text-gray-600 hover:bg-gray-100 text-sm">-</button>';
            html += '<span class="w-8 text-center text-sm font-medium">' + item.quantity + '</span>';
            html += '<button onclick="updateQuantity(' + index + ', 1)" class="w-7 h-7 flex items-center justify-center bg-white border border-gray-300 rounded text-gray-600 hover:bg-gray-100 text-sm">+</button>';
            html += '</div>';
            html += '<button onclick="removeFromCart(' + index + ')" class="p-1 text-red-400 hover:text-red-600">';
            html += '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
            html += '</button>';
            html += '</div>';
        });
        items.innerHTML = html;
        updateCartTotals();
    }

    function updateCartTotals() {
        let subtotal = 0;
        cart.forEach(item => {
            subtotal += item.price * item.quantity;
        });
        const tax = subtotal * 0.19;
        const discount = parseFloat(document.getElementById('cart-discount').value) || 0;
        const total = subtotal + tax - discount;

        document.getElementById('cart-subtotal').textContent = formatCOP(subtotal);
        document.getElementById('cart-tax').textContent = formatCOP(tax);
        document.getElementById('cart-total').textContent = formatCOP(total);
    }

    function clearCart() {
        if (cart.length === 0) return;
        if (confirm('¿Cancelar la venta actual? Se perderán todos los productos seleccionados.')) {
            cart = [];
            renderCart();
        }
    }

    function prepareSale() {
        document.getElementById('form-payment-method').value = document.getElementById('payment-method').value;
        document.getElementById('form-patient-name').value = document.getElementById('patient-name').value;
        document.getElementById('form-patient-id').value = document.getElementById('patient-id').value;
        document.getElementById('form-discount').value = document.getElementById('cart-discount').value;

        let html = '';
        cart.forEach((item, index) => {
            html += '<input type="hidden" name="items[' + index + '][product_id]" value="' + item.productId + '">';
            html += '<input type="hidden" name="items[' + index + '][batch_id]" value="' + item.batchId + '">';
            html += '<input type="hidden" name="items[' + index + '][quantity]" value="' + item.quantity + '">';
        });
        document.getElementById('form-items').innerHTML = html;
    }
</script>
@endpush
@endsection
