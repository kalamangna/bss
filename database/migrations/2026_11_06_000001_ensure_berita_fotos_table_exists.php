<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('berita_fotos')) {
            Schema::create('berita_fotos', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('berita_id')->constrained('beritas')->cascadeOnDelete();
                $table->string('path_file', 255);
                $table->unsignedTinyInteger('urutan');
                $table->timestamps();

                $table->unique(['berita_id', 'urutan']);
            });
        }

        if (! Schema::hasTable('beritas') || ! Schema::hasTable('berita_fotos')) {
            return;
        }

        $missingPhotoRows = DB::table('beritas')
            ->whereNotNull('gambar')
            ->whereNotExists(function ($query): void {
                $query->from('berita_fotos')
                    ->whereColumn('berita_fotos.berita_id', 'beritas.id')
                    ->whereColumn('berita_fotos.path_file', 'beritas.gambar');
            })
            ->select('id', 'gambar')
            ->get();

        foreach ($missingPhotoRows as $berita) {
            DB::table('berita_fotos')->insert([
                'berita_id' => $berita->id,
                'path_file' => $berita->gambar,
                'urutan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('berita_fotos');
    }
};
