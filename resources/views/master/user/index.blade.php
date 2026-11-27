@extends('layouts.app')
@section('title', 'Pengguna & Petugas')
@section('subtitle', 'Akun admin, pimpinan, dan petugas CS/OB')

@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-ui.search placeholder="Cari nama / username…" />
        <x-ui.button icon="plus" href="{{ route('master.user.create') }}">Tambah Pengguna</x-ui.button>
    </div>

    <div class="hidden md:block">
    <x-ui.table :pagination="$users">
        <x-slot:head>
            <th class="px-5 py-3.5">Nama</th><th class="px-5 py-3.5">Username</th><th class="px-5 py-3.5">Peran</th>
            <th class="px-5 py-3.5">Status</th><th class="px-5 py-3.5 text-right">Aksi</th>
        </x-slot:head>
        @forelse ($users as $u)
            <tr class="hover:bg-slate-50/70">
                <td class="px-5 py-3"><div class="font-semibold text-slate-800">{{ $u->name }}</div><div class="text-[11px] text-slate-400">{{ $u->jabatan ?: '—' }}</div></td>
                <td class="px-5 py-3 text-slate-600">{{ $u->username }}</td>
                <td class="px-5 py-3"><x-ui.badge :color="['admin' => 'rose', 'pimpinan' => 'amber', 'petugas' => 'teal'][$u->role] ?? 'slate'">{{ $u->role_label }}</x-ui.badge></td>
                <td class="px-5 py-3"><x-ui.badge :color="$u->aktif ? 'emerald' : 'slate'" dot>{{ $u->aktif ? 'Aktif' : 'Nonaktif' }}</x-ui.badge></td>
                <td class="px-5 py-3">
                    <div class="flex items-center justify-end gap-1">
                        <x-ui.icon-button icon="pencil" color="teal" :href="route('master.user.edit', $u)" title="Ubah" />
                        @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('master.user.destroy', $u) }}" data-judul="Hapus pengguna?" data-confirm="{{ $u->name }} akan dihapus. Pengguna yang sudah punya riwayat laporan tidak bisa dihapus (nonaktifkan saja)." data-tombol="Ya, hapus">
                            @csrf @method('DELETE')<button class="rounded-lg p-2 text-rose-500 hover:bg-rose-50" title="Hapus"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5"><x-ui.empty icon="users" title="Tidak ada pengguna" /></td></tr>
        @endforelse
    </x-ui.table>
    </div>

    <div class="space-y-3 md:hidden">
        @foreach ($users as $u)
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0"><p class="font-bold text-slate-900">{{ $u->name }}</p><p class="text-xs text-slate-500">{{ $u->username }} · {{ $u->jabatan ?: '—' }}</p></div>
                    <x-ui.badge :color="$u->aktif ? 'emerald' : 'slate'" dot>{{ $u->aktif ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
                </div>
                <div class="mt-2"><x-ui.badge :color="['admin' => 'rose', 'pimpinan' => 'amber', 'petugas' => 'teal'][$u->role] ?? 'slate'">{{ $u->role_label }}</x-ui.badge></div>
                <div class="mt-3 flex items-center justify-end gap-1 border-t border-slate-100 pt-2">
                    <x-ui.icon-button icon="pencil" color="teal" :href="route('master.user.edit', $u)" title="Ubah" />
                    @if ($u->id !== auth()->id())
                    <form method="POST" action="{{ route('master.user.destroy', $u) }}" data-judul="Hapus pengguna?" data-confirm="{{ $u->name }} akan dihapus. Yang sudah punya riwayat tidak bisa dihapus (nonaktifkan saja)." data-tombol="Ya, hapus">
                        @csrf @method('DELETE')<button class="rounded-lg p-2 text-rose-500 hover:bg-rose-50" title="Hapus"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                    </form>
                    @endif
                </div>
            </div>
        @endforeach
        {{ $users->links() }}
    </div>
</div>
@endsection
