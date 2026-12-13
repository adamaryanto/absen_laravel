# Panduan Fitur dan Hak Akses Absenku

Dokumen ini menjelaskan apa yang bisa dilakukan aplikasi, siapa yang boleh melakukan apa, dan alur datanya. Sumber kebenarannya ada di `config/permissions.php`, `config/navigation.php`, `routes/web.php`, dan controller di `app/Http/Controllers/`. Kalau ada beda dengan dokumen ini, ikuti kode.

## 1. Model akses

Ada tiga lapis pengecekan. Satu gagal, request ditolak 403.

1. **Role route** (`middleware role:admin_hr,owner`). Yang lolos bukan cuma peran bernama `admin_hr` atau `owner`, tapi semua user dengan `isAdmin()` true, yaitu `is_admin = 1`, `is_platform_admin = 1`, atau `role` persis `admin_hr`/`owner`. Di data nyata, yang dipakai adalah kolom `is_admin`, karena nilai `role` tersimpan sebagai nama tampilan seperti `Admin HR`.
2. **Permission per route** (dicek `ResolveTenant` lewat `config('permissions.routes')`). Satu route dipetakan ke satu permission. `Super Admin` punya `['*']`, jadi lolos semua.
3. **Data scope**. `scope_type` berisi `all`, `branch`, `department`, atau `supervisor`, plus `scope_id`. Dipakai untuk membatasi WHERE pada query karyawan, absensi, laporan, KPI, dan perangkat.

Tambahan untuk akun platform:

- `Developer` bukan peran tenant. Akunnya `tenant_id = null` dan `is_platform_admin = 1`.
- Developer bisa CRUD tenant, ubah konten situs, dan pindah tenant aktif lewat `/tenant/pindah`.
- Saat developer berada di dalam tenant, `hasPermission()` selalu true, jadi dia bertindak seperti Super Admin di tenant itu.

Semua tabel domain punya `tenant_id` dan memakai global scope `App\Models\Concerns\BelongsToTenant`. Satu tenant tidak bisa melihat data tenant lain.

## 2. Peran yang tersedia

| Peran | Level | Keterangan singkat |
|---|---|---|
| Developer | Platform | Mengelola semua tenant dan situs. Tidak terikat tenant. |
| Super Admin | Tenant | Semua permission di tenant (`['*']`). |
| Admin HR | Tenant | Semua permission operasional tenant. |
| Admin Finance | Tenant | Payroll, gaji, reimbursement, KPI, lihat karyawan. |
| Kepala Cabang | Tenant | Absensi, karyawan (lihat), cuti, lembur, reimbursemen, aktivitas, KPI, laporan, keamanan perangkat. |
| Kepala Departemen | Tenant | Sama seperti Kepala Cabang tanpa laporan kehadiran dan keamanan perangkat. |
| Supervisi | Tenant | Sama seperti Kepala Departemen. |
| Staff | Tenant | Self service dan pengajuan pribadi. Tidak ada approval. |

Role dibuat otomatis saat registrasi tenant oleh `App\Support\RoleSeeder::forTenant()`. Peran bisa dibuat, diubah, dan dihapus lewat menu **Peran dan hak akses** di `/peran`, asalkan akun punya permission `tenant_roles`. Peran yang masih dipakai akun tidak bisa dihapus. Perubahan permission berlaku langsung karena dibaca dari `tenant_roles.permissions`.

## 3. Akun yang ada di database lokal

| Email | Peran | Punya data karyawan |
|---|---|---|
| `admin@absenku.id` | Developer | Tidak |
| `adamariyanto06@gmail.com` | Super Admin | Tidak |
| `adamariyanto05@gmail.com` | Admin Finance | Tidak |
| `adamariyanto07@gmail.com` | Staff | Tidak |
| `adamariyanto017@gmail.com` | Staff | Tidak |
| `adamariyanto0117@gmail.com` | Staff | Ya, employee_no `12` |

Password yang diketahui dari seeder: `admin@absenku.id` / `Admin#2026`. Akun lain dibuat lewat registrasi, passwordnya ter-hash dan tidak bisa dibaca.

