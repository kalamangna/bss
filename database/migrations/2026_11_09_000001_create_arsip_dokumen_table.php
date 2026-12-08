<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_dokumen', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('jenis');
            $table->string('nomor')->nullable();
            $table->unsignedSmallInteger('tahun');
            $table->string('nama_file');
            $table->string('path_file')->unique();
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('ukuran_file');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['jenis', 'tahun']);
            $table->index(['nomor', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_dokumen');
    }
};
