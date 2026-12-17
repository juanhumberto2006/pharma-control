<?php

namespace Database\Seeders;

use App\Models\CashRegister;
use App\Models\User;
use Illuminate\Database\Seeder;

class CashRegisterSeeder extends Seeder
{
    public function run(): void
    {
        $cajero = User::where('role', 'cajero')->first();

        CashRegister::create([
            'nombre' => 'Caja 1',
            'ubicacion' => 'Mostrador principal',
            'estado' => CashRegister::ESTADO_CERRADA,
            'usuario_asignado_id' => $cajero?->id,
        ]);
    }
}
