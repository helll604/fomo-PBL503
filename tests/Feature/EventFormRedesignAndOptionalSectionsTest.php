<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\OrganizerProfile;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventFormRedesignAndOptionalSectionsTest extends TestCase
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

    public function test_optional_sections_hide_when_empty_and_render_custom_labels_when_filled(): void
    {
        Storage::fake('public');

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
            'verification_status' => 'terverifikasi',
        ]);

        // 1. Create view shows redesigned required + optional sections
        $createView = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan-baru'));
        $createView->assertOk();
        $createView->assertSee('INFORMASI WAJIB (*)');
        $createView->assertSee('Detail Alamat / Patokan (Opsional)');
        $createView->assertSee('Detail Tambahan Acara');
        $createView->assertSee('Guest Star');

        $eventDate = now()->addDays(6)->format('Y-m-d');
        $deadlineDate = now()->addDays(4)->format('Y-m-d');

        // 2. Store event WITHOUT any optional sections (agenda, pembicara, perlengkapan omitted)
        $this->actingAs($organizer)->post(route('penyelenggara.kegiatan.simpan'), [
            'judul' => 'Festival Musik Malam',
            'deskripsi' => 'Festival komunitas musik.',
            'banner' => UploadedFile::fake()->image('banner.jpg'),
            'format_kegiatan' => 'offline',
            'lokasi' => 'Lapangan Engku Putri Batam',
            'detail_lokasi' => 'Panggung Utama Sisi Timur',
            'tanggal' => $eventDate,
            'waktu_mulai' => '18:00',
            'waktu_selesai' => '22:00',
            'tutup' => $deadlineDate,
            'visibilitas' => 'publik',
            'biaya' => 'gratis',
            'kuota' => 100,
            'kategori' => 'Seni & Musik',
        ])->assertRedirect(route('penyelenggara.kegiatan'));

        $event = Event::where('title', 'Festival Musik Malam')->firstOrFail();
        $this->assertSame('Lapangan Engku Putri Batam — Panggung Utama Sisi Timur', $event->location_detail);
        $this->assertSame([], $event->agenda);
        $this->assertSame([], $event->speakers);
        $this->assertSame([], $event->requirements);

        // Participant detail hides all 3 empty optional sections and displays Batas Pendaftaran + detail address
        $detailEmpty = $this->get(route('event.detail', $event->share_slug));
        $detailEmpty->assertOk();
        $detailEmpty->assertSee('Batas Pendaftaran');
        $detailEmpty->assertSee('Lapangan Engku Putri Batam — Panggung Utama Sisi Timur');
        $detailEmpty->assertDontSee('Rundown Acara');
        $detailEmpty->assertDontSee('Pembicara & Mentor');
        $detailEmpty->assertDontSee('Hal yang Perlu Disiapkan');
        $detailEmpty->assertDontSee('Konfirmasi E-Tiket');

        // 3. Edit event with custom section title "Guest Star" and per-item role "Guest Star"
        $editView = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan.edit', $event->share_slug));
        $editView->assertOk();
        $editView->assertSee('Lapangan Engku Putri Batam');
        $editView->assertSee('Panggung Utama Sisi Timur');

        $this->actingAs($organizer)->put(route('penyelenggara.kegiatan.update', $event->share_slug), [
            'judul' => 'Festival Musik Malam',
            'deskripsi' => 'Festival komunitas musik.',
            'format_kegiatan' => 'offline',
            'lokasi' => 'Lapangan Engku Putri Batam',
            'detail_lokasi' => 'Panggung Utama Sisi Timur',
            'tanggal' => $eventDate,
            'waktu_mulai' => '18:00',
            'waktu_selesai' => '22:00',
            'tutup' => $deadlineDate,
            'visibilitas' => 'publik',
            'biaya' => 'gratis',
            'kuota' => 100,
            'kategori' => 'Seni & Musik',
            'judul_pembicara' => 'Guest Star',
            'pembicara' => [
                [
                    'peran' => 'Guest Star',
                    'nama' => 'Band Senja',
                    'jabatan' => 'Indie Pop Batam',
                    'bio' => 'Penampil utama.',
                ],
            ],
        ])->assertRedirect(route('penyelenggara.kegiatan'));

        $detailWithGuestStar = $this->get(route('event.detail', $event->share_slug));
        $detailWithGuestStar->assertOk();
        $detailWithGuestStar->assertSee('Guest Star');
        $detailWithGuestStar->assertSee('Band Senja');
        $detailWithGuestStar->assertDontSee('Pembicara & Mentor');
        $detailWithGuestStar->assertDontSee('Rundown Acara');
        $detailWithGuestStar->assertDontSee('Hal yang Perlu Disiapkan');
    }
}
