@extends('layouts.app')

@section('title', 'Gestión de Cajas')

@section('page-title', 'Cajas del Sistema')
@section('page-subtitle', 'Administra los puntos de venta de la farmacia')

@section('content')
<div class="space-y-6">
    {{-- Header con botón crear --}}
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Lista de Cajas</h2>
            <p class="text-sm text-gray-500">Administra las cajas y puntos de venta</p>
        </div>
        <button onclick="openModal('crearCaja')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Crear Nueva Caja
        </button>
    </div>

    {{-- Grid de cajas --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($cajas as $caja)
        <div class="bg-white rounded-xl border {{ $caja->estado === 'abierta' ? 'border-green-300 bg-green-50' : 'border-gray-200' }} p-5">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ $caja->nombre }}</h3>
                    @if($caja->ubicacion)
                    <p class="text-sm text-gray-500">{{ $caja->ubicacion }}</p>
                    @endif
                </div>
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $caja->estado === 'abierta' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                    {{ $caja->estado === 'abierta' ? 'ABIERTA' : 'CERRADA' }}
                </span>
            </div>

            {{-- Usuario asignado --}}
            <div class="mb-4">
                <p class="text-xs text-gray-500 uppercase">Asignado a</p>
                <p class="font-medium text-gray-800">{{ $caja->usuarioAsignado?->name ?? 'Sin asignar' }}</p>
            </div>

            {{-- Stats si está abierta --}}
            @if($caja->estado === 'abierta')
            <div class="grid grid-cols-3 gap-2 mb-4 text-center">
                <div class="bg-white rounded-lg p-2 border">
                    <p class="text-xs text-gray-500">Efectivo</p>
                    <p class="font-bold text-green-600">${{ number_format($caja->total_efectivo, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-lg p-2 border">
                    <p class="text-xs text-gray-500">Tarjeta</p>
                    <p class="font-bold text-blue-600">${{ number_format($caja->total_tarjeta, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-lg p-2 border">
                    <p class="text-xs text-gray-500">Transfer</p>
                    <p class="font-bold text-purple-600">${{ number_format($caja->total_transferencia, 0, ',', '.') }}</p>
                </div>
            </div>
            <div class="mb-4 text-center">
                <p class="text-xs text-gray-500">Total Ventas</p>
                <p class="text-xl font-bold text-gray-800">${{ number_format($caja->total_ventas, 0, ',', '.') }}</p>
            </div>
            @endif

            {{-- Botones de acción --}}
            <div class="flex gap-2">
                @if($caja->estado === 'cerrada')
                <button onclick="openModal('asignar{{ $caja->id }}')" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm">
                    Asignar
                </button>
                @if($caja->usuario_asignado_id)
                <button onclick="openModal('abrir{{ $caja->id }}')" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm">
                    Abrir
                </button>
                @endif
                @else
                <button onclick="openModal('cerrar{{ $caja->id }}')" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm">
                    Cerrar
                </button>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    @if($cajas->isEmpty())
    <div class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No hay cajas</h3>
        <p class="mt-1 text-sm text-gray-500">Comienza creando una nueva caja.</p>
    </div>
    @endif
</div>

{{-- MODAL: Crear Caja --}}
<div id="crearCaja" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Crear Nueva Caja</h3>
            <button onclick="closeModal('crearCaja')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form action="{{ route('cajas.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre de la Caja</label>
                    <input type="text" name="nombre" placeholder="Caja 1" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ubicación (opcional)</label>
                    <input type="text" name="ubicacion" placeholder="Zona principal" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal('crearCaja')" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-lg">Cancelar</button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">Crear</button>
            </div>
        </form>
    </div>
</div>

{{-- Modales para cada caja --}}
@foreach($cajas as $caja)
{{-- Modal Asignar --}}
<div id="asignar{{ $caja->id }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Asignar Usuario a {{ $caja->nombre }}</h3>
            <button onclick="closeModal('asignar{{ $caja->id }}')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form action="{{ route('cajas.asignar', $caja) }}" method="POST">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Seleccionar Usuario</label>
                <select name="usuario_asignado_id" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Seleccionar --</option>
                    @foreach($usuariosCaja as $usuario)
                    <option value="{{ $usuario->id }}">{{ $usuario->name }} ({{ $usuario->role }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal('asignar{{ $caja->id }}')" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-lg">Cancelar</button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">Asignar</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Abrir --}}
<div id="abrir{{ $caja->id }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Abrir {{ $caja->nombre }}</h3>
            <button onclick="closeModal('abrir{{ $caja->id }}')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form action="{{ route('cajas.abrir', $caja) }}" method="POST">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Monto Inicial de Efectivo</label>
                <input type="number" name="monto_inicial" min="0" step="100" value="0" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="0">
                <p class="text-xs text-gray-500 mt-1">Cantidad de dinero en efectivo para iniciar la caja</p>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal('abrir{{ $caja->id }}')" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-lg">Cancelar</button>
                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg">Abrir Caja</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Cerrar --}}
<div id="cerrar{{ $caja->id }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Cerrar {{ $caja->nombre }}</h3>
            <button onclick="closeModal('cerrar{{ $caja->id }}')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        {{-- Resumen antes de cerrar --}}
        <div class="bg-gray-50 rounded-lg p-4 mb-4">
            <h4 class="text-sm font-medium text-gray-700 mb-2">Resumen del Día</h4>
            <div class="grid grid-cols-2 gap-2 text-sm">
                <div><span class="text-gray-500">Efectivo:</span> <span class="font-medium">${{ number_format($caja->total_efectivo, 0, ',', '.') }}</span></div>
                <div><span class="text-gray-500">Tarjeta:</span> <span class="font-medium">${{ number_format($caja->total_tarjeta, 0, ',', '.') }}</span></div>
                <div><span class="text-gray-500">Transferencia:</span> <span class="font-medium">${{ number_format($caja->total_transferencia, 0, ',', '.') }}</span></div>
                <div><span class="text-gray-500">Total:</span> <span class="font-bold text-green-600">${{ number_format($caja->total_ventas, 0, ',', '.') }}</span></div>
            </div>
        </div>

        <form action="{{ route('cajas.cerrar', $caja) }}" method="POST">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Conteo de Efectivo Real</label>
                <input type="number" name="conteo_efectivo_cierre" min="0" step="100" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Ingrese la cantidad contada">
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones (opcional)</label>
                <textarea name="observaciones_cierre" rows="2" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Notas sobre el cierre..."></textarea>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal('cerrar{{ $caja->id }}')" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-lg">Cancelar</button>
                <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg">Cerrar Caja</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}

// Cerrar modal al hacer click fuera
document.querySelectorAll('[id^="crearCaja"], [id^="asignar"], [id^="abrir"], [id^="cerrar"]').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });
});
</script>
@endsection
