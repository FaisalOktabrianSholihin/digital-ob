@extends('layouts.app')
@section('title', 'Tugas Khusus')
@section('subtitle', $kelola ? 'Beri tugas tambahan untuk wilayah tertentu' : 'Tugas tambahan dari pimpinan untuk Anda')

@section('content')
@php
    $tab = ['terbuka' => 'Terbuka', 'selesai' => 'Selesai', 'semua' => 'Semua'];
    $pilihArea = old('area_ids', request()->filled('area') ? [(int) request('area')] : []);
@endphp
<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex gap-1.5 overflow-x-auto rounded-2xl bg-white p-1.5 shadow-sm ring-1 ring-slate-200">
            @foreach ($tab as $k => $v)
                <a href="{{ route('tugas.index', ['status' => $k] + request()->only('area_id')) }}"
                   class="whitespace-nowrap rounded-xl px-4 py-2 text-sm font-bold transition {{ $status === $k ? 'bg-gradient-to-r from-brand-600 to-green-600 text-white shadow' : 'text-slate-600 hover:bg-slate-50' }}">
                    {{ $v }} <span class="ml-1 text-xs opacity-80">{{ $hitung[$k] }}</span>
                </a>
            @endforeach
        </div>
        @if ($kelola)
            <x-ui.button icon="plus" type="button" x-on:click="$dispatch('open-modal','tugas-baru')">Beri Tugas</x-ui.button>
        @endif
    </div>

    <form method="GET" class="flex gap-2">
        <input type="hidden" name="status" value="{{ $status }}">
        <select name="area_id" class="field sm:max-w-xs" onchange="this.form.submit()">
            <option value="">Semua ruangan</option>
            @foreach ($areas as $a)<option value="{{ $a->id }}" @selected(request('area_id') == $a->id)>{{ $a->nama }}</option>@endforeach
        </select>
    </form>

    <div class="grid gap-4 lg:grid-cols-2">
        @forelse ($data as $t)
            <div class="rounded-2xl border bg-white p-4 shadow-sm sm:p-5 {{ $t->terlambat ? 'border-rose-300' : 'border-slate-200' }} {{ $t->status !== 'baru' ? 'opacity-80' : '' }}" x-data="{ buka:false }">
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge :color="$t->warna" dot>{{ $t->prioritas_label }}</x-ui.badge>
                    @if ($t->status === 'selesai')<x-ui.badge color="emerald">Selesai</x-ui.badge>@endif
                    @if ($t->status === 'batal')<x-ui.badge color="slate">Dibatalkan</x-ui.badge>@endif
                    @if ($t->terlambat)<x-ui.badge color="rose">Lewat tenggat</x-ui.badge>@endif
                    <span class="ml-auto text-[11px] text-slate-400">{{ $t->created_at->translatedFormat('d M, H:i') }}</span>
                </div>

                <h3 class="mt-3 text-base font-extrabold leading-snug text-slate-900">{{ $t->judul }}</h3>
                <p class="mt-1 flex items-center gap-1.5 text-sm font-semibold text-brand-700"><i data-lucide="map-pin" class="h-4 w-4"></i>{{ $t->area->nama }}</p>
                @if ($t->deskripsi)<p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $t->deskripsi }}</p>@endif

                <dl class="mt-3 grid grid-cols-2 gap-2 text-xs text-slate-500">
                    <div><dt class="font-semibold">Tenggat</dt><dd class="{{ $t->terlambat ? 'font-bold text-rose-600' : 'text-slate-700' }}">{{ $t->tenggat_format ?? 'Tanpa tenggat' }}</dd></div>
                    <div><dt class="font-semibold">Untuk</dt><dd class="text-slate-700">{{ $t->petugas->name ?? 'Semua petugas' }}</dd></div>
                    <div class="col-span-2"><dt class="font-semibold">Diberikan oleh</dt><dd class="text-slate-700">{{ $t->pembuat->name }}</dd></div>
                </dl>

                @if ($t->status === 'selesai')
                    <div class="mt-3 rounded-xl bg-emerald-50 p-3 text-xs text-emerald-800">
                        Diselesaikan <b>{{ $t->penyelesai->name ?? '—' }}</b> · {{ $t->diselesaikan_at?->translatedFormat('d M, H:i') }}
                        @if ($t->catatan_selesai)<p class="mt-1 text-emerald-700">“{{ $t->catatan_selesai }}”</p>@endif
                    </div>
                @endif

                @if ($t->status === 'baru')
                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
                        @if (auth()->user()->bisa('scan.isi'))
                            <x-ui.button type="button" icon="check" x-on:click="buka=!buka">Tandai Selesai</x-ui.button>
                        @endif
                        @if ($kelola)
                            <div class="ml-auto flex items-center gap-1">
                                <x-ui.icon-button icon="pencil" color="teal" :href="route('tugas.edit', $t)" title="Ubah" />
                                <form method="POST" action="{{ route('tugas.batal', $t) }}" data-judul="Batalkan tugas?" data-confirm="Tugas ini tidak akan muncul lagi di petugas." data-tombol="Ya, batalkan">
                                    @csrf<button class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" title="Batalkan"><i data-lucide="ban" class="h-4 w-4"></i></button>
                                </form>
                                <form method="POST" action="{{ route('tugas.destroy', $t) }}" data-judul="Hapus tugas?" data-confirm="Tugas akan dihapus permanen." data-tombol="Ya, hapus">
                                    @csrf @method('DELETE')<button class="rounded-lg p-2 text-rose-500 hover:bg-rose-50" title="Hapus"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                                </form>
                            </div>
                        @endif
                    </div>
                    @if (auth()->user()->bisa('scan.isi'))
                        <form x-show="buka" x-cloak x-collapse method="POST" action="{{ route('tugas.selesai', $t) }}" class="mt-3 space-y-3">
                            @csrf
                            <textarea name="catatan_selesai" rows="2" class="field" placeholder="Catatan hasil pekerjaan (opsional)"></textarea>
                            <x-ui.button icon="circle-check">Konfirmasi Selesai</x-ui.button>
                        </form>
                    @endif
                @elseif ($kelola && $t->status !== 'baru')
                    <form method="POST" action="{{ route('tugas.destroy', $t) }}" class="mt-3 border-t border-slate-100 pt-3" data-judul="Hapus tugas?" data-confirm="Tugas akan dihapus permanen." data-tombol="Ya, hapus">
                        @csrf @method('DELETE')<button class="text-xs font-semibold text-rose-500 hover:underline">Hapus dari daftar</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="lg:col-span-2"><x-ui.empty icon="list-todo" title="Tidak ada tugas" :text="$kelola ? 'Klik Beri Tugas untuk menitipkan pekerjaan ke wilayah tertentu.' : 'Belum ada tugas khusus untuk Anda.'" /></div>
        @endforelse
    </div>

    {{ $data->links() }}
