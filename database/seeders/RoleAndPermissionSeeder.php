<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = ['master-data', 'presensi', 'nilai', 'agenda', 'pengayaan', 'remedial', 'buku-pegangan'];

        $permissions = [
            'master-data' => ['create', 'read', 'update', 'delete'],
            'presensi' => ['create', 'read', 'update', 'delete', 'read-all'],
            'nilai' => ['create', 'read', 'update', 'delete', 'read-all'],
            'agenda' => ['create', 'read', 'update', 'delete', 'read-all', 'validate'],
            'pengayaan' => ['create', 'read', 'update', 'delete', 'read-all', 'approve'],
            'remedial' => ['create', 'read', 'update', 'delete', 'read-all', 'approve'],
            'buku-pegangan' => ['create', 'read', 'update', 'delete'],
        ];

        foreach ($modules as $module) {
            foreach ($permissions[$module] as $action) {
                Permission::firstOrCreate(['name' => "{$module}.{$action}", 'guard_name' => 'web']);
            }
        }

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        $kepsek = Role::firstOrCreate(['name' => 'Kepsek', 'guard_name' => 'web']);
        $kepsek->givePermissionTo([
            'master-data.read',
            'presensi.read', 'presensi.read-all',
            'nilai.read-all',
            'agenda.read', 'agenda.read-all', 'agenda.validate',
            'pengayaan.read', 'pengayaan.read-all', 'pengayaan.approve',
            'remedial.read', 'remedial.read-all', 'remedial.approve',
            'buku-pegangan.read',
        ]);

        $guru = Role::firstOrCreate(['name' => 'Guru', 'guard_name' => 'web']);
        $guru->givePermissionTo([
            'presensi.create', 'presensi.read', 'presensi.update', 'presensi.delete',
            'nilai.create', 'nilai.read', 'nilai.update', 'nilai.delete',
            'agenda.create', 'agenda.read', 'agenda.update', 'agenda.delete',
            'pengayaan.create', 'pengayaan.read', 'pengayaan.update', 'pengayaan.delete',
            'remedial.create', 'remedial.read', 'remedial.update', 'remedial.delete',
            'buku-pegangan.read',
        ]);

        $waliKelas = Role::firstOrCreate(['name' => 'Wali Kelas', 'guard_name' => 'web']);
        $waliKelas->givePermissionTo([
            'presensi.read', 'presensi.read-all',
            'nilai.read', 'nilai.read-all',
            'buku-pegangan.read',
        ]);
    }
}
