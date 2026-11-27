<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withCount('submissions')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', '%'.$request->q.'%')->orWhere('username', 'like', '%'.$request->q.'%')))
            ->orderBy('role')->orderBy('name')->paginate(20)->withQueryString();

        return view('master.user.index', compact('users'));
    }

    public function create()
    {
        return view('master.user.form', ['user' => new User(['role' => 'petugas', 'aktif' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['email'] = ($data['email'] ?? null) ?: $data['username'].'@cleancheck.local'; // kolom email wajib unik

        User::create($data);

        return redirect()->route('master.user.index')->with('sukses', 'Pengguna ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('master.user.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);
        $data['email'] = ($data['email'] ?? null) ?: $user->email;
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        // Jangan sampai admin menonaktifkan / menurunkan dirinya sendiri.
        if ($user->id === auth()->id()) {
            $data['aktif'] = true;
            $data['role'] = $user->role;
        }

        $user->update($data);

        return redirect()->route('master.user.index')->with('sukses', 'Pengguna diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('gagal', 'Anda tidak bisa menghapus akun sendiri.');
        }
        if ($user->submissions()->exists()) {
            return back()->with('gagal', 'Pengguna sudah punya riwayat laporan. Nonaktifkan saja, jangan dihapus.');
        }
        $user->delete();

        return back()->with('sukses', 'Pengguna dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($user?->id)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6', 'max:100'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'jabatan' => ['nullable', 'string', 'max:100'],
        ]);
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
