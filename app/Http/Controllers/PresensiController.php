<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $kelasList = Kelas::all();

        $query = Presensi::with('siswa.kelas', 'user');

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }

        $presensis = $query->latest('tanggal')->paginate(20);

        return view('presensi.index', compact('presensis', 'kelasList'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $kelasIds = $user->mapelDiampu()->withPivot('kelas_id')->get()->pluck('pivot.kelas_id')->unique();
        $kelasList = Kelas::whereIn('id', $kelasIds)->get();
        $siswaList = collect();
        $existingPresensi = collect();

        if ($request->filled('kelas_id')) {
            $siswaList = Siswa::where('kelas_id', $request->kelas_id)->orderBy('nama')->get();
            $tanggal = $request->tanggal ?? Carbon::today()->toDateString();
            $existingPresensi = Presensi::whereDate('tanggal', $tanggal)
                ->whereIn('siswa_id', $siswaList->pluck('id'))
                ->get()
                ->keyBy('siswa_id');
        }

        return view('presensi.create', compact('kelasList', 'siswaList', 'existingPresensi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date',
            'presensi' => 'required|array',
            'presensi.*' => 'required|in:Hadir,Sakit,Izin,Alpa',
        ]);

        $tanggal = $request->tanggal;
        $userId = Auth::id();

        foreach ($request->presensi as $siswaId => $status) {
            Presensi::updateOrCreate(
                ['siswa_id' => $siswaId, 'tanggal' => $tanggal],
                ['user_id' => $userId, 'status' => $status]
            );
        }

        return redirect()->route('presensi.index')
            ->with('success', 'Presensi berhasil disimpan.');
    }

    public function show($id)
    {
        $presensi = Presensi::with('siswa.kelas', 'user')->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($presensi);
        }

        return view('presensi.show', compact('presensi'));
    }

    public function edit(Presensi $presensi)
    {
        $kelasList = Kelas::all();

        return view('presensi.edit', compact('presensi', 'kelasList'));
    }

    public function update(Request $request, $id)
    {
        $presensi = Presensi::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Hadir,Sakit,Izin,Alpa',
        ]);

        $presensi->update([
            'status' => $request->status,
            'user_id' => Auth::id(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Presensi berhasil diperbarui.',
                'data' => $presensi->fresh()->load('siswa.kelas', 'user'),
            ]);
        }

        return redirect()->route('presensi.index')
            ->with('success', 'Presensi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $presensi = Presensi::findOrFail($id);

        $presensi->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Presensi berhasil dihapus.',
            ]);
        }

        return redirect()->route('presensi.index')
            ->with('success', 'Presensi berhasil dihapus.');
    }

    public function rekap(Request $request)
    {
        $kelasList = Kelas::all();

        $kelasId = $request->input('kelas_id');
        $bulan = $request->input('bulan', Carbon::now()->month);
        $tahun = $request->input('tahun', Carbon::now()->year);

        $rekap = collect();

        if ($kelasId) {
            $siswaIds = Siswa::where('kelas_id', $kelasId)->pluck('id');

            $rekap = Presensi::selectRaw("
                    siswa_id,
                    COUNT(CASE WHEN status = 'Hadir' THEN 1 END) as total_hadir,
                    COUNT(CASE WHEN status = 'Sakit' THEN 1 END) as total_sakit,
                    COUNT(CASE WHEN status = 'Izin' THEN 1 END) as total_izin,
                    COUNT(CASE WHEN status = 'Alpa' THEN 1 END) as total_alpa
                ")
                ->whereIn('siswa_id', $siswaIds)
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->groupBy('siswa_id')
                ->with('siswa')
                ->get();
        }

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return view('presensi.rekap', compact('kelasList', 'rekap', 'bulan', 'tahun', 'bulanList'));
    }
}
