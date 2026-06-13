@extends('layouts.app')

@section('title', 'Import Data Siswa')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Import Data Siswa</h4>
        <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Upload file Excel (.xlsx / .xls).
                Baris pertama harus berisi nama kolom (header). Baris kosong otomatis dilewati.
                <br><a href="{{ route('admin.siswa.template-import') }}" class="alert-link"><i class="bi bi-download"></i> Download Template</a>
            </div>

            <form action="{{ route('admin.siswa.import.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="file" class="form-label">File Excel</label>
                    <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" accept=".xlsx,.xls" required>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                        <td>nisn</td>
                        <td>Ya</td>
                        <td>Nomor Induk Siswa Nasional</td>
                        <td>1234567890</td>
                    </tr>
                    <tr>
                        <td>nama</td>
                        <td>Ya</td>
                        <td>Nama lengkap siswa</td>
                        <td>Contoh Siswa</td>
                    </tr>
                    <tr>
                        <td>gender</td>
                        <td>Ya</td>
                        <td>L (Laki-laki) / P (Perempuan)</td>
                        <td>L</td>
                    </tr>
                    <tr>
                        <td>kelas_id</td>
                        <td>Ya</td>
                        <td>ID kelas <strong>atau</strong> Nama kelas</td>
                        <td>VII-A</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
