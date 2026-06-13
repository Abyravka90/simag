@extends('layouts.app')

@section('title', 'Import Data Guru')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Import Data Guru</h4>
        <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Upload file Excel (.xlsx / .xls).
                Baris pertama harus berisi nama kolom (header). Baris kosong otomatis dilewati.
                Password default: <strong>password</strong>.
                <br><a href="{{ route('admin.guru.template-import') }}" class="alert-link"><i class="bi bi-download"></i> Download Template</a>
            </div>

            <form action="{{ route('admin.guru.import.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="file" class="form-label">File Excel</label>
                    <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".xlsx,.xls" required>
                    @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Import</button>
            </form>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header"><strong>Petunjuk Format Kolom</strong></div>
        <div class="card-body">
            <table class="table table-bordered simag-table mb-0">
                <thead>
                    <tr>
                        <th>Kolom</th>
                        <th>Wajib</th>
                        <th>Keterangan</th>
                        <th>Contoh</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>nama</td>
                        <td>Ya</td>
                        <td>Nama lengkap guru</td>
                        <td>Contoh Guru</td>
                    </tr>
                    <tr>
                        <td>email</td>
                        <td>Ya</td>
                        <td>Email unik, digunakan untuk login</td>
                        <td>guru@sekolah.sch.id</td>
                    </tr>
                    <tr>
                        <td>nik</td>
                        <td>Ya</td>
                        <td>16 digit, unik</td>
                        <td>1234567890123456</td>
                    </tr>
                    <tr>
                        <td>nip</td>
                        <td>Tidak</td>
                        <td>Nomor Induk Pegawai (jika ada)</td>
                        <td>198765432109876</td>
                    </tr>
                    <tr>
                        <td>nuptk</td>
                        <td>Tidak</td>
                        <td>Nomor Unik Pendidik (jika ada)</td>
                        <td>1234567890123456</td>
                    </tr>
                    <tr>
                        <td>tempat_lahir</td>
                        <td>Tidak</td>
                        <td>Tempat lahir</td>
                        <td>Jakarta</td>
                    </tr>
                    <tr>
                        <td>tanggal_lahir</td>
                        <td>Tidak</td>
                        <td>Format YYYY-MM-DD</td>
                        <td>1990-01-15</td>
                    </tr>
                    <tr>
                        <td>agama</td>
                        <td>Tidak</td>
                        <td>Islam / Kristen / Katolik / Hindu / Buddha / Konghucu</td>
                        <td>Islam</td>
                    </tr>
                    <tr>
                        <td>alamat</td>
                        <td>Tidak</td>
                        <td>Alamat lengkap</td>
                        <td>Jl. Contoh No. 1</td>
                    </tr>
                    <tr>
                        <td>telepon</td>
                        <td>Tidak</td>
                        <td>Nomor telepon</td>
                        <td>08123456789</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