Kenapa muncul **Akun ini belum terhubung ke data karyawan**: fitur self service selalu mengambil `Auth::user()->employee`, bukan dari permission. Super Admin sekalipun kena 403 kalau tidak punya row `employees` dengan `user_id` yang cocok. Ini berlaku untuk absensi, ESS, cuti, lembur, dan submit di modul baru. Untuk admin, form reimbursement, aktivitas, dan KPI menyediakan dropdown karyawan, jadi tidak harus memakai data dirinya sendiri.

## 4. Daftar fitur dan siapa yang mengelola

Singkatan: **Dev** Developer, **SA** Super Admin, **AHR** Admin HR, **AF** Admin Finance, **KC** Kepala Cabang, **KD** Kepala Departemen, **SV** Supervisi, **ST** Staff. **Semua** berarti Dev, SA, AHR, AF, KC, KD, SV, ST. Tabel mengasumsikan akun sudah punya data karyawan untuk menu self service.

| Fitur | Rute utama | Permission | Bisa lihat | Bisa input/ubah | Bisa approve/kelola lanjutan |
|---|---|---|---|---|---|
| Dashboard | `/dashboard` | `dashboard` | Semua | Tidak ada | Tidak ada |
| Absensi saya | `/absensi/saya` | `attendance_self` | Karyawan bersangkutan | Check-in dan check-out | Tidak ada |
| Riwayat absensi | `/saya/absensi` | `attendance_self` | Karyawan bersangkutan | Tidak ada | Tidak ada |
| Validasi kehadiran | `/absensi` | `attendance_validate` | AHR, KC, KD, SV, SA | Tidak ada | Lihat detail absensi |
| Cuti dan izin | `/cuti` | `leaves` | Semua; admin melihat semua, staff hanya sendiri | Semua yang punya data karyawan | AHR, KC, KD, SV, SA, Dev |
| Lembur | `/lembur` | `overtime` | Semua; admin melihat semua, staff hanya sendiri | Semua yang punya data karyawan | AHR, KC, KD, SV, SA, Dev |
| Data karyawan | `/karyawan` | `employees.view`, `employees.manage` | Lihat: AHR, AF, KC, KD, SV, SA. Ubah: AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Bagian dan departemen | `/bagian` | `departments` | AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Pengguna dan peran | `/pengguna` | `tenant_users` | AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Peran dan hak akses | `/peran` | `tenant_roles` | AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Profil perusahaan | `/perusahaan` | `tenant_users` | AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Shift dan jam kerja | `/shift` | `shifts` | AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Kalender libur | `/libur` | `holidays` | AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Kantor cabang | `/cabang` | `branches` | AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Berita dan pengumuman | `/pengumuman` | `announcements_manage`, `announcements_read` | Kelola: AHR, SA, Dev. Baca: semua | AHR, SA, Dev | AHR, SA, Dev |
| Pengaturan payroll | `/payroll/pengaturan` | `pengaturan` | AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Payroll | `/payroll` | `payroll`, `upload_gaji` | Lihat: AHR, AF, SA, Dev. Slip sendiri: semua karyawan | Hitung: AF, AHR, SA, Dev | Setujui dan tandai bayar: AHR, AF, SA, Dev |
| Laporan kehadiran | `/laporan/kehadiran` | `reports` | AHR, KC, SA, Dev | Tidak ada | Ekspor CSV |
| Slip gaji saya | `/saya/slip` | `ess_slips` | Karyawan bersangkutan | Tidak ada | Tidak ada |
| Profil saya | `/saya/profil` | `ess_profile` | Karyawan bersangkutan | Tidak ada | Tidak ada |
| Reimbursement | `/reimbursement` | `reimbursement`, `reimbursement_approve` | Semua; staff hanya pengajuan sendiri | Semua yang punya data karyawan | Setujui, tolak, ekspor: AHR, AF, KC, KD, SV, SA, Dev |
| Laporan aktivitas | `/aktivitas` | `activity_reports` | Semua; staff hanya laporan sendiri | Semua yang punya data karyawan | Hapus sendiri; admin melihat semua dan ekspor CSV |
| KPI dan sales | `/kpi` | `kpi_sales` | Semua; staff hanya capaian sendiri | Catat penjualan: semua. Atur target: admin | Atur target dan ekspor: AHR, AF, KC, KD, SV, SA, Dev |
| Manajemen jabatan | `/jabatan` | `positions` | AHR, SA, Dev | AHR, SA, Dev | AHR, SA, Dev |
| Keamanan perangkat | `/keamanan-perangkat` | `device_security` | AHR, KC, SA, Dev | Tidak ada | Setujui, tolak, cabut perangkat, tinjau absensi: AHR, KC, SA, Dev |
| Kelola tenant | `/tenant` | platform only | Dev | Dev | Dev |
| Pengaturan situs | `/situs` | platform only | Dev | Dev | Dev |
| Pengaturan akun | `/saya/akun` | semua user login | User bersangkutan | User bersangkutan | Tidak ada |

