<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'first_name' => 'Matthias',
            'last_name' => 'Yaba',
            'name' => 'Matthias Yaba',
            'email' => 'admin@hairbook.com',
            'password' => Hash::make('hairbook2025'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}