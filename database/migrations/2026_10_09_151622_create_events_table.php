<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organizer_id');
            $table->string('title', 200);
            $table->text('description');
            $table->dateTime('start_at');
            $table->dateTime('end_at');

            $table->enum('location_type', [
                'online',
                'offline',
            ]);

            $table->string('location_detail', 255);

            $table->enum('visibility', [
                'publik', 
                'privat',
            ])->default('publik');

            $table->string('share_slug', 100)->nullable()->unique();

            $table->enum('ticket_type', [
                'gratis',
                'berbayar',
            ]);

            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedBigInteger('quota');
            $table->unsignedBigInteger('remaining_quota');

            $table->enum('status', [
                'draft',
                'published',
                'selesai',
                'dibatalkan',
            ])->default('draft');

            $table->boolean('is_sold_out')->default(false);

            $table->timestamps();

           $table->foreign('organizer_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->index(
                ['status', 'visibility', 'start_at'],
                'idx_events_listing'
            );

            $table->index('organizer_id', 'idx_events_organizer');
        });

        if (DB::connection()->getDriverName() !== 'sqlite') {
            DB::statement("
                ALTER TABLE events
                ADD CONSTRAINT chk_events_end_after_start
                CHECK (end_at > start_at)
            ");

            DB::statement("
                ALTER TABLE events
                ADD CONSTRAINT chk_events_remaining_quota
                CHECK (remaining_quota <= quota)
            ");

            DB::statement("
                ALTER TABLE events
                ADD CONSTRAINT chk_events_ticket_price
                CHECK (
                    (ticket_type = 'gratis' AND price = 0)
                    OR
                    (ticket_type = 'berbayar' AND price > 0)
                )
            ");
         }
    }
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
