# PRODUCT REQUIREMENT DOCUMENT (PRD)

## Sistem Manajemen Administrasi Guru (SiMAG)  
### SMP Negeri

---

## 1. DOKUMEN OVERVIEW

| **Atribut** | **Deskripsi** |
|---|---|
| **Nama Produk** | SiMAG – Sistem Manajemen Administrasi Guru |
| **Versi** | 1.0.0 |
| **Klasifikasi** | Web Application |
| **Sasaran Pengguna** | Guru dan Staf Administrasi SMP Negeri |
| **Domain** | Edukasi / Manajemen Sekolah |
| **Status Dokumen** | Draft – Final |
| **Tanggal** | Juli 2025 |

---

## 2. RINGKASAN EKSEKUTIF

SiMAG adalah aplikasi berbasis web yang dirancang untuk mendigitalisasi dan mengintegrasikan seluruh proses administrasi guru pada jenjang SMP Negeri. Aplikasi ini menyatukan enam modul inti — presensi, penilaian akademik, agenda harian, program pengayaan, program remedial, dan inventaris buku pegangan — dalam satu sistem terpadu yang mendukung Kurikulum Merdeka, khususnya pencatatan **Nilai Formatif per Tujuan Pembelajaran (TP)**, **Nilai Sumatif**, dan **Penilaian Akhir Semester (PAS)** [1][4].

Aplikasi ini akan dibangun menggunakan **Laravel 13** (rilis Maret 2026, minimum PHP 8.3) [7][9], **Bootstrap CSS** untuk UI, **Blade templating**, **Sweet Alert** untuk notifikasi interaktif, **MySQL** sebagai database, **Laravel UI** untuk scaffolding autentikasi, dan **Spatie Laravel Permission** (v7/ v8) untuk manajemen peran dan hak akses [11][13].

---

## 3. TUJUAN & SASARAN BISNIS

| **No** | **Tujuan** | **KPI / Indikator Keberhasilan** |
|---|---|---|
| 1 | Menghilangkan pencatatan manual berbasis kertas | 100% guru aktif menggunakan sistem dalam 1 semester |
| 2 | Meningkatkan akurasi data penilaian siswa | 0% kesalahan rekapitulasi nilai di rapor |
| 3 | Mempercepat pembuatan laporan administrasi | Waktu pembuatan laporan turun 60% |
| 4 | Memudahkan monitoring kepala sekolah | Dashboard real-time seluruh guru |
| 5 | Mendukung Kurikulum Merdeka secara digital | Semua TP tercatat dan terpantau per mata pelajaran |

---

## 4. PENGGUNA & PERSONA

| **Persona** | **Deskripsi** | **Kebutuhan Utama** |
|---|---|---|
| **Guru Mata Pelajaran** | Pengajar yang bertanggung jawab atas 1–3 mata pelajaran | Mencatat kehadiran, menilai siswa, membuat agenda, menyusun program pengayaan & remedial, mencatat buku pegangan |
| **Wali Kelas** | Guru yang bertanggung jawab atas satu kelas | Monitoring presensi & nilai siswa di kelasnya, rekapitulasi |
| **Kepala Sekolah** | Pimpinan sekolah | Dashboard monitoring, approval program, laporan keseluruhan |
| **Admin / TU** | Staf tata usaha | Manajemen data master (siswa, guru, kelas, mapel, tahun ajaran) |

---

## 5. FUNCTIONAL REQUIREMENTS (SPESIFIKASI FITUR)

### 5.1 Modul Manajemen Daftar Hadir

| **ID** | **Fitur** | **Deskripsi** | **Priority** |
|---|---|---|---|
| FR-01 | Input Presensi Harian | Guru mencatat kehadiran siswa (Hadir, Sakit, Izin, Alpa) per kelas, per tanggal | P0 – Must Have |
| FR-02 | Rekap Presensi Bulanan | Tabel rekap per siswa: total Hadir, Sakit, Izin, Alpa dalam 1 bulan | P0 – Must Have |
| FR-03 | Cetak/Export PDF | Ekspor rekap kehadiran ke PDF per kelas/per bulan | P1 – Should Have |
| FR-04 | Notifikasi Ketidakhadiran | Alert otomatis jika siswa alpa ≥ 3 kali berturut-turut | P2 – Nice to Have |

