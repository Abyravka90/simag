<?php

use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\KonfigurasiController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\TujuanPembelajaranController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\BukuPeganganController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramBantuanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::resource('buku-pegangan', BukuPeganganController::class);
});

Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('guru/import', [GuruController::class, 'import'])->name('guru.import');
    Route::post('guru/import', [GuruController::class, 'importStore'])->name('guru.import.store');
    Route::get('guru/template-import', [GuruController::class, 'templateImport'])->name('guru.template-import');
    Route::resource('guru', GuruController::class);
    Route::resource('kelas', KelasController::class);
    Route::get('siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    Route::post('siswa/import', [SiswaController::class, 'importStore'])->name('siswa.import.store');
    Route::get('siswa/template-import', [SiswaController::class, 'templateImport'])->name('siswa.template-import');
    Route::resource('siswa', SiswaController::class);
    Route::resource('mapel', MapelController::class);
    Route::resource('tp', TujuanPembelajaranController::class);
    Route::resource('tahun-ajaran', TahunAjaranController::class);
    Route::get('konfigurasi', [KonfigurasiController::class, 'index'])->name('konfigurasi');
    Route::post('konfigurasi', [KonfigurasiController::class, 'update'])->name('konfigurasi.update');
});

Route::middleware(['auth', 'role:Guru|Wali Kelas|Admin'])->group(function () {
    Route::get('presensi/rekap', [PresensiController::class, 'rekap'])->name('presensi.rekap');
    Route::resource('presensi', PresensiController::class);

    Route::get('nilai/rekap', [NilaiController::class, 'rekap'])->name('nilai.rekap');
    Route::resource('nilai', NilaiController::class);
});

Route::middleware(['auth', 'role:Guru|Kepsek'])->group(function () {
    Route::resource('agenda', AgendaController::class);
    Route::post('agenda/{agenda}/validasi', [AgendaController::class, 'validasi'])->name('agenda.validasi')->middleware('role:Kepsek');
});

Route::middleware(['auth', 'role:Guru|Kepsek'])->prefix('program-bantuan')->name('program-bantuan.')->group(function () {
    Route::get('/', [ProgramBantuanController::class, 'index'])->name('index');
    Route::get('/create', [ProgramBantuanController::class, 'create'])->name('create');
    Route::post('/', [ProgramBantuanController::class, 'store'])->name('store');
    Route::get('/{programBantuan}', [ProgramBantuanController::class, 'show'])->name('show');
    Route::get('/{programBantuan}/edit', [ProgramBantuanController::class, 'edit'])->name('edit');
    Route::put('/{programBantuan}', [ProgramBantuanController::class, 'update'])->name('update');
    Route::delete('/{programBantuan}', [ProgramBantuanController::class, 'destroy'])->name('destroy');
    Route::post('/{programBantuan}/ajukan', [ProgramBantuanController::class, 'ajukan'])->name('ajukan');
    Route::post('/{programBantuan}/approve', [ProgramBantuanController::class, 'approve'])->name('approve')->middleware('role:Kepsek');
    Route::post('/{programBantuan}/tolak', [ProgramBantuanController::class, 'tolak'])->name('tolak')->middleware('role:Kepsek');
    Route::post('/{programBantuan}/input-nilai-akhir', [ProgramBantuanController::class, 'inputNilaiAkhir'])->name('input-nilai-akhir');
});

Route::middleware(['auth', 'role:Guru'])->group(function () {
    Route::get('profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::post('profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});
