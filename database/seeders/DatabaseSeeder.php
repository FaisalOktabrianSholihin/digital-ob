<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password awal 'password' untuk semua akun -> WAJIB diganti lewat menu Pengguna.
        $akun = [
            ['Administrator',    'admin',  'admin',    'Admin Sistem',   'admin@cleancheck.local'],
            ['Kabul Santoso',    'kabul',  'pimpinan', 'Ka. Dept. Umum', 'kabul@cleancheck.local'],
            ['M Sahid',          'sahid',  'petugas',  'Staf OB',        'sahid@cleancheck.local'],
            ['M Ali',            'ali',    'petugas',  'Staf OB',        'ali@cleancheck.local'],
            ['Eko Agus Cahyono', 'eko',    'petugas',  'Staf OB',        'eko@cleancheck.local'],
        ];

        foreach ($akun as [$nama, $username, $role, $jabatan, $email]) {
            User::firstOrCreate(['username' => $username], [
                'name' => $nama,
                'email' => $email,
                'password' => 'password',
                'role' => $role,
                'jabatan' => $jabatan,
                'aktif' => true,
            ]);
        }

        $this->call(ChecklistSeeder::class);
    }
}
