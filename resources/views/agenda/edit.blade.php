@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-pencil"></i> {{ __('Edit Agenda Pembelajaran') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('agenda.update', $agenda) }}" id="form-agenda">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $agenda->tanggal) }}" required>
                            @error('tanggal')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jam Ke</label>
                            <input type="text" name="jam_ke" class="form-control @error('jam_ke') is-invalid @enderror" value="{{ old('jam_ke', $agenda->jam_ke) }}" placeholder="Contoh: 1-2 atau 3" required>
                            @error('jam_ke')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                                <option value="">Pilih Kelas</option>
                                @foreach ($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ old('kelas_id', $agenda->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kelas_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-select @error('mapel_id') is-invalid @enderror" required>
                                <option value="">Pilih Mapel</option>
                                @foreach ($mapels as $mapel)
                                    <option value="{{ $mapel->id }}" {{ old('mapel_id', $agenda->mapel_id) == $mapel->id ? 'selected' : '' }}>
                                        {{ $mapel->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                            @error('mapel_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Materi Pokok</label>
                            <textarea name="materi_pokok" class="form-control @error('materi_pokok') is-invalid @enderror" rows="3" required>{{ old('materi_pokok', $agenda->materi_pokok) }}</textarea>
                            @error('materi_pokok')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kegiatan Pembelajaran</label>
                            <textarea name="kegiatan_pembelajaran" class="form-control @error('kegiatan_pembelajaran') is-invalid @enderror" rows="3" required>{{ old('kegiatan_pembelajaran', $agenda->kegiatan_pembelajaran) }}</textarea>
                            @error('kegiatan_pembelajaran')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan <small class="text-muted">(opsional)</small></label>
                            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="2">{{ old('keterangan', $agenda->keterangan) }}</textarea>
                            @error('keterangan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary" id="btn-simpan"><i class="bi bi-check-lg"></i> Update Agenda</button>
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
    document.getElementById('btn-simpan')?.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Update Agenda?',
            text: 'Data agenda akan diperbarui.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, update!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('form-agenda').submit();
            }
        });
    });
</script>
@endpush
