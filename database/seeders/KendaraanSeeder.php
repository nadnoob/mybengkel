<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kendaraan;
use App\Models\Pelanggan;

class KendaraanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelanggans = Pelanggan::all();

        if ($pelanggans->isEmpty()) {
            return;
        }

        for ($i = 0; $i < 20; $i++) {
            Kendaraan::factory()->create([
                'id_pelanggan' => $pelanggans->random()->id_pelanggan,
            ]);
        }
    }
}
