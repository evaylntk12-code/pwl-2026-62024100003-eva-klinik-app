<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Klinik',
            'email'    => 'admin@klinik.test',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name'     => 'Petugas Pendaftaran',
            'email'    => 'petugas@klinik.test',
            'password' => Hash::make('password123'),
        ]);
    }
}