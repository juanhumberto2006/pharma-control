@extends('layouts.app')

@section('title', 'Registrar Merma')

@section('page-title', 'Registrar Merma')

@section('page-subtitle', 'Dar de baja unidades de un lote')

@section('content')
<div class="max-w-2xl mx-auto">
    <form action="{{ route('waste-records.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf

        <div>
            <label for="batch_id" class="block text-sm font-medium text-gray-700">Lote <span class="text-red-500">*</span></label>
            <select name="batch_id" id="batch_id" required
                class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Seleccionar lote...</option>
                @foreach($batches as $batch)
                    <option value="{{ $batch->id }}" @selected(old('batch_id') == $batch->id)>
                        {{ $batch->product->name ?? 'Producto' }} — Lote {{ $batch->batch_number }}
                        (stock: {{ $batch->current_stock }}, vence: {{ $batch->expiration_date->format('d/m/Y') }})
                    </option>
                @endforeach
            </select>
            @error('batch_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-700">Cantidad <span class="text-red-500">*</span></label>
                <input type="number" min="1" name="quantity" id="quantity" value="{{ old('quantity') }}" required
                    class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('quantity')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reason" class="block text-sm font-medium text-gray-700">Motivo <span class="text-red-500">*</span></label>
                <select name="reason" id="reason" required
                    class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach(['vencido' => 'Vencido', 'dannado' => 'Dañado', 'deteriorado' => 'Deteriorado', 'error_ingreso' => 'Error de ingreso', 'otro' => 'Otro'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('reason') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('reason')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
            <textarea name="description" id="description" rows="3"
                class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('waste-records.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors">
                Registrar Merma
            </button>
        </div>
    </form>
</div>
@endsection
