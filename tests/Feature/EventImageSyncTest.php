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

class EventImageSyncTest extends TestCase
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

    public function test_event_and_speaker_image_urls_resolve_consistently_across_formats(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('events/banner.jpg', 'img');
        Storage::disk('public')->put('pembicara/speaker.jpg', 'spk');

        $uploadedEvent = new Event(['image' => 'events/banner.jpg']);
        $this->assertSame(asset('storage/events/banner.jpg'), $uploadedEvent->gambar_url);

        $bareStorageEvent = new Event(['image' => 'banner.jpg']);
        $this->assertSame(asset('storage/events/banner.jpg'), $bareStorageEvent->gambar_url);

        $publicAssetEvent = new Event(['image' => 'sesi-desain-kopi.png']);
        $this->assertSame(asset('images/events/sesi-desain-kopi.png'), $publicAssetEvent->gambar_url);

        $externalEvent = new Event(['image' => 'https://cdn.example.com/poster.jpg']);
        $this->assertSame('https://cdn.example.com/poster.jpg', $externalEvent->gambar_url);

        $emptyEvent = new Event(['image' => null]);
        $this->assertNull($emptyEvent->gambar_url);

        $this->assertSame(
            asset('storage/pembicara/speaker.jpg'),
            Event::resolveSpeakerPhotoUrl('pembicara/speaker.jpg')
        );
        $this->assertSame(
            asset('storage/pembicara/speaker.jpg'),
            Event::resolveSpeakerPhotoUrl('speaker.jpg')
        );
    }

    public function test_uploaded_event_and_organizer_images_sync_across_all_role_pages(): void
    {
        Storage::fake('public');

        $bannerPath = UploadedFile::fake()->image('banner.png', 1200, 675)->store('events', 'public');
        $speakerPath = UploadedFile::fake()->image('speaker.jpg', 400, 400)->store('pembicara', 'public');
        $orgAvatarPath = UploadedFile::fake()->image('org.png', 400, 400)->store('avatars', 'public');

        $organizer = User::create([
            'name' => 'Komunitas Kreatif',
            'email' => 'host@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
            'avatar' => $orgAvatarPath,
        ]);

        OrganizerProfile::create([
            'user_id' => $organizer->id,
            'organization_name' => 'Komunitas Kreatif Batam',
            'pic_name' => 'Rina',
            'whatsapp' => '081234567890',
            'address' => 'Batam',
            'bank_type' => 'BCA',
            'bank_account' => '1234567890',
            'account_name' => 'Rina',
            'verification_status' => 'terverifikasi',
        ]);

        $peserta = User::create([
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'peserta',
            'status' => 'aktif',
        ]);

        $admin = User::create([
            'name' => 'Admin FOMO',
            'email' => 'admin@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $category = Category::create(['name' => 'Kreatif', 'slug' => 'kreatif']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Workshop UI Design',
            'description' => 'Belajar desain antarmuka.',
            'image' => $bannerPath,
            'start_at' => now()->addDays(2),
            'end_at' => now()->addDays(2)->addHours(3),
            'location_type' => 'offline',
            'location_detail' => 'Batam Center',
            'visibility' => 'publik',
            'share_slug' => 'workshop-ui-design-abc123',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 50,
            'remaining_quota' => 49,
            'status' => 'published',
            'speakers' => [[
                'nama' => 'Dian Pratama',
                'jabatan' => 'Lead Designer',
                'bio' => 'Praktisi UI/UX',
                'foto' => $speakerPath,
            ]],
        ]);
        $event->categories()->attach($category->id);

        $reg = Registration::create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
            'registration_code' => 'FOMO-TEST01',
            'status' => 'terdaftar',
            'registered_at' => now(),
        ]);

        $expectedBannerUrl = asset('storage/' . $bannerPath);
        $expectedSpeakerUrl = asset('storage/' . $speakerPath);
        $expectedOrgAvatarUrl = asset('storage/' . $orgAvatarPath);

        // 1. Guest landing & jelajah & detail
        $this->get(route('home'))->assertOk()->assertSee($expectedBannerUrl, false);
        $this->get(route('jelajah'))->assertOk()->assertSee($expectedBannerUrl, false);
        $this->get(route('event.detail', $event->share_slug))
            ->assertOk()
            ->assertSee($expectedBannerUrl, false)
            ->assertSee($expectedSpeakerUrl, false)
            ->assertSee($expectedOrgAvatarUrl, false);

        // 2. Peserta landing, konfirmasi, tiket saya, detail tiket
        $pesertaSession = [
            'user' => [
                'id' => $peserta->id,
                'nama' => $peserta->name,
                'email' => $peserta->email,
                'role' => 'peserta',
            ],
        ];
        $this->actingAs($peserta)->withSession($pesertaSession)->get(route('home'))
            ->assertOk()->assertSee($expectedBannerUrl, false);
        $this->actingAs($peserta)->withSession($pesertaSession)->get(route('event.daftar', $event->share_slug))
            ->assertOk()->assertSee($expectedBannerUrl, false);
        $this->actingAs($peserta)->withSession($pesertaSession)->get(route('tiket.saya'))
            ->assertOk()->assertSee($expectedBannerUrl, false);
        $this->actingAs($peserta)->withSession($pesertaSession)->get(route('tiket.detail', $reg->registration_code))
            ->assertOk()
            ->assertSee($expectedBannerUrl, false)
            ->assertSee($expectedOrgAvatarUrl, false);

        // 3. Penyelenggara dashboard, kegiatan saya, detail, edit
        $this->actingAs($organizer)->get(route('penyelenggara.dashboard'))
            ->assertOk()->assertSee($expectedBannerUrl, false);
        $this->actingAs($organizer)->get(route('penyelenggara.kegiatan'))
            ->assertOk()->assertSee($expectedBannerUrl, false);
        $this->actingAs($organizer)->get(route('penyelenggara.kegiatan.detail', $event->share_slug))
            ->assertOk()
            ->assertSee($expectedBannerUrl, false)
            ->assertSee($expectedSpeakerUrl, false);
        $this->actingAs($organizer)->get(route('penyelenggara.kegiatan.edit', $event->share_slug))
            ->assertOk()
            ->assertSee($expectedBannerUrl, false)
            ->assertSee($expectedSpeakerUrl, false);

        // 4. Admin events list & event detail
        $this->actingAs($admin)->get(route('admin.events'))
            ->assertOk()
            ->assertSee($expectedBannerUrl, false)
            ->assertSee($expectedOrgAvatarUrl, false);
        $this->actingAs($admin)->get(route('admin.events.show', $event->id))
            ->assertOk()
            ->assertSee($expectedBannerUrl, false)
            ->assertSee($expectedOrgAvatarUrl, false);
    }

    public function test_organizer_edit_page_wires_photo_picker_and_updates_banner_and_speaker(): void
    {
        Storage::fake('public');

        $oldBanner = UploadedFile::fake()->image('old-banner.png', 1200, 675)->store('events', 'public');
        $oldSpeaker = UploadedFile::fake()->image('old-speaker.jpg', 400, 400)->store('pembicara', 'public');

        $organizer = User::create([
            'name' => 'Komunitas Kreatif',
            'email' => 'host2@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);

        $category = Category::create(['name' => 'Teknologi & Teknik', 'slug' => 'teknologi-teknik']);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Tech Meetup',
            'description' => 'Diskusi teknologi.',
            'image' => $oldBanner,
            'start_at' => now()->addDays(3)->setTime(15, 0),
            'end_at' => now()->addDays(3)->setTime(18, 0),
            'location_type' => 'offline',
            'location_detail' => 'Batam',
            'visibility' => 'publik',
            'share_slug' => 'tech-meetup-xyz123',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 40,
            'remaining_quota' => 40,
            'status' => 'published',
            'speakers' => [[
                'nama' => 'Dian Pratama',
                'jabatan' => 'CTO',
                'bio' => 'Engineer',
                'foto' => $oldSpeaker,
            ]],
        ]);
        $event->categories()->attach($category->id);

        $editPage = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan.edit', $event->share_slug));
        $editPage->assertOk();
        $editPage->assertSee('id="btnBanner"', false);
        $editPage->assertSee('id="inputBanner"', false);
        $editPage->assertSee('inputBanner.click()', false);
        $editPage->assertSee('id="panelKalender"', false);
        $editPage->assertSee('renderKalender()', false);

        $newBanner = UploadedFile::fake()->image('new-banner.jpg', 1200, 675);
        $newSpeaker = UploadedFile::fake()->image('new-speaker.png', 400, 400);
        $newDate = now()->addDays(10)->format('Y-m-d');

        $updateResponse = $this->actingAs($organizer)->put(route('penyelenggara.kegiatan.update', $event->share_slug), [
            'judul' => 'Tech Meetup Updated',
            'deskripsi' => 'Diskusi teknologi terbaru.',
            'banner' => $newBanner,
            'format_kegiatan' => 'offline',
            'lokasi' => 'Batam Center',
            'tanggal' => $newDate,
            'waktu_mulai' => '15:00',
            'waktu_selesai' => '18:00',
            'tutup' => now()->addDays(9)->format('Y-m-d'),
            'visibilitas' => 'publik',
            'biaya' => 'gratis',
            'kuota' => 40,
            'kategori' => 'Teknologi & Teknik',
            'pembicara' => [[
                'nama' => 'Dian Pratama',
                'jabatan' => 'CTO',
                'bio' => 'Engineer',
                'foto' => $newSpeaker,
            ]],
        ]);

        $updateResponse->assertRedirect(route('penyelenggara.kegiatan'));
        $updateResponse->assertSessionHas('sukses');

        $event->refresh();
        $this->assertSame($newDate, $event->start_at->format('Y-m-d'));
        $this->assertSame($newDate, $event->end_at->format('Y-m-d'));
        $this->assertNotSame($oldBanner, $event->image);
        Storage::disk('public')->assertMissing($oldBanner);
        Storage::disk('public')->assertExists($event->image);

        $newSpeakerPath = $event->speakers[0]['foto'] ?? null;
        $this->assertNotNull($newSpeakerPath);
        $this->assertNotSame($oldSpeaker, $newSpeakerPath);
        Storage::disk('public')->assertMissing($oldSpeaker);
        Storage::disk('public')->assertExists($newSpeakerPath);

        $this->get(route('event.detail', $event->share_slug))
            ->assertOk()
            ->assertSee($event->gambar_url, false)
            ->assertSee(Event::resolveSpeakerPhotoUrl($newSpeakerPath), false);
    }
}
