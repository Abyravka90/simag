@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Guru</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.guru.import') }}" class="btn btn-outline-secondary"><i class="bi bi-upload"></i> Import</a>
            <button class="btn btn-primary" onclick="openCreateModal()"><i class="bi bi-plus-lg"></i> Tambah Guru</button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table simag-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>NIK</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Mapel Diampu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gurus as $guru)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ $guru->foto_profil ? asset('storage/'.$guru->foto_profil) : asset('img/no-photo.svg') }}" alt="Foto" width="40" height="40" style="object-fit: cover; border-radius: 50%;">
                            </td>
                            <td>{{ $guru->nik ?? '-' }}</td>
                            <td>{{ $guru->nip ?? '-' }}</td>
                            <td>{{ $guru->name }}</td>
                            <td>{{ $guru->email }}</td>
                            <td>
                                @forelse ($guru->mapelDiampu as $mapel)
                                    <span class="badge badge-soft-info me-1 mb-1">
                                        {{ $mapel->nama_mapel }}
                                        @if ($mapel->pivot->kelas_id)
                                            - {{ $mapel->kelasDiampu->first()?->nama_kelas ?? 'Kelas #'.$mapel->pivot->kelas_id }}
                                        @endif
                                    </span>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>
                            <td>
                                <button class="btn btn-sm btn-ghost" onclick="openEditModal({{ $guru->id }})"><i class="bi bi-pencil"></i> Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $guru->id }})"><i class="bi bi-trash"></i> Hapus</button>
                                <form id="delete-form-{{ $guru->id }}" action="{{ route('admin.guru.destroy', $guru->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $gurus->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Modal Create/Edit --}}
