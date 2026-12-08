<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aparatur', function (Blueprint $table): void {
            $table->string('nip', 30)->nullable()->after('nama_lengkap');
            $table->index('nip');
        });
    }

    public function down(): void
    {
        Schema::table('aparatur', function (Blueprint $table): void {
            $table->dropIndex(['nip']);
            $table->dropColumn('nip');
        });
    }
};
