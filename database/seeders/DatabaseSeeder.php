<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Dinas
        DB::table('dinas')->insert([
            [
                'nama_dinas' => 'Dinas Pekerjaan Umum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_dinas' => 'Dinas Perhubungan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Data Kategori Fasilitas
        DB::table('kategori_fasilitas')->insert([
            [
                'nama_kategori' => 'Jalan Rusak / Berlubang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Drainase / Saluran Air Tersumbat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Lampu Penerangan Jalan Umum (PJU)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3. Akun Admin Pemda (dan Petugas jika perlu)
        DB::table('users')->insert([
            [
                'nama' => 'Admin Pemda',
                'email' => 'admin@reportly.test',
                'password' => Hash::make('admin123'),
                'no_hp' => '081356379620',
                'role' => 'admin',
                'dinas_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}