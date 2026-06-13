@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><i class="bi bi-clipboard-check"></i> {{ __('Input Presensi') }}</div>

                <div class="card-body">
                    <form method="GET" action="{{ route('presensi.create') }}" class="row g-3 mb-4">
                        <div class="col-md-5">
                            <select name="kelas_id" class="form-select" required>
                                <option value="">Pilih Kelas</option>
                                @foreach ($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan Siswa</button>
                        </div>
                    </form>

                    @if ($siswaList->isNotEmpty())
                        <form method="POST" action="{{ route('presensi.store') }}" id="form-presensi">
                            @csrf
                            <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
                            <input type="hidden" name="tanggal" value="{{ request('tanggal', date('Y-m-d')) }}">

                            <div class="table-responsive">
                                <table class="table simag-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>NISN</th>
                                            <th>Nama Siswa</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($siswaList as $siswa)
                                            @php $selectedStatus = $existingPresensi[$siswa->id]->status ?? 'Hadir'; @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $siswa->nisn }}</td>
                                                <td>{{ $siswa->nama }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        @foreach (['Hadir', 'Sakit', 'Izin', 'Alpa'] as $status)
                                                            <input type="radio" class="btn-check" name="presensi[{{ $siswa->id }}]"
                                                                id="status-{{ $siswa->id }}-{{ $status }}"
                                                                value="{{ $status }}" {{ $selectedStatus === $status ? 'checked' : '' }}
                                                                autocomplete="off">
                                                            <label class="btn btn-outline-{{ $status === 'Hadir' ? 'success' : ($status === 'Sakit' ? 'warning' : ($status === 'Izin' ? 'info' : 'danger')) }} btn-sm"
                                                                for="status-{{ $siswa->id }}-{{ $status }}">
                                                                {{ $status }}
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="reset" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</button>
                                <button type="submit" class="btn btn-success" id="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Presensi</button>
                            </div>
                        </form>
                    @elseif (request('kelas_id'))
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
            title: 'Simpan Presensi?',
            text: 'Data presensi akan disimpan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('form-presensi').submit();
            }
        });
    });
</script>
@endpush
