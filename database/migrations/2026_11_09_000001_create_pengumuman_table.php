<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 255);
            $table->string('slug', 280)->unique();
            $table->longText('isi');
            $table->string('gambar')->nullable();
            $table->string('status', 10)->default('draft');
            $table->date('tanggal_publish')->nullable();
            $table->timestamps();
            $table->index(['status', 'tanggal_publish']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};