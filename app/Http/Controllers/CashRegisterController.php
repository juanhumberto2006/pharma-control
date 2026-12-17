<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashRegisterController extends Controller
{
    public function index()
    {
        $cajas = CashRegister::with('usuarioAsignado', 'abiertaPor', 'cerradaPor')
            ->orderBy('nombre')
            ->get();

        $usuariosCaja = User::whereIn('role', ['admin', 'cajero', 'farmaceutico'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('cash-registers.index', compact('cajas', 'usuariosCaja'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:cash_registers,nombre',
            'ubicacion' => 'nullable|string|max:100',
        ]);

        $ultimoNumero = CashRegister::max('id') ?? 0;
        $nombre = $request->nombre ?: 'Caja ' . ($ultimoNumero + 1);

        CashRegister::create([
            'nombre' => $nombre,
            'ubicacion' => $request->ubicacion,
            'estado' => 'cerrada',
        ]);

        return back()->with('success', 'Caja creada exitosamente.');
    }

    public function asignar(Request $request, CashRegister $caja)
    {
        $request->validate([
            'usuario_asignado_id' => 'required|exists:users,id',
        ]);

        $usuario = User::findOrFail($request->usuario_asignado_id);

        if (!$usuario->is_active) {
            return back()->with('error', 'El usuario está inactivo.');
        }

        if ($caja->estado === CashRegister::ESTADO_ABIERTA) {
            return back()->with('error', 'Cierra la caja antes de cambiar el usuario asignado.');
        }

        $otraCaja = CashRegister::where('usuario_asignado_id', $usuario->id)
            ->where('id', '!=', $caja->id)
            ->first();

        if ($otraCaja && $otraCaja->estado === CashRegister::ESTADO_ABIERTA) {
            return back()->with('error', "El usuario ya tiene abierta la caja {$otraCaja->nombre}.");
        }

        // Un usuario solo puede tener una caja asignada: se libera la anterior (cerrada).
        $otraCaja?->update(['usuario_asignado_id' => null]);

        $caja->update([
            'usuario_asignado_id' => $usuario->id,
        ]);

        return back()->with('success', 'Usuario asignado a la caja.');
    }

    public function abrir(Request $request, CashRegister $caja)
    {
        $request->validate([
            'monto_inicial' => 'required|numeric|min:0',
        ]);

        if ($caja->estado === 'abierta') {
            return back()->with('error', 'La caja ya está abierta.');
        }

        if (!$caja->usuario_asignado_id) {
            return back()->with('error', 'La caja debe tener un usuario asignado antes de abrir.');
        }

        $admin = Auth::user();
        $caja->abrir($admin, $request->monto_inicial);

        return back()->with('success', 'Caja abierta correctamente.');
    }

    public function cerrar(Request $request, CashRegister $caja)
    {
        $request->validate([
            'conteo_efectivo_cierre' => 'required|numeric|min:0',
            'observaciones_cierre' => 'nullable|string',
        ]);

        if ($caja->estado === 'cerrada') {
            return back()->with('error', 'La caja ya está cerrada.');
        }

        $admin = Auth::user();
        $caja->cerrar(
            $admin,
            $request->conteo_efectivo_cierre,
            $request->observaciones_cierre
        );

        return back()->with('success', 'Caja cerrada correctamente.');
    }

    public function show(CashRegister $caja)
    {
        $caja->load(['usuarioAsignado', 'abiertaPor', 'cerradaPor']);

        // Ventas del turno actual (o del último turno si la caja está cerrada)
        $ventas = $caja->sales()
            ->with('user')
            ->when($caja->opened_at, fn ($q) => $q->where('created_at', '>=', $caja->opened_at))
            ->when($caja->closed_at && !$caja->is_open, fn ($q) => $q->where('created_at', '<=', $caja->closed_at))
            ->orderByDesc('created_at')
            ->get();

        $movimientos = $caja->movements()->with('user')->latest('id')->limit(50)->get();

        return view('cash-registers.show', compact('caja', 'ventas', 'movimientos'));
    }

    public function destroy(CashRegister $caja)
    {
        if ($caja->estado === 'abierta') {
            return back()->with('error', 'No se puede eliminar una caja abierta.');
        }

        if ($caja->sales()->whereDate('created_at', now()->toDateString())->exists()) {
            return back()->with('error', 'No se puede eliminar una caja con ventas del día.');
        }

        $caja->delete();

        return back()->with('success', 'Caja eliminada.');
    }
}
