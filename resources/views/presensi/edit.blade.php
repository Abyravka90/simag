@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-pencil"></i> {{ __('Edit Presensi') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('presensi.update', $presensi) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Siswa</label>
                            <input type="text" class="form-control" value="{{ $presensi->siswa->nama }} ({{ $presensi->siswa->nisn }})" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="text" class="form-control" value="{{ $presensi->tanggal->format('d/m/Y') }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <div>
                                @foreach (['Hadir', 'Sakit', 'Izin', 'Alpa'] as $status)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status"
                                            id="status-{{ $status }}" value="{{ $status }}"
                                            {{ $presensi->status === $status ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status-{{ $status }}">{{ $status }}</label>
                                    </div>
                                @endforeach
                            </div>
                            @error('status')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('presensi.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
