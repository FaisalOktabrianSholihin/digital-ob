@extends('layouts.app')
@section('title', 'Detail Checklist')
@section('subtitle', $s->area->nama.' · '.$s->shift_label.' · '.$s->tanggal_format)

@section('content')
<div class="mx-auto max-w-4xl space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <x-ui.button variant="secondary" icon="arrow-left" href="{{ url()->previous() === url()->current() ? route('riwayat.index') : url()->previous() }}">Kembali</x-ui.button>
        <x-ui.button type="button" variant="dark" icon="printer" onclick="window.print()">Cetak</x-ui.button>
    </div>

    <x-ui.card :title="$s->area->nama" :subtitle="'Form '.$s->area->formTemplate->kode.' · '.$s->area->formTemplate->nama" icon="clipboard-check">
        <dl class="grid grid-cols-2 gap-4 text-sm sm:grid-cols-4">
            <div><dt class="text-xs font-semibold text-slate-500">Tanggal</dt><dd class="font-semibold">{{ $s->tanggal_format }}</dd></div>
            <div><dt class="text-xs font-semibold text-slate-500">Shift</dt><dd class="font-semibold">{{ $s->shift_label }}</dd></div>
            <div><dt class="text-xs font-semibold text-slate-500">Petugas</dt><dd class="font-semibold">{{ $s->user->name }}</dd></div>
            <div><dt class="text-xs font-semibold text-slate-500">Terakhir diperbarui</dt><dd class="font-semibold">{{ $s->updated_at->format('H:i') }} WIB</dd></div>
        </dl>
    </x-ui.card>

    <div class="hidden md:block">
    <x-ui.table>
        <x-slot:head>
            <th class="w-12 px-5 py-3.5">No</th><th class="px-5 py-3.5">Item Pekerjaan</th>
            <th class="w-28 px-5 py-3.5 text-center">Hasil</th><th class="px-5 py-3.5">Keterangan</th>
        </x-slot:head>
        @foreach ($s->items as $it)
            <tr class="{{ $it->status === 'tidak' ? 'bg-rose-50/50' : '' }}">
                <td class="px-5 py-3 text-slate-500">{{ $it->urutan }}</td>
                <td class="px-5 py-3 font-medium text-slate-800">{{ $it->nama }}</td>
                <td class="px-5 py-3 text-center">
                    @if ($it->status === 'ok')<span class="text-lg font-extrabold text-emerald-600">✓</span>@else<span class="text-lg font-extrabold text-rose-600">✗</span>@endif
                </td>
                <td class="px-5 py-3 text-slate-600">{{ $it->keterangan ?: '—' }}</td>
            </tr>
        @endforeach
    </x-ui.table>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:hidden">
        @foreach ($s->items as $it)
            <div class="flex items-start gap-3 border-b border-slate-100 p-4 last:border-0 {{ $it->status === 'tidak' ? 'bg-rose-50/60' : '' }}">
                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full text-sm font-extrabold {{ $it->status === 'ok' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $it->status === 'ok' ? '✓' : '✗' }}</span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-800">{{ $it->urutan }}. {{ $it->nama }}</p>
                    @if ($it->keterangan)<p class="mt-1 text-xs text-slate-600">{{ $it->keterangan }}</p>@endif
                </div>
            </div>
        @endforeach
    </div>

    @if ($s->foto)
        <x-ui.card title="Foto Bukti" icon="camera">
            <a href="{{ $s->foto_url }}" target="_blank" rel="noopener">
                <img src="{{ $s->foto_url }}" alt="Foto bukti {{ $s->area->nama }}" class="max-h-96 w-full rounded-xl object-contain ring-1 ring-slate-200">
            </a>
        </x-ui.card>
    @endif

    @if ($s->catatan)
        <x-ui.card title="Catatan Petugas" icon="message-square-text"><p class="text-sm text-slate-700">{{ $s->catatan }}</p></x-ui.card>
    @endif
</div>
@endsection
