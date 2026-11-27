@props(['title' => null, 'charts' => true])
@php
    $brand = config('ui.brand');
    $font  = config('ui.font', 'Plus Jakarta Sans');
    $vars  = collect($brand)->map(fn ($v, $k) => "--b{$k}:{$v}")->implode(';');
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?: config('ui.name') }}</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
{{-- PWA: bisa dipasang ke layar utama HP --}}
<link rel="manifest" href="{{ route('pwa.manifest') }}">
<meta name="theme-color" content="#0d6538">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="{{ config('ui.name') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => navigator.serviceWorker.register(@js(url('/sw.js'))).catch(() => {}));
    }
    // Simpan permintaan pasang dari browser (Chrome/Edge/Android) agar bisa dipicu lewat tombol sendiri
    window.pwa = { prompt: null };
    window.addEventListener('beforeinstallprompt', (e) => { e.preventDefault(); window.pwa.prompt = e; window.dispatchEvent(new Event('pwa-siap')); });
    window.addEventListener('appinstalled', () => { window.pwa.prompt = null; window.dispatchEvent(new Event('pwa-terpasang')); });
    function pasangApp() {
        const ua = navigator.userAgent;
        let ditunda = 0;
        try { ditunda = parseInt(localStorage.getItem('pwa-tunda') || '0', 10); } catch (e) {}
        return {
            siap: !!window.pwa.prompt,
            terpasang: window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true,
            ios: /iphone|ipad|ipod/i.test(ua),
            android: /android/i.test(ua),
            tunda: ditunda > Date.now(),
            panduan: false,
            init() {
                window.addEventListener('pwa-siap', () => this.siap = true);
                window.addEventListener('pwa-terpasang', () => this.terpasang = true);
            },
            get tampil() { return !this.terpasang && !this.tunda && (this.siap || this.ios || this.android); },
            async pasang() {
                if (window.pwa.prompt) {
                    window.pwa.prompt.prompt();
                    await window.pwa.prompt.userChoice;
                    window.pwa.prompt = null; this.siap = false;
                } else { this.panduan = true; }
            },
            sembunyi() { // sembunyikan 7 hari
                this.tunda = true;
                try { localStorage.setItem('pwa-tunda', String(Date.now() + 7 * 864e5)); } catch (e) {}
            }
        };
    }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', $font) }}:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config = { theme: { extend: { fontFamily: { sans: [@js($font), 'ui-sans-serif', 'system-ui', 'sans-serif'] }, colors: { brand: @js($brand) } } } }</script>
<script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
@if ($charts)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endif
<script>
    document.addEventListener('alpine:init', () => {
        // Dialog konfirmasi: <form data-confirm="..." data-judul="..." data-tombol="..." data-tipe="bahaya|info">
        Alpine.store('dialog', {
            show: false, judul: '', pesan: '', tombol: 'Ya, lanjutkan', tipe: 'bahaya', form: null,
            buka(form) {
                this.form = form;
                this.judul = form.dataset.judul || 'Konfirmasi';
                this.pesan = form.dataset.confirm || 'Yakin ingin melanjutkan?';
                this.tombol = form.dataset.tombol || 'Ya, lanjutkan';
                this.tipe = form.dataset.tipe || 'bahaya';
                this.show = true;
            },
            batal() { this.show = false; this.form = null; },
            ya() { const f = this.form; this.show = false; this.form = null; if (f) { f.dataset.confirmed = '1'; f.requestSubmit ? f.requestSubmit() : f.submit(); } }
        });
        // Pratinjau (iframe): $store.preview.open({url, raw, title, ping})  ping = URL POST opsional (mis. catat log)
        Alpine.store('preview', {
            show: false, url: '', raw: '', title: '', loading: false,
            open(o) {
                this.url = o.url; this.raw = o.raw || o.url; this.title = o.title || ''; this.show = true; this.loading = true;
                if (o.ping) fetch(o.ping, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } }).catch(() => {});
            },
            close() { this.show = false; this.url = ''; }
        });
        // Toast dari JS: $store.toast.push('Tersimpan', 'sukses' | 'gagal' | 'info')
        Alpine.store('toast', {
            items: [],
            push(pesan, tipe = 'sukses') { const id = Date.now() + Math.random(); this.items.push({ id, pesan, tipe }); setTimeout(() => this.hapus(id), 4500); },
            hapus(id) { this.items = this.items.filter(i => i.id !== id); }
        });
    });
</script>
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.8/dist/cdn.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
<style>
    :root{ {!! $vars !!} }
    [x-cloak]{display:none!important}
    body{background:color-mix(in srgb,var(--b50) 55%,white)}
    .nav-link{display:flex;align-items:center;gap:.75rem;border-radius:.75rem;padding:.55rem .75rem;font-size:.875rem;font-weight:500;color:var(--b200);transition:.15s}
    .nav-link:hover{background:rgba(255,255,255,.08);color:#fff}
    .nav-link.active{background:linear-gradient(90deg,rgba(255,255,255,.20),rgba(255,255,255,.07));color:#fff;box-shadow:inset 3px 0 0 var(--b400)}
    .nav-label{padding:.25rem .75rem;margin:1.1rem 0 .35rem;font-size:.65rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--b300)}
    .field{width:100%;border-radius:.75rem;border:1px solid #e2e8f0;background:#fff;padding:.65rem .9rem;font-size:.875rem;outline:none;transition:.15s}
    .field:focus{border-color:var(--b500);box-shadow:0 0 0 4px color-mix(in srgb,var(--b500) 14%,transparent)}
    .field.err{border-color:#fb7185}
    .lbl{display:block;margin-bottom:.35rem;font-size:.8rem;font-weight:600;color:#334155}
    .sidebar-scroll::-webkit-scrollbar{width:6px}.sidebar-scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.15);border-radius:9px}
    html{-webkit-text-size-adjust:100%}
    input,select,textarea{font-size:16px} /* cegah zoom otomatis iOS saat mengetik */
    @media (min-width:640px){input,select,textarea{font-size:.875rem}}
    .field{min-height:2.75rem}
    button,a{-webkit-tap-highlight-color:transparent}
</style>
