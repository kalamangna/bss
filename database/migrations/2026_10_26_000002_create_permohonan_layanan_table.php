<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_permohonan')->unique();
            $table->string('kode_pelacakan_hash', 64)->unique();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan_publik')->restrictOnDelete();
            $table->foreignId('penduduk_id')->nullable()->constrained('penduduk')->nullOnDelete();
            $table->string('nama_pemohon');
            $table->string('nik_pemohon', 16);
            $table->string('nomor_telepon', 30);
            $table->text('alamat_pemohon');
            $table->text('uraian_permohonan');
            $table->json('data_layanan')->nullable();
            $table->string('status', 30)->default('MENUNGGU');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('nik_pemohon');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_layanan');
    }
};
