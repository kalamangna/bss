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
        Schema::create('penduduk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_id')->constrained('keluarga')->restrictOnDelete();
            $table->string('nik')->unique();
            $table->string('nama_lengkap');
            $table->string('hubungan_keluarga');
            $table->string('jenis_kelamin')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('agama')->nullable();
            $table->string('status_perkawinan')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('status_pendidikan')->nullable();
            $table->string('pekerjaan_utama')->nullable();
            $table->string('status_pekerjaan')->nullable();
            $table->boolean('disabilitas')->default(false);
            $table->string('jenis_disabilitas')->nullable();
            $table->boolean('memiliki_bpjs')->default(false);
            $table->boolean('tinggal_bersama')->default(true);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penduduk');
    }
};
