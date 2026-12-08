<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_desil_dtsn', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('nilai')->unique();
            $table->string('nama');
            $table->text('keterangan')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });

        DB::table('master_desil_dtsn')->insert(collect(range(1, 10))->map(fn (int $nilai) => [
            'nilai' => $nilai,
            'nama' => 'Desil '.$nilai,
            'keterangan' => null,
            'status_aktif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ])->all());

        Schema::create('keluarga_desil_dtsn', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_id')->constrained('keluarga')->restrictOnDelete();
            $table->foreignId('master_desil_dtsn_id')->constrained('master_desil_dtsn')->restrictOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->unsignedTinyInteger('triwulan');
            $table->string('sumber_data')->default('SIKS-NG');
            $table->date('tanggal_ditetapkan')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('ditetapkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['keluarga_id', 'tahun', 'triwulan']);
            $table->index(['tahun', 'triwulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keluarga_desil_dtsn');
        Schema::dropIfExists('master_desil_dtsn');
    }
};