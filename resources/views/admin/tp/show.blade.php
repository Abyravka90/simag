@extends('layouts.app')

@section('title', 'Detail Tujuan Pembelajaran')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Detail Tujuan Pembelajaran</h4>
        <div>
            <a href="{{ route('admin.tp.index') }}" class="btn btn-ghost"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('admin.tp.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table simag-table">
                <tr>
                    <th style="width: 200px;">ID</th>
                    <td>{{ $tujuanPembelajaran->id }}</td>
                </tr>
                <tr>
                    <th>Mata Pelajaran</th>
                    <td>{{ $tujuanPembelajaran->mapel->nama_mapel ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kode TP</th>
                    <td>{{ $tujuanPembelajaran->kode_tp }}</td>
                </tr>
                <tr>
                    <th>Deskripsi TP</th>
                    <td>{{ $tujuanPembelajaran->deskripsi_tp }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ $tujuanPembelajaran->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Diperbarui</th>
                    <td>{{ $tujuanPembelajaran->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
