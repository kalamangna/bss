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
        Schema::create('rumah', function (Blueprint $table) {
            $table->id();
            $table->string('status_kepemilikan')->nullable();
            $table->string('kondisi_umum')->nullable();
            $table->string('jenis_lantai')->nullable();
            $table->string('jenis_dinding')->nullable();
            $table->string('jenis_atap')->nullable();
            $table->string('sumber_air')->nullable();
            $table->string('sumber_penerangan')->nullable();
            $table->string('daya_listrik')->nullable();
            $table->boolean('memiliki_toilet')->default(false);
            $table->boolean('memiliki_septic_tank')->default(false);
            $table->boolean('rawan_banjir')->default(false);
            $table->boolean('membutuhkan_perbaikan')->default(false);
            $table->text('bagian_perbaikan')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('lokasi_maps')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rumah');
    }
};
