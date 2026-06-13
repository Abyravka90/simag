@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-eye"></i> {{ __('Detail Agenda Pembelajaran') }}</div>

                <div class="card-body">
                    <table class="table simag-table">
                        <tr>
                            <th style="width: 200px;">Guru</th>
                            <td>{{ $agenda->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Jam Ke</th>
                            <td>{{ $agenda->jam_ke }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>{{ $agenda->kelas->nama_kelas }}</td>
                        </tr>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <td>{{ $agenda->mapel->nama_mapel }}</td>
                        </tr>
                        <tr>
                            <th>Materi Pokok</th>
                            <td>{{ $agenda->materi_pokok }}</td>
                        </tr>
                        <tr>
                            <th>Kegiatan Pembelajaran</th>
                            <td>{{ $agenda->kegiatan_pembelajaran }}</td>
                        </tr>
                        @if ($agenda->keterangan)
                            <tr>
                                <th>Keterangan</th>
                                <td>{{ $agenda->keterangan }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Status Validasi</th>
                            <td>
                                @php
                                    $badgeClass = match ($agenda->status_validasi) {
                                        'Disetujui' => 'badge-soft-success',
                                        'Ditolak' => 'badge-soft-danger',
                                        default => 'badge-soft-warning',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $agenda->status_validasi }}</span>
                            </td>
                        </tr>
                        @if ($agenda->catatan_kepsek)
                            <tr>
                                <th>Catatan Kepsek</th>
                                <td>{{ $agenda->catatan_kepsek }}</td>
                            </tr>
                        @endif
                    </table>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <div>
                            <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn-ghost"><i class="bi bi-pencil"></i> Edit</a>
                        </div>
                    </div>

                    @if (Auth::user()->hasRole('Kepsek') && $agenda->status_validasi === 'Menunggu')
                        <hr>
                        <h5 class="mb-3">Form Validasi</h5>
                        <form method="POST" action="{{ route('agenda.validasi', $agenda) }}" id="form-validasi">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="status-disetujui" value="Disetujui" required>
                                        <label class="form-check-label text-success" for="status-disetujui">Disetujui</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="status-ditolak" value="Ditolak">
                                        <label class="form-check-label text-danger" for="status-ditolak">Ditolak</label>
                                    </div>
                                </div>
                                @error('status')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Catatan <small class="text-muted">(opsional)</small></label>
                                <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="3" placeholder="Masukkan catatan validasi...">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success" id="btn-validasi"><i class="bi bi-send"></i> Kirim Validasi</button>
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
    document.getElementById('btn-validasi')?.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Kirim Validasi?',
            text: 'Status validasi akan diperbarui.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, kirim!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('form-validasi').submit();
            }
        });
    });
</script>
@endpush
