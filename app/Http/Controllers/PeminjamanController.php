<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Requests\UpdatePeminjamanRequest;
use App\Http\Resources\PeminjamanResource;
use App\Services\PeminjamanService;
use App\Traits\ApiResponse;
use Exception;

class PeminjamanController extends Controller
{
    use ApiResponse;

    public function __construct(private PeminjamanService $peminjamanService) {}

    public function index()
    {
        return $this->success(PeminjamanResource::collection($this->peminjamanService->index()), 'Data peminjaman berhasil diambil.');
    }

    public function store(StorePeminjamanRequest $request)
    {
        try {
            $peminjaman = $this->peminjamanService->store($request->validated());

            return $this->success(new PeminjamanResource($peminjaman), 'Peminjaman berhasil dibuat.', 201);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 400);
        }
    }

    public function show(string $id)
    {
        return $this->success(new PeminjamanResource($this->peminjamanService->show($id)), 'Detail peminjaman berhasil diambil.');
    }

    public function update(UpdatePeminjamanRequest $request, string $id)
    {
        $peminjaman = $this->peminjamanService->update($id, $request->validated());

        return $this->success(new PeminjamanResource($peminjaman), 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $this->peminjamanService->destroy($id);

        return $this->success(null, 'Peminjaman berhasil dihapus.');
    }

    public function kembali(string $id)
    {
        try {
            $peminjaman = $this->peminjamanService->kembali($id);

            return $this->success(new PeminjamanResource($peminjaman), 'Komik berhasil dikembalikan.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 400);
        }
    }
}
