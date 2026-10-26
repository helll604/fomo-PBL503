<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /* Tambah kolom domisili, kontak, dan alasan pemblokiran di tabel users */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'domisili')) {
                $table->string('address', 100)->nullable();
            }
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable();
            }
            if (!Schema::hasColumn('users', 'block_reason')) {
                $table->string('block_reason', 100)->nullable();
            }
            if (!Schema::hasColumn('users', 'block_note')) {
                $table->text('block_note')->nullable();
            }
            if (!Schema::hasColumn('users', 'blocked_at')) {
                $table->timestamp('blocked_at')->nullable();
            }
        });
    }

    /* Batalkan perubahan di atas */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['address', 'phone', 'block_reason', 'block_note', 'blocked_at'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};