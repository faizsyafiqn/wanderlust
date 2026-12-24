<?php

namespace Tests\Feature;

use App\Models\Administrator;
use App\Models\Topup;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WisatawanTopupTest extends TestCase
{
    private User $adminUser;
    private User $wisatawanUser;
    private User $otherWisatawanUser;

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
            $table->bigInteger('saldo')->default(0);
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
            $table->unsignedBigInteger('id_user');
            $table->bigInteger('nominal');
            $table->string('metode_pembayaran');
            $table->string('status')->default('pending');
            $table->text('alasan_penolakan')->nullable();
            $table->string('kode_pembayaran');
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
            'name'     => 'Admin Utama',
            'email'    => 'admin@wanderlust.test',
            'password' => Hash::make('Admin12345'),
            'role'     => 'admin',
            'status'   => 'aktif',
        ]);

        Administrator::create([
            'id_user' => $this->adminUser->id_user,
            'nip'     => '199001012020011001',
            'jabatan' => 'Super Admin',
        ]);

        $this->wisatawanUser = User::create([
            'name'     => 'Siti Wisatawan',
            'email'    => 'siti@wanderlust.test',
            'password' => Hash::make('Wisatawan123'),
            'role'     => 'wisatawan',
            'status'   => 'aktif',
        ]);
        $this->wisatawanUser->saldo = 100000;
        $this->wisatawanUser->save();

        $this->otherWisatawanUser = User::create([
            'name'     => 'Budi Wisatawan',
            'email'    => 'budi@wanderlust.test',
            'password' => Hash::make('Wisatawan123'),
            'role'     => 'wisatawan',
            'status'   => 'aktif',
        ]);
        $this->otherWisatawanUser->saldo = 50000;
        $this->otherWisatawanUser->save();
    }

    public function test_application_timezone_is_set_to_asia_jakarta_and_timestamps_render_in_wib(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('Asia/Jakarta', date_default_timezone_get());

        $topup = Topup::create([
            'id_user'           => $this->wisatawanUser->id_user,
            'nominal'           => 50000,
            'metode_pembayaran' => 'QRIS/E-Wallet',
            'status'            => 'pending',
            'kode_pembayaran'   => '8807002111222',
        ]);

        $expectedWib = $topup->created_at->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';

        $indexResponse = $this->actingAs($this->wisatawanUser)
            ->get(route('topup.index'));

        $indexResponse->assertOk();
        $indexResponse->assertSee($expectedWib);
    }

    public function test_admin_topup_verification_routes_and_sidebar_menu_are_completely_removed(): void
    {
        $this->assertFalse(Route::has('admin.topup.index'));
        $this->assertFalse(Route::has('admin.topup.approve'));
        $this->assertFalse(Route::has('admin.topup.reject'));

        $this->actingAs($this->adminUser)
            ->get('/admin/verifikasi-topup')
            ->assertNotFound();

        $this->actingAs($this->adminUser)
            ->post('/admin/verifikasi-topup/1/approve')
            ->assertNotFound();

        $this->actingAs($this->adminUser)
            ->post('/admin/verifikasi-topup/1/reject')
            ->assertNotFound();

        $adminPortalResponse = $this->actingAs($this->adminUser)
            ->get('/admin/profil');

        $adminPortalResponse->assertOk();
        $adminPortalResponse->assertDontSee('Verifikasi Top-up');
        $adminPortalResponse->assertDontSee('/admin/verifikasi-topup');
    }

    public function test_topup_index_renders_fixed_quick_pick_highlights_limits_and_methods(): void
    {
        $response = $this->actingAs($this->wisatawanUser)->get(route('topup.index'));

        $response->assertOk();
        $response->assertSee('Rp 100.000');
        $response->assertSee('max="10000000"', false);
        $response->assertSee('Minimal Rp 10.000 • Maksimal Rp 10.000.000 per transaksi');
        $response->assertSee('nominal === 10000 ?', false);
        $response->assertSee('nominal === 50000 ?', false);
        $response->assertSee('nominal === 100000 ?', false);
        $response->assertDontSee('nominal === 250000 ?', false);
        $response->assertSee('Transfer Bank');
        $response->assertSee('QRIS/E-Wallet');
        $response->assertSee('Alfamart/Indomaret');
    }

    public function test_store_rejects_invalid_nominal_and_invalid_payment_method(): void
    {
        // Nominal < Rp 10.000
        $belowMin = $this->actingAs($this->wisatawanUser)
            ->from(route('topup.index'))
            ->post(route('topup.store'), [
                'nominal'           => 9999,
                'metode_pembayaran' => 'QRIS/E-Wallet',
            ]);

        $belowMin->assertRedirect(route('topup.index'));
        $belowMin->assertSessionHasErrors('nominal');
        $this->assertDatabaseCount('topups', 0);

        // Nominal > Rp 10.000.000
        $aboveMax = $this->actingAs($this->wisatawanUser)
            ->from(route('topup.index'))
            ->post(route('topup.store'), [
                'nominal'           => 10000001,
                'metode_pembayaran' => 'Transfer Bank',
            ]);

        $aboveMax->assertRedirect(route('topup.index'));
        $aboveMax->assertSessionHasErrors('nominal');
        $this->assertDatabaseCount('topups', 0);

        // Invalid payment method
        $invalidMethod = $this->actingAs($this->wisatawanUser)
            ->from(route('topup.index'))
            ->post(route('topup.store'), [
                'nominal'           => 50000,
                'metode_pembayaran' => 'Crypto Wallet',
            ]);

        $invalidMethod->assertRedirect(route('topup.index'));
        $invalidMethod->assertSessionHasErrors('metode_pembayaran');
        $this->assertDatabaseCount('topups', 0);
    }

    public function test_wisatawan_can_create_topup_orders_for_all_methods_with_clean_instructions(): void
    {
        $cases = [
            [
                'method'            => 'QRIS/E-Wallet',
                'nominal'           => 50000,
                'expected_label'    => 'Kode Pembayaran QRIS / E-Wallet',
                'expected_step'     => 'Scan QRIS',
            ],
            [
                'method'            => 'Transfer Bank',
                'nominal'           => 150000,
                'expected_label'    => 'Virtual Account (Mandiri)',
                'expected_step'     => 'Multi Payment',
            ],
            [
                'method'            => 'Alfamart/Indomaret',
                'nominal'           => 75000,
                'expected_label'    => 'Kode Pembayaran Alfamart / Indomaret',
                'expected_step'     => 'Wanderlust Top-up',
            ],
        ];

        foreach ($cases as $case) {
            $storeResponse = $this->actingAs($this->wisatawanUser)
                ->post(route('topup.store'), [
                    'nominal'           => $case['nominal'],
                    'metode_pembayaran' => $case['method'],
                ]);

            $topup = Topup::latest('id')->first();
            $this->assertNotNull($topup);
            $this->assertSame('pending', $topup->status);
            $this->assertSame($case['method'], $topup->metode_pembayaran);
            $this->assertSame($case['nominal'], (int) $topup->nominal);

            $storeResponse->assertRedirect(route('topup.show', $topup->id));
            $storeResponse->assertSessionHas(
                'success',
                'Pesanan top-up berhasil dibuat. Silakan selesaikan pembayaran untuk menambah saldo secara otomatis.'
            );

            $showResponse = $this->actingAs($this->wisatawanUser)
                ->get(route('topup.show', $topup->id));

            $showResponse->assertOk();
            $showResponse->assertSee($case['expected_label']);
            $showResponse->assertSee($case['expected_step']);
            $showResponse->assertSee($topup->kode_pembayaran);
            $showResponse->assertSee('Menunggu Pembayaran');
            $showResponse->assertSee('Konfirmasi Pembayaran (Otomatis)');
            $showResponse->assertSee('Kembali ke Top-up Saldo');
            $showResponse->assertDontSee('**');
            $showResponse->assertDontSee('unggah screenshot kode ini');

            if ($case['method'] === 'QRIS/E-Wallet') {
                $showResponse->assertSee('https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=6&data=' . urlencode($topup->kode_pembayaran));
                $showResponse->assertSee('Pindai QRIS melalui E-Wallet atau M-Banking');
                $showResponse->assertSee('Pilih menu <strong class="text-gray-900">Scan QRIS</strong> atau <strong class="text-gray-900">Bayar</strong>.', false);
                $showResponse->assertSee('Arahkan kamera ke <strong class="text-gray-900">kode QRIS di atas</strong>', false);
            } else {
                $showResponse->assertDontSee('api.qrserver.com/v1/create-qr-code/');
                $showResponse->assertDontSee('Pindai QRIS melalui E-Wallet atau M-Banking');
            }
        }
    }

    public function test_automatic_payment_confirmation_updates_status_and_balance_idempotently(): void
    {
        $topup = Topup::create([
            'id_user'           => $this->wisatawanUser->id_user,
            'nominal'           => 250000,
            'metode_pembayaran' => 'QRIS/E-Wallet',
            'status'            => 'pending',
            'kode_pembayaran'   => '8807002123456',
        ]);

        // First confirmation: marks success and increments balance once
        $firstVerify = $this->actingAs($this->wisatawanUser)
            ->post(route('topup.verify', $topup->id));

        $firstVerify->assertRedirect(route('topup.show', $topup->id));
        $firstVerify->assertSessionHas(
            'success',
            'Pembayaran berhasil dikonfirmasi otomatis! Saldo Wanderlust Pay Anda telah bertambah sebesar Rp 250.000.'
        );

        $topup->refresh();
        $this->wisatawanUser->refresh();

        $this->assertSame('success', $topup->status);
        $this->assertSame(350000, (int) $this->wisatawanUser->saldo);

        // Show page after success: green badge, summary, no confirm button
        $showAfterSuccess = $this->actingAs($this->wisatawanUser)
            ->get(route('topup.show', $topup->id));

        $showAfterSuccess->assertOk();
        $showAfterSuccess->assertSee('Pembayaran Berhasil');
        $showAfterSuccess->assertSee('Saldo Wanderlust Pay telah ditambahkan secara otomatis.');
        $showAfterSuccess->assertSee('WIB');
        $showAfterSuccess->assertSee('Kembali ke Top-up Saldo');
        $showAfterSuccess->assertSee('Kembali ke Beranda');
        $showAfterSuccess->assertDontSee('Konfirmasi Pembayaran (Otomatis)');
        $showAfterSuccess->assertDontSee(route('topup.verify', $topup->id));
        $showAfterSuccess->assertDontSee('api.qrserver.com/v1/create-qr-code/');
        $showAfterSuccess->assertDontSee('Pindai QRIS melalui E-Wallet atau M-Banking');

        // Second confirmation: idempotent, balance must NOT increase again
        $secondVerify = $this->actingAs($this->wisatawanUser)
            ->post(route('topup.verify', $topup->id));

        $secondVerify->assertRedirect(route('topup.show', $topup->id));
        $secondVerify->assertSessionHas('info', 'Transaksi top-up ini sudah berhasil diproses sebelumnya.');

        $this->wisatawanUser->refresh();
        $this->assertSame(350000, (int) $this->wisatawanUser->saldo);
    }

    public function test_failed_historical_topup_cannot_be_verified_and_hides_confirm_button(): void
    {
        $failedTopup = Topup::create([
            'id_user'           => $this->wisatawanUser->id_user,
            'nominal'           => 50000,
            'metode_pembayaran' => 'E-Wallet',
            'status'            => 'failed',
            'alasan_penolakan'  => 'Bukti transfer kedaluwarsa.',
            'kode_pembayaran'   => '8807002999999',
        ]);

        $showFailed = $this->actingAs($this->wisatawanUser)
            ->get(route('topup.show', $failedTopup->id));

        $showFailed->assertOk();
        $showFailed->assertSee('Dibatalkan / Gagal');
        $showFailed->assertSee('Bukti transfer kedaluwarsa.');
        $showFailed->assertSee('WIB');
        $showFailed->assertDontSee('Konfirmasi Pembayaran (Otomatis)');
        $showFailed->assertDontSee('api.qrserver.com/v1/create-qr-code/');
        $showFailed->assertDontSee('Pindai QRIS melalui E-Wallet atau M-Banking');

        $verifyFailed = $this->actingAs($this->wisatawanUser)
            ->post(route('topup.verify', $failedTopup->id));

        $verifyFailed->assertRedirect(route('topup.index'));
        $verifyFailed->assertSessionHas('error', 'Transaksi top-up ini sudah tidak berlaku.');

        $this->wisatawanUser->refresh();
        $this->assertSame(100000, (int) $this->wisatawanUser->saldo);
    }

    public function test_other_wisatawan_cannot_view_or_verify_another_users_topup(): void
    {
        $topup = Topup::create([
            'id_user'           => $this->wisatawanUser->id_user,
            'nominal'           => 100000,
            'metode_pembayaran' => 'Transfer Bank',
            'status'            => 'pending',
            'kode_pembayaran'   => '8807002654321',
        ]);

        $this->actingAs($this->otherWisatawanUser)
            ->get(route('topup.show', $topup->id))
            ->assertForbidden();

        $this->actingAs($this->otherWisatawanUser)
            ->post(route('topup.verify', $topup->id))
            ->assertForbidden();

        $topup->refresh();
        $this->wisatawanUser->refresh();
        $this->otherWisatawanUser->refresh();

        $this->assertSame('pending', $topup->status);
        $this->assertSame(100000, (int) $this->wisatawanUser->saldo);
        $this->assertSame(50000, (int) $this->otherWisatawanUser->saldo);
    }
}
