@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><i class="bi bi-eye"></i> {{ __('Detail Program') }}</div>

                <div class="card-body">
                                <table class="table simag-table">
                        <tr>
                            <th style="width: 200px;">Guru</th>
                            <td>{{ $programBantuan->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Program</th>
                            <td>
                                @php
                                    $jenisBadge = $programBantuan->jenis === 'Pengayaan' ? 'badge-soft-success' : 'badge-soft-warning';
                                @endphp
                                <span class="badge {{ $jenisBadge }}">{{ $programBantuan->jenis }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <td>{{ $programBantuan->mapel->nama_mapel }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>{{ $programBantuan->kelas->nama_kelas }}</td>
                        </tr>
                        <tr>
                            <th>Tujuan Pembelajaran</th>
                            <td>{{ $programBantuan->tp ? $programBantuan->tp->kode_tp . ' - ' . $programBantuan->tp->deskripsi_tp : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Bentuk Kegiatan</th>
                            <td>{{ $programBantuan->bentuk_kegiatan }}</td>
                        </tr>
                        <tr>
                            <th>Waktu Pelaksanaan</th>
                            <td>{{ \Carbon\Carbon::parse($programBantuan->waktu_pelaksanaan)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @php
                                    $statusBadge = match ($programBantuan->status) {
                                        'Disetujui' => 'badge-soft-success',
                                        'Ditolak' => 'badge-soft-danger',
                                        'Diajukan' => 'badge-soft-info',
                                        default => 'badge-soft-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $statusBadge }}">{{ $programBantuan->status }}</span>
                            </td>
                        </tr>
                        @if ($programBantuan->catatan)
                            <tr>
                                <th>Catatan</th>
                                <td>{{ $programBantuan->catatan }}</td>
                            </tr>
                        @endif
                    </table>

                    <h5 class="mb-3">Daftar Siswa</h5>
                    <div class="table-responsive">
                        <table class="table simag-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NISN</th>
                                    <th>Nama Siswa</th>
                                    <th>Nilai Awal</th>
                                    <th>Nilai Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($programBantuan->siswas as $siswa)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $siswa->nisn }}</td>
                                        <td>{{ $siswa->nama }}</td>
                                        <td>{{ $siswa->pivot->nilai_awal ? number_format($siswa->pivot->nilai_awal, 2) : '-' }}</td>
                                        <td>{{ $siswa->pivot->nilai_akhir ? number_format($siswa->pivot->nilai_akhir, 2) : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada siswa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('program-bantuan.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <div>
                            @if ($programBantuan->status === 'Draft' && !Auth::user()->hasRole('Kepsek'))
                                <a href="{{ route('program-bantuan.edit', $programBantuan) }}" class="btn btn-ghost"><i class="bi bi-pencil"></i> Edit</a>
                            @endif
                        </div>
                    </div>

                    @if (Auth::user()->hasRole('Kepsek') && $programBantuan->status === 'Diajukan')
                        <hr>
                        <h5 class="mb-3">Verifikasi Program</h5>
                        <form method="POST" action="{{ route('program-bantuan.approve', $programBantuan) }}" class="d-inline">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Catatan <small class="text-muted">(opsional untuk disetujui, wajib untuk ditolak)</small></label>
                                <textarea name="catatan" class="form-control" rows="3" placeholder="Masukkan catatan..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success" id="btn-approve"><i class="bi bi-check-circle"></i> Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('program-bantuan.tolak', $programBantuan) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger" id="btn-tolak"><i class="bi bi-x-circle"></i> Tolak</button>
                        </form>
                    @endif

                    @if ($programBantuan->status === 'Disetujui' && !Auth::user()->hasRole('Kepsek'))
                        <hr>
                        <h5 class="mb-3">Input Nilai Akhir</h5>
                        <form method="POST" action="{{ route('program-bantuan.input-nilai-akhir', $programBantuan) }}" id="form-nilai-akhir">
                            @csrf
                            <div class="table-responsive">
                    <table class="table simag-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Siswa</th>
                                            <th>Nilai Awal</th>
                                            <th>Nilai Akhir</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($programBantuan->siswas as $siswa)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $siswa->nama }}</td>
                                                <td>{{ $siswa->pivot->nilai_awal ? number_format($siswa->pivot->nilai_awal, 2) : '-' }}</td>
                                                <td>
                                                    <input type="number" name="nilai_akhir[{{ $siswa->id }}]"
                                                        class="form-control" min="0" max="100" step="0.01"
                                                        value="{{ $siswa->pivot->nilai_akhir ?? '' }}"
                                                        placeholder="0-100">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <button type="submit" class="btn btn-primary" id="btn-simpan-nilai"><i class="bi bi-check-lg"></i> Simpan Nilai Akhir</button>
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
    document.getElementById('btn-approve')?.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Setujui Program?',
            text: 'Program akan disetujui.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, setujui!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                this.closest('form').submit();
            }
        });
    });

    document.getElementById('btn-tolak')?.addEventListener('click', function(e) {
        e.preventDefault();
        const form = this.closest('form');
        const catatan = form.previousElementSibling.querySelector('textarea').value.trim();
        if (!catatan) {
            Swal.fire({
                title: 'Catatan Diperlukan',
                text: 'Silakan isi catatan terlebih dahulu untuk menolak program.',
                icon: 'warning',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'OK'
            });
            return;
        }
        Swal.fire({
            title: 'Tolak Program?',
            text: 'Program akan ditolak.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, tolak!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    document.getElementById('btn-simpan-nilai')?.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Simpan Nilai Akhir?',
            text: 'Nilai akhir siswa akan disimpan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('form-nilai-akhir').submit();
            }
        });
    });
</script>
@endpush
