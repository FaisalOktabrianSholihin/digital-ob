@extends('layouts.app')
@section('title', 'Ubah Tugas')
@section('subtitle', $tugas->area->nama)

@section('content')
<form method="POST" action="{{ route('tugas.update', $tugas) }}" class="mx-auto max-w-2xl">
    @csrf @method('PUT')
    <x-ui.card title="Data Tugas" icon="list-todo">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field class="sm:col-span-2" label="Ruangan" name="area_id" required>
                <select id="area_id" name="area_id" class="field" required>
                    @foreach ($areas as $a)<option value="{{ $a->id }}" @selected(old('area_id', $tugas->area_id) == $a->id)>{{ $a->nama }}</option>@endforeach
                </select>
            </x-ui.field>
            <x-ui.field class="sm:col-span-2" label="Judul tugas" name="judul" :value="$tugas->judul" required />
            <div class="sm:col-span-2">
                <label class="lbl" for="deskripsi">Keterangan</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" class="field">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
            </div>
            <x-ui.field label="Prioritas" name="prioritas" required>
                <select id="prioritas" name="prioritas" class="field">
                    @foreach (\App\Models\Tugas::PRIORITAS as $k => $v)<option value="{{ $k }}" @selected(old('prioritas', $tugas->prioritas) === $k)>{{ $v }}</option>@endforeach
                </select>
            </x-ui.field>
            <x-ui.field label="Tenggat" name="tenggat" type="date" :value="$tugas->tenggat" />
            <x-ui.field class="sm:col-span-2" label="Untuk" name="ditugaskan_ke">
                <select id="ditugaskan_ke" name="ditugaskan_ke" class="field">
                    <option value="">Semua petugas</option>
                    @foreach ($daftarPetugas as $p)<option value="{{ $p->id }}" @selected(old('ditugaskan_ke', $tugas->ditugaskan_ke) == $p->id)>{{ $p->name }}</option>@endforeach
                </select>
            </x-ui.field>
        </div>
        <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
            <x-ui.button variant="secondary" href="{{ route('tugas.index') }}">Batal</x-ui.button>
            <x-ui.button icon="save">Simpan</x-ui.button>
        </div>
    </x-ui.card>
</form>
@endsection
