<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cek dulu apakah user sudah ada biar gak error "Duplicate Entry"
        if (\App\Models\User::where('email', 'admin@gmail.com')->count() == 0) {
            \App\Models\User::create([
                'name' => 'Admin Ganteng',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Pastikan factory untuk Barang dan Peminjaman sudah lu buat filenya
        \App\Models\Barang::factory(10)->create();
        \App\Models\Peminjaman::factory(5)->create();
    }
}
