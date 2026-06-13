<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\TujuanPembelajaran;
use App\Services\NilaiService;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    protected $nilaiService;

    public function __construct(NilaiService $nilaiService)
    {
        $this->nilaiService = $nilaiService;
    }

    public function index(Request $request)
    {
        $mapels = Mapel::all();
        $kelasList = Kelas::all();

        $query = Nilai::with('siswa.kelas', 'mapel', 'tp');

        if ($request->filled('mapel_id')) {
            $query->where('mapel_id', $request->mapel_id);
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $nilais = $query->latest()->paginate(20);
        $tps = TujuanPembelajaran::all();
        $siswas = Siswa::orderBy('nama')->get();

        return view('nilai.index', compact('nilais', 'mapels', 'kelasList', 'tps', 'siswas'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $mapelDiampu = $user->mapelDiampu()->withPivot('kelas_id')->get();
        $mapels = $mapelDiampu->unique('id');
        $kelasList = Kelas::whereIn('id', $mapelDiampu->pluck('pivot.kelas_id')->unique())->get();
        $tps = collect();

        if ($request->filled('mapel_id')) {
            $tps = TujuanPembelajaran::where('mapel_id', $request->mapel_id)->get();
        }

        $siswaList = collect();
        if ($request->filled('kelas_id') && $request->filled('mapel_id')) {
            $siswaList = Siswa::where('kelas_id', $request->kelas_id)
                ->orderBy('nama')
                ->get();
        }

        return view('nilai.create', compact('mapels', 'kelasList', 'tps', 'siswaList'));
    }

    public function store(Request $request)
    {
        if ($request->wantsJson()) {
            $validated = $request->validate([
                'siswa_id' => 'required|exists:siswas,id',
                'mapel_id' => 'required|exists:mapels,id',
                'jenis' => 'required|in:Formatif,Sumatif,PAS',
                'tp_id' => 'nullable|exists:tujuan_pembelajarans,id',
                'nilai' => 'required|numeric|min:0|max:100',
            ]);

            $user = auth()->user();
            if (! $user->hasRole('Admin')) {
                $isValid = $user->mapelDiampu()->where('mapel_id', $validated['mapel_id'])->exists();
                if (! $isValid) {
                    return response()->json(['success' => false, 'message' => 'Anda tidak berhak menginput nilai untuk mata pelajaran tersebut.'], 403);
                }
            }

            $tpId = $validated['jenis'] === 'Formatif' ? $validated['tp_id'] : null;

            $nilai = Nilai::create([
                'siswa_id' => $validated['siswa_id'],
                'mapel_id' => $validated['mapel_id'],
                'tp_id' => $tpId,
                'jenis' => $validated['jenis'],
                'nilai' => $validated['nilai'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Nilai berhasil disimpan.',
                'data' => $nilai->load('siswa.kelas', 'mapel', 'tp'),
            ]);
        }

        $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'required|exists:kelas,id',
            'jenis' => 'required|in:Formatif,Sumatif,PAS',
            'tp_id' => 'nullable|exists:tujuan_pembelajarans,id',
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:0|max:100',
        ]);

        $user = auth()->user();
        if (! $user->hasRole('Admin')) {
            $isValid = $user->mapelDiampu()->where('mapel_id', $request->mapel_id)->exists();
            if (! $isValid) {
                return back()->with('error', 'Anda tidak berhak menginput nilai untuk mata pelajaran tersebut.');
            }
        }

        $siswaIds = Siswa::where('kelas_id', $request->kelas_id)->pluck('id');
        $tpId = $request->jenis === 'Formatif' ? $request->tp_id : null;

        foreach ($request->nilai as $siswaId => $score) {
            if (! in_array($siswaId, $siswaIds->toArray())) {
                continue;
            }

            Nilai::create([
                'siswa_id' => $siswaId,
                'mapel_id' => $request->mapel_id,
                'tp_id' => $tpId,
                'jenis' => $request->jenis,
                'nilai' => $score,
            ]);
        }

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil disimpan.');
    }

    public function show($id)
    {
        $nilai = Nilai::with('siswa.kelas', 'mapel', 'tp')->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($nilai);
        }

        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $mapels = Mapel::all();
        $tps = TujuanPembelajaran::where('mapel_id', $nilai->mapel_id)->get();

        return view('nilai.edit', compact('nilai', 'mapels', 'tps'));
    }

    public function update(Request $request, $id)
    {
        $nilai = Nilai::findOrFail($id);

        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
            'jenis' => 'required|in:Formatif,Sumatif,PAS',
            'tp_id' => 'nullable|exists:tujuan_pembelajarans,id',
        ]);

        $tpId = $request->jenis === 'Formatif' ? $request->tp_id : null;

        $nilai->update([
            'nilai' => $request->nilai,
            'jenis' => $request->jenis,
            'tp_id' => $tpId,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Nilai berhasil diperbarui.',
                'data' => $nilai->fresh()->load('siswa.kelas', 'mapel', 'tp'),
            ]);
        }

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);

        $nilai->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Nilai berhasil dihapus.',
            ]);
        }

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil dihapus.');
    }

    public function rekap(Request $request)
    {
        $kelasList = Kelas::all();
        $mapels = Mapel::all();

        $rekap = [];
        $selectedKelas = null;
        $selectedMapel = null;

        if ($request->filled('kelas_id') && $request->filled('mapel_id')) {
            $selectedKelas = Kelas::find($request->kelas_id);
            $selectedMapel = Mapel::find($request->mapel_id);
            $rekap = $this->nilaiService->getRekapKelas($request->kelas_id, $request->mapel_id);
        }

        return view('nilai.rekap', compact('kelasList', 'mapels', 'rekap', 'selectedKelas', 'selectedMapel'));
    }

    public function exportPdf()
    {
        abort(404, 'PDF export will be implemented with dompdf.');
    }
}
