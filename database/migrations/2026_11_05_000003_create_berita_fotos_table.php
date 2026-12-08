<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita_fotos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('berita_id')->constrained('beritas')->cascadeOnDelete();
            $table->string('path_file', 255);
            $table->unsignedTinyInteger('urutan');
            $table->timestamps();

            $table->unique(['berita_id', 'urutan']);
        });

        DB::table('beritas')
            ->whereNotNull('gambar')
            ->orderBy('id')
            ->each(function (object $berita): void {
                DB::table('berita_fotos')->insert([
                    'berita_id' => $berita->id,
                    'path_file' => $berita->gambar,
                    'urutan' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita_fotos');
    }
};
