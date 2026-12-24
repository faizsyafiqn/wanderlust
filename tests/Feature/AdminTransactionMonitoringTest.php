<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AdminTransactionController;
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

class AdminTransactionMonitoringTest extends TestCase
{
    private User $adminUser;
    private User $wisatawanUser;
    private Wisatawan $wisatawan;
    private User $ptwUserA;
    private PemilikTempatWisata $ptwA;
    private TempatWisata $venueA;
    private TiketTempatWisata $ticketA;
    private User $ptwUserB;
    private PemilikTempatWisata $ptwB;
    private TempatWisata $venueB;
    private TiketTempatWisata $ticketB;
    private TempatWisata $venueApprovedNoTrx;
    private TempatWisata $venuePendingNoTrx;

    private Transaksi $trxBerhasil;
    private Transaksi $trxPending;
    private Transaksi $trxGagal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestSchema();
        $this->seedTestData();
    }

    private function createTestSchema(): void
    {
        Schema::dropIfExists('topups');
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
            $table->integer('saldo')->default(0);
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
            $table->string('foto_tiket')->nullable();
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

        Schema::create('topups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('nominal');
            $table->string('metode_pembayaran')->default('Transfer Bank');
            $table->string('kode_pembayaran')->nullable();
            $table->string('status')->default('pending');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();
        });
    }

    private function seedTestData(): void
    {
        $this->adminUser = User::create([
            'name' => 'Admin Global',
            'email' => 'admin-global@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->wisatawanUser = User::create([
            'name' => 'Siti Wisatawan',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'role' => 'wisatawan',
            'status' => 'aktif',
        ]);

        $this->wisatawan = Wisatawan::create([
            'id_user' => $this->wisatawanUser->id_user,
        ]);

        // PTW Partner A
        $this->ptwUserA = User::create([
            'name' => 'Pemilik Alpha',
            'email' => 'alpha@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->ptwA = PemilikTempatWisata::create([
            'id_user' => $this->ptwUserA->id_user,
            'nama_organisasi' => 'PT Pesona Nusantara',
            'alamat_bisnis' => 'Bandung',
        ]);

        $this->venueA = TempatWisata::create([
            'pemilik_id' => $this->ptwA->id,
            'nama_tempat' => 'Kawah Putih Resort',
            'kategori' => 'Alam',
            'lokasi_kota' => 'Bandung',
            'harga_tiket_mulai' => 100000,
        ]);

        $this->ticketA = TiketTempatWisata::create([
            'tempat_wisata_id' => $this->venueA->id,
            'nama_tiket' => 'Tiket Terusan Alpha',
            'harga' => 100000,
            'jumlah' => 50,
        ]);

        // PTW Partner B
        $this->ptwUserB = User::create([
            'name' => 'Pemilik Beta',
            'email' => 'beta@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->ptwB = PemilikTempatWisata::create([
            'id_user' => $this->ptwUserB->id_user,
            'nama_organisasi' => 'CV Bahari Indah',
            'alamat_bisnis' => 'Bali',
        ]);

        $this->venueB = TempatWisata::create([
            'pemilik_id' => $this->ptwB->id,
            'nama_tempat' => 'Pantai Pandawa Club',
            'kategori' => 'Pantai',
            'lokasi_kota' => 'Bali',
            'harga_tiket_mulai' => 150000,
        ]);

        $this->ticketB = TiketTempatWisata::create([
            'tempat_wisata_id' => $this->venueB->id,
            'nama_tiket' => 'Tiket VIP Beta',
            'harga' => 150000,
            'jumlah' => 30,
        ]);

        // Approved destination with zero transactions (must still appear in destination radio filter)
        $this->venueApprovedNoTrx = TempatWisata::create([
            'pemilik_id' => $this->ptwA->id,
            'nama_tempat' => 'Curug Cikaso Asri',
            'kategori' => 'Alam',
            'lokasi_kota' => 'Sukabumi',
            'harga_tiket_mulai' => 40000,
            'status' => 'disetujui',
        ]);

        // Pending destination with zero transactions (must not clutter destination radio filter)
        $this->venuePendingNoTrx = TempatWisata::create([
            'pemilik_id' => $this->ptwB->id,
            'nama_tempat' => 'Taman Draft Pending',
            'kategori' => 'Buatan',
            'lokasi_kota' => 'Bali',
            'harga_tiket_mulai' => 25000,
            'status' => 'pending',
        ]);

        // 1. Berhasil transaction (Gross 200.000 -> Fee 20.000, Net 180.000)
        $this->trxBerhasil = Transaksi::create([
            'wisatawan_id' => $this->wisatawan->id,
            'tiket_id' => $this->ticketA->id,
            'jumlah_tiket' => 2,
            'status_transaksi' => 'berhasil',
            'tanggal_transaksi' => now(),
            'total_harga' => 200000,
            'kode_transaksi' => 'TRX-MON001',
            'catatan_transaksi' => 'Pembayaran terverifikasi',
        ]);

        Pembayaran::create([
            'transaksi_id' => $this->trxBerhasil->id,
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_pembayaran' => 200000,
            'metode_pembayaran' => 'Transfer Bank',
            'status_pembayaran' => 'berhasil',
            'bukti_pembayaran' => 'images/payments/bukti-mon1.jpg',
        ]);

        // 2. Pending transaction (Gross 300.000 -> Estimated Fee 30.000, Net 270.000)
        $this->trxPending = Transaksi::create([
            'wisatawan_id' => $this->wisatawan->id,
            'tiket_id' => $this->ticketB->id,
            'jumlah_tiket' => 2,
            'status_transaksi' => 'menunggu_verifikasi',
            'tanggal_transaksi' => now(),
            'total_harga' => 300000,
            'kode_transaksi' => 'TRX-MON002',
            'catatan_transaksi' => 'Menunggu verifikasi pembayaran',
        ]);

        Pembayaran::create([
            'transaksi_id' => $this->trxPending->id,
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_pembayaran' => 300000,
            'metode_pembayaran' => 'QRIS',
            'status_pembayaran' => 'menunggu_verifikasi',
            'bukti_pembayaran' => 'images/payments/bukti-mon2.jpg',
        ]);

        // 3. Failed transaction (Gross 150.000 -> Fee 0, Net 0)
        $this->trxGagal = Transaksi::create([
            'wisatawan_id' => $this->wisatawan->id,
            'tiket_id' => $this->ticketB->id,
            'jumlah_tiket' => 1,
            'status_transaksi' => 'gagal',
            'tanggal_transaksi' => now(),
            'total_harga' => 150000,
            'kode_transaksi' => 'TRX-MON003',
            'catatan_transaksi' => 'Bukti transfer tidak terbaca',
        ]);

        Pembayaran::create([
            'transaksi_id' => $this->trxGagal->id,
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_pembayaran' => 150000,
            'metode_pembayaran' => 'E-Wallet',
            'status_pembayaran' => 'gagal',
            'bukti_pembayaran' => 'images/payments/bukti-mon3.jpg',
        ]);
    }

    public function test_admin_monitoring_routes_are_read_only_and_ptw_routes_remain_intact(): void
    {
        $this->assertTrue(Route::has('admin.pesanan.index'));
        $this->assertFalse(Route::has('admin.pesanan.verify'));
        $this->assertFalse(Route::has('admin.pesanan.reject'));

        // PTW & Wisatawan routes remain intact
        $this->assertTrue(Route::has('ptw.transaksi.index'));
        $this->assertTrue(Route::has('ptw.transaksi.verify'));
        $this->assertTrue(Route::has('ptw.transaksi.reject'));
        $this->assertTrue(Route::has('transaksi.riwayat'));
        $this->assertTrue(Route::has('wisatawan.eticket'));

        // Legacy URL redirects authenticated admin cleanly
        $this->actingAs($this->adminUser)
            ->get('/admin/verifikasi-pembayaran')
            ->assertRedirect(route('admin.pesanan.index'));

        // Removed mutation endpoints return 404
        $this->actingAs($this->adminUser)
            ->post('/admin/verifikasi-pembayaran/' . $this->trxPending->id . '/verify')
            ->assertNotFound();

        $this->actingAs($this->adminUser)
            ->post('/admin/verifikasi-pembayaran/' . $this->trxPending->id . '/reject', [
                'alasan_penolakan' => 'Ditolak oleh admin',
            ])
            ->assertNotFound();

        // Pending transaction status remains unchanged
        $this->assertSame('menunggu_verifikasi', $this->trxPending->fresh()->status_transaksi);
    }

    public function test_non_admin_and_guest_cannot_access_admin_monitoring_page(): void
    {
        $this->get(route('admin.pesanan.index'))->assertRedirect(route('login'));

        $this->actingAs($this->ptwUserA)
            ->get(route('admin.pesanan.index'))
            ->assertForbidden();

        $this->actingAs($this->wisatawanUser)
            ->get(route('admin.pesanan.index'))
            ->assertForbidden();
    }

    public function test_service_fee_breakdown_calculation_rules(): void
    {
        $berhasil = AdminTransactionController::calculateFeeBreakdown(200000, 'berhasil');
        $this->assertSame(200000, $berhasil['gross']);
        $this->assertSame(20000, $berhasil['service_fee']);
        $this->assertSame(180000, $berhasil['net_partner']);
        $this->assertTrue($berhasil['is_fee_applicable']);
        $this->assertFalse($berhasil['is_estimated']);

        $pending = AdminTransactionController::calculateFeeBreakdown(300000, 'menunggu_verifikasi');
        $this->assertSame(300000, $pending['gross']);
        $this->assertSame(30000, $pending['service_fee']);
        $this->assertSame(270000, $pending['net_partner']);
        $this->assertTrue($pending['is_fee_applicable']);
        $this->assertTrue($pending['is_estimated']);

        $gagal = AdminTransactionController::calculateFeeBreakdown(150000, 'gagal');
        $this->assertSame(150000, $gagal['gross']);
        $this->assertSame(0, $gagal['service_fee']);
        $this->assertSame(0, $gagal['net_partner']);
        $this->assertFalse($gagal['is_fee_applicable']);
    }

    public function test_admin_monitoring_page_renders_global_transactions_fee_summary_and_read_only_controls(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.pesanan.index'));

        $response->assertOk();

        // Sidebar navigation updated & intact
        $response->assertSee('Monitoring Transaksi');
        $response->assertDontSee('<span>Verifikasi Transaksi</span>', false);
        $response->assertSee('Verifikasi Mitra');
        $response->assertSee('Verifikasi Wisata');
        $response->assertDontSee('Verifikasi Top-up');
        $response->assertSee('Kelola User');

        // Global transactions across multiple destinations & PTW partners visible
        $response->assertSee('Monitoring Transaksi Global');
        $response->assertSee('TRX-MON001');
        $response->assertSee('TRX-MON002');
        $response->assertSee('TRX-MON003');
        $response->assertSee('Kawah Putih Resort');
        $response->assertSee('PT Pesona Nusantara');
        $response->assertSee('Pantai Pandawa Club');
        $response->assertSee('CV Bahari Indah');

        // Platform service fee monitoring summary values (Berhasil: Gross 200.000, Fee 20.000, Net 180.000; Pending: Gross 300.000, Fee 30.000, Net 270.000)
        $response->assertSee('Rp 200.000');
        $response->assertSee('Rp 20.000');
        $response->assertSee('Rp 180.000');
        $response->assertSee('Rp 300.000');
        $response->assertSee('Rp 30.000');
        $response->assertSee('Rp 270.000');
        $response->assertSee('Biaya Layanan (10%)');

        // Search, status filters, and read-only proof preview modal intact
        $response->assertSee('id="searchInput"', false);
        $response->assertSee('data-filter="all"', false);
        $response->assertSee('data-filter="pending"', false);
        $response->assertSee('data-filter="berhasil"', false);
        $response->assertSee('data-filter="gagal"', false);
        $response->assertSee('id="bukti-modal"', false);
        $response->assertSee('Detail Bukti');

        // Verify & reject controls/modals completely removed from Admin page
        $response->assertDontSee('Setujui Pembayaran');
        $response->assertDontSee('Tolak Pembayaran Transaksi');
        $response->assertDontSee('name="alasan_penolakan"', false);
        $response->assertDontSee('id="modal-verify-form"', false);
    }

    public function test_destination_radio_filter_list_and_exact_row_attributes_prevent_search_leak(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.pesanan.index'));

        $response->assertOk();
        $response->assertViewHas('selectedDestinationId', 'all');
        $response->assertViewHas('destinations', function ($destinations) {
            $ids = $destinations->pluck('id')->all();

            // Destinations with transactions come first (alphabetical), then approved zero-trx destination
            return $ids === [
                $this->venueA->id,
                $this->venueB->id,
                $this->venueApprovedNoTrx->id,
            ]
                && ! in_array($this->venuePendingNoTrx->id, $ids, true)
                && $destinations->firstWhere('id', $this->venueA->id)['transaction_count'] === 1
                && $destinations->firstWhere('id', $this->venueB->id)['transaction_count'] === 2
                && $destinations->firstWhere('id', $this->venueApprovedNoTrx->id)['transaction_count'] === 0;
        });

        // Radio filter block renders "Semua Destinasi" + approved/transacted destinations
        $response->assertSee('Filter Tempat Wisata');
        $response->assertSee('Semua Destinasi');
        $response->assertSee('name="destination_filter"', false);
        $response->assertSee('value="all"', false);
        $response->assertSee('value="' . $this->venueA->id . '"', false);
        $response->assertSee('value="' . $this->venueB->id . '"', false);
        $response->assertSee('value="' . $this->venueApprovedNoTrx->id . '"', false);
        $response->assertSee('Curug Cikaso Asri');
        $response->assertDontSee('Taman Draft Pending');

        // Exact data-destination-id attributes on transaction rows
        $response->assertSee('data-destination-id="' . $this->venueA->id . '"', false);
        $response->assertSee('data-destination-id="' . $this->venueB->id . '"', false);
        $response->assertSee('data-destination-name="Kawah Putih Resort"', false);
        $response->assertSee('data-destination-name="Pantai Pandawa Club"', false);

        // data-search ONLY contains transaction code & tourist name (must NOT leak payment method like "transfer bank")
        $content = $response->getContent();
        $this->assertNotFalse($content);
        $this->assertMatchesRegularExpression('/data-search="trx-mon001 siti wisatawan"/', $content);
        $this->assertMatchesRegularExpression('/data-search="trx-mon002 siti wisatawan"/', $content);
        $this->assertMatchesRegularExpression('/data-search="trx-mon003 siti wisatawan"/', $content);

        preg_match_all('/data-search="([^"]*)"/', $content, $matches);
        $this->assertCount(3, $matches[1]);
        foreach ($matches[1] as $searchAttr) {
            $this->assertStringNotContainsString('transfer bank', $searchAttr);
            $this->assertStringNotContainsString('qris', $searchAttr);
            $this->assertStringNotContainsString('e-wallet', $searchAttr);
        }

        // Table & modal visual fixes present
        $response->assertSee('Cari kode transaksi atau nama wisatawan...');
        $response->assertDontSee('min-w-[260px]', false);
        $response->assertDontSee('lg:min-w-[300px]', false);
        $response->assertDontSee('md:h-[640px]', false);
        $response->assertSee('whitespace-nowrap shrink-0', false);
    }

    public function test_destination_query_parameter_passes_selected_destination_id_to_view(): void
    {
        $validResponse = $this->actingAs($this->adminUser)
            ->get(route('admin.pesanan.index', ['destinasi' => $this->venueB->id]));

        $validResponse->assertOk();
        $validResponse->assertViewHas('selectedDestinationId', (string) $this->venueB->id);
        $validResponse->assertSee('Cakupan: Pantai Pandawa Club');

        // Unknown destination ID safely falls back to "all"
        $fallbackResponse = $this->actingAs($this->adminUser)
            ->get(route('admin.pesanan.index', ['destinasi' => 999999]));

        $fallbackResponse->assertOk();
        $fallbackResponse->assertViewHas('selectedDestinationId', 'all');
        $fallbackResponse->assertSee('Cakupan: Semua Destinasi (Global)');
    }

    public function test_wisatawan_history_and_eticket_flows_remain_functional(): void
    {
        $historyResponse = $this->actingAs($this->wisatawanUser)
            ->get(route('transaksi.riwayat'));

        $historyResponse->assertOk();
        $historyResponse->assertSee('TRX-MON001');
        $historyResponse->assertSee(route('wisatawan.eticket', $this->trxBerhasil->id));

        $eTicketResponse = $this->actingAs($this->wisatawanUser)
            ->get(route('wisatawan.eticket', $this->trxBerhasil->id));

        $eTicketResponse->assertOk();
        $eTicketResponse->assertSee('TRX-MON001');
        $eTicketResponse->assertSee('Kawah Putih Resort');
    }
}
