<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use App\Models\TujuanPembelajaran;
use Illuminate\Http\Request;

class TujuanPembelajaranController extends Controller
{
    public function index()
    {
        $tujuanPembelajaran = TujuanPembelajaran::with('mapel')->get();
        $mapels = Mapel::all();

        return view('admin.tp.index', compact('tujuanPembelajaran', 'mapels'));
    }

    public function create()
    {
        $mapels = Mapel::all();

        return view('admin.tp.create', compact('mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'kode_tp' => 'required|string|max:50',
            'deskripsi_tp' => 'required|string',
        ]);

        TujuanPembelajaran::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Tujuan Pembelajaran berhasil ditambahkan.']);
        }

        return redirect()->route('admin.tp.index')->with('success', 'Tujuan Pembelajaran berhasil ditambahkan.');
    }

    public function show(TujuanPembelajaran $tujuanPembelajaran)
    {
        $tujuanPembelajaran->load('mapel');

        if (request()->wantsJson()) {
            return response()->json($tujuanPembelajaran);
        }

        return view('admin.tp.show', compact('tujuanPembelajaran'));
    }

    public function edit(TujuanPembelajaran $tujuanPembelajaran)
    {
        $mapels = Mapel::all();

        return view('admin.tp.edit', compact('tujuanPembelajaran', 'mapels'));
    }

    public function update(Request $request, TujuanPembelajaran $tujuanPembelajaran)
    {
        $validated = $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'kode_tp' => 'required|string|max:50',
            'deskripsi_tp' => 'required|string',
        ]);

        $tujuanPembelajaran->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Tujuan Pembelajaran berhasil diperbarui.']);
        }

        return redirect()->route('admin.tp.index')->with('success', 'Tujuan Pembelajaran berhasil diperbarui.');
    }

    public function destroy(TujuanPembelajaran $tujuanPembelajaran)
    {
        $tujuanPembelajaran->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Tujuan Pembelajaran berhasil dihapus.']);
        }

        return redirect()->route('admin.tp.index')->with('success', 'Tujuan Pembelajaran berhasil dihapus.');
    }
}
