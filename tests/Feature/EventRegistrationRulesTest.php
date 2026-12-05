<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\OrganizerProfile;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventRegistrationRulesTest extends TestCase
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
        Schema::dropIfExists('organizer_profiles');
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

        Schema::create('organizer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('organization_name')->nullable();
            $table->string('pic_name')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('address')->nullable();
            $table->string('bank_type')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('account_name')->nullable();
            $table->string('verification_status')->default('terverifikasi');
            $table->timestamp('verified_at')->nullable();
            $table->text('bio')->nullable();
            $table->string('instagram')->nullable();
            $table->string('website')->nullable();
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
            $table->json('section_labels')->nullable();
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
            $table->timestamp('expires_at')->nullable();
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

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('registration_id')->nullable();
            $table->string('type')->nullable();
            $table->string('channel')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    private function createOrganizer(): User
    {
        $organizer = User::create([
            'name' => 'Host Kreatif',
            'email' => 'host@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);

        OrganizerProfile::create([
            'user_id' => $organizer->id,
            'organization_name' => 'Komunitas Kreatif',
            'pic_name' => 'Sinta',
            'whatsapp' => '081234567890',
            'address' => 'Batam',
            'bank_type' => 'BCA',
            'bank_account' => '1234567890',
            'account_name' => 'Sinta',
            'verification_status' => 'terverifikasi',
        ]);

        return $organizer;
    }

    private function createPeserta(string $email = 'peserta@example.com', string $name = 'Peserta Satu'): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('Password123!'),
            'role' => 'peserta',
            'status' => 'aktif',
        ]);
    }

    public function test_organizer_can_create_and_edit_event_with_synced_deadline_agenda_and_requirements(): void
    {
        Storage::fake('public');
        $organizer = $this->createOrganizer();

        $eventDate = now()->addDays(7)->format('Y-m-d');
        $deadlineDate = now()->addDays(5)->format('Y-m-d');

        // Reject deadline after event date
        $invalid = $this->actingAs($organizer)->post(route('penyelenggara.kegiatan.simpan'), [
            'judul' => 'Workshop Laravel',
            'deskripsi' => 'Belajar Laravel.',
            'banner' => UploadedFile::fake()->image('banner.jpg', 1200, 675),
            'format_kegiatan' => 'offline',
            'lokasi' => 'Batam',
            'tanggal' => $eventDate,
            'waktu_mulai' => '09:00',
            'waktu_selesai' => '12:00',
            'tutup' => now()->addDays(8)->format('Y-m-d'),
            'visibilitas' => 'publik',
            'biaya' => 'gratis',
            'kuota' => 25,
            'kategori' => 'Teknologi & Teknik',
        ]);
        $invalid->assertSessionHasErrors('tutup');

        // Valid create
        $create = $this->actingAs($organizer)->post(route('penyelenggara.kegiatan.simpan'), [
            'judul' => 'Workshop Laravel',
            'deskripsi' => 'Belajar Laravel.',
            'banner' => UploadedFile::fake()->image('banner.jpg', 1200, 675),
            'format_kegiatan' => 'offline',
            'lokasi' => 'Batam Center',
            'tanggal' => $eventDate,
            'waktu_mulai' => '09:00',
            'waktu_selesai' => '12:00',
            'tutup' => $deadlineDate,
            'visibilitas' => 'publik',
            'biaya' => 'gratis',
            'kuota' => 25,
            'kategori' => 'Teknologi & Teknik',
            'agenda' => [[
                'waktu' => '09:00 - 10:00',
                'judul' => 'Pembukaan',
                'deskripsi' => 'Pengenalan materi',
            ]],
            'perlengkapan' => [[
                'nama' => 'Laptop',
                'ket' => 'Minimal RAM 8GB',
            ]],
        ]);
        $create->assertRedirect(route('penyelenggara.kegiatan'));

        $event = Event::firstOrFail();
        $this->assertSame($deadlineDate, $event->registration_deadline->format('Y-m-d'));
        $this->assertSame('09:00 - 10:00', $event->agenda[0]['jam']);
        $this->assertSame('Laptop', $event->requirements[0]['nama']);

        // Edit page shows synced deadline, agenda, and perlengkapan
        $editPage = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan.edit', $event->share_slug));
        $editPage->assertOk();
        $editPage->assertSee('name="tutup"', false);
        $editPage->assertSee($deadlineDate, false);
        $editPage->assertSee('09:00 - 10:00', false);
        $editPage->assertSee('Laptop', false);

        // Update deadline & perlengkapan
        $newDeadline = now()->addDays(6)->format('Y-m-d');
        $update = $this->actingAs($organizer)->put(route('penyelenggara.kegiatan.update', $event->share_slug), [
            'judul' => 'Workshop Laravel Lanjutan',
            'deskripsi' => 'Belajar Laravel mendalam.',
            'format_kegiatan' => 'online',
            'lokasi' => 'https://meet.example.com/abc',
            'tanggal' => $eventDate,
            'waktu_mulai' => '09:00',
            'waktu_selesai' => '12:00',
            'tutup' => $newDeadline,
            'visibilitas' => 'publik',
            'biaya' => 'gratis',
            'kuota' => 25,
            'kategori' => 'Teknologi & Teknik',
            'agenda' => [[
                'jam' => '09:00 - 11:00',
                'judul' => 'Praktek',
                'deskripsi' => 'Live coding',
            ]],
            'perlengkapan' => [[
                'nama' => 'Code Editor',
                'ket' => 'VS Code terbaru',
            ]],
        ]);
        $update->assertRedirect(route('penyelenggara.kegiatan'));

        $event->refresh();
        $this->assertSame($newDeadline, $event->registration_deadline->format('Y-m-d'));
        $this->assertSame('09:00 - 11:00', $event->agenda[0]['waktu']);
        $this->assertSame('Code Editor', $event->requirements[0]['nama']);
    }

    public function test_participant_cannot_register_after_registration_deadline(): void
    {
        $organizer = $this->createOrganizer();
        $peserta = $this->createPeserta();
        $category = Category::create(['name' => 'Umum', 'slug' => 'umum']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Seminar Karir',
            'description' => 'Persiapan karir.',
            'start_at' => now()->addDays(5),
            'end_at' => now()->addDays(5)->addHours(2),
            'registration_deadline' => now()->subHour(),
            'location_type' => 'offline',
            'location_detail' => 'Aula Utama',
            'visibility' => 'publik',
            'share_slug' => 'seminar-karir-1',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 20,
            'remaining_quota' => 20,
            'status' => 'published',
        ]);
        $event->categories()->attach($category->id);

        $session = ['user' => ['id' => $peserta->id, 'nama' => $peserta->name, 'email' => $peserta->email, 'role' => 'peserta']];

        $this->actingAs($peserta)->withSession($session)
            ->get(route('event.detail', $event->share_slug))
            ->assertOk()
            ->assertSee('Pendaftaran Ditutup');

        $this->actingAs($peserta)->withSession($session)
            ->get(route('event.daftar', $event->share_slug))
            ->assertRedirect(route('event.detail', $event->share_slug))
            ->assertSessionHas('error');

        $this->actingAs($peserta)->withSession($session)
            ->post(route('event.daftar.proses', $event->share_slug))
            ->assertRedirect(route('event.detail', $event->share_slug))
            ->assertSessionHas('error');

        $this->assertSame(0, Registration::count());
    }

    public function test_full_quota_shows_kuota_penuh_and_allows_waitinglist_registration(): void
    {
        $organizer = $this->createOrganizer();
        $p1 = $this->createPeserta('p1@example.com', 'Peserta 1');
        $p2 = $this->createPeserta('p2@example.com', 'Peserta 2');
        $category = Category::create(['name' => 'Kreatif', 'slug' => 'kreatif']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Kelas Fotografi',
            'description' => 'Belajar foto.',
            'start_at' => now()->addDays(5),
            'end_at' => now()->addDays(5)->addHours(2),
            'registration_deadline' => now()->addDays(3),
            'location_type' => 'offline',
            'location_detail' => 'Studio Batam',
            'visibility' => 'publik',
            'share_slug' => 'kelas-fotografi-1',
            'ticket_type' => 'berbayar',
            'price' => 50000,
            'quota' => 1,
            'remaining_quota' => 0,
            'is_sold_out' => true,
            'status' => 'published',
        ]);
        $event->categories()->attach($category->id);

        Registration::create([
            'event_id' => $event->id,
            'user_id' => $p1->id,
            'registration_code' => 'FOMO-REG001',
            'status' => 'terdaftar',
            'registered_at' => now(),
        ]);

        $session = ['user' => ['id' => $p2->id, 'nama' => $p2->name, 'email' => $p2->email, 'role' => 'peserta']];

        $this->actingAs($p2)->withSession($session)
            ->get(route('event.detail', $event->share_slug))
            ->assertOk()
            ->assertSee('Kuota Penuh')
            ->assertSee('Daftar Waiting List');

        $this->actingAs($p2)->withSession($session)
            ->get(route('event.daftar', $event->share_slug))
            ->assertOk()
            ->assertSee('Daftar Waiting List');

        $this->actingAs($p2)->withSession($session)
            ->post(route('event.daftar.proses', $event->share_slug))
            ->assertRedirect(route('tiket.saya'))
            ->assertSessionHas('sukses');

        $wlReg = Registration::where('user_id', $p2->id)->firstOrFail();
        $this->assertSame('waitinglist', $wlReg->status);

        $this->actingAs($p2)->withSession($session)
            ->get(route('tiket.saya'))
            ->assertOk()
            ->assertSee('Waiting List')
            ->assertSee($wlReg->registration_code);

        $this->actingAs($organizer)
            ->get(route('penyelenggara.kegiatan.peserta', $event->share_slug))
            ->assertOk()
            ->assertSee('Waiting List');
    }

    public function test_event_reaching_scheduled_date_auto_moves_to_selesai_and_marks_event_berakhir(): void
    {
        $organizer = $this->createOrganizer();
        $peserta = $this->createPeserta();
        $category = Category::create(['name' => 'Olahraga', 'slug' => 'olahraga']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Moyudan Run 2026',
            'description' => 'Lari pagi.',
            'start_at' => now()->startOfDay()->addHours(18), // today -> already entered scheduled date
            'end_at' => now()->startOfDay()->addHours(21),
            'registration_deadline' => now()->subDay(),
            'location_type' => 'offline',
            'location_detail' => 'Sleman',
            'visibility' => 'publik',
            'share_slug' => 'moyudan-run-2026',
            'ticket_type' => 'berbayar',
            'price' => 130000,
            'quota' => 100,
            'remaining_quota' => 100,
            'status' => 'published',
        ]);
        $event->categories()->attach($category->id);

        // Organizer visits Kegiatan Saya -> auto moves to 'selesai'
        $orgPage = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan'));
        $orgPage->assertOk();
        $this->assertSame('selesai', $event->fresh()->status);

        // Participant sees 'Event Berakhir' on Jelajah and Detail, and cannot register
        $this->get(route('jelajah'))->assertOk()->assertSee('Event Berakhir');
        $this->get(route('event.detail', $event->share_slug))->assertOk()->assertSee('Event Berakhir');

        $session = ['user' => ['id' => $peserta->id, 'nama' => $peserta->name, 'email' => $peserta->email, 'role' => 'peserta']];
        $this->actingAs($peserta)->withSession($session)
            ->post(route('event.daftar.proses', $event->share_slug))
            ->assertRedirect(route('event.detail', $event->share_slug))
            ->assertSessionHas('error');
    }
}
