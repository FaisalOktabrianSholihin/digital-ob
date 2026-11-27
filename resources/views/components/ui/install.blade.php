{{-- Tombol "Pasang Aplikasi" (PWA). <x-ui.install /> = banner melayang ; <x-ui.install inline /> = tombol biasa (halaman login).
     Logika `pasangApp()` ada di components/ui/head.blade.php --}}
@props(['inline' => false])
<div x-data="pasangApp()" x-cloak>
    @if ($inline)
        <div x-show="tampil">
            <button type="button" @click="pasang()" class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl border border-brand-200 bg-brand-50 py-3 text-sm font-bold text-brand-700 transition hover:bg-brand-100">
                <i data-lucide="download" class="h-4 w-4"></i>Pasang aplikasi di HP
            </button>
        </div>
    @else
        <div x-show="tampil" x-transition
             class="fixed inset-x-3 bottom-20 z-30 flex items-center gap-3 rounded-2xl border border-brand-200 bg-white p-3 shadow-2xl lg:inset-x-auto lg:bottom-6 lg:right-6 lg:w-96">
            <img src="{{ asset('icons/icon-192.png') }}" alt="" class="h-11 w-11 shrink-0 rounded-xl">
            <div class="min-w-0 flex-1 leading-tight">
                <p class="truncate text-sm font-bold text-slate-900">Pasang {{ config('ui.name') }}</p>
                <p class="text-xs text-slate-500">Buka langsung dari layar utama HP</p>
            </div>
            <button type="button" @click="pasang()" class="shrink-0 rounded-xl bg-gradient-to-r from-brand-700 to-brand-500 px-4 py-2 text-sm font-bold text-white shadow">Pasang</button>
            <button type="button" @click="sembunyi()" class="shrink-0 rounded-lg p-1.5 text-slate-400 hover:bg-slate-100" aria-label="Tutup">✕</button>
        </div>
    @endif

    {{-- Panduan manual (iPhone / browser tanpa tombol pasang otomatis) --}}
    <div x-show="panduan" x-transition.opacity @keydown.escape.window="panduan=false"
         class="fixed inset-0 z-[70] flex items-end justify-center bg-slate-900/60 p-4 backdrop-blur-sm sm:items-center" role="dialog" aria-modal="true">
        <div @click.outside="panduan=false" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
            <h3 class="text-lg font-extrabold text-slate-900">Pasang di layar utama</h3>
            <template x-if="ios">
                <ol class="mt-4 space-y-3 text-sm text-slate-600">
                    <li class="flex gap-3"><b class="text-brand-700">1.</b><span>Buka halaman ini di <b>Safari</b>.</span></li>
                    <li class="flex gap-3"><b class="text-brand-700">2.</b><span>Ketuk tombol <b>Bagikan</b> (kotak dengan panah ke atas).</span></li>
                    <li class="flex gap-3"><b class="text-brand-700">3.</b><span>Pilih <b>Tambah ke Layar Utama</b>, lalu <b>Tambah</b>.</span></li>
                </ol>
            </template>
            <template x-if="!ios">
                <ol class="mt-4 space-y-3 text-sm text-slate-600">
                    <li class="flex gap-3"><b class="text-brand-700">1.</b><span>Buka menu browser <b>⋮</b> di pojok kanan atas.</span></li>
                    <li class="flex gap-3"><b class="text-brand-700">2.</b><span>Pilih <b>Instal aplikasi</b> atau <b>Tambahkan ke layar utama</b>.</span></li>
                    <li class="flex gap-3"><b class="text-brand-700">3.</b><span>Konfirmasi dengan <b>Instal</b>.</span></li>
                </ol>
            </template>
            <button type="button" @click="panduan=false" class="mt-6 w-full rounded-xl bg-slate-900 py-3 text-sm font-bold text-white">Mengerti</button>
        </div>
    </div>
</div>
