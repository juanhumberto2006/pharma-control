<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'GlobalPharma S.A.',
                'contact_name' => 'Carlos Mendoza',
                'email' => 'contacto@globalpharma.com',
                'phone' => '+57 300 123 4567',
                'address' => 'Calle 100 #15-20, Bogotá',
                'is_active' => true,
            ],
            [
                'name' => 'MedSupply International',
                'contact_name' => 'Ana García',
                'email' => 'ventas@medsupply.com',
                'phone' => '+57 310 987 6543',
                'address' => 'Av. El Dorado #68-45, Bogotá',
                'is_active' => true,
            ],
            [
                'name' => 'BioCure Labs',
                'contact_name' => 'Roberto Silva',
                'email' => 'info@biocure.com',
                'phone' => '+57 320 456 7890',
                'address' => 'Zona Franca Km 5, Barranquilla',
                'is_active' => true,
            ],
            [
                'name' => 'BioPharma Corp',
                'contact_name' => 'María López',
                'email' => 'distribucion@biopharma.com',
                'phone' => '+57 315 678 9012',
                'address' => 'Carrera 50 #32-18, Medellín',
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
