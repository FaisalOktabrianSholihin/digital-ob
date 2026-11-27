@extends('layouts.app')
@section('title', 'Ruangan & QR')
@section('subtitle', 'Kelola wilayah kerja, form yang dipakai, dan cetak QR-nya')

@section('content')
<div class="space-y-5"
     x-data="{ q: '', f: 'semua',
        cocok(n, fr, ak) {
            if (this.q && !n.includes(this.q.toLowerCase())) return false;
            if (this.f === 'harian' || this.f === 'mingguan') return fr === this.f;
            if (this.f === 'nonaktif') return !ak;
            return true;
        } }">

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-semibold text-slate-500">Total ruangan</p><p class="text-2xl font-extrabold">{{ $areas->count() }}</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-semibold text-slate-500">Harian</p><p class="text-2xl font-extrabold text-teal-600">{{ $areas->where('frekuensi', 'harian')->count() }}</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-semibold text-slate-500">Mingguan</p><p class="text-2xl font-extrabold text-amber-600">{{ $areas->where('frekuensi', 'mingguan')->count() }}</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-semibold text-slate-500">Nonaktif</p><p class="text-2xl font-extrabold text-slate-500">{{ $areas->where('aktif', false)->count() }}</p></div>
    </div>

    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row">
            <div class="relative sm:max-w-xs sm:flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="search" x-model="q" placeholder="Cari ruangan…" class="field pl-10">
            </div>
            <div class="flex gap-1.5 overflow-x-auto rounded-2xl bg-white p-1.5 shadow-sm ring-1 ring-slate-200">
                @foreach (['semua' => 'Semua', 'harian' => 'Harian', 'mingguan' => 'Mingguan', 'nonaktif' => 'Nonaktif'] as $k => $v)
                    <button type="button" @click="f='{{ $k }}'" :class="f==='{{ $k }}' ? 'bg-brand-600 text-white shadow' : 'text-slate-600 hover:bg-slate-50'" class="whitespace-nowrap rounded-xl px-3.5 py-2 text-sm font-bold transition">{{ $v }}</button>
                @endforeach
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.button variant="secondary" icon="printer" href="{{ route('master.area.qr-semua') }}" target="_blank">Cetak Semua QR</x-ui.button>
            <x-ui.button icon="plus" type="button" x-on:click="$dispatch('open-modal','area-baru')">Tambah Ruangan</x-ui.button>
        </div>
    </div>

    {{-- Tabel (tablet/desktop) --}}
    <div class="hidden md:block">
        <x-ui.table>
            <x-slot:head>
                <th class="px-5 py-3.5">No</th><th class="px-5 py-3.5">Ruangan</th><th class="px-5 py-3.5">Form</th>
                <th class="px-5 py-3.5">Frekuensi</th><th class="px-5 py-3.5">Status</th><th class="px-5 py-3.5 text-right">Aksi</th>
            </x-slot:head>
            @forelse ($areas as $a)
                <tr class="hover:bg-slate-50/70" x-show="cocok(@js(mb_strtolower($a->nama)), '{{ $a->frekuensi }}', {{ $a->aktif ? 'true' : 'false' }})">
                    <td class="px-5 py-3 text-slate-400">{{ $loop->iteration }}</td>
                    <td class="px-5 py-3 font-semibold text-slate-800">{{ $a->nama }}</td>
                    <td class="px-5 py-3"><x-ui.badge color="brand">Form {{ $a->formTemplate->kode }}</x-ui.badge></td>
                    <td class="px-5 py-3"><x-ui.badge :color="$a->frekuensi === 'harian' ? 'teal' : 'amber'">{{ ucfirst($a->frekuensi) }}</x-ui.badge></td>
                    <td class="px-5 py-3"><x-ui.badge :color="$a->aktif ? 'emerald' : 'slate'" dot>{{ $a->aktif ? 'Aktif' : 'Nonaktif' }}</x-ui.badge></td>
                    <td class="px-5 py-3">@include('master.area._aksi')</td>
                </tr>
            @empty
                <tr><td colspan="6"><x-ui.empty icon="door-closed" title="Belum ada ruangan" text="Klik Tambah Ruangan untuk memulai." /></td></tr>
            @endforelse
        </x-ui.table>
    </div>

    {{-- Kartu (HP) --}}
    <div class="space-y-3 md:hidden">
        @foreach ($areas as $a)
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm" x-show="cocok(@js(mb_strtolower($a->nama)), '{{ $a->frekuensi }}', {{ $a->aktif ? 'true' : 'false' }})">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-bold leading-snug text-slate-900">{{ $a->nama }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $a->formTemplate->nama }}</p>
                    </div>
                    <x-ui.badge :color="$a->aktif ? 'emerald' : 'slate'" dot>{{ $a->aktif ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
                </div>
                <div class="mt-2 flex gap-2"><x-ui.badge color="brand">Form {{ $a->formTemplate->kode }}</x-ui.badge><x-ui.badge :color="$a->frekuensi === 'harian' ? 'teal' : 'amber'">{{ ucfirst($a->frekuensi) }}</x-ui.badge></div>
                <div class="mt-3 border-t border-slate-100 pt-2">@include('master.area._aksi')</div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('modals')
<x-ui.modal name="area-baru" title="Tambah Ruangan" subtitle="QR otomatis dibuat setelah disimpan" icon="door-open">
    <form method="POST" action="{{ route('master.area.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_modal" value="area-baru">
        <x-ui.field label="Nama ruangan / wilayah" name="nama" required placeholder="mis. Ruang Rapat Okra" />
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="lbl" for="m_form">Form checklist</label>
                <select id="m_form" name="form_template_id" class="field" required>
                    @foreach (\App\Models\FormTemplate::orderBy('kode')->get() as $t)
                        <option value="{{ $t->id }}" @selected(old('form_template_id') == $t->id)>Form {{ $t->kode }} — {{ $t->nama }}</option>
                    @endforeach
                </select>
                @error('form_template_id')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="lbl" for="m_frek">Frekuensi</label>
                <select id="m_frek" name="frekuensi" class="field" required>
                    <option value="harian" @selected(old('frekuensi', 'harian') === 'harian')>Harian (pagi & siang)</option>
                    <option value="mingguan" @selected(old('frekuensi') === 'mingguan')>Mingguan</option>
                </select>
            </div>
        </div>
        <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-700"><input type="checkbox" name="aktif" value="1" checked class="h-4 w-4 rounded border-slate-300 text-brand-600">Ruangan aktif</label>
        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
            <x-ui.button type="button" variant="secondary" x-on:click="$dispatch('close-modal','area-baru')">Batal</x-ui.button>
            <x-ui.button variant="secondary" icon="plus" name="lanjut" value="1">Simpan & Tambah Lagi</x-ui.button>
            <x-ui.button icon="save">Simpan</x-ui.button>
        </div>
    </form>
</x-ui.modal>
@endpush

@if (old('_modal') === 'area-baru' || request()->boolean('tambah'))
@push('scripts')
<script>document.addEventListener('alpine:initialized', () => window.dispatchEvent(new CustomEvent('open-modal', { detail: 'area-baru' })));</script>
@endpush
@endif
