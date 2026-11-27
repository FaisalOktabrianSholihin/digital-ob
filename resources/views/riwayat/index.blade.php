@extends('layouts.app')
@section('title', 'Riwayat Checklist')
@section('subtitle', $petugasSaja ? 'Checklist yang sudah Anda isi' : 'Seluruh laporan checklist petugas')

@section('content')
<div class="space-y-5">
    <form method="GET" class="grid grid-cols-2 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:grid-cols-6">
        <div><label class="lbl">Dari</label><input type="date" name="dari" value="{{ request('dari') }}" class="field"></div>
        <div><label class="lbl">Sampai</label><input type="date" name="sampai" value="{{ request('sampai') }}" class="field"></div>
        <div>
            <label class="lbl">Ruangan</label>
            <select name="area_id" class="field"><option value="">Semua</option>
                @foreach ($areas as $a)<option value="{{ $a->id }}" @selected(request('area_id') == $a->id)>{{ $a->nama }}</option>@endforeach
            </select>
        </div>
        @unless ($petugasSaja)
        <div>
            <label class="lbl">Petugas</label>
            <select name="user_id" class="field"><option value="">Semua</option>
                @foreach ($petugas as $p)<option value="{{ $p->id }}" @selected(request('user_id') == $p->id)>{{ $p->name }}</option>@endforeach
            </select>
        </div>
        @endunless
        <label class="flex items-end gap-2 pb-3 text-sm font-medium text-slate-600"><input type="checkbox" name="temuan" value="1" @checked(request('temuan')) class="h-4 w-4 rounded border-slate-300 text-brand-600">Hanya yang ada temuan</label>
        <div class="flex items-end gap-2">
            <x-ui.button icon="filter">Terapkan</x-ui.button>
            <x-ui.button variant="secondary" href="{{ route('riwayat.index') }}">Reset</x-ui.button>
        </div>
    </form>

    <div class="hidden md:block">
    <x-ui.table :pagination="$data">
        <x-slot:head>
            <th class="px-5 py-3.5">Tanggal</th><th class="px-5 py-3.5">Ruangan</th><th class="px-5 py-3.5">Shift</th>
            <th class="px-5 py-3.5">Petugas</th><th class="px-5 py-3.5">Hasil</th><th class="px-5 py-3.5 text-right">Detail</th>
        </x-slot:head>
        @forelse ($data as $s)
            <tr class="hover:bg-slate-50/70">
                <td class="whitespace-nowrap px-5 py-3">{{ $s->tanggal_format }}<div class="text-[11px] text-slate-400">{{ $s->created_at->format('H:i') }}</div></td>
                <td class="px-5 py-3 font-semibold text-slate-800">{{ $s->area->nama }}</td>
                <td class="px-5 py-3"><x-ui.badge color="{{ $s->shift === 'pagi' ? 'amber' : ($s->shift === 'siang' ? 'teal' : 'brand') }}">{{ $s->shift_label }}</x-ui.badge></td>
                <td class="px-5 py-3">{{ $s->user->name }}</td>
                <td class="px-5 py-3">
                    <x-ui.badge color="emerald">{{ $s->sesuai_count }} sesuai</x-ui.badge>
                    @if ($s->temuan_count)<x-ui.badge color="rose">{{ $s->temuan_count }} temuan</x-ui.badge>@endif
                </td>
                <td class="px-5 py-3"><div class="flex justify-end"><x-ui.icon-button icon="eye" color="brand" :href="route('riwayat.show', $s)" title="Lihat" /></div></td>
            </tr>
        @empty
            <tr><td colspan="6"><x-ui.empty icon="clipboard-list" title="Belum ada riwayat" text="Laporan akan muncul setelah petugas mengisi checklist." /></td></tr>
        @endforelse
    </x-ui.table>
    </div>

    {{-- Kartu (HP) --}}
    <div class="space-y-3 md:hidden">
        @forelse ($data as $s)
            <a href="{{ route('riwayat.show', $s) }}" class="block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm active:bg-slate-50">
                <div class="flex items-start justify-between gap-3">
                    <p class="font-bold leading-snug text-slate-900">{{ $s->area->nama }}</p>
                    <x-ui.badge color="{{ $s->shift === 'pagi' ? 'amber' : ($s->shift === 'siang' ? 'teal' : 'brand') }}">{{ $s->shift_label }}</x-ui.badge>
                </div>
                <p class="mt-1 text-xs text-slate-500">{{ $s->tanggal_format }} · {{ $s->created_at->format('H:i') }} · {{ $s->user->name }}</p>
                <div class="mt-2 flex gap-2">
                    <x-ui.badge color="emerald">{{ $s->sesuai_count }} sesuai</x-ui.badge>
                    @if ($s->temuan_count)<x-ui.badge color="rose">{{ $s->temuan_count }} temuan</x-ui.badge>@endif
                </div>
            </a>
        @empty
            <x-ui.empty icon="clipboard-list" title="Belum ada riwayat" text="Laporan akan muncul setelah petugas mengisi checklist." />
        @endforelse
        {{ $data->links() }}
    </div>
</div>
@endsection
