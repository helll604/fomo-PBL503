<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Jangan tambahkan image lagi di sini!
            $table->json('agenda')->nullable();
            $table->json('speakers')->nullable();
            $table->json('requirements')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['agenda', 'speakers', 'requirements']);
        });
    }
};