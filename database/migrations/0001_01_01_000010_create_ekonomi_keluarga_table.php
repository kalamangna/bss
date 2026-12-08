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
        Schema::create('ekonomi_keluarga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_id')->unique()->constrained('keluarga')->restrictOnDelete();
            $table->decimal('penghasilan_keluarga', 15, 2)->nullable();
            $table->boolean('penghasilan_tetap')->default(false);
            $table->boolean('anggota_produktif_tidak_bekerja')->default(false);
            $table->boolean('memiliki_usaha')->default(false);
            $table->string('jenis_usaha')->nullable();
            $table->boolean('usaha_di_bongki')->default(false);
            $table->boolean('memiliki_aset')->default(false);
            $table->text('aset_produktif')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ekonomi_keluarga');
    }
};
