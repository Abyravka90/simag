@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><i class="bi bi-bar-chart"></i> {{ __('Rekap Nilai') }}</div>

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
                        <div class="col-md-4">
                            <select name="mapel_id" class="form-select" required>
                                <option value="">Pilih Mapel</option>
                                @foreach ($mapels as $mapel)
                                    <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                        {{ $mapel->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button>
                        </div>
                    </form>

                    @if (!empty($rekap))
                        <div class="mb-3">
                            <h5>Kelas: {{ $selectedKelas->nama_kelas ?? '-' }} | Mapel: {{ $selectedMapel->nama_mapel ?? '-' }}</h5>
                        </div>

                        <div class="table-responsive">
                            <table class="table simag-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama Siswa</th>
                                        <th>Rata-rata Formatif (40%)</th>
                                        <th>Rata-rata Sumatif (40%)</th>
                                        <th>PAS (20%)</th>
                                        <th>Nilai Akhir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rekap as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item['siswa']->nisn }}</td>
                                            <td>{{ $item['siswa']->nama }}</td>
                                            <td>{{ number_format($item['rata_formatif'], 2) }}</td>
                                            <td>{{ number_format($item['rata_sumatif'], 2) }}</td>
                                            <td>{{ number_format($item['pas'], 2) }}</td>
                                            <td class="fw-bold">{{ number_format($item['nilai_akhir'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    @php
                                        $avgFormatif = collect($rekap)->avg('rata_formatif');
                                        $avgSumatif = collect($rekap)->avg('rata_sumatif');
                                        $avgPas = collect($rekap)->avg('pas');
                                        $avgAkhir = collect($rekap)->avg('nilai_akhir');
                                    @endphp
                                    <tr>
                                        <th colspan="3" class="text-end">Rata-rata Kelas</th>
                                        <th>{{ number_format($avgFormatif, 2) }}</th>
                                        <th>{{ number_format($avgSumatif, 2) }}</th>
                                        <th>{{ number_format($avgPas, 2) }}</th>
                                        <th>{{ number_format($avgAkhir, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @elseif (request('kelas_id') && request('mapel_id'))
                        <div class="alert alert-info">Belum ada data nilai untuk kelas dan mapel ini.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
