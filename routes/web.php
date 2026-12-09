<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JurnalExportController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\OrderingController;
use App\Http\Controllers\PemesananExportController;
use App\Http\Controllers\QrMejaController;
use App\Http\Controllers\RekomendasiController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// ROUTE UTAMA
// =========================================================================
Route::redirect('/', '/login');

// SATU PINTU LOGIN untuk semua staf (admin & kasir).
// Email atau ID login menentukan akun, peran akun menentukan halaman tujuan.
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.proses');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================================================================
// CUSTOMER QR ORDERING (tanpa login)
// =========================================================================
Route::prefix('order')->name('order.')->middleware('throttle:60,1')->group(function () {
    Route::get('/', [OrderingController::class, 'index'])->name('index');
    Route::post('/store-info', [OrderingController::class, 'storeInfo'])->name('storeInfo');
    Route::get('/menu', [OrderingController::class, 'menu'])->name('menu');
    Route::post('/add-to-cart', [OrderingController::class, 'addToCart'])->name('addToCart');
    Route::post('/remove-from-cart', [OrderingController::class, 'removeFromCart'])->name('removeFromCart');
    Route::post('/update-cart', [OrderingController::class, 'updateCart'])->name('updateCart');
    Route::get('/checkout', [OrderingController::class, 'checkout'])->name('checkout');
    Route::post('/payment', [OrderingController::class, 'payment'])->name('payment');
    Route::get('/success', [OrderingController::class, 'success'])->name('success');
    // Struk PDF: hanya bisa dibuka lewat tautan bertanda tangan dari halaman pesanan berhasil
    Route::get('/struk/{kode}', [OrderingController::class, 'struk'])->middleware('signed')->name('struk');
    Route::post('/update-status', [OrderingController::class, 'updateStatus'])->name('updateStatus');
});

Route::get('/rekomendasi-menu', [RekomendasiController::class, 'getRekomendasi'])
    ->middleware('throttle:60,1')
    ->name('rekomendasi.menu');

// =========================================================================
// KASIR POS
// =========================================================================
// Semua halaman & aksi kasir wajib login sebagai kasir (karyawan) atau admin
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'peran:admin,kasir'])->group(function () {
    Route::get('/', [KasirController::class, 'index'])->name('index');

    Route::post('/checkout', [KasirController::class, 'checkout'])->name('checkout');
    Route::post('/payment', [KasirController::class, 'paymentSuccess'])->name('payment');
    Route::post('/payment-success', [KasirController::class, 'paymentSuccess'])->name('paymentSuccess');
    Route::get('/check-status/{orderId}', [KasirController::class, 'checkStatus'])->name('checkStatus');
    Route::post('/cancel/{orderId}', [KasirController::class, 'cancel'])->name('cancel');

    // Antrean pesanan aktif (termasuk pesanan pelanggan dari meja)
    Route::get('/pesanan', [KasirController::class, 'pesananAktif'])->name('pesanan');
    Route::post('/pesanan/{pemesanan}/lanjut', [KasirController::class, 'lanjutkanPesanan'])->name('pesanan.lanjut');
    Route::post('/pesanan/{pemesanan}/tunai', [KasirController::class, 'terimaTunai'])->name('pesanan.tunai');
    Route::post('/pesanan/{pemesanan}/batal', [KasirController::class, 'batalkanPesanan'])->name('pesanan.batal');
});

// =========================================================================
// MIDTRANS CALLBACK (dikecualikan dari CSRF di VerifyCsrfToken)
// =========================================================================
Route::post('/midtrans/callback', [KasirController::class, 'midtransCallback'])
    ->name('midtrans.callback');

// =========================================================================
// EXPORT PDF (khusus admin)
// =========================================================================
Route::middleware(['auth', 'peran:admin'])->group(function () {
    // QR tunggal untuk semua meja (dicetak admin)
    Route::get('/qr-meja/cetak', [QrMejaController::class, 'cetak'])->name('qr-meja.cetak');
    Route::get('/qr-meja/unduh', [QrMejaController::class, 'unduh'])->name('qr-meja.unduh');

    Route::get('/jurnal/export/pdf', [JurnalExportController::class, 'exportPdf'])->name('jurnal.export.pdf');
    Route::get('/pemesanan/export/pdf', [PemesananExportController::class, 'exportPdf'])->name('pemesanan.export.pdf');
});
