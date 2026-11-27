<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $status = in_array($request->status, ['terbuka', 'selesai', 'semua'], true) ? $request->status : 'terbuka';

        $dasar = Tugas::query()
            ->when($user->role === 'petugas', fn ($q) => $q->untukPetugas($user))
            ->when($request->filled('area_id'), fn ($q) => $q->where('area_id', $request->area_id));

        $hitung = [
            'terbuka' => (clone $dasar)->where('status', 'baru')->count(),
            'selesai' => (clone $dasar)->where('status', 'selesai')->count(),
            'semua' => (clone $dasar)->count(),
        ];

        $data = (clone $dasar)->with(['area', 'pembuat', 'petugas', 'penyelesai'])
            ->when($status === 'terbuka', fn ($q) => $q->where('status', 'baru'))
            ->when($status === 'selesai', fn ($q) => $q->where('status', 'selesai'))
            ->when($status === 'selesai',
                fn ($q) => $q->orderByDesc('diselesaikan_at'),
                fn ($q) => $q->orderByRaw("case status when 'baru' then 0 else 1 end")->urut())
            ->paginate(15)->withQueryString();

        return view('tugas.index', [
            'data' => $data,
            'status' => $status,
            'hitung' => $hitung,
            'areas' => Area::where('aktif', true)->orderBy('urutan')->orderBy('nama')->get(['id', 'nama', 'frekuensi']),
            'daftarPetugas' => User::where('role', 'petugas')->where('aktif', true)->orderBy('name')->get(['id', 'name']),
            'kelola' => $user->bisa('tugas.kelola'),
        ]);
    }

    /** Pimpinan memberi tugas ke satu atau beberapa ruangan sekaligus. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'area_ids' => ['required', 'array', 'min:1'],
            'area_ids.*' => ['integer', 'exists:areas,id'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'prioritas' => ['required', 'in:normal,penting,mendesak'],
            'tenggat' => ['nullable', 'date', 'after_or_equal:today'],
            'ditugaskan_ke' => ['nullable', 'exists:users,id'],
        ], [
            'area_ids.required' => 'Pilih minimal satu ruangan.',
            'tenggat.after_or_equal' => 'Tenggat tidak boleh sebelum hari ini.',
        ]);

        DB::transaction(function () use ($data) {
            foreach (array_unique($data['area_ids']) as $areaId) {
                Tugas::create([
                    'area_id' => $areaId,
                    'dibuat_oleh' => auth()->id(),
                    'ditugaskan_ke' => $data['ditugaskan_ke'] ?? null,
                    'judul' => $data['judul'],
                    'deskripsi' => $data['deskripsi'] ?? null,
                    'prioritas' => $data['prioritas'],
                    'tenggat' => $data['tenggat'] ?? null,
                ]);
            }
        });

        return redirect()->route('tugas.index')->with('sukses', count(array_unique($data['area_ids'])).' tugas berhasil diberikan.');
    }

    public function edit(Tugas $tugas)
    {
        return view('tugas.edit', [
            'tugas' => $tugas,
            'areas' => Area::where('aktif', true)->orderBy('urutan')->orderBy('nama')->get(['id', 'nama']),
            'daftarPetugas' => User::where('role', 'petugas')->where('aktif', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Tugas $tugas)
    {
        $data = $request->validate([
            'area_id' => ['required', 'exists:areas,id'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'prioritas' => ['required', 'in:normal,penting,mendesak'],
            'tenggat' => ['nullable', 'date'],
            'ditugaskan_ke' => ['nullable', 'exists:users,id'],
        ]);
        $tugas->update($data);

        return redirect()->route('tugas.index')->with('sukses', 'Tugas diperbarui.');
    }

    public function batal(Tugas $tugas)
    {
        if ($tugas->status === 'baru') {
            $tugas->update(['status' => 'batal']);
        }

        return back()->with('sukses', 'Tugas dibatalkan.');
    }

    public function destroy(Tugas $tugas)
    {
        $tugas->delete();

        return back()->with('sukses', 'Tugas dihapus.');
    }

    /** Petugas menandai tugas selesai (dari halaman Tugas atau dari halaman scan ruangan). */
    public function selesai(Request $request, Tugas $tugas)
    {
        $user = auth()->user();
        abort_if($user->role === 'petugas' && $tugas->ditugaskan_ke && (int) $tugas->ditugaskan_ke !== $user->id, 403);

        if ($tugas->status !== 'baru') {
            return back()->with('gagal', 'Tugas ini sudah ditutup.');
        }

        $data = $request->validate(['catatan_selesai' => ['nullable', 'string', 'max:500']]);

        $tugas->update([
            'status' => 'selesai',
            'diselesaikan_oleh' => $user->id,
            'diselesaikan_at' => now(),
            'catatan_selesai' => $data['catatan_selesai'] ?? null,
        ]);

        return back()->with('sukses', 'Tugas "'.$tugas->judul.'" ditandai selesai.');
    }
}
