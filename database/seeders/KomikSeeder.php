<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Komik;
use Illuminate\Database\Seeder;

class KomikSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriIds = Kategori::pluck('id');

        Komik::factory()->count(20)->create([
            'kategori_id' => fn () => $kategoriIds->random(),
        ]);
    }
}