### 5.2 Modul Manajemen Daftar Nilai

| **ID** | **Fitur** | **Deskripsi** | **Priority** |
|---|---|---|---|
| FR-05 | Input Nilai Formatif per TP | Guru menginput nilai formatif per Tujuan Pembelajaran (TP) untuk setiap siswa — mendukung multiple TP per mata pelajaran sesuai Kurikulum Merdeka [1][2] | P0 – Must Have |
| FR-06 | Input Nilai Sumatif | Pencatatan nilai sumatif (ulangan harian, tengah semester, akhir semester) per siswa | P0 – Must Have |
| FR-07 | Input Nilai PAS | Pencatatan nilai Penilaian Akhir Semester per siswa | P0 – Must Have |
| FR-08 | Bobot & Kalkulasi Otomatis | Sistem otomatis menghitung nilai akhir berdasarkan rumus: (Rata-rata Formatif × 40%) + (Rata-rata Sumatif × 40%) + (PAS × 20%) — konfigurable per mapel | P0 – Must Have |
| FR-09 | Grafik Perkembangan Siswa | Visualisasi radar chart / bar chart perkembangan nilai formatif per TP | P2 – Nice to Have |
| FR-10 | Export Nilai ke Excel/PDF | Download nilai lengkap per kelas per mapel | P1 – Should Have |

### 5.3 Modul Form Agenda Guru

| **ID** | **Fitur** | **Deskripsi** | **Priority** |
|---|---|---|---|
| FR-11 | Buat Agenda Harian | Form isian: Tanggal, Jam ke-, Kelas, Mata Pelajaran, Materi Pokok, Kegiatan Pembelajaran, Keterangan | P0 – Must Have |
| FR-12 | Riwayat Agenda | List/tabel seluruh agenda guru dengan filter tanggal & kelas | P0 – Must Have |
| FR-13 | Validasi Kepala Sekolah | Kepsek dapat melihat & memvalidasi/memberi catatan agenda guru | P1 – Should Have |
| FR-14 | Cetak Agenda Mingguan | Print-friendly template untuk laporan mingguan | P1 – Should Have |

### 5.4 Modul Program Pengayaan

| **ID** | **Fitur** | **Deskripsi** | **Priority** |
|---|---|---|---|
| FR-15 | Form Program Pengayaan | Isian: Identitas (Mapel, Kelas, Semester, TP terkait), Daftar Siswa Peserta, Bentuk Kegiatan, Waktu Pelaksanaan, Instrumen Penilaian | P0 – Must Have |
| FR-16 | Approval Kepala Sekolah | Status draft → diajukan → disetujui/ditolak dengan catatan | P1 – Should Have |
| FR-17 | Riwayat Program Pengayaan | Arsip program yang pernah dibuat per semester | P2 – Nice to Have |

### 5.5 Modul Program Perbaikan / Remedial

| **ID** | **Fitur** | **Deskripsi** | **Priority** |
|---|---|---|---|
| FR-18 | Form Program Remedial | Isian: Identitas (Mapel, Kelas, Semester, TP yang belum tuntas), Daftar Siswa, Nilai Awal, Bentuk Kegiatan, Waktu, Instrumen | P0 – Must Have |
| FR-19 | Input Nilai Remedial | Setelah remedial, guru input nilai baru & status ketuntasan per siswa | P0 – Must Have |
| FR-20 | Approval Kepala Sekolah | Status draft → diajukan → disetujui/ditolak | P1 – Should Have |
| FR-21 | Daftar Siswa Otomatis | Sistem otomatis menampilkan siswa yang nilainya di bawah KKM pada TP tertentu | P0 – Must Have |

### 5.6 Modul Daftar Buku Pegangan Guru

| **ID** | **Fitur** | **Deskripsi** | **Priority** |
|---|---|---|---|
| FR-22 | Input Buku Pegangan | Form isian: Judul Buku, Pengarang, Penerbit, Tahun Terbit, ISBN, Mata Pelajaran Terkait, Jenis (Guru/Siswa), Jumlah Eksemplar | P0 – Must Have |
| FR-23 | Katalog Buku Digital | Tabel katalog yang bisa dicari & difilter | P0 – Must Have |
| FR-24 | Status Ketersediaan | Tracking jumlah buku tersedia vs dipinjam | P2 – Nice to Have |
| FR-25 | Export Katalog | Cetak/PDF daftar buku pegangan per mapel | P2 – Nice to Have |

