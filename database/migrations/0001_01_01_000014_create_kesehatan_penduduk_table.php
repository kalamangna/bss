<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kesehatan_penduduk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penduduk_id')->constrained('penduduk')->restrictOnDelete();
            $table->string('status_kesehatan')->nullable();
            $table->string('kategori_khusus')->nullable();
            $table->boolean('indikasi_stunting')->default(false);
            $table->string('status_kehamilan')->nullable();
            $table->unsignedTinyInteger('usia_kehamilan')->nullable();
            $table->string('pemeriksaan_kehamilan')->nullable();
            $table->string('tempat_pemeriksaan')->nullable();
            $table->text('kebutuhan_pendampingan')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->index(['penduduk_id', 'status_kesehatan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kesehatan_penduduk');
    }
};
