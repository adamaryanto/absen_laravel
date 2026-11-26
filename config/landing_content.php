<?php

return [
    'highlights' => [
        ['title' => 'Absen dari ponsel', 'description' => 'Karyawan absen memakai GPS, foto dari kamera, dan deteksi perangkat. Hasilnya langsung masuk dashboard HR.', 'icon' => 'camera', 'sort_order' => 1, 'is_active' => true],
        ['title' => 'Payroll dari data yang sama', 'description' => 'Kehadiran, cuti, shift, dan lembur dihitung jadi gaji. HR bisa meninjau dulu sebelum diproses.', 'icon' => 'wallet', 'sort_order' => 2, 'is_active' => true],
        ['title' => 'Workspace per perusahaan', 'description' => 'Tiap pendaftaran membuat tenant terpisah. Data karyawan dan gaji tidak tercampur dengan perusahaan lain.', 'icon' => 'shield', 'sort_order' => 3, 'is_active' => true],
        ['title' => 'Cabang, peran, dan ESS', 'description' => 'Kelola banyak kantor, atur peran beserta hak aksesnya, dan berikan karyawan akses pada data sendiri.', 'icon' => 'users', 'sort_order' => 4, 'is_active' => true],
    ],
    'modules' => [
        ['name' => 'Absensi Online', 'description' => 'Absen lewat ponsel dengan GPS, foto, dan kamera. Data masuk dashboard HR real-time.', 'meta' => 'Inti', 'sort_order' => 1, 'is_active' => true],
        ['name' => 'Payroll Otomatis', 'description' => 'Hitung gaji dari kehadiran, keterlambatan, dan lembur yang sudah disetujui. BPJS dan PPh 21 belum dihitung.', 'meta' => 'Inti', 'sort_order' => 2, 'is_active' => true],
        ['name' => 'Data Karyawan', 'description' => 'Satu data HRIS untuk absensi, cuti, shift, dan payroll tanpa input ulang.', 'meta' => 'HR', 'sort_order' => 3, 'is_active' => true],
        ['name' => 'Cuti dan Izin', 'description' => 'Pengajuan cuti, izin, dan sakit dari aplikasi dengan persetujuan admin HR.', 'meta' => 'HR', 'sort_order' => 4, 'is_active' => true],
        ['name' => 'Shift dan Jam Kerja', 'description' => 'Atur jam kerja, shift malam, dan toleransi keterlambatan. Keterlambatan dan lembur dihitung otomatis.', 'meta' => 'HR', 'sort_order' => 5, 'is_active' => true],
        ['name' => 'Jam Lembur', 'description' => 'Pengajuan dan persetujuan lembur dari aplikasi, langsung dipakai payroll.', 'meta' => 'HR', 'sort_order' => 6, 'is_active' => true],
        ['name' => 'Deteksi Absen Mencurigakan', 'description' => 'Menandai absen dari akurasi GPS, pergerakan, lokasi basi, dan perangkat belum dikenal untuk ditinjau HR.', 'meta' => 'Keamanan', 'sort_order' => 7, 'is_active' => true],
        ['name' => 'Laporan Kehadiran', 'description' => 'Rekap per karyawan, departemen, dan cabang dengan ekspor CSV.', 'meta' => 'Laporan', 'sort_order' => 8, 'is_active' => true],
        ['name' => 'Laporan Aktivitas', 'description' => 'Rencana: laporan aktivitas kerja tim. Belum tersedia.', 'meta' => 'Segera', 'sort_order' => 9, 'is_active' => true],
        ['name' => 'Reimbursement', 'description' => 'Rencana: pencatatan reimbursement perusahaan. Belum tersedia.', 'meta' => 'Segera', 'sort_order' => 10, 'is_active' => true],
        ['name' => 'Kantor Cabang', 'description' => 'Kelola banyak cabang dan lokasi kantor dalam satu dashboard.', 'meta' => 'Multi lokasi', 'sort_order' => 11, 'is_active' => true],
        ['name' => 'Manajemen Jabatan', 'description' => 'Rencana: struktur jabatan dan hierarki organisasi. Belum tersedia.', 'meta' => 'Segera', 'sort_order' => 12, 'is_active' => true],
        ['name' => 'Kalender Libur', 'description' => 'Kelola hari libur nasional dan libur khusus perusahaan.', 'meta' => 'HR', 'sort_order' => 13, 'is_active' => true],
        ['name' => 'Berita dan Pengumuman', 'description' => 'Kirim informasi ke semua karyawan atau hanya cabang tertentu.', 'meta' => 'Komunikasi', 'sort_order' => 14, 'is_active' => true],
        ['name' => 'ESS', 'description' => 'Karyawan melihat profil, slip gaji, dan status cutinya sendiri.', 'meta' => 'Karyawan', 'sort_order' => 15, 'is_active' => true],
    ],
    'steps' => [
        ['phase' => '01', 'title' => 'Daftar perusahaan', 'description' => 'Buat workspace sendiri dengan akun Super Admin dan peran bawaan.', 'sort_order' => 1, 'is_active' => true],
        ['phase' => '02', 'title' => 'Atur lokasi & shift', 'description' => 'Tambah cabang, bagian, jam kerja, dan radius geofence.', 'sort_order' => 2, 'is_active' => true],
        ['phase' => '03', 'title' => 'Tambah karyawan', 'description' => 'Isi data karyawan dan berikan akun login beserta perannya.', 'sort_order' => 3, 'is_active' => true],
        ['phase' => '04', 'title' => 'Mulai absen', 'description' => 'Karyawan absen lewat GPS dan kamera, HR memantau real-time.', 'sort_order' => 4, 'is_active' => true],
        ['phase' => '05', 'title' => 'Hitung & bagikan slip', 'description' => 'Payroll dihitung dari rekap, lalu slip dibuka karyawan lewat ESS.', 'sort_order' => 5, 'is_active' => true],
    ],
    'stats' => [
        ['value' => '15', 'label' => 'Modul dalam satu sistem', 'sort_order' => 1, 'is_active' => true],
        ['value' => '0', 'label' => 'Input ulang antar modul', 'sort_order' => 2, 'is_active' => true],
        ['value' => '1', 'label' => 'Workspace per perusahaan', 'sort_order' => 3, 'is_active' => true],
    ],
    'faqs' => [
        ['question' => 'Apakah perlu mesin fingerprint?', 'answer' => 'Tidak. Karyawan absen lewat ponsel dengan GPS dan foto dari kamera. Data langsung masuk dashboard HR tanpa alat tambahan.', 'sort_order' => 1, 'is_active' => true],
        ['question' => 'Apakah data tiap perusahaan terpisah?', 'answer' => 'Ya. Setiap registrasi membuat workspace baru. Data karyawan dan gaji tidak bisa dilihat oleh tenant lain.', 'sort_order' => 2, 'is_active' => true],
        ['question' => 'Bisakah hak akses diatur per peran?', 'answer' => 'Bisa. Super Admin, Admin HR, Admin Finance, Kepala Cabang, Kepala Departemen, Supervisi, dan Staff punya batasan menu dan data yang berbeda.', 'sort_order' => 3, 'is_active' => true],
        ['question' => 'Bagaimana absen mencurigakan terdeteksi?', 'answer' => 'Sistem memeriksa akurasi GPS, kecepatan, waktu titik lokasi, perpindahan lokasi, dan perangkat yang dipakai. Absen mencurigakan diberi tanda untuk ditinjau admin.', 'sort_order' => 4, 'is_active' => true],
        ['question' => 'Apakah karyawan bisa melihat slip gaji sendiri?', 'answer' => 'Bisa lewat ESS. Karyawan melihat profil, slip gaji, status cuti, dan pengajuan lembur tanpa perlu bertanya ke HR.', 'sort_order' => 5, 'is_active' => true],
    ],
];
