<?php

namespace App\Http\Controllers;

use App\Services\PeminjamanService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    use ApiResponse;

    protected PeminjamanService $peminjamanService;

    public function __construct(PeminjamanService $peminjamanService)
    {
        $this->peminjamanService = $peminjamanService;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => ['required', 'exists:anggota,id'],
            'komik_id' => ['required', 'exists:komiks,id'],
        ]);

        try {
            $peminjaman = $this->peminjamanService->pinjam($validated)->load(['anggota', 'komik']);

            return $this->success($peminjaman, 'Peminjaman berhasil dibuat.', 201);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 400);
        }
    }
}