Catatan penting:

- Menu yang bertanda self service hanya muncul kalau akun punya data karyawan. Karena itu Admin Finance di database lokal hanya melihat 5 menu, bukan 7 seperti di tabel.
- Approval cuti dan lembur sebenarnya masih memakai permission `leaves` dan `overtime`, bukan `leave_approve`/`overtime_approve`. Dua permission itu sudah didefinisikan tetapi belum dipetakan ke route mana pun.
- `Admin Finance` bisa melihat daftar karyawan dan menghitung serta menyetujui gaji, tetapi tidak bisa mengubah data karyawan.

## 5. Menu sidebar per peran

Jumlah di bawah dihitung dengan asumsi akun punya data karyawan, sehingga menu `employee_only` ikut muncul. Akun tanpa data karyawan akan melihat lebih sedikit.

| Peran | Jumlah menu | Menu yang tidak tampil |
|---|---|---|
| Developer | 27 | Tidak ada |
| Super Admin | 25 | Kelola tenant, Pengaturan situs |
| Admin HR | 25 | Kelola tenant, Pengaturan situs |
| Admin Finance | 7 | Absensi, riwayat absensi, cuti, lembur, pengumuman, bagian, pengguna, profil perusahaan, validasi kehadiran, jabatan, libur, cabang, keamanan perangkat, berita, pengaturan payroll, kelola tenant, pengaturan situs |
| Kepala Cabang | 15 | Slip gaji sendiri ikut tampil bila ada karyawan. Tidak ada: bagian, pengguna, profil perusahaan, jabatan, shift, libur, cabang, berita, pengaturan payroll, payroll, platform |
| Kepala Departemen | 13 | Sama seperti Kepala Cabang, plus laporan kehadiran dan keamanan perangkat |
| Supervisi | 13 | Sama seperti Kepala Departemen |
| Staff | 11 | Payroll, data karyawan, bagian, pengguna, profil perusahaan, validasi kehadiran, jabatan, shift, libur, cabang, laporan kehadiran, keamanan perangkat, berita, pengaturan payroll, platform |

## 6. Alur bisnis utama

### Registrasi tenant

`/daftar` membuat tenant baru, slug unik, dan tujuh role bawaan. User pertama mendapat peran Super Admin dan langsung login. Semua data baru mendapat `tenant_id` otomatis lewat trait `BelongsToTenant`.

### Absensi

1. Karyawan buka `/absensi/saya`. Browser mengambil lokasi melalui `navigator.geolocation` dan foto dari kamera. Identitas perangkat berupa UUID disimpan di `localStorage` dengan kunci `absenku-device`.
2. `AttendanceController` dan komponen Livewire memakai `AttendanceService` yang sama, jadi aturannya identik. Check-in ditolak kalau sudah ada absensi tanggal itu. Check-out ditolak kalau belum check-in atau sudah check-out.
3. `GeofenceService` menghitung jarak haversine ke kantor. Radius bawaan cabang 200 meter.
4. `Shift::lateMinutes()` menghitung keterlambatan. Toleransi bawaan 10 menit. Lewat toleransi, status menjadi `telat` dan `late_minutes` diisi.
5. `Shift::overtimeMinutes()` menghitung lembur saat check-out setelah jam pulang.
6. Tanda mencurigakan muncul bila akurasi GPS lebih dari 100 meter, kecepatan lebih dari 3 meter per detik, selisih waktu titik GPS lebih dari 180 detik, perpindahan lebih dari 500 meter dengan kecepatan lebih dari 30 meter per detik, atau perangkat belum terdaftar.
7. Alasan dikumpulkan di `suspicious_reason`, dan flag `suspicious` bernilai true. Halaman keamanan perangkat menampilkan tanda ini untuk ditinjau admin.

