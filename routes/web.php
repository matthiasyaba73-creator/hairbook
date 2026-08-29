<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\AdminAuthController;

// ====================
// ROUTES PUBLIQUES (sans aucune authentification)
// ====================
Route::get('/', [BookingController::class, 'home'])->name('home');
Route::get('/services', [BookingController::class, 'services'])->name('services');

// Réservation
Route::get('/reserver', [BookingController::class, 'step1'])->name('booking.step1');
Route::post('/reserver/envoyer', [BookingController::class, 'send'])->name('booking.send');
Route::get('/reserver/confirmation', [BookingController::class, 'confirmation'])->name('booking.confirmation');

// QR Code (vérification publique)
Route::get('/qr/verify/{id}', [QRCodeController::class, 'verify'])->name('qr.verify');
Route::post('/qr/confirm/{id}', [QRCodeController::class, 'confirm'])->name('qr.confirm');

// ====================
// ADMIN AUTH (nom + postnom + mot de passe)
// ====================
Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/verify', [AdminAuthController::class, 'verifyPassword'])->name('admin.verify');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// ====================
// ADMIN PANEL (protégé par session)
// ====================
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/confirm/{id}', [AdminController::class, 'confirm'])->name('confirm');
    Route::post('/cancel/{id}', [AdminController::class, 'cancel'])->name('cancel');

    Route::get('/test-session', function () {
    return [
        'admin_authenticated' => session('admin_authenticated'),
        'admin_name' => session('admin_name'),
        'all' => session()->all(),
    ];
});
});