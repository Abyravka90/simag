<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::all();

        return view('admin.kelas.index', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'tingkat' => 'required|string|max:255',
        ]);

        Kelas::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Kelas berhasil ditambahkan.']);
        }

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kelas = Kelas::findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($kelas);
        }

        return view('admin.kelas.show', compact('kelas'));
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'tingkat' => 'required|string|max:255',
        ]);

        $kelas->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Kelas berhasil diperbarui.']);
        }

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Kelas berhasil dihapus.']);
        }

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
