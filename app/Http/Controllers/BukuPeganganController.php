<?php

namespace App\Http\Controllers;

use App\Models\BukuPegangan;
use App\Models\Mapel;
use Illuminate\Http\Request;

class BukuPeganganController extends Controller
{
    public function index()
    {
        $bukuPegangans = BukuPegangan::with('mapel')->latest()->paginate(20);
        $mapels = Mapel::all();

        return view('buku-pegangan.index', compact('bukuPegangans', 'mapels'));
    }

    public function create()
    {
        if (! auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $mapels = Mapel::all();

        return view('buku-pegangan.create', compact('mapels'));
    }

    public function store(Request $request)
    {
        if (! auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer|min:1900|max:'.(date('Y') + 1),
            'isbn' => 'nullable|string|max:255',
            'mapel_id' => 'required|exists:mapels,id',
            'jenis' => 'required|in:Guru,Siswa',
            'jumlah' => 'required|integer|min:1',
        ]);

        $buku = BukuPegangan::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Buku pegangan berhasil ditambahkan.',
                'data' => $buku->load('mapel'),
            ]);
        }

        return redirect()->route('buku-pegangan.index')
            ->with('success', 'Buku pegangan berhasil ditambahkan.');
    }

    public function show(BukuPegangan $bukuPegangan)
    {
        $bukuPegangan->load('mapel');

        if (request()->wantsJson()) {
            return response()->json($bukuPegangan);
        }

        return view('buku-pegangan.show', compact('bukuPegangan'));
    }

    public function edit(BukuPegangan $bukuPegangan)
    {
        if (! auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $mapels = Mapel::all();

        return view('buku-pegangan.edit', compact('bukuPegangan', 'mapels'));
    }

    public function update(Request $request, BukuPegangan $bukuPegangan)
    {
        if (! auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer|min:1900|max:'.(date('Y') + 1),
            'isbn' => 'nullable|string|max:255',
            'mapel_id' => 'required|exists:mapels,id',
            'jenis' => 'required|in:Guru,Siswa',
            'jumlah' => 'required|integer|min:1',
        ]);

        $bukuPegangan->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Buku pegangan berhasil diperbarui.',
                'data' => $bukuPegangan->fresh()->load('mapel'),
            ]);
        }

        return redirect()->route('buku-pegangan.index')
            ->with('success', 'Buku pegangan berhasil diperbarui.');
    }

    public function destroy(BukuPegangan $bukuPegangan)
    {
        if (! auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $bukuPegangan->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Buku pegangan berhasil dihapus.',
            ]);
        }

        return redirect()->route('buku-pegangan.index')
            ->with('success', 'Buku pegangan berhasil dihapus.');
    }
}
