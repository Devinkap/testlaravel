<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlatMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatMedisApiController extends Controller
{
    // READ (ALL)
    public function index()
    {
        return response()->json(AlatMedis::all());
    }

    // CREATE
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'foto_alat' => 'nullable|image|max:2048'
        ]);

        $data = $request->only('nama_alat');

        if ($request->hasFile('foto_alat')) {
            $data['foto_alat'] = $request->file('foto_alat')
                ->store('alat_medis', 'public');
        }

        return response()->json(
            AlatMedis::create($data),
            201
        );
    }

    // READ (BY ID)
    public function show($id)
    {
        return response()->json(
            AlatMedis::findOrFail($id)
        );
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $alat = AlatMedis::findOrFail($id);

        $data = $request->only('nama_alat');

        if ($request->hasFile('foto_alat')) {
            if ($alat->foto_alat) {
                Storage::disk('public')->delete($alat->foto_alat);
            }

            $data['foto_alat'] = $request->file('foto_alat')
                ->store('alat_medis', 'public');
        }

        $alat->update($data);

        return response()->json($alat);
    }

    // DELETE
    public function destroy($id)
    {
        $alat = AlatMedis::findOrFail($id);

        if ($alat->foto_alat) {
            Storage::disk('public')->delete($alat->foto_alat);
        }

        $alat->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
