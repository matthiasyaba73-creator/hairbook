<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // On garde seulement les seeders utiles
        $this->call([
            ServiceSeeder::class,
        ]);
    }
}