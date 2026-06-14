<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pelanggan>
 */
class PelangganFactory extends Factory
{
    protected $model = Pelanggan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_depan' => $this->faker->firstName(),
            'nama_tengah' => $this->faker->optional(0.6)->firstName(),
            'nama_belakang' => $this->faker->lastName(),
            'nomor_telpon' => $this->faker->unique()->phoneNumber(),
        ];
    }
}
