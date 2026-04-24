@extends('layouts.app')

@section('title', 'Sin Caja Asignada')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="text-center max-w-md mx-auto p-8">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">No Hay Caja Asignada</h1>
            <p class="text-gray-600 mb-6">
                Espera a que el administrador abra una caja y te asigne a ella para poder realizar ventas.
            </p>
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <p class="text-sm text-gray-500">
                    <strong>Nota:</strong> Solo el administrador puede abrir cajas y asignar usuarios. 
                    Contacta al administrador del sistema para que te asigne una caja.
                </p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-gray-800 hover:bg-gray-900 text-white py-3 rounded-lg font-medium">
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
