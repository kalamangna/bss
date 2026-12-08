<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lapor_bongki', function (Blueprint $table): void {
            $table->longText('kode_laporan')->nullable()->after('kode_pelacakan_hash');
        });
    }

    public function down(): void
    {
        Schema::table('lapor_bongki', function (Blueprint $table): void {
            $table->dropColumn('kode_laporan');
        });
    }
};
