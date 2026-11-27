<!DOCTYPE html>
<html lang="id">
<head>
    <x-ui.head title="Cetak QR Ruangan" :charts="false" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        @media print { .no-print { display: none !important; } body { background: #fff !important; } .kartu { break-inside: avoid; box-shadow: none !important; } }
        [data-qr] img, [data-qr] canvas { margin: 0 auto; }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased">
    <div class="no-print sticky top-0 z-10 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white/90 px-6 py-3 backdrop-blur">
        <div><h1 class="font-bold">Cetak QR Ruangan</h1><p class="text-xs text-slate-500">{{ $areas->count() }} kartu · tempel di dekat pintu masing-masing ruangan</p></div>
        <div class="flex gap-2">
            <x-ui.button variant="secondary" icon="arrow-left" href="{{ route('master.area.index') }}">Kembali</x-ui.button>
            <x-ui.button type="button" icon="printer" onclick="window.print()">Cetak</x-ui.button>
        </div>
    </div>

    <div class="mx-auto grid max-w-5xl gap-5 p-6 sm:grid-cols-2 lg:grid-cols-3 print:grid-cols-2 print:gap-4 print:p-0">
        @foreach ($areas as $a)
            <div class="kartu rounded-3xl border-2 border-brand-700 bg-white p-6 text-center shadow-lg">
                <div class="flex items-center justify-center gap-2 text-brand-700">
                    <i data-lucide="{{ config('ui.icon') }}" class="h-5 w-5"></i><span class="text-sm font-extrabold tracking-wide">{{ config('ui.name') }}</span>
                </div>
                <p class="mt-1 text-[11px] font-semibold uppercase tracking-widest text-slate-400">Scan untuk isi checklist</p>
                <div data-qr="{{ $a->scanUrl() }}" class="my-4 inline-block rounded-xl bg-white p-2"></div>
                <h2 class="text-lg font-extrabold leading-tight">{{ $a->nama }}</h2>
                <p class="mt-1 text-xs text-slate-500">Form {{ $a->formTemplate->kode }} · {{ ucfirst($a->frekuensi) }}</p>
                <button type="button" onclick="unduh(this, @js($a->nama))" class="no-print mt-3 rounded-lg px-3 py-1.5 text-xs font-bold text-brand-700 ring-1 ring-brand-200 hover:bg-brand-50">Unduh PNG</button>
            </div>
        @endforeach
    </div>

    <script>
        document.querySelectorAll('[data-qr]').forEach(el => new QRCode(el, { text: el.dataset.qr, width: 200, height: 200, correctLevel: QRCode.CorrectLevel.M }));
        function unduh(btn, nama) {
            const c = btn.closest('.kartu').querySelector('canvas');
            const a = document.createElement('a');
            a.href = c.toDataURL('image/png'); a.download = 'QR-' + nama.replace(/[^\w]+/g, '-') + '.png'; a.click();
        }
        document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
    </script>
</body>
</html>
