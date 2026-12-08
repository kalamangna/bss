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
        Schema::create('keluarga', function (Blueprint $table) {
            $table->id();
            $table->string('no_kk')->unique();
            $table->string('nik_kepala_keluarga')->nullable()->index();
            $table->string('nama_kepala_keluarga');
            $table->date('tanggal_lahir_kepala')->nullable();
            $table->string('jenis_kelamin_kepala')->nullable();
            $table->string('agama_kepala')->nullable();
            $table->string('status_perkawinan_kepala')->nullable();
            $table->string('pekerjaan_kepala')->nullable();
            $table->string('status_pekerjaan_kepala')->nullable();
            $table->decimal('penghasilan_kepala', 15, 2)->nullable();
            $table->text('alamat_lengkap')->nullable();
            $table->foreignId('wilayah_id')->constrained('wilayah')->restrictOnDelete();
            $table->unsignedInteger('jumlah_anggota')->default(0);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keluarga');
    }
};
