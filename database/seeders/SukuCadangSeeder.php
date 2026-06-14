<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SukuCadang;

class SukuCadangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SukuCadang::factory()->count(30)->create();
    }
}
