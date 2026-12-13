<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use App\Models\PemilikTempatWisata;
use App\Models\TempatWisata;
use App\Models\TiketTempatWisata;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AnalitikPenjualanController extends Controller
{
    private const ALLOWED_PERIODS = ['harian', 'mingguan', 'bulanan', 'tahunan'];
    private const SUCCESS_STATUSES = ['berhasil', 'paid', 'success'];

    public function index(Request $request)
    {
        $user = Auth::user();
        $ptw  = PemilikTempatWisata::where('id_user', $user->id_user)->first();

        if (!$ptw) {
            return redirect()->route('dashboard.ptw')
                ->with('error', 'Profil organisasi belum ditemukan.');
        }

        // Ambil semua ID wisata & tiket milik PTW ini
        $venueIds = TempatWisata::where('pemilik_id', $ptw->id)->pluck('id');
        $tiketIds = $venueIds->isNotEmpty()
            ? TiketTempatWisata::whereIn('tempat_wisata_id', $venueIds)->pluck('id')
            : collect();

        $requestedPeriod = strtolower(trim((string) $request->input('period', 'bulanan')));
        $period = in_array($requestedPeriod, self::ALLOWED_PERIODS, true) ? $requestedPeriod : 'bulanan';

        $now = Carbon::now();
        $endDate = $now->copy()->endOfDay();

        $periodLabels = [
            'harian'   => 'Harian',
            'mingguan' => 'Mingguan',
            'bulanan'  => 'Bulanan',
            'tahunan'  => 'Tahunan',
        ];
        $periodLabel = $periodLabels[$period];

        if ($period === 'harian') {
            $startDate = $now->copy()->subDays(6)->startOfDay();
            $trendSubtitle = 'Tren revenue 7 hari terakhir';
        } elseif ($period === 'mingguan') {
            $startDate = $now->copy()->startOfWeek()->subWeeks(3)->startOfDay();
            $trendSubtitle = 'Tren revenue 4 minggu terakhir';
        } elseif ($period === 'tahunan') {
            $startDate = $now->copy()->startOfYear();
            $trendSubtitle = 'Tren revenue tahun ' . $now->year . ' (Jan – Des)';
        } else {
            $startDate = $now->copy()->subDays(29)->startOfDay();
            $trendSubtitle = 'Tren revenue 30 hari terakhir';
        }

        /* -------------------------------------------------------
         * 1. DATA TREND – group transaksi berhasil by periode aktif
         * ----------------------------------------------------- */
        $realLabels = [];
        $realData = [];

        if ($period === 'harian') {
            $dateKeys = [];
            for ($i = 6; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i);
                $dateKeys[] = $day->format('Y-m-d');
                $realLabels[] = $day->format('d M');
                $realData[] = 0;
            }
        } elseif ($period === 'mingguan') {
            $weekBuckets = [];
            for ($w = 0; $w < 4; $w++) {
                $wStart = $startDate->copy()->addWeeks($w)->startOfDay();
                $wEnd = $w === 3 ? $endDate->copy() : $wStart->copy()->addDays(6)->endOfDay();
                $weekBuckets[] = ['start' => $wStart, 'end' => $wEnd];
                $realLabels[] = 'Minggu ' . ($w + 1);
                $realData[] = 0;
            }
        } elseif ($period === 'tahunan') {
            $realLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $realData = array_fill(0, 12, 0);
        } else {
            $dateKeys = [];
            for ($i = 29; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i);
                $dateKeys[] = $day->format('Y-m-d');
                $realLabels[] = $day->format('d M');
                $realData[] = 0;
            }
        }

        if ($tiketIds->isNotEmpty()) {
            try {
                $trendTransactions = Transaksi::whereIn('tiket_id', $tiketIds)
                    ->whereRaw('LOWER(status_transaksi) IN (?, ?, ?)', self::SUCCESS_STATUSES)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->select('created_at', 'total_harga')
                    ->get();

                if ($period === 'harian' || $period === 'bulanan') {
                    $dateIndexMap = array_flip($dateKeys);
                    foreach ($trendTransactions as $transaksi) {
                        if (!$transaksi->created_at) {
                            continue;
                        }
                        $txKey = Carbon::parse($transaksi->created_at)->format('Y-m-d');
                        if (isset($dateIndexMap[$txKey])) {
                            $realData[$dateIndexMap[$txKey]] += (int) $transaksi->total_harga;
                        }
                    }
                } elseif ($period === 'mingguan') {
                    foreach ($trendTransactions as $transaksi) {
                        if (!$transaksi->created_at) {
                            continue;
                        }
                        $txTime = Carbon::parse($transaksi->created_at);
                        foreach ($weekBuckets as $idx => $bucket) {
                            if ($txTime->betweenIncluded($bucket['start'], $bucket['end'])) {
                                $realData[$idx] += (int) $transaksi->total_harga;
                                break;
                            }
                        }
                    }
                } elseif ($period === 'tahunan') {
                    foreach ($trendTransactions as $transaksi) {
                        if (!$transaksi->created_at) {
                            continue;
                        }
                        $monthIndex = Carbon::parse($transaksi->created_at)->month - 1;
                        if ($monthIndex >= 0 && $monthIndex < 12) {
                            $realData[$monthIndex] += (int) $transaksi->total_harga;
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Gagal memuat data tren analitik PTW.', [
                    'ptw_id' => $ptw->id,
                    'period' => $period,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        /* -------------------------------------------------------
         * 2. DATA KATEGORI – group by nama_tiket pada periode aktif
         * ----------------------------------------------------- */
        $realCategories = [];
        $realCategoryCounts = [];
        $categoryBreakdown = [];

        if ($tiketIds->isNotEmpty()) {
            try {
                $rawCategory = Transaksi::whereIn('transaksi.tiket_id', $tiketIds)
                    ->whereRaw('LOWER(transaksi.status_transaksi) IN (?, ?, ?)', self::SUCCESS_STATUSES)
                    ->whereBetween('transaksi.created_at', [$startDate, $endDate])
                    ->join('tiket_tempat_wisata', 'transaksi.tiket_id', '=', 'tiket_tempat_wisata.id')
                    ->select(
                        'tiket_tempat_wisata.nama_tiket as label',
                        DB::raw('SUM(transaksi.jumlah_tiket) as jumlah')
                    )
                    ->groupBy('tiket_tempat_wisata.nama_tiket')
                    ->orderByRaw('SUM(transaksi.jumlah_tiket) DESC')
                    ->get();

                foreach ($rawCategory as $row) {
                    $realCategories[] = (string) $row->label;
                    $realCategoryCounts[] = (int) $row->jumlah;
                }

                $totalCategoryTickets = array_sum($realCategoryCounts);
                foreach ($realCategories as $index => $label) {
                    $count = $realCategoryCounts[$index] ?? 0;
                    $percentage = $totalCategoryTickets > 0
                        ? round(($count / $totalCategoryTickets) * 100, 1)
                        : 0.0;

                    $categoryBreakdown[] = [
                        'label' => $label,
                        'count' => $count,
                        'percentage' => $percentage,
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('Gagal memuat data kategori analitik PTW.', [
                    'ptw_id' => $ptw->id,
                    'period' => $period,
                    'error' => $e->getMessage(),
                ]);
                $realCategories = [];
                $realCategoryCounts = [];
                $categoryBreakdown = [];
            }
        }

        /* -------------------------------------------------------
         * 3. RAW DATA TABLE – transaksi terbaru pada periode aktif (50 row)
         * ----------------------------------------------------- */
        $transaksiRaw = collect();

        if ($tiketIds->isNotEmpty()) {
            try {
                $transaksiRaw = Transaksi::whereIn('tiket_id', $tiketIds)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->with(['tiket.tempatWisata', 'wisatawan.user'])
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->limit(50)
                    ->get();
            } catch (\Throwable $e) {
                Log::warning('Gagal memuat riwayat transaksi analitik PTW.', [
                    'ptw_id' => $ptw->id,
                    'period' => $period,
                    'error' => $e->getMessage(),
                ]);
                $transaksiRaw = collect();
            }
        }

        /* -------------------------------------------------------
         * 4. SUMMARY STATS – selaras dengan periode aktif
         * ----------------------------------------------------- */
        $totalRevenue = 0;
        $totalTiket = 0;
        $totalTransaksi = 0;

        if ($tiketIds->isNotEmpty()) {
            try {
                $statsQuery = Transaksi::whereIn('tiket_id', $tiketIds)
                    ->whereRaw('LOWER(status_transaksi) IN (?, ?, ?)', self::SUCCESS_STATUSES)
                    ->whereBetween('created_at', [$startDate, $endDate]);

                $countQuery = Transaksi::whereIn('tiket_id', $tiketIds)
                    ->whereBetween('created_at', [$startDate, $endDate]);

                $totalRevenue = (int) (clone $statsQuery)->sum('total_harga');
                $totalTiket = (int) (clone $statsQuery)->sum('jumlah_tiket');
                $totalTransaksi = (int) $countQuery->count();
            } catch (\Throwable $e) {
                Log::warning('Gagal memuat ringkasan statistik analitik PTW.', [
                    'ptw_id' => $ptw->id,
                    'period' => $period,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return view('ptw.analitik.index', compact(
            'user',
            'ptw',
            'period',
            'periodLabel',
            'trendSubtitle',
            'realLabels',
            'realData',
            'realCategories',
            'realCategoryCounts',
            'categoryBreakdown',
            'transaksiRaw',
            'totalRevenue',
            'totalTiket',
            'totalTransaksi'
        ));
    }
}
