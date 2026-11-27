@extends('layouts.app')
@section('title', 'Dashboard Kebersihan')
@section('subtitle', 'Pantau pekerjaan cleaning service secara langsung')

@section('content')
<div class="space-y-6">

    <x-ui.banner icon="sparkles">
        <p class="text-sm font-semibold text-brand-200">{{ $tanggal->translatedFormat('l, d F Y') }} @if ($hariIni)· <span class="text-emerald-300">Hari ini</span>@endif</p>
        <h2 class="mt-1 text-2xl font-extrabold sm:text-3xl">{{ $persen }}% checklist harian sudah masuk</h2>
        <p class="mt-1 text-sm text-brand-200">{{ $sudah }} dari {{ $target }} laporan (ruangan × shift pagi/siang)</p>
        <div class="mt-4 h-2.5 w-full max-w-md overflow-hidden rounded-full bg-white/15"><div class="h-full rounded-full bg-emerald-300" style="width: {{ $persen }}%"></div></div>
        <x-slot:aside>
            <form method="GET" class="flex items-center gap-2 rounded-2xl bg-white/10 p-2 ring-1 ring-white/20 backdrop-blur">
                <input type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" max="{{ today()->toDateString() }}" onchange="this.form.submit()"
                       class="rounded-xl border-0 bg-white/90 px-3 py-2 text-sm font-semibold text-slate-800 outline-none">
                @unless ($hariIni)<a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-2 text-xs font-bold text-white hover:bg-white/10">Hari ini</a>@endunless
            </form>
        </x-slot:aside>
    </x-ui.banner>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-ui.stat-card label="Target Harian" :value="$target" icon="target" color="brand" note="Ruangan harian × 2 shift" />
        <x-ui.stat-card label="Sudah Dikerjakan" :value="$sudah" icon="circle-check" color="emerald" :note="$dist['selesai'].' bersih · '.$dist['temuan'].' ada temuan'" />
        <x-ui.stat-card label="Belum / Terlewat" :value="$dist['belum'] + $dist['terlewat']" icon="clock-alert" color="rose" :note="$dist['terlewat'].' sudah lewat batas waktu'" />
        <x-ui.stat-card label="Temuan (Item X)" :value="$temuan->count()" icon="triangle-alert" color="amber" note="Perlu tindak lanjut" />
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Status Ruangan Harian" subtitle="Terlewat: pagi lewat 12.00 · siang lewat 17.00" icon="door-open" flush>
                @if ($barisHarian->isEmpty())
                    <x-ui.empty icon="door-closed" title="Belum ada ruangan harian" text="Tambahkan di menu Ruangan & QR" />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr><th class="px-3 py-3.5 sm:px-5">Ruangan</th><th class="px-3 py-3.5 sm:px-5">Pagi</th><th class="px-3 py-3.5 sm:px-5">Siang</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                            @foreach ($barisHarian as $r)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-3 py-3 sm:px-5"><div class="font-semibold text-slate-800">{{ $r['area']->nama }}</div><div class="text-[11px] text-slate-400">Form {{ $r['area']->formTemplate->kode }}</div></td>
                                    <td class="px-3 py-3 sm:px-5"><x-ui.status-badge :cell="$r['pagi']" /></td>
                                    <td class="px-3 py-3 sm:px-5"><x-ui.status-badge :cell="$r['siang']" /></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="Komposisi" icon="chart-pie">
                <div class="mx-auto h-52 max-w-[240px]"><canvas id="chartKomposisi"></canvas></div>
            </x-ui.card>
            <x-ui.card title="Tren 7 Hari" subtitle="% laporan harian yang masuk" icon="trending-up">
                <div class="h-44"><canvas id="chartTren"></canvas></div>
            </x-ui.card>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Temuan yang Perlu Tindak Lanjut" subtitle="Item bertanda X beserta keterangan petugas" icon="triangle-alert" color="amber" flush>
                @forelse ($temuan->take(15) as $t)
                    <a href="{{ route('riwayat.show', $t->submission) }}" class="flex items-start gap-3 border-b border-slate-100 px-6 py-3.5 last:border-0 hover:bg-slate-50/70">
                        <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-rose-50 text-rose-600 ring-1 ring-rose-200"><i data-lucide="x" class="h-3.5 w-3.5"></i></span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800">{{ $t->nama }}</p>
                            <p class="text-xs text-slate-500">{{ $t->submission->area->nama }} · {{ $t->submission->shift_label }} · {{ $t->submission->user->name }}</p>
                            @if ($t->keterangan)<p class="mt-1 rounded-lg bg-amber-50 px-2.5 py-1.5 text-xs text-amber-800">{{ $t->keterangan }}</p>@endif
                        </div>
                    </a>
                @empty
                    <x-ui.empty icon="circle-check" title="Tidak ada temuan" text="Semua laporan yang masuk sesuai standar." />
                @endforelse
            </x-ui.card>
        </div>

        <x-ui.card title="Aktivitas Petugas" subtitle="Laporan yang diisi pada periode ini" icon="users" flush>
            @forelse ($petugas as $p)
                <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-3.5 last:border-0">
                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-brand-50 text-xs font-bold text-brand-700 ring-1 ring-brand-100">{{ mb_strtoupper(mb_substr($p['user']->name, 0, 1)) }}</div>
                    <div class="min-w-0 flex-1 leading-tight">
                        <div class="truncate text-sm font-semibold">{{ $p['user']->name }}</div>
                        <div class="text-[11px] text-slate-500">{{ $p['terakhir'] ? 'Terakhir '.\Carbon\Carbon::parse($p['terakhir'])->format('H:i') : 'Belum ada laporan' }}</div>
                    </div>
                    <div class="text-right leading-tight">
                        <div class="text-lg font-extrabold text-slate-900">{{ $p['jumlah'] }}</div>
                        <div class="text-[11px] {{ $p['temuan'] ? 'text-amber-600' : 'text-slate-400' }}">{{ $p['temuan'] }} temuan</div>
                    </div>
                </div>
            @empty
                <x-ui.empty icon="users" title="Belum ada petugas" />
            @endforelse
        </x-ui.card>
    </div>

    <x-ui.card title="Tugas Khusus Terbuka" :subtitle="$tugasTotal.' tugas aktif'.($tugasTerlambat ? ' · '.$tugasTerlambat.' lewat tenggat' : '')" icon="list-todo" color="amber" flush>
        <x-slot:actions>
            <x-ui.button icon="plus" href="{{ route('tugas.index', ['tambah' => 1]) }}">Beri Tugas</x-ui.button>
        </x-slot:actions>
        @forelse ($tugas as $t)
            <a href="{{ route('tugas.index') }}" class="flex flex-wrap items-start gap-x-3 gap-y-1 border-b border-slate-100 px-4 py-3.5 last:border-0 hover:bg-slate-50/70 sm:px-6">
                <x-ui.badge :color="$t->warna" dot>{{ $t->prioritas_label }}</x-ui.badge>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-800">{{ $t->judul }}</p>
                    <p class="text-xs text-slate-500">{{ $t->area->nama }} · {{ $t->petugas->name ?? 'Semua petugas' }}</p>
                </div>
                <span class="text-xs font-semibold {{ $t->terlambat ? 'text-rose-600' : 'text-slate-500' }}">{{ $t->tenggat_format ? 'Tenggat '.$t->tenggat_format : 'Tanpa tenggat' }}</span>
            </a>
        @empty
            <x-ui.empty icon="list-checks" title="Tidak ada tugas terbuka" text="Klik Beri Tugas untuk menitipkan pekerjaan ke wilayah tertentu." />
        @endforelse
    </x-ui.card>

    <x-ui.card title="Ruangan Mingguan" :subtitle="'Minggu ke-'.$tanggal->isoWeek.' · '.$mingguanSelesai.' dari '.$barisMingguan->count().' ruangan sudah dibersihkan'" icon="calendar-days" flush>
        @if ($barisMingguan->isEmpty())
            <x-ui.empty icon="calendar-days" title="Belum ada ruangan mingguan" />
        @else
            <div class="grid gap-px bg-slate-100 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($barisMingguan as $r)
                    <div class="flex items-center justify-between gap-3 bg-white px-6 py-3.5">
                        <div class="min-w-0 truncate text-sm font-semibold text-slate-800">{{ $r['area']->nama }}</div>
                        <x-ui.status-badge :cell="$r['minggu']" />
                    </div>
                @endforeach
            </div>
        @endif
    </x-ui.card>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('chartKomposisi'), {
        type: 'doughnut',
        data: {
            labels: ['Selesai', 'Ada temuan', 'Belum', 'Terlewat'],
            datasets: [{ data: @js(array_values($dist)), backgroundColor: ['#10b981', '#f59e0b', '#cbd5e1', '#f43f5e'], borderWidth: 0 }]
        },
        options: { cutout: '68%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } } }
    });
    new Chart(document.getElementById('chartTren'), {
        type: 'bar',
        data: { labels: @js($tren['labels']), datasets: [{ data: @js($tren['data']), backgroundColor: '#239456', borderRadius: 6 }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } } } }
    });
    @if ($hariIni)
    setTimeout(() => location.reload(), 120000); // segarkan otomatis tiap 2 menit
    @endif
</script>
@endpush
