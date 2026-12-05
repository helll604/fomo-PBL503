<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\OrganizerProfile;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AttendanceRecapTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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
    }

    private function createOrganizer(string $email = 'host@example.com'): User
    {
        $organizer = User::create([
            'name' => 'Host Komunitas',
            'email' => $email,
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

    public function test_rekap_absensi_page_json_and_csv_sync_with_attendance_and_waitinglist(): void
    {
        $organizer = $this->createOrganizer();
        $otherHost = $this->createOrganizer('other@example.com');
        $cat = Category::create(['name' => 'Teknologi', 'slug' => 'teknologi']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Konferensi Developer',
            'description' => 'Acara developer.',
            'start_at' => now()->startOfDay()->addHours(9),
            'end_at' => now()->startOfDay()->addHours(17),
            'registration_deadline' => now()->subDay(),
            'location_type' => 'offline',
            'location_detail' => 'Batam Center',
            'visibility' => 'publik',
            'share_slug' => 'konferensi-dev-1',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 2,
            'remaining_quota' => 0,
            'status' => 'published',
        ]);
        $event->categories()->attach($cat->id);

        $p1 = User::create(['name' => 'Andi', 'email' => 'andi@example.com', 'password' => Hash::make('Password123!'), 'role' => 'peserta', 'status' => 'aktif']);
        $p2 = User::create(['name' => 'Budi', 'email' => 'budi@example.com', 'password' => Hash::make('Password123!'), 'role' => 'peserta', 'status' => 'aktif']);
        $p3 = User::create(['name' => 'Citra', 'email' => 'citra@example.com', 'password' => Hash::make('Password123!'), 'role' => 'peserta', 'status' => 'aktif']);

        $reg1 = Registration::create(['event_id' => $event->id, 'user_id' => $p1->id, 'registration_code' => 'FOMO-001', 'status' => 'hadir', 'registered_at' => now()->subDays(2), 'attended_at' => now()]);
        $reg2 = Registration::create(['event_id' => $event->id, 'user_id' => $p2->id, 'registration_code' => 'FOMO-002', 'status' => 'terdaftar', 'registered_at' => now()->subDays(2)]);
        $reg3 = Registration::create(['event_id' => $event->id, 'user_id' => $p3->id, 'registration_code' => 'WL-003', 'status' => 'waitinglist', 'registered_at' => now()->subDay()]);

        // Kegiatan Saya links directly to unified Kelola Peserta page
        $kegiatanSaya = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan'));
        $kegiatanSaya->assertOk();
        $kegiatanSaya->assertSee(route('penyelenggara.kegiatan.peserta', $event->share_slug), false);

        // Another organizer cannot access
        $this->actingAs($otherHost)->get(route('penyelenggara.kegiatan.rekap', $event->share_slug))->assertNotFound();
        $this->actingAs($otherHost)->get(route('penyelenggara.kegiatan.peserta', $event->share_slug))->assertNotFound();

        // Legacy rekap route redirects browser requests to unified Kelola Peserta URL
        $this->actingAs($organizer)->get(route('penyelenggara.kegiatan.rekap', $event->share_slug))
            ->assertRedirect(route('penyelenggara.kegiatan.peserta', $event->share_slug));

        // Unified Kelola Peserta page displays Selesai mode for today's/ended event
        $pesertaSelesaiPage = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan.peserta', $event->share_slug));
        $pesertaSelesaiPage->assertOk();
        $pesertaSelesaiPage->assertSee('Konferensi Developer');
        $pesertaSelesaiPage->assertSee('Kelola Peserta');
        $pesertaSelesaiPage->assertSee('Rekap Presensi');
        $pesertaSelesaiPage->assertSee('Kegiatan Selesai');
        $pesertaSelesaiPage->assertSee('Presensi Ditutup');
        $pesertaSelesaiPage->assertSee('Unduh Rekap CSV');
        $pesertaSelesaiPage->assertSee('Antrean kuota penuh');
        $pesertaSelesaiPage->assertSee('Andi');
        $pesertaSelesaiPage->assertSee('Budi');
        $pesertaSelesaiPage->assertSee('Citra');
        $pesertaSelesaiPage->assertSee('Waiting List');
        $pesertaSelesaiPage->assertDontSee('Absenkan');
        $pesertaSelesaiPage->assertDontSee('Tandai Hadir');

        // JSON sync endpoint returns accurate counts
        $this->actingAs($organizer)->getJson(route('penyelenggara.kegiatan.rekap', $event->share_slug) . '?format=json')
            ->assertOk()
            ->assertJsonPath('ringkasan.total_terdaftar', 2)
            ->assertJsonPath('ringkasan.hadir', 1)
            ->assertJsonPath('ringkasan.tidak_hadir', 1)
            ->assertJsonPath('ringkasan.waitinglist', 1)
            ->assertJsonPath('ringkasan.persen_hadir', 50);

        // Waiting list participant cannot be marked hadir
        $this->actingAs($organizer)->postJson(route('penyelenggara.kegiatan.absen', $reg3->id))
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        // Mark Budi hadir -> updates summary to 2/2 (100%)
        $this->actingAs($organizer)->postJson(route('penyelenggara.kegiatan.absen', $reg2->id))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->actingAs($organizer)->getJson(route('penyelenggara.kegiatan.rekap', $event->share_slug) . '?format=json')
            ->assertOk()
            ->assertJsonPath('ringkasan.hadir', 2)
            ->assertJsonPath('ringkasan.tidak_hadir', 0)
            ->assertJsonPath('ringkasan.persen_hadir', 100);

        // Cancel Andi hadir -> back to 1/2 (50%)
        $this->actingAs($organizer)->postJson(route('penyelenggara.kegiatan.batal-absen', $reg1->id))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->actingAs($organizer)->getJson(route('penyelenggara.kegiatan.peserta', $event->share_slug) . '?format=json')
            ->assertOk()
            ->assertJsonPath('ringkasan.hadir', 1)
            ->assertJsonPath('ringkasan.tidak_hadir', 1);

        // Dashboard shows real checkin count
        $this->actingAs($organizer)->get(route('penyelenggara.dashboard'))
            ->assertOk()
            ->assertSee('Konferensi Developer')
            ->assertSee('50%');

        // CSV export streams real attendance statuses
        $csvResponse = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan.rekap.ekspor', $event->share_slug));
        $csvResponse->assertOk();
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('FOMO-001', $csvContent);
        $this->assertStringContainsString('Tidak Hadir', $csvContent);
        $this->assertStringContainsString('Hadir', $csvContent);
        $this->assertStringContainsString('Waiting List', $csvContent);

        // Active future event adapts the same view to operational mode
        $futureEvent = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Workshop Laravel Mendatang',
            'description' => 'Acara mendatang.',
            'start_at' => now()->addDays(2)->startOfDay()->addHours(9),
            'end_at' => now()->addDays(2)->startOfDay()->addHours(17),
            'registration_deadline' => now()->addDay(),
            'location_type' => 'offline',
            'location_detail' => 'Batam Center',
            'visibility' => 'publik',
            'share_slug' => 'workshop-laravel-future',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 20,
            'remaining_quota' => 19,
            'status' => 'published',
        ]);
        Registration::create([
            'event_id' => $futureEvent->id,
            'user_id' => $p2->id,
            'registration_code' => 'FOMO-099',
            'status' => 'terdaftar',
            'registered_at' => now(),
        ]);

        $activePage = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan.peserta', $futureEvent->share_slug));
        $activePage->assertOk();
        $activePage->assertSee('Workshop Laravel Mendatang');
        $activePage->assertSee('Kelola Peserta');
        $activePage->assertSee('Rekap Presensi');
        $activePage->assertSee('Kegiatan Aktif');
        $activePage->assertSee('Unduh Rekap CSV');
        $activePage->assertSee('Absenkan');
        $activePage->assertSee('Tandai Hadir');
        $activePage->assertSee('Alur Mulai:');
        $activePage->assertDontSee('Kegiatan Selesai');
        $activePage->assertDontSee('Presensi Ditutup');
    }
}
