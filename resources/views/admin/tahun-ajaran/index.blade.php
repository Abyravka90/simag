@extends('layouts.app')

@section('title', 'Data Tahun Ajaran')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Tahun Ajaran</h4>
        <button class="btn btn-primary btn-tambah"><i class="bi bi-plus-lg"></i> Tambah Tahun Ajaran</button>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table simag-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tahun</th>
                        <th>Semester</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tahunAjaran as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tahun }}</td>
                            <td>{{ $item->semester }}</td>
                            <td>
                                @if ($item->status_aktif)
                                    <span class="badge badge-soft-success">Aktif</span>
                                @else
                                    <span class="badge badge-soft-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.tahun-ajaran.show', $item->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Detail</a>
                                <button class="btn btn-sm btn-ghost btn-edit" data-id="{{ $item->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="{{ $item->id }}"><i class="bi bi-trash"></i> Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data tahun ajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="mainModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="mainForm" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="tahun" class="form-label">Tahun</label>
                    <input type="text" class="form-control" id="tahun" name="tahun" placeholder="2024/2025" required>
                </div>
                <div class="mb-3">
                    <label for="semester" class="form-label">Semester</label>
                    <select class="form-select" id="semester" name="semester" required>
                        <option value="">-- Pilih Semester --</option>
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="status_aktif" name="status_aktif" value="1">
                        <label class="form-check-label" for="status_aktif">Status Aktif</label>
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
document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-tambah')) {
        document.getElementById('mainForm').reset();
        document.getElementById('mainForm').action = '{{ route("admin.tahun-ajaran.store") }}';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('modalTitle').textContent = 'Tambah Data';
        new bootstrap.Modal('#mainModal').show();
    }
});

document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-edit');
    if (btn) {
        const id = btn.dataset.id;
        fetch('{{ url("/admin/tahun-ajaran") }}/' + id, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('tahun').value = data.tahun;
            document.getElementById('semester').value = data.semester;
            document.getElementById('status_aktif').checked = data.status_aktif == 1;
            document.getElementById('mainForm').action = '{{ url("/admin/tahun-ajaran") }}/' + id;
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
                fetch('{{ url("/admin/tahun-ajaran") }}/' + id, {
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
