<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lapor_bongki', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_pelacakan_hash', 64)->unique();
            $table->string('nama_pelapor', 150);
            $table->string('nik_pelapor', 16);
            $table->string('nomor_telepon', 30);
            $table->text('alamat_pelapor');
            $table->string('kategori', 80);
            $table->string('lokasi', 255);
            $table->text('uraian');
            $table->string('foto_path')->nullable();
            $table->string('status', 20)->default('MENUNGGU');
            $table->text('catatan_internal')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('kategori');
            $table->index('nik_pelapor');
        });

        Schema::create('lapor_bongki_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lapor_bongki_id')->constrained('lapor_bongki')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status_sebelumnya', 20)->nullable();
            $table->string('status', 20);
            $table->text('catatan_publik')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['lapor_bongki_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapor_bongki_histories');
        Schema::dropIfExists('lapor_bongki');
    }
};