<div class="modal fade" id="guruModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="guruForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="methodField" value="POST">
                <input type="hidden" name="guru_id" id="guruIdField">
                <div class="modal-header" style="background: #00288e; color: #fff;">
                    <h5 class="modal-title" id="modalTitle">Tambah Guru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="nik" class="form-label">NIK <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nik" name="nik" maxlength="16">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="nip" class="form-label">NIP</label>
                            <input type="text" class="form-control" id="nip" name="nip" maxlength="30">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="nuptk" class="form-label">NUPTK</label>
                            <input type="text" class="form-control" id="nuptk" name="nuptk" maxlength="30">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6" id="passwordFieldGroup">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" minlength="6">
                            <div class="invalid-feedback"></div>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>
                        <div class="col-md-6">
                            <label for="telepon" class="form-label">Telepon</label>
                            <input type="text" class="form-control" id="telepon" name="telepon" maxlength="20">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="agama" class="form-label">Agama</label>
                            <select class="form-select" id="agama" name="agama">
                                <option value="">-- Pilih --</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="foto_profil" class="form-label">Foto Profil</label>
                            <input type="file" class="form-control" id="foto_profil" name="foto_profil" accept="image/jpeg,image/png,image/jpg">
                            <div class="invalid-feedback"></div>
                            <div class="mt-2" id="fotoPreviewWrapper" style="display:none;">
                                <img id="fotoPreview" src="#" alt="Preview" style="max-height:100px;border-radius:8px;">
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h6 class="fw-semibold" style="color: #00288e;">Mapel Diampu</h6>
                    <div class="row g-2 mb-2">
                        <div class="col-md-5">
                            <select class="form-select" id="kelasSelect">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($allKelas as $kelas)
                                    <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <select class="form-select" id="mapelSelect">
                                <option value="">-- Pilih Mapel --</option>
                                @foreach ($allMapels as $mapel)
                                    <option value="{{ $mapel->id }}" data-kelas="all">{{ $mapel->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="button" class="btn btn-outline-primary" onclick="addMapelPair()"><i class="bi bi-plus-lg"></i></button>
                        </div>
                    </div>
                    <div id="mapelBadgeList" class="d-flex flex-wrap gap-1 mb-2"></div>
                    <input type="hidden" name="mapel_list" id="mapelListInput" value="[]">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn"><i class="bi bi-check-lg"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let mapelPairs = [];

function openCreateModal() {
    resetForm();
    document.getElementById('methodField').value = 'POST';
    document.getElementById('modalTitle').textContent = 'Tambah Guru';
    document.getElementById('passwordFieldGroup').style.display = 'block';
    document.getElementById('password').required = true;
    document.getElementById('guruIdField').value = '';
    mapelPairs = [];
    renderMapelBadges();
    let modal = new bootstrap.Modal(document.getElementById('guruModal'));
    modal.show();
}

function openEditModal(id) {
    resetForm();
    document.getElementById('methodField').value = 'PUT';
    document.getElementById('modalTitle').textContent = 'Edit Guru';
    document.getElementById('passwordFieldGroup').style.display = 'none';
    document.getElementById('password').required = false;
    document.getElementById('guruIdField').value = id;

    fetch('/admin/guru/' + id)
        .then(res => res.json())
        .then(resp => {
            if (resp.success) {
                let data = resp.data;
                document.getElementById('nik').value = data.nik || '';
                document.getElementById('nip').value = data.nip || '';
                document.getElementById('nuptk').value = data.nuptk || '';
                document.getElementById('name').value = data.name;
                document.getElementById('email').value = data.email;
                document.getElementById('telepon').value = data.telepon || '';
                document.getElementById('tempat_lahir').value = data.tempat_lahir || '';
                document.getElementById('tanggal_lahir').value = data.tanggal_lahir || '';
                document.getElementById('agama').value = data.agama || '';
                document.getElementById('alamat').value = data.alamat || '';

                if (resp.mapel_list) {
                    mapelPairs = resp.mapel_list.map(m => ({
                        mapel_id: m.mapel_id,
                        kelas_id: m.kelas_id,
                    }));
                    renderMapelBadges();
                }
            }
        });

    let modal = new bootstrap.Modal(document.getElementById('guruModal'));
    modal.show();
}

function resetForm() {
    document.getElementById('guruForm').reset();
    document.getElementById('guruForm').classList.remove('was-validated');
    document.querySelectorAll('#guruForm .invalid-feedback').forEach(el => el.textContent = '');
    document.querySelectorAll('#guruForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.getElementById('fotoPreviewWrapper').style.display = 'none';
}

document.getElementById('foto_profil').addEventListener('change', function(e) {
    let file = e.target.files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('fotoPreview').src = ev.target.result;
            document.getElementById('fotoPreviewWrapper').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

function addMapelPair() {
    let kelasId = document.getElementById('kelasSelect').value;
    let mapelId = document.getElementById('mapelSelect').value;
    if (!kelasId || !mapelId) {
        Swal.fire({ icon: 'warning', title: 'Pilih kelas dan mapel terlebih dahulu.' });
        return;
    }
    let exists = mapelPairs.some(p => p.mapel_id == mapelId && p.kelas_id == kelasId);
    if (exists) {
        Swal.fire({ icon: 'warning', title: 'Mapel dan kelas sudah ditambahkan.' });
        return;
    }
    mapelPairs.push({ mapel_id: parseInt(mapelId), kelas_id: parseInt(kelasId) });
    renderMapelBadges();
    document.getElementById('kelasSelect').value = '';
    document.getElementById('mapelSelect').value = '';
}

function removeMapelPair(index) {
    mapelPairs.splice(index, 1);
    renderMapelBadges();
}

function renderMapelBadges() {
    let container = document.getElementById('mapelBadgeList');
    container.innerHTML = '';
    mapelPairs.forEach((pair, i) => {
        let kelasNama = document.querySelector('#kelasSelect option[value="' + pair.kelas_id + '"]');
        let mapelNama = document.querySelector('#mapelSelect option[value="' + pair.mapel_id + '"]');
        let badge = document.createElement('span');
        badge.className = 'badge badge-soft-info d-inline-flex align-items-center gap-1';
        badge.innerHTML = (mapelNama ? mapelNama.textContent : 'Mapel #' + pair.mapel_id) +
            ' - ' + (kelasNama ? kelasNama.textContent : 'Kelas #' + pair.kelas_id) +
            ' <button type="button" class="btn-close btn-close-sm" style="font-size:0.5rem;" onclick="removeMapelPair(' + i + ')"></button>';
        container.appendChild(badge);
    });
    document.getElementById('mapelListInput').value = JSON.stringify(mapelPairs);
}

document.getElementById('guruForm').addEventListener('submit', function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    let method = document.getElementById('methodField').value;
    let id = document.getElementById('guruIdField').value;
    let url = id ? '/admin/guru/' + id : '/admin/guru';
    document.getElementById('mapelListInput').value = JSON.stringify(mapelPairs);
    formData.set('mapel_list', document.getElementById('mapelListInput').value);

    if (method === 'PUT') {
        formData.append('_method', 'PUT');
    }

    let btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

    fetch(url, {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' },
    })
    .then(res => res.json())
    .then(resp => {
        if (resp.success) {
            let modal = bootstrap.Modal.getInstance(document.getElementById('guruModal'));
            modal.hide();
            Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 })
                .fire({ icon: 'success', title: resp.message });
            setTimeout(() => location.reload(), 500);
        } else {
            Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 5000 })
                .fire({ icon: 'error', title: resp.message || 'Terjadi kesalahan.' });
        }
    })
    .catch(err => {
        if (err.status === 422) {
            let errors = err.responseJSON?.errors;
            if (errors) {
                for (let field in errors) {
                    let input = document.querySelector('[name="' + field + '"]');
                    if (input) {
                        input.classList.add('is-invalid');
                        let feedback = input.closest('.col-md-4, .col-md-6, .col-12')?.querySelector('.invalid-feedback') || input.nextElementSibling;
                        if (feedback) feedback.textContent = errors[field][0];
                    }
                }
            }
        }
        Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 5000 })
            .fire({ icon: 'error', title: 'Terjadi kesalahan.' });
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Simpan';
    });
});

function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Data yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('/admin/guru/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            })
            .then(res => res.json())
            .then(resp => {
                if (resp.success) {
                    Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 })
                        .fire({ icon: 'success', title: resp.message });
                    setTimeout(() => location.reload(), 500);
                }
            });
        }
    });
}
</script>
@endpush
