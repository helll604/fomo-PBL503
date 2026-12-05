<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('events', 'registration_deadline')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dateTime('registration_deadline')->nullable()->after('end_at');
            });
        }

        if (DB::connection()->getDriverName() !== 'sqlite') {
            DB::statement("
                ALTER TABLE registrations
                MODIFY COLUMN status ENUM(
                    'menunggu_pembayaran',
                    'terdaftar',
                    'waitinglist',
                    'dibatalkan',
                    'hadir'
                ) NOT NULL DEFAULT 'terdaftar'
            ");
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            DB::statement("
                ALTER TABLE registrations
                MODIFY COLUMN status ENUM(
                    'menunggu_pembayaran',
                    'terdaftar',
                    'dibatalkan',
                    'hadir'
                ) NOT NULL
            ");
        }

        if (Schema::hasColumn('events', 'registration_deadline')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('registration_deadline');
            });
        }
    }
};
