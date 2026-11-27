<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\FormTemplate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FormTemplateController extends Controller
{
    public function index()
    {
        $templates = FormTemplate::withCount(['items', 'areas'])->orderBy('kode')->get();

        return view('master.form.index', compact('templates'));
    }

    public function create()
    {
        return view('master.form.form', ['template' => new FormTemplate(), 'daftarItem' => '']);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $template = FormTemplate::create(collect($data)->only(['kode', 'nama', 'deskripsi'])->all());
        $this->sinkronItem($template, $data['items']);

        return redirect()->route('master.form.index')->with('sukses', 'Form checklist dibuat.');
    }

    public function edit(FormTemplate $template)
    {
        return view('master.form.form', ['template' => $template, 'daftarItem' => $template->items->pluck('nama')->implode("\n")]);
    }

    public function update(Request $request, FormTemplate $template)
    {
        $data = $this->validated($request, $template);
        $template->update(collect($data)->only(['kode', 'nama', 'deskripsi'])->all());
        $this->sinkronItem($template, $data['items']);

        return redirect()->route('master.form.index')->with('sukses', 'Form checklist diperbarui.');
    }

    public function destroy(FormTemplate $template)
    {
        if ($template->areas()->exists()) {
            return back()->with('gagal', 'Form masih dipakai oleh ruangan. Pindahkan ruangan ke form lain dulu.');
        }
        $template->delete();

        return back()->with('sukses', 'Form dihapus.');
    }

    private function validated(Request $request, ?FormTemplate $template = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:10', Rule::unique('form_templates', 'kode')->ignore($template?->id)],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'string'],
        ], ['items.required' => 'Isi minimal satu item pekerjaan.']);
    }

    /**
     * Item diketik satu per baris. Item yang namanya sama dipertahankan (id tetap, jadi riwayat
     * tidak putus), item baru ditambah, item yang hilang dihapus.
     */
    private function sinkronItem(FormTemplate $template, string $teks): void
    {
        $baris = collect(preg_split('/\r\n|\r|\n/', $teks))->map(fn ($l) => trim($l))->filter()->unique()->values();
        $lama = $template->items()->get()->keyBy('nama');

        foreach ($baris as $i => $nama) {
            if ($item = $lama->get($nama)) {
                $item->update(['urutan' => $i + 1]);
                $lama->forget($nama);
            } else {
                $template->items()->create(['nama' => $nama, 'urutan' => $i + 1]);
            }
        }
        $lama->each->delete();
    }
}
