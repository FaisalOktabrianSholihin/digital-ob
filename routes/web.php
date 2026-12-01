<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Master\AreaController;
use App\Http\Controllers\Master\FormTemplateController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('beranda'));

// PWA: manifest dibuat dinamis agar nama & alamat ikon mengikuti konfigurasi
Route::get('/manifest.webmanifest', function () {
    $manifest = [
        'id' => url('/'),
        'name' => config('ui.name').' — '.config('ui.tagline'),
        'short_name' => config('ui.name'),
        'description' => 'Digitalisasi checklist cleaning service: scan QR, centang, pantau.',
        'lang' => 'id',
        'start_url' => url('/beranda'),
        'scope' => url('/'),
        'display' => 'standalone',
        'orientation' => 'portrait',
        'background_color' => '#eef9f1',
        'theme_color' => '#0d6538',
        'icons' => [
            ['src' => asset('icons/icon-192.png'), 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => asset('icons/icon-512.png'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => asset('icons/icon-maskable-512.png'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
        ],
        'shortcuts' => [
            ['name' => 'Scan QR', 'url' => url('/scan'), 'icons' => [['src' => asset('icons/icon-192.png'), 'sizes' => '192x192']]],
            ['name' => 'Tugas Khusus', 'url' => url('/tugas'), 'icons' => [['src' => asset('icons/icon-192.png'), 'sizes' => '192x192']]],
            ['name' => 'Dashboard', 'url' => url('/dashboard'), 'icons' => [['src' => asset('icons/icon-192.png'), 'sizes' => '192x192']]],
        ],
    ];

    return response(json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 200, ['Content-Type' => 'application/manifest+json']);
})->name('pwa.manifest');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'proses'])->middleware('throttle:10,1')->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/beranda', BerandaController::class)->name('beranda');

    // Petugas: scan QR lalu isi checklist
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/scan', [ScanController::class, 'mulai'])->name('scan.mulai');
        Route::get('/scan/{token}', [ScanController::class, 'form'])->name('scan.form');
        Route::post('/scan/{token}', [ScanController::class, 'simpan'])->name('scan.simpan');
    });

    // Riwayat (petugas hanya melihat laporannya sendiri)
    Route::middleware('role:admin,pimpinan,petugas')->group(function () {
        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
        Route::get('/riwayat/{submission}', [RiwayatController::class, 'show'])->name('riwayat.show');
        Route::get('/riwayat/{submission}/foto', [RiwayatController::class, 'foto'])->name('riwayat.foto');
    });

    // Tugas khusus (pimpinan memberi tugas per wilayah, petugas menyelesaikan)
    Route::middleware('role:admin,pimpinan,petugas')->get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
    Route::middleware('role:admin,petugas')->post('/tugas/{tugas}/selesai', [TugasController::class, 'selesai'])->name('tugas.selesai');
    Route::middleware('role:admin,pimpinan')->prefix('tugas')->name('tugas.')->group(function () {
        Route::post('/', [TugasController::class, 'store'])->name('store');
        Route::get('/{tugas}/edit', [TugasController::class, 'edit'])->name('edit');
        Route::put('/{tugas}', [TugasController::class, 'update'])->name('update');
        Route::post('/{tugas}/batal', [TugasController::class, 'batal'])->name('batal');
        Route::delete('/{tugas}', [TugasController::class, 'destroy'])->name('destroy');
    });

    // Pimpinan & admin: dashboard
    Route::middleware('role:admin,pimpinan')->get('/dashboard', DashboardController::class)->name('dashboard');

    // Admin: master data
    Route::middleware('role:admin')->prefix('master')->name('master.')->group(function () {
        Route::get('area/qr-semua', [AreaController::class, 'qrSemua'])->name('area.qr-semua');
        Route::get('area/{area}/qr', [AreaController::class, 'qr'])->name('area.qr');
        Route::post('area/{area}/token', [AreaController::class, 'gantiToken'])->name('area.token');
        Route::resource('area', AreaController::class)->except('show');

        Route::resource('form', FormTemplateController::class)->parameters(['form' => 'template'])->except('show');
        Route::resource('user', UserController::class)->except('show');
    });
});