Browser tidak bisa mendeteksi aplikasi GPS palsu secara langsung. Sistem hanya melihat gejala yang tercatat, jadi tidak ada klaim deteksi pasti.

### Cuti dan izin

Karyawan mengirim `cuti`, `izin`, atau `sakit` dengan tanggal mulai, tanggal akhir, dan alasan. Admin menyetujui atau menolak. Penolakan wajib mengisi catatan. Saat jenis `cuti` disetujui, `annual_leave_balance` dikurangi `diffInDays(start, end) + 1`. Izin dan sakit tidak memotong kuota. Bawaan kuota tahunan 12 hari.

### Lembur

Karyawan mengirim tanggal, jam mulai, jam selesai, dan alasan. Jam selesai harus setelah jam mulai. Setelah disetujui, menit lembur ikut dihitung di payroll periode yang sama.

### Payroll

Tombol hitung gaji membuat atau memperbarui satu baris `payrolls` per karyawan aktif per periode `Y-m`. Status awal `draft`, lalu `disetujui`, lalu `dibayar`. Angka dikunci setelah disetujui.

Rumusnya:

- `present_days` = jumlah absensi berstatus `hadir` atau `telat`.
- `late_minutes` = total menit telat.
- `overtime_hours` = total menit lembur dari absensi dan pengajuan lembur yang disetujui, dibagi 60, dibulatkan dua desimal.
- Upah lembur per jam = gaji pokok dibagi `overtime_rate_divisor`, bawaan 173.
- Potongan telat = `late_minutes` dikali `late_deduction_per_minute`, bawaan Rp 1.000.
- Tunjangan = transport plus makan.
- `total_pay` = gaji pokok plus tunjangan plus upah lembur dikurangi potongan telat, potongan lain, BPJS, dan PPh 21, dengan batas bawah 0.
- BPJS dan PPh 21 masih ditandai belum dihitung. Nilainya 0 sampai modulnya dibangun.

### Reimbursement

Karyawan mengajukan kategori `transport`, `meal`, `medicine`, `office`, atau `other`, nominal, tanggal, keterangan, dan bukti opsional berupa JPG, PNG, atau PDF maksimal 2 MB. Admin menyetujui atau menolak. Penolakan wajib mengisi alasan. Ekspor CSV hanya mengambil yang berstatus `disetujui`.

### Laporan aktivitas

Karyawan menulis tanggal, judul, keterangan, dan durasi menit opsional. Admin melihat semua, menyaring per karyawan dan rentang tanggal, lalu bisa ekspor CSV. Rentang bawaan tujuh hari terakhir.

### KPI dan penjualan

Admin mengatur target nominal per karyawan per bulan lewat `/kpi/target`. Karyawan atau admin mencatat penjualan lewat `/kpi/penjualan`. Halaman `/kpi` menampilkan target, capaian, dan persentase. Persentase dihitung dari `SUM(amount)` penjualan pada periode itu dibagi target. Baris tanpa target menampilkan teks "Tidak ada target", bukan angka palsu.

### Manajemen jabatan

Admin membuat jabatan dengan nama, level, atasan, dan keterangan. Jabatan dipetakan ke karyawan lewat dropdown **Jabatan dalam struktur** di form karyawan, selain kolom teks **Nama jabatan** yang tetap dipakai sebagai teks bebas. Jabatan yang masih dipakai karyawan atau masih menjadi atasan jabatan lain tidak bisa dihapus.

### Keamanan perangkat

