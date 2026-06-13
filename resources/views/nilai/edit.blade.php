@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-pencil"></i> {{ __('Edit Nilai') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('nilai.update', $nilai) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Siswa</label>
                            <input type="text" class="form-control" value="{{ $nilai->siswa->nama }} ({{ $nilai->siswa->nisn }})" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mapel</label>
                            <input type="text" class="form-control" value="{{ $nilai->mapel->nama_mapel }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis</label>
                            <select name="jenis" class="form-select" required>
                                <option value="Formatif" {{ $nilai->jenis === 'Formatif' ? 'selected' : '' }}>Formatif</option>
                                <option value="Sumatif" {{ $nilai->jenis === 'Sumatif' ? 'selected' : '' }}>Sumatif</option>
                                <option value="PAS" {{ $nilai->jenis === 'PAS' ? 'selected' : '' }}>PAS</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">TP</label>
                            <select name="tp_id" class="form-select">
                                <option value="">-</option>
                                @foreach ($tps as $tp)
                                    <option value="{{ $tp->id }}" {{ $nilai->tp_id == $tp->id ? 'selected' : '' }}>
                                        {{ $tp->kode_tp }} - {{ $tp->deskripsi_tp }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nilai</label>
                            <input type="number" name="nilai" class="form-control" value="{{ $nilai->nilai }}" min="0" max="100" step="0.01" required>
                            @error('nilai')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
