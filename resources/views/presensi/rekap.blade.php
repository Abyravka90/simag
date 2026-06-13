@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><i class="bi bi-bar-chart"></i> {{ __('Rekap Presensi') }}</div>

                <div class="card-body">
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <select name="kelas_id" class="form-select" required>
                                <option value="">Pilih Kelas</option>
                                @foreach ($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="bulan" class="form-select">
                                @foreach ($bulanList as $key => $nama)
                                    <option value="{{ $key }}" {{ ($bulan ?? now()->month) == $key ? 'selected' : '' }}>
                                        {{ $nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="tahun" class="form-select">
                                @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                    <option value="{{ $y }}" {{ ($tahun ?? now()->year) == $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button>
                        </div>
                    </form>

                    @if ($rekap->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table simag-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama Siswa</th>
                                        <th>Hadir</th>
                                        <th>Sakit</th>
                                        <th>Izin</th>
                                        <th>Alpa</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $totHadir = 0; $totSakit = 0; $totIzin = 0; $totAlpa = 0;
                                    @endphp
                                    @foreach ($rekap as $item)
                                        @php
                                            $totHadir += $item->total_hadir;
                                            $totSakit += $item->total_sakit;
                                            $totIzin += $item->total_izin;
                                            $totAlpa += $item->total_alpa;
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->siswa->nisn }}</td>
                                            <td>{{ $item->siswa->nama }}</td>
                                            <td>{{ $item->total_hadir }}</td>
                                            <td>{{ $item->total_sakit }}</td>
                                            <td>{{ $item->total_izin }}</td>
                                            <td>{{ $item->total_alpa }}</td>
                                            <td>{{ $item->total_hadir + $item->total_sakit + $item->total_izin + $item->total_alpa }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <th colspan="3" class="text-end">Total</th>
                                        <th>{{ $totHadir }}</th>
                                        <th>{{ $totSakit }}</th>
                                        <th>{{ $totIzin }}</th>
                                        <th>{{ $totAlpa }}</th>
                                        <th>{{ $totHadir + $totSakit + $totIzin + $totAlpa }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @elseif (request('kelas_id'))
                        <div class="alert alert-info">Belum ada data presensi untuk kelas ini.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
