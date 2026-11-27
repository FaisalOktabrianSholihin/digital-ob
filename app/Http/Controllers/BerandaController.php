<?php

namespace App\Http\Controllers;

class BerandaController extends Controller
{
    /** Arahkan sesuai peran: pimpinan/admin ke dashboard, petugas ke halaman scan. */
    public function __invoke()
    {
        return redirect()->route(auth()->user()->bisa('dashboard.lihat') ? 'dashboard' : 'scan.mulai');
    }
}
