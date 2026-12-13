<?php

/*
 * Sidebar structure for the whole app.
 * Product modules are grouped by the job they serve so the rail stays scannable.
 * Every item points to a real route.
 */
return [
    'groups' => [
        [
            'label' => 'Menu utama',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home', 'match' => 'dashboard', 'permission' => 'dashboard'],
                ['label' => 'Absensi saya', 'route' => 'attendance.checkin', 'icon' => 'clock', 'match' => 'attendance.checkin', 'employee_only' => true, 'permission' => 'attendance_self'],
                ['label' => 'Riwayat absensi', 'route' => 'ess.attendance', 'icon' => 'list', 'match' => 'ess.attendance', 'employee_only' => true, 'permission' => 'attendance_self'],
                ['label' => 'Cuti dan izin', 'route' => 'leaves.index', 'icon' => 'calendar', 'match' => 'leaves.*', 'permission' => 'leaves'],
                ['label' => 'Lembur', 'route' => 'overtime.index', 'icon' => 'timer', 'match' => 'overtime.*', 'permission' => 'overtime'],
                ['label' => 'Pengumuman', 'route' => 'ess.announcements', 'icon' => 'megaphone', 'match' => 'ess.announcements', 'permission' => 'announcements_read'],
                ['label' => 'Profil saya', 'route' => 'ess.profile', 'icon' => 'user', 'match' => 'ess.profile', 'employee_only' => true, 'permission' => 'ess_profile'],
            ],
        ],
        [
            'label' => 'Keuangan dan kinerja',
            'items' => [
                ['label' => 'Payroll', 'route' => 'payroll.index', 'icon' => 'wallet', 'match' => 'payroll.index|payroll.show|payroll.generate', 'roles' => ['admin_hr', 'owner'], 'permission' => 'payroll'],
                ['label' => 'Slip gaji saya', 'route' => 'ess.slips', 'icon' => 'file', 'match' => 'ess.slips|ess.slip', 'employee_only' => true, 'permission' => 'ess_slips'],
                ['label' => 'Reimbursement', 'route' => 'reimbursements.index', 'icon' => 'receipt', 'match' => 'reimbursements.*', 'permission' => 'reimbursement'],
                ['label' => 'Laporan kehadiran', 'route' => 'reports.attendance', 'icon' => 'chart', 'match' => 'reports.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'reports'],
                ['label' => 'Laporan aktivitas', 'route' => 'activity-reports.index', 'icon' => 'activity', 'match' => 'activity-reports.*', 'permission' => 'activity_reports'],
                ['label' => 'KPI dan sales', 'route' => 'kpi-sales.index', 'icon' => 'target', 'match' => 'kpi-sales.*', 'permission' => 'kpi_sales'],
            ],
        ],
        [
            'label' => 'Manajemen SDM',
            'items' => [
                ['label' => 'Data karyawan', 'route' => 'employees.index', 'icon' => 'users', 'match' => 'employees.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'employees.view'],
                ['label' => 'Bagian dan departemen', 'route' => 'departments.index', 'icon' => 'list', 'match' => 'departments.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'departments'],
                // ['label' => 'Pengguna perusahaan', 'route' => 'tenant-users.index', 'icon' => 'users', 'match' => 'tenant-users.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'tenant_users'],
                ['label' => 'Peran dan hak akses', 'route' => 'tenant-roles.index', 'icon' => 'shield', 'match' => 'tenant-roles.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'tenant_roles'],
                ['label' => 'Profil perusahaan', 'route' => 'tenant.profile', 'icon' => 'briefcase', 'match' => 'tenant.profile', 'roles' => ['admin_hr', 'owner'], 'permission' => 'tenant_users'],
                ['label' => 'Validasi kehadiran', 'route' => 'attendance.index', 'icon' => 'check', 'match' => 'attendance.index|attendance.show', 'roles' => ['admin_hr', 'owner'], 'permission' => 'attendance_validate'],
                ['label' => 'Manajemen jabatan', 'route' => 'positions.index', 'icon' => 'briefcase', 'match' => 'positions.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'positions'],
                ['label' => 'Shift dan jam kerja', 'route' => 'shifts.index', 'icon' => 'refresh', 'match' => 'shifts.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'shifts'],
                ['label' => 'Kalender libur', 'route' => 'holidays.index', 'icon' => 'calendar', 'match' => 'holidays.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'holidays'],
                ['label' => 'Kantor cabang', 'route' => 'branches.index', 'icon' => 'pin', 'match' => 'branches.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'branches'],
            ],
        ],
        [
            'label' => 'Platform',
            'items' => [
                ['label' => 'Kelola tenant', 'route' => 'tenants.index', 'icon' => 'briefcase', 'match' => 'tenants.*', 'platform_only' => true],
                ['label' => 'Pengaturan situs', 'route' => 'site.settings', 'icon' => 'settings', 'match' => 'site.settings*', 'platform_only' => true],
            ],
        ],
        [
            'label' => 'Keamanan dan sistem',
            'items' => [
                ['label' => 'Keamanan perangkat', 'route' => 'device-security.index', 'icon' => 'shield', 'match' => 'device-security.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'device_security'],
                ['label' => 'Berita dan pengumuman', 'route' => 'announcements.index', 'icon' => 'megaphone', 'match' => 'announcements.*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'announcements_manage'],
                ['label' => 'Pengaturan payroll', 'route' => 'payroll.settings', 'icon' => 'settings', 'match' => 'payroll.settings*', 'roles' => ['admin_hr', 'owner'], 'permission' => 'pengaturan'],
            ],
        ],
    ],
];
