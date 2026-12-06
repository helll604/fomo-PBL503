<?php

namespace Tests\Feature;

use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Tests\TestCase;

class AuthFlowsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('web_notifications');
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
            $table->string('verification_status')->default('pending');
            $table->timestamp('verified_at')->nullable();
            $table->text('bio')->nullable();
            $table->string('instagram')->nullable();
            $table->string('website')->nullable();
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

    public function test_participant_register_otp_and_login_flow(): void
    {
        Mail::fake();

        $sentOtp = null;
        $res = $this->post(route('register.process'), [
            'name' => 'Siti Peserta',
            'email' => '  Siti@Example.COM ',
            'password' => 'Rahasia123!',
            'role' => 'peserta',
        ]);

        $res->assertRedirect(route('register.otp'));

        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$sentOtp) {
            $sentOtp = $mail->otp;
            return $mail->hasTo('siti@example.com');
        });

        $this->assertNotNull($sentOtp);

        $this->post(route('register.otp.verify'), [
            'otp' => $sentOtp,
        ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'email' => 'siti@example.com',
            'role' => 'peserta',
        ]);
        $this->assertAuthenticated();
    }

    public function test_organizer_register_sends_otp_and_creates_profile(): void
    {
        Mail::fake();

        $sentOtp = null;
        $res = $this->post(route('register.organizer.submit'), [
            'organization_name' => 'Komunitas Coding Batam',
            'pic_name' => 'Rizky Pratama',
            'whatsapp' => '081234567890',
            'address' => 'Batam Center',
            'email' => 'rizky@example.com',
            'password' => 'Rahasia123!',
            'password_confirmation' => 'Rahasia123!',
            'bank_type' => 'BCA',
            'bank_account' => '1234567890',
        ]);

        $res->assertRedirect(route('register.otp'));

        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$sentOtp) {
            $sentOtp = $mail->otp;
            return $mail->hasTo('rizky@example.com');
        });

        $this->post(route('register.otp.verify'), [
            'otp' => $sentOtp,
        ])->assertRedirect(route('register.success'));

        $user = User::where('email', 'rizky@example.com')->firstOrFail();
        $this->assertSame('penyelenggara', $user->role);
        $this->assertDatabaseHas('organizer_profiles', [
            'user_id' => $user->id,
            'organization_name' => 'Komunitas Coding Batam',
            'verification_status' => 'pending',
        ]);
    }

    public function test_forgot_password_otp_reset_and_login_with_new_password(): void
    {
        Mail::fake();

        $user = User::create([
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => Hash::make('Lama123!'),
            'role' => 'peserta',
            'status' => 'aktif',
        ]);

        $resetOtp = null;
        $this->post(route('password.email'), [
            'email' => '  BUDI@example.com ',
        ])->assertRedirect(route('password.reset.otp'));

        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$resetOtp) {
            $resetOtp = $mail->otp;
            return $mail->hasTo('budi@example.com');
        });

        $this->post(route('password.verify'), [
            'otp' => $resetOtp,
        ])->assertRedirect(route('password.reset.new'));

        $this->post(route('password.update'), [
            'password' => 'Baru123!',
            'password_confirmation' => 'Baru123!',
        ])->assertRedirect(route('login'));

        $this->post(route('login.process'), [
            'email' => 'budi@example.com',
            'password' => 'Baru123!',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_google_oauth_aligns_host_requires_otp_on_register_and_blocks_unregistered_login(): void
    {
        Mail::fake();
        config(['services.google.redirect' => 'http://localhost:8000/register/google/callback']);

        // Accessing from 127.0.0.1 aligns to localhost before starting OAuth session
        $this->get('http://127.0.0.1:8000/register/google?role=peserta')
            ->assertRedirect('http://localhost:8000/register/google?role=peserta');

        // Simulate InvalidStateException on stateful user() and verify stateless() fallback
        $abstractUser = new class {
            public array $user = ['email_verified' => true];
            public function getEmail(): string { return 'googleuser@example.com'; }
            public function getId(): string { return 'google-uid-123'; }
            public function getName(): string { return 'Google User'; }
        };

        $statelessProvider = new class($abstractUser) {
            public function __construct(private object $u) {}
            public function user() { return $this->u; }
        };
        $driver = new class($statelessProvider) {
            public function __construct(private object $sp) {}
            public function user() { throw new InvalidStateException(); }
            public function stateless() { return $this->sp; }
        };

        Socialite::shouldReceive('driver')->with('google')->andReturn($driver);

        // 1. Login with Google when account is NOT registered yet -> blocked & redirected to role selection
        $this->withSession(['google_auth_intent' => 'login'])
            ->get(route('register.google.callback'))
            ->assertRedirect(route('register.role'));
        $this->assertDatabaseMissing('users', ['email' => 'googleuser@example.com']);
        $this->assertGuest();

        // 2. Register with Google -> sends OTP email and redirects to OTP verification page (user not created yet)
        $googleOtp = null;
        $this->withSession([
            'google_auth_intent' => 'register',
            'google_register_role' => 'peserta',
        ])->get(route('register.google.callback'))
            ->assertRedirect(route('register.otp'));

        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$googleOtp) {
            $googleOtp = $mail->otp;
            return $mail->hasTo('googleuser@example.com');
        });
        $this->assertDatabaseMissing('users', ['email' => 'googleuser@example.com']);
        $this->assertGuest();

        // 3. Entering valid OTP creates the account and logs user in
        $this->post(route('register.otp.verify'), ['otp' => $googleOtp])
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'email' => 'googleuser@example.com',
            'google_id' => 'google-uid-123',
            'role' => 'peserta',
        ]);
        $this->assertAuthenticated();
    }
}
