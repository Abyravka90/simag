<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\ProgramBantuan;
use App\Models\Siswa;
use App\Models\TujuanPembelajaran;
use App\Services\ProgramBantuanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramBantuanController extends Controller
{
    protected $programBantuanService;

    public function __construct(ProgramBantuanService $programBantuanService)
    {
        $this->programBantuanService = $programBantuanService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = ProgramBantuan::with('user', 'mapel', 'kelas', 'tp');

        if (! $user->hasRole('Kepsek')) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $programs = $query->latest()->paginate(20);

        return view('program-bantuan.index', compact('programs'));
    }

    public function create(Request $request)
    {
        $mapels = Mapel::all();
        $kelasList = Kelas::all();
        $tps = collect();
        $siswaList = collect();
        $nilaiAwalList = [];

        if ($request->filled('mapel_id')) {
            $tps = TujuanPembelajaran::where('mapel_id', $request->mapel_id)->get();
        }

        if ($request->filled('mapel_id') && $request->filled('kelas_id') && $request->filled('jenis')) {
            if ($request->jenis === 'Remedial' && $request->filled('tp_id')) {
                $siswaList = $this->programBantuanService->getSiswaRemedialOtomatis(
                    $request->mapel_id,
                    $request->kelas_id,
                    $request->tp_id
                );

                foreach ($siswaList as $siswa) {
                    $nilaiAwalList[$siswa->id] = $this->programBantuanService->getNilaiAwal(
                        $siswa->id,
                        $request->mapel_id,
                        $request->tp_id
                    );
                }
            } elseif ($request->jenis === 'Pengayaan') {
                $siswaList = Siswa::where('kelas_id', $request->kelas_id)
                    ->orderBy('nama')
                    ->get();
            }
        }

        return view('program-bantuan.create', compact(
            'mapels', 'kelasList', 'tps', 'siswaList', 'nilaiAwalList'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:Pengayaan,Remedial',
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tp_id' => 'nullable|exists:tujuan_pembelajarans,id',
            'bentuk_kegiatan' => 'required|string',
            'waktu_pelaksanaan' => 'required|date',
            'siswa_ids' => 'required|array',
            'siswa_ids.*' => 'exists:siswas,id',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'Draft';

        $program = ProgramBantuan::create($validated);

        $pivotData = [];
        foreach ($validated['siswa_ids'] as $siswaId) {
            $nilaiAwal = null;
            if ($validated['jenis'] === 'Remedial' && $validated['tp_id']) {
                $nilaiAwal = $this->programBantuanService->getNilaiAwal(
                    $siswaId,
                    $validated['mapel_id'],
                    $validated['tp_id']
                );
            }
            $pivotData[$siswaId] = ['nilai_awal' => $nilaiAwal];
        }

        $program->siswas()->attach($pivotData);

        return redirect()->route('program-bantuan.index')
            ->with('success', 'Program berhasil disimpan.');
    }

    public function show(ProgramBantuan $programBantuan)
    {
        $programBantuan->load('user', 'mapel', 'kelas', 'tp', 'siswas');

        return view('program-bantuan.show', compact('programBantuan'));
    }

    public function edit(Request $request, ProgramBantuan $programBantuan)
    {
        if ($programBantuan->status !== 'Draft') {
            abort(403, 'Only draft programs can be edited.');
        }

        $mapels = Mapel::all();
        $kelasList = Kelas::all();
        $tps = TujuanPembelajaran::where('mapel_id', $programBantuan->mapel_id)->get();
        $siswaList = Siswa::where('kelas_id', $programBantuan->kelas_id)
            ->orderBy('nama')
            ->get();
        $selectedSiswaIds = $programBantuan->siswas->pluck('id')->toArray();
        $nilaiAwalList = [];

        foreach ($programBantuan->siswas as $siswa) {
            $nilaiAwalList[$siswa->id] = $siswa->pivot->nilai_awal;
        }

        return view('program-bantuan.edit', compact(
            'programBantuan', 'mapels', 'kelasList', 'tps',
            'siswaList', 'selectedSiswaIds', 'nilaiAwalList'
        ));
    }

    public function update(Request $request, ProgramBantuan $programBantuan)
    {
        if ($programBantuan->status !== 'Draft') {
            abort(403, 'Only draft programs can be updated.');
        }

        $validated = $request->validate([
            'jenis' => 'required|in:Pengayaan,Remedial',
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tp_id' => 'nullable|exists:tujuan_pembelajarans,id',
            'bentuk_kegiatan' => 'required|string',
            'waktu_pelaksanaan' => 'required|date',
            'siswa_ids' => 'required|array',
            'siswa_ids.*' => 'exists:siswas,id',
        ]);

        $programBantuan->update($validated);

        $pivotData = [];
        foreach ($validated['siswa_ids'] as $siswaId) {
            $nilaiAwal = null;
            if ($validated['jenis'] === 'Remedial' && $validated['tp_id']) {
                $nilaiAwal = $this->programBantuanService->getNilaiAwal(
                    $siswaId,
                    $validated['mapel_id'],
                    $validated['tp_id']
                );
            }
            $pivotData[$siswaId] = ['nilai_awal' => $nilaiAwal];
        }

        $programBantuan->siswas()->sync($pivotData);

        return redirect()->route('program-bantuan.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(ProgramBantuan $programBantuan)
    {
        if ($programBantuan->status !== 'Draft') {
            abort(403, 'Only draft programs can be deleted.');
        }

        $programBantuan->delete();

        return redirect()->route('program-bantuan.index')
            ->with('success', 'Program berhasil dihapus.');
    }

    public function ajukan(ProgramBantuan $programBantuan)
    {
        if ($programBantuan->status !== 'Draft') {
            return back()->with('error', 'Hanya program berstatus Draft yang dapat diajukan.');
        }

        $programBantuan->update(['status' => 'Diajukan']);

        return redirect()->route('program-bantuan.index')
            ->with('success', 'Program berhasil diajukan.');
    }

    public function approve(Request $request, ProgramBantuan $programBantuan)
    {
        $request->validate([
            'catatan' => 'nullable|string',
        ]);

        $programBantuan->update([
            'status' => 'Disetujui',
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('program-bantuan.index')
            ->with('success', 'Program berhasil disetujui.');
    }

    public function tolak(Request $request, ProgramBantuan $programBantuan)
    {
        $request->validate([
            'catatan' => 'required|string',
        ]);

        $programBantuan->update([
            'status' => 'Ditolak',
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('program-bantuan.index')
            ->with('success', 'Program ditolak.');
    }

    public function inputNilaiAkhir(Request $request, ProgramBantuan $programBantuan)
    {
        $request->validate([
            'nilai_akhir' => 'required|array',
            'nilai_akhir.*' => 'nullable|numeric|min:0|max:100',
        ]);

        foreach ($request->nilai_akhir as $siswaId => $nilaiAkhir) {
            if ($programBantuan->siswas()->where('siswa_id', $siswaId)->exists()) {
                $programBantuan->siswas()->updateExistingPivot($siswaId, [
                    'nilai_akhir' => $nilaiAkhir ?: null,
                ]);
            }
        }

        return redirect()->route('program-bantuan.show', $programBantuan)
            ->with('success', 'Nilai akhir berhasil disimpan.');
    }
}
