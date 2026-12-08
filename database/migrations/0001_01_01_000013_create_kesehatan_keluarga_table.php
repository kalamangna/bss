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
        Schema::create('kesehatan_keluarga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_id')->unique()->constrained('keluarga')->restrictOnDelete();
            $table->boolean('ada_bayi_balita')->default(false);
            $table->boolean('terdata_posyandu')->default(false);
            $table->boolean('rutin_posyandu')->default(false);
            $table->boolean('ada_ibu_hamil')->default(false);
            $table->boolean('butuh_pendampingan')->default(false);
            $table->boolean('ada_lansia')->default(false);
            $table->text('kondisi_lansia')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kesehatan_keluarga');
    }
};
