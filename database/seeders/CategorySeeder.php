<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Antibióticos', 'description' => 'Medicamentos para infecciones bacterianas'],
            ['name' => 'Cardiovascular', 'description' => 'Medicamentos para el sistema cardiovascular'],
            ['name' => 'Antidiabéticos', 'description' => 'Medicamentos para diabetes'],
            ['name' => 'Estatinas', 'description' => 'Medicamentos para control de colesterol'],
            ['name' => 'Antiinflamatorios', 'description' => 'Medicamentos antiinflamatorios y analgésicos'],
            ['name' => 'Antihistamínicos', 'description' => 'Medicamentos para alergias'],
            ['name' => 'Gastrointestinales', 'description' => 'Medicamentos para el sistema digestivo'],
            ['name' => 'Respiratorios', 'description' => 'Medicamentos para el sistema respiratorio'],
            ['name' => 'Vitaminas', 'description' => 'Suplementos vitamínicos y minerales'],
            ['name' => 'Dermatológicos', 'description' => 'Medicamentos para la piel'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
