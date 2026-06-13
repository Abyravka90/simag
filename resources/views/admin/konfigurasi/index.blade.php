@extends('layouts.app')

@section('title', 'Konfigurasi')

@section('content')
<div class="container">
    <h4 class="mb-4">Konfigurasi</h4>

    <form action="{{ route('admin.konfigurasi.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Identitas Sekolah --}}
        <div class="card mb-4">
            <div class="card-header fw-semibold" style="color: #00288e;">Identitas Sekolah</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_sekolah" class="form-label">Nama Sekolah</label>
                        <input type="text" class="form-control @error('nama_sekolah') is-invalid @enderror" id="nama_sekolah" name="nama_sekolah" value="{{ old('nama_sekolah', $konfig->nama_sekolah) }}">
                        @error('nama_sekolah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="telepon" class="form-label">Telepon</label>
                        <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon', $konfig->telepon) }}">
                        @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email_sekolah" class="form-label">Email Sekolah</label>
                        <input type="email" class="form-control @error('email_sekolah') is-invalid @enderror" id="email_sekolah" name="email_sekolah" value="{{ old('email_sekolah', $konfig->email_sekolah) }}">
                        @error('email_sekolah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3">{{ old('alamat', $konfig->alamat) }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Branding --}}
        <div class="card mb-4">
            <div class="card-header fw-semibold" style="color: #00288e;">Branding</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="app_name" class="form-label">Nama Aplikasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('app_name') is-invalid @enderror" id="app_name" name="app_name" value="{{ old('app_name', $konfig->app_name) }}" required>
                        @error('app_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="app_tagline" class="form-label">Tagline <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('app_tagline') is-invalid @enderror" id="app_tagline" name="app_tagline" value="{{ old('app_tagline', $konfig->app_tagline) }}" required>
                        @error('app_tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="login_quote" class="form-label">Kutipan Halaman Login</label>
                        <textarea class="form-control @error('login_quote') is-invalid @enderror" id="login_quote" name="login_quote" rows="2">{{ old('login_quote', $konfig->login_quote) }}</textarea>
                        @error('login_quote')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="login_quote_author" class="form-label">Penulis Kutipan</label>
                        <input type="text" class="form-control @error('login_quote_author') is-invalid @enderror" id="login_quote_author" name="login_quote_author" value="{{ old('login_quote_author', $konfig->login_quote_author) }}">
                        @error('login_quote_author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="logo" class="form-label">Logo</label>
                        <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept="image/*">
                        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if($konfig->logo)
                            <div class="mt-2">
                                <img src="{{ asset($konfig->logo) }}" alt="Logo" style="max-height: 80px;" class="border rounded p-1">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>



        {{-- Akademik --}}
        <div class="card mb-4">
            <div class="card-header fw-semibold" style="color: #00288e;">Akademik</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="kkm_default" class="form-label">KKM Default <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('kkm_default') is-invalid @enderror" id="kkm_default" name="kkm_default" value="{{ old('kkm_default', $konfig->kkm_default) }}" required>
                        @error('kkm_default')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="bobot_formatif" class="form-label">Bobot Formatif (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('bobot_formatif') is-invalid @enderror" id="bobot_formatif" name="bobot_formatif" value="{{ old('bobot_formatif', $konfig->bobot_formatif) }}" required>
                        @error('bobot_formatif')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="bobot_sumatif" class="form-label">Bobot Sumatif (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('bobot_sumatif') is-invalid @enderror" id="bobot_sumatif" name="bobot_sumatif" value="{{ old('bobot_sumatif', $konfig->bobot_sumatif) }}" required>
                        @error('bobot_sumatif')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="bobot_pas" class="form-label">Bobot PAS (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('bobot_pas') is-invalid @enderror" id="bobot_pas" name="bobot_pas" value="{{ old('bobot_pas', $konfig->bobot_pas) }}" required>
                        @error('bobot_pas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-5">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg"></i> Simpan</button>
        </div>
    </form>
</div>
@endsection
