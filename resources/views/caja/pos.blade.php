@extends('layouts.app')

@section('title', 'Mi Caja - Pharma Control')
@section('page-title', strtoupper($caja->nombre))
@section('page-subtitle', $caja->usuarioAsignado?->name ?? '')

@section('content')
<!-- Cash Register Header - Very Compact -->
<div class="bg-gradient-to-r from-green-600 to-green-700 rounded-lg p-3 text-white mb-1">
    <div class="flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
            <span class="font-medium text-sm">ABIERTA</span>
            <span class="text-xs text-green-100 ml-1">desde {{ $caja->opened_at?->format('h:i A') }}</span>
        </div>
        <div class="text-right">
            <p class="text-lg font-bold">${{ number_format($caja->total_ventas, 0, ',', '.') }}</p>
            <p class="text-xs text-green-100">Ventas del día</p>
        </div>
    </div>
    <div class="flex gap-4 mt-2 pt-2 border-t border-green-500 text-center text-xs">
        <div class="flex-1">
            <p class="font-bold">${{ number_format($caja->total_efectivo, 0, ',', '.') }}</p>
            <p class="text-green-100">Efectivo</p>
        </div>
        <div class="flex-1">
            <p class="font-bold">${{ number_format($caja->total_tarjeta, 0, ',', '.') }}</p>
            <p class="text-green-100">Tarjeta</p>
        </div>
        <div class="flex-1">
            <p class="font-bold">${{ number_format($caja->total_transferencia, 0, ',', '.') }}</p>
            <p class="text-green-100">Transferencia</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-3" id="pos-app">
    <!-- Left Column: Scanner & Product List -->
    <div class="lg:col-span-2 space-y-3">
        <!-- Scanner Input -->
        <div class="bg-white rounded-lg p-3 border border-gray-200">
            <div class="flex gap-2">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <input type="text" id="barcode-input" placeholder="Escanear código de barras o buscar producto..." class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500" onkeyup="handleBarcodeInput(event)">
                </div>
                <button onclick="searchProduct()" class="px-4 py-2 bg-green-600 text-white font-medium rounded hover:bg-green-700 transition-colors text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Buscar
                </button>
            </div>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="text-sm font-semibold text-gray-700">Productos Disponibles</h3>
                <span class="text-xs text-gray-500">{{ $productos->count() }} productos</span>
            </div>
            <div class="max-h-[500px] overflow-y-auto" id="product-list">
                <table class="w-full">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2 font-medium">Producto</th>
                            <th class="px-4 py-2 font-medium">Stock</th>
                            <th class="px-4 py-2 font-medium">Lote</th>
                            <th class="px-4 py-2 font-medium">Vence</th>
                            <th class="px-4 py-2 font-medium">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50" id="products-tbody">
                        @foreach($productos as $product)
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
                                <button onclick="addToCart({{ $product->id }}, {{ $batch->id }}, {{ Js::from($product->name) }}, {{ Js::from($batch->batch_number) }}, {{ (float) $product->unit_price }}, {{ $batch->current_stock }}, {{ $batch->days_to_expiry }})" class="px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded hover:bg-green-700 transition-colors">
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

    <!-- Right Column: Cart -->
    <div class="space-y-6">
        <!-- Cart -->
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800">Carrito de Ventas</h3>
            </div>
            <div id="cart-items" class="max-h-80 overflow-y-auto divide-y divide-gray-100">
                <div class="p-8 text-center text-gray-400 text-sm">
                    Agrega productos escaneándolos o buscándolos
                </div>
            </div>
            <div class="border-t border-gray-100 p-5 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium" id="cart-subtotal">$0</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">IVA (19%)</span>
                    <span class="font-medium" id="cart-tax">$0</span>
                </div>
                <div class="flex justify-between text-lg font-bold pt-3 border-t">
                    <span>Total</span>
                    <span id="cart-total">$0</span>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <form id="sale-form" action="{{ route('caja.venta') }}" method="POST">
            @csrf
            <input type="hidden" name="items" id="cart-items-json">
            <input type="hidden" name="payment_method" id="payment-method">
            <input type="hidden" name="discount" id="discount-value" value="0">

            <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                <h3 class="font-semibold text-gray-800">Método de Pago</h3>
                
                <div class="grid grid-cols-3 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment" value="efectivo" class="peer sr-only" checked>
                        <div class="px-4 py-3 rounded-lg border-2 border-gray-200 text-center peer-checked:border-green-500 peer-checked:bg-green-50 hover:bg-gray-50 transition-colors">
                            <svg class="w-6 h-6 mx-auto text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="text-sm font-medium">Efectivo</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment" value="tarjeta" class="peer sr-only">
                        <div class="px-4 py-3 rounded-lg border-2 border-gray-200 text-center peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:bg-gray-50 transition-colors">
                            <svg class="w-6 h-6 mx-auto text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            <span class="text-sm font-medium">Tarjeta</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment" value="transferencia" class="peer sr-only">
                        <div class="px-4 py-3 rounded-lg border-2 border-gray-200 text-center peer-checked:border-purple-500 peer-checked:bg-purple-50 hover:bg-gray-50 transition-colors">
                            <svg class="w-6 h-6 mx-auto text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                            <span class="text-sm font-medium">Transfer</span>
                        </div>
                    </label>
                </div>

                <button type="button" onclick="processSale()" class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-lg font-bold text-lg flex items-center justify-center gap-2 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Procesar Venta
                </button>
            </div>
        </form>

        <!-- Quick Actions -->
        <div class="flex gap-2">
            <a href="{{ route('caja.ventas') }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-lg text-sm text-center">
                Mis Ventas
            </a>
            <form action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full bg-gray-800 hover:bg-gray-900 text-white py-2 rounded-lg text-sm">
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>
</div>

