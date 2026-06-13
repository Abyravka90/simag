<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\ProgramBantuan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): Renderable
    {
        $user = auth()->user();
        $data = [];

        if ($user->hasRole('Admin')) {
            $data['totalGuru'] = User::role('Guru')->count();
            $data['totalSiswa'] = Siswa::count();
            $data['totalKelas'] = Kelas::count();
        }

        if ($user->hasRole('Kepsek')) {
            $data['totalAgendaMenunggu'] = Agenda::where('status_validasi', 'Menunggu')->count();
            $data['totalProgramMenunggu'] = ProgramBantuan::where('status', 'Diajukan')->count();
            $data['rekapPresensiBulan'] = Presensi::select('status', DB::raw('count(*) as total'))
                ->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->groupBy('status')
                ->pluck('total', 'status');
        }

        if ($user->hasRole('Guru')) {
            $data['kelasDiampu'] = Agenda::where('user_id', $user->id)
                ->distinct('kelas_id')
                ->count('kelas_id');

            $data['agendaMingguIni'] = Agenda::where('user_id', $user->id)
                ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])
                ->count();

            $data['siswaAlpa'] = Presensi::select('siswa_id', DB::raw('count(*) as total'))
                ->where('status', 'Alpa')
                ->whereHas('siswa', function ($q) {
                    $q->whereHas('kelas');
                })
                ->groupBy('siswa_id')
                ->having('total', '>=', 3)
                ->with('siswa:id,nama,nisn,kelas_id')
                ->get();
        }

        return view('home', compact('data'));
    }
}
