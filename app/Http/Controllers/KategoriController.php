<?php

namespace App\Http\Controllers;

use App\Http\Resources\KategoriResource;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return KategoriResource::collection(Kategori::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        $kategori = Kategori::create($validated);

        return (new KategoriResource($kategori))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        return new KategoriResource($kategori);
    }

    public function update(Request $request, string $id)
    {
        $kategori = Kategori::findOrFail($id);
        
        $validated = $request->validate([
            'nama_kategori' => 'sometimes|required|string|max:255',
        ]);

        $kategori->update($validated);

        return new KategoriResource($kategori);
    }

    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return response()->json(null, 204);
    }
}
