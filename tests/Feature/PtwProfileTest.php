<?php

namespace Tests\Feature;

use App\Models\PemilikTempatWisata;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PtwProfileTest extends TestCase
{
    private User $ptwUser;
    private PemilikTempatWisata $ptw;
    private User $wisatawanUser;
    private User $adminUser;

    /** @var array<int, string> */
    private array $createdPublicFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->createSchema();
        $this->seedUsers();
    }

    protected function tearDown(): void
    {
        foreach ($this->createdPublicFiles as $relativePath) {
            $fullPath = public_path($relativePath);
            if (File::isFile($fullPath)) {
                File::delete($fullPath);
            }
        }
        $this->createdPublicFiles = [];

        parent::tearDown();
    }

    private function createSchema(): void
    {
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('tiket_tempat_wisata');
        Schema::dropIfExists('tempat_wisata');
        Schema::dropIfExists('pemilik_tempat_wisata');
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

        Schema::create('pemilik_tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user');
            $table->string('jabatan')->nullable();
            $table->string('nomor_telepon')->nullable();
            $table->string('nama_organisasi');
            $table->string('alamat_bisnis');
            $table->string('npwp')->nullable();
            $table->string('siu')->nullable();
            $table->string('foto_organisasi')->nullable();
            $table->string('status_akun')->default('pending');
            $table->text('catatan_revisi')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pemilik_id');
            $table->string('nama_tempat');
            $table->timestamps();
        });

        Schema::create('tiket_tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tempat_wisata_id');
            $table->string('nama_tiket');
            $table->integer('harga')->default(0);
            $table->integer('jumlah')->default(0);
            $table->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wisatawan_id')->default(1);
            $table->unsignedBigInteger('tiket_id');
            $table->integer('jumlah_tiket')->default(1);
            $table->string('status_transaksi')->default('menunggu_verifikasi');
            $table->integer('total_harga')->default(0);
            $table->timestamps();
        });
    }

    private function seedUsers(): void
    {
        $this->ptwUser = User::create([
            'name'     => 'Budi Mitra',
            'email'    => 'mitra@example.com',
            'password' => Hash::make('PasswordLama123'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);

        $this->ptw = PemilikTempatWisata::create([
            'id_user'         => $this->ptwUser->id_user,
            'nomor_telepon'   => '-',
            'nama_organisasi' => '-',
            'alamat_bisnis'   => '-',
            'status_akun'     => 'pending',
        ]);

        $this->wisatawanUser = User::create([
            'name'     => 'Rina Wisatawan',
            'email'    => 'wisatawan-profil@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'wisatawan',
            'status'   => 'aktif',
        ]);

        $this->adminUser = User::create([
            'name'     => 'Admin Sistem',
            'email'    => 'admin-profil@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
            'status'   => 'aktif',
        ]);
    }

    public function test_profile_routes_enforce_auth_and_pemilik_role(): void
    {
        $this->get('/profile-ptw')->assertRedirect(route('login'));
        $this->post('/profile-ptw/update')->assertRedirect(route('login'));
        $this->post('/profile-ptw/password')->assertRedirect(route('login'));

        $this->actingAs($this->wisatawanUser)->get('/profile-ptw')->assertForbidden();
        $this->actingAs($this->adminUser)->get('/profile-ptw')->assertForbidden();
    }

    public function test_profile_page_displays_profil_dan_keamanan_and_hides_literal_dash_defaults(): void
    {
        $response = $this->actingAs($this->ptwUser)->get('/profile-ptw');

        $response->assertOk();
        $response->assertSee('Profil &amp; Keamanan', false);
        $response->assertDontSee('Pengaturan Akun');
        $response->assertSee('Menunggu Verifikasi');

        // Placeholders should be present and literal "-" must not be prefilled into inputs/textarea
        $response->assertSee('placeholder="Contoh: 081234567890"', false);
        $response->assertSee('placeholder="Contoh: Taman Wisata Alam Nusantara"', false);
        $response->assertSee('placeholder="Contoh: Jl. Raya Lembang No. 123, Kec. Lembang, Kab. Bandung Barat"', false);
        $response->assertDontSee('value="-"', false);
        $response->assertDontSee('>-<', false);

        // Password toggle controls for all three password fields
        $response->assertSee('data-password-toggle="current_password"', false);
        $response->assertSee('data-password-toggle="new_password"', false);
        $response->assertSee('data-password-toggle="new_password_confirmation"', false);

        // Dashboard sidebar & dropdown also use "Profil & Keamanan"
        $dashboard = $this->actingAs($this->ptwUser)->get('/dashboard-ptw');
        $dashboard->assertOk();
        $dashboard->assertSee('Profil &amp; Keamanan', false);
        $dashboard->assertDontSee('Pengaturan Akun');
    }

    public function test_status_badges_render_accurately_for_disetujui_pending_and_ditolak(): void
    {
        $this->ptw->update(['status_akun' => 'disetujui']);
        $this->actingAs($this->ptwUser->fresh())
            ->get('/profile-ptw')
            ->assertOk()
            ->assertSee('Disetujui');

        $this->ptw->update([
            'status_akun'      => 'ditolak',
            'alasan_penolakan' => 'Dokumen izin usaha belum terbaca jelas.',
        ]);
        $this->actingAs($this->ptwUser->fresh())
            ->get('/profile-ptw')
            ->assertOk()
            ->assertSee('Ditolak')
            ->assertSee('Dokumen izin usaha belum terbaca jelas.');
    }

    public function test_update_profile_rejects_literal_dash_and_invalid_phone_with_visible_errors(): void
    {
        $response = $this->actingAs($this->ptwUser)
            ->followingRedirects()
            ->post('/profile-ptw/update', [
                'name'            => '-',
                'nomor_telepon'   => '-',
                'nama_organisasi' => '-',
                'alamat_bisnis'   => '---',
            ]);

        $response->assertOk();
        $response->assertSee('Periksa kembali isian formulir Anda:');
        $response->assertSee('Nama lengkap tidak boleh hanya diisi tanda');
        $response->assertSee('Nomor telepon hanya boleh berisi angka.');
        $response->assertSee('Nama tempat wisata / instansi tidak boleh hanya diisi tanda');
        $response->assertSee('Alamat lokasi fisik tidak boleh hanya diisi tanda');

        // Database must remain unchanged
        $this->assertSame('Budi Mitra', $this->ptwUser->fresh()->name);
    }

    public function test_update_profile_saves_clean_data_profile_photo_and_org_logo(): void
    {
        Storage::fake('public');

        $tinyPng = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+X2dIAAAAASUVORK5CYII='
        );
        $avatarFile = UploadedFile::fake()->createWithContent('avatar.png', $tinyPng);
        $logoFile = UploadedFile::fake()->createWithContent('instansi.png', $tinyPng);

        $response = $this->actingAs($this->ptwUser)
            ->followingRedirects()
            ->post('/profile-ptw/update', [
                'name'            => '  Budi Santoso  ',
                'nomor_telepon'   => ' 081234567890 ',
                'nama_organisasi' => '  Taman Wisata Nusantara  ',
                'alamat_bisnis'   => '  Jl. Merdeka No. 45, Bandung  ',
                'foto_profil'     => $avatarFile,
                'logo'            => $logoFile,
            ]);

        $response->assertOk();
        $response->assertSee('Profil dan data instansi berhasil diperbarui!');

        $this->ptwUser->refresh();
        $this->ptw->refresh();

        $this->assertSame('Budi Santoso', $this->ptwUser->name);
        $this->assertNotNull($this->ptwUser->foto_profil);
        $this->assertStringStartsWith('foto_profil/', $this->ptwUser->foto_profil);
        Storage::disk('public')->assertExists($this->ptwUser->foto_profil);

        $this->assertSame('081234567890', $this->ptw->nomor_telepon);
        $this->assertSame('Taman Wisata Nusantara', $this->ptw->nama_organisasi);
        $this->assertSame('Jl. Merdeka No. 45, Bandung', $this->ptw->alamat_bisnis);
        $this->assertNotNull($this->ptw->foto_organisasi);
        $this->assertStringStartsWith('images/logos/', $this->ptw->foto_organisasi);
        $this->assertTrue(File::isFile(public_path($this->ptw->foto_organisasi)));

        $this->createdPublicFiles[] = $this->ptw->foto_organisasi;

        // Clearing optional nomor_telepon stores null (never "-")
        $this->actingAs($this->ptwUser)
            ->post('/profile-ptw/update', [
                'name'            => 'Budi Santoso',
                'nomor_telepon'   => '   ',
                'nama_organisasi' => 'Taman Wisata Nusantara',
                'alamat_bisnis'   => 'Jl. Merdeka No. 45, Bandung',
            ])
            ->assertRedirect(route('ptw.profil.index'));

        $this->assertNull($this->ptw->fresh()->nomor_telepon);
    }

    public function test_update_password_validates_and_updates_password_with_clear_alerts(): void
    {
        // Wrong current password
        $wrongCurrent = $this->actingAs($this->ptwUser)
            ->followingRedirects()
            ->post('/profile-ptw/password', [
                'current_password'          => 'SalahBanget123',
                'new_password'              => 'PasswordBaru123',
                'new_password_confirmation' => 'PasswordBaru123',
            ]);

        $wrongCurrent->assertOk();
        $wrongCurrent->assertSee('Password lama tidak cocok.');

        // Confirmation mismatch & too short
        $invalidNew = $this->actingAs($this->ptwUser)
            ->followingRedirects()
            ->post('/profile-ptw/password', [
                'current_password'          => 'PasswordLama123',
                'new_password'              => '12345',
                'new_password_confirmation' => '54321',
            ]);

        $invalidNew->assertOk();
        $invalidNew->assertSee('Password baru minimal harus terdiri dari 8 karakter.');
        $invalidNew->assertSee('Konfirmasi password baru tidak cocok.');

        // Valid password update
        $validUpdate = $this->actingAs($this->ptwUser)
            ->followingRedirects()
            ->post('/profile-ptw/password', [
                'current_password'          => 'PasswordLama123',
                'new_password'              => 'PasswordBaru2026',
                'new_password_confirmation' => 'PasswordBaru2026',
            ]);

        $validUpdate->assertOk();
        $validUpdate->assertSee('Password berhasil diperbarui!');
        $this->assertTrue(Hash::check('PasswordBaru2026', $this->ptwUser->fresh()->password));
    }

    public function test_pemilik_without_existing_ptw_record_can_view_and_save_profile_safely(): void
    {
        $orphanUser = User::create([
            'name'     => 'Pemilik Baru',
            'email'    => 'orphan-profil@example.com',
            'password' => Hash::make('Password123'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);

        $this->actingAs($orphanUser)
            ->get('/profile-ptw')
            ->assertOk()
            ->assertSee('Profil &amp; Keamanan', false)
            ->assertSee('Menunggu Verifikasi');

        $this->actingAs($orphanUser)
            ->post('/profile-ptw/update', [
                'name'            => 'Pemilik Baru',
                'nomor_telepon'   => '081299998888',
                'nama_organisasi' => 'Wisata Baru',
                'alamat_bisnis'   => 'Jl. Baru No. 1, Yogyakarta',
            ])
            ->assertRedirect(route('ptw.profil.index'));

        $this->assertDatabaseHas('pemilik_tempat_wisata', [
            'id_user'         => $orphanUser->id_user,
            'nama_organisasi' => 'Wisata Baru',
            'alamat_bisnis'   => 'Jl. Baru No. 1, Yogyakarta',
            'nomor_telepon'   => '081299998888',
        ]);
    }
}
