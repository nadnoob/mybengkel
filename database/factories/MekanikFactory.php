<?php

namespace Database\Factories;

use App\Models\Mekanik;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mekanik>
 */
class MekanikFactory extends Factory
{
    protected $model = Mekanik::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_lengkap' => $this->faker->name(),
            'spesialis' => $this->faker->randomElement(['Mesin', 'Transmisi', 'Kelistrikan', 'AC Mobil', 'Kaki-kaki & Rem', 'Tune-up & Servis Rutin']),
            'nomor_telpon' => $this->faker->phoneNumber(),
        ];
    }
}
