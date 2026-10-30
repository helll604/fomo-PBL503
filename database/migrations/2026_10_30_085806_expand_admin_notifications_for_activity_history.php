<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admin_notifications')) {
            return;
        }

        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->dropUnique(
                'admin_notifications_type_organizer_id_unique'
            );

            $table->unsignedBigInteger('user_id')
                ->nullable()
                ->after('organizer_id');

            $table->string('user_role', 30)
                ->nullable()
                ->after('user_id');

            $table->string('title')
                ->nullable()
                ->after('user_role');

            $table->text('message')
                ->nullable()
                ->after('title');

            $table->string('url', 500)
                ->nullable()
                ->after('message');

            $table->index(
                'user_id',
                'admin_notifications_user_id_index'
            );

            $table->index(
                'type',
                'admin_notifications_type_index'
            );
        });

        DB::table('admin_notifications')
            ->whereNull('user_id')
            ->update([
                'user_id' => DB::raw('organizer_id')
            ]);
    }

    public function down(): void
    {
        if (!Schema::hasTable('admin_notifications')) {
            return;
        }

        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->dropIndex(
                'admin_notifications_user_id_index'
            );

            $table->dropIndex(
                'admin_notifications_type_index'
            );

            $table->dropColumn([
                'user_id',
                'user_role',
                'title',
                'message',
                'url'
            ]);

            $table->unique([
                'type',
                'organizer_id'
            ]);
        });
    }
};