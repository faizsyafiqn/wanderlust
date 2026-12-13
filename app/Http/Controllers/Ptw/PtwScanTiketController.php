<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use App\Models\PemilikTempatWisata;
use App\Models\TempatWisata;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PtwScanTiketController extends Controller
{
    /**
     * Resolve the PemilikTempatWisata record for the currently authenticated user.
     */
    protected function getAuthenticatedPtw(): ?PemilikTempatWisata
    {
        return PemilikTempatWisata::where('id_user', Auth::id())->first();
    }

    /**
     * Normalize booking codes by trimming whitespace and uppercasing.
     */
    protected function normalizeBookingCode(?string $rawCode): string
    {
        return strtoupper(trim((string) $rawCode));
    }

    /**
     * Strictly verify that a transaction's destination belongs to the authenticated PTW.
     */
    protected function isTransactionOwnedByPtw(Transaksi $transaksi, PemilikTempatWisata $ptw, Collection $ownedVenueIds): bool
    {
        $tempatWisata = $transaksi->tiket?->tempatWisata;

        return $tempatWisata !== null
            && (int) $tempatWisata->pemilik_id === (int) $ptw->id
            && $ownedVenueIds->contains($tempatWisata->id);
    }

    /**
     * Check whether the transaction status represents a paid/valid E-Ticket.
     */
    protected function isValidPaidStatus(?string $status): bool
    {
        return in_array(strtolower(trim((string) $status)), ['berhasil', 'paid', 'success'], true);
    }

    /**
     * Check whether the transaction is still awaiting payment verification.
     */
    protected function isPendingStatus(?string $status): bool
    {
        return in_array(strtolower(trim((string) $status)), ['menunggu_verifikasi', 'pending'], true);
    }

    /**
     * Format the scan timestamp in Indonesian locale for clear gate feedback.
     */
    protected function formatScannedAt(Transaksi $transaksi): string
    {
        if (!$transaksi->scanned_at) {
            return 'sebelumnya';
        }

        return $transaksi->scanned_at->copy()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB';
    }

    /**
     * Atomically mark a valid unused ticket as used (single-use 1x kunjungan).
     */
    protected function performAtomicCheckIn(Transaksi $transaksi): bool
    {
        $updated = DB::transaction(function () use ($transaksi) {
            return Transaksi::where('id', $transaksi->id)
                ->where(function ($query) {
                    $query->where('is_used', false)
                        ->orWhereNull('is_used');
                })
                ->whereNull('scanned_at')
                ->update([
                    'is_used' => true,
                    'scanned_at' => now(),
                    'scanned_by' => Auth::id(),
                ]);
        });

        if ($updated > 0) {
            $transaksi->refresh();
            $transaksi->load(['tiket.tempatWisata', 'wisatawan.user', 'pembayaran', 'scanner']);
            return true;
        }

        return false;
    }

    /**
     * Display the PTW Scan Tiket page, check-in summary stats, validation result, and recent check-ins.
     */
    public function index()
    {
        $ptw = $this->getAuthenticatedPtw();

        if (!$ptw) {
            return redirect()->route('dashboard.ptw')
                ->with('error', 'Profil pemilik tempat wisata tidak ditemukan.');
        }

        $ownedVenues = TempatWisata::where('pemilik_id', $ptw->id)
            ->orderBy('nama_tempat')
            ->get(['id', 'nama_tempat', 'lokasi_kota']);

        $ownedVenueIds = $ownedVenues->pluck('id');

        $ownedTransactionsBase = Transaksi::whereHas('tiket.tempatWisata', function ($query) use ($ptw, $ownedVenueIds) {
            $query->where('pemilik_id', $ptw->id)
                ->whereIn('tempat_wisata.id', $ownedVenueIds);
        });

        $scannedTodayQuery = (clone $ownedTransactionsBase)
            ->whereNotNull('scanned_at')
            ->whereDate('scanned_at', today());

        $scannedTodayCount = (clone $scannedTodayQuery)->count();
        $scannedTodayPax = (int) (clone $scannedTodayQuery)->sum('jumlah_tiket');

        $readyToScanCount = (clone $ownedTransactionsBase)
            ->whereRaw('LOWER(status_transaksi) IN (?, ?, ?)', ['berhasil', 'paid', 'success'])
            ->where(function ($query) {
                $query->where('is_used', false)
                    ->orWhereNull('is_used');
            })
            ->whereNull('scanned_at')
            ->count();

        $totalScannedCount = (clone $ownedTransactionsBase)
            ->where(function ($query) {
                $query->where('is_used', true)
                    ->orWhereNotNull('scanned_at');
            })
            ->count();

        $recentScans = Transaksi::with(['tiket.tempatWisata', 'wisatawan.user', 'pembayaran', 'scanner'])
            ->whereHas('tiket.tempatWisata', function ($query) use ($ptw, $ownedVenueIds) {
                $query->where('pemilik_id', $ptw->id)
                    ->whereIn('tempat_wisata.id', $ownedVenueIds);
            })
            ->where(function ($query) {
                $query->where('is_used', true)
                    ->orWhereNotNull('scanned_at');
            })
            ->orderByDesc('scanned_at')
            ->orderByDesc('updated_at')
            ->limit(15)
            ->get();

        $scanResult = session('scan_result');
        $scannedTransaction = null;

        if (is_array($scanResult) && !empty($scanResult['transaksi_id'])) {
            $candidate = Transaksi::with(['tiket.tempatWisata', 'wisatawan.user', 'pembayaran', 'scanner'])
                ->find($scanResult['transaksi_id']);

            if ($candidate && $this->isTransactionOwnedByPtw($candidate, $ptw, $ownedVenueIds)) {
                $scannedTransaction = $candidate;
            }
        }

        return view('ptw.scan.index', compact(
            'ptw',
            'ownedVenues',
            'scannedTodayCount',
            'scannedTodayPax',
            'readyToScanCount',
            'totalScannedCount',
            'recentScans',
            'scanResult',
            'scannedTransaction'
        ));
    }

    /**
     * Validate a scanned or manually entered booking code (kode_transaksi) against the PTW's destinations.
     */
    public function validateTicket(Request $request): RedirectResponse
    {
        $ptw = $this->getAuthenticatedPtw();

        if (!$ptw) {
            abort(403, 'Profil pemilik tempat wisata tidak ditemukan.');
        }

        $request->validate([
            'kode_transaksi' => 'required|string|max:100',
            'auto_checkin' => 'nullable|boolean',
        ], [
            'kode_transaksi.required' => 'Masukkan atau pindai kode booking (kode transaksi) terlebih dahulu.',
        ]);

        $normalizedCode = $this->normalizeBookingCode($request->input('kode_transaksi'));

        if ($normalizedCode === '') {
            return redirect()->route('ptw.scan.index')
                ->withErrors(['kode_transaksi' => 'Kode booking tidak boleh kosong.'])
                ->withInput();
        }

        $autoCheckIn = $request->boolean('auto_checkin');
        $ownedVenueIds = TempatWisata::where('pemilik_id', $ptw->id)->pluck('id');

        $transaksi = Transaksi::with(['tiket.tempatWisata', 'wisatawan.user', 'pembayaran', 'scanner'])
            ->whereRaw('UPPER(kode_transaksi) = ?', [$normalizedCode])
            ->first();

        // 1. Booking code does not exist
        if (!$transaksi) {
            return redirect()->route('ptw.scan.index')
                ->withInput(['kode_transaksi' => $normalizedCode, 'auto_checkin' => $autoCheckIn])
                ->with('scan_result', [
                    'status' => 'not_found',
                    'tone' => 'danger',
                    'title' => 'Kode Tiket Tidak Ditemukan',
                    'message' => "Kode booking \"{$normalizedCode}\" tidak terdaftar di sistem. Periksa kembali kode transaksi pada E-Ticket pengunjung.",
                    'kode_input' => $normalizedCode,
                    'transaksi_id' => null,
                    'can_checkin' => false,
                ]);
        }

        // 2. Strict PTW destination ownership scoping (do not expose foreign PTW data)
        if (!$this->isTransactionOwnedByPtw($transaksi, $ptw, $ownedVenueIds)) {
            return redirect()->route('ptw.scan.index')
                ->withInput(['kode_transaksi' => $normalizedCode, 'auto_checkin' => $autoCheckIn])
                ->with('scan_result', [
                    'status' => 'forbidden_venue',
                    'tone' => 'danger',
                    'title' => 'Tiket Bukan Milik Destinasi Anda',
                    'message' => "Kode booking \"{$normalizedCode}\" terdaftar untuk destinasi wisata milik mitra lain dan tidak dapat divalidasi di lokasi Anda.",
                    'kode_input' => $normalizedCode,
                    'transaksi_id' => null,
                    'can_checkin' => false,
                ]);
        }

        // 3. Payment still pending verification
        if ($this->isPendingStatus($transaksi->status_transaksi)) {
            return redirect()->route('ptw.scan.index')
                ->withInput(['kode_transaksi' => $normalizedCode, 'auto_checkin' => $autoCheckIn])
                ->with('scan_result', [
                    'status' => 'pending_payment',
                    'tone' => 'warning',
                    'title' => 'Pembayaran Belum Diverifikasi',
                    'message' => 'Tiket belum valid untuk masuk karena status pembayaran masih Menunggu Verifikasi. Silakan tinjau transaksi di menu Verifikasi Transaksi terlebih dahulu.',
                    'kode_input' => $normalizedCode,
                    'transaksi_id' => $transaksi->id,
                    'can_checkin' => false,
                ]);
        }

        // 4. Failed, rejected, or non-paid transaction
        if (!$this->isValidPaidStatus($transaksi->status_transaksi)) {
            $reasonSuffix = !empty($transaksi->catatan_transaksi)
                ? ' Alasan: ' . $transaksi->catatan_transaksi
                : '';

            return redirect()->route('ptw.scan.index')
                ->withInput(['kode_transaksi' => $normalizedCode, 'auto_checkin' => $autoCheckIn])
                ->with('scan_result', [
                    'status' => 'failed_payment',
                    'tone' => 'danger',
                    'title' => 'Tiket Tidak Valid (Transaksi Gagal)',
                    'message' => 'Transaksi ini berstatus gagal atau ditolak sehingga E-Ticket tidak berlaku untuk akses masuk.' . $reasonSuffix,
                    'kode_input' => $normalizedCode,
                    'transaksi_id' => $transaksi->id,
                    'can_checkin' => false,
                ]);
        }

        // 5. Enforce single-use entry (1x kunjungan)
        if ($transaksi->isUsed()) {
            $usedAt = $this->formatScannedAt($transaksi);

            return redirect()->route('ptw.scan.index')
                ->withInput(['kode_transaksi' => $normalizedCode, 'auto_checkin' => $autoCheckIn])
                ->with('scan_result', [
                    'status' => 'already_used',
                    'tone' => 'used',
                    'title' => 'Tiket Sudah Digunakan',
                    'message' => "E-Ticket ini hanya berlaku untuk 1x kunjungan dan sudah pernah digunakan (check-in) pada {$usedAt}. Tiket tidak dapat digunakan masuk untuk kedua kalinya.",
                    'kode_input' => $normalizedCode,
                    'transaksi_id' => $transaksi->id,
                    'can_checkin' => false,
                ]);
        }

        // 6. Valid paid & unused ticket: either auto check-in immediately or show confirmation step
        if ($autoCheckIn) {
            if (!$this->performAtomicCheckIn($transaksi)) {
                $transaksi->refresh();
                $usedAt = $this->formatScannedAt($transaksi);

                return redirect()->route('ptw.scan.index')
                    ->withInput(['kode_transaksi' => $normalizedCode, 'auto_checkin' => true])
                    ->with('scan_result', [
                        'status' => 'already_used',
                        'tone' => 'used',
                        'title' => 'Tiket Sudah Digunakan',
                        'message' => "E-Ticket ini baru saja digunakan pada {$usedAt} dan tidak dapat digunakan ulang (berlaku 1x kunjungan).",
                        'kode_input' => $normalizedCode,
                        'transaksi_id' => $transaksi->id,
                        'can_checkin' => false,
                    ]);
            }

            return redirect()->route('ptw.scan.index')
                ->withInput(['kode_transaksi' => '', 'auto_checkin' => true])
                ->with('scan_result', [
                    'status' => 'checked_in',
                    'tone' => 'success',
                    'title' => 'Tiket Valid & Check-In Berhasil',
                    'message' => "E-Ticket {$transaksi->kode_transaksi} tervalidasi dan telah ditandai digunakan untuk {$transaksi->jumlah_tiket} orang. Pengunjung dipersilakan masuk.",
                    'kode_input' => $normalizedCode,
                    'transaksi_id' => $transaksi->id,
                    'can_checkin' => false,
                ]);
        }

        return redirect()->route('ptw.scan.index')
            ->withInput(['kode_transaksi' => $normalizedCode, 'auto_checkin' => false])
            ->with('scan_result', [
                'status' => 'valid_ready',
                'tone' => 'ready',
                'title' => 'Tiket Valid — Siap Digunakan',
                'message' => 'Pembayaran lunas dan tiket belum pernah digunakan. Periksa detail pengunjung di bawah, lalu klik "Konfirmasi Masuk / Check-In" untuk menandai tiket sebagai sudah digunakan.',
                'kode_input' => $normalizedCode,
                'transaksi_id' => $transaksi->id,
                'can_checkin' => true,
            ]);
    }

    /**
     * Confirm visitor admission and atomically mark a validated ticket as used (1x kunjungan).
     */
    public function checkIn(Request $request, $id): RedirectResponse
    {
        $ptw = $this->getAuthenticatedPtw();

        if (!$ptw) {
            abort(403, 'Profil pemilik tempat wisata tidak ditemukan.');
        }

        $ownedVenueIds = TempatWisata::where('pemilik_id', $ptw->id)->pluck('id');
        $transaksi = Transaksi::with(['tiket.tempatWisata', 'wisatawan.user', 'pembayaran', 'scanner'])
            ->findOrFail($id);

        if (!$this->isTransactionOwnedByPtw($transaksi, $ptw, $ownedVenueIds)) {
            abort(403, 'Anda tidak memiliki akses untuk melakukan check-in tiket destinasi ini.');
        }

        if ($this->isPendingStatus($transaksi->status_transaksi)) {
            return redirect()->route('ptw.scan.index')
                ->with('scan_result', [
                    'status' => 'pending_payment',
                    'tone' => 'warning',
                    'title' => 'Check-In Ditolak — Pembayaran Belum Diverifikasi',
                    'message' => 'Transaksi ini masih berstatus Menunggu Verifikasi sehingga belum dapat di-check-in.',
                    'kode_input' => $transaksi->kode_transaksi,
                    'transaksi_id' => $transaksi->id,
                    'can_checkin' => false,
                ]);
        }

        if (!$this->isValidPaidStatus($transaksi->status_transaksi)) {
            return redirect()->route('ptw.scan.index')
                ->with('scan_result', [
                    'status' => 'failed_payment',
                    'tone' => 'danger',
                    'title' => 'Check-In Ditolak — Transaksi Tidak Valid',
                    'message' => 'Transaksi ini berstatus gagal atau tidak valid sehingga tidak dapat di-check-in.',
                    'kode_input' => $transaksi->kode_transaksi,
                    'transaksi_id' => $transaksi->id,
                    'can_checkin' => false,
                ]);
        }

        if ($transaksi->isUsed() || !$this->performAtomicCheckIn($transaksi)) {
            $transaksi->refresh();
            $usedAt = $this->formatScannedAt($transaksi);

            return redirect()->route('ptw.scan.index')
                ->with('scan_result', [
                    'status' => 'already_used',
                    'tone' => 'used',
                    'title' => 'Tiket Sudah Digunakan',
                    'message' => "Check-in ditolak: E-Ticket ini sudah pernah digunakan pada {$usedAt} dan hanya berlaku untuk 1x kunjungan.",
                    'kode_input' => $transaksi->kode_transaksi,
                    'transaksi_id' => $transaksi->id,
                    'can_checkin' => false,
                ]);
        }

        return redirect()->route('ptw.scan.index')
            ->with('scan_result', [
                'status' => 'checked_in',
                'tone' => 'success',
                'title' => 'Check-In Berhasil — Pengunjung Diizinkan Masuk',
                'message' => "E-Ticket {$transaksi->kode_transaksi} berhasil di-check-in untuk {$transaksi->jumlah_tiket} orang dan kini ditandai sudah digunakan (1x kunjungan).",
                'kode_input' => $transaksi->kode_transaksi,
                'transaksi_id' => $transaksi->id,
                'can_checkin' => false,
            ]);
    }
}
