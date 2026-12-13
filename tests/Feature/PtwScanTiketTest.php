<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use App\Models\PemilikTempatWisata;
use App\Models\TempatWisata;
use App\Models\TiketTempatWisata;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Wisatawan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PtwScanTiketTest extends TestCase
{
    private User $ptwUserA;
    private PemilikTempatWisata $ptwA;
    private TempatWisata $venueA;
    private TiketTempatWisata $ticketA;

    private User $ptwUserB;
    private PemilikTempatWisata $ptwB;
    private TempatWisata $venueB;
    private TiketTempatWisata $ticketB;

    private User $wisatawanUser;
    private Wisatawan $wisatawan;
    private User $adminUser;

    private Transaksi $trxAValid;
    private Transaksi $trxAPending;
    private Transaksi $trxAFailed;
    private Transaksi $trxBValid;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestSchema();
        $this->seedTestData();
    }

    private function createTestSchema(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('tiket_tempat_wisata');
        Schema::dropIfExists('tempat_wisata');
        Schema::dropIfExists('pemilik_tempat_wisata');
        Schema::dropIfExists('wisatawan');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role');
            $table->string('foto_profil')->nullable();
            $table->text('bio')->nullable();
            $table->string('status')->default('aktif');
            $table->text('alasan_pemblokiran')->nullable();
            $table->timestamps();
        });

        Schema::create('pemilik_tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user');
            $table->string('jabatan')->nullable();
            $table->string('nama_organisasi');
            $table->string('alamat_bisnis')->default('Jl. Contoh');
            $table->string('status_akun')->default('approved');
            $table->timestamps();
        });

        Schema::create('wisatawan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user');
            $table->string('status_akun')->default('aktif');
            $table->timestamps();
        });

        Schema::create('tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pemilik_id');
            $table->string('nama_tempat');
            $table->string('kategori')->default('Alam');
            $table->string('lokasi_kota')->default('Bandung');
            $table->text('alamat_lengkap')->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_tiket_mulai', 10, 2)->default(50000);
            $table->string('status')->default('approved');
            $table->timestamps();
        });

        Schema::create('tiket_tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tempat_wisata_id');
            $table->string('nama_tiket');
            $table->integer('harga');
            $table->integer('jumlah');
            $table->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wisatawan_id');
            $table->unsignedBigInteger('tiket_id');
            $table->integer('jumlah_tiket');
            $table->string('status_transaksi')->default('menunggu_verifikasi');
            $table->dateTime('tanggal_transaksi');
            $table->integer('total_harga');
            $table->string('kode_transaksi')->unique();
            $table->text('catatan_transaksi')->nullable();
            $table->timestamps();
        });

        // Apply the actual scan tracking migration to verify it works cleanly up & down
        $migration = require database_path('migrations/2026_12_06_000001_add_scan_tracking_to_transaksi_table.php');
        $migration->up();

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaksi_id');
            $table->date('tanggal_bayar');
            $table->integer('jumlah_pembayaran');
            $table->string('metode_pembayaran');
            $table->string('status_pembayaran')->default('menunggu_verifikasi');
            $table->string('bukti_pembayaran')->nullable();
            $table->timestamps();
        });
    }

    private function seedTestData(): void
    {
        $this->wisatawanUser = User::create([
            'name' => 'Rina Wisatawan',
            'email' => 'rina@example.com',
            'password' => Hash::make('password'),
            'role' => 'wisatawan',
            'status' => 'aktif',
        ]);

        $this->wisatawan = Wisatawan::create([
            'id_user' => $this->wisatawanUser->id_user,
        ]);

        $this->adminUser = User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin-scan@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        // PTW A
        $this->ptwUserA = User::create([
            'name' => 'Pemilik Alpha',
            'email' => 'scan-ptwa@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->ptwA = PemilikTempatWisata::create([
            'id_user' => $this->ptwUserA->id_user,
            'nama_organisasi' => 'Alpha Wisata',
            'alamat_bisnis' => 'Bandung',
        ]);

        $this->venueA = TempatWisata::create([
            'pemilik_id' => $this->ptwA->id,
            'nama_tempat' => 'Taman Langit Alpha',
            'kategori' => 'Alam',
            'lokasi_kota' => 'Bandung',
            'harga_tiket_mulai' => 60000,
        ]);

        $this->ticketA = TiketTempatWisata::create([
            'tempat_wisata_id' => $this->venueA->id,
            'nama_tiket' => 'Tiket Terusan Dewasa',
            'harga' => 60000,
            'jumlah' => 50,
        ]);

        // PTW B
        $this->ptwUserB = User::create([
            'name' => 'Pemilik Beta',
            'email' => 'scan-ptwb@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->ptwB = PemilikTempatWisata::create([
            'id_user' => $this->ptwUserB->id_user,
            'nama_organisasi' => 'Beta Wisata',
            'alamat_bisnis' => 'Bali',
        ]);

        $this->venueB = TempatWisata::create([
            'pemilik_id' => $this->ptwB->id,
            'nama_tempat' => 'Pantai Rahasia Beta',
            'kategori' => 'Pantai',
            'lokasi_kota' => 'Bali',
            'harga_tiket_mulai' => 90000,
        ]);

        $this->ticketB = TiketTempatWisata::create([
            'tempat_wisata_id' => $this->venueB->id,
            'nama_tiket' => 'Tiket VIP Beta',
            'harga' => 90000,
            'jumlah' => 40,
        ]);

        // 1. Valid paid ticket for PTW A
        $this->trxAValid = Transaksi::create([
            'wisatawan_id' => $this->wisatawan->id,
            'tiket_id' => $this->ticketA->id,
            'jumlah_tiket' => 3,
            'status_transaksi' => 'berhasil',
            'tanggal_transaksi' => now(),
            'total_harga' => 180000,
            'kode_transaksi' => 'TRX-VALID001',
            'catatan_transaksi' => 'Pembayaran terverifikasi',
        ]);

        Pembayaran::create([
            'transaksi_id' => $this->trxAValid->id,
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_pembayaran' => 180000,
            'metode_pembayaran' => 'QRIS',
            'status_pembayaran' => 'berhasil',
        ]);

        // 2. Pending ticket for PTW A
        $this->trxAPending = Transaksi::create([
            'wisatawan_id' => $this->wisatawan->id,
            'tiket_id' => $this->ticketA->id,
            'jumlah_tiket' => 2,
            'status_transaksi' => 'menunggu_verifikasi',
            'tanggal_transaksi' => now(),
            'total_harga' => 120000,
            'kode_transaksi' => 'TRX-PEND0002',
            'catatan_transaksi' => 'Menunggu verifikasi pembayaran',
        ]);

        Pembayaran::create([
            'transaksi_id' => $this->trxAPending->id,
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_pembayaran' => 120000,
            'metode_pembayaran' => 'Transfer Bank',
            'status_pembayaran' => 'menunggu_verifikasi',
        ]);

        // 3. Failed ticket for PTW A
        $this->trxAFailed = Transaksi::create([
            'wisatawan_id' => $this->wisatawan->id,
            'tiket_id' => $this->ticketA->id,
            'jumlah_tiket' => 1,
            'status_transaksi' => 'gagal',
            'tanggal_transaksi' => now(),
            'total_harga' => 60000,
            'kode_transaksi' => 'TRX-FAIL0003',
            'catatan_transaksi' => 'Bukti transfer tidak valid',
        ]);

        Pembayaran::create([
            'transaksi_id' => $this->trxAFailed->id,
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_pembayaran' => 60000,
            'metode_pembayaran' => 'E-Wallet',
            'status_pembayaran' => 'gagal',
        ]);

        // 4. Valid paid ticket for PTW B (different owner)
        $this->trxBValid = Transaksi::create([
            'wisatawan_id' => $this->wisatawan->id,
            'tiket_id' => $this->ticketB->id,
            'jumlah_tiket' => 4,
            'status_transaksi' => 'berhasil',
            'tanggal_transaksi' => now(),
            'total_harga' => 360000,
            'kode_transaksi' => 'TRX-OTHER999',
            'catatan_transaksi' => 'Pembayaran lunas',
        ]);

        Pembayaran::create([
            'transaksi_id' => $this->trxBValid->id,
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_pembayaran' => 360000,
            'metode_pembayaran' => 'Wanderlust Pay',
            'status_pembayaran' => 'berhasil',
        ]);
    }

    public function test_migration_adds_and_rolls_back_scan_columns_cleanly(): void
    {
        $this->assertTrue(Schema::hasColumn('transaksi', 'is_used'));
        $this->assertTrue(Schema::hasColumn('transaksi', 'scanned_at'));
        $this->assertTrue(Schema::hasColumn('transaksi', 'scanned_by'));

        $migration = require database_path('migrations/2026_12_06_000001_add_scan_tracking_to_transaksi_table.php');
        $migration->down();

        $this->assertFalse(Schema::hasColumn('transaksi', 'is_used'));
        $this->assertFalse(Schema::hasColumn('transaksi', 'scanned_at'));
        $this->assertFalse(Schema::hasColumn('transaksi', 'scanned_by'));

        // Re-apply cleanly
        $migration->up();
        $this->assertTrue(Schema::hasColumn('transaksi', 'is_used'));
        $this->assertTrue(Schema::hasColumn('transaksi', 'scanned_at'));
        $this->assertTrue(Schema::hasColumn('transaksi', 'scanned_by'));
    }

    public function test_scan_routes_require_auth_and_pemilik_role(): void
    {
        $this->assertTrue(Route::has('ptw.scan.index'));
        $this->assertTrue(Route::has('ptw.scan.validate'));
        $this->assertTrue(Route::has('ptw.scan.checkin'));

        $this->get(route('ptw.scan.index'))->assertRedirect(route('login'));
        $this->post(route('ptw.scan.validate'), ['kode_transaksi' => 'TRX-VALID001'])->assertRedirect(route('login'));
        $this->post(route('ptw.scan.checkin', $this->trxAValid->id))->assertRedirect(route('login'));

        $this->actingAs($this->wisatawanUser)->get(route('ptw.scan.index'))->assertForbidden();
        $this->actingAs($this->wisatawanUser)->post(route('ptw.scan.validate'), ['kode_transaksi' => 'TRX-VALID001'])->assertForbidden();
        $this->actingAs($this->wisatawanUser)->post(route('ptw.scan.checkin', $this->trxAValid->id))->assertForbidden();

        $this->actingAs($this->adminUser)->get(route('ptw.scan.index'))->assertForbidden();
        $this->actingAs($this->adminUser)->post(route('ptw.scan.validate'), ['kode_transaksi' => 'TRX-VALID001'])->assertForbidden();
        $this->actingAs($this->adminUser)->post(route('ptw.scan.checkin', $this->trxAValid->id))->assertForbidden();
    }

    public function test_ptw_dashboard_and_layout_link_to_scan_tiket_page(): void
    {
        $dashboardResponse = $this->actingAs($this->ptwUserA)->get(route('dashboard.ptw'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Scan Tiket');
        $dashboardResponse->assertSee(route('ptw.scan.index'));

        $scanResponse = $this->actingAs($this->ptwUserA)->get(route('ptw.scan.index'));
        $scanResponse->assertOk();
        $scanResponse->assertSee('Scan &amp; Validasi E-Ticket', false);
        $scanResponse->assertSee('Cek / Validasi Tiket');
        $scanResponse->assertSee('Aktifkan Kamera QR');
        $scanResponse->assertSee('Taman Langit Alpha');
        $scanResponse->assertDontSee('Pantai Rahasia Beta');
    }

    public function test_ptw_can_validate_valid_ticket_with_trimmed_lowercase_code_and_check_in_once(): void
    {
        // Step 1: Validate using untrimmed lowercase input -> should normalize & show full details + check-in button
        $validateResponse = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.validate'), [
                'kode_transaksi' => '   trx-valid001   ',
            ]);

        $validateResponse->assertOk();
        $validateResponse->assertSee('data-scan-status="valid_ready"', false);
        $validateResponse->assertSee('Tiket Valid — Siap Digunakan');
        $validateResponse->assertSee('TRX-VALID001');
        $validateResponse->assertSee('Rina Wisatawan');
        $validateResponse->assertSee('Taman Langit Alpha');
        $validateResponse->assertSee('Tiket Terusan Dewasa');
        $validateResponse->assertSee('3 Orang (Pax)');
        $validateResponse->assertSee('QRIS');
        $validateResponse->assertSee('Status: Berhasil (Lunas)');
        $validateResponse->assertSee(route('ptw.scan.checkin', $this->trxAValid->id), false);

        // Ticket must still be unused until confirmed
        $this->trxAValid->refresh();
        $this->assertFalse($this->trxAValid->isUsed());
        $this->assertNull($this->trxAValid->scanned_at);

        // Step 2: Confirm Check-In
        $checkInResponse = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.checkin', $this->trxAValid->id));

        $checkInResponse->assertOk();
        $checkInResponse->assertSee('data-scan-status="checked_in"', false);
        $checkInResponse->assertSee('Check-In Berhasil');
        $checkInResponse->assertSee('TRX-VALID001');

        $this->trxAValid->refresh();
        $this->assertTrue($this->trxAValid->isUsed());
        $this->assertTrue($this->trxAValid->is_used);
        $this->assertNotNull($this->trxAValid->scanned_at);
        $this->assertSame($this->ptwUserA->id_user, $this->trxAValid->scanned_by);
        $firstScannedAt = $this->trxAValid->scanned_at->toDateTimeString();

        // Step 3: Re-validating the same code must flag it as already used (single-use 1x kunjungan)
        $reValidateResponse = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.validate'), [
                'kode_transaksi' => 'TRX-VALID001',
            ]);

        $reValidateResponse->assertOk();
        $reValidateResponse->assertSee('data-scan-status="already_used"', false);
        $reValidateResponse->assertSee('Tiket Sudah Digunakan');
        $reValidateResponse->assertDontSee('Konfirmasi Masuk / Tandai Tiket Digunakan');

        // Step 4: Direct second check-in POST must also reject and preserve original timestamp
        $secondCheckIn = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.checkin', $this->trxAValid->id));

        $secondCheckIn->assertOk();
        $secondCheckIn->assertSee('data-scan-status="already_used"', false);
        $this->assertSame($firstScannedAt, $this->trxAValid->fresh()->scanned_at->toDateTimeString());
    }

    public function test_auto_checkin_mode_marks_valid_ticket_used_immediately_and_blocks_reuse(): void
    {
        $firstScan = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.validate'), [
                'kode_transaksi' => 'trx-valid001',
                'auto_checkin' => '1',
            ]);

        $firstScan->assertOk();
        $firstScan->assertSee('data-scan-status="checked_in"', false);
        $firstScan->assertSee('Tiket Valid &amp; Check-In Berhasil', false);

        $this->trxAValid->refresh();
        $this->assertTrue($this->trxAValid->isUsed());

        // Second auto check-in attempt must flag as already used
        $secondScan = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.validate'), [
                'kode_transaksi' => 'TRX-VALID001',
                'auto_checkin' => '1',
            ]);

        $secondScan->assertOk();
        $secondScan->assertSee('data-scan-status="already_used"', false);
        $secondScan->assertSee('Tiket Sudah Digunakan');
    }

    public function test_ptw_cannot_validate_or_checkin_another_ptws_ticket(): void
    {
        // PTW A scans PTW B's valid ticket -> rejected and must NOT leak PTW B's destination/ticket details
        $response = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.validate'), [
                'kode_transaksi' => 'TRX-OTHER999',
                'auto_checkin' => '1',
            ]);

        $response->assertOk();
        $response->assertSee('data-scan-status="forbidden_venue"', false);
        $response->assertSee('Tiket Bukan Milik Destinasi Anda');
        $response->assertDontSee('Pantai Rahasia Beta');
        $response->assertDontSee('Tiket VIP Beta');
        $response->assertDontSee('Rina Wisatawan');

        // PTW B's ticket must remain untouched/unused
        $this->assertFalse($this->trxBValid->fresh()->isUsed());

        // Direct check-in POST to PTW B's transaction ID must return 403 Forbidden
        $this->actingAs($this->ptwUserA)
            ->post(route('ptw.scan.checkin', $this->trxBValid->id))
            ->assertForbidden();

        $this->assertFalse($this->trxBValid->fresh()->isUsed());
    }

    public function test_unknown_pending_and_failed_tickets_are_rejected_clearly(): void
    {
        // 1. Not found
        $notFound = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.validate'), [
                'kode_transaksi' => 'TRX-DOESNOTEXIST',
            ]);

        $notFound->assertOk();
        $notFound->assertSee('data-scan-status="not_found"', false);
        $notFound->assertSee('Kode Tiket Tidak Ditemukan');

        // 2. Pending verification
        $pending = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.validate'), [
                'kode_transaksi' => 'TRX-PEND0002',
                'auto_checkin' => '1',
            ]);

        $pending->assertOk();
        $pending->assertSee('data-scan-status="pending_payment"', false);
        $pending->assertSee('Pembayaran Belum Diverifikasi');
        $pending->assertDontSee('Konfirmasi Masuk / Tandai Tiket Digunakan');
        $this->assertFalse($this->trxAPending->fresh()->isUsed());

        // Direct check-in on pending ticket must not mark it used
        $pendingCheckIn = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.checkin', $this->trxAPending->id));

        $pendingCheckIn->assertOk();
        $pendingCheckIn->assertSee('data-scan-status="pending_payment"', false);
        $this->assertFalse($this->trxAPending->fresh()->isUsed());

        // 3. Failed transaction
        $failed = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.validate'), [
                'kode_transaksi' => 'TRX-FAIL0003',
                'auto_checkin' => '1',
            ]);

        $failed->assertOk();
        $failed->assertSee('data-scan-status="failed_payment"', false);
        $failed->assertSee('Tiket Tidak Valid (Transaksi Gagal)');
        $failed->assertSee('Bukti transfer tidak valid');
        $failed->assertDontSee('Konfirmasi Masuk / Tandai Tiket Digunakan');
        $this->assertFalse($this->trxAFailed->fresh()->isUsed());

        // Direct check-in on failed ticket must not mark it used
        $failedCheckIn = $this->actingAs($this->ptwUserA)
            ->followingRedirects()
            ->post(route('ptw.scan.checkin', $this->trxAFailed->id));

        $failedCheckIn->assertOk();
        $failedCheckIn->assertSee('data-scan-status="failed_payment"', false);
        $this->assertFalse($this->trxAFailed->fresh()->isUsed());
    }

    public function test_pemilik_without_ptw_profile_is_handled_safely(): void
    {
        $orphanPtw = User::create([
            'name' => 'Pemilik Baru',
            'email' => 'orphan-scan@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->actingAs($orphanPtw)
            ->get(route('ptw.scan.index'))
            ->assertRedirect(route('dashboard.ptw'));

        $this->actingAs($orphanPtw)
            ->post(route('ptw.scan.validate'), ['kode_transaksi' => 'TRX-VALID001'])
            ->assertForbidden();

        $this->actingAs($orphanPtw)
            ->post(route('ptw.scan.checkin', $this->trxAValid->id))
            ->assertForbidden();
    }

    public function test_wisatawan_eticket_remains_accessible_before_and_after_scan(): void
    {
        // Before scan
        $before = $this->actingAs($this->wisatawanUser)
            ->get(route('wisatawan.eticket', $this->trxAValid->id));
        $before->assertOk();
        $before->assertSee('TRX-VALID001');
        $before->assertSee('Taman Langit Alpha');

        // Perform check-in as PTW A
        $this->actingAs($this->ptwUserA)
            ->post(route('ptw.scan.checkin', $this->trxAValid->id))
            ->assertRedirect(route('ptw.scan.index'));

        // After scan: E-Ticket still renders without regression
        $after = $this->actingAs($this->wisatawanUser)
            ->get(route('wisatawan.eticket', $this->trxAValid->id));
        $after->assertOk();
        $after->assertSee('TRX-VALID001');
        $after->assertSee('Taman Langit Alpha');
    }
}
