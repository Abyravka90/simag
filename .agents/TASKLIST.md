# SiMAG — Progress Tasklist

**Proyek:** Sistem Manajemen Administrasi Guru (SMP Negeri)
**Status:** 37/37 task selesai
**Update:** 12 Juni 2026

---

## FASE 0: PRE-SETUP — DATABASE

Prioritas pertama sebelum semua fase.

- [x] **0.1  Cek & Buat Database MySQL**
      - Copy `.env.example` → `.env` jika belum ada
      - `php artisan key:generate` jika `APP_KEY` masih kosong
      - Login MySQL: `mysql -u root -p`
      - Jalankan: `CREATE DATABASE IF NOT EXISTS simag_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
      - Update `.env`:
        - `DB_CONNECTION=mysql`
        - `DB_DATABASE=simag_db`
        - `DB_USERNAME=root`
        - `DB_PASSWORD=`
      - Verifikasi: `php artisan config:clear` lalu `php artisan migrate --force`

---

## FASE 1: ENVIRONMENT SETUP & BASE CONFIGURATION

- [x] **1.1  Project Initialization**
      - Konfigurasi `.env` untuk lingkungan development
      - Setup debugging & logging
- [x] **1.2  Package Installation**
      - Composer: `laravel/ui`, `spatie/laravel-permission`
      - NPM: `bootstrap`, `sweetalert2`
- [x] **1.3  Asset Compilation Setup**
      - Konfigurasi `vite.config.js` + Bootstrap 5
      - `npm install && npm run build` tanpa error

---

## FASE 2: AUTHENTICATION, RBAC, & DATA MASTER

- [x] **2.1  Auth Scaffolding & Custom Login**
      - `php artisan ui bootstrap --auth`
      - Sesuaikan layout login dengan Bootstrap
- [x] **2.2  RBAC Migration & Seeder**
      - Role: Admin, Kepsek, Guru, Wali Kelas
      - Permission per modul sesuai matriks PRD
- [x] **2.3  Database Schema Data Master**
      - Migrasi + Model + Factory: Kelas, Siswa, Mapel, TP (Tujuan Pembelajaran), TahunAjaran
- [x] **2.4  CRUD Data Master (Admin Only)**
      - Controller, View Blade, route dengan middleware `role:Admin`

---

## FASE 3: MODUL 1 (DAFTAR HADIR) & MODUL 2 (DAFTAR NILAI)

- [x] **3.1  Skema Database Presensi & Nilai**
      - Tabel: `presensis`, `nilais`
- [x] **3.2  Input Presensi Massal (Guru)**
      - Dropdown kelas, tanggal, radio Hadir/Sakit/Izin/Alpa
- [x] **3.3  Rekap & Export Presensi (PDF)**
      - Rekap bulanan, export PDF
- [x] **3.4  Input Nilai Formatif, Sumatif, & PAS**
      - Form dinamis pilih Mapel → Kelas → Jenis → TP
- [x] **3.5  Kalkulasi Otomatis Nilai Akhir**
      - Service class: (Formatif×40%) + (Sumatif×40%) + (PAS×20%)

---

## FASE 4: MODUL 3 (FORM AGENDA GURU)

- [x] **4.1  Skema Database Agenda**
      - Tabel: `agendas`
- [x] **4.2  CRUD Agenda Harian (Guru)**
      - Form isian + riwayat filter tanggal
- [x] **4.3  Validasi Agenda (Kepala Sekolah)**
      - Halaman review + tombol Validasi/Beri Catatan

---

## FASE 5: MODUL 4 & 5 (PENGAYAAN & REMEDIAL)

- [x] **5.1  Skema Database Pengayaan & Remedial**
      - Tabel: `program_bantuans`, pivot `program_bantuan_siswa`
- [x] **5.2  Otomatisasi Daftar Siswa Remedial**
      - Tarik siswa nilai < KKM otomatis
- [x] **5.3  Workflow Pengajuan & Approval Program**
      - Draft → Diajukan → Disetujui/Ditolak

---

## FASE 6: MODUL 6 (DAFTAR BUKU PEGANGAN GURU)

- [x] **6.1  CRUD Buku Pegangan**
      - Tabel: `buku_pegangans`, Admin CRUD, Guru/Kepsek read-only

---

## FASE 7: DASHBOARD & FINALISASI

- [x] **7.1  Multi-role Dashboard Analytics**
      - Dashboard berbeda per role (Admin, Kepsek, Guru)
- [x] **7.2  Unified Testing & Bug Fixing**
      - Test relasi, kalkulasi, RBAC, null handling

---

## FASE 8: KONFIGURASI, LOGIN DINAMIS & IMPORT SISWA

- [x] **8.1  Login Page Dinamis**
      - Model Konfigurasi + data default
      - Login view baca dari database (branding, quote, statistik)
- [x] **8.2  Fitur Konfigurasi Sekolah (Admin)**
      - Migration tabel `konfigurasis` (14 kolom)
      - Controller + View: identitas sekolah, branding, statistik, akademik
      - Menu sidebar Admin → Konfigurasi
- [x] **8.3  Import Excel Siswa**
      - Package `maatwebsite/excel`
      - Import class + form upload + validasi
      - Download template Excel contoh
- [x] **8.4  Upload Foto Siswa + Default Image**
      - Migration tambah kolom `foto` (nullable)
      - Upload opsional di form create/edit
      - Default `img/no-photo.svg` jika tidak ada foto

---

## FASE 9: IDENTITAS & MANAJEMEN GURU

- [x] **9.1  Migration identitas guru**
      - Kolom baru di `users`: nik (unique), nip, nuptk, tempat_lahir, tanggal_lahir, agama, alamat, telepon, foto_profil
- [x] **9.2  Pivot table mapel_user**
      - Tabel: user_id, mapel_id, kelas_id — unique composite
- [x] **9.3  Update Model User**
      - Fillable baru + relasi `mapelDiampu()`, `kelasDiampu()`
- [x] **9.4  Admin CRUD Guru (modal + AJAX)**
      - Controller, view index dengan modal, sidebar, routes
- [x] **9.6  Import Excel Guru**
      - Import class + form upload + template download
      - Password default: password
- [x] **9.5  Halaman Profil Guru (self-CRUD)**
      - Lihat & edit profil sendiri + ganti password

## FASE 10: MODAL-BASED + AJAX UNTUK SEMUA CRUD

- [x] **10.1  Konversi CRUD Kelas, Siswa, Mapel, TP, Tahun Ajaran ke modal**
- [x] **10.2  Konversi CRUD Buku Pegangan, Presensi, Nilai ke modal**
- [x] **10.3  Hapus file create.blade.php & edit.blade.php lama**
      - 12 file dihapus (kelas, siswa, mapel, tp, tahun-ajaran, buku-pegangan)

## FASE 11: VALIDASI AKSES GURU

- [x] **11.1  Filter dropdown mapel/kelas berdasarkan pivot mapel_user**
      - Agenda, Presensi, Nilai hanya tampilkan mapel/kelas yang diampu
- [x] **11.2  Validasi backend di controller Agenda, Presensi, Nilai**
      - Cek pivot sebelum simpan data