Saat karyawan absen dengan `device_id`, `GeofenceService` membuat atau memperbarui row `trusted_devices`. Perangkat pertama yang dipakai langsung terikat dan berstatus `disetujui`. Perangkat berikutnya berstatus `menunggu` dan memunculkan alasan "Absen dari perangkat yang belum terdaftar". Admin bisa menyetujui, menolak, atau mencabut ikatan. Menyetujui satu perangkat mencabut perangkat lain yang sebelumnya disetujui untuk user itu. Admin juga bisa menandai absensi mencurigakan sebagai ditinjau, lengkap dengan catatan.

## 7. Konstanta yang sering dipakai

| Konstanta | Nilai | Sumber |
|---|---|---|
| Radius geofence cabang | 200 meter | `branches.geofence_radius_m` |
| Toleransi telat | 10 menit | `shifts.grace_late_minutes` |
| Akurasi GPS maksimal | 100 meter | `GeofenceService` |
| Kecepatan saat absen | 3 meter per detik | `GeofenceService` |
| Selisih waktu GPS | 180 detik | `GeofenceService` |
| Perpindahan tidak wajar | 500 meter dan 30 meter per detik | `GeofenceService` |
| Potongan telat | Rp 1.000 per menit | `payroll_settings` |
| Pembagi tarif lembur | 173 | `payroll_settings` |
| Kuota cuti tahunan | 12 hari | `employees.annual_leave_balance` |
| Ukuran foto dan bukti | 2048 KB | Controller absensi dan reimbursement |

Nilai status yang dipakai persis:

- Absensi: `hadir`, `telat`.
- Cuti, lembur, reimbursement: `menunggu`, `disetujui`, `ditolak`.
- Payroll: `draft`, `disetujui`, `dibayar`.
- Perangkat: `menunggu`, `disetujui`, `ditolak`, `dicabut`.
- Karyawan: `aktif`, `nonaktif`.

## 8. Cara mengubah akses

1. Lewat UI: menu **Peran dan hak akses** di `/peran` untuk membuat, mengubah, dan menghapus peran beserta daftar permission-nya. Menu **Pengguna perusahaan** tetap tersedia lewat URL `/pengguna` walau tidak ditampilkan di sidebar. Di sana peran dan scope akun bisa diubah. Admin tidak bisa mengubah akses dirinya sendiri sampai kehilangan hak, dan tidak bisa menghapus akunnya sendiri.
2. Lewat config: tambahkan permission baru di `config/permissions.php` pada `items`, `defaults`, dan `routes`. Role yang sudah ada tidak otomatis berubah, jadi perlu migrasi sync seperti `2026_12_12_010800_sync_module_permissions.php`.
3. Lewat tinker, untuk mengaitkan akun yang sudah ada ke data karyawan:

```bash
php artisan tinker
```

```php
$user = User::where('email', 'adamariyanto06@gmail.com')->firstOrFail();
$user->employee()->create([
    'employee_no' => 'EMP-006',
    'name' => $user->name,
    'branch_id' => 1,
    'department_id' => 1,
    'position' => 'Super Admin',
    'status' => 'aktif',
    'basic_salary' => 0,
]);
```

Ganti `branch_id` dan `department_id` dengan data yang ada di tenant bersangkutan.

Saat menambah karyawan lewat `/karyawan/create`, isi email untuk membuat akun login. Form menyediakan pilihan **Peran** dan **Batasan data**. Peran admin hanya bisa dipilih oleh user yang punya permission `tenant_users`; selain itu yang tampil hanya peran non admin. Kalau peran dikosongkan, sistem memakai Staff. Kalau email dikosongkan, karyawan dibuat tanpa akun. Kata sandi boleh dikosongkan dan akan dibuat otomatis. Halaman ubah karyawan memakai form yang sama, sehingga peran dan batasan data bisa diubah langsung dari sana. Kalau field peran dan batasan data tidak dikirim, nilai lama pada akun tetap dipertahankan.

## 9. Perintah yang dipakai

```bash
php artisan migrate
php artisan test
./vendor/bin/pint
npm run build
php artisan serve
```

Reset total dengan seeder hanya jika ingin menghapus semua data: `php artisan migrate:fresh --seed`. Itu akan mengembalikan database ke satu akun developer dan menghapus tenant yang sudah dibuat.
