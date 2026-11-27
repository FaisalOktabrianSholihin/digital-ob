<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Submission;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ScanController extends Controller
{
    /** Halaman pemindai kamera di dalam aplikasi (alternatif dari kamera bawaan HP). */
    public function mulai()
    {
        return view('scan.mulai');
    }

    /** Dibuka dari QR: tampilkan form checklist sesuai ruangan. */
    public function form(Request $request, string $token)
    {
        $area = $this->cariArea($token);
        $shifts = $area->shifts();

        $shift = $request->query('shift');
        if (! in_array($shift, $shifts, true)) {
            $shift = $area->frekuensi === 'mingguan' ? 'mingguan' : Submission::shiftSekarang();
        }

        $periode = Submission::periode($area->frekuensi);
        $terisi = Submission::with('user')->where('area_id', $area->id)->where('periode', $periode)->get()->keyBy('shift');
        $existing = $terisi->get($shift);

        $jawaban = $existing ? $existing->items->keyBy('form_item_id')->all() : [];

        return view('scan.form', [
            'area' => $area,
            'items' => $area->formTemplate->items,
            'shifts' => $shifts,
            'shift' => $shift,
            'terisi' => $terisi,
            'existing' => $existing,
            'jawaban' => $jawaban,
            'tugas' => Tugas::with('pembuat')->terbuka()->where('area_id', $area->id)
                ->when(auth()->user()->role === 'petugas', fn ($q) => $q->untukPetugas(auth()->user()))
                ->urut()->get(),
        ]);
    }

    public function simpan(Request $request, string $token)
    {
        $area = $this->cariArea($token);
        $items = $area->formTemplate->items;

        $rules = [
            'shift' => ['required', Rule::in($area->shifts())],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
        foreach ($items as $it) {
            $rules["items.{$it->id}.status"] = ['required', 'in:ok,tidak'];
            $rules["items.{$it->id}.keterangan"] = ["required_if:items.{$it->id}.status,tidak", 'nullable', 'string', 'max:500'];
        }

        $data = $request->validate($rules, [
            'items.*.status.required' => 'Item ini belum dicentang.',
            'items.*.keterangan.required_if' => 'Keterangan wajib diisi bila kondisi tidak sesuai.',
        ]);

        // Tanggal & periode SELALU dari server: laporan tidak bisa dimundurkan/dimajukan.
        $periode = Submission::periode($area->frekuensi);

        DB::transaction(function () use ($area, $items, $data, $periode) {
            $sub = Submission::firstOrNew([
                'area_id' => $area->id,
                'periode' => $periode,
                'shift' => $data['shift'],
            ]);

            if (! $sub->exists) {
                $sub->user_id = auth()->id();
                $sub->tanggal = today()->toDateString();
            }
            $sub->catatan = $data['catatan'] ?? null;
            $sub->save();

            $sub->items()->delete();
            foreach ($items as $i => $it) {
                $j = $data['items'][$it->id];
                $sub->items()->create([
                    'form_item_id' => $it->id,
                    'urutan' => $i + 1,
                    'nama' => $it->nama,
                    'status' => $j['status'],
                    'keterangan' => $j['status'] === 'tidak' ? ($j['keterangan'] ?? null) : null,
                ]);
            }
        });

        return redirect()->route('scan.form', [$token, 'shift' => $data['shift']])
            ->with('sukses', 'Checklist '.$area->nama.' berhasil disimpan.');
    }

    private function cariArea(string $token): Area
    {
        return Area::with('formTemplate.items')->where('token', $token)->where('aktif', true)->firstOrFail();
    }
}
