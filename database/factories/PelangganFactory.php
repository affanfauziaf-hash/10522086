<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PelangganFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_lengkap' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'nomor_hp' => fake()->numerify('08##########'),
            'alamat_email' => fake()->unique()->safeEmail(),
            'foto_pelanggan' => null,
        ];
    }
}