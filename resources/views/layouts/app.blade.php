<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'SiMAG')) — {{ config('app.name') }}</title>
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Inter:400,500,600,700" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    @auth
        <div class="simag-sidebar d-none d-md-flex flex-column">
            <div class="sidebar-brand">
                <span>SiMAG</span>
                <small class="fw-light" style="font-size:0.7rem;opacity:0.7">SMP Negeri</small>
            </div>

            <div class="sidebar-heading">Menu Utama</div>

            @role('Admin')
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.kelas.index') }}" class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Kelas
            </a>
            <a href="{{ route('admin.siswa.index') }}" class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Siswa
            </a>
            <a href="{{ route('admin.mapel.index') }}" class="nav-link {{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Mata Pelajaran
            </a>
            <a href="{{ route('admin.tp.index') }}" class="nav-link {{ request()->routeIs('admin.tp.*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i> Tujuan Pembelajaran
            </a>
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="nav-link {{ request()->routeIs('admin.tahun-ajaran.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i> Tahun Ajaran
            </a>
            <a href="{{ route('buku-pegangan.index') }}" class="nav-link {{ request()->routeIs('buku-pegangan.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Buku Pegangan
            </a>
            <a href="{{ route('admin.guru.index') }}" class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Data Guru
            </a>
            <a href="{{ route('admin.konfigurasi') }}" class="nav-link {{ request()->routeIs('admin.konfigurasi*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Konfigurasi
            </a>
            @endrole

            @role('Guru')
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('profil.index') }}" class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> Profil Saya
            </a>
            <a href="{{ route('presensi.index') }}" class="nav-link {{ request()->routeIs('presensi.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i> Presensi
            </a>
            <a href="{{ route('nilai.index') }}" class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i> Nilai
            </a>
            <a href="{{ route('agenda.index') }}" class="nav-link {{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i> Agenda
            </a>
            <a href="{{ route('program-bantuan.index') }}" class="nav-link {{ request()->routeIs('program-bantuan.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i> Pengayaan & Remedial
            </a>
            <a href="{{ route('buku-pegangan.index') }}" class="nav-link {{ request()->routeIs('buku-pegangan.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Buku Pegangan
            </a>
            @endrole

            @role('Kepsek')
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('presensi.index') }}" class="nav-link {{ request()->routeIs('presensi.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i> Presensi
            </a>
            <a href="{{ route('nilai.rekap') }}" class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i> Nilai
            </a>
            <a href="{{ route('agenda.index') }}" class="nav-link {{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i> Agenda
            </a>
            <a href="{{ route('program-bantuan.index') }}" class="nav-link {{ request()->routeIs('program-bantuan.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i> Pengayaan & Remedial
            </a>
            <a href="{{ route('buku-pegangan.index') }}" class="nav-link {{ request()->routeIs('buku-pegangan.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Buku Pegangan
            </a>
            @endrole

            @role('Wali Kelas')
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('presensi.rekap') }}" class="nav-link {{ request()->routeIs('presensi.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i> Presensi
            </a>
            <a href="{{ route('nilai.rekap') }}" class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i> Nilai
            </a>
            <a href="{{ route('buku-pegangan.index') }}" class="nav-link {{ request()->routeIs('buku-pegangan.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Buku Pegangan
            </a>
            @endrole

            <div class="mt-auto p-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link w-100 text-start" style="border-left: none;">
                        <i class="bi bi-box-arrow-left"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <div class="simag-main">
            <nav class="navbar navbar-expand-md navbar-light bg-white border-bottom px-4" style="border-color: #e2e8f0 !important;">
                <a class="navbar-brand d-md-none fw-semibold" href="{{ url('/') }}" style="color: #00288e;">
                    {{ config('app.name') }}
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="fw-medium">{{ Auth::user()->name }}</span>
                                @role('Admin')<span class="badge badge-soft-secondary" style="font-size:0.65rem">Admin</span>@endrole
                                @role('Kepsek')<span class="badge badge-soft-info" style="font-size:0.65rem">Kepsek</span>@endrole
                                @role('Guru')<span class="badge badge-soft-success" style="font-size:0.65rem">Guru</span>@endrole
                                @role('Wali Kelas')<span class="badge badge-soft-warning" style="font-size:0.65rem">Wali Kelas</span>@endrole
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-left me-2"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="p-4">
                @yield('content')
            </main>

            <footer class="border-top text-center py-3 px-4" style="border-color: #e2e8f0 !important; font-size: 0.8rem; color: #757684;">
                &copy; {{ date('Y') }} <span class="fw-medium" style="color: #00288e;">SiMAG</span> — Sistem Manajemen Administrasi Guru.
                Dikembangkan oleh <span class="fw-medium">Asep Cahya Nugraha, ST</span>
            </footer>
        </div>
    @else
        <div class="min-vh-100 d-flex align-items-center" style="background: #fbf8ff;">
            @yield('content')
        </div>
    @endauth
    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                }).fire({
                    icon: 'success',
                    title: '{{ session('success') }}',
                });
            @endif

            @if (session('error'))
                Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                }).fire({
                    icon: 'error',
                    title: '{{ session('error') }}',
                });
            @endif

            @if (session('warning'))
                Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true,
                }).fire({
                    icon: 'warning',
                    title: '{{ session('warning') }}',
                });
            @endif

            @if ($errors->any())
                Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                }).fire({
                    icon: 'error',
                    title: 'Validasi gagal',
                    text: '{{ $errors->first() }}',
                });
            @endif
        });
    </script>
</body>
</html>
