<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\OrganizerProfile;
use App\Models\Registration;
use App\Models\User;
use App\Services\CategoryInterestService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CategoryInterestTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('web_notifications');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('user_interests');
        Schema::dropIfExists('event_categories');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('events');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('organizer_profiles');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('peserta');
            $table->string('status')->default('aktif');
            $table->string('avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('organizer_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('organization_name')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('address')->nullable();
            $table->text('bio')->nullable();
            $table->string('instagram')->nullable();
            $table->string('website')->nullable();
            $table->string('verification_status')->default('terverifikasi');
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
            $table->unsignedBigInteger('organizer_id');
            $table->string('title');
            $table->string('share_slug')->unique();
            $table->text('description')->nullable();
            $table->string('ticket_type')->default('gratis');
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('quota')->default(50);
            $table->integer('remaining_quota')->default(50);
            $table->boolean('is_sold_out')->default(false);
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->dateTime('registration_deadline')->nullable();
            $table->string('location_type')->nullable();
            $table->string('location_detail')->nullable();
            $table->string('visibility')->default('publik');
            $table->string('status')->default('published');
            $table->timestamps();
        });

        Schema::create('event_categories', function (Blueprint $table) {
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('category_id');
            $table->primary(['event_id', 'category_id']);
        });

        Schema::create('user_interests', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('category_id');
            $table->primary(['user_id', 'category_id']);
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('user_id');
            $table->string('registration_code')->unique();
            $table->string('status')->default('terdaftar');
            $table->dateTime('registered_at')->nullable();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('registration_id')->unique();
            $table->unsignedBigInteger('payment_account_id')->nullable();
            $table->string('external_id')->unique();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('status')->default('pending');
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('registration_id')->nullable();
            $table->string('type')->nullable();
            $table->string('channel')->default('app');
            $table->string('status')->default('queued');
            $table->dateTime('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('web_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title')->nullable();
            $table->text('message')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function test_jelajah_filter_and_registration_populate_user_interests_and_render_organizer_recommendations(): void
    {
        $catTek = Category::create(['name' => 'Teknologi & Teknik', 'slug' => 'teknologi-teknik']);
        $catKreatif = Category::create(['name' => 'Kreatif & Gaya Hidup', 'slug' => 'kreatif-gaya-hidup']);

        $organizer = User::create([
            'name' => 'Organizer Hype',
            'email' => 'orghype-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);
        OrganizerProfile::create([
            'user_id' => $organizer->id,
            'organization_name' => 'FOMO Host',
            'verification_status' => 'terverifikasi',
        ]);

        $peserta = User::create([
            'name' => 'Peserta Hype',
            'email' => 'phype-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'peserta',
            'status' => 'aktif',
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'AI Bootcamp',
            'share_slug' => 'ai-bootcamp-' . uniqid(),
            'description' => 'Belajar AI',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 50,
            'remaining_quota' => 50,
            'start_at' => now()->addDays(4),
            'end_at' => now()->addDays(4)->addHours(3),
            'location_type' => 'online',
            'location_detail' => 'Zoom',
            'status' => 'published',
        ]);
        DB::table('event_categories')->insert([
            'event_id' => $event->id,
            'category_id' => $catTek->id,
        ]);

        // 1. Filtering on Jelajah records user_interest
        $this->actingAs($peserta)
            ->withSession([
                'user' => [
                    'id' => $peserta->id,
                    'nama' => $peserta->name,
                    'email' => $peserta->email,
                    'role' => 'peserta',
                ],
            ])
            ->get('/jelajah?kategori=kreatif-gaya-hidup')
            ->assertStatus(200);

        $this->assertDatabaseHas('user_interests', [
            'user_id' => $peserta->id,
            'category_id' => $catKreatif->id,
        ]);

        // 2. Registering for event records event's category in user_interests
        $this->actingAs($peserta)
            ->withSession([
                'user' => [
                    'id' => $peserta->id,
                    'nama' => $peserta->name,
                    'email' => $peserta->email,
                    'role' => 'peserta',
                ],
            ])
            ->post(route('event.daftar.proses', ['slug' => $event->share_slug]))
            ->assertRedirect(route('tiket.saya'));

        $this->assertDatabaseHas('user_interests', [
            'user_id' => $peserta->id,
            'category_id' => $catTek->id,
        ]);

        // 3. Trending categories ranks Teknologi & Teknik #1 (1 interest + 1 registration = 2)
        $trending = CategoryInterestService::getTrendingCategories(4);
        $this->assertSame('Teknologi & Teknik', $trending->first()->name);
        $this->assertSame(2, $trending->first()->hype_score);

        // 4. Buat Kegiatan Baru renders the recommendations
        $createForm = $this->actingAs($organizer)->get(route('penyelenggara.kegiatan-baru', ['kategori' => 'Teknologi & Teknik']));
        $createForm->assertStatus(200);
        $createForm->assertSee('Sedang Hype:');
        $createForm->assertSee('value="Teknologi &amp; Teknik" selected', false);
    }

    public function test_privat_event_is_hidden_from_public_listings_but_accessible_and_registrable_via_direct_link(): void
    {
        $organizer = User::create([
            'name' => 'Org Privat',
            'email' => 'orgpriv-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);

        $peserta = User::create([
            'name' => 'Peserta Undangan',
            'email' => 'ppriv-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'peserta',
            'status' => 'aktif',
        ]);

        $privateEvent = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Gathering Internal Rahasia',
            'share_slug' => 'gathering-rahasia-' . uniqid(),
            'description' => 'Khusus undangan',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 20,
            'remaining_quota' => 20,
            'start_at' => now()->addDays(4),
            'end_at' => now()->addDays(4)->addHours(2),
            'location_type' => 'offline',
            'location_detail' => 'Ruang VIP',
            'visibility' => 'privat',
            'status' => 'published',
        ]);

        // Hidden from public home & jelajah
        $this->get('/')->assertStatus(200)->assertDontSee('Gathering Internal Rahasia');
        $this->get('/jelajah?keyword=Rahasia')->assertStatus(200)->assertDontSee('Gathering Internal Rahasia');

        // Accessible & registrable via direct invite link
        $detail = $this->actingAs($peserta)->get(route('event.detail', ['slug' => $privateEvent->share_slug]));
        $detail->assertStatus(200);
        $detail->assertSee('Gathering Internal Rahasia');
        $detail->assertSee('Event Privat');

        $this->actingAs($peserta)
            ->withSession([
                'user' => [
                    'id' => $peserta->id,
                    'nama' => $peserta->name,
                    'email' => $peserta->email,
                    'role' => 'peserta',
                ],
            ])
            ->post(route('event.daftar.proses', ['slug' => $privateEvent->share_slug]))
            ->assertRedirect(route('tiket.saya'));

        $this->assertDatabaseHas('registrations', [
            'event_id' => $privateEvent->id,
            'user_id' => $peserta->id,
            'status' => 'terdaftar',
        ]);
    }

    public function test_peserta_can_view_organizer_public_profile_bio_and_external_links_without_seeing_privat_events(): void
    {
        $organizer = User::create([
            'name' => 'Host Publik',
            'email' => 'hostpub-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);
        OrganizerProfile::create([
            'user_id' => $organizer->id,
            'organization_name' => 'Komunitas Kreatif Batam',
            'address' => 'Batam Kota',
            'bio' => 'Komunitas rutin untuk workshop desain dan teknologi.',
            'instagram' => 'https://instagram.com/kreatifbatam',
            'website' => 'https://kreatifbatam.id',
            'verification_status' => 'terverifikasi',
        ]);

        $publicEvent = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Workshop Publik Komunitas',
            'share_slug' => 'workshop-publik-' . uniqid(),
            'description' => 'Terbuka untuk umum',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 30,
            'remaining_quota' => 30,
            'start_at' => now()->addDays(4),
            'end_at' => now()->addDays(4)->addHours(2),
            'location_type' => 'offline',
            'location_detail' => 'Batam',
            'visibility' => 'publik',
            'status' => 'published',
        ]);

        Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Rapat Internal Privat',
            'share_slug' => 'rapat-privat-' . uniqid(),
            'description' => 'Internal',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 10,
            'remaining_quota' => 10,
            'start_at' => now()->addDays(5),
            'end_at' => now()->addDays(5)->addHours(2),
            'location_type' => 'offline',
            'location_detail' => 'Kantor',
            'visibility' => 'privat',
            'status' => 'published',
        ]);

        // Event detail links to public organizer profile
        $detail = $this->get(route('event.detail', ['slug' => $publicEvent->share_slug]));
        $detail->assertStatus(200);
        $detail->assertSee(route('organizer.profile', ['id' => $organizer->id]), false);
        $detail->assertDontSee('Tentang Penyelenggara');

        // Public organizer profile page shows bio, links, public event, and hides privat event
        $profilRes = $this->get(route('organizer.profile', ['id' => $organizer->id]));
        $profilRes->assertStatus(200);
        $profilRes->assertSee('Komunitas Kreatif Batam');
        $profilRes->assertSee('Komunitas rutin untuk workshop desain dan teknologi.');
        $profilRes->assertSee('https://instagram.com/kreatifbatam');
        $profilRes->assertSee('https://kreatifbatam.id');
        $profilRes->assertSee('Workshop Publik Komunitas');
        $profilRes->assertDontSee('Rapat Internal Privat');
    }
}
