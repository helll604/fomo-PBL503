<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        \Illuminate\Support\Facades\DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM(
                'peserta',
                'penyelenggara',
                'admin'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
    }
};
