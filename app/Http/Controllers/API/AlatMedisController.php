<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlatMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatMedisController extends Controller
{
    // GET /api/alat
    public function index()
    {
        return response()->json(AlatMedis::all());
    }

    // POST /api/alat
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'foto_alat' => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_alat')) {
            $data['foto_alat'] = $request->file('foto_alat')
                ->store('alat_medis', 'public');
        }

        $alat = AlatMedis::create($data);

        return response()->json($alat, 201);
    }

    // GET /api/alat/{id}
    public function show($id)
    {
        return response()->json(
            AlatMedis::findOrFail($id)
        );
    }

    // PUT /api/alat/{id}
    public function update(Request $request, $id)
    {
        $alat = AlatMedis::findOrFail($id);

        $data = $request->all();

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

    // DELETE /api/alat/{id}
    public function destroy($id)
    {
        $alat = AlatMedis::findOrFail($id);

        if ($alat->foto_alat) {
            Storage::disk('public')->delete($alat->foto_alat);
        }

        $alat->delete();

        return response()->json(['message' => 'Data deleted']);
    }
}
