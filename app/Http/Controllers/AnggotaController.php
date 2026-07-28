<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::all();

        return response()->json($anggota);
    }

    public function store(Request $request)
    {
        $anggota = Anggota::create($request->all());

        return response()->json($anggota, 201);
    }

    public function show(string $id)
    {
        $anggota = Anggota::findOrFail($id);

        return response()->json($anggota);
    }

    public function update(Request $request, string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->update($request->all());

        return response()->json($anggota);
    }

    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return response()->json(null, 204);
    }
}
