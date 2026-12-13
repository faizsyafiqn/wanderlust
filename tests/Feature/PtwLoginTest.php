<?php

namespace Tests\Feature;

use App\Models\PemilikTempatWisata;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PtwLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestSchema();
    }

    private function createTestSchema(): void
    {
        Schema::dropIfExists('topups');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('tiket_tempat_wisata');
        Schema::dropIfExists('tempat_wisata');
        Schema::dropIfExists('pemilik_tempat_wisata');
        Schema::dropIfExists('users');

        Schema::create('topups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->integer('nominal')->default(0);
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('foto_profil')->nullable();
            $table->string('password');
            $table->text('bio')->nullable();
            $table->string('role');
            $table->string('google_id')->nullable();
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
            $table->string('status')->default('approved');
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

    public function test_active_ptw_with_approved_verification_can_login_and_access_dashboard(): void
    {
        $user = User::create([
            'name'     => 'PTW Disetujui',
            'email'    => 'approved-ptw@example.com',
            'password' => Hash::make('Secret123!'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);

        PemilikTempatWisata::create([
            'id_user'         => $user->id_user,
            'nama_organisasi' => 'Taman Wisata Indah',
            'alamat_bisnis'   => 'Jl. Wisata No. 1, Bandung',
            'status_akun'     => 'disetujui',
        ]);

        $response = $this->post(route('login.auth'), [
            'email'    => 'approved-ptw@example.com',
            'password' => 'Secret123!',
        ]);

        $response->assertRedirect(route('dashboard.ptw'));
        $this->assertAuthenticatedAs($user);

        $dashboard = $this->get(route('dashboard.ptw'));
        $dashboard->assertOk();
        $dashboard->assertSee('Status Mitra: Disetujui');
        $dashboard->assertDontSee('Verifikasi Mitra Ditolak');
    }

    public function test_active_ptw_with_rejected_verification_can_login_and_sees_clear_banner_and_can_resubmit(): void
    {
        $user = User::create([
            'name'     => 'Izdihar Student',
            'email'    => 'izdihar@gmail.com',
            'password' => Hash::make('PasswordIzdihar123'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);

        $ptw = PemilikTempatWisata::create([
            'id_user'          => $user->id_user,
            'nama_organisasi'  => '-',
            'alamat_bisnis'    => '-',
            'status_akun'      => 'rejected',
            'alasan_penolakan' => 'Data organisasi dan alamat bisnis belum dilengkapi.',
        ]);

        $loginResponse = $this->post(route('login.auth'), [
            'email'    => 'izdihar@gmail.com',
            'password' => 'PasswordIzdihar123',
        ]);

        $loginResponse->assertRedirect(route('dashboard.ptw'));
        $this->assertAuthenticatedAs($user);

        $dashboard = $this->get(route('dashboard.ptw'));
        $dashboard->assertOk();
        $dashboard->assertSee('Status Mitra: Ditolak');
        $dashboard->assertSee('Verifikasi Mitra Ditolak');
        $dashboard->assertSee('Data organisasi dan alamat bisnis belum dilengkapi.');
        $dashboard->assertSee(route('ptw.profil.index'), false);

        // Sensitive destination publishing is gated with a clear warning redirecting to profile
        $createProperty = $this->get(route('ptw.wisata.create'));
        $createProperty->assertRedirect(route('ptw.profil.index'));
        $createProperty->assertSessionHas('warning');

        // Completing organization details on profile resubmits verification to pending
        $resubmit = $this->followingRedirects()->post(route('ptw.profil.update'), [
            'name'            => 'Izdihar Student',
            'nomor_telepon'   => '081234567890',
            'nama_organisasi' => 'Wisata Alam Izdihar',
            'alamat_bisnis'   => 'Jl. Dago Pakar No. 10, Bandung',
        ]);

        $resubmit->assertOk();
        $resubmit->assertSee('Pengajuan verifikasi ulang Anda telah dikirim ke admin.');

        $ptw->refresh();
        $this->assertSame('pending', $ptw->status_akun);
        $this->assertNull($ptw->alasan_penolakan);
    }

    public function test_active_ptw_with_pending_or_missing_ptw_profile_can_login_safely(): void
    {
        $orphanUser = User::create([
            'name'     => 'PTW Tanpa Profil',
            'email'    => 'orphan-login@example.com',
            'password' => Hash::make('Secret123!'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);

        $response = $this->post(route('login.auth'), [
            'email'    => 'orphan-login@example.com',
            'password' => 'Secret123!',
        ]);

        $response->assertRedirect(route('dashboard.ptw'));
        $this->assertAuthenticatedAs($orphanUser);

        $dashboard = $this->get(route('dashboard.ptw'));
        $dashboard->assertOk();
        $dashboard->assertSee('Akun Mitra Menunggu Verifikasi');
        $dashboard->assertSee('Data organisasi/instansi Anda belum lengkap.');
        $dashboard->assertDontSee('/buat-profil-ptw');
    }

    public function test_suspended_ptw_is_rejected_with_visible_error_on_login_page(): void
    {
        User::create([
            'name'               => 'PTW Suspended',
            'email'              => 'suspended-ptw@example.com',
            'password'           => Hash::make('Secret123!'),
            'role'               => 'pemilik',
            'status'             => 'suspended',
            'alasan_pemblokiran' => 'Pelanggaran kebijakan mitra.',
        ]);

        $response = $this->followingRedirects()->post(route('login.auth'), [
            'email'    => 'suspended-ptw@example.com',
            'password' => 'Secret123!',
        ]);

        $response->assertOk();
        $this->assertGuest();
        $response->assertSee('Akun Anda ditangguhkan karena: Pelanggaran kebijakan mitra.');
    }

    public function test_mixed_case_email_and_role_can_login_as_ptw(): void
    {
        $user = User::create([
            'name'     => 'Izdihar Mixed Case',
            'email'    => 'izdihar@gmail.com',
            'password' => Hash::make('Secret123!'),
            'role'     => 'Pemilik',
            'status'   => 'Aktif',
        ]);

        PemilikTempatWisata::create([
            'id_user'         => $user->id_user,
            'nama_organisasi' => 'Taman Mixed Case',
            'alamat_bisnis'   => 'Jl. Asia Afrika No. 8, Bandung',
            'status_akun'     => 'approved',
        ]);

        $response = $this->post(route('login.auth'), [
            'email'    => '  Izdihar@Gmail.COM  ',
            'password' => 'Secret123!',
        ]);

        $response->assertRedirect(route('dashboard.ptw'));
        $this->assertAuthenticatedAs($user);

        $this->get(route('dashboard.ptw'))->assertOk();
        $this->get(route('ptw.profil.index'))->assertOk()->assertSee('Disetujui');
    }

    public function test_wrong_password_displays_visible_validation_error_on_login(): void
    {
        User::create([
            'name'     => 'Izdihar Student',
            'email'    => 'izdihar@gmail.com',
            'password' => Hash::make('CorrectPass123'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);

        $response = $this->followingRedirects()->post(route('login.auth'), [
            'email'    => 'Izdihar@gmail.com',
            'password' => 'WrongPass999',
        ]);

        $response->assertOk();
        $this->assertGuest();
        $response->assertSee('Email atau password salah.');
    }

    public function test_login_view_renders_session_error_warning_and_status_alerts(): void
    {
        $this->withSession(['error' => 'Sesi login berakhir.'])
            ->get(route('login'))
            ->assertOk()
            ->assertSee('Sesi login berakhir.');

        $this->withSession(['warning' => 'Silakan masuk terlebih dahulu.'])
            ->get(route('login'))
            ->assertOk()
            ->assertSee('Silakan masuk terlebih dahulu.');

        $this->withSession(['status' => 'Password berhasil direset.'])
            ->get(route('login'))
            ->assertOk()
            ->assertSee('Password berhasil direset.');
    }

    public function test_admin_mitra_verification_page_displays_disetujui_as_approved_not_rejected(): void
    {
        $approvedUser = User::create([
            'name'     => 'Mitra Approved',
            'email'    => 'mitra-approved@example.com',
            'password' => Hash::make('Secret123!'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);

        PemilikTempatWisata::create([
            'id_user'         => $approvedUser->id_user,
            'nama_organisasi' => 'Wisata Disetujui',
            'alamat_bisnis'   => 'Jl. Disetujui No. 1',
            'status_akun'     => 'disetujui',
        ]);

        $rejectedUser = User::create([
            'name'     => 'Mitra Rejected',
            'email'    => 'mitra-rejected@example.com',
            'password' => Hash::make('Secret123!'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);

        PemilikTempatWisata::create([
            'id_user'          => $rejectedUser->id_user,
            'nama_organisasi'  => '-',
            'alamat_bisnis'    => '-',
            'status_akun'      => 'ditolak',
            'alasan_penolakan' => 'Dokumen legalitas belum diunggah.',
        ]);

        $approvedShow = $this->get(route('admin.mitra.verification.show', $approvedUser->id_user));
        $approvedShow->assertOk();
        $approvedShow->assertSee('Approved');
        $approvedShow->assertSee('Mitra ini telah <strong class="text-emerald-600">disetujui</strong>.', false);
        $approvedShow->assertDontSee('Mitra ini telah <strong class="text-rose-600">ditolak</strong>.', false);

        $rejectedShow = $this->get(route('admin.mitra.verification.show', $rejectedUser->id_user));
        $rejectedShow->assertOk();
        $rejectedShow->assertSee('Rejected');
        $rejectedShow->assertSee('Mitra ini telah <strong class="text-rose-600">ditolak</strong>.', false);
        $rejectedShow->assertSee('Dokumen legalitas belum diunggah.');
    }
}
