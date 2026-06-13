<?php

namespace Database\Seeders;

use App\Models\Konfigurasi;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleAndPermissionSeeder::class);

        $admin = User::firstOrCreate(
            ['email' => 'admin@simag.test'],
            ['name' => 'Admin', 'password' => bcrypt('password')]
        );
        $admin->assignRole('Admin');

        $guru = User::firstOrCreate(
            ['email' => 'guru@simag.test'],
            ['name' => 'Guru Mata Pelajaran', 'password' => bcrypt('password')]
        );
        $guru->assignRole('Guru');

        Konfigurasi::firstOrCreate(['id' => 1], [
            'nama_sekolah' => 'SMP Negeri',
            'app_name' => 'SiMAG',
            'app_tagline' => 'Sistem Manajemen Administrasi Guru',
            'login_quote' => 'Digitalisasi administrasi sekolah untuk mendukung Kurikulum Merdeka secara terpadu.',
            'login_quote_author' => 'SMP Negeri — Terintegrasi & Profesional',
            'kkm_default' => 75,
            'bobot_formatif' => 40,
            'bobot_sumatif' => 40,
            'bobot_pas' => 20,
        ]);
    }
}
