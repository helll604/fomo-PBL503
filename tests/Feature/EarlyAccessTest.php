<?php

namespace Tests\Feature;

use App\Models\EarlyAccessClaim;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EarlyAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('early_access_claims');
        Schema::dropIfExists('event_categories');
        Schema::dropIfExists('events');
        Schema::dropIfExists('categories');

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

        Schema::create('early_access_claims', function (Blueprint $table) {
            $table->id();
            $table->string('email', 254)->unique();
            $table->boolean('marketing_consent')->default(false);
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->timestamps();
        });
    }

    public function test_guest_can_join_early_access_and_landing_reflects_real_database_data(): void
    {
        // Initially 0 claims, no demo badge
        $initial = $this->get(route('home'));
        $initial->assertOk();
        $initial->assertSee('<strong id="fomoClaimCount">0</strong>', false);
        $initial->assertDontSee('Data demo');

        // Invalid email fails validation cleanly
        $this->postJson(route('early-access.store'), [
            'email' => 'bukan-email',
        ])->assertStatus(422)->assertJsonValidationErrors(['email']);

        // Valid submission stores normalized email and returns updated count + avatars
        $res1 = $this->postJson(route('early-access.store'), [
            'email' => '  Alya@Example.COM  ',
            'marketing_consent' => true,
        ]);

        $res1->assertCreated()
            ->assertJson([
                'success' => true,
                'already_registered' => false,
                'count' => 1,
                'avatars' => ['A'],
            ]);

        $this->assertDatabaseHas('early_access_claims', [
            'email' => 'alya@example.com',
            'marketing_consent' => 1,
        ]);

        // Duplicate email (case-insensitive) does not insert a second row
        $res2 = $this->postJson(route('early-access.store'), [
            'email' => 'alya@example.com',
            'marketing_consent' => false,
        ]);

        $res2->assertOk()
            ->assertJson([
                'success' => true,
                'already_registered' => true,
                'count' => 1,
                'avatars' => ['A'],
            ]);

        $this->assertSame(1, EarlyAccessClaim::count());

        // Second unique email updates count & latest avatars
        $this->postJson(route('early-access.store'), [
            'email' => 'budi@example.com',
            'marketing_consent' => false,
        ])->assertCreated()->assertJson([
            'success' => true,
            'count' => 2,
            'avatars' => ['B', 'A'],
        ]);

        // Landing page shows real count (2) and real avatars (B, A)
        $after = $this->get(route('home'));
        $after->assertOk();
        $after->assertSee('<strong id="fomoClaimCount">2</strong>', false);
        $after->assertSee('<span class="fomo-claim-avatar">B</span>', false);
        $after->assertSee('<span class="fomo-claim-avatar">A</span>', false);
        $after->assertDontSee('Data demo');
    }
}
