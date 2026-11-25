<?php

return [
    'items' => [
        'dashboard' => 'Dashboard',
        'attendance_self' => 'Absensi saya',
        'attendance_validate' => 'Kelola absensi',
        'employees.view' => 'Lihat data karyawan',
        'employees.manage' => 'Ubah data karyawan',
        'departments' => 'Bagian dan departemen',
        'tenant_users' => 'Pengguna dan peran',
        'shifts' => 'Shift dan jam kerja',
        'branches' => 'Kantor cabang',
        'holidays' => 'Kalender libur',
        'leaves' => 'Cuti dan izin',
        'leave_approve' => 'Persetujuan cuti',
        'overtime' => 'Lembur',
        'overtime_approve' => 'Persetujuan lembur',
        'payroll' => 'Lihat gaji',
        'upload_gaji' => 'Upload informasi gaji',
        'pengaturan' => 'Pengaturan',
        'reports' => 'Laporan kehadiran',
        'announcements_manage' => 'Kelola pengumuman',
        'announcements_read' => 'Baca pengumuman',
        'ess_profile' => 'Profil saya',
        'ess_slips' => 'Slip gaji saya',
    ],

    'defaults' => [
        'Super Admin' => ['is_admin' => true, 'permissions' => ['*']],

        'Admin HR' => [
            'is_admin' => true,
            'permissions' => ['dashboard', 'attendance_self', 'attendance_validate', 'employees.view', 'employees.manage', 'departments', 'tenant_users', 'shifts', 'branches', 'holidays', 'leaves', 'leave_approve', 'overtime', 'overtime_approve', 'payroll', 'pengaturan', 'reports', 'announcements_manage', 'announcements_read', 'ess_profile', 'ess_slips'],
        ],

        'Admin Finance' => [
            'is_admin' => true,
            'permissions' => ['dashboard', 'employees.view', 'payroll', 'upload_gaji', 'ess_profile', 'ess_slips'],
        ],

        'Kepala Cabang' => [
            'is_admin' => true,
            'permissions' => ['dashboard', 'attendance_self', 'attendance_validate', 'employees.view', 'leaves', 'overtime', 'reports', 'announcements_read', 'ess_profile', 'ess_slips'],
        ],

        'Kepala Departemen' => [
            'is_admin' => true,
            'permissions' => ['dashboard', 'attendance_self', 'attendance_validate', 'employees.view', 'leaves', 'overtime', 'announcements_read', 'ess_profile', 'ess_slips'],
        ],

        'Supervisi' => [
            'is_admin' => true,
            'permissions' => ['dashboard', 'attendance_self', 'attendance_validate', 'employees.view', 'leaves', 'overtime', 'announcements_read', 'ess_profile', 'ess_slips'],
        ],

        'Staff' => [
            'is_admin' => false,
            'permissions' => ['dashboard', 'attendance_self', 'leaves', 'overtime', 'announcements_read', 'ess_profile', 'ess_slips'],
        ],
    ],

    'routes' => [
        'dashboard' => 'dashboard',
        'tenant.dashboard' => 'dashboard',
        'attendance.checkin*' => 'attendance_self',
        'attendance.checkin.store' => 'attendance_self',
        'attendance.checkout.store' => 'attendance_self',
        'attendance.index' => 'attendance_validate',
        'attendance.show' => 'attendance_validate',
        'employees.index' => 'employees.view',
        'employees.show' => 'employees.view',
        'employees.create' => 'employees.manage',
        'employees.edit' => 'employees.manage',
        'employees.store' => 'employees.manage',
        'employees.update' => 'employees.manage',
        'employees.destroy' => 'employees.manage',
        'departments.*' => 'departments',
        'tenant-users.*' => 'tenant_users',
        'tenant.profile' => 'tenant_users',
        'shifts.*' => 'shifts',
        'branches.*' => 'branches',
        'holidays.*' => 'holidays',
        'leaves.*' => 'leaves',
        'overtime.*' => 'overtime',
        'payroll.index' => 'payroll',
        'payroll.show' => 'payroll',
        'payroll.generate' => 'upload_gaji',
        'payroll.settings*' => 'pengaturan',
        'reports.*' => 'reports',
        'announcements.*' => 'announcements_manage',
        'ess.announcements' => 'announcements_read',
        'ess.profile' => 'ess_profile',
        'ess.attendance' => 'attendance_self',
        'ess.slip' => 'ess_slips',
        'ess.slips' => 'ess_slips',
    ],
];
