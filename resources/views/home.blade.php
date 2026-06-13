@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-0">
    <h4 class="mb-4 fw-semibold" style="color: #1a1b22;">Dashboard</h4>

    @role('Admin')
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-people fs-1"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold" style="color: #00288e;">{{ $data['totalGuru'] ?? 0 }}</div>
                        <div class="text-muted small">Total Guru</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-person-video3 fs-1"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold" style="color: #00288e;">{{ $data['totalSiswa'] ?? 0 }}</div>
                        <div class="text-muted small">Total Siswa</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-building fs-1"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold" style="color: #00288e;">{{ $data['totalKelas'] ?? 0 }}</div>
                        <div class="text-muted small">Total Kelas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-database"></i> Menu Data Master</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-building d-block fs-4 mb-1"></i> Kelas
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-people d-block fs-4 mb-1"></i> Siswa
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-book d-block fs-4 mb-1"></i> Mapel
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('buku-pegangan.index') }}" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-journal-text d-block fs-4 mb-1"></i> Buku Pegangan
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endrole

    @role('Kepsek')
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-check fs-1"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold" style="color: #00288e;">{{ $data['totalAgendaMenunggu'] ?? 0 }}</div>
                        <div class="text-muted small">Agenda Belum Divalidasi</div>
                        <a href="{{ route('agenda.index') }}" class="btn btn-sm btn-outline-secondary mt-2"><i class="bi bi-eye"></i> Review</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-star fs-1"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold" style="color: #00288e;">{{ $data['totalProgramMenunggu'] ?? 0 }}</div>
                        <div class="text-muted small">Program Menunggu Approval</div>
                        <a href="{{ route('program-bantuan.index') }}" class="btn btn-sm btn-outline-secondary mt-2"><i class="bi bi-eye"></i> Review</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-bar-chart"></i> Rekap Presensi Bulan Ini</div>
        <div class="card-body">
            @if (!empty($data['rekapPresensiBulan']))
                <div class="row text-center g-3">
                    @foreach (['Hadir', 'Sakit', 'Izin', 'Alpa'] as $status)
                        <div class="col-3">
                            <div class="fw-bold fs-4">{{ $data['rekapPresensiBulan'][$status] ?? 0 }}</div>
                            <div class="small text-muted">{{ $status }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">Belum ada data presensi bulan ini.</p>
            @endif
        </div>
    </div>
    @endrole

    @role('Guru')
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-building fs-1"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold" style="color: #00288e;">{{ $data['kelasDiampu'] ?? 0 }}</div>
                        <div class="text-muted small">Kelas Diampu</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-week fs-1"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold" style="color: #00288e;">{{ $data['agendaMingguIni'] ?? 0 }}</div>
                        <div class="text-muted small">Agenda Minggu Ini</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon">
                            <i class="bi bi-exclamation-triangle fs-1"></i>
                        </div>
                        <div>
                            <div class="fs-3 fw-bold" style="color: #ba1a1a;">{{ ($data['siswaAlpa'] ?? collect())->count() }}</div>
                            <div class="text-muted small">Siswa Alpa ≥ 3x</div>
                        </div>
                    </div>
                    @if (!empty($data['siswaAlpa']) && $data['siswaAlpa']->count() > 0)
                        <ul class="mt-3 mb-0 small">
                            @foreach ($data['siswaAlpa'] as $item)
                                <li>{{ $item->siswa->nama }} ({{ $item->total }}x)</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-activity"></i> Aktivitas Saya</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('presensi.create') }}" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-clipboard-check d-block fs-4 mb-1"></i> Input Presensi
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('nilai.create') }}" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-bar-chart d-block fs-4 mb-1"></i> Input Nilai
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('agenda.create') }}" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-calendar-week d-block fs-4 mb-1"></i> Buat Agenda
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('program-bantuan.create') }}" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-star d-block fs-4 mb-1"></i> Program Bantuan
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endrole
</div>
@endsection
