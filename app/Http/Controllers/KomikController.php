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

    protected KomikService $komikService;

    public function __construct(KomikService $komikService)
    {
        $this->komikService = $komikService;
    }

    public function index()
    {
        $komiks = $this->komikService->getAll();

        return KomikResource::collection($komiks);
    }

    public function store(StoreKomikRequest $request)
    {
        $komik = $this->komikService->create($request->validated());

        return (new KomikResource($komik->load('kategori')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $komik = $this->komikService->getById($id);

        return new KomikResource($komik);
    }

    public function update(UpdateKomikRequest $request, string $id)
    {
        $komik = $this->komikService->getById($id);
        $komik = $this->komikService->update($komik, $request->validated());

        return new KomikResource($komik);
    }

    public function destroy(string $id)
    {
        $komik = $this->komikService->getById($id);
        $this->komikService->delete($komik);

        return response()->json(null, 204);
    }
}
