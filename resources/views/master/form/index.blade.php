@extends('layouts.app')
@section('title', 'Form Checklist')
@section('subtitle', 'Daftar item pekerjaan yang dicentang petugas (sesuai FORM OB)')

@section('content')
<div class="space-y-5">
    <div class="flex justify-end"><x-ui.button icon="plus" href="{{ route('master.form.create') }}">Tambah Form</x-ui.button></div>

    <div class="grid gap-5 md:grid-cols-2">
        @forelse ($templates as $t)
            <x-ui.card :title="'Form '.$t->kode.' — '.$t->nama" :subtitle="$t->items_count.' item · dipakai '.$t->areas_count.' ruangan'" icon="list-checks">
                <x-slot:actions>
                    <div class="flex items-center gap-1">
                        <x-ui.icon-button icon="pencil" color="teal" :href="route('master.form.edit', $t)" title="Ubah" />
                        <form method="POST" action="{{ route('master.form.destroy', $t) }}" data-judul="Hapus form?" data-confirm="Form {{ $t->kode }} akan dihapus. Form yang masih dipakai ruangan tidak bisa dihapus." data-tombol="Ya, hapus">
                            @csrf @method('DELETE')<button class="rounded-lg p-2 text-rose-500 hover:bg-rose-50" title="Hapus"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                        </form>
                    </div>
                </x-slot:actions>
                <ol class="list-inside list-decimal space-y-1 text-sm text-slate-600">
                    @foreach ($t->items as $it)<li>{{ $it->nama }}</li>@endforeach
                </ol>
            </x-ui.card>
        @empty
            <div class="md:col-span-2"><x-ui.empty icon="list-checks" title="Belum ada form" /></div>
        @endforelse
    </div>
</div>
@endsection
