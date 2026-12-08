<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\JenisTiketController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengunjungEventController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminPemesananController;
use App\Http\Controllers\AdminPembayaranController;
use App\Http\Controllers\AdminTiketController;
use App\Http\Controllers\RiwayatPemesananController;
use App\Http\Controllers\PesertaDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\PesertaProfilController;
use App\Http\Controllers\AdminTransaksiController;

// ==========================================
// HALAMAN PENGUNJUNG
// ==========================================

Route::get('/', [PengunjungEventController::class, 'index'])
    ->name('home');

Route::get('/event/{id}', [PengunjungEventController::class, 'detail'])
    ->name('event.detail');


// ==========================================
// WEBHOOK MIDTRANS
// ==========================================

Route::post('/midtrans/webhook', [PembayaranController::class, 'handleNotification'])
    ->name('midtrans.webhook');


// ==========================================
// LOGIN DAN REGISTER
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');


    // Lupa Password
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->name('password.update');


});


// ==========================================
// PENGGUNA YANG SUDAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ======================================
    // KHUSUS ADMIN
    // ======================================

        Route::middleware('role:admin')->group(function () {

         Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

         Route::get('/admin/analitik', [AdminDashboardController::class, 'analitik'])
         ->name('admin.analitik');


        // Kelola Acara
        Route::get('/admin/event', [EventController::class, 'index'])
            ->name('admin.event.index');

        Route::get('/admin/event/create', [EventController::class, 'create'])
            ->name('admin.event.create');

        Route::post('/admin/event', [EventController::class, 'store'])
            ->name('admin.event.store');

        Route::get('/admin/event/{id}/edit', [EventController::class, 'edit'])
            ->name('admin.event.edit');

        Route::put('/admin/event/{id}', [EventController::class, 'update'])
            ->name('admin.event.update');
            Route::patch('/admin/event/{id}/publish', [EventController::class, 'publish'])
    ->name('admin.event.publish');
        Route::delete('/admin/event/{id}', [EventController::class, 'destroy'])
             ->name('admin.event.destroy');
        Route::delete('/admin/event/image/{imageId}', [EventController::class, 'destroyImage'])
            ->name('admin.event.image.destroy');


        // Kelola Kategori
        Route::get('/admin/kategori', [KategoriController::class, 'index'])
            ->name('admin.kategori.index');

        Route::post('/admin/kategori', [KategoriController::class, 'store'])
            ->name('admin.kategori.store');

        Route::put('/admin/kategori/{kategori}', [KategoriController::class, 'update'])
            ->name('admin.kategori.update');

        Route::delete('/admin/kategori/{kategori}', [KategoriController::class, 'destroy'])
            ->name('admin.kategori.destroy');

        // Kelola Pengguna
        Route::get('/admin/pengguna', [UserController::class, 'index'])
            ->name('admin.pengguna.index');

        Route::patch('/admin/pengguna/{user}/status', [UserController::class, 'toggleStatus'])
            ->name('admin.pengguna.status');

        Route::delete('/admin/pengguna/{user}', [UserController::class, 'destroy'])
            ->name('admin.pengguna.destroy');
        // Kelola Transaksi Terpadu
        Route::get('/admin/transaksi', [AdminTransaksiController::class, 'index'])
            ->name('admin.transaksi.index');
        Route::get('/admin/transaksi/acara/{eventId}', [AdminTransaksiController::class, 'show'])
    ->name('admin.transaksi.event');

        Route::patch(
        '/admin/event/{id}/cancel',
        [EventController::class, 'cancel']
    )->name('admin.event.cancel');

        // Kelola Pemesanan
        Route::get('/admin/pemesanan', [AdminPemesananController::class, 'index'])
            ->name('admin.pemesanan.index');

        Route::get('/admin/pemesanan/acara/{eventId}', [AdminPemesananController::class, 'byEvent'])
            ->name('admin.pemesanan.event');

        Route::get('/admin/pemesanan/{id}', [AdminPemesananController::class, 'show'])
            ->name('admin.pemesanan.show');
        // Kelola Pembayaran
        Route::get('/admin/pembayaran', [AdminPembayaranController::class, 'index'])
            ->name('admin.pembayaran.index');

        Route::get('/admin/pembayaran/acara/{eventId}', [AdminPembayaranController::class, 'byEvent'])
            ->name('admin.pembayaran.event');

        Route::get('/admin/pembayaran/{id}', [AdminPembayaranController::class, 'show'])
            ->name('admin.pembayaran.show');
        // Kelola Data Tiket
        Route::get('/admin/tiket', [AdminTiketController::class, 'index'])
            ->name('admin.tiket.index');

        Route::get('/admin/tiket/acara/{eventId}', [AdminTiketController::class, 'byEvent'])
            ->name('admin.tiket.event');

        // Laporan Transaksi
            Route::get('/admin/laporan', [AdminLaporanController::class, 'index'])
                ->name('admin.laporan.index');

            Route::get('/admin/laporan/pdf', [AdminLaporanController::class, 'cetakPdf'])
            ->name('admin.laporan.pdf');

        // Kelola Jenis Tiket
        Route::get('/admin/jenis-tiket', [JenisTiketController::class, 'index'])
            ->name('admin.jenis-tiket.index');

        Route::get('/admin/jenis-tiket/create', [JenisTiketController::class, 'create'])
            ->name('admin.jenis-tiket.create');

        Route::post('/admin/jenis-tiket', [JenisTiketController::class, 'store'])
            ->name('admin.jenis-tiket.store');
        Route::get('/admin/jenis-tiket/{id}/edit', [JenisTiketController::class, 'edit'])
            ->name('admin.jenis-tiket.edit');

        Route::put('/admin/jenis-tiket/{id}', [JenisTiketController::class, 'update'])
            ->name('admin.jenis-tiket.update');

        Route::delete('/admin/jenis-tiket/{id}', [JenisTiketController::class, 'destroy'])
            ->name('admin.jenis-tiket.destroy');

    });


    // ======================================
    // KHUSUS PESERTA
    // ======================================

    Route::middleware('role:peserta')->group(function () {

        // Profil Peserta
     Route::get('/peserta/profil', [PesertaProfilController::class, 'index'])
            ->name('peserta.profil');

    Route::put('/peserta/profil', [PesertaProfilController::class, 'update'])
        ->name('peserta.profil.update');

        // Dashboard Peserta
        Route::get('/peserta/dashboard', [PesertaDashboardController::class, 'index'])
    ->name('peserta.dashboard');

        // Riwayat Pemesanan Peserta
        Route::get('/peserta/riwayat-pemesanan', [RiwayatPemesananController::class, 'index'])
         ->name('peserta.pemesanan.riwayat');


        // E-Ticket Peserta
        Route::get('/peserta/tiket', [TiketController::class, 'index'])
            ->name('peserta.tiket.index');


        // Checkout / Pemesanan Tiket
        Route::get('/peserta/event/{eventId}/checkout', [PemesananController::class, 'create'])
            ->name('peserta.pemesanan.create');

        Route::post('/peserta/event/{eventId}/checkout', [PemesananController::class, 'store'])
            ->name('peserta.pemesanan.store');

    });

});
