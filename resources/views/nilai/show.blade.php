@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-eye"></i> {{ __('Detail Nilai') }}</div>

                <div class="card-body">
                    <table class="table simag-table">
                        <tr>
                            <th>Siswa</th>
                            <td>{{ $nilai->siswa->nama }} ({{ $nilai->siswa->nisn }})</td>
                        </tr>
                        <tr>
                            <th>Mapel</th>
                            <td>{{ $nilai->mapel->nama_mapel }}</td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td>{{ $nilai->jenis }}</td>
                        </tr>
                        <tr>
                            <th>TP</th>
                            <td>{{ $nilai->tp ? $nilai->tp->kode_tp . ' - ' . $nilai->tp->deskripsi_tp : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nilai</th>
                            <td>{{ number_format($nilai->nilai, 2) }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
