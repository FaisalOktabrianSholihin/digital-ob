# CLEANCHECK — Digitalisasi Cleaning Service (paket perubahan)

Paket ini hanya berisi **file yang baru / berubah** terhadap `template.zip`. Struktur foldernya sama dengan project Laravel,
jadi cukup disalin ke project Anda dan **timpa** bila diminta.

## Cara pasang

1. Salin semua isi paket ini ke root project (gabungkan folder, timpa file yang sama).
2. Edit `.env` (file ini sengaja tidak ditimpa agar `APP_KEY` Anda aman):
   ```
   APP_NAME=CLEANCHECK
   APP_URL=https://domain-anda.co.id     # PENTING: alamat ini yang tertanam di QR
   APP_LOCALE=id
   ```
3. Jalankan:
   ```
   php artisan migrate
   php artisan db:seed
   php artisan serve
   ```
4. Buka `/login`.

## Akun awal (password semuanya `password` — WAJIB diganti)

| Peran | Username |
|---|---|
| Admin | `admin` |
| Pimpinan (Kabul Santoso) | `kabul` |
| Petugas | `sahid`, `ali`, `eko` |

## Alur

1. **Admin** → *Ruangan & QR*: cek daftar ruangan, lalu **Cetak Semua QR** dan tempel di tiap ruangan.
2. **Petugas** scan QR (kamera HP biasa, atau menu *Scan & Isi Checklist*) → login sekali → form sesuai ruangan terbuka →
   pilih ✓ Sesuai / ✗ Tidak sesuai per item (✗ wajib keterangan) → Simpan.
3. **Pimpinan** → *Dashboard*: progres hari ini, status per ruangan (pagi/siang), temuan, aktivitas petugas, tren 7 hari.

## Aturan yang dipakai

- Ruangan **harian**: dua laporan per hari (Pagi & Siang). Ruangan **mingguan**: satu laporan per minggu.
- Tanggal laporan diambil dari server (tidak bisa dimundurkan). Laporan yang sama bisa diperbarui di hari/minggu yang sama.
- Dashboard menandai **Terlewat** bila pagi belum diisi lewat 12.00, siang lewat 17.00 (ubah di `DashboardController`).
- Token QR acak per ruangan. Tombol *Ganti token* membuat QR lama tidak berlaku.

## Daftar file

Baru: `app/Http/Controllers/*`, `app/Http/Middleware/RoleMiddleware.php`, `app/Models/{Area,FormTemplate,FormItem,Submission,SubmissionItem}.php`,
3 migrasi, `ChecklistSeeder.php`, view `auth/login`, `dashboard/*`, `scan/*`, `riwayat/*`, `master/*`, `components/ui/status-badge`.

Diubah: `bootstrap/app.php`, `config/app.php` (timezone Asia/Jakarta), `config/ui.php`, `routes/web.php`,
`app/Models/User.php`, `database/seeders/DatabaseSeeder.php`.
