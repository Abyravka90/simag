@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-star"></i> {{ __('Program Pengayaan & Remedial') }}</span>
                    <a href="{{ route('program-bantuan.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Buat Program</a>
                </div>

                <div class="card-body">

                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <select name="jenis" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="Pengayaan" {{ request('jenis') == 'Pengayaan' ? 'selected' : '' }}>Pengayaan</option>
                                <option value="Remedial" {{ request('jenis') == 'Remedial' ? 'selected' : '' }}>Remedial</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                                <option value="Diajukan" {{ request('status') == 'Diajukan' ? 'selected' : '' }}>Diajukan</option>
                                <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                            <a href="{{ route('program-bantuan.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table simag-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    @if (Auth::user()->hasRole('Kepsek'))
                                        <th>Guru</th>
                                    @endif
                                    <th>Jenis</th>
                                    <th>Mapel</th>
                                    <th>Kelas</th>
                                    <th>TP</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($programs as $program)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        @if (Auth::user()->hasRole('Kepsek'))
                                            <td>{{ $program->user->name }}</td>
                                        @endif
                                        <td>
                                            @php
                                                $jenisBadge = $program->jenis === 'Pengayaan' ? 'badge-soft-success' : 'badge-soft-warning';
                                            @endphp
                                            <span class="badge {{ $jenisBadge }}">{{ $program->jenis }}</span>
                                        </td>
                                        <td>{{ $program->mapel->nama_mapel }}</td>
                                        <td>{{ $program->kelas->nama_kelas }}</td>
                                        <td>{{ $program->tp ? $program->tp->kode_tp : '-' }}</td>
                                        <td>
                                            @php
                                                $statusBadge = match ($program->status) {
                                                    'Disetujui' => 'badge-soft-success',
                                                    'Ditolak' => 'badge-soft-danger',
                                                    'Diajukan' => 'badge-soft-info',
                                                    default => 'badge-soft-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $statusBadge }}">{{ $program->status }}</span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($program->waktu_pelaksanaan)->format('d/m/Y') }}</td>
                                        <td>
                                            <a href="{{ route('program-bantuan.show', $program) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i> Lihat</a>

                                            @if ($program->status === 'Draft' && !Auth::user()->hasRole('Kepsek'))
                                                <a href="{{ route('program-bantuan.edit', $program) }}" class="btn btn-ghost btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                                                <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $program->id }}"><i class="bi bi-trash"></i> Hapus</button>
                                                <form id="delete-form-{{ $program->id }}" action="{{ route('program-bantuan.destroy', $program) }}" method="POST" class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                <form action="{{ route('program-bantuan.ajukan', $program) }}" method="POST" class="d-inline" id="ajukan-form-{{ $program->id }}">
                                                    @csrf
                                                    <button type="button" class="btn btn-primary btn-sm btn-ajukan" data-id="{{ $program->id }}"><i class="bi bi-send"></i> Ajukan</button>
                                                </form>
                                            @endif

                                            @if (Auth::user()->hasRole('Kepsek') && $program->status === 'Diajukan')
                                                <a href="{{ route('program-bantuan.show', $program) }}" class="btn btn-success btn-sm"><i class="bi bi-check-circle"></i> Verifikasi</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ Auth::user()->hasRole('Kepsek') ? 9 : 8 }}" class="text-center">Tidak ada data program.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $programs->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data program akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        });
    });

    document.querySelectorAll('.btn-ajukan').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            Swal.fire({
                title: 'Ajukan Program?',
                text: 'Program akan diajukan untuk verifikasi Kepsek.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#007bff',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, ajukan!',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    document.getElementById('ajukan-form-' + id).submit();
                }
            });
        });
    });
</script>
@endpush
