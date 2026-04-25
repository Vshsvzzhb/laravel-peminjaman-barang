<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Peminjaman>
 */
class PeminjamanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_peminjam' => $this->faker->name(),
            'barang_id' => \App\Models\Barang::inRandomOrder()->first()->id,
            'tgl_pinjam' => now(),
            'status' => 'Dipinjam',
        ];
    }
}
