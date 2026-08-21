<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKomikRequest;
use App\Http\Requests\UpdateKomikRequest;
use App\Http\Resources\KomikResource;
use App\Services\KomikService;
use App\Traits\ApiResponse;

class KomikController extends Controller
{
    use ApiResponse;

    public function __construct(private KomikService $komikService) {}

    public function index()
    {
        return $this->success(KomikResource::collection($this->komikService->index()), 'Data komik berhasil diambil.');
    }

    public function store(StoreKomikRequest $request)
    {
        $komik = $this->komikService->store($request->validated());

        return $this->success(new KomikResource($komik), 'Komik berhasil dibuat.', 201);
    }

    public function show(string $id)
    {
        return $this->success(new KomikResource($this->komikService->show($id)), 'Detail komik berhasil diambil.');
    }

    public function update(UpdateKomikRequest $request, string $id)
    {
        $komik = $this->komikService->update($id, $request->validated());

        return $this->success(new KomikResource($komik), 'Komik berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $this->komikService->destroy($id);

        return $this->success(null, 'Komik berhasil dihapus.');
    }
}
