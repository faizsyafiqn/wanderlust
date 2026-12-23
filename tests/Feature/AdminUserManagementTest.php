<?php

namespace Tests\Feature;

use App\Models\Administrator;
use App\Models\PemilikTempatWisata;
use App\Models\TempatWisata;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Wisatawan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    private User $adminUser;
    private User $otherAdmin;
    private User $wisatawanUser;
    private User $pemilikUser;
    private User $ptwLegacyUser;
    private User $suspendedUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestSchema();
        $this->seedTestData();
    }

    private function createTestSchema(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('topups');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('tempat_wisata');
        Schema::dropIfExists('pemilik_tempat_wisata');
        Schema::dropIfExists('wisatawan');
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
            $table->bigInteger('saldo')->default(0);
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

        Schema::create('wisatawan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user');
            $table->string('nomor_telepon', 20)->nullable();
            $table->string('alamat')->nullable();
            $table->string('kota_asal')->nullable();
            $table->string('status_akun')->default('aktif');
            $table->timestamps();
        });

        Schema::create('pemilik_tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user');
            $table->string('jabatan')->nullable();
            $table->string('nomor_telepon')->nullable();
            $table->string('nama_organisasi')->default('-');
            $table->string('alamat_bisnis')->default('-');
            $table->string('status_akun')->default('pending');
            $table->timestamps();
        });

        Schema::create('tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pemilik_id');
            $table->string('nama_tempat');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wisatawan_id');
            $table->unsignedBigInteger('tiket_id')->default(1);
            $table->integer('jumlah_tiket')->default(1);
            $table->string('status_transaksi')->default('berhasil');
            $table->date('tanggal_transaksi')->nullable();
            $table->integer('total_harga')->default(50000);
            $table->string('kode_transaksi')->default('TRX-001');
            $table->timestamps();
        });

        Schema::create('topups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user');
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

    private function seedTestData(): void
    {
        $this->adminUser = User::create([
            'name'     => 'Admin Utama',
            'email'    => 'admin@wanderlust.test',
            'password' => Hash::make('AdminPass123'),
            'role'     => 'admin',
            'status'   => 'aktif',
        ]);

        Administrator::create([
            'id_user' => $this->adminUser->id_user,
            'nip'     => '199001012025011001',
            'jabatan' => 'Super Administrator',
        ]);

        $this->otherAdmin = User::create([
            'name'     => 'Admin Kedua',
            'email'    => 'admin2@wanderlust.test',
            'password' => Hash::make('AdminPass123'),
            'role'     => 'admin',
            'status'   => 'aktif',
        ]);

        Administrator::create([
            'id_user' => $this->otherAdmin->id_user,
            'nip'     => '199202022025012002',
            'jabatan' => 'Koordinator Operasional',
        ]);

        $this->wisatawanUser = User::create([
            'name'     => 'Rani Wisatawan',
            'email'    => 'rani@wisatawan.test',
            'password' => Hash::make('UserPass123'),
            'role'     => 'wisatawan',
            'status'   => 'aktif',
        ]);
        DB::table('users')
            ->where('id_user', $this->wisatawanUser->id_user)
            ->update(['saldo' => 450000]);

        $wisatawan = Wisatawan::create([
            'id_user'       => $this->wisatawanUser->id_user,
            'nomor_telepon' => '081234567890',
            'kota_asal'     => 'Bandung',
            'alamat'        => 'Jl. Braga No. 10, Bandung',
            'status_akun'   => 'aktif',
        ]);

        Transaksi::create([
            'wisatawan_id'     => $wisatawan->id,
            'tiket_id'         => 1,
            'jumlah_tiket'     => 2,
            'status_transaksi' => 'berhasil',
            'total_harga'      => 100000,
            'kode_transaksi'   => 'WL-1001',
        ]);

        Transaksi::create([
            'wisatawan_id'     => $wisatawan->id,
            'tiket_id'         => 1,
            'jumlah_tiket'     => 1,
            'status_transaksi' => 'pending',
            'total_harga'      => 50000,
            'kode_transaksi'   => 'WL-1002',
        ]);

        $this->pemilikUser = User::create([
            'name'     => 'Budi Pengelola',
            'email'    => 'budi@mitra.test',
            'password' => Hash::make('MitraPass123'),
            'role'     => 'pemilik',
            'status'   => 'aktif',
        ]);

        $pemilik = PemilikTempatWisata::create([
            'id_user'         => $this->pemilikUser->id_user,
            'nama_organisasi' => 'PT Pesona Lembang',
            'jabatan'         => 'Direktur Operasional',
            'nomor_telepon'   => '081987654321',
            'alamat_bisnis'   => 'Jl. Raya Lembang No. 88, Bandung Barat',
            'status_akun'     => 'approved',
        ]);

        TempatWisata::create([
            'pemilik_id'  => $pemilik->id,
            'nama_tempat' => 'Taman Langit Lembang',
            'status'      => 'approved',
        ]);

        TempatWisata::create([
            'pemilik_id'  => $pemilik->id,
            'nama_tempat' => 'Hutan Pinus Cikole',
            'status'      => 'pending',
        ]);

        $this->ptwLegacyUser = User::create([
            'name'     => 'Sari Mitra Legacy',
            'email'    => 'sari@ptw.test',
            'password' => Hash::make('MitraPass123'),
            'role'     => 'ptw',
            'status'   => 'aktif',
        ]);

        $this->suspendedUser = User::create([
            'name'               => 'Dedi Ditangguhkan',
            'email'              => 'dedi@suspended.test',
            'password'           => Hash::make('UserPass123'),
            'role'               => 'wisatawan',
            'status'             => 'suspended',
            'alasan_pemblokiran' => 'Terindikasi melakukan aktivitas pemesanan fiktif berulang.',
        ]);
    }

    public function test_routes_require_authenticated_admin(): void
    {
        $this->get('/admin/users')->assertRedirect(route('login'));
        $this->get('/admin/users/' . $this->wisatawanUser->id_user)->assertRedirect(route('login'));
        $this->post('/admin/users/' . $this->wisatawanUser->id_user . '/block')->assertRedirect(route('login'));
        $this->post('/admin/users/' . $this->suspendedUser->id_user . '/unblock')->assertRedirect(route('login'));

        $this->actingAs($this->wisatawanUser)->get('/admin/users')->assertForbidden();
        $this->actingAs($this->pemilikUser)->get('/admin/users')->assertForbidden();
    }

    public function test_index_displays_summary_counts_design_and_active_sidebar(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/users');

        $response->assertOk();
        $response->assertSee('<title>Wanderlust - Kelola User</title>', false);
        $response->assertSee('Kelola Pengguna');
        $response->assertSee('Daftar Pengguna');
        $response->assertSee('6 Akun');
        $response->assertSee('1 Akun');
        $response->assertSee('Akun Anda');
        $response->assertSee('Menampilkan', false);
        $response->assertDontSee('Showing');

        // Verify sidebar Kelola User link is highlighted as active
        $response->assertSee('href="' . route('admin.users.index') . '" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all text-[#076F82] font-bold bg-white"', false);
    }

    public function test_index_filters_by_role_including_pemilik_and_ptw(): void
    {
        // Filter pemilik must include both role=pemilik and role=ptw
        $pemilikResponse = $this->actingAs($this->adminUser)->get('/admin/users?role=pemilik');
        $pemilikResponse->assertOk();
        $pemilikResponse->assertSee('Budi Pengelola');
        $pemilikResponse->assertSee('Sari Mitra Legacy');
        $pemilikResponse->assertDontSee('Rani Wisatawan');
        $pemilikResponse->assertDontSee('Admin Kedua');

        // Filter wisatawan
        $wisatawanResponse = $this->actingAs($this->adminUser)->get('/admin/users?role=wisatawan');
        $wisatawanResponse->assertOk();
        $wisatawanResponse->assertSee('Rani Wisatawan');
        $wisatawanResponse->assertSee('Dedi Ditangguhkan');
        $wisatawanResponse->assertDontSee('Budi Pengelola');
        $wisatawanResponse->assertDontSee('Admin Kedua');

        // Filter admin
        $adminResponse = $this->actingAs($this->adminUser)->get('/admin/users?role=admin');
        $adminResponse->assertOk();
        $adminResponse->assertSee('Admin Utama');
        $adminResponse->assertSee('Admin Kedua');
        $adminResponse->assertDontSee('Rani Wisatawan');
        $adminResponse->assertDontSee('Budi Pengelola');
    }

    public function test_index_paginates_15_per_page_with_indonesian_footer_and_preserves_query_string(): void
    {
        for ($i = 1; $i <= 16; $i++) {
            User::create([
                'name'     => sprintf('Wisatawan Tambahan %02d', $i),
                'email'    => sprintf('extra%02d@wisatawan.test', $i),
                'password' => Hash::make('UserPass123'),
                'role'     => 'wisatawan',
                'status'   => 'aktif',
            ]);
        }

        // Total wisatawan = 18 (Rani, Dedi + 16 extra), active wisatawan = 17
        $page1 = $this->actingAs($this->adminUser)->get('/admin/users?role=wisatawan&status=aktif');
        $page1->assertOk();
        $page1->assertSee('Menampilkan 1&ndash;15 dari 17 Pengguna', false);
        $page1->assertSee('Berikutnya');
        $page1->assertSee('role=wisatawan', false);
        $page1->assertSee('status=aktif', false);
        $page1->assertDontSee('Showing');

        $page2 = $this->actingAs($this->adminUser)->get('/admin/users?role=wisatawan&status=aktif&page=2');
        $page2->assertOk();
        $page2->assertSee('Menampilkan 16&ndash;17 dari 17 Pengguna', false);
        $page2->assertSee('Sebelumnya');
    }

    public function test_index_filters_by_status_and_search(): void
    {
        // Filter status=suspended
        $suspendedResponse = $this->actingAs($this->adminUser)->get('/admin/users?status=suspended');
        $suspendedResponse->assertOk();
        $suspendedResponse->assertSee('Dedi Ditangguhkan');
        $suspendedResponse->assertDontSee('Rani Wisatawan');

        // Filter status=aktif
        $activeResponse = $this->actingAs($this->adminUser)->get('/admin/users?status=aktif');
        $activeResponse->assertOk();
        $activeResponse->assertSee('Rani Wisatawan');
        $activeResponse->assertDontSee('Dedi Ditangguhkan');

        // Search by name
        $searchName = $this->actingAs($this->adminUser)->get('/admin/users?search=Budi');
        $searchName->assertOk();
        $searchName->assertSee('Budi Pengelola');
        $searchName->assertDontSee('Rani Wisatawan');

        // Search by email combined with role & status
        $searchCombined = $this->actingAs($this->adminUser)->get('/admin/users?role=wisatawan&status=aktif&search=rani@wisatawan.test');
        $searchCombined->assertOk();
        $searchCombined->assertSee('Rani Wisatawan');
        $searchCombined->assertDontSee('Dedi Ditangguhkan');
    }

    public function test_show_displays_role_specific_summaries_sessions_and_active_sidebar(): void
    {
        DB::table('sessions')->insert([
            [
                'id'            => 'sess-pemilik-1',
                'user_id'       => $this->pemilikUser->id_user,
                'ip_address'    => '103.22.11.45',
                'user_agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/125.0.0.0 Safari/537.36',
                'payload'       => 'encoded',
                'last_activity' => time() - 300,
            ],
        ]);

        // Pemilik detail
        $pemilikShow = $this->actingAs($this->adminUser)->get('/admin/users/' . $this->pemilikUser->id_user);
        $pemilikShow->assertOk();
        $pemilikShow->assertSee('<title>Wanderlust - Detail Akun Pengguna</title>', false);
        $pemilikShow->assertSee('Kembali ke Kelola User');
        $pemilikShow->assertSee('Budi Pengelola');
        $pemilikShow->assertSee('081987654321');
        $pemilikShow->assertSee('PT Pesona Lembang');
        $pemilikShow->assertSee('Jl. Raya Lembang No. 88, Bandung Barat');
        $pemilikShow->assertSee('2 Destinasi');
        $pemilikShow->assertSee('Disetujui');
        $pemilikShow->assertSee('Windows - Chrome');
        $pemilikShow->assertSee('103.22.11.45');
        $pemilikShow->assertSee('href="' . route('admin.users.index') . '" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all text-[#076F82] font-bold bg-white"', false);

        // Wisatawan detail
        $wisatawanShow = $this->actingAs($this->adminUser)->get('/admin/users/' . $this->wisatawanUser->id_user);
        $wisatawanShow->assertOk();
        $wisatawanShow->assertSee('Rani Wisatawan');
        $wisatawanShow->assertSee('081234567890');
        $wisatawanShow->assertSee('Rp 450.000');
        $wisatawanShow->assertSee('2 Transaksi');
        $wisatawanShow->assertSee('1 Transaksi');
        $wisatawanShow->assertSee('Bandung');
        $wisatawanShow->assertSee('Belum ada sesi tercatat');

        // Admin detail
        $adminShow = $this->actingAs($this->adminUser)->get('/admin/users/' . $this->otherAdmin->id_user);
        $adminShow->assertOk();
        $adminShow->assertSee('199202022025012002');
        $adminShow->assertSee('Koordinator Operasional');

        // Suspended user detail displays warning banner
        $suspendedShow = $this->actingAs($this->adminUser)->get('/admin/users/' . $this->suspendedUser->id_user);
        $suspendedShow->assertOk();
        $suspendedShow->assertSee('Alasan Penangguhan Akun');
        $suspendedShow->assertSee('Terindikasi melakukan aktivitas pemesanan fiktif berulang.');
    }

    public function test_block_user_fails_when_reason_is_under_10_characters_and_preserves_block_user_id(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->from('/admin/users')
            ->post('/admin/users/' . $this->wisatawanUser->id_user . '/block', [
                'alasan_pemblokiran' => 'Terlalu',
            ]);

        $response->assertRedirect('/admin/users');
        $response->assertSessionHasErrors('alasan_pemblokiran');
        $response->assertSessionHasInput('block_user_id', $this->wisatawanUser->id_user);

        $this->wisatawanUser->refresh();
        $this->assertSame('aktif', $this->wisatawanUser->status);
        $this->assertNull($this->wisatawanUser->alasan_pemblokiran);
    }

    public function test_block_user_succeeds_with_valid_reason(): void
    {
        $reason = 'Akun melanggar ketentuan penggunaan dan melakukan spam ulasan.';

        $response = $this->actingAs($this->adminUser)
            ->from('/admin/users')
            ->post('/admin/users/' . $this->wisatawanUser->id_user . '/block', [
                'alasan_pemblokiran' => $reason,
            ]);

        $response->assertRedirect('/admin/users');
        $response->assertSessionHas('success', 'Akun "Rani Wisatawan" telah ditangguhkan.');

        $this->wisatawanUser->refresh();
        $this->assertSame('suspended', $this->wisatawanUser->status);
        $this->assertSame($reason, $this->wisatawanUser->alasan_pemblokiran);
    }

    public function test_admin_cannot_block_their_own_account(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->from('/admin/users')
            ->post('/admin/users/' . $this->adminUser->id_user . '/block', [
                'alasan_pemblokiran' => 'Percobaan memblokir akun administrator sendiri.',
            ]);

        $response->assertRedirect('/admin/users');
        $response->assertSessionHas('error', 'Anda tidak dapat memblokir akun Anda sendiri.');

        $this->adminUser->refresh();
        $this->assertSame('aktif', $this->adminUser->status);
        $this->assertNull($this->adminUser->alasan_pemblokiran);
    }

    public function test_unblock_user_restores_active_status_and_clears_reason(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->from('/admin/users/' . $this->suspendedUser->id_user)
            ->post('/admin/users/' . $this->suspendedUser->id_user . '/unblock');

        $response->assertRedirect('/admin/users/' . $this->suspendedUser->id_user);
        $response->assertSessionHas('success', 'Akun "Dedi Ditangguhkan" telah dipulihkan.');

        $this->suspendedUser->refresh();
        $this->assertSame('aktif', $this->suspendedUser->status);
        $this->assertNull($this->suspendedUser->alasan_pemblokiran);
    }
}
