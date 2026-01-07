<?php

namespace App\Http\Controllers;

use App\Models\AlatMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatMedisController extends Controller
{
    public function index()
    {
        $alat = AlatMedis::paginate(5);
        return view('alat.index', compact('alat'));
    }

    public function create()
    {
        return view('alat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'foto_alat' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_alat')) {
            $data['foto_alat'] = $request->file('foto_alat')
                ->store('alat_medis', 'public');
        }

        AlatMedis::create($data);
        return redirect()->route('alat.index');
    }

    public function edit($id)
    {
        $alat = AlatMedis::findOrFail($id);
        return view('alat.edit', compact('alat'));
    }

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
        return redirect()->route('alat.index');
    }

    public function destroy($id)
    {
        $alat = AlatMedis::findOrFail($id);

        if ($alat->foto_alat) {
            Storage::disk('public')->delete($alat->foto_alat);
        }

        $alat->delete();
        return redirect()->route('alat.index');
    }
}
