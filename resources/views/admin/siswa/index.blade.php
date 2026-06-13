@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Siswa</h4>
        <div>
            <a href="{{ route('admin.siswa.template-import') }}" class="btn btn-outline-primary me-1"><i class="bi bi-download"></i> Download Template</a>
            <a href="{{ route('admin.siswa.import') }}" class="btn btn-outline-primary me-1"><i class="bi bi-upload"></i> Import Excel</a>
            <button class="btn btn-primary btn-tambah"><i class="bi bi-plus-lg"></i> Tambah Siswa</button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table simag-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>NISN</th>
                        <th>Nama</th>
                        <th>Gender</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ $item->foto ? asset('storage/'.$item->foto) : asset('img/no-photo.svg') }}" alt="Foto" width="40" height="40" style="object-fit: cover; border-radius: 4px;">
                            </td>
                            <td>{{ $item->nisn }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.siswa.show', $item->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Detail</a>
                                <button class="btn btn-sm btn-ghost btn-edit" data-id="{{ $item->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="{{ $item->id }}"><i class="bi bi-trash"></i> Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $siswa->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="mainModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="mainForm" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="nisn" class="form-label">NISN</label>
                    <input type="text" class="form-control" id="nisn" name="nisn" required>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" id="genderL" value="L" checked>
                            <label class="form-check-label" for="genderL">Laki-laki</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" id="genderP" value="P">
                            <label class="form-check-label" for="genderP">Perempuan</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="kelas_id" class="form-label">Kelas</label>
                    <select class="form-select" id="kelas_id" name="kelas_id" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/jpg">
                    <div id="fotoPreview" class="mt-2" style="display:none;">
                        <img id="previewImg" src="" alt="Preview" width="100" height="100" style="object-fit: cover; border-radius: 4px;">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSubmit"><i class="bi bi-check-lg"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('foto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('previewImg').src = ev.target.result;
            document.getElementById('fotoPreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-tambah')) {
        document.getElementById('mainForm').reset();
        document.getElementById('fotoPreview').style.display = 'none';
        document.getElementById('mainForm').action = '{{ route("admin.siswa.store") }}';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('modalTitle').textContent = 'Tambah Data';
        new bootstrap.Modal('#mainModal').show();
    }
});

document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-edit');
    if (btn) {
        const id = btn.dataset.id;
        fetch('{{ url("/admin/siswa") }}/' + id, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('nisn').value = data.nisn;
            document.getElementById('nama').value = data.nama;
            if (data.gender === 'L') {
                document.getElementById('genderL').checked = true;
            } else {
                document.getElementById('genderP').checked = true;
            }
            document.getElementById('kelas_id').value = data.kelas_id;
            document.getElementById('fotoPreview').style.display = 'none';
            document.getElementById('mainForm').action = '{{ url("/admin/siswa") }}/' + id;
            document.getElementById('methodField').value = 'PUT';
            document.getElementById('modalTitle').textContent = 'Edit Data';
            new bootstrap.Modal('#mainModal').show();
        });
    }
});

document.addEventListener('submit', function(e) {
    const form = e.target.closest('#mainForm');
    if (!form) return;
    e.preventDefault();

    const btn = document.getElementById('btnSubmit');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

    const formData = new FormData(form);
    if (document.getElementById('methodField').value === 'PUT') {
        formData.append('_method', 'PUT');
    }

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(res => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Simpan';
        if (res.success) {
            Swal.fire({ icon: 'success', title: res.message || 'Data berhasil disimpan.', toast: true, timer: 3000, showConfirmButton: false, position: 'top-end' });
            bootstrap.Modal.getInstance('#mainModal').hide();
            location.reload();
        } else if (res.errors) {
            let msg = Object.values(res.errors).flat().join('\n');
            Swal.fire({ icon: 'error', title: 'Validasi gagal', text: msg });
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Simpan';
    });
});

document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-delete');
    if (btn) {
        const id = btn.dataset.id;
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data yang dihapus tidak dapat dikembalikan.',
            icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, hapus!', cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                fetch('{{ url("/admin/siswa") }}/' + id, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: new URLSearchParams({ '_method': 'DELETE', '_token': '{{ csrf_token() }}' })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        Swal.fire({ icon: 'success', title: res.message, toast: true, timer: 3000, showConfirmButton: false, position: 'top-end' });
                        location.reload();
                    }
                });
            }
        });
    }
});
</script>
@endpush
