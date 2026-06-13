@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-eye"></i> {{ __('Detail Presensi') }}</div>

                <div class="card-body">
                    <table class="table simag-table">
                        <tr>
                            <th>Siswa</th>
                            <td>{{ $presensi->siswa->nama }} ({{ $presensi->siswa->nisn }})</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>{{ $presensi->tanggal->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ $presensi->status }}</td>
                        </tr>
                        <tr>
                            <th>Input Oleh</th>
                            <td>{{ $presensi->user->name }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('presensi.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
