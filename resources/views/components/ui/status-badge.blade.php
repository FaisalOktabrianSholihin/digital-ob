{{-- Badge status checklist. <x-ui.status-badge :cell="$cell" /> ; $cell = ['status'=>selesai|temuan|belum|terlewat, 'sub'=>Submission|null] --}}
@props(['cell'])
@php
    $peta = [
        'selesai'  => ['emerald', 'Selesai'],
        'temuan'   => ['amber', 'Ada temuan'],
        'belum'    => ['slate', 'Belum'],
        'terlewat' => ['rose', 'Terlewat'],
    ];
    [$warna, $teks] = $peta[$cell['status']] ?? ['slate', '-'];
    $sub = $cell['sub'];
@endphp
<div class="leading-tight">
    @if ($sub)
        <a href="{{ route('riwayat.show', $sub) }}" class="hover:opacity-80"><x-ui.badge :color="$warna" dot>{{ $teks }}</x-ui.badge></a>
        <div class="mt-1 text-[11px] text-slate-500">{{ $sub->user->name }} · {{ $sub->updated_at->format('H:i') }}</div>
    @else
        <x-ui.badge :color="$warna" dot>{{ $teks }}</x-ui.badge>
    @endif
</div>