</div>
@endsection

@if ($kelola)
@push('modals')
<x-ui.modal name="tugas-baru" title="Beri Tugas Baru" subtitle="Bisa untuk satu atau beberapa ruangan sekaligus" icon="list-plus" size="max-w-xl">
    <form method="POST" action="{{ route('tugas.store') }}" class="space-y-4" x-data="{ pilih: @js(array_map('intval', $pilihArea)), semua(v) { this.pilih = v ? @js($areas->pluck('id')->all()) : []; } }">
        @csrf
        <input type="hidden" name="_modal" value="tugas-baru">

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label class="lbl !mb-0">Ruangan / wilayah <span class="text-rose-500">*</span></label>
                <div class="flex gap-3 text-xs font-bold text-brand-700"><button type="button" @click="semua(true)">Pilih semua</button><button type="button" @click="semua(false)" class="text-slate-400">Kosongkan</button></div>
            </div>
            <div class="grid max-h-44 gap-1 overflow-y-auto rounded-xl border p-2 sm:grid-cols-2 {{ $errors->has('area_ids') ? 'border-rose-400' : 'border-slate-200' }}">
                @foreach ($areas as $a)
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-2 text-sm hover:bg-slate-50">
                        <input type="checkbox" name="area_ids[]" value="{{ $a->id }}" x-model.number="pilih" class="h-4 w-4 rounded border-slate-300 text-brand-600">{{ $a->nama }}
                    </label>
                @endforeach
            </div>
            @error('area_ids')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
        </div>

        <x-ui.field label="Judul tugas" name="judul" required placeholder="mis. Bersihkan kaca lobby hingga mengkilap" />
        <div>
            <label class="lbl" for="deskripsi">Keterangan</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="field" placeholder="Detail pekerjaan (opsional)">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="lbl" for="prioritas">Prioritas</label>
                <select id="prioritas" name="prioritas" class="field">
                    @foreach (\App\Models\Tugas::PRIORITAS as $k => $v)<option value="{{ $k }}" @selected(old('prioritas', 'normal') === $k)>{{ $v }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="lbl" for="tenggat">Tenggat</label>
                <input id="tenggat" type="date" name="tenggat" min="{{ today()->toDateString() }}" value="{{ old('tenggat') }}" class="field {{ $errors->has('tenggat') ? 'err' : '' }}">
                @error('tenggat')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="lbl" for="ditugaskan_ke">Untuk</label>
                <select id="ditugaskan_ke" name="ditugaskan_ke" class="field">
                    <option value="">Semua petugas</option>
                    @foreach ($daftarPetugas as $p)<option value="{{ $p->id }}" @selected(old('ditugaskan_ke') == $p->id)>{{ $p->name }}</option>@endforeach
                </select>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
            <x-ui.button type="button" variant="secondary" x-on:click="$dispatch('close-modal','tugas-baru')">Batal</x-ui.button>
            <x-ui.button icon="send">Kirim Tugas</x-ui.button>
        </div>
    </form>
</x-ui.modal>
@endpush

@if (old('_modal') === 'tugas-baru' || request()->boolean('tambah') || request()->filled('area'))
@push('scripts')
<script>document.addEventListener('alpine:initialized', () => window.dispatchEvent(new CustomEvent('open-modal', { detail: 'tugas-baru' })));</script>
@endpush
@endif
@endif
