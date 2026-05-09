<?php

namespace Database\Factories;

use App\Models\BukuTamu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BukuTamu>
 */
class BukuTamuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pengunjung' => $this->faker->name(),
            'instansi_asal' => $this->faker->company(),
            'tanggal_kunjungan' => $this->faker->date(),
            'keperluan_kunjungan' => $this->faker->sentence(),
            'nomor_kontak' => $this->faker->phoneNumber(),
        ];
    }
}
