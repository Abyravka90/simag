@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><i class="bi bi-bar-chart"></i> {{ __('Input Nilai') }}</div>

                <div class="card-body">
                    <form method="GET" action="{{ route('nilai.create') }}" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <select name="mapel_id" class="form-select" required>
                                <option value="">Pilih Mapel</option>
                                @foreach ($mapels as $mapel)
                                    <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                        {{ $mapel->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="kelas_id" class="form-select" required>
                                <option value="">Pilih Kelas</option>
                                @foreach ($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="jenis" class="form-select" required>
                                <option value="">Jenis</option>
                                <option value="Formatif" {{ request('jenis') == 'Formatif' ? 'selected' : '' }}>Formatif</option>
                                <option value="Sumatif" {{ request('jenis') == 'Sumatif' ? 'selected' : '' }}>Sumatif</option>
                                <option value="PAS" {{ request('jenis') == 'PAS' ? 'selected' : '' }}>PAS</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button>
                        </div>
                    </form>

                    @if ($siswaList->isNotEmpty())
                        <form method="POST" action="{{ route('nilai.store') }}" id="form-nilai">
                            @csrf
                            <input type="hidden" name="mapel_id" value="{{ request('mapel_id') }}">
                            <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
                            <input type="hidden" name="jenis" value="{{ request('jenis') }}">

                            @if (request('jenis') === 'Formatif')
                                <div class="mb-3">
                                    <label class="form-label">Tujuan Pembelajaran</label>
                                    <select name="tp_id" class="form-select" required>
                                        <option value="">Pilih TP</option>
                                        @foreach ($tps as $tp)
                                            <option value="{{ $tp->id }}">{{ $tp->kode_tp }} - {{ $tp->deskripsi_tp }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table simag-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>NISN</th>
                                            <th>Nama Siswa</th>
                                            <th>Nilai (0-100)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($siswaList as $siswa)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $siswa->nisn }}</td>
                                                <td>{{ $siswa->nama }}</td>
                                                <td>
                                                    <input type="number" name="nilai[{{ $siswa->id }}]"
                                                        class="form-control" min="0" max="100" step="0.01"
                                                        placeholder="0-100" required>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                                <button type="submit" class="btn btn-success" id="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Nilai</button>
                            </div>
                        </form>
                    @elseif (request('mapel_id') && request('kelas_id') && request('jenis'))
                        <div class="alert alert-info">Tidak ada siswa di kelas ini.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('btn-simpan')?.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Simpan Nilai?',
            text: 'Data nilai akan disimpan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('form-nilai').submit();
            }
        });
    });
</script>
@endpush
