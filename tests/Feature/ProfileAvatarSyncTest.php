<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileAvatarSyncTest extends TestCase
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

    public function test_avatar_upload_syncs_between_account_settings_and_navbar(): void
    {
        Storage::fake('public');

        $user = $this->createPeserta();
        $file = UploadedFile::fake()->image('profil.jpg', 200, 200);

        $response = $this->actingAs($user)
            ->withSession([
                'user' => [
                    'id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ])
            ->post(route('akun.update'), [
                'name' => 'Budi Santoso',
                'avatar' => $file,
                'hapus_foto' => '0',
            ]);

        $response->assertRedirect(route('akun'));
        $response->assertSessionHas('sukses');

        $user->refresh();

        $this->assertNotNull($user->avatar);
        $this->assertStringStartsWith('avatars/', $user->avatar);
        Storage::disk('public')->assertExists($user->avatar);
        $this->assertSame($user->avatar, session('user.avatar'));

        $expectedUrl = $user->avatar_url;
        $this->assertNotNull($expectedUrl);
        $this->assertStringContainsString('/storage/' . $user->avatar, $expectedUrl);

        $page = $this->actingAs($user)->get(route('akun'));
        $page->assertOk();
        $page->assertSee($expectedUrl, false);
        // Appears in pengaturan-akun avatar, desktop navbar, and mobile bottom sheet navbar
        $this->assertGreaterThanOrEqual(3, substr_count($page->getContent(), $expectedUrl));
    }

    public function test_avatar_replacement_deletes_old_file_and_updates_views(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/lama.jpg', 'old-content');

        $user = $this->createPeserta([
            'avatar' => 'lama.jpg', // legacy bare filename format
        ]);

        $newFile = UploadedFile::fake()->image('baru.png', 200, 200);

        $response = $this->actingAs($user)->post(route('akun.update'), [
            'name' => $user->name,
            'avatar' => $newFile,
            'hapus_foto' => '0',
        ]);

        $response->assertRedirect(route('akun'));

        $user->refresh();
        Storage::disk('public')->assertMissing('avatars/lama.jpg');
        Storage::disk('public')->assertExists($user->avatar);

        $page = $this->actingAs($user)->get(route('akun'));
        $page->assertOk();
        $page->assertDontSee('avatars/lama.jpg');
        $page->assertSee($user->avatar_url, false);
    }

    public function test_avatar_removal_deletes_file_and_restores_initials(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/hapus.jpg', 'content');

        $user = $this->createPeserta([
            'name' => 'Sari Dewi',
            'email' => 'sari@example.com',
            'avatar' => 'avatars/hapus.jpg',
        ]);

        $response = $this->actingAs($user)->post(route('akun.update'), [
            'name' => $user->name,
            'hapus_foto' => '1',
        ]);

        $response->assertRedirect(route('akun'));

        $user->refresh();
        $this->assertNull($user->avatar);
        $this->assertNull($user->avatar_url);
        Storage::disk('public')->assertMissing('avatars/hapus.jpg');

        $page = $this->actingAs($user)->get(route('akun'));
        $page->assertOk();
        $page->assertDontSee('avatars/hapus.jpg');
    }

    public function test_user_avatar_url_supports_legacy_standard_and_external_formats(): void
    {
        $legacy = new User(['avatar' => 'foto.jpg']);
        $this->assertSame('avatars/foto.jpg', $legacy->avatarStoragePath());
        $this->assertSame(asset('storage/avatars/foto.jpg'), $legacy->avatar_url);

        $standard = new User(['avatar' => 'avatars/foto.jpg']);
        $this->assertSame('avatars/foto.jpg', $standard->avatarStoragePath());
        $this->assertSame(asset('storage/avatars/foto.jpg'), $standard->avatar_url);

        $external = new User(['avatar' => 'https://example.com/a.jpg']);
        $this->assertNull($external->avatarStoragePath());
        $this->assertSame('https://example.com/a.jpg', $external->avatar_url);
    }
}
