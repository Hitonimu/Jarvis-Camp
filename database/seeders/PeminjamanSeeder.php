<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Komik;
use App\Models\Peminjaman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $anggota = Anggota::first();
        $komiks = Komik::where('stok', '>', 0)->take(3)->get();

        foreach ($komiks as $komik) {
            Peminjaman::create([
                'anggota_id' => $anggota->id,
                'komik_id' => $komik->id,
                'tanggal_pinjam' => Carbon::now()->toDateString(),
                'status' => 'dipinjam',
            ]);

            $komik->decrement('stok');
        }
    }
}
