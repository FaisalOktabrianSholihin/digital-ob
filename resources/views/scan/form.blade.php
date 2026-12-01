@extends('layouts.app')
@section('title', $area->nama)
@section('subtitle', 'Form ' . $area->formTemplate->kode . ' · ' . $area->formTemplate->nama)

@section('content')
    @php
        $awal = [];
        foreach ($items as $it) {
            $awal[$it->id] = old("items.{$it->id}.status", isset($jawaban[$it->id]) ? $jawaban[$it->id]->status : '');
        }
    @endphp
    <div class="mx-auto max-w-3xl space-y-5">

        <x-ui.banner icon="qr-code">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand-200">
                {{ $area->frekuensi === 'mingguan' ? 'Pembersihan mingguan' : ($shift ? 'Shift ' . \App\Models\Submission::SHIFT[$shift] . ($shift === 'pagi' ? ' (05.00–11.00)' : ' (11.01–17.00)') : 'Di luar jam pengisian') }}
                · {{ now()->translatedFormat('l, d F Y') }}</p>
            <h2 class="mt-1 text-2xl font-extrabold">{{ $area->nama }}</h2>
            <p class="mt-1 text-sm text-brand-200">Petugas: {{ auth()->user()->name }}</p>
        </x-ui.banner>

        @if ($tutup)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                <div class="flex items-start gap-3">
                    <i data-lucide="clock" class="mt-0.5 h-5 w-5 shrink-0"></i>
                    <div>
                        <p class="font-bold">Form checklist sedang ditutup</p>
                        <p class="mt-1">Pengisian hanya bisa dilakukan pada jam kerja:</p>
                        <ul class="mt-1 list-disc pl-5">
                            <li>Pagi: 05.00 – 11.00 WIB</li>
                            <li>Siang: 11.01 – 17.00 WIB</li>
                        </ul>
                        <p class="mt-2">Sekarang pukul {{ now()->format('H:i') }} WIB.</p>
                    </div>
                </div>
            </div>
        @endif

        @unless ($tutup)
            @if ($existing)
                <div
                    class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    <i data-lucide="circle-check" class="mt-0.5 h-5 w-5 shrink-0"></i>
                    <div>Checklist ini sudah diisi oleh <b>{{ $existing->user->name }}</b> pukul
                        {{ $existing->created_at->format('H:i') }}. Anda masih bisa memperbaruinya hari ini.</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                    <i data-lucide="circle-alert" class="mt-0.5 h-5 w-5 shrink-0"></i>
                    <div>Checklist belum bisa disimpan. Lengkapi item yang ditandai merah dan pastikan foto bukti sudah
                        diunggah.</div>
                </div>
            @endif

            @if ($tugas->isNotEmpty())
                <x-ui.card title="Tugas Khusus untuk Ruangan Ini" subtitle="Dari pimpinan · kerjakan lalu tandai selesai"
                    icon="list-todo" color="amber" flush>
                    @foreach ($tugas as $t)
                        <div class="border-b border-slate-100 p-4 last:border-0 sm:px-6" x-data="{ buka: false }">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-ui.badge :color="$t->warna" dot>{{ $t->prioritas_label }}</x-ui.badge>
                                @if ($t->terlambat)
                                    <x-ui.badge color="rose">Lewat tenggat</x-ui.badge>
                                @elseif ($t->tenggat_format)
                                    <span class="text-xs text-slate-500">Tenggat {{ $t->tenggat_format }}</span>
                                @endif
                            </div>
                            <p class="mt-2 text-sm font-bold text-slate-900">{{ $t->judul }}</p>
                            @if ($t->deskripsi)
                                <p class="mt-1 whitespace-pre-line text-sm text-slate-600">{{ $t->deskripsi }}</p>
                            @endif
                            <p class="mt-1 text-[11px] text-slate-400">Dari {{ $t->pembuat->name }}</p>
                            <button type="button" @click="buka=!buka"
                                class="mt-3 rounded-lg px-3 py-1.5 text-xs font-bold text-emerald-700 ring-1 ring-emerald-200 hover:bg-emerald-50">Tandai
                                selesai</button>
                            <form x-show="buka" x-cloak x-collapse method="POST" action="{{ route('tugas.selesai', $t) }}"
                                class="mt-3 space-y-2">
                                @csrf
                                <textarea name="catatan_selesai" rows="2" class="field" placeholder="Catatan hasil (opsional)"></textarea>
                                <x-ui.button icon="circle-check">Konfirmasi Selesai</x-ui.button>
                            </form>
                        </div>
                    @endforeach
                </x-ui.card>
            @endif

            <form method="POST" action="{{ route('scan.simpan', $area->token) }}" enctype="multipart/form-data"
                x-data="{
                    st: @js($awal),
                    foto: null,
                    semua() { Object.keys(this.st).forEach(k => this.st[k] = 'ok') },
                    get terisi() { return Object.values(this.st).filter(v => v).length },
                    pilihFoto(e) { const f = e.target.files[0];
                        this.foto = f ? URL.createObjectURL(f) : null }
                }">
                @csrf
                <input type="hidden" name="shift" value="{{ $shift }}">

                <x-ui.card title="Checklist Pekerjaan" subtitle="Sesuai standar = ✓ · Tidak sesuai = ✗ (wajib beri keterangan)"
                    icon="list-checks" flush>
                    <x-slot:actions>
                        {{-- <button type="button" @click="semua()"
                            class="rounded-lg px-3 py-1.5 text-xs font-bold text-brand-700 ring-1 ring-brand-200 hover:bg-brand-50">Centang
                            semua ✓</button> --}}
                    </x-slot:actions>

                    @foreach ($items as $i => $it)
                        @php $err = $errors->first("items.{$it->id}.status") ?: $errors->first("items.{$it->id}.keterangan"); @endphp
                        <div class="border-b border-slate-100 p-4 last:border-0 sm:px-6 {{ $err ? 'bg-rose-50/60' : '' }}">
                            <div class="flex gap-3">
                                <span
                                    class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-slate-100 text-xs font-bold text-slate-500">{{ $i + 1 }}</span>
                                <p class="text-sm font-semibold text-slate-800">{{ $it->nama }}</p>
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-2">
                                <label class="cursor-pointer">
                                    <input type="radio" class="peer sr-only" name="items[{{ $it->id }}][status]"
                                        value="ok" x-model="st[{{ $it->id }}]">
                                    <span
                                        class="flex items-center justify-center gap-2 rounded-xl border-2 border-slate-200 py-3 text-sm font-bold text-slate-500 transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700">
                                        <i data-lucide="check" class="h-4 w-4"></i>Sesuai
                                    </span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" class="peer sr-only" name="items[{{ $it->id }}][status]"
                                        value="tidak" x-model="st[{{ $it->id }}]">
                                    <span
                                        class="flex items-center justify-center gap-2 rounded-xl border-2 border-slate-200 py-3 text-sm font-bold text-slate-500 transition peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700">
                                        <i data-lucide="x" class="h-4 w-4"></i>Tidak sesuai
                                    </span>
                                </label>
                            </div>
                            <div x-show="st[{{ $it->id }}] === 'tidak'" x-cloak class="mt-3">
                                <textarea name="items[{{ $it->id }}][keterangan]" rows="2"
                                    class="field {{ $errors->has("items.{$it->id}.keterangan") ? 'err' : '' }}"
                                    placeholder="Jelaskan kondisi / tindak lanjut…">{{ old("items.{$it->id}.keterangan", isset($jawaban[$it->id]) ? $jawaban[$it->id]->keterangan : '') }}</textarea>
                            </div>
                            @if ($err)
                                <p class="mt-2 text-xs font-medium text-rose-600">{{ $err }}</p>
                            @endif
                        </div>
                    @endforeach
                </x-ui.card>

                <x-ui.card title="Foto Bukti" subtitle="Upload 1 foto hasil pekerjaan setelah checklist selesai" icon="camera"
                    class="mt-5">
                    <input id="foto" type="file" name="foto" accept="image/*" @change="pilihFoto($event)"
                        class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-600 file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-white hover:file:bg-brand-700">
                    @error('foto')
                        <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror

                    <template x-if="foto">
                        <img :src="foto" alt="Pratinjau foto"
                            class="mt-3 max-h-72 w-full rounded-xl object-contain ring-1 ring-slate-200">
                    </template>

                    @if ($existing?->foto)
                        <div x-show="!foto" class="mt-3">
                            <p class="mb-2 text-xs font-semibold text-slate-500">Foto tersimpan (pilih foto baru bila ingin
                                menggantinya)</p>
                            <img src="{{ $existing->foto_url }}" alt="Foto bukti"
                                class="max-h-72 w-full rounded-xl object-contain ring-1 ring-slate-200">
                        </div>
                    @endif
                </x-ui.card>

                <x-ui.card class="mt-5">
                    <label class="lbl" for="catatan">Catatan tambahan (opsional)</label>
                    <textarea id="catatan" name="catatan" rows="2" class="field" placeholder="Mis. stok sabun hampir habis">{{ old('catatan', $existing?->catatan) }}</textarea>
                </x-ui.card>

                <div
                    class="sticky bottom-20 z-10 lg:bottom-3 mt-5 flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white/95 p-3 shadow-xl backdrop-blur">
                    <p class="pl-2 text-sm font-semibold text-slate-600"><span x-text="terisi"></span> /
                        {{ $items->count() }} item</p>
                    <x-ui.button icon="save">{{ $existing ? 'Perbarui Checklist' : 'Simpan Checklist' }}</x-ui.button>
                </div>
            </form>
        @endunless
    </div>
@endsection
