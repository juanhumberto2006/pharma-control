@extends('layouts.app')

@section('title', 'Nueva Orden de Compra')

@section('page-title', 'Nueva Orden de Compra')

@section('page-subtitle', 'Crear una nueva orden de compra a proveedor')

@section('content')
<form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
    @csrf

    {{-- Información General --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Información General</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-1">Proveedor <span class="text-red-500">*</span></label>
                <select name="supplier_id" id="supplier_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('supplier_id') border-red-500 @enderror">
                    <option value="">Seleccionar proveedor...</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
                @error('supplier_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="expected_date" class="block text-sm font-medium text-gray-700 mb-1">Fecha Esperada de Entrega</label>
                <input type="date" name="expected_date" id="expected_date" value="{{ old('expected_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('expected_date') border-red-500 @enderror">
                @error('expected_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
                <textarea name="notes" id="notes" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('notes') border-red-500 @enderror" placeholder="Observaciones o instrucciones adicionales...">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- Productos --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Productos</h3>
            <button type="button" id="addRow" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Agregar Producto
            </button>
        </div>

        @error('items')
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-md">
                <p class="text-sm text-red-600">{{ $message }}</p>
            </div>
        @enderror

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="itemsTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-28">Cantidad</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-36">Costo Unitario</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-36">Subtotal</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-20">Acción</th>
                    </tr>
                </thead>
                <tbody id="itemsBody" class="bg-white divide-y divide-gray-200">
                    @if(old('items'))
                        @foreach(old('items') as $index => $item)
                            <tr class="item-row">
                                <td class="px-4 py-3">
                                    <select name="items[{{ $index }}][product_id]" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm product-select">
                                        <option value="">Seleccionar producto...</option>
                                        @foreach($products as $product)
                                                <option value="{{ $product->id }}" data-price="{{ $product->cost_price }}" {{ $item['product_id'] == $product->id ? 'selected' : '' }}>{{ $product->name }} ({{ $product->product_code }})</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] }}" min="1" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm qty-input">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[{{ $index }}][unit_cost]" value="{{ $item['unit_cost'] }}" min="0" step="1" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm cost-input">
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm font-medium text-gray-900 subtotal">$0</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" class="removeRow inline-flex items-center p-1.5 bg-red-50 text-red-600 rounded-md hover:bg-red-100" title="Eliminar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="item-row">
                            <td class="px-4 py-3">
                                <select name="items[0][product_id]" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm product-select">
                                    <option value="">Seleccionar producto...</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->cost_price }}">{{ $product->name }} ({{ $product->product_code }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" name="items[0][quantity]" value="1" min="1" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm qty-input">
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" name="items[0][unit_cost]" value="0" min="0" step="1" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm cost-input">
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-sm font-medium text-gray-900 subtotal">$0</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" class="removeRow inline-flex items-center p-1.5 bg-red-50 text-red-600 rounded-md hover:bg-red-100" title="Eliminar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Total --}}
        <div class="mt-6 flex justify-end">
            <div class="w-64 bg-gray-50 rounded-lg p-4">
                <div class="flex justify-between items-center">
                    <span class="text-base font-medium text-gray-700">Total Orden:</span>
                    <span class="text-xl font-bold text-gray-900" id="grandTotal">$0</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Submit --}}
    <div class="flex justify-end gap-3">
        <a href="{{ route('purchases.index') }}" class="inline-flex items-center px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
            Cancelar
        </a>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Crear Orden de Compra
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const itemsBody = document.getElementById('itemsBody');
        const addRowBtn = document.getElementById('addRow');

        function formatCurrency(value) {
            return '$' + Math.round(value).toLocaleString('es-CO');
        }

        function calculateSubtotal(row) {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const cost = parseFloat(row.querySelector('.cost-input').value) || 0;
            const subtotal = qty * cost;
            row.querySelector('.subtotal').textContent = formatCurrency(subtotal);
            return subtotal;
        }

        function calculateGrandTotal() {
            let total = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                total += calculateSubtotal(row);
            });
            document.getElementById('grandTotal').textContent = formatCurrency(total);
        }

        function reindexRows() {
            document.querySelectorAll('.item-row').forEach((row, index) => {
                row.querySelectorAll('select, input').forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) {
                        input.setAttribute('name', name.replace(/items\[\d+\]/, 'items[' + index + ']'));
                    }
                });
            });
        }

        function attachRowEvents(row) {
            row.querySelector('.qty-input').addEventListener('input', function () {
                calculateSubtotal(row);
                calculateGrandTotal();
            });
            row.querySelector('.cost-input').addEventListener('input', function () {
                calculateSubtotal(row);
                calculateGrandTotal();
            });
            row.querySelector('.product-select').addEventListener('change', function () {
                const selected = this.options[this.selectedIndex];
                const price = selected.getAttribute('data-price');
                if (price) {
                    row.querySelector('.cost-input').value = Math.round(price);
                    calculateSubtotal(row);
                    calculateGrandTotal();
                }
            });
            row.querySelector('.removeRow').addEventListener('click', function () {
                if (document.querySelectorAll('.item-row').length > 1) {
                    row.remove();
                    reindexRows();
                    calculateGrandTotal();
                }
            });
        }

        // Attach events to existing rows
        document.querySelectorAll('.item-row').forEach(row => {
            attachRowEvents(row);
            calculateSubtotal(row);
        });
        calculateGrandTotal();

        addRowBtn.addEventListener('click', function () {
            const rowCount = document.querySelectorAll('.item-row').length;
            const newRow = document.querySelector('.item-row').cloneNode(true);

            // Reset values
            newRow.querySelector('.product-select').value = '';
            newRow.querySelector('.qty-input').value = '1';
            newRow.querySelector('.cost-input').value = '0';
            newRow.querySelector('.subtotal').textContent = '$0';

            // Reindex
            newRow.querySelectorAll('select, input').forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace(/items\[\d+\]/, 'items[' + rowCount + ']'));
                }
            });

            itemsBody.appendChild(newRow);
            attachRowEvents(newRow);
        });

        // Initial calculation for existing old() values
        calculateGrandTotal();
    });
</script>
@endpush
