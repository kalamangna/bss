<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table): void {
            $table->id(); $table->string('key')->unique(); $table->text('value')->nullable(); $table->timestamps();
        });
        Schema::create('system_notifications', function (Blueprint $table): void {
            $table->id(); $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); $table->string('title'); $table->text('message'); $table->timestamp('read_at')->nullable(); $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('system_notifications'); Schema::dropIfExists('settings'); }
};