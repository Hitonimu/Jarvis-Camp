<?php

namespace App\Services;

use App\Models\Komik;
use App\Models\Peminjaman;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PeminjamanService
{
    public function index(): Collection
    {
        return Peminjaman::with(['anggota', 'komik'])->get();
    }

    public function store(array $data): Peminjaman
    {
        return DB::transaction(function () use ($data) {
            $komik = Komik::findOrFail($data['komik_id']);

            if ($komik->stok < 1) {
                throw new Exception('Stok komik habis.');
            }

            $peminjaman = Peminjaman::create([
                'anggota_id' => $data['anggota_id'],
                'komik_id' => $data['komik_id'],
                'tanggal_pinjam' => Carbon::now()->toDateString(),
                'status' => 'dipinjam',
            ]);

            $komik->decrement('stok');

            return $peminjaman->load(['anggota', 'komik']);
        });
    }

    public function show(int|string $id): Peminjaman
    {
        return Peminjaman::with(['anggota', 'komik'])->findOrFail($id);
    }

    public function update(int|string $id, array $data): Peminjaman
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update($data);

        return $peminjaman->load(['anggota', 'komik']);
    }

    public function destroy(int|string $id): bool
    {
        $peminjaman = Peminjaman::findOrFail($id);

        return $peminjaman->delete();
    }

    public function kembali(int|string $id): Peminjaman
    {
        return DB::transaction(function () use ($id) {
            $peminjaman = Peminjaman::with('komik')->findOrFail($id);

            if ($peminjaman->status === 'dikembalikan') {
                throw new Exception('Komik ini sudah dikembalikan sebelumnya.');
            }

            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => Carbon::now()->toDateString(),
            ]);

            $peminjaman->komik->increment('stok');

            return $peminjaman->load(['anggota', 'komik']);
        });
    }
}
