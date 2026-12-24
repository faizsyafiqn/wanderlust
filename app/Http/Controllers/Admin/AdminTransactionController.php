<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PemilikTempatWisata;
use App\Models\TempatWisata;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminTransactionController extends Controller
{
    /**
     * Platform service fee percentage used for global monitoring calculations (10%).
     */
    public const SERVICE_FEE_RATE = 0.10;

    /**
     * Resolve a clean display name for a PTW partner.
     */
    public static function resolvePartnerName(?PemilikTempatWisata $pemilik): string
    {
        if (! $pemilik) {
            return 'Mitra PTW';
        }

        $resolved = collect([
            $pemilik->nama_organisasi,
            $pemilik->user?->name,
        ])
            ->map(fn ($value) => trim((string) $value))
            ->first(fn ($value) => $value !== '' && $value !== '-');

        return $resolved ?: 'Mitra PTW';
    }

    /**
     * Calculate Gross, Platform Service Fee (10%), and Net Partner Value (90%)
     * for read-only monitoring display.
     *
     * @return array{gross: int, service_fee: int, net_partner: int, is_fee_applicable: bool, is_estimated: bool}
     */
    public static function calculateFeeBreakdown(int $grossAmount, string $status): array
    {
        $normalizedStatus = strtolower($status);
        $isFailed = in_array($normalizedStatus, ['gagal', 'ditolak', 'dibatalkan'], true);
        $isPending = in_array($normalizedStatus, ['menunggu_verifikasi', 'pending'], true);

        if ($isFailed || $grossAmount <= 0) {
            return [
                'gross' => max(0, $grossAmount),
                'service_fee' => 0,
                'net_partner' => 0,
                'is_fee_applicable' => false,
                'is_estimated' => false,
            ];
        }

        $serviceFee = (int) round($grossAmount * self::SERVICE_FEE_RATE);
        $netPartner = $grossAmount - $serviceFee;

        return [
            'gross' => $grossAmount,
            'service_fee' => $serviceFee,
            'net_partner' => $netPartner,
            'is_fee_applicable' => true,
            'is_estimated' => $isPending,
        ];
    }

    /**
     * Display the read-only Global Transaction Monitoring dashboard across all destinations and PTW partners.
     * Transaction payment verification and rejection are exclusively handled by PTW partners (ptw.transaksi.*).
     */
    public function index(Request $request)
    {
        $pesanan_masuk = Transaksi::with([
            'tiket.tempatWisata.pemilik.user',
            'wisatawan.user',
            'pembayaran',
        ])
            ->latest()
            ->get();

        $pesanan_masuk->each(function (Transaksi $trx) {
            $breakdown = self::calculateFeeBreakdown(
                (int) ($trx->total_harga ?? 0),
                (string) ($trx->status_transaksi ?? '')
            );

            $trx->setAttribute('monitoring_gross', $breakdown['gross']);
            $trx->setAttribute('monitoring_service_fee', $breakdown['service_fee']);
            $trx->setAttribute('monitoring_net_partner', $breakdown['net_partner']);
            $trx->setAttribute('monitoring_fee_applicable', $breakdown['is_fee_applicable']);
            $trx->setAttribute('monitoring_fee_estimated', $breakdown['is_estimated']);
        });

        $berhasilTransactions = $pesanan_masuk->filter(
            fn (Transaksi $trx) => in_array(strtolower((string) $trx->status_transaksi), ['berhasil', 'paid'], true)
        );
        $pendingTransactions = $pesanan_masuk->filter(
            fn (Transaksi $trx) => in_array(strtolower((string) $trx->status_transaksi), ['menunggu_verifikasi', 'pending'], true)
        );
        $gagalTransactions = $pesanan_masuk->filter(
            fn (Transaksi $trx) => in_array(strtolower((string) $trx->status_transaksi), ['gagal', 'ditolak', 'dibatalkan'], true)
        );

        $partnerCount = $pesanan_masuk
            ->map(fn (Transaksi $trx) => $trx->tiket?->tempatWisata?->pemilik_id)
            ->filter()
            ->unique()
            ->count();

        $destinationCount = $pesanan_masuk
            ->map(fn (Transaksi $trx) => $trx->tiket?->tempat_wisata_id)
            ->filter()
            ->unique()
            ->count();

        $serviceFeePercent = (int) round(self::SERVICE_FEE_RATE * 100);
        $netPartnerPercent = 100 - $serviceFeePercent;

        $monitoringSummary = [
            'service_fee_rate' => self::SERVICE_FEE_RATE,
            'service_fee_percent' => $serviceFeePercent,
            'net_partner_percent' => $netPartnerPercent,

            // Global transaction counts
            'total_count' => $pesanan_masuk->count(),
            'berhasil_count' => $berhasilTransactions->count(),
            'pending_count' => $pendingTransactions->count(),
            'gagal_count' => $gagalTransactions->count(),
            'partner_count' => $partnerCount,
            'destination_count' => $destinationCount,

            // Realized monitoring totals (status = berhasil)
            'gross_berhasil' => (int) $berhasilTransactions->sum('monitoring_gross'),
            'service_fee_berhasil' => (int) $berhasilTransactions->sum('monitoring_service_fee'),
            'net_partner_berhasil' => (int) $berhasilTransactions->sum('monitoring_net_partner'),

            // Prospective pending totals (status = menunggu_verifikasi, awaiting PTW verification)
            'gross_pending' => (int) $pendingTransactions->sum('monitoring_gross'),
            'service_fee_pending' => (int) $pendingTransactions->sum('monitoring_service_fee'),
            'net_partner_pending' => (int) $pendingTransactions->sum('monitoring_net_partner'),

            // Aggregate totals across all displayed rows
            'gross_all' => (int) $pesanan_masuk->sum('monitoring_gross'),
            'gross_gagal' => (int) $gagalTransactions->sum('monitoring_gross'),
            'service_fee_all_applicable' => (int) $pesanan_masuk->sum('monitoring_service_fee'),
            'net_partner_all_applicable' => (int) $pesanan_masuk->sum('monitoring_net_partner'),
        ];

        // Build destination filter collection: transactions first, merged safely with approved destinations
        $destinationMap = [];

        foreach ($pesanan_masuk as $trx) {
            $tempat = $trx->tiket?->tempatWisata;
            $destId = $tempat?->getKey() ?? $trx->tiket?->tempat_wisata_id;

            if ($destId === null || $destId === '') {
                continue;
            }

            $key = (int) $destId;

            if (! isset($destinationMap[$key])) {
                $namaTempat = trim((string) ($tempat?->nama_tempat ?? ''));
                $destinationMap[$key] = [
                    'id' => $key,
                    'nama_tempat' => $namaTempat !== '' ? $namaTempat : 'Destinasi #' . $key,
                    'nama_mitra' => self::resolvePartnerName($tempat?->pemilik),
                    'transaction_count' => 0,
                ];
            }

            $destinationMap[$key]['transaction_count']++;
        }

        if (class_exists(TempatWisata::class)) {
            $tempatTable = (new TempatWisata())->getTable();

            if (Schema::hasTable($tempatTable)) {
                $approvedQuery = TempatWisata::with('pemilik.user');

                if (Schema::hasColumn($tempatTable, 'status')) {
                    $approvedQuery->whereIn('status', ['disetujui', 'approved']);
                }

                foreach ($approvedQuery->get() as $tempat) {
                    $destId = $tempat->getKey();

                    if ($destId === null || $destId === '') {
                        continue;
                    }

                    $key = (int) $destId;

                    if (! isset($destinationMap[$key])) {
                        $namaTempat = trim((string) ($tempat->nama_tempat ?? ''));
                        $destinationMap[$key] = [
                            'id' => $key,
                            'nama_tempat' => $namaTempat !== '' ? $namaTempat : 'Destinasi #' . $key,
                            'nama_mitra' => self::resolvePartnerName($tempat->pemilik),
                            'transaction_count' => 0,
                        ];
                    }
                }
            }
        }

        $destinations = collect($destinationMap)
            ->sort(function (array $a, array $b) {
                $aHasTrx = $a['transaction_count'] > 0 ? 0 : 1;
                $bHasTrx = $b['transaction_count'] > 0 ? 0 : 1;

                if ($aHasTrx !== $bHasTrx) {
                    return $aHasTrx <=> $bHasTrx;
                }

                return strcasecmp($a['nama_tempat'], $b['nama_tempat']);
            })
            ->values();

        $rawDestinationId = trim((string) $request->query('destinasi', 'all'));
        $validDestinationIds = $destinations->pluck('id')->map(fn ($id) => (string) $id)->all();
        $selectedDestinationId = (
            $rawDestinationId !== '' &&
            $rawDestinationId !== 'all' &&
            in_array($rawDestinationId, $validDestinationIds, true)
        ) ? $rawDestinationId : 'all';

        return view('admin.pesanan.index', compact(
            'pesanan_masuk',
            'monitoringSummary',
            'destinations',
            'selectedDestinationId'
        ));
    }
}
