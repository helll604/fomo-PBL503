<?php

namespace Tests\Feature;

use App\Mail\EventReminderMail;
use App\Mail\EventTicketMail;
use App\Models\Category;
use App\Models\Event;
use App\Models\Notification;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ParticipantSyncAndNotificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('notifications');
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

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('registration_id');
            $table->string('type');
            $table->string('channel', 20)->default('email');
            $table->string('status', 20)->default('queued');
            $table->dateTime('sent_at')->nullable();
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

    public function test_upcoming_events_tiket_saya_history_and_dual_notifications_sync(): void
    {
        Mail::fake();

        $organizer = User::create([
            'name' => 'Host Komunitas',
            'email' => 'host@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);

        $peserta = User::create([
            'name' => 'Dina Peserta',
            'email' => 'dina@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'peserta',
            'status' => 'aktif',
        ]);

        $cat = Category::create(['name' => 'Musik', 'slug' => 'musik']);

        $registeredFuture = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Konser Akustik Terdaftar',
            'description' => 'Acara musik.',
            'start_at' => now()->addDays(4)->startOfDay()->addHours(19),
            'end_at' => now()->addDays(4)->startOfDay()->addHours(22),
            'registration_deadline' => now()->addDays(3),
            'location_type' => 'offline',
            'location_detail' => 'Batam',
            'visibility' => 'publik',
            'share_slug' => 'konser-akustik-terdaftar',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 20,
            'remaining_quota' => 20,
            'status' => 'published',
        ]);
        $registeredFuture->categories()->attach($cat->id);

        $unregisteredFuture = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Event Tidak Didaftar',
            'description' => 'Acara lain.',
            'start_at' => now()->addDays(5)->startOfDay()->addHours(10),
            'end_at' => now()->addDays(5)->startOfDay()->addHours(12),
            'registration_deadline' => now()->addDays(4),
            'location_type' => 'offline',
            'location_detail' => 'Batam',
            'visibility' => 'publik',
            'share_slug' => 'event-tidak-didaftar',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 20,
            'remaining_quota' => 20,
            'status' => 'published',
        ]);
        $unregisteredFuture->categories()->attach($cat->id);

        $endedRegistered = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Event Sudah Berakhir',
            'description' => 'Sudah lewat.',
            'start_at' => now()->subDays(2),
            'end_at' => now()->subDays(2)->addHours(3),
            'registration_deadline' => now()->subDays(3),
            'location_type' => 'offline',
            'location_detail' => 'Batam',
            'visibility' => 'publik',
            'share_slug' => 'event-sudah-berakhir',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 20,
            'remaining_quota' => 19,
            'status' => 'published',
        ]);
        $endedRegistered->categories()->attach($cat->id);

        // Participant already registered for the ended event (still status 'terdaftar')
        Registration::create([
            'event_id' => $endedRegistered->id,
            'user_id' => $peserta->id,
            'registration_code' => 'FOMO-ENDED1',
            'status' => 'terdaftar',
            'registered_at' => now()->subDays(4),
        ]);

        $pesertaSession = [
            'user' => [
                'nama' => $peserta->name,
                'email' => $peserta->email,
                'role' => 'peserta',
            ],
        ];

        // 1. Register for future event -> sends E-Ticket email + website notification
        $this->actingAs($peserta)
            ->withSession($pesertaSession)
            ->post(route('event.daftar.proses', $registeredFuture->share_slug))
            ->assertRedirect(route('tiket.saya'));

        Mail::assertSent(EventTicketMail::class, fn ($mail) => $mail->hasTo('dina@example.com'));
        $this->assertDatabaseHas('notifications', [
            'user_id' => $peserta->id,
            'type' => 'konfirmasi',
            'channel' => 'app',
            'status' => 'queued',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $peserta->id,
            'type' => 'konfirmasi',
            'channel' => 'email',
            'status' => 'sent',
        ]);

        // 2. Event Mendatang Saya ONLY contains registeredFuture, not endedRegistered
        $homeRes = $this->actingAs($peserta)->withSession($pesertaSession)->get(route('home'));
        $homeRes->assertOk();
        $afterEventMendatang = explode('id="eventMendatang"', $homeRes->getContent())[1];
        $upcomingSection = explode('id="kegiatanPilihan"', $afterEventMendatang)[0];
        $this->assertStringContainsString('Konser Akustik Terdaftar', $upcomingSection);
        $this->assertStringNotContainsString('Event Tidak Didaftar', $upcomingSection);
        $this->assertStringNotContainsString('Event Sudah Berakhir', $upcomingSection);

        // 3. Tiket Saya puts ended event into Riwayat and future event into Akan Datang
        // Even if organizer already marked a future event ticket as 'hadir', it stays in Akan Datang until the event ends
        Registration::where('event_id', $registeredFuture->id)
            ->where('user_id', $peserta->id)
            ->update(['status' => 'hadir']);

        $tiketRes = $this->actingAs($peserta)->withSession($pesertaSession)->get(route('tiket.saya'));
        $tiketRes->assertOk();
        $tiketRes->assertViewHas('tiketAkanDatang', fn ($col) => $col->count() === 1 && $col->first()->event->id === $registeredFuture->id);
        $tiketRes->assertViewHas('tiketRiwayat', fn ($col) => $col->count() === 1 && $col->first()->event->id === $endedRegistered->id);

        // 4. Organizer triggers reminder -> sends EventReminderMail + website 'pengingat' notification
        $this->actingAs($organizer)
            ->postJson(route('penyelenggara.kegiatan.ingatkan', $registeredFuture->share_slug), [
                'pesan' => 'Harap hadir 15 menit lebih awal.',
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'sent_count' => 1]);

        Mail::assertSent(EventReminderMail::class, fn ($mail) => $mail->hasTo('dina@example.com'));
        $this->assertDatabaseHas('notifications', [
            'user_id' => $peserta->id,
            'type' => 'pengingat',
            'channel' => 'app',
            'status' => 'queued',
        ]);

        // Ended event cannot send reminders
        $this->actingAs($organizer)
            ->postJson(route('penyelenggara.kegiatan.ingatkan', $endedRegistered->share_slug))
            ->assertStatus(422);

        // 5. Participant Notifikasi page displays both notifications & marks read cleanly
        $notifRes = $this->actingAs($peserta)->withSession($pesertaSession)->get(route('notifikasi'));
        $notifRes->assertOk();
        $notifRes->assertSee('Konser Akustik Terdaftar');
        $notifRes->assertSee('2 notifikasi belum dibaca');

        $this->actingAs($peserta)->withSession($pesertaSession)->post(route('notifikasi.tandai-semua'))
            ->assertRedirect(route('notifikasi', ['filter' => 'semua']));

        $this->assertSame(
            0,
            Notification::where('user_id', $peserta->id)->where('channel', 'app')->where('status', 'queued')->count()
        );
    }
}
