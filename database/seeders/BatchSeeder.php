<?php

namespace Database\Seeders;

use App\Models\Batch;
use Illuminate\Database\Seeder;

class BatchSeeder extends Seeder
{
    public function run(): void
    {
        $today = now();

        $batches = [
            // Amoxicillin - lotes variados
            [
                'batch_number' => 'LOT-00001-A',
                'product_id' => 1,
                'supplier_id' => 1,
                'quantity' => 200,
                'current_stock' => 150,
                'expiration_date' => $today->copy()->addDays(15)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(10)->toDateString(),
                'purchase_price' => 8.50,
                'is_verified' => true,
                'verified_by' => 2,
                'verified_at' => now(),
            ],
            [
                'batch_number' => 'LOT-00001-B',
                'product_id' => 1,
                'supplier_id' => 1,
                'quantity' => 300,
                'current_stock' => 280,
                'expiration_date' => $today->copy()->addMonths(8)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(2)->toDateString(),
                'purchase_price' => 8.50,
                'is_verified' => true,
                'verified_by' => 2,
                'verified_at' => now(),
            ],
            // Lisinopril - uno vencido
            [
                'batch_number' => 'LOT-00002-A',
                'product_id' => 2,
                'supplier_id' => 2,
                'quantity' => 150,
                'current_stock' => 45,
                'expiration_date' => $today->copy()->subDays(10)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(14)->toDateString(),
                'purchase_price' => 12.00,
                'is_verified' => true,
                'verified_by' => 3,
                'verified_at' => now(),
            ],
            [
                'batch_number' => 'LOT-00002-B',
                'product_id' => 2,
                'supplier_id' => 2,
                'quantity' => 200,
                'current_stock' => 180,
                'expiration_date' => $today->copy()->addMonths(12)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(1)->toDateString(),
                'purchase_price' => 12.00,
                'is_verified' => true,
                'verified_by' => 2,
                'verified_at' => now(),
            ],
            // Insulin Glargine - próximo a vencer
            [
                'batch_number' => 'LOT-00003-A',
                'product_id' => 3,
                'supplier_id' => 3,
                'quantity' => 50,
                'current_stock' => 35,
                'expiration_date' => $today->copy()->addDays(45)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(8)->toDateString(),
                'purchase_price' => 55.00,
                'is_verified' => true,
                'verified_by' => 4,
                'verified_at' => now(),
            ],
            [
                'batch_number' => 'LOT-00003-B',
                'product_id' => 3,
                'supplier_id' => 3,
                'quantity' => 80,
                'current_stock' => 75,
                'expiration_date' => $today->copy()->addMonths(18)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(1)->toDateString(),
                'purchase_price' => 55.00,
                'is_verified' => false,
                'verified_by' => null,
                'verified_at' => null,
            ],
            // Atorvastatin - saludable
            [
                'batch_number' => 'LOT-00004-A',
                'product_id' => 4,
                'supplier_id' => 4,
                'quantity' => 250,
                'current_stock' => 220,
                'expiration_date' => $today->copy()->addMonths(14)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(2)->toDateString(),
                'purchase_price' => 9.00,
                'is_verified' => true,
                'verified_by' => 2,
                'verified_at' => now(),
            ],
            // Metoprolol
            [
                'batch_number' => 'LOT-00005-A',
                'product_id' => 5,
                'supplier_id' => 1,
                'quantity' => 180,
                'current_stock' => 5,
                'expiration_date' => $today->copy()->addDays(25)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(11)->toDateString(),
                'purchase_price' => 7.00,
                'is_verified' => true,
                'verified_by' => 3,
                'verified_at' => now(),
            ],
            // Paracetamol - stock abundante
            [
                'batch_number' => 'LOT-00006-A',
                'product_id' => 6,
                'supplier_id' => 2,
                'quantity' => 500,
                'current_stock' => 450,
                'expiration_date' => $today->copy()->addMonths(24)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(1)->toDateString(),
                'purchase_price' => 2.50,
                'is_verified' => true,
                'verified_by' => 2,
                'verified_at' => now(),
            ],
            // Ibuprofeno
            [
                'batch_number' => 'LOT-00007-A',
                'product_id' => 7,
                'supplier_id' => 3,
                'quantity' => 400,
                'current_stock' => 350,
                'expiration_date' => $today->copy()->addMonths(20)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(2)->toDateString(),
                'purchase_price' => 3.50,
                'is_verified' => true,
                'verified_by' => 4,
                'verified_at' => now(),
            ],
            // Omeprazol
            [
                'batch_number' => 'LOT-00008-A',
                'product_id' => 8,
                'supplier_id' => 4,
                'quantity' => 300,
                'current_stock' => 280,
                'expiration_date' => $today->copy()->addMonths(16)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(1)->toDateString(),
                'purchase_price' => 6.00,
                'is_verified' => true,
                'verified_by' => 2,
                'verified_at' => now(),
            ],
            // Loratadina
            [
                'batch_number' => 'LOT-00009-A',
                'product_id' => 9,
                'supplier_id' => 1,
                'quantity' => 250,
                'current_stock' => 200,
                'expiration_date' => $today->copy()->addMonths(10)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(3)->toDateString(),
                'purchase_price' => 4.00,
                'is_verified' => true,
                'verified_by' => 3,
                'verified_at' => now(),
            ],
            // Vitamina C
            [
                'batch_number' => 'LOT-00010-A',
                'product_id' => 10,
                'supplier_id' => 2,
                'quantity' => 200,
                'current_stock' => 180,
                'expiration_date' => $today->copy()->addMonths(12)->toDateString(),
                'manufacture_date' => $today->copy()->subMonths(2)->toDateString(),
                'purchase_price' => 5.50,
                'is_verified' => true,
                'verified_by' => 2,
                'verified_at' => now(),
            ],
        ];

        foreach ($batches as $batch) {
            Batch::create($batch);
        }
    }
}
