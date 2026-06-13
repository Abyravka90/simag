@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar-week"></i> {{ __('Data Agenda Pembelajaran') }}</span>
                    <a href="{{ route('agenda.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Agenda</a>
                </div>

                <div class="card-body">

                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="Tanggal Awal">
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="Tanggal Akhir">
                        </div>
                        <div class="col-md-3">
                            <select name="kelas_id" class="form-select">
                                <option value="">Semua Kelas</option>
                                @foreach ($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                            <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</a>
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
                                    <th>Tanggal</th>
                                    <th>Jam Ke</th>
                                    <th>Kelas</th>
                                    <th>Mapel</th>
                                    <th>Materi Pokok</th>
                                    <th>Status Validasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($agendas as $agenda)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        @if (Auth::user()->hasRole('Kepsek'))
                                            <td>{{ $agenda->user->name }}</td>
                                        @endif
                                        <td>{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d/m/Y') }}</td>
                                        <td>{{ $agenda->jam_ke }}</td>
                                        <td>{{ $agenda->kelas->nama_kelas }}</td>
                                        <td>{{ $agenda->mapel->nama_mapel }}</td>
                                        <td>{{ Str::limit($agenda->materi_pokok, 50) }}</td>
                                        <td>
                                            @php
                                                $badgeClass = match ($agenda->status_validasi) {
                                                    'Disetujui' => 'badge-soft-success',
                                                    'Ditolak' => 'badge-soft-danger',
                                                    default => 'badge-soft-warning',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $agenda->status_validasi }}</span>
                                            @if ($agenda->catatan_kepsek)
                                                <i class="bi bi-info-circle" title="{{ $agenda->catatan_kepsek }}"></i>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('agenda.show', $agenda) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i> Lihat</a>
                                            <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn-ghost btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $agenda->id }}"><i class="bi bi-trash"></i> Hapus</button>
                                            <form id="delete-form-{{ $agenda->id }}" action="{{ route('agenda.destroy', $agenda) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            @if (Auth::user()->hasRole('Kepsek') && $agenda->status_validasi === 'Menunggu')
                                                <a href="{{ route('agenda.show', $agenda) }}" class="btn btn-success btn-sm"><i class="bi bi-check-circle"></i> Validasi</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ Auth::user()->hasRole('Kepsek') ? 9 : 8 }}" class="text-center">Tidak ada data agenda.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $agendas->links() }}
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
                text: 'Data agenda akan dihapus permanen.',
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
</script>
@endpush
