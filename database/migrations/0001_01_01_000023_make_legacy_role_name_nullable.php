<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('roles') && Schema::hasColumn('roles', 'nama_role')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->string('nama_role')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('roles') && Schema::hasColumn('roles', 'nama_role')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->string('nama_role')->nullable(false)->change();
            });
        }
    }
};