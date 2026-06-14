<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Servis;
use App\Models\SukuCadang;
use App\Models\DetailServis;

class ServisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sukucadangs = SukuCadang::all();

        if ($sukucadangs->isEmpty()) {
            return;
        }

        Servis::factory()->count(50)->create()->each(function ($servis) use ($sukucadangs) {
            $numItems = rand(1, 3);
            $totalBiaya = 0;

            $selectedParts = $sukucadangs->random($numItems);

            foreach ($selectedParts as $part) {
                $jumlah = rand(1, 2);
                
                if ($part->stok >= $jumlah) {
                    $subtotal = $jumlah * $part->harga_satuan;
                    
                    DetailServis::create([
                        'id_servis' => $servis->id_servis,
                        'id_suku_cadang' => $part->id_suku_cadang,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal,
                    ]);

                    $part->decrement('stok', $jumlah);

                    $totalBiaya += $subtotal;
                }
            }

            $servis->update([
                'total_biaya' => $totalBiaya,
            ]);
        });
    }
}
