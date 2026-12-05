<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LandingBannerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('web_notifications');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('event_categories');
        Schema::dropIfExists('events');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->string('role', 30)->default('peserta');
            $table->string('status', 30)->default('aktif');
            $table->string('google_id')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('address', 100)->nullable();
            $table->string('avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->dateTime('registration_deadline')->nullable();
            $table->string('location_type')->default('offline');
            $table->string('location_detail')->nullable();
            $table->string('visibility')->default('publik');
            $table->string('share_slug')->unique();
            $table->string('ticket_type')->default('gratis');
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('quota')->default(50);
            $table->integer('remaining_quota')->default(50);
            $table->string('status')->default('published');
            $table->boolean('is_sold_out')->default(false);
            $table->json('agenda')->nullable();
            $table->json('speakers')->nullable();
            $table->json('requirements')->nullable();
            $table->timestamps();
        });

        Schema::create('event_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id');
            $table->foreignId('category_id');
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id');
            $table->foreignId('user_id');
            $table->string('registration_code')->unique();
            $table->string('status')->default('terdaftar');
            $table->timestamp('registered_at')->nullable();
            $table->timestamp('attended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('web_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('title')->nullable();
            $table->text('message')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function test_guest_and_participant_landing_pages_use_custom_code_banner(): void
    {
        $guestRes = $this->get(route('home'));
        $guestRes->assertOk();
        $guestRes->assertSee('id="fomoCarousel"', false);
        $guestRes->assertSee('id="bannerTrack"', false);
        $guestRes->assertSee('banner-dot', false);
        $guestRes->assertSee('Jangan cuma *nonton* story.');
        $guestRes->assertSee('Solusi Event Kamu');
        $guestRes->assertSee('Follow @fomo.event_');
        $guestRes->assertDontSee('images/benners/');
        $guestRes->assertSee('ig-follow-pill', false);

        $peserta = User::create([
            'name' => 'Rani Peserta',
            'email' => 'rani@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'peserta',
            'status' => 'aktif',
        ]);

        $pesertaRes = $this->actingAs($peserta)->get(route('home'));
        $pesertaRes->assertOk();
        $pesertaRes->assertSee('Halo, Rani Peserta!');
        $pesertaRes->assertSee('id="fomoCarousel"', false);
        $pesertaRes->assertSee('id="bannerTrack"', false);
        $pesertaRes->assertSee('banner-dot', false);
        $pesertaRes->assertSee('Jangan cuma *nonton* story.');
        $pesertaRes->assertSee('Solusi Event Kamu');
        $pesertaRes->assertSee('Follow @fomo.event_');
        $pesertaRes->assertDontSee('images/benners/');
        $pesertaRes->assertSee('ig-follow-pill', false);
    }
}
