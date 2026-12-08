<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_layanan', function (Blueprint $table): void {
            $table->foreignId('penandatangan_id')
                ->nullable()
                ->after('status')
                ->constrained('aparatur')
                ->nullOnDelete();
            $table->text('catatan_internal')->nullable()->after('penandatangan_id');
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_layanan', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('penandatangan_id');
            $table->dropColumn('catatan_internal');
        });
    }
};
