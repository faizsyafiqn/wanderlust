<?php

namespace Tests\Feature;

use App\Models\Administrator;
use App\Models\User;
use App\Support\MediaUrl;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    private User $adminUser;
    private Administrator $adminProfile;
    private User $ptwUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestSchema();
        $this->seedUsers();
    }

    private function createTestSchema(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('topups');
        Schema::dropIfExists('tempat_wisata');
        Schema::dropIfExists('pemilik_tempat_wisata');
        Schema::dropIfExists('administrator');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('foto_profil')->nullable();
            $table->string('password');
            $table->text('bio')->nullable();
            $table->string('role');
            $table->string('status')->default('aktif');
            $table->text('alasan_pemblokiran')->nullable();
            $table->timestamps();
        });

        Schema::create('administrator', function (Blueprint $table) {
            $table->id('id_admin');
            $table->unsignedBigInteger('id_user');
            $table->string('nip')->nullable();
            $table->string('jabatan');
            $table->timestamps();
        });

        Schema::create('pemilik_tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user');
            $table->string('nama_organisasi')->default('Wisata');
            $table->string('alamat_bisnis')->default('Bandung');
            $table->string('status_akun')->default('pending');
            $table->timestamps();
        });

        Schema::create('tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pemilik_id');
            $table->string('nama_tempat')->default('Destinasi');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('topups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('nominal')->default(10000);
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    private function seedUsers(): void
    {
        $this->adminUser = User::create([
            'name'     => 'Nabila Hasna Kamila',
            'email'    => 'nabila@wanderlust.com',
            'password' => Hash::make('AdminLama123'),
            'role'     => 'admin',
            'status'   => 'aktif',
        ]);

        $this->adminProfile = Administrator::create([
            'id_user' => $this->adminUser->id_user,
            'nip'     => '0987654321',
            'jabatan' => 'Super Admin',
        ]);

        $this->ptwUser = User::create([
            'name'     => 'Budi Mitra',
            'email'    => 'mitra@wanderlust.com',
            'password' => Hash::make('Mitra12345'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);
    }

    public function test_admin_profile_routes_enforce_auth_and_admin_role(): void
    {
        $this->get('/admin/profil')->assertRedirect(route('login'));
        $this->post('/admin/profil/update')->assertRedirect(route('login'));
        $this->post('/admin/profil/password')->assertRedirect(route('login'));
        $this->post('/admin/profil/logout-other-devices')->assertRedirect(route('login'));

        $this->actingAs($this->ptwUser)->get('/admin/profil')->assertForbidden();
    }

    public function test_admin_profile_page_matches_ptw_design_and_menu_naming(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/profil');

        $response->assertOk();
        $response->assertSee('<title>Wanderlust - Profil &amp; Keamanan</title>', false);
        $response->assertSee('Profil &amp; Keamanan', false);
        $response->assertDontSee('Pengaturan Akun');
        $response->assertSee('STATUS AKUN');
        $response->assertSee('Aktif &bull; Admin', false);
        $response->assertSee('Informasi Identitas');
        $response->assertSee('Data Kepegawaian Admin');
        $response->assertSee('Dinas Pariwisata dan Kebudayaan &bull; Admin Portal', false);
        $response->assertSee('Pengawas verifikasi mitra, destinasi wisata, manajemen pengguna, serta monitoring transaksi global (read-only).');
        $response->assertSee('monitoring transaksi global (read-only)');
        $response->assertDontSee('Pengawas verifikasi mitra, destinasi wisata, top-up saldo, manajemen pengguna, serta monitoring transaksi global (read-only).');
        $response->assertDontSee('Pengelola verifikasi mitra, destinasi wisata, transaksi, top-up, dan pengguna Wanderlust.');
        $response->assertDontSee('Verifikasi Top-up');
        $response->assertSee('Email digunakan untuk masuk akun dan pemulihan kata sandi.');
        $response->assertSee('Keamanan Akun');
        $response->assertSee('Log Login Sesi');
        $response->assertSee('Log Out dari Semua Perangkat');

        // Ensure invalid Tailwind classes are completely removed
        $response->assertDontSee('border-gray-150');
        $response->assertDontSee('text-gray-850');
        $response->assertDontSee('text-red-650');
        $response->assertDontSee('text-gray-450');
        $response->assertDontSee('divide-gray-150');

        // Ensure password toggles and anti-autofill attributes are present
        $response->assertSee('data-password-toggle="password_lama"', false);
        $response->assertSee('data-password-toggle="password_baru"', false);
        $response->assertSee('data-password-toggle="password_baru_confirmation"', false);
        $response->assertSee('autocomplete="current-password"', false);
        $response->assertSee('autocomplete="new-password"', false);
        $response->assertSee('data-prevent-autofill', false);

        // Ensure email input is read-only/disabled and has no name="email"
        $response->assertDontSee('name="email"', false);
    }

    public function test_update_profile_preserves_readonly_email_and_stores_avatar_via_media_url(): void
    {
        Storage::fake('public');

        $tinyPng = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+X2dIAAAAASUVORK5CYII='
        );
        $avatarFile = UploadedFile::fake()->createWithContent('admin-avatar.png', $tinyPng);

        // Submit without email (and also verify tampered email is ignored)
        $response = $this->actingAs($this->adminUser)
            ->followingRedirects()
            ->post('/admin/profil/update', [
                'name'        => '  Nabila Hasna Kamila  ',
                'nip'         => ' 199801012026012001 ',
                'jabatan'     => '  Kepala Seksi Pariwisata  ',
                'email'       => 'hacked@evil.test',
                'foto_profil' => $avatarFile,
            ]);

        $response->assertOk();
        $response->assertSee('Data identitas dan kepegawaian profil berhasil diperbarui!');

        $this->adminUser->refresh();
        $this->adminProfile->refresh();

        $this->assertSame('Nabila Hasna Kamila', $this->adminUser->name);
        $this->assertSame('nabila@wanderlust.com', $this->adminUser->email);
        $this->assertSame('199801012026012001', $this->adminProfile->nip);
        $this->assertSame('Kepala Seksi Pariwisata', $this->adminProfile->jabatan);

        $this->assertNotNull($this->adminUser->foto_profil);
        $this->assertStringStartsWith('foto_profil/', $this->adminUser->foto_profil);
        Storage::disk('public')->assertExists($this->adminUser->foto_profil);
        $this->assertNotNull(MediaUrl::resolveAvatar($this->adminUser->foto_profil));
    }

    public function test_update_password_enforces_min_8_confirmed_and_current_password(): void
    {
        // Too short & confirmation mismatch
        $shortResponse = $this->actingAs($this->adminUser)
            ->followingRedirects()
            ->post('/admin/profil/password', [
                'password_lama'              => 'AdminLama123',
                'password_baru'              => '1234567',
                'password_baru_confirmation' => '7654321',
            ]);

        $shortResponse->assertOk();
        $shortResponse->assertSee('Password baru minimal harus terdiri dari 8 karakter.');
        $shortResponse->assertSee('Konfirmasi password baru tidak cocok.');

        // Wrong current password
        $wrongCurrent = $this->actingAs($this->adminUser)
            ->followingRedirects()
            ->post('/admin/profil/password', [
                'password_lama'              => 'SalahBanget',
                'password_baru'              => 'AdminBaru2026',
                'password_baru_confirmation' => 'AdminBaru2026',
            ]);

        $wrongCurrent->assertOk();
        $wrongCurrent->assertSee('Password lama tidak cocok.');

        // Same password as old
        $samePassword = $this->actingAs($this->adminUser)
            ->followingRedirects()
            ->post('/admin/profil/password', [
                'password_lama'              => 'AdminLama123',
                'password_baru'              => 'AdminLama123',
                'password_baru_confirmation' => 'AdminLama123',
            ]);

        $samePassword->assertOk();
        $samePassword->assertSee('Password baru tidak boleh sama dengan password lama.');

        // Valid password update
        $validResponse = $this->actingAs($this->adminUser)
            ->followingRedirects()
            ->post('/admin/profil/password', [
                'password_lama'              => 'AdminLama123',
                'password_baru'              => 'AdminBaru2026',
                'password_baru_confirmation' => 'AdminBaru2026',
            ]);

        $validResponse->assertOk();
        $validResponse->assertSee('Password berhasil diperbarui!');
        $this->assertTrue(Hash::check('AdminBaru2026', $this->adminUser->fresh()->password));
    }

    public function test_logout_other_devices_removes_other_admin_sessions(): void
    {
        DB::table('sessions')->insert([
            [
                'id'            => 'other-device-session',
                'user_id'       => $this->adminUser->id_user,
                'ip_address'    => '103.10.20.30',
                'user_agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0',
                'payload'       => 'test',
                'last_activity' => time() - 3600,
            ],
        ]);

        $response = $this->actingAs($this->adminUser)
            ->followingRedirects()
            ->post('/admin/profil/logout-other-devices');

        $response->assertOk();
        $response->assertSee('Berhasil keluar dari semua perangkat lain!');
        $this->assertDatabaseMissing('sessions', ['id' => 'other-device-session']);
    }
}
