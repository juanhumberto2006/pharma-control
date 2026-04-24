<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $salesData = [
            [
                'sale_number' => 'VNT-000001',
                'user_id' => 5,
                'patient_name' => 'Juan Pérez',
                'patient_id' => 'CC-12345678',
                'subtotal' => 37000,
                'tax' => 7030,
                'discount' => 0,
                'total' => 44030,
                'payment_method' => 'efectivo',
                'status' => 'completada',
                'details' => [
                    ['product_id' => 1, 'batch_id' => 1, 'quantity' => 2, 'unit_price' => 18500, 'subtotal' => 37000],
                ],
            ],
            [
                'sale_number' => 'VNT-000002',
                'user_id' => 5,
                'patient_name' => 'María García',
                'patient_id' => 'CC-87654321',
                'subtotal' => 112500,
                'tax' => 21375,
                'discount' => 5000,
                'total' => 128875,
                'payment_method' => 'tarjeta',
                'status' => 'completada',
                'details' => [
                    ['product_id' => 3, 'batch_id' => 5, 'quantity' => 1, 'unit_price' => 95000, 'subtotal' => 95000],
                    ['product_id' => 6, 'batch_id' => 9, 'quantity' => 1, 'unit_price' => 5500, 'subtotal' => 5500],
                    ['product_id' => 10, 'batch_id' => 13, 'quantity' => 1, 'unit_price' => 12000, 'subtotal' => 12000],
                ],
            ],
            [
                'sale_number' => 'VNT-000003',
                'user_id' => 5,
                'patient_name' => null,
                'patient_id' => null,
                'subtotal' => 43500,
                'tax' => 8265,
                'discount' => 0,
                'total' => 51765,
                'payment_method' => 'efectivo',
                'status' => 'completada',
                'details' => [
                    ['product_id' => 4, 'batch_id' => 7, 'quantity' => 1, 'unit_price' => 22000, 'subtotal' => 22000],
                    ['product_id' => 7, 'batch_id' => 10, 'quantity' => 1, 'unit_price' => 7500, 'subtotal' => 7500],
                    ['product_id' => 8, 'batch_id' => 11, 'quantity' => 1, 'unit_price' => 14000, 'subtotal' => 14000],
                ],
            ],
        ];

        foreach ($salesData as $saleData) {
            $details = $saleData['details'];
            unset($saleData['details']);

            $sale = Sale::create($saleData);

            foreach ($details as $detail) {
                SaleDetail::create(array_merge($detail, ['sale_id' => $sale->id]));
            }
        }
    }
}
