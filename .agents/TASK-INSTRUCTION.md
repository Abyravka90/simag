Berikut adalah **Task-Instruction (Instruksi Tugas)** terstruktur yang dirancang khusus untuk dieksekusi oleh Agen AI Developer Anda. Instruksi ini disusun secara kronologis berdasarkan *Milestone & Timeline* pada PRD, lengkap dengan spesifikasi teknis (Laravel 13, PHP 8.3+, Spatie, Bootstrap 5) dan pola arsitektur yang konsisten.

---

# ARCHITECTURE & DESIGN GUIDELINES (INSTRUKSI UMUM AGEN)

Sebelum memulai tugas spesifik, Agen harus mematuhi aturan global berikut:

1. **Teknologi:** Laravel 13 (PHP $\ge$ 8.3), Bootstrap 5, Laravel UI (Scaffolding), Spatie Laravel Permission, Sweet Alert 2, MySQL.
2. **Pola Koding:** Gunakan Form Request Validation untuk validasi data, Eloquent Relationship untuk relasi antar model, dan Bootstrap 5 Class untuk UI yang responsif.
3. **Keamanan:** Setiap *Controller* wajib dilindungi oleh Middleware Spatie Permission sesuai dengan *Role & Permission Matrix*.
4. **Interaksi UI:** Gunakan Sweet Alert 2 untuk setiap aksi konfirmasi (seperti hapus data) dan notifikasi sukses/gagal.

---

# AGEN PROGRAMMING TASK LIST

## FASE 1: ENVIRONMENT SETUP & BASE CONFIGURATION

**Tujuan:** Menyiapkan fondasi project agar siap dikembangkan.

* **Task 1.1: Project Initialization**
* *Instruksi:* Inisialisasi project Laravel 13 dengan PHP 8.3. Konfigurasikan `.env` untuk koneksi database MySQL (`simag_db`).


* **Task 1.2: Package Installation**
* *Instruksi:* Install package berikut menggunakan Composer/NPM: `laravel/ui`, `spatie/laravel-permission`, `sweetalert2`, dan `bootstrap`.


* **Task 1.3: Asset Compilation Setup**
* *Instruksi:* Konfigurasikan `vite.config.js` untuk mengompilasi aset Bootstrap 5 dan pastikan `npm run dev` berjalan tanpa error.



---

## FASE 2: AUTHENTICATION, RBAC, & DATA MASTER

**Tujuan:** Membangun sistem login, hak akses, dan manajemen data dasar sekolah.

* **Task 2.1: Auth Scaffolding & Custom Login**
* *Instruksi:* Jalankan `php artisan ui bootstrap --auth`. Sesuaikan halaman login agar menggunakan tema Bootstrap yang bersih.


* **Task 2.2: RBAC Migration & Seeder**
* *Instruksi:* Jalankan migrasi Spatie Permission. Buat `RoleAndPermissionSeeder` untuk membuat Role: `Admin`, `Kepsek`, `Guru`, `Wali Kelas`, serta permission dasar untuk masing-masing modul sesuai tabel matriks PRD.


* **Task 2.3: Database Schema Data Master**
* *Instruksi:* Buat file migrasi, model, dan factory untuk entitas berikut:
* `Kelas` (id, nama_kelas, tingkat)
* `Siswa` (id, nisn, nama, gender, kelas_id)
* `Mapel` (id, nama_mapel, kode_mapel)
* `TujuanPembelajaran` / `TP` (id, mapel_id, kode_tp, deskripsi_tp)
* `TahunAjaran` (id, tahun, semester, status_aktif)




* **Task 2.4: CRUD Data Master (Admin Only)**
* *Instruksi:* Buat Controller dan View Blade menggunakan Bootstrap 5 DataTable untuk mengelola data Kelas, Siswa, Mapel, dan TP. Proteksi route menggunakan middleware Spatie (`role:Admin`).



---

## FASE 3: MODUL 1 (DAFTAR HADIR) & MODUL 2 (DAFTAR NILAI)

**Tujuan:** Mengembangkan fitur inti pencatatan kehadiran dan penilaian Kurikulum Merdeka.

* **Task 3.1: Skema Database Presensi & Nilai**
* *Instruksi:* Buat migrasi untuk tabel:
* `presensis` (id, siswa_id, user_id/guru, tanggal, status [Hadir, Sakit, Izin, Alpa])
* `nilais` (id, siswa_id, mapel_id, tp_id [nullable], jenis [Formatif, Sumatif, PAS], nilai [decimal/integer])




* **Task 3.2: Input Presensi Massal (Guru)**
* *Instruksi:* Buat halaman input presensi dengan filter Dropdown Kelas dan Tanggal. Tampilkan daftar siswa dalam bentuk grid/tabel dengan radio button untuk status (Hadir, Sakit, Izin, Alpa). Sediakan tombol "Simpan Presensi" dengan konfirmasi Sweet Alert.


* **Task 3.3: Rekap & Export Presensi (Guru & Wali Kelas)**
* *Instruksi:* Buat halaman rekap presensi bulanan per kelas. Sediakan fitur export ke format PDF menggunakan package seperti `barryvdh/laravel-dompdf`.