---

## 6. NON-FUNCTIONAL REQUIREMENTS

| **Kategori** | **Spesifikasi** |
|---|---|
| **Keamanan** | Autentikasi Laravel UI (login/register/reset password), otorisasi berbasis peran dengan Spatie (Role: Admin, Kepala Sekolah, Guru, Wali Kelas) [11][15] |
| **Performa** | Halaman load ≤ 2 detik pada koneksi 10 Mbps, mendukung 50 concurrent user |
| **Usability** | UI responsif dengan Bootstrap 5, interaksi konfirmasi dengan Sweet Alert, Blade component-based |
| **Database** | MySQL/MariaDB, migrasi terstruktur, seeding data master |
| **Browser Support** | Chrome, Firefox, Edge versi terbaru |
| **Hosting** | Shared hosting / VPS dengan PHP 8.3+, Composer, Node.js (untuk build asset) |

---

## 7. ARSITEKTUR & DESAIN SISTEM

### 7.1 Tech Stack

| **Layer** | **Teknologi** | **Versi** |
|---|---|---|
| Backend Framework | Laravel | 13.x [7] |
| Bahasa | PHP | ≥ 8.3 [7] |
| Frontend CSS | Bootstrap | 5.x |
| Template Engine | Blade | Laravel built-in |
| Notifikasi UI | Sweet Alert 2 | Latest |
| Autentikasi Scaffolding | Laravel UI | Latest |
| Authorization RBAC | Spatie Laravel Permission | v7 / v8 [13][14] |
| Database | MySQL / MariaDB | 8.0+ |
| Build Tools | Vite (Laravel default) | Latest |

### 7.2 Struktur Database (High-Level)

```
┌─────────────┐    ┌──────────────┐    ┌────────────────┐
│    users    │    │   siswas     │    │    kelas       │
│  (guru,     │    │              │    │                │
│   kepsek,   │    │              │    │                │
│   admin)    │    └──────────────┘    └────────────────┘
└─────────────┘          │                    │
      │                  │                    │
      ▼                  ▼                    ▼
┌─────────────┐    ┌──────────────┐    ┌────────────────┐
│  presensi   │    │  mapels      │    │  tahun_ajaran  │
│             │    │              │    │                │
└─────────────┘    └──────────────┘    └────────────────┘
      │                  │
      ▼                  ▼
┌──────────┐  ┌──────────┐  ┌──────────┐  ┌────────────────┐
│  nilai   │  │  agenda  │  │pengayaan │  │  remedial       │
│formatif, │  │  guru    │  │          │  │                 │
│sumatif,  │  └──────────┘  └──────────┘  └─────────────────┘
│PAS       │
└──────────┘
                           ┌─────────────────┐
                           │ buku_pegangan   │
                           └─────────────────┘
```

### 7.3 Role & Permission Matrix (Spatie)

| **Fitur / Modul** | **Admin** | **Kepsek** | **Guru** | **Wali Kelas** |
|---|---|---|---|---|
| Kelola Data Master | CRUD | Read | – | – |
| Daftar Hadir | CRUD | Read All | CRUD (kelas sendiri) | Read (kelas wali) |
| Daftar Nilai | – | Read All | CRUD (mapel sendiri) | Read (kelas wali) |
| Agenda Guru | – | Read + Validasi | CRUD (milik sendiri) | – |
| Program Pengayaan | – | Read + Approve | CRUD (milik sendiri) | – |
| Program Remedial | – | Read + Approve | CRUD (milik sendiri) | – |
| Buku Pegangan | CRUD | Read | Read | Read |

---

## 8. ALUR KERJA (WORKFLOW)

### 8.1 Workflow Umum

```
LOGIN → DASHBOARD → PILIH MODUL → INPUT DATA → SIMPAN → (OPTIONAL: AJUKAN APPROVAL) → SELESAI
```

### 8.2 Workflow Persetujuan Program

