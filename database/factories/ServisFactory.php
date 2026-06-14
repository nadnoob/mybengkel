<?php

namespace Database\Factories;

use App\Models\Servis;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Servis>
 */
class ServisFactory extends Factory
{
    protected $model = Servis::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $services = [
            'Servis berkala 10.000 km, ganti oli mesin dan filter oli.',
            'Tune up mesin, pembersihan busi, dan ganti filter udara.',
            'Ganti kampas rem depan dan belakang karena aus.',
            'Perbaikan sistem AC mobil, tambah freon, dan ganti filter AC.',
            'Servis kaki-kaki, ganti shockbreaker belakang, dan spooring balancing.',
            'Ganti aki mobil baru karena aki lama sudah tekor.',
            'Ganti oli transmisi matik dan kuras minyak rem.',
            'Perbaikan mesin pincang, ganti busi baru, dan bersihkan throttle body.',
            'Servis AC tidak dingin, ganti kompresor AC dan bersihkan evaporator.',
            'Ganti v-belt mesin, air radiator coolant, dan filter bensin.'
        ];

        return [
            'plat_nomor' => Kendaraan::inRandomOrder()->first()?->plat_nomor ?? Kendaraan::factory(),
            'id_mekanik' => Mekanik::inRandomOrder()->first()?->id_mekanik ?? Mekanik::factory(),
            'tanggal_servis' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'deskripsi' => $this->faker->randomElement($services),
            'total_biaya' => 0.00,
        ];
    }
}
