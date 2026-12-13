# absen_laravel

Aplikasi SaaS absensi dan payroll berbasis Laravel 12, Livewire 3, dan Tailwind CSS 4.

Setiap registrasi membuat workspace (tenant) terpisah. Data karyawan, absensi, cuti, lembur, shift, dan payroll terisolasi per tenant. Pengguna di dalam tenant mendapat peran dengan hak akses yang bisa diatur, misalnya Super Admin, Admin HR, Admin Finance, Kepala Cabang, Kepala Departemen, Supervisi, dan Staff.

## Fitur utama

- Absensi online dengan GPS, foto dari kamera, dan deteksi lokasi mencurigakan
- Payroll otomatis dari kehadiran, lembur, dan potongan
- HRIS, cuti dan izin, shift, lembur, kalender libur, dan pengumuman
- Manajemen cabang, bagian, jabatan, dan pengguna per tenant
- Employee Self Service: profil, slip gaji, riwayat absensi, pengumuman
- Laporan kehadiran, reimbursement, laporan aktivitas, KPI dan penjualan, jabatan, serta keamanan perangkat

## Menjalankan

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Untuk MySQL, atur `DB_*` di `.env` sebelum menjalankan migrasi.

Akun awal dibuat oleh seeder. Ganti kata sandinya lewat menu **Pengaturan akun** setelah login pertama.

## Pengembangan

```bash
php artisan test
./vendor/bin/pint
npm run dev
```

Arah desain dan aturan UI ada di `DESIGN.md` dan `AGENTS.md`.

## Catatan

File `.env`, database, vendor, dan hasil build tidak disimpan di repository. Jalankan migrasi dan build aset di lingkungan deployment.
