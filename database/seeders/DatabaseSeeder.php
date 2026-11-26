<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin SiagaIklim',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'no_hp' => '081234567890',
        ]);

        User::create([
            'name' => 'Petugas BPBD',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
            'no_hp' => '081234567891',
        ]);

        User::create([
            'name' => 'Warga Pelapor',
            'email' => 'warga@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
            'no_hp' => '081234567892',
        ]);

        Wilayah::create([
            'nama_kecamatan' => 'Mojoroto',
            'nama_kota' => 'Kota Kediri',
            'latitude' => -7.81660000,
            'longitude' => 111.99600000,
            'populasi_terdampak' => 115000,
        ]);

        Wilayah::create([
            'nama_kecamatan' => 'Pesantren',
            'nama_kota' => 'Kota Kediri',
            'latitude' => -7.83500000,
            'longitude' => 112.03300000,
            'populasi_terdampak' => 92000,
        ]);
    }
}