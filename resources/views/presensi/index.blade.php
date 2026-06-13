@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clipboard-data"></i> {{ __('Data Presensi') }}</span>
                    <a href="{{ route('presensi.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Presensi</a>
                </div>

                <div class="card-body">

                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <select name="kelas_id" class="form-select">
                                <option value="">Semua Kelas</option>
                                @foreach ($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                            <a href="{{ route('presensi.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table simag-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NISN</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Input By</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($presensis as $presensi)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $presensi->siswa->nisn }}</td>
                                        <td>{{ $presensi->siswa->nama }}</td>
                                        <td>{{ $presensi->siswa->kelas->nama_kelas ?? '-' }}</td>
                                        <td>{{ $presensi->tanggal->format('d/m/Y') }}</td>
                                        <td>
                                            @php
                                                $badgeClass = match ($presensi->status) {
                                                    'Hadir' => 'badge-soft-success',
                                                    'Sakit' => 'badge-soft-warning',
                                                    'Izin' => 'badge-soft-info',
                                                    'Alpa' => 'badge-soft-danger',
                                                    default => 'badge-soft-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $presensi->status }}</span>
                                        </td>
                                        <td>{{ $presensi->user->name }}</td>
                                        <td>
                                            <button class="btn btn-ghost btn-sm btn-edit" data-id="{{ $presensi->id }}"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $presensi->id }}"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data presensi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $presensis->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editPresensiModal" tabindex="-1" aria-labelledby="editPresensiModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editPresensiForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPresensiModalLabel">Edit Presensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="presensiId" value="">

                    <div class="mb-3">
                        <label class="form-label">Siswa</label>
                        <input type="text" id="presensi-siswa" class="form-control" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="text" id="presensi-tanggal" class="form-control" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div>
                            @foreach (['Hadir', 'Sakit', 'Izin', 'Alpa'] as $status)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status"
                                        id="edit-status-{{ $status }}" value="{{ $status }}">
                                    <label class="form-check-label" for="edit-status-{{ $status }}">{{ $status }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const token = document.querySelector('meta[name="csrf-token"]').content;

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            fetch('/presensi/' + id, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('presensiId').value = data.id;
                document.getElementById('presensi-siswa').value = data.siswa.nama + ' (' + data.siswa.nisn + ')';
                document.getElementById('presensi-tanggal').value = data.tanggal;
                document.querySelectorAll('input[name="status"]').forEach(r => {
                    r.checked = r.value === data.status;
                });
                new bootstrap.Modal(document.getElementById('editPresensiModal')).show();
            })
            .catch(() => {
                Swal.fire('Error', 'Gagal memuat data presensi.', 'error');
            });
        });
    });

    document.getElementById('editPresensiForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const id = document.getElementById('presensiId').value;
        const formData = new FormData(this);
        formData.set('_method', 'PUT');
        formData.set('_token', token);

        Swal.fire({ title: 'Menyimpan...', didOpen: () => Swal.showLoading() });

        fetch('/presensi/' + id, {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('editPresensiModal')).hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, timer: 1500, showConfirmButton: false })
                    .then(() => location.reload());
            } else {
                Swal.fire('Error', data.message || 'Terjadi kesalahan.', 'error');
            }
        })
        .catch(() => {
            Swal.fire('Error', 'Gagal menyimpan data.', 'error');
        });
    });

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data presensi akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
            }).then(result => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('_token', token);
                    formData.append('_method', 'DELETE');

                    fetch('/presensi/' + id, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: formData,
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({ icon: 'success', title: 'Dihapus!', text: data.message, timer: 1500, showConfirmButton: false })
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Error', data.message || 'Gagal menghapus.', 'error');
                        }
                    })
                    .catch(() => {
                        Swal.fire('Error', 'Gagal menghapus data.', 'error');
                    });
                }
            });
        });
    });
</script>
@endpush
