<?php

namespace Database\Factories;

use App\Models\SukuCadang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SukuCadang>
 */
class SukuCadangFactory extends Factory
{
    protected $model = SukuCadang::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $spareparts = [
            'Oli Mesin Shell Helix HX7 1L',
            'Oli Mesin Castrol Magnatec 4L',
            'Filter Oli Toyota Avanza',
            'Filter Oli Honda Jazz',
            'Filter Udara Suzuki Ertiga',
            'Filter Udara Honda Mobilio',
            'Busi Denso Iridium',
            'Busi NGK Standar',
            'Kampas Rem Depan Bendix Avanza',
            'Kampas Rem Belakang Akebono',
            'Aki GS Astra Hybrid NS40',
            'Aki Amaron Maintenance Free',
            'V-Belt Suzuki Carry',
            'Saringan Bensin Toyota Innova',
            'Kopling Set LUK Toyota Avanza',
            'Shockbreaker Depan Kayaba Excel-G',
            'Shockbreaker Belakang Kayaba Ultra',
            'Minyak Rem Prestone DOT 4 300ml',
            'Air Radiator Coolant Prestone 1L',
            'Bohlam Lampu Depan Osram H4',
            'Wiper Blade Bosch Advantage 20"',
            'Wiper Blade Bosch Advantage 16"',
            'Thermostat Toyota Kijang',
            'Alternator Suzuki Ertiga',
            'Kompresor AC Denso Avanza',
            'Karet Wiper Set',
            'Minyak Power Steering STP 1L',
            'Kabel Busi Racing',
            'Bearing Roda Depan NSK',
            'Kampas Kopling Honda Civic'
        ];

        return [
            'nama_suku_cadang' => $this->faker->unique()->randomElement($spareparts),
            'harga_satuan' => $this->faker->randomFloat(2, 25000, 1500000),
            'stok' => $this->faker->numberBetween(10, 100),
        ];
    }
}
