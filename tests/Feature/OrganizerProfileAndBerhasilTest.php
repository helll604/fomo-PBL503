<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrganizerProfileAndBerhasilTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('registrations');
        Schema::dropIfExists('events');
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
            $table->string('pic_name')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('address')->nullable();
            $table->string('bank_type')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('account_name')->nullable();
            $table->text('bio')->nullable();
            $table->string('instagram')->nullable();
            $table->string('website')->nullable();
            $table->string('verification_status')->default('pending');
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
            $table->integer('quota')->default(0);
            $table->integer('remaining_quota')->default(0);
            $table->boolean('is_sold_out')->default(false);
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->string('location_type')->nullable();
            $table->string('location_detail')->nullable();
            $table->string('status')->default('published');
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('user_id');
            $table->string('registration_code')->unique();
            $table->string('status')->default('terdaftar');
            $table->dateTime('registered_at')->nullable();
        });
    }

    public function test_organizer_update_profil_creates_profile_when_missing_and_berhasil_reads_from_db(): void
    {
        $organizer = User::create([
            'name' => 'Penyelenggara Test',
            'email' => 'org-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);

        $peserta = User::create([
            'name' => 'Peserta Test',
            'email' => 'peserta-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'peserta',
            'status' => 'aktif',
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Workshop DB Asli',
            'share_slug' => 'workshop-db-asli-' . uniqid(),
            'description' => 'Deskripsi event',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 20,
            'remaining_quota' => 20,
            'start_at' => now()->addDays(3),
            'end_at' => now()->addDays(3)->addHours(2),
            'location_type' => 'offline',
            'location_detail' => 'Batam Center',
            'status' => 'published',
        ]);

        // Organizer without organizer_profiles row must not crash on updateProfil
        $resProfil = $this->actingAs($organizer)
            ->post(route('penyelenggara.akun.update'), [
                'nama_penyelenggara' => 'Komunitas FOMO',
                'penanggung_jawab' => 'Alya',
                'whatsapp' => '08123456789',
                'alamat' => 'Batam',
                'bank' => 'BCA',
                'nomor_rekening' => '1234567890',
            ]);

        $resProfil->assertRedirect();
        $this->assertDatabaseHas('organizer_profiles', [
            'user_id' => $organizer->id,
            'organization_name' => 'Komunitas FOMO',
        ]);

        // Berhasil page renders real DB event instead of dummy array
        Registration::create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
            'registration_code' => 'FOMO-REAL01',
            'status' => 'terdaftar',
            'registered_at' => now(),
        ]);

        $resBerhasil = $this->actingAs($peserta)
            ->withSession([
                'user' => [
                    'id' => $peserta->id,
                    'nama' => $peserta->name,
                    'email' => $peserta->email,
                    'role' => 'peserta',
                ],
            ])
            ->get(route('event.berhasil', ['slug' => $event->share_slug]));

        $resBerhasil->assertStatus(200);
        $resBerhasil->assertSee('Workshop DB Asli');
        $resBerhasil->assertSee('Batam Center');
        $resBerhasil->assertSee('#FOMO-REAL01');
    }

    public function test_penyelenggara_can_mark_kegiatan_as_selesai_in_database(): void
    {
        $organizer = User::create([
            'name' => 'Host Satu',
            'email' => 'host1-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);

        $otherOrganizer = User::create([
            'name' => 'Host Dua',
            'email' => 'host2-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Event Aktif Untuk Diselesaikan',
            'share_slug' => 'event-aktif-' . uniqid(),
            'description' => 'Deskripsi',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 30,
            'remaining_quota' => 30,
            'start_at' => now()->addDays(5),
            'end_at' => now()->addDays(5)->addHours(2),
            'location_type' => 'offline',
            'location_detail' => 'Batam',
            'status' => 'published',
        ]);

        // Organizer lain tidak boleh menyelesaikan event milik organizer ini
        $forbidden = $this->actingAs($otherOrganizer)
            ->postJson(route('penyelenggara.kegiatan.selesai', ['slug' => $event->share_slug]));
        $forbidden->assertStatus(404);

        // Organizer pemilik berhasil menandai event selesai
        $res = $this->actingAs($organizer)
            ->postJson(route('penyelenggara.kegiatan.selesai', ['slug' => $event->share_slug]));

        $res->assertStatus(200)->assertJson([
            'success' => true,
            'status' => 'selesai',
        ]);

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status' => 'selesai',
        ]);
    }

    public function test_penyelenggara_can_delete_kegiatan_without_registered_participants(): void
    {
        $organizer = User::create([
            'name' => 'Host Hapus',
            'email' => 'hostdel-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);

        $peserta = User::create([
            'name' => 'Peserta Hapus',
            'email' => 'pdel-' . uniqid() . '@fomo.test',
            'password' => bcrypt('password'),
            'role' => 'peserta',
            'status' => 'aktif',
        ]);

        $eventKosong = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Event Kosong',
            'share_slug' => 'event-kosong-' . uniqid(),
            'description' => 'Deskripsi',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 20,
            'remaining_quota' => 20,
            'start_at' => now()->addDays(5),
            'end_at' => now()->addDays(5)->addHours(2),
            'location_type' => 'offline',
            'location_detail' => 'Batam',
            'status' => 'published',
        ]);

        $eventAdaPeserta = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Event Ada Peserta',
            'share_slug' => 'event-ada-' . uniqid(),
            'description' => 'Deskripsi',
            'ticket_type' => 'gratis',
            'price' => 0,
            'quota' => 20,
            'remaining_quota' => 19,
            'start_at' => now()->addDays(5),
            'end_at' => now()->addDays(5)->addHours(2),
            'location_type' => 'offline',
            'location_detail' => 'Batam',
            'status' => 'published',
        ]);

        Registration::create([
            'event_id' => $eventAdaPeserta->id,
            'user_id' => $peserta->id,
            'registration_code' => 'FOMO-BLK01',
            'status' => 'terdaftar',
            'registered_at' => now(),
        ]);

        $blocked = $this->actingAs($organizer)
            ->deleteJson(route('penyelenggara.kegiatan.hapus', ['slug' => $eventAdaPeserta->share_slug]));
        $blocked->assertStatus(422);

        $deleted = $this->actingAs($organizer)
            ->deleteJson(route('penyelenggara.kegiatan.hapus', ['slug' => $eventKosong->share_slug]));
        $deleted->assertStatus(200)->assertJson(['success' => true]);

        $this->assertDatabaseMissing('events', ['id' => $eventKosong->id]);
    }
}