* **Task 3.4: Input Nilai Formatif, Sumatif, & PAS (Guru)**
* *Instruksi:* Buat form dinamis. Alur: Pilih Mapel $\rightarrow$ Pilih Kelas $\rightarrow$ Pilih Jenis Nilai (Jika Formatif, wajib pilih TP). Tampilkan tabel nama siswa dan input field nilai (validasi angka 0–100). Sediakan tombol simpan.


* **Task 3.5: Kalkulasi Otomatis Nilai Akhir**
* *Instruksi:* Buat fungsi di Service Class atau Model untuk menghitung Nilai Akhir dengan rumus:

$$\text{Nilai Akhir} = (\text{Rata-rata Formatif} \times 40\%) + (\text{Rata-rata Sumatif} \times 40\%) + (\text{PAS} \times 20\%)$$



Tampilkan hasil kalkulasi ini pada halaman Rekap Nilai Kelas yang dapat diakses oleh Guru dan Wali Kelas.



---

## FASE 4: MODUL 3 (FORM AGENDA GURU)

**Tujuan:** Pencatatan aktivitas mengajar harian guru dan validasi oleh Kepala Sekolah.

* **Task 4.1: Skema Database & Form Agenda**
* *Instruksi:* Buat tabel `agendas` (id, user_id, tanggal, jam_ke, kelas_id, mapel_id, materi_pokok, kegiatan_pembelajaran, keterangan, status_validasi, catatan_kepsek).


* **Task 4.2: CRUD Agenda Harian (Guru)**
* *Instruksi:* Buat interface form isian agenda mengajar harian menggunakan Bootstrap 5. Buat halaman riwayat agenda milik guru yang sedang login dengan filter tanggal.


* **Task 4.3: Validasi Agenda (Kepala Sekolah)**
* *Instruksi:* Buat halaman khusus Kepala Sekolah untuk melihat seluruh agenda guru. Tambahkan tombol "Validasi" dan tombol "Beri Catatan" yang akan memicu modal Sweet Alert / Bootstrap Modal untuk mengisi feedback.



---

## FASE 5: MODUL 4 & 5 (PROGRAM PENGAYAAN & REMEDIAL)

**Tujuan:** Manajemen program tindak lanjut hasil belajar siswa.

* **Task 5.1: Skema Database Pengayaan & Remedial**
* *Instruksi:* Buat tabel `program_bantuans` (id, user_id, jenis [Pengayaan, Remedial], mapel_id, kelas_id, tp_id, bentuk_kegiatan, waktu_pelaksanaan, status [Draft, Diajukan, Disetujui, Ditolak], catatan). Buat juga tabel *pivot* `program_bantuan_siswa` (program_id, siswa_id, nilai_awal, nilai_akhir [nullable]).


* **Task 5.2: Otomatisasi Daftar Siswa Remedial**
* *Instruksi:* Pada form pembuatan Program Remedial, ketika Guru memilih Mapel, Kelas, dan TP, buat fungsi (bisa berbasis AJAX/Livewire atau pemrosesan backend) untuk otomatis menarik daftar siswa yang nilai formatifnya di bawah KKM (misal < 75).


* **Task 5.3: Workflow Pengajuan & Approval Program**
* *Instruksi:* * **Guru:** Membuat program, menambahkan detail kegiatan, lalu mengklik tombol "Ajukan ke Kepsek" (mengubah status menjadi 'Diajukan'). Sediakan form untuk menginput `nilai_akhir` setelah remedial selesai.
* **Kepsek:** Memiliki halaman review untuk mengubah status program menjadi 'Disetujui' atau 'Ditolak' disertai alasan.





---

## FASE 6: MODUL 6 (DAFTAR BUKU PEGANGAN GURU)

**Tujuan:** Pendataan buku referensi belajar mengajar.

* **Task 6.1: CRUD Buku Pegangan**
* *Instruksi:* Buat tabel `buku_pegangans` (id, judul, pengarang, penerbit, tahun_terbit, isbn, mapel_id, jenis [Guru, Siswa], jumlah). Buat fitur CRUD lengkap yang dapat dikelola oleh Admin, dan dapat dilihat (Read-Only) oleh Guru dan Kepsek.



---

## FASE 7: DASHBOARD & FINALISASI

**Tujuan:** Penyatuan sistem, pembuatan halaman utama, dan pembersihan bug.

* **Task 7.1: Multi-role Dashboard Analytics**
* *Instruksi:* Buat logika conditional di `DashboardController` untuk menampilkan data statistik spesifik:
* **Admin:** Total Guru, Total Siswa, Total Kelas.
* **Kepsek:** Grafik ringkasan kehadiran sekolah, jumlah agenda belum divalidasi, jumlah program menunggu approval.
* **Guru:** Jumlah kelas yang diajar, alert jika ada siswa alpa $\ge$ 3 kali (FR-04), ringkasan agenda minggu ini.




* **Task 7.2: Unified Testing & Bug Fixing**
* *Instruksi:* Lakukan pengujian fungsional pada relasi database, kalkulasi rumus nilai, dan hak akses Spatie (pastikan Guru tidak bisa membuka menu Admin/Kepsek dan sebaliknya). Fix semua error penanganan *null data*.