<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri_fotos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('galeri_id')->constrained('galeris')->cascadeOnDelete();
            $table->string('path_file', 255);
            $table->unsignedTinyInteger('urutan');
            $table->timestamps();

            $table->unique(['galeri_id', 'urutan']);
        });

        DB::table('galeris')->orderBy('id')->each(function (object $galeri): void {
            DB::table('galeri_fotos')->insert([
                'galeri_id' => $galeri->id,
                'path_file' => $galeri->gambar,
                'urutan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri_fotos');
    }
};
