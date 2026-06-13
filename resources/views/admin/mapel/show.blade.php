@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Detail Mata Pelajaran</h4>
        <div>
            <a href="{{ route('admin.mapel.index') }}" class="btn btn-ghost"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table simag-table">
                <tr>
                    <th style="width: 200px;">ID</th>
                    <td>{{ $mapel->id }}</td>
                </tr>
                <tr>
                    <th>Kode Mapel</th>
                    <td>{{ $mapel->kode_mapel }}</td>
                </tr>
                <tr>
                    <th>Nama Mapel</th>
                    <td>{{ $mapel->nama_mapel }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ $mapel->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Diperbarui</th>
                    <td>{{ $mapel->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
