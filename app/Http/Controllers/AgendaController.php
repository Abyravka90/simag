<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $kelasList = Kelas::all();

        $query = Agenda::with('user', 'kelas', 'mapel');

        if (! $user->hasRole('Kepsek')) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $agendas = $query->latest('tanggal')->paginate(20);

        return view('agenda.index', compact('agendas', 'kelasList'));
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->hasRole('Kepsek')) {
            $kelasList = Kelas::all();
            $mapels = Mapel::all();
        } else {
            $mapelDiampu = $user->mapelDiampu()->withPivot('kelas_id')->get();
            $kelasIds = $mapelDiampu->pluck('pivot.kelas_id')->unique();
            $kelasList = Kelas::whereIn('id', $kelasIds)->get();
            $mapels = $mapelDiampu->unique('id');
        }

        return view('agenda.create', compact('kelasList', 'mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam_ke' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapels,id',
            'materi_pokok' => 'required|string',
            'kegiatan_pembelajaran' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $user = auth()->user();

        if (! $user->hasRole('Kepsek')) {
            $isValid = $user->mapelDiampu()
                ->wherePivot('kelas_id', $validated['kelas_id'])
                ->where('mapel_id', $validated['mapel_id'])
                ->exists();

            if (! $isValid) {
                return back()->with('error', 'Anda tidak berhak mengajar mata pelajaran/kelas tersebut.');
            }
        }

        $validated['user_id'] = $user->id;

        Agenda::create($validated);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil disimpan.');
    }

    public function show(Agenda $agenda)
    {
        $agenda->load('user', 'kelas', 'mapel');

        return view('agenda.show', compact('agenda'));
    }

    public function edit(Agenda $agenda)
    {
        $user = Auth::user();

        if (! $user->hasRole('Kepsek') && $agenda->user_id !== $user->id) {
            abort(403);
        }

        $kelasList = Kelas::all();
        $mapels = Mapel::all();

        return view('agenda.edit', compact('agenda', 'kelasList', 'mapels'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $user = Auth::user();

        if (! $user->hasRole('Kepsek') && $agenda->user_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam_ke' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapels,id',
            'materi_pokok' => 'required|string',
            'kegiatan_pembelajaran' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $agenda->update($validated);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        $user = Auth::user();

        if (! $user->hasRole('Kepsek') && $agenda->user_id !== $user->id) {
            abort(403);
        }

        $agenda->delete();

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }

    public function validasi(Request $request, Agenda $agenda)
    {
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
            'catatan' => 'nullable|string',
        ]);

        $agenda->update([
            'status_validasi' => $request->status,
            'catatan_kepsek' => $request->catatan,
        ]);

        return redirect()->route('agenda.index')
            ->with('success', 'Status validasi berhasil diperbarui.');
    }
}
