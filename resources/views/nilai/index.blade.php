@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bar-chart"></i> {{ __('Data Nilai') }}</span>
                    <div>
                        <button class="btn btn-outline-primary btn-sm btn-tambah me-1"><i class="bi bi-plus-lg"></i> Tambah (Single)</button>
                        <a href="{{ route('nilai.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah (Massal)</a>
                    </div>
                </div>

                <div class="card-body">

                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <select name="mapel_id" class="form-select">
                                <option value="">Semua Mapel</option>
                                @foreach ($mapels as $mapel)
                                    <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                        {{ $mapel->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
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
                            <select name="jenis" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="Formatif" {{ request('jenis') == 'Formatif' ? 'selected' : '' }}>Formatif</option>
                                <option value="Sumatif" {{ request('jenis') == 'Sumatif' ? 'selected' : '' }}>Sumatif</option>
                                <option value="PAS" {{ request('jenis') == 'PAS' ? 'selected' : '' }}>PAS</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                            <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</a>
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
                                    <th>Mapel</th>
                                    <th>TP</th>
                                    <th>Jenis</th>
                                    <th>Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($nilais as $nilai)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $nilai->siswa->nisn }}</td>
                                        <td>{{ $nilai->siswa->nama }}</td>
                                        <td>{{ $nilai->siswa->kelas->nama_kelas ?? '-' }}</td>
                                        <td>{{ $nilai->mapel->nama_mapel }}</td>
                                        <td>{{ $nilai->tp ? $nilai->tp->kode_tp : '-' }}</td>
                                        <td>
                                            @php
                                                $badgeClass = match ($nilai->jenis) {
                                                    'Formatif' => 'badge-soft-primary',
                                                    'Sumatif' => 'badge-soft-success',
                                                    'PAS' => 'badge-soft-warning',
                                                    default => 'badge-soft-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $nilai->jenis }}</span>
                                        </td>
                                        <td>{{ number_format($nilai->nilai, 2) }}</td>
                                        <td>
                                            <button class="btn btn-ghost btn-sm btn-edit" data-id="{{ $nilai->id }}"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $nilai->id }}"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Tidak ada data nilai.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $nilais->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="nilaiModal" tabindex="-1" aria-labelledby="nilaiModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="nilaiForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="nilaiModalLabel">Tambah Nilai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="nilaiId" value="">
                    <input type="hidden" id="nilaiMethod" value="POST">

                    <div class="mb-3">
                        <label class="form-label">Siswa</label>
                        <select name="siswa_id" id="field-siswa_id" class="form-select" required>
                            <option value="">Pilih Siswa</option>
                            @foreach ($siswas as $siswa)
                                <option value="{{ $siswa->id }}">{{ $siswa->nama }} ({{ $siswa->nisn }}) - {{ $siswa->kelas->nama_kelas ?? '-' }}</option>
                            @endforeach
                        </select>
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
                        <label class="form-label">Tujuan Pembelajaran</label>
                        <select name="tp_id" id="field-tp_id" class="form-select">
                            <option value="">-</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" id="field-jenis" class="form-select" required>
                            <option value="">Pilih Jenis</option>
                            <option value="Formatif">Formatif</option>
                            <option value="Sumatif">Sumatif</option>
                            <option value="PAS">PAS</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai</label>
                        <input type="number" name="nilai" id="field-nilai" class="form-control" min="0" max="100" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanNilai">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const tps = @json($tps);

    document.getElementById('field-mapel_id').addEventListener('change', function () {
        const mapelId = this.value;
        const tpSelect = document.getElementById('field-tp_id');
        tpSelect.innerHTML = '<option value="">-</option>';
        tps.filter(tp => tp.mapel_id == mapelId).forEach(tp => {
            tpSelect.innerHTML += '<option value="' + tp.id + '">' + tp.kode_tp + ' - ' + tp.deskripsi_tp + '</option>';
        });
    });

    document.querySelector('.btn-tambah')?.addEventListener('click', function () {
        document.getElementById('nilaiForm').reset();
        document.getElementById('nilaiId').value = '';
        document.getElementById('nilaiMethod').value = 'POST';
        document.getElementById('nilaiModalLabel').textContent = 'Tambah Nilai';
        document.getElementById('btnSimpanNilai').textContent = 'Simpan';
        document.getElementById('field-tp_id').innerHTML = '<option value="">-</option>';
        new bootstrap.Modal(document.getElementById('nilaiModal')).show();
    });

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            fetch('/nilai/' + id, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('nilaiId').value = data.id;
                document.getElementById('nilaiMethod').value = 'PUT';
                document.getElementById('nilaiModalLabel').textContent = 'Edit Nilai';
                document.getElementById('btnSimpanNilai').textContent = 'Update';
                document.getElementById('field-siswa_id').value = data.siswa_id;
                document.getElementById('field-mapel_id').value = data.mapel_id;
                document.getElementById('field-mapel_id').dispatchEvent(new Event('change'));
                document.getElementById('field-tp_id').value = data.tp_id || '';
                document.getElementById('field-jenis').value = data.jenis;
                document.getElementById('field-nilai').value = data.nilai;
                new bootstrap.Modal(document.getElementById('nilaiModal')).show();
            })
            .catch(() => {
                Swal.fire('Error', 'Gagal memuat data nilai.', 'error');
            });
        });
    });

    document.getElementById('nilaiForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const id = document.getElementById('nilaiId').value;
        const method = document.getElementById('nilaiMethod').value;
        const url = id ? '/nilai/' + id : '/nilai';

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
                bootstrap.Modal.getInstance(document.getElementById('nilaiModal')).hide();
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
                text: 'Data nilai akan dihapus permanen.',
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

                    fetch('/nilai/' + id, {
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

    document.getElementById('nilaiModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('nilaiForm').reset();
        document.getElementById('field-tp_id').innerHTML = '<option value="">-</option>';
    });
</script>
@endpush
