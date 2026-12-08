<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penduduk', function (Blueprint $table) {
            $table->string('kewarganegaraan')->nullable()->after('nama_lengkap');
            $table->string('nama_ayah')->nullable()->after('kewarganegaraan');
            $table->string('nama_ibu')->nullable()->after('nama_ayah');
        });
    }

    public function down(): void
    {
        Schema::table('penduduk', function (Blueprint $table) {
            $table->dropColumn(['kewarganegaraan', 'nama_ayah', 'nama_ibu']);
        });
    }
};
