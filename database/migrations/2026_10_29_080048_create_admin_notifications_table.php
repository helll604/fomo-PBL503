<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /* Tabel notifikasi untuk admin: satu baris per pengajuan penyelenggara baru */
    public function up(): void
    {
        if (Schema::hasTable('admin_notifications')) {
            return;
        }

        Schema::create('admin_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40)->default('pengajuan_host');
            $table->unsignedBigInteger('organizer_id');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->unique(['type', 'organizer_id']);
            $table->index('read_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');
    }
};