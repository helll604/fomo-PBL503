<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('user_id');
            $table->string('registration_code', 20)->unique();

            $table->enum('status', [
                'menunggu_pembayaran',
                'terdaftar',
                'dibatalkan',
                'hadir',
            ]);

            $table->timestamp('registered_at')->useCurrent();
            $table->dateTime('expires_at')->nullable();
            $table->dateTime('attended_at')->nullable();

            $table->unique(
                ['event_id', 'user_id'],
                'uq_registrations_event_user'
            );

            $table->index(
                ['status', 'expires_at'],
                'idx_registrations_status_expires'
            );

            $table->index('user_id', 'idx_registrations_user');

            $table->foreign('event_id')
                ->references('id')
                ->on('events')
                ->restrictOnDelete();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
