<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('registration_id');

            $table->enum('type', [
                'konfirmasi',
                'kode',
                'pengingat'
            ]);

            $table->string('channel', 20)->default('email');

            $table->enum('status', [
                'queued',
                'sent',
                'failed'
            ])->default('queued');

            $table->dateTime('sent_at')->nullable();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('registration_id')
                ->references('id')
                ->on('registrations')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
