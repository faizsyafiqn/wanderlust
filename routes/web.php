<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController; 
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\Admin\TempatWisataController;
use App\Http\Controllers\Admin\VerifikasiDetailController;
use App\Http\Controllers\Ptw\AddPropertyPTWController; 
use App\Http\Controllers\Ptw\AddTicketPTWController;
use App\Http\Controllers\Ptw\DashboardPTWController;
use App\Http\Controllers\Ptw\EditPropertyPTWController;
use App\Http\Controllers\Ptw\EditTicketPTWController;
use App\Http\Controllers\Ptw\PtwProfileController;
use App\Http\Controllers\Ptw\PropertyPTWController; // Controller Terpusat
use App\Http\Controllers\Ptw\TicketPTWController;
use App\Http\Controllers\Ptw\AnalitikPenjualanController;
use App\Http\Controllers\Ptw\PtwTransactionController;
use App\Http\Controllers\Ptw\PtwScanTiketController;
use App\Http\Controllers\Wisatawan\BookmarkController; 
use App\Http\Controllers\Wisatawan\DestinasiController;
use App\Http\Controllers\Wisatawan\editProfilController;
use App\Http\Controllers\Wisatawan\HomeController;
use App\Http\Controllers\Wisatawan\PencarianController;
use App\Http\Controllers\Wisatawan\PenilaianController;
use App\Http\Controllers\Wisatawan\PesanTiketController;
use App\Http\Controllers\Wisatawan\ProfilController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\WisataController;
use App\Http\Controllers\Admin\MitraVerificationController;
use App\Http\Controllers\Admin\WisataVerificationController;

// --- 1. HALAMAN UTAMA (LANDING PAGE) ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- 2. AUTENTIKASI ---
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login/auth', [LoginController::class, 'authenticate'])->name('login.auth');

Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.store');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --- 3. ROLE PEMILIK (PTW) ---
Route::middleware(['auth', 'cekRole:pemilik'])->group(function () {
    Route::get('/dashboard-ptw', [DashboardPTWController::class, 'index'])->name('dashboard.ptw');
    Route::get('/profile-ptw', [PtwProfileController::class, 'index'])->name('ptw.profil.index');
    Route::post('/profile-ptw/update', [PtwProfileController::class, 'updateProfile'])->name('ptw.profil.update');
    Route::post('/profile-ptw/password', [PtwProfileController::class, 'updatePassword'])->name('ptw.profil.password');

    // --- CRUD WISATA (PROPERTI) ---
    Route::get('/properties-ptw', [PropertyPTWController::class, 'index'])->name('properties.ptw');
    Route::get('/properties-ptw/create', [PropertyPTWController::class, 'create'])->name('ptw.wisata.create');
    Route::post('/properties-ptw/store', [PropertyPTWController::class, 'store'])->name('ptw.wisata.store');
    Route::get('/properties-ptw/{id}/edit', [PropertyPTWController::class, 'edit'])->name('ptw.wisata.edit');
    Route::post('/properties-ptw/{id}/update', [PropertyPTWController::class, 'update'])->name('ptw.wisata.update');
    Route::delete('/properties-ptw/{id}', [PropertyPTWController::class, 'destroy'])->name('ptw.wisata.destroy');
    
    // --- CRUD TICKET ---
    Route::get('/properties-ptw/{id}/tickets', [TicketPTWController::class, 'index'])->name('properties.ptw.tickets');
    Route::get('/properties-ptw/{id}/tickets/create', [TicketPTWController::class, 'create'])->name('tickets.ptw.create');
    Route::post('/properties-ptw/{id}/tickets/store', [TicketPTWController::class, 'store'])->name('tickets.ptw.store');
    Route::get('/tickets-ptw/{id}/edit', [TicketPTWController::class, 'edit'])->name('tickets.ptw.edit');
    Route::post('/tickets-ptw/{id}/update', [TicketPTWController::class, 'update'])->name('tickets.ptw.update');
    Route::delete('/tickets-ptw/{id}', [TicketPTWController::class, 'destroy'])->name('tickets.ptw.destroy');

    // --- ANALITIK PENJUALAN ---
    Route::get('/ptw/analitik-penjualan', [AnalitikPenjualanController::class, 'index'])->name('ptw.analitik.index');

    // --- VERIFIKASI TRANSAKSI ---
    Route::get('/ptw/verifikasi-transaksi', [PtwTransactionController::class, 'index'])->name('ptw.transaksi.index');
    Route::post('/ptw/verifikasi-transaksi/{id}/verify', [PtwTransactionController::class, 'verify'])->name('ptw.transaksi.verify');
    Route::post('/ptw/verifikasi-transaksi/{id}/reject', [PtwTransactionController::class, 'reject'])->name('ptw.transaksi.reject');

    // --- SCAN TIKET (VALIDASI E-TICKET) ---
    Route::get('/ptw/scan-tiket', [PtwScanTiketController::class, 'index'])->name('ptw.scan.index');
    Route::post('/ptw/scan-tiket/validate', [PtwScanTiketController::class, 'validateTicket'])->name('ptw.scan.validate');
    Route::post('/ptw/scan-tiket/{id}/check-in', [PtwScanTiketController::class, 'checkIn'])->name('ptw.scan.checkin');
});

