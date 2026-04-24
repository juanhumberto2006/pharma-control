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

        $usuariosCaja = User::whereIn('role', ['cajero', 'farmaceutico'])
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

        if (!in_array($usuario->role, ['cajero', 'farmaceutico'])) {
            return back()->with('error', 'El usuario debe tener rol de cajero o farmacéutico.');
        }

        $cajaExistente = CashRegister::where('usuario_asignado_id', $request->usuario_asignado_id)
            ->where('estado', 'abierta')
            ->first();

        if ($cajaExistente) {
            return back()->with('error', 'El usuario ya tiene una caja abierta asignada.');
        }

        $caja->update([
            'usuario_asignado_id' => $request->usuario_asignado_id,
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
        $caja->load(['usuarioAsignado', 'abiertaPor', 'cerradaPor', 'sales' => function ($q) {
            $q->whereDate('created_at', now()->toDateString())
              ->where('status', 'completada')
              ->orderBy('created_at', 'desc');
        }]);

        return view('cash-registers.show', compact('caja'));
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
