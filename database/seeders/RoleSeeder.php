<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed the BSS roles required by authorization middleware.
     */
    public function run(): void
    {
        $permissions = [
            'dashboard.view' => 'Melihat dashboard',
            'users.manage' => 'Mengelola user dan role',
            'audit.view' => 'Melihat audit log',
            'import.manage' => 'Mengelola import staging',
            'verification.manage' => 'Memverifikasi histori pendataan',
            'reports.view' => 'Melihat laporan',
            'reports.export' => 'Mengekspor laporan',
            'settings.manage' => 'Mengelola pengaturan sistem',
            'notifications.view' => 'Melihat notifikasi sistem',
            'domain.manage' => 'Mengelola data domain BSS',
            'service-applications.view' => 'Melihat permohonan layanan publik',
            'service-applications.manage' => 'Memproses permohonan layanan publik',
            'service-applications.edit' => 'Mengubah data permohonan layanan publik',
            'service-applications.delete' => 'Menghapus permohonan layanan publik',
            'complaints.view' => 'Melihat laporan Lapor Bongki',
            'complaints.manage' => 'Memproses laporan Lapor Bongki',
            'gallery.manage' => 'Mengelola galeri dokumentasi publik',
            'news.manage' => 'Mengelola berita publik',
            'announcements.manage' => 'Mengelola pengumuman publik',
        ];

        foreach ($permissions as $name => $description) {
            Permission::query()->updateOrCreate(['name' => $name], ['description' => $description]);
        }

        $roles = [];
        foreach (['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'] as $name) {
            $roles[$name] = Role::query()->updateOrCreate(['name' => $name]);
        }

        $roles['SUPER ADMIN']->permissions()->sync(Permission::query()->pluck('id'));
        $roles['ADMIN']->permissions()->sync(Permission::query()->whereIn('name', ['dashboard.view', 'audit.view', 'import.manage', 'verification.manage', 'reports.view', 'reports.export', 'domain.manage', 'notifications.view', 'service-applications.view', 'service-applications.manage', 'service-applications.edit', 'service-applications.delete', 'complaints.view', 'complaints.manage', 'gallery.manage', 'news.manage', 'announcements.manage'])->pluck('id'));
        $roles['PETUGAS']->permissions()->sync(Permission::query()->whereIn('name', ['dashboard.view', 'import.manage', 'domain.manage', 'notifications.view', 'service-applications.view', 'service-applications.manage', 'complaints.view', 'complaints.manage'])->pluck('id'));
        $roles['PIMPINAN']->permissions()->sync(Permission::query()->whereIn('name', ['dashboard.view', 'audit.view', 'verification.manage', 'reports.view', 'reports.export', 'notifications.view', 'service-applications.view', 'complaints.view'])->pluck('id'));
    }
}
