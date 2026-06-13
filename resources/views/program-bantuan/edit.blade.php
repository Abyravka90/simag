@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><i class="bi bi-pencil"></i> {{ __('Edit Program') }}</div>

                <div class="card-body">

                    <form method="POST" action="{{ route('program-bantuan.update', $programBantuan) }}" id="form-program">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label class="form-label">Jenis Program</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis" id="jenis-pengayaan" value="Pengayaan" {{ old('jenis', $programBantuan->jenis) == 'Pengayaan' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="jenis-pengayaan">Pengayaan</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis" id="jenis-remedial" value="Remedial" {{ old('jenis', $programBantuan->jenis) == 'Remedial' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="jenis-remedial">Remedial</label>
                                    </div>
                                </div>
                                @error('jenis')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Mata Pelajaran</label>
                                <select name="mapel_id" class="form-select @error('mapel_id') is-invalid @enderror">
                                    <option value="">Pilih Mapel</option>
                                    @foreach ($mapels as $mapel)
                                        <option value="{{ $mapel->id }}" {{ old('mapel_id', $programBantuan->mapel_id) == $mapel->id ? 'selected' : '' }}>
                                            {{ $mapel->nama_mapel }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('mapel_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Kelas</label>
                                <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
                                    <option value="">Pilih Kelas</option>
                                    @foreach ($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" {{ old('kelas_id', $programBantuan->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tujuan Pembelajaran</label>
                                <select name="tp_id" class="form-select @error('tp_id') is-invalid @enderror">
                                    <option value="">Pilih TP</option>
                                    @foreach ($tps as $tp)
                                        <option value="{{ $tp->id }}" {{ old('tp_id', $programBantuan->tp_id) == $tp->id ? 'selected' : '' }}>
                                            {{ $tp->kode_tp }} - {{ Str::limit($tp->deskripsi_tp, 50) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tp_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <h5 class="mb-3">Daftar Siswa</h5>
                        <div class="table-responsive">
                            <table class="table simag-table">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">Pilih</th>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama Siswa</th>
                                        @if ($programBantuan->jenis === 'Remedial')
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
                                                    {{ in_array($siswa->id, $selectedSiswaIds) ? 'checked' : '' }}>
                                            </td>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $siswa->nisn }}</td>
                                            <td>{{ $siswa->nama }}</td>
                                            @if ($programBantuan->jenis === 'Remedial')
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
                            <textarea name="bentuk_kegiatan" class="form-control @error('bentuk_kegiatan') is-invalid @enderror" rows="4" required>{{ old('bentuk_kegiatan', $programBantuan->bentuk_kegiatan) }}</textarea>
                            @error('bentuk_kegiatan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Waktu Pelaksanaan</label>
                            <input type="date" name="waktu_pelaksanaan" class="form-control @error('waktu_pelaksanaan') is-invalid @enderror"
                                value="{{ old('waktu_pelaksanaan', $programBantuan->waktu_pelaksanaan) }}" required>
                            @error('waktu_pelaksanaan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('program-bantuan.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-success" id="btn-update"><i class="bi bi-check-lg"></i> Update Program</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('btn-update')?.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Update Program?',
            text: 'Data program akan diperbarui.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, update!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('form-program').submit();
            }
        });
    });
</script>
@endpush
