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
        Schema::table('rumah', function (Blueprint $table) {
            $table->string('foto_tampak_depan')->nullable()->after('daya_listrik');
            $table->string('foto_tampak_samping')->nullable()->after('foto_tampak_depan');
            $table->string('foto_tampak_dalam')->nullable()->after('foto_tampak_samping');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rumah', function (Blueprint $table) {
            $table->dropColumn(['foto_tampak_depan', 'foto_tampak_samping', 'foto_tampak_dalam']);
        });
    }
};
