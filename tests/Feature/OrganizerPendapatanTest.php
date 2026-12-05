<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\OrganizerProfile;
use App\Models\Registration;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrganizerPendapatanTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('withdrawals');
        Schema::dropIfExists('web_notifications');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('events');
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

        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organizer_id');
            $table->string('reference_code', 40)->unique();
            $table->decimal('amount', 14, 2);
            $table->string('bank_name', 80);
            $table->string('account_number', 60);
            $table->string('account_holder', 120);
            $table->string('status', 20)->default('selesai');
            $table->string('notes', 255)->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_organizer_can_view_revenue_chart_and_withdraw_funds(): void
    {
        $organizer = User::create([
            'name' => 'Host Musik',
            'email' => 'host@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'penyelenggara',
            'status' => 'aktif',
        ]);
        OrganizerProfile::create([
            'user_id' => $organizer->id,
            'organization_name' => 'Komunitas Musik',
            'bank_type' => 'BCA',
            'bank_account' => '1234567890',
            'account_name' => 'Host Musik',
            'verification_status' => 'terverifikasi',
        ]);

        $peserta1 = User::create(['name' => 'P1', 'email' => 'p1@example.com', 'password' => Hash::make('Password123!'), 'role' => 'peserta', 'status' => 'aktif']);
        $peserta2 = User::create(['name' => 'P2', 'email' => 'p2@example.com', 'password' => Hash::make('Password123!'), 'role' => 'peserta', 'status' => 'aktif']);

        $paidEvent = Event::create([
            'organizer_id' => $organizer->id,
            'title' => 'Konser Berbayar',
            'description' => 'Konser.',
            'start_at' => now()->addDays(3),
            'end_at' => now()->addDays(3)->addHours(3),
            'registration_deadline' => now()->addDays(2),
            'location_type' => 'offline',
            'location_detail' => 'Batam',
            'visibility' => 'publik',
            'share_slug' => 'konser-berbayar',
            'ticket_type' => 'berbayar',
            'price' => 100000,
            'quota' => 50,
            'remaining_quota' => 48,
            'status' => 'published',
        ]);

        Registration::create(['event_id' => $paidEvent->id, 'user_id' => $peserta1->id, 'registration_code' => 'FOMO-P1', 'status' => 'terdaftar', 'registered_at' => now()]);
        Registration::create(['event_id' => $paidEvent->id, 'user_id' => $peserta2->id, 'registration_code' => 'FOMO-P2', 'status' => 'hadir', 'registered_at' => now()]);

        // Non-organizer cannot access
        $this->actingAs($peserta1)->get(route('penyelenggara.pendapatan'))->assertForbidden();

        // Organizer sees Rp 200.000 total revenue, chart, and 2 tickets sold
        $page = $this->actingAs($organizer)->get(route('penyelenggara.pendapatan'));
        $page->assertOk();
        $page->assertSee('Pendapatan &amp; Penarikan Dana', false);
        $page->assertSee('Grafik Penjualan &amp; Pendapatan', false);
        $page->assertSee('id="footerFomo"', false);
        $page->assertSee('Made with ♡ by FOMO Team');
        $page->assertSee('Konser Berbayar');
        $page->assertSee('Rp 200.000');

        // Overdraft withdrawal fails
        $this->actingAs($organizer)->postJson(route('penyelenggara.pendapatan.tarik'), [
            'amount' => 250000,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => 'Host Musik',
        ])->assertStatus(422);

        // Valid withdrawal succeeds and deducts saldo
        $this->actingAs($organizer)->post(route('penyelenggara.pendapatan.tarik'), [
            'amount' => 150000,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => 'Host Musik',
            'notes' => 'Cairkan sebagian',
        ])->assertRedirect(route('penyelenggara.pendapatan'));

        $this->assertDatabaseHas('withdrawals', [
            'organizer_id' => $organizer->id,
            'amount' => 150000,
            'bank_name' => 'BCA',
            'status' => 'selesai',
        ]);

        // Remaining balance is Rp 50.000
        $after = $this->actingAs($organizer)->get(route('penyelenggara.pendapatan'));
        $after->assertOk();
        $after->assertSee('Rp 50.000');
        $after->assertSee('Rp 150.000');
        $after->assertSee('Berhasil Ditarik');
        $this->assertSame(1, Withdrawal::count());
    }
}
