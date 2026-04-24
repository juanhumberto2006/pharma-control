@extends('layouts.app')

@section('title', 'Nuevo Ajuste de Inventario')

@section('page-title', 'Nuevo Ajuste de Inventario')

@section('page-subtitle', 'Registrar un ajuste de stock')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('inventory-adjustments.store') }}" class="space-y-6">
            @csrf

            <div>
                <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">Producto <span class="text-red-500">*</span></label>
                <select name="product_id" id="product_id" required
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    onchange="filterBatches()">
                    <option value="">Seleccione un producto</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-batches="{{ json_encode($product->batches->map(fn($b) => ['id' => $b->id, 'batch_number' => $b->batch_number, 'stock' => $b->current_stock])) }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="batch_id" class="block text-sm font-medium text-gray-700 mb-1">Lote <span class="text-gray-400">(opcional)</span></label>
                <select name="batch_id" id="batch_id"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Sin lote específico</option>
                </select>
                @error('batch_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="new_quantity" class="block text-sm font-medium text-gray-700 mb-1">Nueva Cantidad <span class="text-red-500">*</span></label>
                <input type="number" name="new_quantity" id="new_quantity" value="{{ old('new_quantity') }}" required min="0"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    placeholder="Ingrese la cantidad resultante">
                @error('new_quantity')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Motivo <span class="text-red-500">*</span></label>
                <select name="reason" id="reason" required
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Seleccione un motivo</option>
                    <option value="merma" {{ old('reason') == 'merma' ? 'selected' : '' }}>Merma</option>
                    <option value="robo" {{ old('reason') == 'robo' ? 'selected' : '' }}>Robo</option>
                    <option value="vencimiento" {{ old('reason') == 'vencimiento' ? 'selected' : '' }}>Vencimiento</option>
                    <option value="conteo_fisico" {{ old('reason') == 'conteo_fisico' ? 'selected' : '' }}>Conteo Físico</option>
                    <option value="donacion" {{ old('reason') == 'donacion' ? 'selected' : '' }}>Donación</option>
                    <option value="otro" {{ old('reason') == 'otro' ? 'selected' : '' }}>Otro</option>
                </select>
                @error('reason')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
                <textarea name="notes" id="notes" rows="3"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    placeholder="Información adicional sobre el ajuste...">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    Guardar Ajuste
                </button>
                <a href="{{ route('inventory-adjustments.index') }}"
                    class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function filterBatches() {
        const productSelect = document.getElementById('product_id');
        const batchSelect = document.getElementById('batch_id');
        const selectedOption = productSelect.options[productSelect.selectedIndex];

        batchSelect.innerHTML = '<option value="">Sin lote específico</option>';

        if (selectedOption.value && selectedOption.dataset.batches) {
            const batches = JSON.parse(selectedOption.dataset.batches);
            batches.forEach(function(batch) {
                const option = document.createElement('option');
                option.value = batch.id;
                option.textContent = batch.batch_number + ' (Stock: ' + batch.stock + ')';
                batchSelect.appendChild(option);
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('product_id').value) {
            filterBatches();
        }
    });
</script>
@endsection
