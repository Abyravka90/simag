@extends('layouts.app')

@section('title', 'Data Buku Pegangan')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Buku Pegangan</h4>
        @role('Admin')
        <button class="btn btn-primary btn-tambah"><i class="bi bi-plus-lg"></i> Tambah Buku</button>
        @endrole
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-4">
                    <select name="mapel_id" class="form-select">
                        <option value="">Semua Mapel</option>
                        @foreach ($mapels as $mapel)
                            <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('buku-pegangan.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table simag-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Mapel</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bukuPegangans as $buku)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $buku->judul }}</td>
                                <td>{{ $buku->pengarang }}</td>
                                <td>{{ $buku->penerbit }}</td>
                                <td>{{ $buku->mapel->nama_mapel }}</td>
                                <td>
                                    @php
                                        $jenisBadge = $buku->jenis === 'Guru' ? 'badge-soft-success' : 'badge-soft-info';
                                    @endphp
                                    <span class="badge {{ $jenisBadge }}">{{ $buku->jenis }}</span>
                                </td>
                                <td>{{ $buku->jumlah }}</td>
                                <td>
                                    <a href="{{ route('buku-pegangan.show', $buku) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i></a>
                                    @role('Admin')
                                    <button class="btn btn-ghost btn-sm btn-edit" data-id="{{ $buku->id }}"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $buku->id }}"><i class="bi bi-trash"></i></button>
                                    @endrole
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Belum ada data buku pegangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $bukuPegangans->links() }}
        </div>
    </div>
</div>

<div class="modal fade" id="bukuPeganganModal" tabindex="-1" aria-labelledby="bukuPeganganModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="bukuPeganganForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="bukuPeganganModalLabel">Tambah Buku Pegangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="bukuPeganganId" value="">
                    <input type="hidden" id="bukuPeganganMethod" value="POST">

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" id="field-judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pengarang</label>
                        <input type="text" name="pengarang" id="field-pengarang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" id="field-penerbit" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" id="field-tahun_terbit" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ISBN</label>
                            <input type="text" name="isbn" id="field-isbn" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" id="field-mapel_id" class="form-select" required>
                            <option value="">Pilih Mapel</option>
                            @foreach ($mapels as $mapel)
                                <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis" id="modal-jenis-guru" value="Guru" checked required>
                                <label class="form-check-label" for="modal-jenis-guru">Guru</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis" id="modal-jenis-siswa" value="Siswa">
                                <label class="form-check-label" for="modal-jenis-siswa">Siswa</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" id="field-jumlah" class="form-control" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanBuku">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const token = document.querySelector('meta[name="csrf-token"]').content;

    document.querySelector('.btn-tambah')?.addEventListener('click', function () {
        document.getElementById('bukuPeganganForm').reset();
        document.getElementById('bukuPeganganId').value = '';
        document.getElementById('bukuPeganganMethod').value = 'POST';
        document.getElementById('bukuPeganganModalLabel').textContent = 'Tambah Buku Pegangan';
        document.getElementById('btnSimpanBuku').textContent = 'Simpan';
        new bootstrap.Modal(document.getElementById('bukuPeganganModal')).show();
    });

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            fetch('/buku-pegangan/' + id, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('bukuPeganganId').value = data.id;
                document.getElementById('bukuPeganganMethod').value = 'PUT';
                document.getElementById('bukuPeganganModalLabel').textContent = 'Edit Buku Pegangan';
                document.getElementById('btnSimpanBuku').textContent = 'Update';
                document.getElementById('field-judul').value = data.judul;
                document.getElementById('field-pengarang').value = data.pengarang;
                document.getElementById('field-penerbit').value = data.penerbit;
                document.getElementById('field-tahun_terbit').value = data.tahun_terbit;
                document.getElementById('field-isbn').value = data.isbn || '';
                document.getElementById('field-mapel_id').value = data.mapel_id;
                document.getElementById('modal-jenis-guru').checked = data.jenis === 'Guru';
                document.getElementById('modal-jenis-siswa').checked = data.jenis === 'Siswa';
                document.getElementById('field-jumlah').value = data.jumlah;
                new bootstrap.Modal(document.getElementById('bukuPeganganModal')).show();
            })
            .catch(() => {
                Swal.fire('Error', 'Gagal memuat data buku pegangan.', 'error');
            });
        });
    });

    document.getElementById('bukuPeganganForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const id = document.getElementById('bukuPeganganId').value;
        const method = document.getElementById('bukuPeganganMethod').value;
        const url = id ? '/buku-pegangan/' + id : '/buku-pegangan';

        const formData = new FormData(this);
        formData.set('_method', method);
        formData.set('_token', token);

        Swal.fire({ title: 'Menyimpan...', didOpen: () => Swal.showLoading() });

        fetch(url, {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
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
                text: 'Data buku pegangan akan dihapus permanen.',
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

                    fetch('/buku-pegangan/' + id, {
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

    document.getElementById('bukuPeganganModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('bukuPeganganForm').reset();
    });
</script>
@endpush
