<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use App\Http\Resources\KategoriResource;
use App\Services\KategoriService;
use App\Traits\ApiResponse;

class KategoriController extends Controller
{
    use ApiResponse;

    public function __construct(private KategoriService $kategoriService) {}

    public function index()
    {
        return $this->success(KategoriResource::collection($this->kategoriService->index()), 'Data kategori berhasil diambil.');
    }

    public function store(StoreKategoriRequest $request)
    {
        $kategori = $this->kategoriService->store($request->validated());

        return $this->success(new KategoriResource($kategori), 'Kategori berhasil dibuat.', 201);
    }

    public function show(string $id)
    {
        return $this->success(new KategoriResource($this->kategoriService->show($id)), 'Detail kategori berhasil diambil.');
    }

    public function update(UpdateKategoriRequest $request, string $id)
    {
        $kategori = $this->kategoriService->update($id, $request->validated());

        return $this->success(new KategoriResource($kategori), 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $this->kategoriService->destroy($id);

        return $this->success(null, 'Kategori berhasil dihapus.');
    }
}
