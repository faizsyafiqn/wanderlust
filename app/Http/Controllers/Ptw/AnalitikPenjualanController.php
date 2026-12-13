<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PemilikTempatWisata;
use App\Models\TempatWisata;
use App\Models\TiketTempatWisata;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalitikPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $ptw  = PemilikTempatWisata::where('id_user', $user->id_user)->first();

        if (!$ptw) {
            return redirect()->route('dashboard.ptw')
                ->with('error', 'Profil organisasi belum ditemukan.');
        }

        // Ambil semua ID wisata milik PTW ini
        $venueIds = TempatWisata::where('pemilik_id', $ptw->id)->pluck('id');

        // Ambil semua ID tiket yang berada di wisata milik PTW ini
        $tiketIds = TiketTempatWisata::whereIn('tempat_wisata_id', $venueIds)->pluck('id');

        $period = $request->input('period', 'bulanan');
        $startDate = null;
        $endDate = Carbon::now()->endOfDay();

        /* -------------------------------------------------------
         * 1. DATA TREND – group transaksi by tanggal/minggu/bulan
         * ----------------------------------------------------- */
        $realData = [];
        $realLabels = [];

        try {
            $query = Transaksi::whereIn('tiket_id', $tiketIds)
                ->where('status_transaksi', 'berhasil');

            if ($period == 'harian') {
                $startDate = Carbon::now()->subDays(6)->startOfDay();
                $query->whereBetween('created_at', [$startDate, $endDate]);
                
                $rawTrend = $query->select(
                        DB::raw('DATE(created_at) as tanggal'),
                        DB::raw('SUM(total_harga) as total')
                    )
                    ->groupBy('tanggal')
                    ->orderBy('tanggal')
                    ->get()
                    ->keyBy('tanggal');

                for ($i = 6; $i >= 0; $i--) {
                    $date   = Carbon::now()->subDays($i)->format('Y-m-d');
                    $label  = Carbon::now()->subDays($i)->format('d M');
                    $realLabels[] = $label;
                    $realData[]   = isset($rawTrend[$date]) ? (int) $rawTrend[$date]->total : 0;
                }
            } elseif ($period == 'mingguan') {
                $startDate = Carbon::now()->subWeeks(3)->startOfWeek(); // 4 weeks total
                $query->whereBetween('created_at', [$startDate, $endDate]);

                $rawTrend = $query->select('created_at', 'total_harga')->get();

                for ($i = 3; $i >= 0; $i--) {
                    $realLabels[] = 'Minggu ' . (4 - $i);
                    $realData[] = 0;
                }

                foreach ($rawTrend as $transaksi) {
                    $diff = $transaksi->created_at->diffInWeeks(Carbon::now()->startOfWeek());
                    $index = 3 - $diff;
                    if ($index >= 0 && $index <= 3) {
                        $realData[$index] += $transaksi->total_harga;
                    }
                }
            } elseif ($period == 'tahunan') {
                $startDate = Carbon::now()->startOfYear();
                $query->whereBetween('created_at', [$startDate, $endDate]);

                $rawTrend = $query->select('created_at', 'total_harga')->get();

                $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                for ($i = 1; $i <= 12; $i++) {
                    $realLabels[] = $months[$i - 1];
                    $realData[] = 0;
                }
                
                foreach ($rawTrend as $transaksi) {
                    $monthIndex = $transaksi->created_at->month - 1;
                    $realData[$monthIndex] += $transaksi->total_harga;
                }
            } else { // bulanan (default)
                $startDate = Carbon::now()->subDays(29)->startOfDay();
                $query->whereBetween('created_at', [$startDate, $endDate]);

                $rawTrend = $query->select(
                        DB::raw('DATE(created_at) as tanggal'),
                        DB::raw('SUM(total_harga) as total')
                    )
                    ->groupBy('tanggal')
                    ->orderBy('tanggal')
                    ->get()
                    ->keyBy('tanggal');

                for ($i = 29; $i >= 0; $i--) {
                    $date   = Carbon::now()->subDays($i)->format('Y-m-d');
                    $label  = Carbon::now()->subDays($i)->format('d M');
                    $realLabels[] = $label;
                    $realData[]   = isset($rawTrend[$date]) ? (int) $rawTrend[$date]->total : 0;
                }
            }
        } catch (\Exception $e) {
            $realLabels = [];
            $realData = [];
        }

        /* -------------------------------------------------------
         * 2. DATA KATEGORI – group by nama_tiket / kategori tiket
         * ----------------------------------------------------- */
        $realCategories = [];
        $realCategoryCounts   = [];

        try {
            $catQuery = Transaksi::whereIn('tiket_id', $tiketIds)
                ->where('status_transaksi', 'berhasil')
                ->join('tiket_tempat_wisata', 'transaksi.tiket_id', '=', 'tiket_tempat_wisata.id');

            if ($startDate) {
                $catQuery->whereBetween('transaksi.created_at', [$startDate, $endDate]);
            }

            $rawCategory = $catQuery->select(
                    'tiket_tempat_wisata.nama_tiket as label',
                    DB::raw('SUM(transaksi.jumlah_tiket) as jumlah')
                )
                ->groupBy('tiket_tempat_wisata.nama_tiket')
                ->orderByDesc('jumlah')
                ->get();

            foreach ($rawCategory as $row) {
                $realCategories[] = $row->label;
                $realCategoryCounts[]   = (int) $row->jumlah;
            }
        } catch (\Exception $e) {
            $realCategories = [];
            $realCategoryCounts   = [];
        }

        /* -------------------------------------------------------
         * 3. RAW DATA TABLE – transaksi terbaru (50 row)
         * ----------------------------------------------------- */
        $transaksiRaw = [];

        try {
            $txQuery = Transaksi::whereIn('tiket_id', $tiketIds)
                ->with(['tiket.tempatWisata', 'wisatawan.user'])
                ->orderByDesc('tanggal_transaksi');
            
            if ($startDate) {
                $txQuery->whereBetween('created_at', [$startDate, $endDate]);
            }
            
            $transaksiRaw = $txQuery->limit(50)->get();
        } catch (\Exception $e) {
            $transaksiRaw = collect();
        }

        /* -------------------------------------------------------
         * 4. SUMMARY STATS
         * ----------------------------------------------------- */
        $totalRevenue    = 0;
        $totalTiket      = 0;
        $totalTransaksi  = 0;

        try {
            $statsQuery = Transaksi::whereIn('tiket_id', $tiketIds)->where('status_transaksi', 'berhasil');
            $countQuery = Transaksi::whereIn('tiket_id', $tiketIds);
            
            if ($startDate) {
                $statsQuery->whereBetween('created_at', [$startDate, $endDate]);
                $countQuery->whereBetween('created_at', [$startDate, $endDate]);
            }

            $totalRevenue   = $statsQuery->sum('total_harga');
            $totalTiket     = $statsQuery->sum('jumlah_tiket');
            $totalTransaksi = $countQuery->count();
            
            // HYBRID MOCK FALLBACK: If there are no successful transactions, empty the chart arrays to trigger frontend fallback.
            if ($totalTransaksi == 0 || array_sum($realData) == 0) {
                $realLabels = [];
                $realData = [];
                $realCategories = [];
                $realCategoryCounts = [];
            }
            
        } catch (\Exception $e) {
            // stay 0
        }

        return view('ptw.analitik.index', compact(
            'user',
            'ptw',
            'period',
            'realLabels',
            'realData',
            'realCategories',
            'realCategoryCounts',
            'transaksiRaw',
            'totalRevenue',
            'totalTiket',
            'totalTransaksi'
        ));
    }
}
