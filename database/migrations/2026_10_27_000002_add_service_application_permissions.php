<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $permissions = [
            'service-applications.view' => 'Melihat permohonan layanan publik',
            'service-applications.manage' => 'Memproses permohonan layanan publik',
        ];

        foreach ($permissions as $name => $description) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $name],
                ['description' => $description, 'created_at' => $now, 'updated_at' => $now],
            );
        }

        $permissionIds = DB::table('permissions')
            ->whereIn('name', [...array_keys($permissions), 'notifications.view'])
            ->pluck('id', 'name');

        $rolePermissions = [
            'SUPER ADMIN' => array_keys($permissions),
            'ADMIN' => array_keys($permissions),
            'PETUGAS' => [...array_keys($permissions), 'notifications.view'],
            'PIMPINAN' => ['service-applications.view'],
        ];

        foreach ($rolePermissions as $roleName => $names) {
            $roleId = DB::table('roles')->where('name', $roleName)->value('id');

            if (! $roleId) {
                continue;
            }

            foreach ($names as $name) {
                DB::table('role_permission')->insertOrIgnore([
                    'role_id' => $roleId,
                    'permission_id' => $permissionIds[$name],
                ]);
            }
        }
    }

    public function down(): void
    {
        $permissionIds = DB::table('permissions')
            ->whereIn('name', ['service-applications.view', 'service-applications.manage'])
            ->pluck('id');

        DB::table('role_permission')->whereIn('permission_id', $permissionIds)->delete();
        DB::table('permissions')->whereIn('id', $permissionIds)->delete();
    }
};
