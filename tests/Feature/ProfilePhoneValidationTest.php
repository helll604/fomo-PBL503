<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProfilePhoneValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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
    }

    private function createPeserta(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'peserta',
            'status' => 'aktif',
        ], $overrides));
    }

    public function test_phone_accepts_valid_9_to_12_digits_or_empty(): void
    {
        $user = $this->createPeserta();

        foreach (['812345678', '812345678901', ''] as $phone) {
            $response = $this->actingAs($user)->post(route('akun.update'), [
                'name' => $user->name,
                'phone' => $phone,
            ]);

            $response->assertRedirect(route('akun'));
            $response->assertSessionHasNoErrors();
            $this->assertSame($phone === '' ? null : $phone, $user->fresh()->phone);
        }
    }

    public function test_phone_rejects_too_short_too_long_or_non_numeric(): void
    {
        $user = $this->createPeserta();

        foreach (['81234567', '8123456789012', '812abc6789'] as $invalidPhone) {
            $response = $this->actingAs($user)
                ->from(route('akun'))
                ->post(route('akun.update'), [
                    'name' => $user->name,
                    'phone' => $invalidPhone,
                ]);

            $response->assertRedirect(route('akun'));
            $response->assertSessionHasErrors('phone');
        }
    }

    public function test_account_settings_input_exposes_min_and_max_length_attributes(): void
    {
        $user = $this->createPeserta(['phone' => '081234567890']);

        $page = $this->actingAs($user)->get(route('akun'));

        $page->assertOk();
        $page->assertSee('minlength="9" maxlength="12"', false);
        $page->assertSee('value="81234567890"', false);
    }
}
