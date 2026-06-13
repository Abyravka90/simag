@extends('layouts.app')

@section('title', 'Detail Tahun Ajaran')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Detail Tahun Ajaran</h4>
        <div>
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="btn btn-ghost"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table simag-table">
                <tr>
                    <th style="width: 200px;">ID</th>
                    <td>{{ $tahunAjaran->id }}</td>
                </tr>
                <tr>
                    <th>Tahun</th>
                    <td>{{ $tahunAjaran->tahun }}</td>
                </tr>
                <tr>
                    <th>Semester</th>
                    <td>{{ $tahunAjaran->semester }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($tahunAjaran->status_aktif)
                            <span class="badge badge-soft-success">Aktif</span>
                        @else
                            <span class="badge badge-soft-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ $tahunAjaran->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Diperbarui</th>
                    <td>{{ $tahunAjaran->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
