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
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PtwTransactionVerificationTest extends TestCase
{
    private User $ptwUserA;
    private PemilikTempatWisata $ptwA;
    private TempatWisata $venueA;
    private TiketTempatWisata $ticketA;
    private Transaksi $trxA;
    private Pembayaran $payA;

    private User $ptwUserB;
    private PemilikTempatWisata $ptwB;
    private TempatWisata $venueB;
    private TiketTempatWisata $ticketB;
    private Transaksi $trxB;
    private Pembayaran $payB;

    private User $wisatawanUser;
    private User $adminUser;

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
            'name' => 'Budi Wisatawan',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'wisatawan',
            'status' => 'aktif',
        ]);

        $wisatawan = Wisatawan::create([
            'id_user' => $this->wisatawanUser->id_user,
        ]);

        $this->adminUser = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        // PTW A
        $this->ptwUserA = User::create([
            'name' => 'Pemilik A',
            'email' => 'ptwa@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->ptwA = PemilikTempatWisata::create([
            'id_user' => $this->ptwUserA->id_user,
            'nama_organisasi' => 'Wisata Organisasi A',
            'alamat_bisnis' => 'Bandung',
        ]);

        $this->venueA = TempatWisata::create([
            'pemilik_id' => $this->ptwA->id,
            'nama_tempat' => 'Pantai Indah A',
            'kategori' => 'Alam',
            'lokasi_kota' => 'Bandung',
            'alamat_lengkap' => 'Jl. Pantai A',
            'deskripsi' => 'Destinasi A',
            'harga_tiket_mulai' => 50000,
        ]);

        $this->ticketA = TiketTempatWisata::create([
            'tempat_wisata_id' => $this->venueA->id,
            'nama_tiket' => 'Tiket Reguler A',
            'harga' => 50000,
            'jumlah' => 10,
        ]);

        $this->trxA = Transaksi::create([
            'wisatawan_id' => $wisatawan->id,
            'tiket_id' => $this->ticketA->id,
            'jumlah_tiket' => 2,
            'status_transaksi' => 'menunggu_verifikasi',
            'tanggal_transaksi' => now(),
            'total_harga' => 100000,
            'kode_transaksi' => 'TRX-OWNEDA01',
            'catatan_transaksi' => 'Menunggu verifikasi pembayaran',
        ]);

        $this->payA = Pembayaran::create([
            'transaksi_id' => $this->trxA->id,
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_pembayaran' => 100000,
            'metode_pembayaran' => 'Transfer Bank',
            'status_pembayaran' => 'menunggu_verifikasi',
            'bukti_pembayaran' => 'images/payments/proof-a.jpg',
        ]);

        // PTW B
        $this->ptwUserB = User::create([
            'name' => 'Pemilik B',
            'email' => 'ptwb@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->ptwB = PemilikTempatWisata::create([
            'id_user' => $this->ptwUserB->id_user,
            'nama_organisasi' => 'Wisata Organisasi B',
            'alamat_bisnis' => 'Bali',
        ]);

        $this->venueB = TempatWisata::create([
            'pemilik_id' => $this->ptwB->id,
            'nama_tempat' => 'Gunung Asri B',
            'kategori' => 'Alam',
            'lokasi_kota' => 'Bali',
            'alamat_lengkap' => 'Jl. Gunung B',
            'deskripsi' => 'Destinasi B',
            'harga_tiket_mulai' => 75000,
        ]);

        $this->ticketB = TiketTempatWisata::create([
            'tempat_wisata_id' => $this->venueB->id,
            'nama_tiket' => 'Tiket VIP B',
            'harga' => 75000,
            'jumlah' => 20,
        ]);

        $this->trxB = Transaksi::create([
            'wisatawan_id' => $wisatawan->id,
            'tiket_id' => $this->ticketB->id,
            'jumlah_tiket' => 3,
            'status_transaksi' => 'menunggu_verifikasi',
            'tanggal_transaksi' => now(),
            'total_harga' => 225000,
            'kode_transaksi' => 'TRX-OTHERB02',
            'catatan_transaksi' => 'Menunggu verifikasi pembayaran',
        ]);

        $this->payB = Pembayaran::create([
            'transaksi_id' => $this->trxB->id,
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_pembayaran' => 225000,
            'metode_pembayaran' => 'QRIS',
            'status_pembayaran' => 'menunggu_verifikasi',
            'bukti_pembayaran' => 'images/payments/proof-b.jpg',
        ]);
    }

    public function test_guest_is_redirected_from_ptw_verification_page(): void
    {
        $this->get(route('ptw.transaksi.index'))->assertRedirect(route('login'));
    }

    public function test_non_pemilik_roles_receive_403_on_ptw_verification_routes(): void
    {
        $this->actingAs($this->wisatawanUser)
            ->get(route('ptw.transaksi.index'))
            ->assertForbidden();

        $this->actingAs($this->adminUser)
            ->get(route('ptw.transaksi.index'))
            ->assertForbidden();
    }

    public function test_ptw_only_sees_transactions_for_their_own_destinations(): void
    {
        $response = $this->actingAs($this->ptwUserA)
            ->get(route('ptw.transaksi.index'));

        $response->assertOk();
        $response->assertSee('TRX-OWNEDA01');
        $response->assertSee('Pantai Indah A');
        $response->assertDontSee('TRX-OTHERB02');
        $response->assertDontSee('Gunung Asri B');

        // Verify filter tabs, search input, proof preview modal, rejection modal, and PTW routes
        $response->assertSee('data-filter="all"', false);
        $response->assertSee('data-filter="pending"', false);
        $response->assertSee('data-filter="berhasil"', false);
        $response->assertSee('data-filter="gagal"', false);
        $response->assertSee('id="searchInput"', false);
        $response->assertSee('id="bukti-modal"', false);
        $response->assertSee('name="alasan_penolakan"', false);
        $response->assertSee(route('ptw.transaksi.verify', $this->trxA->id), false);
        $response->assertSee(route('ptw.transaksi.reject', $this->trxA->id), false);
    }

    public function test_pemilik_without_ptw_profile_cannot_view_verify_or_reject(): void
    {
        $orphanPtwUser = User::create([
            'name' => 'Pemilik Tanpa Profil',
            'email' => 'orphan-ptw@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->actingAs($orphanPtwUser)
            ->get(route('ptw.transaksi.index'))
            ->assertRedirect(route('dashboard.ptw'));

        $this->actingAs($orphanPtwUser)
            ->post(route('ptw.transaksi.verify', $this->trxA->id))
            ->assertForbidden();

        $this->actingAs($orphanPtwUser)
            ->post(route('ptw.transaksi.reject', $this->trxA->id), [
                'alasan_penolakan' => 'Tidak memiliki profil PTW',
            ])
            ->assertForbidden();
    }

    public function test_ptw_can_verify_their_own_transaction(): void
    {
        $response = $this->actingAs($this->ptwUserA)
            ->post(route('ptw.transaksi.verify', $this->trxA->id));

        $response->assertRedirect(route('ptw.transaksi.index'));
        $response->assertSessionHas('success');

        $this->trxA->refresh();
        $this->payA->refresh();

        $this->assertSame('berhasil', $this->trxA->status_transaksi);
        $this->assertSame('berhasil', $this->payA->status_pembayaran);
    }

    public function test_ptw_can_reject_their_own_transaction_and_restore_ticket_stock(): void
    {
        $response = $this->actingAs($this->ptwUserA)
            ->post(route('ptw.transaksi.reject', $this->trxA->id), [
                'alasan_penolakan' => 'Nominal transfer tidak sesuai tagihan',
            ]);

        $response->assertRedirect(route('ptw.transaksi.index'));
        $response->assertSessionHas('success');

        $this->trxA->refresh();
        $this->payA->refresh();
        $this->ticketA->refresh();

        $this->assertSame('gagal', $this->trxA->status_transaksi);
        $this->assertSame('gagal', $this->payA->status_pembayaran);
        $this->assertSame('Nominal transfer tidak sesuai tagihan', $this->trxA->catatan_transaksi);
        $this->assertSame(12, $this->ticketA->jumlah); // 10 + 2 restored

        // Submitting reject a second time must not double-restore stock
        $secondResponse = $this->actingAs($this->ptwUserA)
            ->post(route('ptw.transaksi.reject', $this->trxA->id), [
                'alasan_penolakan' => 'Percobaan tolak ulang',
            ]);

        $secondResponse->assertRedirect(route('ptw.transaksi.index'));
        $secondResponse->assertSessionHas('error');
        $this->assertSame(12, $this->ticketA->fresh()->jumlah);
    }

    public function test_reject_requires_alasan_penolakan_min_5_chars(): void
    {
        $response = $this->actingAs($this->ptwUserA)
            ->from(route('ptw.transaksi.index'))
            ->post(route('ptw.transaksi.reject', $this->trxA->id), [
                'alasan_penolakan' => 'abc',
            ]);

        $response->assertSessionHasErrors('alasan_penolakan');

        $this->trxA->refresh();
        $this->ticketA->refresh();
        $this->assertSame('menunggu_verifikasi', $this->trxA->status_transaksi);
        $this->assertSame(10, $this->ticketA->jumlah);
    }

    public function test_ptw_cannot_verify_or_reject_another_ptws_transaction(): void
    {
        // Attempt verify on PTW B's transaction
        $this->actingAs($this->ptwUserA)
            ->post(route('ptw.transaksi.verify', $this->trxB->id))
            ->assertForbidden();

        // Attempt reject on PTW B's transaction
        $this->actingAs($this->ptwUserA)
            ->post(route('ptw.transaksi.reject', $this->trxB->id), [
                'alasan_penolakan' => 'Alasan ilegal lintas pemilik',
            ])
            ->assertForbidden();

        $this->trxB->refresh();
        $this->payB->refresh();
        $this->ticketB->refresh();

        $this->assertSame('menunggu_verifikasi', $this->trxB->status_transaksi);
        $this->assertSame('menunggu_verifikasi', $this->payB->status_pembayaran);
        $this->assertSame(20, $this->ticketB->jumlah);
    }

    public function test_ptw_dashboard_renders_verification_sidebar_and_quick_action(): void
    {
        $response = $this->actingAs($this->ptwUserA)
            ->get(route('dashboard.ptw'));

        $response->assertOk();
        $response->assertSee('Verifikasi Transaksi');
        $response->assertSee(route('ptw.transaksi.index'));
        $response->assertSee('1 Pending');
    }
}
