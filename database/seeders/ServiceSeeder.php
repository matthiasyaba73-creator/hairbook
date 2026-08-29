<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('services')->insert([
            ['name' => 'Coupe femme', 'description' => 'Coupe, brushing et coiffage', 'duration' => 45, 'price' => 35.00, 'is_active' => true],
            ['name' => 'Coupe homme', 'description' => 'Coupe et finition', 'duration' => 30, 'price' => 25.00, 'is_active' => true],
            ['name' => 'Coloration', 'description' => 'Coloration complète', 'duration' => 90, 'price' => 55.00, 'is_active' => true],
            ['name' => 'Brushing', 'description' => 'Lavage et brushing', 'duration' => 30, 'price' => 20.00, 'is_active' => true],
            ['name' => 'Coiffure événement', 'description' => 'Coiffure pour soirée', 'duration' => 60, 'price' => 45.00, 'is_active' => true],
        ]);
    }
}