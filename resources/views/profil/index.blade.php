@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container">
    <h4 class="mb-4">Profil Saya</h4>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <img src="{{ $user->foto_profil ? asset('storage/'.$user->foto_profil) : asset('img/no-photo.svg') }}"
                         alt="Foto Profil" width="120" height="120"
                         style="object-fit: cover; border-radius: 50%; border: 3px solid #e2e8f0;">
                    <h5 class="mt-3 mb-1">{{ $user->name }}</h5>
                    @role('Guru')
                        <span class="badge badge-soft-success">Guru</span>
                    @else
                        <span class="badge badge-soft-secondary">{{ $user->getRoleNames()->implode(', ') }}</span>
                    @endrole
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center" style="color: #00288e;">
                    <span class="fw-semibold">Informasi Detail</span>
                    <div>
                        <button class="btn btn-sm btn-ghost" onclick="openEditProfilModal()"><i class="bi bi-pencil"></i> Edit Profil</button>
                        <button class="btn btn-sm btn-outline-primary" onclick="openPasswordModal()"><i class="bi bi-key"></i> Ganti Password</button>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0" style="font-size:0.9rem;">
                        <tr>
                            <td style="width:140px; color:#757684;">NIK</td>
                            <td><strong>{{ $user->nik ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="color:#757684;">NIP</td>
                            <td><strong>{{ $user->nip ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="color:#757684;">NUPTK</td>
                            <td><strong>{{ $user->nuptk ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="color:#757684;">Tempat Lahir</td>
                            <td><strong>{{ $user->tempat_lahir ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="color:#757684;">Tanggal Lahir</td>
                            <td><strong>{{ $user->tanggal_lahir ? $user->tanggal_lahir->format('d/m/Y') : '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="color:#757684;">Agama</td>
                            <td><strong>{{ $user->agama ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="color:#757684;">Alamat</td>
                            <td><strong>{{ $user->alamat ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="color:#757684;">Telepon</td>
                            <td><strong>{{ $user->telepon ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="color:#757684;">Email</td>
                            <td><strong>{{ $user->email }}</strong></td>
                        </tr>
                        @if ($user->mapelDiampu->isNotEmpty())
                        <tr>
                            <td style="color:#757684;">Mapel Diampu</td>
                            <td>
                                @foreach ($user->mapelDiampu as $mapel)
                                    <span class="badge badge-soft-info me-1">
                                        {{ $mapel->nama_mapel }}
                                        @if ($mapel->pivot->kelas_id)
                                            - {{ $mapel->kelasDiampu->first()?->nama_kelas ?? 'Kelas #'.$mapel->pivot->kelas_id }}
                                        @endif
                                    </span>
                                @endforeach
                            </td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Profil --}}
<div class="modal fade" id="editProfilModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editProfilForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-header" style="background: #00288e; color: #fff;">
                    <h5 class="modal-title">Edit Profil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" value="{{ $user->nik ?? '-' }}" readonly style="background:#f1f5f9;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIP</label>
                            <input type="text" class="form-control" value="{{ $user->nip ?? '-' }}" readonly style="background:#f1f5f9;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NUPTK</label>
                            <input type="text" class="form-control" value="{{ $user->nuptk ?? '-' }}" readonly style="background:#f1f5f9;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" value="{{ $user->email }}" readonly style="background:#f1f5f9;">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_tempat_lahir" class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" id="edit_tempat_lahir" name="tempat_lahir" value="{{ $user->tempat_lahir }}">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="edit_tanggal_lahir" name="tanggal_lahir" value="{{ $user->tanggal_lahir?->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_agama" class="form-label">Agama</label>
                            <select class="form-select" id="edit_agama" name="agama">
                                <option value="">-- Pilih --</option>
                                <option value="Islam" {{ $user->agama == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ $user->agama == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ $user->agama == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ $user->agama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ $user->agama == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Konghucu" {{ $user->agama == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_telepon" class="form-label">Telepon</label>
                            <input type="text" class="form-control" id="edit_telepon" name="telepon" value="{{ $user->telepon }}">
                        </div>
                        <div class="col-12">
                            <label for="edit_alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="edit_alamat" name="alamat" rows="2">{{ $user->alamat }}</textarea>
                        </div>
                        <div class="col-12">
                            <label for="edit_foto_profil" class="form-label">Foto Profil</label>
                            <input type="file" class="form-control" id="edit_foto_profil" name="foto_profil" accept="image/jpeg,image/png,image/jpg">
                            <div class="mt-2" id="editFotoPreviewWrapper" style="display:none;">
                                <img id="editFotoPreview" src="#" alt="Preview" style="max-height:100px;border-radius:8px;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="editProfilBtn"><i class="bi bi-check-lg"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Ganti Password --}}
<div class="modal fade" id="passwordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="passwordForm">
                @csrf
                <div class="modal-header" style="background: #00288e; color: #fff;">
                    <h5 class="modal-title">Ganti Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="password_lama" class="form-label">Password Lama <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_lama" name="password_lama" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="passwordBtn"><i class="bi bi-check-lg"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('edit_foto_profil').addEventListener('change', function(e) {
    let file = e.target.files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('editFotoPreview').src = ev.target.result;
            document.getElementById('editFotoPreviewWrapper').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

function openEditProfilModal() {
    let modal = new bootstrap.Modal(document.getElementById('editProfilModal'));
    modal.show();
}

function openPasswordModal() {
    document.getElementById('passwordForm').reset();
    let modal = new bootstrap.Modal(document.getElementById('passwordModal'));
    modal.show();
}

document.getElementById('editProfilForm').addEventListener('submit', function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    let btn = document.getElementById('editProfilBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

    fetch('{{ route("profil.update") }}', {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' },
    })
    .then(res => res.json())
    .then(resp => {
        if (resp.success) {
            bootstrap.Modal.getInstance(document.getElementById('editProfilModal')).hide();
            Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 })
                .fire({ icon: 'success', title: resp.message });
            setTimeout(() => location.reload(), 500);
        }
    })
    .catch(() => {
        Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 5000 })
            .fire({ icon: 'error', title: 'Terjadi kesalahan.' });
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Simpan';
    });
});

document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    let btn = document.getElementById('passwordBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

    fetch('{{ route("profil.password") }}', {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' },
    })
    .then(res => res.json())
    .then(resp => {
        if (resp.success) {
            bootstrap.Modal.getInstance(document.getElementById('passwordModal')).hide();
            Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 })
                .fire({ icon: 'success', title: resp.message });
        } else {
            Swal.fire({ icon: 'error', title: resp.message || 'Terjadi kesalahan.' });
        }
    })
    .catch(() => {
        Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 5000 })
            .fire({ icon: 'error', title: 'Terjadi kesalahan.' });
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Simpan';
    });
});
</script>
@endpush
