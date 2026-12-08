<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('import_rows') && ! Schema::hasColumn('import_rows', 'error_code')) {
            Schema::table('import_rows', function (Blueprint $table): void {
                $table->string('error_code')->nullable()->after('status');
                $table->string('error_field')->nullable()->after('error_code');
                $table->string('error_value')->nullable()->after('error_field');
                $table->index(['error_code', 'error_field']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('import_rows') && Schema::hasColumn('import_rows', 'error_code')) {
            Schema::table('import_rows', function (Blueprint $table): void {
                $table->dropIndex(['error_code', 'error_field']);
                $table->dropColumn(['error_code', 'error_field', 'error_value']);
            });
        }
    }
};
