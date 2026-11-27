<?php

use Illuminate\Support\Facades\Route;

// Halaman katalog komponen. Hanya aktif di lokal; hapus file ini saat produksi bila perlu.
// Daftarkan di routes/web.php:  require __DIR__.'/ui-kit.php';
if (app()->environment('local')) {
    Route::view('/ui-kit', 'ui-kit')->name('ui-kit');
    Route::view('/ui-kit/login', 'auth.login-example')->name('ui-kit.login');
}
