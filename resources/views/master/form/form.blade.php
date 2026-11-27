@extends('layouts.app')
@php $edit = $template->exists; @endphp
@section('title', $edit ? 'Ubah Form Checklist' : 'Tambah Form Checklist')
@section('subtitle', 'Satu baris = satu item pekerjaan')

@section('content')
<form method="POST" action="{{ $edit ? route('master.form.update', $template) : route('master.form.store') }}" class="mx-auto max-w-2xl">
    @csrf @if ($edit) @method('PUT') @endif
    <x-ui.card title="Form Checklist" icon="list-checks">
        <div class="grid gap-5 sm:grid-cols-3">
            <x-ui.field label="Kode" name="kode" :value="$template->kode" required placeholder="A" />
            <x-ui.field class="sm:col-span-2" label="Nama form" name="nama" :value="$template->nama" required placeholder="mis. Kamar Mandi" />
            <x-ui.field class="sm:col-span-3" label="Deskripsi" name="deskripsi" :value="$template->deskripsi" />
            <x-ui.field class="sm:col-span-3" label="Item pekerjaan" name="items" required hint="Ketik satu item per baris. Urutan baris = urutan di layar petugas. Mengubah teks item dianggap item baru (riwayat lama tetap aman).">
                <textarea id="items" name="items" rows="12" class="field {{ $errors->has('items') ? 'err' : '' }}" required>{{ old('items', $daftarItem) }}</textarea>
            </x-ui.field>
        </div>
        <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
            <x-ui.button variant="secondary" href="{{ route('master.form.index') }}">Batal</x-ui.button>
            <x-ui.button icon="save">Simpan</x-ui.button>
        </div>
    </x-ui.card>
</form>
@endsection
