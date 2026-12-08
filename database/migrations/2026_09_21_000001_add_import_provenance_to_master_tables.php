<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('keluarga') && ! Schema::hasColumn('keluarga', 'source_import_row_id')) {
            Schema::table('keluarga', function (Blueprint $table): void {
                $table->foreignId('source_import_row_id')->nullable()->after('wilayah_id')->constrained('import_rows')->nullOnDelete();
                $table->index('source_import_row_id');
            });
        }

        if (Schema::hasTable('penduduk') && ! Schema::hasColumn('penduduk', 'source_import_row_id')) {
            Schema::table('penduduk', function (Blueprint $table): void {
                $table->foreignId('source_import_row_id')->nullable()->after('keluarga_id')->constrained('import_rows')->nullOnDelete();
                $table->index('source_import_row_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('penduduk') && Schema::hasColumn('penduduk', 'source_import_row_id')) {
            Schema::table('penduduk', function (Blueprint $table): void {
                $table->dropForeign(['source_import_row_id']);
                $table->dropIndex(['source_import_row_id']);
                $table->dropColumn('source_import_row_id');
            });
        }

        if (Schema::hasTable('keluarga') && Schema::hasColumn('keluarga', 'source_import_row_id')) {
            Schema::table('keluarga', function (Blueprint $table): void {
                $table->dropForeign(['source_import_row_id']);
                $table->dropIndex(['source_import_row_id']);
                $table->dropColumn('source_import_row_id');
            });
        }
    }
};
