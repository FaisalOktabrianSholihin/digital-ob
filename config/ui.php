<?php

/*
|--------------------------------------------------------------------------
| UI Kit: identitas, warna, menu sidebar, dan panel login
|--------------------------------------------------------------------------
*/

return [
    'name'    => 'CLEANCHECK',
    'tagline' => 'Monitoring Kebersihan Kantor',
    'version' => 'v1.0',
    'icon'    => 'sparkles',
    'font'    => 'Plus Jakarta Sans',
    'accent'  => 'green',

    'brand' => [
        50 => '#eef9f1', 100 => '#d6f0de', 200 => '#aee0be', 300 => '#7ccb97', 400 => '#48b06f',
        500 => '#239456', 600 => '#137a45', 700 => '#0d6538', 800 => '#09572b', 900 => '#074b25', 950 => '#06401f',
    ],

    // Field user yang ditampilkan di sidebar/topbar
    'user' => [
        'role' => 'role_label',
        'sub'  => 'jabatan',
        'sub_default' => '',
    ],

    'menu' => [
        ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'dashboard', 'active' => ['dashboard'], 'can' => 'dashboard.lihat'],

        ['type' => 'label', 'label' => 'Operasional'],
        ['label' => 'Scan & Isi Checklist', 'icon' => 'scan-line',   'route' => 'scan.mulai',     'active' => ['scan.*'],    'can' => 'scan.isi'],
        ['label' => 'Tugas Khusus',         'icon' => 'list-todo',      'route' => 'tugas.index',    'active' => ['tugas.*'],   'can' => 'tugas.lihat'],
        ['label' => 'Riwayat Checklist',    'icon' => 'clipboard-list', 'route' => 'riwayat.index', 'active' => ['riwayat.*'], 'can' => 'riwayat.lihat'],

        ['type' => 'label', 'label' => 'Master Data', 'can' => 'master.kelola'],
        ['label' => 'Ruangan & QR',      'icon' => 'qr-code',    'route' => 'master.area.index', 'active' => ['master.area.*'], 'can' => 'master.kelola'],
        ['label' => 'Tambah Ruangan',    'icon' => 'circle-plus', 'route' => 'master.area.index', 'params' => ['tambah' => 1], 'active' => [], 'can' => 'master.kelola'],
        ['label' => 'Form Checklist',    'icon' => 'list-checks', 'route' => 'master.form.index', 'active' => ['master.form.*'], 'can' => 'master.kelola'],
        ['label' => 'Pengguna & Petugas', 'icon' => 'users',      'route' => 'master.user.index', 'active' => ['master.user.*'], 'can' => 'master.kelola'],
    ],

    'hero' => [
        'title' => 'Scan, centang,<br>kantor bersih terpantau.',
        'text'  => 'Petugas cukup scan QR di setiap ruangan lalu mencentang checklist. Pimpinan memantau kemajuan pekerjaan secara langsung dari dashboard.',
        'chips' => [
            ['icon' => 'qr-code',          'label' => 'Scan QR',   'color' => 'text-teal-300',    'pos' => 'left:-120px;top:46px'],
            ['icon' => 'list-checks',      'label' => 'Checklist', 'color' => 'text-amber-300',   'pos' => 'right:-110px;top:92px'],
            ['icon' => 'layout-dashboard', 'label' => 'Dashboard', 'color' => 'text-lime-300',    'pos' => 'left:-90px;bottom:96px'],
            ['icon' => 'sparkles',         'label' => 'Bersih',    'color' => 'text-emerald-300', 'pos' => 'right:-96px;bottom:20px'],
        ],
        'stamp' => 'TERCEKLIS',
    ],
];
