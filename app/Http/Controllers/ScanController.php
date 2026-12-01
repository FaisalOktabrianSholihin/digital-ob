<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Submission;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ScanController extends Controller
{
    /** Halaman pemindai kamera di dalam aplikasi (alternatif dari kamera bawaan HP). */
    public function mulai()
    {
        return view('scan.mulai');
    }

    /** Dibuka dari QR: tampilkan form checklist sesuai ruangan DAN sesuai jam saat ini. */
    public function form(Request $request, string $token)
    {
        $area = $this->cariArea($token);
        $harian = $area->frekuensi !== 'mingguan';

        // Harian: shift ditentukan jam server (pagi 05.00–11.00, siang 11.01–17.00). Parameter URL diabaikan.
        $shift = $harian ? Submission::shiftSekarang() : 'mingguan';
        $tutup = $shift === null; // di luar jam kerja

        $periode = Submission::periode($area->frekuensi);
        $existing = $tutup ? null : Submission::with(['user', 'items'])
            ->where('area_id', $area->id)->where('periode', $periode)->where('shift', $shift)->first();

        $jawaban = $existing ? $existing->items->keyBy('form_item_id')->all() : [];

        return view('scan.form', [
            'area' => $area,
            'items' => $area->formTemplate->items,
            'shift' => $shift,
            'tutup' => $tutup,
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

        // Shift SELALU dari jam server, bukan dari kiriman form.
        $shift = $area->frekuensi === 'mingguan' ? 'mingguan' : Submission::shiftSekarang();

        if ($shift === null) {
            return redirect()->route('scan.form', $token)
                ->with('gagal', 'Di luar jam pengisian. Pagi: 05.00–11.00 WIB, Siang: 11.01–17.00 WIB.');
        }

        // Form dibuka saat shift lain (mis. dibuka 10.59, dikirim 11.02) → muat ulang form shift yang benar.
        if ($request->input('shift') !== $shift) {
            return redirect()->route('scan.form', $token)
                ->with('gagal', 'Waktu shift sudah berganti ke '.Submission::SHIFT[$shift].'. Silakan isi ulang form di bawah.');
        }

        $periode = Submission::periode($area->frekuensi);
        $sudahAda = Submission::where('area_id', $area->id)->where('periode', $periode)->where('shift', $shift)->first();

        $rules = [
            'catatan' => ['nullable', 'string', 'max:1000'],
            // 1 foto bukti: wajib saat pertama kali disimpan; saat memperbarui boleh dikosongkan (foto lama tetap dipakai)
            'foto' => [$sudahAda?->foto ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ];
        foreach ($items as $it) {
            $rules["items.{$it->id}.status"] = ['required', 'in:ok,tidak'];
            $rules["items.{$it->id}.keterangan"] = ["required_if:items.{$it->id}.status,tidak", 'nullable', 'string', 'max:500'];
        }

        $data = $request->validate($rules, [
            'items.*.status.required' => 'Item ini belum dicentang.',
            'items.*.keterangan.required_if' => 'Keterangan wajib diisi bila kondisi tidak sesuai.',
            'foto.required' => 'Foto bukti wajib diunggah.',
            'foto.image' => 'File harus berupa foto.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 8 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Coba ambil ulang / pilih foto yang lebih kecil.',
        ]);

        // Tanggal & periode SELALU dari server: laporan tidak bisa dimundurkan/dimajukan.
        $fotoBaru = $request->hasFile('foto') ? $request->file('foto')->store('bukti/'.now()->format('Y/m'), 'local') : null;

        DB::transaction(function () use ($area, $items, $data, $periode, $shift, $fotoBaru) {
            $sub = Submission::firstOrNew([
                'area_id' => $area->id,
                'periode' => $periode,
                'shift' => $shift,
            ]);

            if (! $sub->exists) {
                $sub->user_id = auth()->id();
                $sub->tanggal = today()->toDateString();
            }
            $sub->catatan = $data['catatan'] ?? null;

            if ($fotoBaru) {
                if ($sub->foto) {
                    Storage::disk('local')->delete($sub->foto); // ganti foto lama
                }
                $sub->foto = $fotoBaru;
            }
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

        return redirect()->route('scan.form', $token)
            ->with('sukses', 'Checklist '.$area->nama.' berhasil disimpan.');
    }

    private function cariArea(string $token): Area
    {
        return Area::with('formTemplate.items')->where('token', $token)->where('aktif', true)->firstOrFail();
    }
}
