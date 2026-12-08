<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatans', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 100);
            $table->foreignId('parent_id')->nullable()->constrained('jabatans')->restrictOnDelete();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();

            $table->index(['parent_id', 'status_aktif', 'urutan']);
        });

        Schema::create('aparatur', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_lengkap');
            $table->foreignId('jabatan_id')->constrained('jabatans')->restrictOnDelete();
            $table->string('foto_path')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();

            $table->index(['jabatan_id', 'status_aktif', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aparatur');
        Schema::dropIfExists('jabatans');
    }
};
