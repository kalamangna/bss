<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $permission = DB::table('permissions')->where('name', 'announcements.manage')->first();

        if ($permission) {
            $permissionId = $permission->id;
            DB::table('permissions')->where('id', $permissionId)->update([
                'description' => 'Mengelola pengumuman publik',
                'updated_at' => $now,
            ]);
        } else {
            $permissionId = DB::table('permissions')->insertGetId([
                'name' => 'announcements.manage',
                'description' => 'Mengelola pengumuman publik',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $roleIds = DB::table('roles')
            ->whereIn('name', ['SUPER ADMIN', 'ADMIN'])
            ->pluck('id');

        foreach ($roleIds as $roleId) {
            DB::table('role_permission')->updateOrInsert([
                'role_id' => $roleId,
                'permission_id' => $permissionId,
            ], []);
        }
    }

    public function down(): void
    {
        $permissionId = DB::table('permissions')
            ->where('name', 'announcements.manage')
            ->value('id');

        if ($permissionId) {
            DB::table('role_permission')->where('permission_id', $permissionId)->delete();
            DB::table('permissions')->where('id', $permissionId)->delete();
        }
    }
};