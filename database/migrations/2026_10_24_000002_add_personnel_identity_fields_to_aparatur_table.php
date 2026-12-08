<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aparatur', function (Blueprint $table): void {
            $table->string('tempat_lahir', 100)->nullable()->after('nip');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('agama', 50)->nullable()->after('tanggal_lahir');
            $table->string('pendidikan_terakhir', 100)->nullable()->after('agama');
            $table->string('pangkat_golongan', 100)->nullable()->after('pendidikan_terakhir');
            $table->string('nomor_sk_pengangkatan')->nullable()->after('pangkat_golongan');
            $table->string('nomor_sk_pemberhentian')->nullable()->after('nomor_sk_pengangkatan');
        });
    }

    public function down(): void
    {
        Schema::table('aparatur', function (Blueprint $table): void {
            $table->dropColumn([
                'tempat_lahir',
                'tanggal_lahir',
                'agama',
                'pendidikan_terakhir',
                'pangkat_golongan',
                'nomor_sk_pengangkatan',
                'nomor_sk_pemberhentian',
            ]);
        });
    }
};
