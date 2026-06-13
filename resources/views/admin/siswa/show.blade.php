@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Detail Siswa</h4>
        <div>
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-ghost"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="text-center mb-4">
                <img src="{{ $siswa->foto ? asset('storage/'.$siswa->foto) : asset('img/no-photo.svg') }}" alt="Foto" width="120" height="120" style="object-fit: cover; border-radius: 8px;">
            </div>

            <table class="table simag-table">
                <tr>
                    <th style="width: 200px;">ID</th>
                    <td>{{ $siswa->id }}</td>
                </tr>
                <tr>
                    <th>NISN</th>
                    <td>{{ $siswa->nisn }}</td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td>{{ $siswa->nama }}</td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td>{{ $siswa->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ $siswa->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Diperbarui</th>
                    <td>{{ $siswa->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
