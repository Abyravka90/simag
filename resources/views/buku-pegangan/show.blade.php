@extends('layouts.app')

@section('title', 'Detail Buku Pegangan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-eye"></i> {{ __('Detail Buku Pegangan') }}</div>

                <div class="card-body">
                    <table class="table simag-table">
                        <tr>
                            <th style="width: 200px;">Judul</th>
                            <td>{{ $bukuPegangan->judul }}</td>
                        </tr>
                        <tr>
                            <th>Pengarang</th>
                            <td>{{ $bukuPegangan->pengarang }}</td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td>{{ $bukuPegangan->penerbit }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td>{{ $bukuPegangan->tahun_terbit }}</td>
                        </tr>
                        <tr>
                            <th>ISBN</th>
                            <td>{{ $bukuPegangan->isbn ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <td>{{ $bukuPegangan->mapel->nama_mapel }}</td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td>
                                @php
                                    $jenisBadge = $bukuPegangan->jenis === 'Guru' ? 'badge-soft-success' : 'badge-soft-info';
                                @endphp
                                <span class="badge {{ $jenisBadge }}">{{ $bukuPegangan->jenis }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <td>{{ $bukuPegangan->jumlah }}</td>
                        </tr>
                        <tr>
                            <th>Ditambahkan</th>
                            <td>{{ $bukuPegangan->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('buku-pegangan.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                        @role('Admin')
                        <div>
                            <a href="{{ route('buku-pegangan.index') }}" class="btn btn-ghost"><i class="bi bi-pencil"></i> Edit</a>
                        </div>
                        @endrole
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
