@extends('layouts.app')
@php $edit = $area->exists; @endphp
@section('title', $edit ? 'Ubah Ruangan' : 'Tambah Ruangan')
@section('subtitle', 'QR dibuat otomatis setelah ruangan disimpan')

@section('content')
<form method="POST" action="{{ $edit ? route('master.area.update', $area) : route('master.area.store') }}" class="mx-auto max-w-2xl">
    @csrf @if ($edit) @method('PUT') @endif
    <x-ui.card title="Data Ruangan" icon="door-open">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field class="sm:col-span-2" label="Nama ruangan / wilayah" name="nama" :value="$area->nama" required placeholder="mis. Ruang Rapat Okra" />

            <x-ui.field label="Form checklist" name="form_template_id" required hint="Daftar item pekerjaan yang harus dicentang">
                <select id="form_template_id" name="form_template_id" class="field {{ $errors->has('form_template_id') ? 'err' : '' }}" required>
                    @foreach ($templates as $t)
                        <option value="{{ $t->id }}" @selected(old('form_template_id', $area->form_template_id) == $t->id)>Form {{ $t->kode }} — {{ $t->nama }}</option>
                    @endforeach
                </select>
            </x-ui.field>

            <x-ui.field label="Frekuensi" name="frekuensi" required hint="Harian = pagi & siang · Mingguan = sekali seminggu">
                <select id="frekuensi" name="frekuensi" class="field" required>
                    @foreach (['harian' => 'Harian (pagi & siang)', 'mingguan' => 'Mingguan'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('frekuensi', $area->frekuensi) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </x-ui.field>

            <x-ui.field label="Urutan tampil" name="urutan" type="number" :value="$area->urutan ?? 0" min="0" />

            <div class="flex items-end pb-2">
                <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $area->aktif ?? true)) class="h-4 w-4 rounded border-slate-300 text-brand-600">Ruangan aktif
                </label>
            </div>
        </div>
        <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
            <x-ui.button variant="secondary" href="{{ route('master.area.index') }}">Batal</x-ui.button>
            <x-ui.button icon="save">Simpan</x-ui.button>
        </div>
    </x-ui.card>
</form>
@endsection
