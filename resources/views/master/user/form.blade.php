@extends('layouts.app')
@php $edit = $user->exists; @endphp
@section('title', $edit ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
<form method="POST" action="{{ $edit ? route('master.user.update', $user) : route('master.user.store') }}" class="mx-auto max-w-2xl">
    @csrf @if ($edit) @method('PUT') @endif
    <x-ui.card title="Data Pengguna" icon="user-round">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field label="Nama lengkap" name="name" :value="$user->name" required />
            <x-ui.field label="Username" name="username" :value="$user->username" required hint="Dipakai untuk login (huruf/angka, tanpa spasi)" autocapitalize="none" />
            <x-ui.field label="Email (opsional)" name="email" type="email" :value="$edit && str_ends_with($user->email, '@cleancheck.local') ? '' : $user->email" hint="Boleh kosong untuk petugas" />
            <x-ui.field label="{{ $edit ? 'Password baru' : 'Password' }}" name="password" type="password" :required="! $edit" :hint="$edit ? 'Kosongkan bila tidak diganti' : 'Minimal 6 karakter'" autocomplete="new-password" />
            <x-ui.field label="Peran" name="role" required>
                <select id="role" name="role" class="field" required>
                    @foreach (\App\Models\User::ROLES as $k => $v)
                        <option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </x-ui.field>
            <x-ui.field label="Jabatan" name="jabatan" :value="$user->jabatan" placeholder="mis. Staf OB" />
            <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-700 sm:col-span-2">
                <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $user->aktif ?? true)) class="h-4 w-4 rounded border-slate-300 text-brand-600">Akun aktif (boleh login)
            </label>
        </div>
        <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
            <x-ui.button variant="secondary" href="{{ route('master.user.index') }}">Batal</x-ui.button>
            <x-ui.button icon="save">Simpan</x-ui.button>
        </div>
    </x-ui.card>
</form>
@endsection
