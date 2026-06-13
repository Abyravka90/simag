@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><i class="bi bi-plus-lg"></i> {{ __('Buat Program Pengayaan / Remedial') }}</div>

                <div class="card-body">

                    <form method="GET" action="{{ route('program-bantuan.create') }}" class="row g-3 mb-4" id="filter-form">
                        <div class="col-md-3">
                            <label class="form-label">Jenis Program</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis" id="jenis-pengayaan" value="Pengayaan" {{ request('jenis') == 'Pengayaan' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="form-check-label" for="jenis-pengayaan">Pengayaan</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis" id="jenis-remedial" value="Remedial" {{ request('jenis') == 'Remedial' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="form-check-label" for="jenis-remedial">Remedial</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-select" onchange="this.form.submit()">
                                <option value="">Pilih Mapel</option>
                                @foreach ($mapels as $mapel)
                                    <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                        {{ $mapel->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kelas</label>
                            <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                                <option value="">Pilih Kelas</option>
                                @foreach ($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tujuan Pembelajaran</label>
                            <select name="tp_id" class="form-select" onchange="this.form.submit()" {{ $tps->isEmpty() ? 'disabled' : '' }}>
                                <option value="">Pilih TP</option>
                                @foreach ($tps as $tp)
                                    <option value="{{ $tp->id }}" {{ request('tp_id') == $tp->id ? 'selected' : '' }}>
                                        {{ $tp->kode_tp }} - {{ Str::limit($tp->deskripsi_tp, 50) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>

                    @if (request('mapel_id') && request('kelas_id') && request('jenis'))
                        <form method="POST" action="{{ route('program-bantuan.store') }}" id="form-program">
                            @csrf
                            <input type="hidden" name="mapel_id" value="{{ request('mapel_id') }}">
                            <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
                            <input type="hidden" name="tp_id" value="{{ request('tp_id') }}">
                            <input type="hidden" name="jenis" value="{{ request('jenis') }}">

                            @if ($siswaList->isNotEmpty())
                                <h5 class="mb-3">
                                    Daftar Siswa
                                    @if (request('jenis') === 'Remedial')
                                        <small class="text-muted">(Siswa dengan rata-rata Formatif &lt; 75 otomatis terpilih)</small>
                                    @endif
                                </h5>

                                <div class="table-responsive">
                                    <table class="table simag-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Pilih</th>
                                                <th>No</th>
                                                <th>NISN</th>
                                                <th>Nama Siswa</th>
                                                @if (request('jenis') === 'Remedial' && request('tp_id'))
                                                    <th>Nilai Awal</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($siswaList as $siswa)
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="checkbox" name="siswa_ids[]" value="{{ $siswa->id }}"
                                                            class="form-check-input"
                                                            {{ request('jenis') === 'Remedial' ? 'checked' : '' }}>
                                                    </td>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $siswa->nisn }}</td>
                                                    <td>{{ $siswa->nama }}</td>
                                                    @if (request('jenis') === 'Remedial' && request('tp_id'))
                                                        <td>{{ isset($nilaiAwalList[$siswa->id]) ? number_format($nilaiAwalList[$siswa->id], 2) : '-' }}</td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <h5 class="mb-3">Detail Program</h5>

                                <div class="mb-3">
                                    <label class="form-label">Bentuk Kegiatan</label>
                                    <textarea name="bentuk_kegiatan" class="form-control @error('bentuk_kegiatan') is-invalid @enderror" rows="4" required>{{ old('bentuk_kegiatan') }}</textarea>
                                    @error('bentuk_kegiatan')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Waktu Pelaksanaan</label>
                                    <input type="date" name="waktu_pelaksanaan" class="form-control @error('waktu_pelaksanaan') is-invalid @enderror" value="{{ old('waktu_pelaksanaan', date('Y-m-d')) }}" required>
                                    @error('waktu_pelaksanaan')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-between">
                                <a href="{{ route('program-bantuan.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                                <button type="submit" class="btn btn-success" id="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Program</button>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    @if (request('jenis') === 'Remedial' && !request('tp_id'))
                                        Silakan pilih Tujuan Pembelajaran untuk memuat siswa remedial.
                                    @else
                                        Tidak ada siswa yang memenuhi kriteria.
                                    @endif
                                </div>
                            @endif
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('btn-simpan')?.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Simpan Program?',
            text: 'Data program akan disimpan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('form-program').submit();
            }
        });
    });
</script>
@endpush
