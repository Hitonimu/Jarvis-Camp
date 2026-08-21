<?php

namespace App\Services;

use App\Models\Komik;
use App\Models\Peminjaman;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PeminjamanService
{
    /**
     * Proses peminjaman komik oleh anggota.
     *
     * @return Peminjaman
     *
     * @throws Exception
     */
    public function pinjam(array $data)
    {
        return DB::transaction(function () use ($data) {
            $komik = Komik::findOrFail($data['komik_id']);

            if ($komik->stok < 1) {
                throw new Exception('Stok komik tidak mencukupi.');
            }

            $peminjaman = Peminjaman::create([
                'anggota_id' => $data['anggota_id'],
                'komik_id' => $data['komik_id'],
                'tanggal_pinjam' => Carbon::now()->toDateString(),
                'status' => 'dipinjam',
            ]);

            $komik->decrement('stok');

            return $peminjaman;
        });
    }
}
