@extends('layouts.app')

@section('title', 'Nueva Receta Médica')

@section('page-title', 'Nueva Receta Médica')

@section('page-subtitle', 'Registrar una nueva receta médica')

@section('content')
<div class="max-w-3xl mx-auto">
    <form action="{{ route('prescriptions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
            <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Información del Paciente y Doctor</h3>

            <div>
                <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-1">Paciente <span class="text-red-500">*</span></label>
                <select name="patient_id" id="patient_id" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('patient_id') border-red-500 @enderror">
                    <option value="">Seleccione un paciente</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                    @endforeach
                </select>
                @error('patient_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="doctor_name" class="block text-sm font-medium text-gray-700 mb-1">Nombre del Doctor <span class="text-red-500">*</span></label>
                    <input type="text" name="doctor_name" id="doctor_name" value="{{ old('doctor_name') }}" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('doctor_name') border-red-500 @enderror"
                        placeholder="Nombre completo del doctor">
                    @error('doctor_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="doctor_license" class="block text-sm font-medium text-gray-700 mb-1">Licencia del Doctor</label>
                    <input type="text" name="doctor_license" id="doctor_license" value="{{ old('doctor_license') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('doctor_license') border-red-500 @enderror"
                        placeholder="Número de licencia médica">
                    @error('doctor_license')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
            <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Detalles de la Receta</h3>

            <div>
                <label for="diagnosis" class="block text-sm font-medium text-gray-700 mb-1">Diagnóstico</label>
                <textarea name="diagnosis" id="diagnosis" rows="3"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('diagnosis') border-red-500 @enderror"
                    placeholder="Descripción del diagnóstico...">{{ old('diagnosis') }}</textarea>
                @error('diagnosis')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="medications" class="block text-sm font-medium text-gray-700 mb-1">Medicamentos</label>
                <textarea name="medications" id="medications" rows="5"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('medications') border-red-500 @enderror"
                    placeholder="Detalle de medicamentos recetados, dosis y frecuencia...">{{ old('medications') }}</textarea>
                @error('medications')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Foto de la Receta</label>
                <input type="file" name="photo" id="photo" accept="image/*"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 @error('photo') border-red-500 @enderror">
                <p class="mt-1 text-xs text-gray-500">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</p>
                @error('photo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
            <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-3">Fechas</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="prescribed_date" class="block text-sm font-medium text-gray-700 mb-1">Fecha de Prescripción <span class="text-red-500">*</span></label>
                    <input type="date" name="prescribed_date" id="prescribed_date" value="{{ old('prescribed_date', date('Y-m-d')) }}" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('prescribed_date') border-red-500 @enderror">
                    @error('prescribed_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-1">Fecha de Vencimiento</label>
                    <input type="date" name="expiry_date" id="expiry_date" value="{{ old('expiry_date') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('expiry_date') border-red-500 @enderror">
                    @error('expiry_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('prescriptions.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                Registrar Receta
            </button>
        </div>
    </form>
</div>
@endsection
