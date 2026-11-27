<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\FormTemplate;
use Illuminate\Database\Seeder;

/** Data awal dari FORM_OB.xlsx (form A-D + daftar ruangan harian/mingguan). Aman dijalankan ulang. */
class ChecklistSeeder extends Seeder
{
    public function run(): void
    {
        $forms = [
            'A' => ['Ruang Direksi / Ruang Rapat / Ruang Divisi / Lobby', [
                'Membersihkan meja dan kursi', 'Menyapu dan mengepel lantai', 'Membersihkan kaca/jendela/pintu',
                'Mengosongkan tempat sampah', 'Merapikan area kerja/ruangan', 'Mengisi ulang air galon',
                'Membersihkan kloset, wastafel, dan cermin', 'Mengisi sabun dan tisu', 'Memastikan tidak ada bau', 'Pengecekan lampu',
            ]],
            'B' => ['Musholla', [
                'Menyapu dan mengepel lantai', 'Merapihkan sajadah dan lemari baju ibadah', 'Membersihkan tempat wudhu',
                'Mengosongkan tempat sampah', 'Memastikan ketersediaan air', 'Menyemprot pengharum ruangan',
                'Merapihkan rak sandal/sepatu', 'Pengecekan lampu, jam, dan aksesoris musholla', 'Mengelap cermin', 'Memastikan lantai kering (anti licin)',
            ]],
            'C' => ['Kamar Mandi', [
                'Membersihkan kloset, wastafel, dan cermin', 'Menyapu dan mengepel lantai', 'Mengisi sabun dan tisu',
                'Mengosongkan tempat sampah', 'Memastikan tidak ada bau', 'Membersihkan floor drain/saluran air',
                'Membersihkan dinding/keramik (spot noda)', 'Mengecek flush dan kran', 'Mengelap cermin dan pintu toilet', 'Memastikan lantai kering (anti licin)',
            ]],
            'D' => ['Mess', [
                'Menyapu dan mengepel lantai', 'Menata meja dan kursi', 'Menyiapkan layar dan proyektor', 'Mengecek AC',
                'Membersihkan kamar mandi', 'Mengisi air kamar mandi', 'Mengelap cermin dan wastafel',
                'Isi ulang sabun dan tisu', 'Mengisi ulang air galon', 'Mengecek sound system',
            ]],
        ];

        $tpl = [];
        foreach ($forms as $kode => [$nama, $items]) {
            $tpl[$kode] = FormTemplate::firstOrCreate(['kode' => $kode], ['nama' => $nama]);
            if ($tpl[$kode]->items()->count() === 0) {
                foreach ($items as $i => $item) {
                    $tpl[$kode]->items()->create(['nama' => $item, 'urutan' => $i + 1]);
                }
            }
        }

        // [nama ruangan, kode form, frekuensi]
        // CATATAN: pasangan ruangan -> form di bawah adalah tebakan; ubah lewat menu Ruangan & QR.
        $areas = [
            ['Ruang Direksi', 'A', 'harian'], ['Kamar Mandi Direksi', 'C', 'harian'],
            ['Ruang Rapat Edamame', 'A', 'harian'], ['Ruang Rapat Hygreen', 'A', 'harian'], ['Ruang Rapat Okra', 'A', 'harian'],
            ['Ruang Lobby', 'A', 'harian'], ['Lorong Kantor', 'A', 'harian'], ['Musholla', 'B', 'harian'],
            ['Kamar Mandi Kantor Barat', 'C', 'harian'], ['Kamar Mandi Ruang Rapat Budidaya', 'C', 'harian'],
            ['Smooking Room', 'A', 'harian'], ['Air AC', 'A', 'harian'], ['Mess', 'D', 'harian'],

            ['Resepsionis', 'A', 'mingguan'], ['Ruang Divisi Keuangan', 'A', 'mingguan'], ['Ruang Divisi SDM', 'A', 'mingguan'],
            ['Ruang Divisi Sekper', 'A', 'mingguan'], ['Ruang Divisi Pemasaran Ekspor', 'A', 'mingguan'],
            ['Ruang Divisi Pengadaan Barang dan Jasa', 'A', 'mingguan'], ['Ruang Server', 'A', 'mingguan'],
            ['Ruang RND & QA', 'A', 'mingguan'], ['Ruang Divisi Budidaya', 'A', 'mingguan'],
            ['Ruang Divisi SPI', 'A', 'mingguan'], ['Ruang IKBI', 'A', 'mingguan'],
        ];

        foreach ($areas as $i => [$nama, $kode, $frek]) {
            Area::firstOrCreate(['nama' => $nama], [
                'form_template_id' => $tpl[$kode]->id,
                'frekuensi' => $frek,
                'urutan' => $i + 1,
            ]);
        }
    }
}
