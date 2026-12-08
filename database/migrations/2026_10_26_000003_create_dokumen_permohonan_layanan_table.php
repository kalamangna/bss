<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_permohonan_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_layanan_id')->constrained('permohonan_layanan')->cascadeOnDelete();
            $table->string('jenis_dokumen', 40);
            $table->string('nama_file');
            $table->string('path_file');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('ukuran_file');
            $table->timestamp('created_at')->useCurrent();

            $table->index('permohonan_layanan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_permohonan_layanan');
    }
};
