<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnggotaRequest;
use App\Http\Requests\UpdateAnggotaRequest;
use App\Http\Resources\AnggotaResource;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::all();

        return AnggotaResource::collection($anggota);
    }

    public function store(StoreAnggotaRequest $request)
    {
        $anggota = Anggota::create($request->validated());

        return (new AnggotaResource($anggota))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $anggota = Anggota::findOrFail($id);

        return new AnggotaResource($anggota);
    }

    public function update(UpdateAnggotaRequest $request, string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->update($request->validated());

        return new AnggotaResource($anggota);
    }

    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return response()->json(null, 204);
    }
}
