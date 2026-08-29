<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Vérifier si l'admin n'existe pas déjà
        if (!User::where('email', 'admin@hairbook.com')->exists()) {
            User::create([
                'name' => 'Administrateur',
                'email' => 'admin@hairbook.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }
    }
}