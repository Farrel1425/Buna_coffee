<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
      public function run(): void
    {
        // Admin
        User::create([
            'nama' => 'Admin BUNA',
            'username' => 'admin',
            'password' => Hash::make('123123'),
            'alamat' => 'Jl. Admin',
            'no_hp' => '081234567890',
            'role' => 'admin',
        ]);

        // Pemilik
        User::create([
            'nama' => 'Pemilik BUNA',
            'username' => 'pemilik',
            'password' => Hash::make('123123'),
            'alamat' => 'Jl. Pemilik',
            'no_hp' => '081234567891',
            'role' => 'pemilik',
        ]);

        // Pembeli
        User::create([
            'nama' => 'Pembeli BUNA',
            'username' => 'pembeli',
            'password' => Hash::make('123123'),
            'alamat' => 'Jl. Pembeli',
            'no_hp' => '081234567892',
            'role' => 'pembeli',
        ]);
    }
}
