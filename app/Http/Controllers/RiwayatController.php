<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'], 'sampai' => ['nullable', 'date'],
            'area_id' => ['nullable', 'integer'], 'user_id' => ['nullable', 'integer'],
        ]);

        $petugasSaja = auth()->user()->role === 'petugas';

        $data = Submission::with(['area', 'user'])
            ->withCount([
                'items as sesuai_count' => fn ($q) => $q->where('status', 'ok'),
                'items as temuan_count' => fn ($q) => $q->where('status', 'tidak'),
            ])
            ->when($petugasSaja, fn ($q) => $q->where('user_id', auth()->id()))
            ->when($request->filled('dari'), fn ($q) => $q->where('tanggal', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->where('tanggal', '<=', $request->sampai))
            ->when($request->filled('area_id'), fn ($q) => $q->where('area_id', $request->area_id))
            ->when(! $petugasSaja && $request->filled('user_id'), fn ($q) => $q->where('user_id', $request->user_id))
            ->when($request->boolean('temuan'), fn ($q) => $q->whereHas('items', fn ($i) => $i->where('status', 'tidak')))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(20)->withQueryString();

        return view('riwayat.index', [
            'data' => $data,
            'areas' => Area::orderBy('nama')->get(['id', 'nama']),
            'petugas' => $petugasSaja ? collect() : User::whereIn('role', ['petugas', 'admin'])->orderBy('name')->get(['id', 'name']),
            'petugasSaja' => $petugasSaja,
        ]);
    }

    public function show(Submission $submission)
    {
        abort_if(auth()->user()->role === 'petugas' && $submission->user_id !== auth()->id(), 403);

        $submission->load(['area.formTemplate', 'user', 'items']);

        return view('riwayat.show', ['s' => $submission]);
    }

    /** Foto bukti: disimpan privat, hanya bisa dilihat yang berhak melihat laporannya. */
    public function foto(Submission $submission)
    {
        abort_if(auth()->user()->role === 'petugas' && $submission->user_id !== auth()->id(), 403);
        abort_unless($submission->foto && Storage::disk('local')->exists($submission->foto), 404);

        return Storage::disk('local')->response($submission->foto);
    }
}
