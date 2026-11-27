{{-- Navigasi bawah khusus layar HP (disembunyikan di desktop). Butuh state Alpine `sidebar` dari <body>. --}}
@php
    $u = auth()->user();
    $item = collect([
        ['Dashboard', 'layout-dashboard', 'dashboard', 'dashboard.lihat', ['dashboard']],
        ['Scan', 'scan-line', 'scan.mulai', 'scan.isi', ['scan.*']],
        ['Tugas', 'list-todo', 'tugas.index', 'tugas.lihat', ['tugas.*']],
        ['Riwayat', 'clipboard-list', 'riwayat.index', 'riwayat.lihat', ['riwayat.*']],
    ])->filter(fn ($i) => $u && $u->bisa($i[3]));
@endphp
@if ($u)
<nav class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/95 backdrop-blur lg:hidden" style="padding-bottom:env(safe-area-inset-bottom,0px)">
    <div class="mx-auto flex max-w-xl items-stretch justify-around">
        @foreach ($item as [$label, $ikon, $rute, $izin, $aktif])
            @php $on = request()->routeIs(...$aktif); @endphp
            <a href="{{ route($rute) }}" class="flex min-w-0 flex-1 flex-col items-center gap-0.5 py-2 text-[11px] font-semibold {{ $on ? 'text-brand-700' : 'text-slate-500' }}">
                <span class="grid h-7 w-12 place-items-center rounded-full transition {{ $on ? 'bg-brand-100' : '' }}"><i data-lucide="{{ $ikon }}" class="h-5 w-5"></i></span>{{ $label }}
            </a>
        @endforeach
        <button type="button" @click="sidebar=true" class="flex min-w-0 flex-1 flex-col items-center gap-0.5 py-2 text-[11px] font-semibold text-slate-500">
            <span class="grid h-7 w-12 place-items-center rounded-full"><i data-lucide="menu" class="h-5 w-5"></i></span>Menu
        </button>
    </div>
</nav>
@endif
