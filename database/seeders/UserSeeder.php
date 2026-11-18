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
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Petugas Pendaftaran',
            'email'    => 'petugas@klinik.test',
            'password' => Hash::make('password123'),
            'role'     => 'registration',
        ]);

        User::create([
            'name'     => 'Dokter Demo',
            'email'    => 'dokter@klinik.test',
            'password' => Hash::make('password123'),
            'role'     => 'doctor',
        ]);
    }
}