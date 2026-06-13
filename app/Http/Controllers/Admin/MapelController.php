<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
    {
        $mapel = Mapel::all();

        return view('admin.mapel.index', compact('mapel'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'kode_mapel' => 'required|string|max:20|unique:mapels,kode_mapel',
        ]);

        Mapel::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Mata Pelajaran berhasil ditambahkan.']);
        }

        return redirect()->route('admin.mapel.index')->with('success', 'Mata Pelajaran berhasil ditambahkan.');
    }

    public function show($id)
    {
        $mapel = Mapel::findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($mapel);
        }

        return view('admin.mapel.show', compact('mapel'));
    }

    public function update(Request $request, $id)
    {
        $mapel = Mapel::findOrFail($id);

        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'kode_mapel' => 'required|string|max:20|unique:mapels,kode_mapel,'.$mapel->id,
        ]);

        $mapel->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Mata Pelajaran berhasil diperbarui.']);
        }

        return redirect()->route('admin.mapel.index')->with('success', 'Mata Pelajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mapel = Mapel::findOrFail($id);
        $mapel->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Mata Pelajaran berhasil dihapus.']);
        }

        return redirect()->route('admin.mapel.index')->with('success', 'Mata Pelajaran berhasil dihapus.');
    }
}