<script>
let cart = [];

function handleBarcodeInput(event) {
    if (event.key === 'Enter') {
        searchProduct();
    }
}

function searchProduct() {
    const query = document.getElementById('barcode-input').value.toLowerCase();
    if (query.length < 2) return;

    const rows = document.querySelectorAll('.product-row');
    rows.forEach(row => {
        const name = row.dataset.name;
        const code = row.dataset.code;
        const barcode = row.dataset.barcode;
        
        if (name.includes(query) || code.includes(query) || barcode.includes(query)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function addToCart(productId, batchId, name, batchNumber, price, stock, daysToExpiry) {
    const existingItem = cart.find(item => item.batch_id === batchId);
    
    if (existingItem) {
        if (existingItem.quantity < stock) {
            existingItem.quantity++;
        } else {
            alert('Stock máximo alcanzado');
            return;
        }
    } else {
        cart.push({
            product_id: productId,
            batch_id: batchId,
            name: name,
            batch_number: batchNumber,
            price: price,
            quantity: 1,
            stock: stock
        });
    }
    
    renderCart();
    document.getElementById('barcode-input').value = '';
    document.getElementById('barcode-input').focus();
}

function removeFromCart(batchId) {
    cart = cart.filter(item => item.batch_id !== batchId);
    renderCart();
}

function updateQuantity(batchId, change) {
    const item = cart.find(i => i.batch_id === batchId);
    if (!item) return;
    
    const newQty = item.quantity + change;
    if (newQty < 1) {
        removeFromCart(batchId);
        return;
    }
    if (newQty > item.stock) {
        alert('Stock máximo alcanzado');
        return;
    }
    item.quantity = newQty;
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cart-items');
    
    if (cart.length === 0) {
        container.innerHTML = '<div class="p-8 text-center text-gray-400 text-sm">Agrega productos escaneándolos o buscándolos</div>';
        updateTotals();
        return;
    }
    
    let html = '';
    cart.forEach(item => {
        const subtotal = item.price * item.quantity;
        html += `
            <div class="px-5 py-3 flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-800">${item.name}</p>
                    <p class="text-xs text-gray-500">Lote: ${item.batch_number} | $${item.price.toLocaleString()}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="updateQuantity(${item.batch_id}, -1)" class="w-6 h-6 rounded bg-gray-100 hover:bg-gray-200 flex items-center justify-center">-</button>
                    <span class="text-sm font-medium w-6 text-center">${item.quantity}</span>
                    <button onclick="updateQuantity(${item.batch_id}, 1)" class="w-6 h-6 rounded bg-gray-100 hover:bg-gray-200 flex items-center justify-center">+</button>
                    <span class="text-sm font-bold w-20 text-right">$${subtotal.toLocaleString()}</span>
                    <button onclick="removeFromCart(${item.batch_id})" class="text-red-500 hover:text-red-700 ml-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
    updateTotals();
}

function updateTotals() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const tax = Math.round(subtotal * 0.19);
    const total = subtotal + tax;
    
    document.getElementById('cart-subtotal').textContent = '$' + subtotal.toLocaleString();
    document.getElementById('cart-tax').textContent = '$' + tax.toLocaleString();
    document.getElementById('cart-total').textContent = '$' + total.toLocaleString();
}

function processSale() {
    if (cart.length === 0) {
        alert('El carrito está vacío');
        return;
    }
    
    // Validar que todos los items tengan la estructura correcta
    for (const item of cart) {
        if (!item.product_id || !item.batch_id || !item.quantity) {
            alert('Error en los datos del carrito');
            return;
        }
    }
    
    // Confirmar antes de procesar
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const total = subtotal + Math.round(subtotal * 0.19);
    const confirmSale = confirm('¿Confirmar venta por $' + total.toLocaleString() + ' (IVA incluido)?');
    if (!confirmSale) return;
    
    const paymentMethod = document.querySelector('input[name="payment"]:checked').value;
    document.getElementById('payment-method').value = paymentMethod;
    document.getElementById('cart-items-json').value = JSON.stringify(cart);
    
    document.getElementById('sale-form').submit();
}

// Inicializar
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('barcode-input').focus();
});
</script>
@endsection
