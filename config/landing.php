<?php

use App\Models\Faq;
use App\Models\Highlight;
use App\Models\ProductModule;
use App\Models\Step;

return [

    /*
    |--------------------------------------------------------------------------
    | Akun admin awal
    |--------------------------------------------------------------------------
    | Bisa diisi lewat variabel lingkungan sebelum migrate --seed.
    */
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default palette
    |--------------------------------------------------------------------------
    | Disimpan di tabel settings saat seeder dijalankan. Admin bisa
    | mengubahnya lewat /admin/tampilan.
    */
    'palette' => [
        'color_primary' => ['label' => 'Ungu-biru utama', 'default' => '#4353C7'],
        'color_primary_dark' => ['label' => 'Ungu-biru gelap', 'default' => '#2F3C9E'],
        'color_accent' => ['label' => 'Biru aksen', 'default' => '#4353C7'],
        'color_ink' => ['label' => 'Tinta teks', 'default' => '#17203A'],
        'color_paper' => ['label' => 'Latar lembut', 'default' => '#F4F6FB'],
        'color_line' => ['label' => 'Garis', 'default' => '#E2E6F0'],
        'color_muted' => ['label' => 'Teks sekunder', 'default' => '#5B6478'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Field konten (tabel settings)
    |--------------------------------------------------------------------------
    */
    'groups' => [
        'identitas' => [
            'label' => 'Identitas',
            'hint' => 'Nama produk, perusahaan, dan tautan ke aplikasi absen.',
            'fields' => [
                'brand_name' => ['label' => 'Nama produk', 'type' => 'text', 'default' => 'absenku', 'help' => 'Tampil di header, footer, dan judul tab.'],
                'brand_tagline' => ['label' => 'Tagline produk', 'type' => 'text', 'default' => 'Absensi & Payroll'],
                'company_name' => ['label' => 'Nama perusahaan', 'type' => 'text', 'default' => 'Nama Perusahaan'],
                'app_url' => ['label' => 'URL aplikasi absen', 'type' => 'url', 'default' => 'http://localhost', 'help' => 'Tujuan tombol "Masuk daftar".'],
                'site_title' => ['label' => 'Judul halaman (SEO)', 'type' => 'text', 'default' => 'absenku — Absensi, Jadwal, dan Payroll'],
                'site_description' => ['label' => 'Deskripsi halaman (SEO)', 'type' => 'textarea', 'default' => 'SaaS absensi online dengan GPS, foto, payroll otomatis, HRIS, cuti, shift, dan ESS dalam satu workspace per perusahaan.', 'rows' => 3],
            ],
        ],

        'hero' => [
            'label' => 'Hero',
            'hint' => 'Bagian pertama yang dilihat pengunjung.',
            'fields' => [
                'hero_eyebrow' => ['label' => 'Label kecil di atas judul', 'type' => 'text', 'default' => 'Absensi online dan payroll'],
                'hero_title' => ['label' => 'Judul baris 1', 'type' => 'text', 'default' => 'Absen dari HP.'],
                'hero_title_accent' => ['label' => 'Judul baris 2', 'type' => 'text', 'default' => 'Gaji tetap tepat.', 'help' => 'Baris kedua diberi warna aksen.'],
                'hero_subtitle' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Karyawan absen lewat GPS, foto, dan kamera. Data masuk dashboard HR secara real-time, lalu dipakai untuk menghitung gaji tanpa rekap manual.', 'rows' => 4],
                'hero_cta_label' => ['label' => 'Tombol utama', 'type' => 'text', 'default' => 'Daftar'],
                'hero_cta_url' => ['label' => 'Tautan tombol utama', 'type' => 'url', 'default' => '', 'help' => 'Kosongkan untuk memakai halaman daftar.'],
                'hero_cta2_label' => ['label' => 'Tombol kedua', 'type' => 'text', 'default' => 'Masuk'],
                'hero_cta2_url' => ['label' => 'Tautan tombol kedua', 'type' => 'text', 'default' => '', 'help' => 'Kosongkan untuk memakai halaman masuk.'],
                'hero_note' => ['label' => 'Catatan kecil di bawah tombol', 'type' => 'text', 'default' => 'Untuk HR, atasan, owner, dan karyawan di banyak cabang.'],
            ],
        ],

        'intro' => [
            'label' => 'Latar',
            'hint' => 'Bagian setelah hero. Jelaskan masalah yang diselesaikan.',
            'fields' => [
                'section_intro_enabled' => ['label' => 'Tampilkan bagian ini', 'type' => 'checkbox', 'default' => '1'],
                'intro_eyebrow' => ['label' => 'Label bagian', 'type' => 'text', 'default' => 'Latar'],
                'intro_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Satu data, dipakai semua modul.'],
                'intro_body' => ['label' => 'Paragraf', 'type' => 'textarea', 'default' => 'Setiap pendaftaran membuat workspace perusahaan yang terpisah. Karyawan, absensi, cuti, shift, dan payroll memakai data yang sama, jadi tidak ada input ulang dan tidak ada data yang tercampur antarperusahaan.', 'rows' => 5],
                'intro_points' => ['label' => 'Poin (satu per baris)', 'type' => 'textarea', 'default' => "Workspace per perusahaan dengan data terisolasi.\nPeran dan hak akses bisa disesuaikan tiap tenant.\nSlip gaji dibuka karyawan lewat ESS.", 'rows' => 5],
            ],
        ],

        'benefits' => [
            'label' => 'Keunggulan',
            'hint' => 'Judul bagian. Daftar kartunya dikelola di menu Keunggulan.',
            'fields' => [
                'section_benefits_enabled' => ['label' => 'Tampilkan bagian ini', 'type' => 'checkbox', 'default' => '1'],
                'benefits_eyebrow' => ['label' => 'Label bagian', 'type' => 'text', 'default' => 'Keunggulan'],
                'benefits_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Empat hal yang dipakai setiap hari.'],
                'benefits_note' => ['label' => 'Catatan pendamping', 'type' => 'textarea', 'default' => 'Empat kemampuan utama yang dipakai HR dan karyawan dalam satu workspace.', 'rows' => 3],
            ],
        ],

        'showcase' => [
            'label' => 'Sorotan produk',
            'hint' => 'Bagian gelap dengan tampilan ponsel dan daftar poin.',
            'fields' => [
                'section_showcase_enabled' => ['label' => 'Tampilkan bagian ini', 'type' => 'checkbox', 'default' => '1'],
                'showcase_eyebrow' => ['label' => 'Label bagian', 'type' => 'text', 'default' => 'Realisasi'],
                'showcase_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Dari absen di ponsel sampai slip gaji, tanpa pindah aplikasi.'],
                'showcase_body' => ['label' => 'Paragraf', 'type' => 'textarea', 'default' => 'Karyawan menekan absen dengan GPS dan foto. HR melihat kehadiran langsung di dashboard. Finance memakai rekap yang sama saat menghitung gaji.', 'rows' => 5],
                'showcase_points' => ['label' => 'Poin (satu per baris)', 'type' => 'textarea', 'default' => "Absen masuk dan pulang dengan GPS dan foto kamera.\nAbsen mencurigakan diberi tanda untuk ditinjau HR.\nSlip gaji bisa dibuka karyawan lewat ESS.", 'rows' => 5],
                'showcase_cta_label' => ['label' => 'Label tombol', 'type' => 'text', 'default' => 'Daftar sekarang'],
                'showcase_cta_url' => ['label' => 'Tautan tombol', 'type' => 'url', 'default' => '', 'help' => 'Kosongkan untuk memakai URL aplikasi.'],
            ],
        ],

        'modules' => [
            'label' => 'Modul',
            'hint' => 'Judul bagian. Daftar modul dikelola di menu Modul.',
            'fields' => [
                'section_modules_enabled' => ['label' => 'Tampilkan bagian ini', 'type' => 'checkbox', 'default' => '1'],
                'modules_eyebrow' => ['label' => 'Label bagian', 'type' => 'text', 'default' => 'Modul'],
                'modules_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Absensi, SDM, dan payroll dalam satu workspace.'],
                'modules_note' => ['label' => 'Catatan pendamping', 'type' => 'textarea', 'default' => 'Semua modul memakai data karyawan yang sama. Modul yang masih direncanakan ditandai “Segera”.', 'rows' => 3],
            ],
        ],

        'steps' => [
            'label' => 'Alur',
            'hint' => 'Judul bagian. Langkah-langkahnya dikelola di menu Langkah.',
            'fields' => [
                'section_steps_enabled' => ['label' => 'Tampilkan bagian ini', 'type' => 'checkbox', 'default' => '1'],
                'steps_eyebrow' => ['label' => 'Label bagian', 'type' => 'text', 'default' => 'Alur'],
                'steps_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Lima langkah sampai gaji dihitung.'],
                'steps_note' => ['label' => 'Catatan pendamping', 'type' => 'textarea', 'default' => 'Alur yang sama dipakai setiap tenant dan setiap periode payroll.', 'rows' => 3],
            ],
        ],

        'faq' => [
            'label' => 'FAQ',
            'hint' => 'Judul bagian. Daftar tanya-jawab dikelola di menu FAQ.',
            'fields' => [
                'section_faq_enabled' => ['label' => 'Tampilkan bagian ini', 'type' => 'checkbox', 'default' => '1'],
                'faq_eyebrow' => ['label' => 'Label bagian', 'type' => 'text', 'default' => 'Tanya jawab'],
                'faq_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Pertanyaan yang sering muncul.'],
                'faq_note' => ['label' => 'Catatan pendamping', 'type' => 'textarea', 'default' => 'Belum terjawab? Hubungi admin HR lewat aplikasi.', 'rows' => 3],
            ],
        ],

        'kontak' => [
            'label' => 'Kontak & footer',
            'hint' => 'Informasi kontak yang tampil di footer.',
            'fields' => [
                'contact_email' => ['label' => 'Email kontak (opsional)', 'type' => 'email', 'default' => ''],
                'contact_phone' => ['label' => 'Telepon kontak (opsional)', 'type' => 'text', 'default' => ''],
                'contact_address' => ['label' => 'Alamat (opsional)', 'type' => 'text', 'default' => ''],
                'footer_note' => ['label' => 'Catatan footer', 'type' => 'text', 'default' => 'Salah satu workspace untuk operasional tim Anda.'],
            ],
        ],

        'harga' => [
            'label' => 'Harga',
            'hint' => 'Judul bagian dan isi tiga paket. Daftar fitur ditulis satu per baris.',
            'fields' => [
                'section_pricing_enabled' => ['label' => 'Tampilkan bagian ini', 'type' => 'checkbox', 'default' => '1'],
                'pricing_eyebrow' => ['label' => 'Label bagian', 'type' => 'text', 'default' => 'Harga'],
                'pricing_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Cakupan workspace sesuai kebutuhan'],
                'pricing_subtitle' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Setiap paket menambah cakupan modul dan cabang. Informasi komersial diberikan oleh admin perusahaan.', 'rows' => 2],

                'free_name' => ['label' => 'Nama paket Free', 'type' => 'text', 'default' => 'Dasar'],
                'free_desc' => ['label' => 'Deskripsi Free', 'type' => 'text', 'default' => 'Cocok untuk satu perusahaan kecil yang baru mulai absen digital.'],
                'free_price' => ['label' => 'Harga Free', 'type' => 'text', 'default' => ''],
                'free_features' => ['label' => 'Fitur Free', 'type' => 'textarea', 'default' => "Satu workspace perusahaan\nAbsensi GPS + foto\nCuti, izin, dan lembur\nESS untuk karyawan", 'rows' => 4],
                'free_excluded' => ['label' => 'Tidak termasuk Free', 'type' => 'textarea', 'default' => "Tanpa payroll otomatis\nTanpa multi cabang\nTanpa KPI dan sales", 'rows' => 4],
                'free_cta' => ['label' => 'Tombol Free', 'type' => 'text', 'default' => 'Daftar'],
                'free_url' => ['label' => 'Tautan Free', 'type' => 'url', 'default' => '', 'help' => 'Kosongkan untuk memakai URL aplikasi.'],

                'pro_name' => ['label' => 'Nama paket Pro', 'type' => 'text', 'default' => 'Pro'],
                'pro_badge' => ['label' => 'Label paket Pro', 'type' => 'text', 'default' => ''],
                'pro_desc' => ['label' => 'Deskripsi Pro', 'type' => 'text', 'default' => 'Untuk perusahaan yang butuh payroll, keamanan absen, dan banyak cabang.'],
                'pro_price' => ['label' => 'Harga Pro', 'type' => 'text', 'default' => ''],
                'pro_period' => ['label' => 'Periode harga Pro', 'type' => 'text', 'default' => ''],
                'pro_features' => ['label' => 'Fitur Pro', 'type' => 'textarea', 'default' => "Semua di Free, plus:\nPayroll dari data kehadiran + slip gaji\nMulti cabang dan departemen\nTanda absen mencurigakan untuk ditinjau\nPeran dan hak akses per user\nLaporan kehadiran dengan ekspor CSV", 'rows' => 6],
                'pro_cta' => ['label' => 'Tombol Pro', 'type' => 'text', 'default' => 'Daftar'],
                'pro_url' => ['label' => 'Tautan Pro', 'type' => 'url', 'default' => '', 'help' => 'Kosongkan untuk memakai URL aplikasi.'],

                'enterprise_name' => ['label' => 'Nama paket Enterprise', 'type' => 'text', 'default' => 'Enterprise'],
                'enterprise_desc' => ['label' => 'Deskripsi Enterprise', 'type' => 'text', 'default' => 'Untuk organisasi dengan banyak workspace dan kebutuhan penyesuaian.'],
                'enterprise_price' => ['label' => 'Harga Enterprise', 'type' => 'text', 'default' => ''],
                'enterprise_features' => ['label' => 'Fitur Enterprise', 'type' => 'textarea', 'default' => "Semua di Pro, plus:\nBanyak workspace dalam satu akun\nDukungan dan penyesuaian khusus\nRencana: reimbursement & manajemen jabatan\nRencana: laporan aktivitas, KPI, dan sales", 'rows' => 6],
                'enterprise_cta' => ['label' => 'Tombol Enterprise', 'type' => 'text', 'default' => 'Daftar'],
                'enterprise_url' => ['label' => 'Tautan Enterprise', 'type' => 'url', 'default' => '', 'help' => 'Kosongkan untuk memakai URL aplikasi.'],
            ],
        ],

        'media' => [
            'label' => 'Gambar',
            'hint' => 'Logo dan favicon yang tampil di landing page dan tab browser.',
            'fields' => [
                'brand_mark_path' => ['label' => 'Brand mark', 'type' => 'text', 'default' => 'images/brand-mark.png'],
                'favicon_path' => ['label' => 'Favicon', 'type' => 'text', 'default' => 'images/favicon.png'],
                'logo_path' => ['label' => 'Logo untuk pratinjau', 'type' => 'text', 'default' => 'images/absenku-logo.png'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Koleksi konten berulang
    |--------------------------------------------------------------------------
    */
    'collections' => [
        'keunggulan' => [
            'label' => 'Keunggulan',
            'singular' => 'keunggulan',
            'model' => Highlight::class,
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:120'],
                'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'required|string|max:400', 'rows' => 4],
                'icon' => [
                    'label' => 'Ikon',
                    'type' => 'select',
                    'rules' => 'required|in:camera,pin,shield,users,calendar,clock,wallet,receipt,briefcase,list,chart,activity,megaphone,target',
                    'options' => [
                        'camera' => 'Kamera absensi',
                        'pin' => 'Lokasi / cabang',
                        'shield' => 'Keamanan perangkat',
                        'users' => 'Karyawan',
                        'calendar' => 'Cuti & kalender',
                        'clock' => 'Shift & lembur',
                        'wallet' => 'Payroll',
                        'receipt' => 'Slip gaji',
                        'briefcase' => 'HRIS',
                        'list' => 'Bagian / jabatan',
                        'chart' => 'Laporan',
                        'activity' => 'Aktivitas',
                        'megaphone' => 'Pengumuman',
                        'target' => 'KPI & sales',
                    ],
                ],
                'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:999', 'default' => 0],
                'is_active' => ['label' => 'Tampilkan di halaman', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'default' => 1],
            ],
        ],

        'modul' => [
            'label' => 'Modul',
            'singular' => 'modul',
            'model' => ProductModule::class,
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'Nama modul', 'type' => 'text', 'rules' => 'required|string|max:80'],
                'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'required|string|max:400', 'rows' => 3],
                'meta' => ['label' => 'Label kecil (opsional)', 'type' => 'text', 'rules' => 'nullable|string|max:40', 'help' => 'Contoh: Inti, Opsional, Finance.'],
                'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:999', 'default' => 0],
                'is_active' => ['label' => 'Tampilkan di halaman', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'default' => 1],
            ],
        ],

        'langkah' => [
            'label' => 'Langkah',
            'singular' => 'langkah',
            'model' => Step::class,
            'order' => 'sort_order',
            'fields' => [
                'phase' => ['label' => 'Nomor / fase', 'type' => 'text', 'rules' => 'required|string|max:10', 'help' => 'Contoh: 01'],
                'title' => ['label' => 'Judul langkah', 'type' => 'text', 'rules' => 'required|string|max:120'],
                'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'required|string|max:400', 'rows' => 3],
                'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:999', 'default' => 0],
                'is_active' => ['label' => 'Tampilkan di halaman', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'default' => 1],
            ],
        ],

        'faq' => [
            'label' => 'FAQ',
            'singular' => 'FAQ',
            'model' => Faq::class,
            'order' => 'sort_order',
            'fields' => [
                'question' => ['label' => 'Pertanyaan', 'type' => 'text', 'rules' => 'required|string|max:200'],
                'answer' => ['label' => 'Jawaban', 'type' => 'textarea', 'rules' => 'required|string|max:1200', 'rows' => 4],
                'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:999', 'default' => 0],
                'is_active' => ['label' => 'Tampilkan di halaman', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'default' => 1],
            ],
        ],

    ],

    'icons' => [
        'camera', 'pin', 'shield', 'users', 'calendar', 'clock', 'wallet', 'receipt',
        'briefcase', 'list', 'chart', 'activity', 'megaphone', 'target',
    ],
];
