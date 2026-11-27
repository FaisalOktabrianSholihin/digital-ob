<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Submission;
use App\Models\SubmissionItem;
use App\Models\Tugas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date']]);

        $tanggal = Carbon::parse($request->query('tanggal') ?: today()->toDateString())->startOfDay();
        $hariIni = $tanggal->isSameDay(today());
        $pHarian = $tanggal->toDateString();
        $pMingguan = Submission::periode('mingguan', $tanggal);

        $areas = Area::where('aktif', true)->orderBy('urutan')->orderBy('nama')->get();
        $harian = $areas->where('frekuensi', 'harian')->values();
        $mingguan = $areas->where('frekuensi', 'mingguan')->values();

        $subs = Submission::with('user')
            ->withCount(['items as temuan_count' => fn ($q) => $q->where('status', 'tidak')])
            ->whereIn('periode', [$pHarian, $pMingguan])
            ->get();
        $byKey = $subs->keyBy(fn ($s) => $s->area_id.'|'.$s->shift);

        // Status satu sel (ruangan x shift): selesai | temuan | belum | terlewat
        $nilai = function (Area $a, string $shift) use ($byKey, $tanggal) {
            $s = $byKey->get($a->id.'|'.$shift);
            if ($s) {
                return ['status' => $s->temuan_count > 0 ? 'temuan' : 'selesai', 'sub' => $s];
            }

            if ($shift === 'mingguan') {
                $lewat = $tanggal->copy()->endOfWeek()->lt(today());
            } elseif ($tanggal->lt(today())) {
                $lewat = true;
            } elseif ($tanggal->gt(today())) {
                $lewat = false;
            } else {
                $lewat = $shift === 'pagi' ? now()->hour >= 12 : now()->hour >= 17;
            }

            return ['status' => $lewat ? 'terlewat' : 'belum', 'sub' => null];
        };

        $barisHarian = $harian->map(fn ($a) => ['area' => $a, 'pagi' => $nilai($a, 'pagi'), 'siang' => $nilai($a, 'siang')]);
        $barisMingguan = $mingguan->map(fn ($a) => ['area' => $a, 'minggu' => $nilai($a, 'mingguan')]);

        $slot = $barisHarian->flatMap(fn ($r) => [$r['pagi'], $r['siang']]);
        $target = $slot->count();
        $dist = [
            'selesai' => $slot->where('status', 'selesai')->count(),
            'temuan' => $slot->where('status', 'temuan')->count(),
            'belum' => $slot->where('status', 'belum')->count(),
            'terlewat' => $slot->where('status', 'terlewat')->count(),
        ];
        $sudah = $dist['selesai'] + $dist['temuan'];
        $persen = $target ? (int) round($sudah / $target * 100) : 0;

        $mingguanSelesai = $barisMingguan->filter(fn ($r) => in_array($r['minggu']['status'], ['selesai', 'temuan'], true))->count();

        // Temuan (item bertanda X) pada periode ini
        $temuan = SubmissionItem::with('submission.area', 'submission.user')
            ->where('status', 'tidak')
            ->whereHas('submission', fn ($q) => $q->whereIn('periode', [$pHarian, $pMingguan]))
            ->latest('id')->get();

        $petugas = User::where('role', 'petugas')->where('aktif', true)->orderBy('name')->get()
            ->map(fn ($u) => [
                'user' => $u,
                'jumlah' => $subs->where('user_id', $u->id)->count(),
                'temuan' => (int) $subs->where('user_id', $u->id)->sum('temuan_count'),
                'terakhir' => $subs->where('user_id', $u->id)->max('updated_at'),
            ]);

        // Tren 7 hari: persentase laporan harian yang masuk
        $awal = $tanggal->copy()->subDays(6);
        $hitung = DB::table('submissions')
            ->whereBetween('tanggal', [$awal->toDateString(), $pHarian])
            ->whereIn('shift', ['pagi', 'siang'])
            ->selectRaw('tanggal, count(*) as total')->groupBy('tanggal')->pluck('total', 'tanggal');
        $tren = ['labels' => [], 'data' => []];
        for ($d = $awal->copy(); $d->lte($tanggal); $d->addDay()) {
            $tren['labels'][] = $d->format('d/m');
            $tren['data'][] = $target ? min(100, (int) round(($hitung[$d->toDateString()] ?? 0) / $target * 100)) : 0;
        }

        $tugas = Tugas::with(['area', 'petugas'])->terbuka()->urut()->limit(8)->get();
        $tugasTotal = Tugas::terbuka()->count();
        $tugasTerlambat = Tugas::terbuka()->whereNotNull('tenggat')->where('tenggat', '<', today()->toDateString())->count();

        return view('dashboard.index', compact(
            'tanggal', 'hariIni', 'barisHarian', 'barisMingguan', 'target', 'sudah', 'persen', 'dist',
            'mingguanSelesai', 'temuan', 'petugas', 'tren', 'tugas', 'tugasTotal', 'tugasTerlambat'
        ));
    }
}
