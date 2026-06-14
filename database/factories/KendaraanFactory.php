<?php

namespace Database\Factories;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kendaraan>
 */
class KendaraanFactory extends Factory
{
    protected $model = Kendaraan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $brands = ['Toyota', 'Honda', 'Suzuki', 'Mitsubishi', 'Daihatsu', 'Nissan', 'Mazda'];
        $types = [
            'Toyota' => ['Avanza', 'Innova', 'Fortuner', 'Yaris', 'Rush'],
            'Honda' => ['Civic', 'Jazz', 'CRV', 'HRV', 'Brio', 'Mobilio'],
            'Suzuki' => ['Ertiga', 'Swift', 'Baleno', 'Jimny'],
            'Mitsubishi' => ['Pajero Sport', 'Xpander', 'Outlander', 'Triton'],
            'Daihatsu' => ['Xenia', 'Terios', 'Ayla', 'Sigra'],
            'Nissan' => ['Grand Livina', 'Serena', 'X-Trail'],
            'Mazda' => ['Mazda 2', 'Mazda 3', 'CX-5']
        ];

        $brand = $this->faker->randomElement($brands);
        $type = $this->faker->randomElement($types[$brand]);

        $regions = ['B', 'D', 'F', 'H', 'L', 'N', 'AB', 'AD'];
        $region = $this->faker->randomElement($regions);
        $number = $this->faker->numberBetween(1000, 9999);
        $suffix = strtoupper($this->faker->lexify('???'));
        $plat = $region . ' ' . $number . ' ' . $suffix;

        return [
            'plat_nomor' => substr($plat, 0, 15),
            'id_pelanggan' => Pelanggan::factory(),
            'merk' => $brand,
            'tipe' => $type,
            'tahun' => $this->faker->numberBetween(2005, 2026),
        ];
    }
}
