<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\FormTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::with('formTemplate')->withCount('submissions')->orderBy('frekuensi')->orderBy('urutan')->orderBy('nama')->get();

        return view('master.area.index', compact('areas'));
    }

    public function create()
    {
        return view('master.area.form', ['area' => new Area(['frekuensi' => 'harian', 'aktif' => true]), 'templates' => FormTemplate::orderBy('kode')->get()]);
    }

    public function store(Request $request)
    {
        $area = Area::create($this->validated($request));

        // "Simpan & tambah lagi": kembali ke daftar dengan jendela tambah terbuka
        if ($request->boolean('lanjut')) {
            return redirect()->route('master.area.index', ['tambah' => 1])->with('sukses', $area->nama.' ditambahkan. Silakan isi ruangan berikutnya.');
        }

        return redirect()->route('master.area.index')->with('sukses', $area->nama.' ditambahkan. QR siap dicetak.');
    }

    public function edit(Area $area)
    {
        return view('master.area.form', ['area' => $area, 'templates' => FormTemplate::orderBy('kode')->get()]);
    }

    public function update(Request $request, Area $area)
    {
        $area->update($this->validated($request));

        return redirect()->route('master.area.index')->with('sukses', 'Ruangan diperbarui.');
    }

    public function destroy(Area $area)
    {
        if ($area->submissions()->exists()) {
            return back()->with('gagal', 'Ruangan sudah punya riwayat laporan. Nonaktifkan saja (Ubah → matikan Aktif).');
        }
        $area->delete();

        return back()->with('sukses', 'Ruangan dihapus.');
    }

    /** Halaman cetak QR satu ruangan */
    public function qr(Area $area)
    {
        return view('master.area.qr', ['areas' => collect([$area->load('formTemplate')])]);
    }

    /** Halaman cetak QR semua ruangan aktif (?frekuensi=harian|mingguan opsional) */
    public function qrSemua(Request $request)
    {
        $areas = Area::with('formTemplate')->where('aktif', true)
            ->when(in_array($request->frekuensi, ['harian', 'mingguan'], true), fn ($q) => $q->where('frekuensi', $request->frekuensi))
            ->orderBy('urutan')->orderBy('nama')->get();

        return view('master.area.qr', compact('areas'));
    }

    /** Buat ulang token: QR lama yang sudah ditempel otomatis tidak berlaku lagi. */
    public function gantiToken(Area $area)
    {
        $area->update(['token' => Str::random(24)]);

        return back()->with('sukses', 'Token QR '.$area->nama.' diganti. Cetak ulang QR-nya.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'form_template_id' => ['required', 'exists:form_templates,id'],
            'frekuensi' => ['required', 'in:harian,mingguan'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
