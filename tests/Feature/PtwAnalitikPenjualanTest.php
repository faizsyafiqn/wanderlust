<?php

namespace Tests\Feature;

use App\Models\PemilikTempatWisata;
use App\Models\TempatWisata;
use App\Models\TiketTempatWisata;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Wisatawan;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PtwAnalitikPenjualanTest extends TestCase
{
    private User $ptwUserA;
    private PemilikTempatWisata $ptwA;
    private TempatWisata $venueA;
    private TiketTempatWisata $ticketAdultA;
    private TiketTempatWisata $ticketSpecialA;

    private User $ptwUserB;
    private PemilikTempatWisata $ptwB;
    private TempatWisata $venueB;
    private TiketTempatWisata $ticketB;

    private User $emptyPtwUser;

    private User $wisatawanUser;
    private Wisatawan $wisatawan;
    private User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Freeze time mid-year so harian (7d), mingguan (4w), bulanan (30d), and tahunan (Jan-Dec) are clearly distinct
        Carbon::setTestNow(Carbon::create(2026, 6, 18, 14, 30, 0));

        $this->createTestSchema();
        $this->seedTestData();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createTestSchema(): void
    {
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
            $table->string('status_akun')->default('disetujui');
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
    }

    private function createTransactionAt(
        TiketTempatWisata $ticket,
        int $qty,
        int $totalHarga,
        string $status,
        string $code,
        Carbon $timestamp
    ): Transaksi {
        $trx = new Transaksi([
            'wisatawan_id' => $this->wisatawan->id,
            'tiket_id' => $ticket->id,
            'jumlah_tiket' => $qty,
            'status_transaksi' => $status,
            'tanggal_transaksi' => $timestamp->copy(),
            'total_harga' => $totalHarga,
            'kode_transaksi' => $code,
            'catatan_transaksi' => 'Transaksi uji analitik',
        ]);
        $trx->created_at = $timestamp->copy();
        $trx->updated_at = $timestamp->copy();
        $trx->save();

        return $trx;
    }

    private function seedTestData(): void
    {
        $this->wisatawanUser = User::create([
            'name' => 'Siti Wisatawan',
            'email' => 'siti-analitik@example.com',
            'password' => Hash::make('password'),
            'role' => 'wisatawan',
            'status' => 'aktif',
        ]);

        $this->wisatawan = Wisatawan::create([
            'id_user' => $this->wisatawanUser->id_user,
        ]);

        $this->adminUser = User::create([
            'name' => 'Admin Analitik',
            'email' => 'admin-analitik@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        // PTW A with multiple ticket categories (including special chars / closing script tag string to test safe @json)
        $this->ptwUserA = User::create([
            'name' => 'Pemilik Analitik A',
            'email' => 'ptw-analitik-a@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->ptwA = PemilikTempatWisata::create([
            'id_user' => $this->ptwUserA->id_user,
            'nama_organisasi' => 'Wisata Analitik Nusantara',
            'alamat_bisnis' => 'Bandung',
            'status_akun' => 'disetujui',
        ]);

        $this->venueA = TempatWisata::create([
            'pemilik_id' => $this->ptwA->id,
            'nama_tempat' => 'Kawah Biru A',
            'kategori' => 'Alam',
            'lokasi_kota' => 'Bandung',
            'harga_tiket_mulai' => 50000,
        ]);

        $this->ticketAdultA = TiketTempatWisata::create([
            'tempat_wisata_id' => $this->venueA->id,
            'nama_tiket' => 'Tiket Dewasa Reguler',
            'harga' => 100000,
            'jumlah' => 100,
        ]);

        $this->ticketSpecialA = TiketTempatWisata::create([
            'tempat_wisata_id' => $this->venueA->id,
            'nama_tiket' => 'Tiket "VIP" & <Anak> \'Khusus\' </script>',
            'harga' => 150000,
            'jumlah' => 50,
        ]);

        // PTW B (must never leak into PTW A analytics)
        $this->ptwUserB = User::create([
            'name' => 'Pemilik Analitik B',
            'email' => 'ptw-analitik-b@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->ptwB = PemilikTempatWisata::create([
            'id_user' => $this->ptwUserB->id_user,
            'nama_organisasi' => 'Wisata Kompetitor B',
            'alamat_bisnis' => 'Bali',
            'status_akun' => 'disetujui',
        ]);

        $this->venueB = TempatWisata::create([
            'pemilik_id' => $this->ptwB->id,
            'nama_tempat' => 'Pantai Kompetitor B',
            'kategori' => 'Pantai',
            'lokasi_kota' => 'Bali',
            'harga_tiket_mulai' => 200000,
        ]);

        $this->ticketB = TiketTempatWisata::create([
            'tempat_wisata_id' => $this->venueB->id,
            'nama_tiket' => 'Tiket Kompetitor B',
            'harga' => 200000,
            'jumlah' => 50,
        ]);

        // PTW with zero transactions
        $this->emptyPtwUser = User::create([
            'name' => 'Pemilik Kosong',
            'email' => 'ptw-empty@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        PemilikTempatWisata::create([
            'id_user' => $this->emptyPtwUser->id_user,
            'nama_organisasi' => 'Wisata Baru Kosong',
            'alamat_bisnis' => 'Yogyakarta',
            'status_akun' => 'disetujui',
        ]);

        $now = Carbon::now(); // Thu 2026-06-18 14:30:00

        // 1. Today (in harian, mingguan [week 4], bulanan, tahunan)
        $this->createTransactionAt($this->ticketAdultA, 2, 200000, 'berhasil', 'TRX-ANL-TODAY', $now->copy()->subHours(2));

        // 2. 3 days ago = Mon 2026-06-15 (in harian, mingguan [week 4], bulanan, tahunan)
        $this->createTransactionAt($this->ticketSpecialA, 1, 150000, 'berhasil', 'TRX-ANL-3D', $now->copy()->subDays(3));

        // 3. Pending today (counts in totalTransaksi, NOT in revenue/tiket/chart)
        $this->createTransactionAt($this->ticketAdultA, 4, 400000, 'menunggu_verifikasi', 'TRX-ANL-PEND', $now->copy()->subHour());

        // 4. 10 days ago = Mon 2026-06-08 (outside harian, inside mingguan [week 3], bulanan, tahunan)
        $this->createTransactionAt($this->ticketAdultA, 3, 300000, 'berhasil', 'TRX-ANL-10D', $now->copy()->subDays(10));

        // 5. 25 days ago = Sun 2026-05-24 (outside harian & 4-week window starting Mon 2026-05-25, inside bulanan & tahunan)
        $this->createTransactionAt($this->ticketSpecialA, 2, 300000, 'berhasil', 'TRX-ANL-25D', $now->copy()->subDays(25));

        // 6. 3 months ago = Mar 2026 (only inside tahunan)
        $this->createTransactionAt($this->ticketAdultA, 5, 500000, 'berhasil', 'TRX-ANL-MAR', Carbon::create(2026, 3, 10, 10, 0, 0));

        // 7. PTW B transaction today (must be excluded from PTW A)
        $this->createTransactionAt($this->ticketB, 9, 1800000, 'berhasil', 'TRX-OTHER-B', $now->copy()->subHour());
    }

    public function test_access_control_for_ptw_analytics_page(): void
    {
        $this->get(route('ptw.analitik.index'))->assertRedirect(route('login'));

        $this->actingAs($this->wisatawanUser)
            ->get(route('ptw.analitik.index'))
            ->assertForbidden();

        $this->actingAs($this->adminUser)
            ->get(route('ptw.analitik.index'))
            ->assertForbidden();

        $orphanPtw = User::create([
            'name' => 'Pemilik Tanpa Profil',
            'email' => 'orphan-analitik@example.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->actingAs($orphanPtw)
            ->get(route('ptw.analitik.index'))
            ->assertRedirect(route('dashboard.ptw'));
    }

    public function test_all_period_filters_render_valid_html_consistent_data_and_parseable_scripts(): void
    {
        $expectations = [
            'harian' => [
                'subtitle' => 'Tren revenue 7 hari terakhir',
                'labelCount' => 7,
                'revenue' => 350000, // 200k + 150k
                'tickets' => 3,      // 2 + 1
                'transactions' => 3, // 2 berhasil + 1 pending
            ],
            'mingguan' => [
                'subtitle' => 'Tren revenue 4 minggu terakhir',
                'labelCount' => 4,
                'revenue' => 650000, // 200k + 150k + 300k
                'tickets' => 6,      // 2 + 1 + 3
                'transactions' => 4, // 3 berhasil + 1 pending
            ],
            'bulanan' => [
                'subtitle' => 'Tren revenue 30 hari terakhir',
                'labelCount' => 30,
                'revenue' => 950000, // 200k + 150k + 300k + 300k
                'tickets' => 8,      // 2 + 1 + 3 + 2
                'transactions' => 5, // 4 berhasil + 1 pending
            ],
            'tahunan' => [
                'subtitle' => 'Tren revenue tahun 2026 (Jan – Des)',
                'labelCount' => 12,
                'revenue' => 1450000, // 200k + 150k + 300k + 300k + 500k
                'tickets' => 13,      // 2 + 1 + 3 + 2 + 5
                'transactions' => 6,  // 5 berhasil + 1 pending
            ],
        ];

        foreach ($expectations as $period => $expected) {
            $response = $this->actingAs($this->ptwUserA)
                ->get(route('ptw.analitik.index', ['period' => $period]));

            $response->assertOk();
            $response->assertViewIs('ptw.analitik.index');
            $response->assertViewHas('period', $period);
            $response->assertViewHas('trendSubtitle', $expected['subtitle']);
            $response->assertViewHas('totalRevenue', $expected['revenue']);
            $response->assertViewHas('totalTiket', $expected['tickets']);
            $response->assertViewHas('totalTransaksi', $expected['transactions']);

            $realLabels = $response->viewData('realLabels');
            $realData = $response->viewData('realData');
            $realCategories = $response->viewData('realCategories');
            $realCategoryCounts = $response->viewData('realCategoryCounts');
            $categoryBreakdown = $response->viewData('categoryBreakdown');

            $this->assertCount($expected['labelCount'], $realLabels, "Period {$period} label count mismatch");
            $this->assertCount($expected['labelCount'], $realData, "Period {$period} data count mismatch");
            $this->assertSame($expected['revenue'], array_sum($realData), "Period {$period} trend sum must equal totalRevenue");
            $this->assertSame($expected['tickets'], array_sum($realCategoryCounts), "Period {$period} category sum must equal totalTiket");
            $this->assertCount(count($realCategories), $categoryBreakdown);

            $html = $response->getContent();

            // Dynamic subtitle & isolation checks
            $response->assertSee($expected['subtitle']);
            $response->assertDontSee('TRX-OTHER-B');
            $response->assertDontSee('Tiket Kompetitor B');

            // Required UI elements & HTTPS Chart.js loaded BEFORE inline analytics script
            $chartCdnPos = strpos($html, 'https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js');
            $initScriptPos = strpos($html, 'const analyticsData = {');
            $this->assertNotFalse($chartCdnPos, 'Chart.js HTTPS CDN must be present');
            $this->assertNotFalse($initScriptPos, 'Analytics inline script must be present');
            $this->assertLessThan($initScriptPos, $chartCdnPos, 'Chart.js CDN must load before chart init script');

            $response->assertSee('id="salesTrendChart"', false);
            $response->assertSee('id="categoryPieChart"', false);
            $response->assertSee('id="breakdownBars"', false);
            $response->assertSee('id="exportPdfBtn"', false);
            $response->assertSee('id="exportExcelBtn"', false);
            $response->assertSee('style="height: 288px;"', false);

            // Structural HTML & JS leak verification
            $this->assertRenderedHtmlHasNoJsLeakAndValidScripts($html, $period);
        }
    }

    public function test_invalid_period_safely_falls_back_to_bulanan(): void
    {
        $response = $this->actingAs($this->ptwUserA)
            ->get(route('ptw.analitik.index', ['period' => "';alert(1)//"]));

        $response->assertOk();
        $response->assertViewHas('period', 'bulanan');
        $response->assertSee('Tren revenue 30 hari terakhir');
        $this->assertRenderedHtmlHasNoJsLeakAndValidScripts($response->getContent(), 'invalid-fallback');
    }

    public function test_rendered_html_survives_proxy_script_injection_before_closing_head_and_body(): void
    {
        foreach (['harian', 'mingguan', 'bulanan', 'tahunan'] as $period) {
            $response = $this->actingAs($this->ptwUserA)
                ->get(route('ptw.analitik.index', ['period' => $period]));

            $response->assertOk();

            // Simulate CDN / reverse-proxy HTML rewriting (e.g. Cloudflare Insights / Kroombox proxy)
            $proxiedHtml = str_ireplace(
                ['</head>', '</body>'],
                [
                    '<script src="https://example.com/proxy-head.js"></script></head>',
                    '<script defer src="https://example.com/proxy-beacon.js"></script></body>',
                ],
                $response->getContent()
            );

            $this->assertRenderedHtmlHasNoJsLeakAndValidScripts($proxiedHtml, "proxied-{$period}");
        }
    }

    public function test_empty_ptw_renders_cleanly_across_all_periods(): void
    {
        foreach (['harian', 'mingguan', 'bulanan', 'tahunan'] as $period) {
            $response = $this->actingAs($this->emptyPtwUser)
                ->get(route('ptw.analitik.index', ['period' => $period]));

            $response->assertOk();
            $response->assertViewHas('totalRevenue', 0);
            $response->assertViewHas('totalTiket', 0);
            $response->assertViewHas('totalTransaksi', 0);
            $response->assertViewHas('realCategories', []);
            $response->assertViewHas('realCategoryCounts', []);
            $response->assertViewHas('categoryBreakdown', []);

            $this->assertRenderedHtmlHasNoJsLeakAndValidScripts($response->getContent(), "empty-{$period}");
        }
    }

    private function assertRenderedHtmlHasNoJsLeakAndValidScripts(string $html, string $context): void
    {
        // Exactly one closing </head>, </body>, </html> in the entire document so hosting/CDN proxies
        // injecting scripts before </head> or </body> can never break an inline <script> block.
        $this->assertSame(1, preg_match_all('/<\/head>/i', $html), "Document ({$context}) must contain exactly one </head>");
        $this->assertSame(1, preg_match_all('/<\/body>/i', $html), "Document ({$context}) must contain exactly one </body>");
        $this->assertSame(1, preg_match_all('/<\/html>/i', $html), "Document ({$context}) must contain exactly one </html>");

        // Opening and closing <script> tags must be strictly balanced
        $openScriptCount = preg_match_all('/<script\b[^>]*>/i', $html);
        $closeScriptCount = preg_match_all('/<\/script>/i', $html);
        $this->assertSame($openScriptCount, $closeScriptCount, "Unbalanced <script> tags in {$context}");

        // Extract all script blocks and inspect HTML outside <script>
        preg_match_all('/<script\b([^>]*)>(.*?)<\/script>/is', $html, $matches, PREG_SET_ORDER);
        $htmlWithoutScripts = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html);

        $leakedTokens = [
            'function exportTableToExcel',
            'function exportTableToPDF',
            'win.print()',
            'win.focus()',
            'const analyticsData',
            'renderBreakdownBars',
        ];
        foreach ($leakedTokens as $token) {
            $this->assertStringNotContainsString(
                $token,
                (string) $htmlWithoutScripts,
                "JS token '{$token}' leaked outside <script> tag in {$context}"
            );
        }

        // Verify export functions and chart init live inside inline <script> blocks
        $allInlineScripts = '';
        $inlineScriptBlocks = [];
        foreach ($matches as $match) {
            $attrs = $match[1];
            $body = trim($match[2]);
            if (preg_match('/\bsrc\s*=/i', $attrs) || $body === '') {
                continue;
            }

            // Ensure no raw closing HTML document/style/script tags inside any inline <script>
            foreach (['</script>', '</body>', '</html>', '</head>', '</style>'] as $forbiddenTag) {
                $this->assertStringNotContainsString(
                    $forbiddenTag,
                    strtolower($body),
                    "Forbidden tag '{$forbiddenTag}' found inside inline <script> in {$context}"
                );
            }

            $inlineScriptBlocks[] = $body;
            $allInlineScripts .= "\n" . $body;
        }

        $this->assertGreaterThanOrEqual(2, count($inlineScriptBlocks), "Expected at least 2 inline <script> blocks in {$context}");
        $this->assertStringContainsString('function exportTableToPDF()', $allInlineScripts);
        $this->assertStringContainsString('function exportTableToExcel()', $allInlineScripts);
        $this->assertStringContainsString('salesTrendChart', $allInlineScripts);
        $this->assertStringContainsString('categoryPieChart', $allInlineScripts);

        // Validate syntax of every inline <script> block with `node --check` when Node.js is available
        $nodeCheckOutput = [];
        $nodeVersionCode = 1;
        @exec('node -v 2>&1', $nodeCheckOutput, $nodeVersionCode);
        if ($nodeVersionCode === 0) {
            foreach ($inlineScriptBlocks as $idx => $scriptContent) {
                $tempFile = tempnam(sys_get_temp_dir(), 'wl_js_') . '.js';
                file_put_contents($tempFile, $scriptContent);
                try {
                    $output = [];
                    $exitCode = 0;
                    exec('node --check ' . escapeshellarg($tempFile) . ' 2>&1', $output, $exitCode);
                    $this->assertSame(
                        0,
                        $exitCode,
                        "Inline <script> #{$idx} failed `node --check` in {$context}: " . implode("\n", $output)
                    );
                } finally {
                    @unlink($tempFile);
                }
            }
        }
    }
}
