@extends('layouts.app')
@section('title', 'Komponen UI')
@section('subtitle', 'Katalog semua komponen. Salin markup dari sini ke halaman baru')

@section('content')
<div class="space-y-10">

    <x-ui.banner icon="palette">
        <p class="text-sm text-brand-200">x-ui.banner</p>
        <h2 class="mt-1 text-2xl font-extrabold sm:text-3xl">Halo, Pengguna 👋</h2>
        <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
            <span class="rounded-full bg-white/15 px-3 py-1 ring-1 ring-white/25">Administrator</span>
            <span class="rounded-full bg-white/15 px-3 py-1 ring-1 ring-white/25">Semua Divisi</span>
        </div>
        <x-slot:aside>
            @foreach (['Karyawan' => 128, 'Divisi' => 12, 'User' => 24] as $l => $n)
                <div class="rounded-2xl bg-white/10 px-5 py-3 text-center ring-1 ring-white/20 backdrop-blur"><div class="text-2xl font-extrabold">{{ $n }}</div><div class="text-[11px] text-brand-200">{{ $l }}</div></div>
            @endforeach
        </x-slot:aside>
    </x-ui.banner>

    <section>
        <h3 class="mb-3 font-bold">Kartu statistik <code class="text-xs font-normal text-slate-400">x-ui.stat-card</code></h3>
        <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
            <x-ui.stat-card label="Total" value="1.240" icon="files" color="brand" note="Seluruh data tercatat" />
            <x-ui.stat-card label="Aktif" value="980" icon="circle-check" color="emerald" note="Masih berlaku" />
            <x-ui.stat-card label="Segera Berakhir" value="42" icon="clock-alert" color="amber" note="Perlu dipantau" />
            <x-ui.stat-card label="Kadaluarsa" value="7" icon="triangle-alert" color="rose" note="Perlu tindak lanjut" />
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card title="Tombol" subtitle="x-ui.button & x-ui.icon-button" icon="mouse-pointer-click">
            <div class="flex flex-wrap items-center gap-3">
                <x-ui.button type="button" icon="plus">Primary</x-ui.button>
                <x-ui.button type="button" variant="secondary">Secondary</x-ui.button>
                <x-ui.button type="button" variant="dark">Dark</x-ui.button>
                <x-ui.button type="button" variant="danger" icon="trash-2">Danger</x-ui.button>
                <x-ui.button href="#" icon="external-link" variant="secondary">Sebagai link</x-ui.button>
            </div>
            <div class="mt-5 flex items-center gap-1 border-t border-slate-100 pt-4">
                <span class="mr-3 text-xs text-slate-400">Ikon aksi tabel:</span>
                <x-ui.icon-button icon="eye" title="Detail" />
                <x-ui.icon-button icon="pencil" color="teal" title="Ubah" />
                <x-ui.icon-button icon="trash-2" color="rose" title="Hapus" />
            </div>
        </x-ui.card>

        <x-ui.card title="Badge & ikon" subtitle="x-ui.badge & x-ui.icon-box" icon="tag" color="amber">
            <div class="flex flex-wrap gap-2">
                <x-ui.badge color="emerald" dot>Aktif</x-ui.badge>
                <x-ui.badge color="amber" dot>Segera Berakhir</x-ui.badge>
                <x-ui.badge color="rose" dot>Kadaluarsa</x-ui.badge>
                <x-ui.badge color="teal" dot>Selesai</x-ui.badge>
                <x-ui.badge color="slate" dot>Draft</x-ui.badge>
                <x-ui.badge color="brand">Administrator</x-ui.badge>
            </div>
            <div class="mt-5 flex flex-wrap gap-3 border-t border-slate-100 pt-4">
                @foreach (['brand', 'emerald', 'teal', 'amber', 'rose', 'sky', 'violet'] as $c)<x-ui.icon-box icon="folder" :color="$c" />@endforeach
            </div>
        </x-ui.card>
    </div>

    <x-ui.card title="Form" subtitle="x-ui.field, x-ui.search" icon="text-cursor-input" color="teal">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field label="Nama" name="demo_nama" required placeholder="Nama lengkap" />
            <x-ui.field label="Email" name="demo_email" type="email" hint="Dipakai untuk login." />
            <x-ui.field label="Role" name="demo_role">
                <select name="demo_role" class="field"><option>— Pilih role —</option><option>Admin</option><option>Staf</option></select>
            </x-ui.field>
            <div><label class="lbl">Pencarian</label><x-ui.search placeholder="Cari nama / email…" class="max-w-none" /></div>
        </div>
    </x-ui.card>

    <section>
        <h3 class="mb-3 font-bold">Tabel <code class="text-xs font-normal text-slate-400">x-ui.table</code></h3>
        <x-ui.table>
            <x-slot:head>
                <x-ui.th-sort label="User" col="name" class="px-5 py-3.5" />
                <x-ui.th-sort label="Role" col="role" />
                <x-ui.th-sort label="Status" col="status" />
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </x-slot:head>
            @foreach ([['Budi Santoso', 'budi@contoh.id', 'Administrator', true], ['Siti Rahma', 'siti@contoh.id', 'Staf', true], ['Andi Wijaya', 'andi@contoh.id', 'Staf', false]] as [$n, $e, $r, $a])
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-brand-400 to-{{ config('ui.accent') }}-500 text-xs font-bold text-white">{{ mb_substr($n, 0, 1) }}</span>
                            <div><div class="font-semibold">{{ $n }}</div><div class="text-xs text-slate-400">{{ $e }}</div></div>
                        </div>
                    </td>
                    <td class="px-4 py-3"><x-ui.badge color="brand">{{ $r }}</x-ui.badge></td>
                    <td class="px-4 py-3"><x-ui.badge :color="$a ? 'emerald' : 'rose'" dot>{{ $a ? 'Aktif' : 'Nonaktif' }}</x-ui.badge></td>
                    <td class="px-4 py-3"><div class="flex justify-end gap-1"><x-ui.icon-button icon="pencil" color="teal" /><x-ui.icon-button icon="trash-2" color="rose" /></div></td>
                </tr>
            @endforeach
        </x-ui.table>
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card title="Pop-up & notifikasi" subtitle="dialog konfirmasi, modal, pratinjau, toast" icon="message-square" color="rose">
            <div class="flex flex-wrap gap-3">
                <form method="GET" action="#" data-judul="Hapus data?" data-confirm="Data ini akan dihapus dan tidak dapat dikembalikan." data-tombol="Ya, hapus">
                    <x-ui.button variant="danger" icon="trash-2">Konfirmasi (bahaya)</x-ui.button>
                </form>
                <form method="GET" action="#" data-judul="Kirim pengingat?" data-confirm="Pengingat akan dikirim ke semua penerima." data-tombol="Ya, kirim" data-tipe="info">
                    <x-ui.button variant="secondary" icon="send">Konfirmasi (info)</x-ui.button>
                </form>
                <x-ui.button type="button" variant="dark" icon="app-window" @click="$dispatch('open-modal','demo')">Buka modal</x-ui.button>
                <x-ui.button type="button" variant="secondary" icon="file-search" @click="$store.preview.open({url:'about:blank', title:'Contoh pratinjau'})">Pratinjau</x-ui.button>
            </div>
            <div class="mt-4 flex flex-wrap gap-3 border-t border-slate-100 pt-4">
                <x-ui.button type="button" variant="secondary" @click="$store.toast.push('Data berhasil disimpan','sukses')">Toast sukses</x-ui.button>
                <x-ui.button type="button" variant="secondary" @click="$store.toast.push('Gagal menyimpan data','gagal')">Toast gagal</x-ui.button>
                <x-ui.button type="button" variant="secondary" @click="$store.toast.push('Ini hanya informasi','info')">Toast info</x-ui.button>
            </div>
        </x-ui.card>

        <x-ui.card title="Keadaan kosong" subtitle="x-ui.empty" icon="inbox" color="slate">
            <x-ui.empty icon="folder-open" title="Belum ada data" text="Klik Tambah untuk memulai." />
        </x-ui.card>
    </div>

    <p class="text-center text-sm text-slate-400">Halaman login: <a href="{{ route('ui-kit.login') }}" class="font-semibold text-brand-600 hover:underline">/ui-kit/login</a></p>
</div>
@endsection

@push('modals')
<x-ui.modal name="demo" title="Contoh modal" subtitle="Dipakai untuk form tambah/ubah cepat" icon="plus">
    <div class="space-y-4">
        <x-ui.field label="Nama" name="modal_nama" required />
        <x-ui.field label="Keterangan" name="modal_ket" />
    </div>
    <x-slot:footer>
        <x-ui.button type="button" variant="secondary" @click="$dispatch('close-modal','demo')">Batal</x-ui.button>
        <x-ui.button type="button" @click="$dispatch('close-modal','demo'); $store.toast.push('Tersimpan')">Simpan</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
@endpush
