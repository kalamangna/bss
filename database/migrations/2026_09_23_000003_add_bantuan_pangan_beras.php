<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('jenis_bantuan')->updateOrInsert(
            ['nama_bantuan' => 'Bantuan Pangan Beras'],
            [
                'sumber_bantuan' => 'Pemerintah',
                'status_aktif' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ],
        );
    }

    public function down(): void
    {
        DB::table('jenis_bantuan')->where('nama_bantuan', 'Bantuan Pangan Beras')->delete();
    }
};