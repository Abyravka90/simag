@extends('layouts.app')

@section('title', 'Detail Kelas')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Detail Kelas</h4>
        <div>
            <a href="{{ route('admin.kelas.index') }}" class="btn btn-ghost"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table simag-table">
                <tr>
                    <th style="width: 200px;">ID</th>
                    <td>{{ $kelas->id }}</td>
                </tr>
                <tr>
                    <th>Nama Kelas</th>
                    <td>{{ $kelas->nama_kelas }}</td>
                </tr>
                <tr>
                    <th>Tingkat</th>
                    <td>{{ $kelas->tingkat }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ optional($kelas->created_at)->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Diperbarui</th>
                    <td>{{ optional($kelas->updated_at)->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