```
GURU BUAT DRAFT → AJUKAN → KEPSEK TERIMA NOTIFIKASI → REVIEW → 
   ├─ DISETUJUI → STATUS "APPROVED" → GURU EKSEKUSI
   └─ DITOLAK → STATUS "REJECTED" + CATATAN → GURU REVISI
```

---

## 9. DESAIN UI/UX KUNCI

| **Halaman** | **Komponen Utama** |
|---|---|
| Dashboard | Sidebar navigasi, statistik card (total siswa, kelas, mapel), quick action button, grafik ringkasan |
| Presensi | Date picker, dropdown kelas, grid checkbox siswa (Hadir/S/I/A), tombol simpan massal + Sweet Alert konfirmasi |
| Input Nilai | Dropdown pilih Mapel → Kelas → TP, tabel input nilai per siswa dengan validasi angka 0–100, auto-save |
| Agenda | Form wizard (tanggal → jam → kelas → mapel → materi → keterangan), rich text untuk materi |
| Pengayaan & Remedial | Multi-step form dengan section: identitas → daftar siswa (checkbox) → kegiatan → instrumen, tombol ajukan |
| Buku Pegangan | DataTable server-side dengan search, filter mapel, action column (edit/hapus) |

---

## 10. MILESTONE & TIMELINE

| **Fase** | **Deliverable** | **Estimasi** |
|---|---|---|
| **Fase 1 – Setup** | Instalasi Laravel 13, konfigurasi database, Laravel UI, Spatie Permission, Bootstrap, Sweet Alert, repository GitHub | Minggu 1 |
| **Fase 2 – Core** | Modul Data Master (User, Siswa, Kelas, Mapel, TP, Tahun Ajaran) + Autentikasi & RBAC | Minggu 2–3 |
| **Fase 3 – Modul 1 & 2** | Daftar Hadir + Daftar Nilai (Formatif, Sumatif, PAS) | Minggu 4–6 |
| **Fase 4 – Modul 3** | Form Agenda Guru + Approval Kepsek | Minggu 7–8 |
| **Fase 5 – Modul 4 & 5** | Program Pengayaan + Program Remedial + Approval | Minggu 9–10 |
| **Fase 6 – Modul 6** | Daftar Buku Pegangan Guru | Minggu 11 |
| **Fase 7 – Finalisasi** | Dashboard, Export PDF/Excel, UAT, bug fixing, deployment | Minggu 12–13 |

**Total Estimasi:** ±13 minggu (1 orang full-stack developer)  

---

## 11. RISIKO & MITIGASI

| **Risiko** | **Dampak** | **Mitigasi** |
|---|---|---|
| Perubahan kebijakan kurikulum | Fitur penilaian perlu disesuaikan | Buat bobot kalkulasi nilai bersifat konfigurable |
| Data migration dari sistem lama | Kehilangan data historis | Sediakan fitur import CSV/Excel massal |
| Resistance guru terhadap digitalisasi | Adopsi rendah | Sediakan onboarding & video tutorial singkat |
| Laravel 13 breaking changes | Bug tidak terduga | Gunakan versi stabil, ikuti upgrade guide [9], testing menyeluruh |

---

## 12. DEFINISI & AKRONIM

| **Istilah** | **Definisi** |
|---|---|
| **TP** | Tujuan Pembelajaran — target belajar spesifik yang harus dicapai siswa dalam satu unit materi [1] |
| **Formatif** | Penilaian selama proses pembelajaran untuk perbaikan berkelanjutan [3] |
| **Sumatif** | Penilaian di akhir periode pembelajaran (ulangan harian, ujian) untuk mengukur capaian akhir [3] |
| **PAS** | Penilaian Akhir Semester — ujian akhir semester |
| **KKM** | Kriteria Ketuntasan Minimal — batas nilai minimal siswa dinyatakan tuntas |
| **RBAC** | Role-Based Access Control — kontrol akses berbasis peran |

---

**Dokumen disusun oleh:** Tim Product  
**Review oleh:** Kepala Sekolah / Stakeholder  
**Status:** Menunggu Approval  

---

*Dokumen ini dapat direvisi sewaktu-waktu sesuai masukan dari stakeholder dan dinamika kebutuhan di lapangan.*


tolong buatkan saya design antarmuka dari sistem diatas berdasarkan prd tersebut