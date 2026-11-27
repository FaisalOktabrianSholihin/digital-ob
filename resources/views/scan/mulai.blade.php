@extends('layouts.app')
@section('title', 'Scan QR Ruangan')
@section('subtitle', 'Arahkan kamera ke QR yang tertempel di ruangan')

@section('content')
<div class="mx-auto max-w-lg space-y-4">
    <x-ui.card title="Pemindai QR" subtitle="Atau cukup scan memakai kamera bawaan HP" icon="scan-line">
        <div id="reader" class="overflow-hidden rounded-2xl bg-slate-900"></div>
        <p id="pesan" class="mt-3 text-center text-sm text-slate-500">Mengaktifkan kamera…</p>
        <div class="mt-4 flex justify-center">
            <x-ui.button type="button" variant="secondary" icon="refresh-cw" onclick="location.reload()">Muat ulang kamera</x-ui.button>
        </div>
    </x-ui.card>
    <x-ui.card title="Riwayat Saya" icon="clipboard-list">
        <a href="{{ route('riwayat.index') }}" class="text-sm font-semibold text-brand-600 hover:underline">Lihat checklist yang sudah saya isi →</a>
    </x-ui.card>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const pesan = document.getElementById('pesan');
    const scanner = new Html5Qrcode('reader');
    scanner.start(
        { facingMode: 'environment' },
        { fps: 10, qrbox: { width: 240, height: 240 } },
        (teks) => {
            try {
                const u = new URL(teks);
                // Hanya terima QR dari website ini sendiri.
                if (u.host === location.host && u.pathname.startsWith('/scan/')) {
                    scanner.stop().catch(() => {});
                    pesan.textContent = 'QR dikenali, membuka form…';
                    location.href = u.href;
                } else {
                    pesan.textContent = 'QR ini bukan QR ruangan dari sistem ini.';
                }
            } catch (e) { pesan.textContent = 'QR tidak dikenali.'; }
        }
    ).then(() => pesan.textContent = 'Arahkan ke QR ruangan.')
     .catch(() => pesan.textContent = 'Kamera tidak bisa diakses. Izinkan akses kamera, atau scan QR dengan kamera bawaan HP.');
</script>
@endpush