// --- 4. ROUTE PUBLIK WISATAWAN ---
Route::get('/home', [HomeController::class, 'index'])->name('home.detail');
// Route::get('/pencarian', [PencarianController::class, 'index'])->name('pencarian');
Route::get('/destinasi', [DestinasiController::class, 'index'])->name('destinasi.index'); 

// --- 5. GROUP WISATAWAN (LOGIN REQUIRED) ---
Route::middleware(['auth', 'cekRole:wisatawan'])->group(function () {
    Route::get('/profil', [\App\Http\Controllers\Wisatawan\ProfilController::class, 'showProfile'])->name('profil');
    Route::post('/favorit/toggle/{id}', [FavoriteController::class, 'toggle'])->name('favorit.toggle'); 
    Route::post('/penilaian/store', [PenilaianController::class, 'store'])->name('penilaian.store'); 
    Route::get('/pesan-tiket/{id_tiket}', [\App\Http\Controllers\Wisatawan\PesanTiketController::class, 'create'])->name('tiket.pesan'); 
    Route::match(['get', 'post'], '/pesan-tiket/{tiket_id}/checkout', [\App\Http\Controllers\Wisatawan\PesanTiketController::class, 'checkout'])->name('pesan.tiket.checkout'); 
    Route::post('/pesan-tiket/{tiket_id}/pay', [\App\Http\Controllers\Wisatawan\PesanTiketController::class, 'processPayment'])->name('pesan.tiket.pay'); 
    Route::get('/pesan-tiket/success/{transaksi_id}', [\App\Http\Controllers\Wisatawan\PesanTiketController::class, 'success'])->name('pesan_tiket.success'); 
    Route::get('/riwayat-transaksi', [\App\Http\Controllers\Wisatawan\PesanTiketController::class, 'history'])->name('transaksi.riwayat');
    Route::get('/e-ticket/{id}', [\App\Http\Controllers\Wisatawan\TransaksiController::class, 'showETicket'])->name('wisatawan.eticket');
    Route::get('/edit-profil', [\App\Http\Controllers\Wisatawan\editProfilController::class, 'show'])->name('edit-profil');
    Route::post('/update-profil', [\App\Http\Controllers\Wisatawan\editProfilController::class, 'update'])->name('update.profil');
    Route::get('/favorit', [\App\Http\Controllers\Wisatawan\FavoriteController::class, 'index'])->name('bookmark.index');
    Route::post('/favorit/toggle/{id}', [\App\Http\Controllers\Wisatawan\FavoriteController::class, 'toggle'])->name('favorit.toggle');
    Route::get('/daftar-penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::delete('/hapus-akun', [\App\Http\Controllers\Wisatawan\editProfilController::class, 'destroy'])->name('hapus.akun');
    Route::get('/detail/{id}', [App\Http\Controllers\Wisatawan\DestinasiController::class, 'show'])->name('wisatawan.detail');
    Route::get('/detail/{id}/download-pdf', [App\Http\Controllers\Wisatawan\DestinasiController::class, 'downloadPdf'])->name('wisatawan.detail.pdf');
    
    // --- TOP-UP SALDO ---
    Route::get('/topup', [\App\Http\Controllers\Wisatawan\TopupController::class, 'index'])->name('topup.index');
    Route::post('/topup', [\App\Http\Controllers\Wisatawan\TopupController::class, 'store'])->name('topup.store');
    Route::get('/topup/{id}', [\App\Http\Controllers\Wisatawan\TopupController::class, 'show'])->name('topup.show');
    Route::post('/topup/{id}/verify', [\App\Http\Controllers\Wisatawan\TopupController::class, 'verify'])->name('topup.verify');

    // --- ULASAN (REVIEW) ---
    Route::get('/ulasan/{tempatWisataId}', [\App\Http\Controllers\Wisatawan\ReviewController::class, 'create'])->name('ulasan.create');
    Route::post('/ulasan', [\App\Http\Controllers\Wisatawan\ReviewController::class, 'store'])->name('ulasan.store');
    Route::delete('/ulasan/{id}', [\App\Http\Controllers\Wisatawan\ReviewController::class, 'destroy'])->name('ulasan.destroy');
});

// --- 6. GROUP ADMIN ---
Route::get('/admin', [AdminController::class, 'index'])->name('dashboard.admin');
Route::patch('/admin/toggle/{id}', [AdminController::class, 'toggleStatus'])->name('admin.toggle');
Route::delete('/admin/destroy/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
Route::post('/admin/users/store', [AdminController::class, 'storeUser'])->name('admin.storeUser');
Route::delete('/admin/wisata/delete/{id}', [WisataController::class, 'destroy'])->name('wisata.delete');
Route::post('/admin/wisata/simpan', [WisataController::class, 'store'])->name('wisata.store');

// --- VERIFIKASI MITRA ---
Route::get('/admin/verification',                [MitraVerificationController::class, 'index'])->name('admin.mitra.verification.index');
Route::get('/admin/verification/{id}',           [MitraVerificationController::class, 'show'])->name('admin.mitra.verification.show');
Route::post('/admin/verification/{id}/approve',  [MitraVerificationController::class, 'approve'])->name('admin.mitra.verification.approve');
Route::post('/admin/verification/{id}/reject',   [MitraVerificationController::class, 'reject'])->name('admin.mitra.verification.reject');

// --- VERIFIKASI WISATA (DESTINASI) ---
Route::get('/admin/verifikasi-wisata',                [WisataVerificationController::class, 'index'])->name('admin.verifikasi-wisata.index');
Route::get('/admin/verifikasi-wisata/{id}',           [WisataVerificationController::class, 'show'])->name('admin.verifikasi-wisata.show');
Route::post('/admin/verifikasi-wisata/{id}/approve',  [WisataVerificationController::class, 'approve'])->name('admin.verifikasi-wisata.approve');
Route::post('/admin/verifikasi-wisata/{id}/reject',   [WisataVerificationController::class, 'reject'])->name('admin.verifikasi-wisata.reject');

// --- MONITORING TRANSAKSI GLOBAL (READ-ONLY) & ADMIN AUTH ROUTES ---
Route::middleware(['auth', 'cekRole:admin'])->group(function () {
    Route::get('/admin/monitoring-transaksi', [\App\Http\Controllers\Admin\AdminTransactionController::class, 'index'])->name('admin.pesanan.index');
    Route::get('/admin/verifikasi-pembayaran', function () {
        return redirect()->route('admin.pesanan.index');
    });
    
    // --- VERIFIKASI TOP-UP ---
    Route::get('/admin/verifikasi-topup', [\App\Http\Controllers\Admin\AdminTopupController::class, 'index'])->name('admin.topup.index');
    Route::post('/admin/verifikasi-topup/{id}/approve', [\App\Http\Controllers\Admin\AdminTopupController::class, 'approve'])->name('admin.topup.approve');
    Route::post('/admin/verifikasi-topup/{id}/reject', [\App\Http\Controllers\Admin\AdminTopupController::class, 'reject'])->name('admin.topup.reject');

    // --- PROFIL ADMINISTRATOR ---
    Route::get('/admin/profil', [AdminProfileController::class, 'index'])->name('admin.profil.index');
    Route::post('/admin/profil/update', [AdminProfileController::class, 'update'])->name('admin.profil.update');
    Route::post('/admin/profil/password', [AdminProfileController::class, 'updatePassword'])->name('admin.profil.password');
    Route::post('/admin/profil/logout-other-devices', [AdminProfileController::class, 'logoutOtherDevices'])->name('admin.profil.logout-other-devices');

    // --- MANAJEMEN USER (US-23) ---
    Route::get('/admin/users',                        [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users/{id}/block',            [\App\Http\Controllers\Admin\UserManagementController::class, 'blockUser'])->name('admin.blockUser');
    Route::post('/admin/users/{id}/unblock',          [\App\Http\Controllers\Admin\UserManagementController::class, 'unblockUser'])->name('admin.unblockUser');
    Route::get('/admin/users/{id}', [\App\Http\Controllers\Admin\UserManagementController::class, 'show'])->name('admin.users.show');
});

Route::get('/cek-db', function() {
    return "Nama Database yang dibaca Laravel saat ini adalah: " . env('DB_DATABASE');
});


Route::get('/fix-data', function() {
    $userId = 34; // ID akun kamu
    $check = \App\Models\PemilikTempatWisata::where('user_id', $userId)->first();
});


Route::get('/buat-profil-ptw', function() {
    $user = Auth::user();
    if (!$user) {
        return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu.');
    }

    $exists = \App\Models\PemilikTempatWisata::where('id_user', $user->id_user)->first();

    if (!$exists) {
        \App\Models\PemilikTempatWisata::create([
            'id_user' => $user->id_user,
            'nama_organisasi' => '-',
            'alamat_bisnis' => '-',
            'status_akun' => 'pending',
        ]);

        return redirect()->route('ptw.profil.index')
            ->with('success', 'Profil mitra berhasil dibuat. Silakan lengkapi data instansi Anda.');
    }

    return redirect()->route('dashboard.ptw');
});