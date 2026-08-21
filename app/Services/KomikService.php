<?php

namespace App\Services;

use App\Models\Komik;
use Illuminate\Database\Eloquent\Collection;

class KomikService
{
    public function getAll(): Collection
    {
        return Komik::with('kategori')->get();
    }

    public function getById(int|string $id): Komik
    {
        return Komik::with('kategori')->findOrFail($id);
    }

    public function create(array $data): Komik
    {
        return Komik::create($data);
    }

    public function update(Komik $komik, array $data): Komik
    {
        $komik->update($data);

        return $komik->load('kategori');
    }

    public function delete(Komik $komik): bool
    {
        return $komik->delete();
    }
}
