<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('keluarga') && ! Schema::hasColumn('keluarga', 'status_verifikasi')) {
            Schema::table('keluarga', function (Blueprint $table): void {
                $table->string('status_verifikasi')->default('TERVERIFIKASI')->after('status_aktif');
                $table->index('status_verifikasi');
            });
        }

        if (Schema::hasTable('penduduk') && ! Schema::hasColumn('penduduk', 'status_verifikasi')) {
            Schema::table('penduduk', function (Blueprint $table): void {
                $table->string('status_verifikasi')->default('TERVERIFIKASI')->after('status_aktif');
                $table->index('status_verifikasi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('penduduk') && Schema::hasColumn('penduduk', 'status_verifikasi')) {
            Schema::table('penduduk', function (Blueprint $table): void {
                $table->dropIndex(['status_verifikasi']);
                $table->dropColumn('status_verifikasi');
            });
        }

        if (Schema::hasTable('keluarga') && Schema::hasColumn('keluarga', 'status_verifikasi')) {
            Schema::table('keluarga', function (Blueprint $table): void {
                $table->dropIndex(['status_verifikasi']);
                $table->dropColumn('status_verifikasi');
            });
        }
    }
};
