<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnggotaRequest;
use App\Http\Requests\UpdateAnggotaRequest;
use App\Http\Resources\AnggotaResource;
use App\Services\AnggotaService;
use App\Traits\ApiResponse;

class AnggotaController extends Controller
{
    use ApiResponse;

    public function __construct(private AnggotaService $anggotaService) {}

    public function index()
    {
        return $this->success(AnggotaResource::collection($this->anggotaService->index()), 'Data anggota berhasil diambil.');
    }

    public function store(StoreAnggotaRequest $request)
    {
        $anggota = $this->anggotaService->store($request->validated());

        return $this->success(new AnggotaResource($anggota), 'Anggota berhasil dibuat.', 201);
    }

    public function show(string $id)
    {
        return $this->success(new AnggotaResource($this->anggotaService->show($id)), 'Detail anggota berhasil diambil.');
    }

    public function update(UpdateAnggotaRequest $request, string $id)
    {
        $anggota = $this->anggotaService->update($id, $request->validated());

        return $this->success(new AnggotaResource($anggota), 'Anggota berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $this->anggotaService->destroy($id);

        return $this->success(null, 'Anggota berhasil dihapus.');
    }
}
