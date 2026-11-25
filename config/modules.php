<?php

/*
 * Modules that are part of the product plan but do not have a backend yet.
 * Each one has a real page that says "Segera hadir" and lists what it will do,
 * so the navigation never points to a dead end.
 */
return [
    'reimbursement' => [
        'title' => 'Reimbursement',
        'category' => 'Keuangan',
        'icon' => 'receipt',
        'summary' => 'Catat pengeluaran dan pengajuan reimbursement karyawan, lalu rekap otomatis untuk keuangan.',
        'capabilities' => [
            'Pengajuan reimbursement dari aplikasi karyawan',
            'Persetujuan berjenjang oleh atasan dan HR',
            'Kategori biaya dan lampiran bukti',
            'Rekap otomatis ke laporan keuangan',
        ],
        'roles' => ['admin_hr', 'owner'],
    ],
    'activity-report' => [
        'title' => 'Laporan Aktivitas',
        'category' => 'Keuangan dan kinerja',
        'icon' => 'activity',
        'summary' => 'Pantau aktivitas kerja karyawan dan tim tanpa menebak dari catatan manual.',
        'capabilities' => [
            'Aktivitas harian per karyawan dan tim',
            'Ringkasan produktivitas per departemen',
            'Filter per cabang dan periode',
            'Ekspor untuk tinjauan manajemen',
        ],
        'roles' => ['admin_hr', 'owner'],
    ],
    'kpi-sales' => [
        'title' => 'KPI dan Sales Monitoring',
        'category' => 'Keuangan dan kinerja',
        'icon' => 'target',
        'summary' => 'Ukur kinerja individu dan penjualan dalam satu dashboard yang terhubung ke HR.',
        'capabilities' => [
            'Indikator kinerja per jabatan',
            'Target dan pencapaian penjualan',
            'Peringkat tim dan tren per periode',
            'Kaitan kinerja dengan insentif payroll',
        ],
        'roles' => ['admin_hr', 'owner'],
    ],
    'positions' => [
        'title' => 'Manajemen Jabatan',
        'category' => 'Manajemen SDM',
        'icon' => 'briefcase',
        'summary' => 'Susun struktur jabatan dan hierarki organisasi yang fleksibel untuk banyak cabang.',
        'capabilities' => [
            'Daftar jabatan dan level',
            'Struktur atasan dan bawahan',
            'Riwayat jabatan karyawan',
            'Dipakai untuk approval bertingkat',
        ],
        'roles' => ['admin_hr', 'owner'],
    ],
    'device-security' => [
        'title' => 'Anti Fake GPS dan Kunci Perangkat',
        'category' => 'Keamanan dan sistem',
        'icon' => 'shield',
        'summary' => 'Cegah titip absen dengan pembatasan perangkat dan deteksi lokasi palsu.',
        'capabilities' => [
            'Satu akun terikat pada satu perangkat',
            'Deteksi aplikasi lokasi palsu',
            'Penandaan absensi mencurigakan untuk ditinjau',
            'Perangkat baru wajib verifikasi admin',
        ],
        'roles' => ['admin_hr', 'owner'],
    ],
];
