<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ActivityReportController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DeviceSecurityController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EssController;
use App\Http\Controllers\GeocodeController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\KpiSalesController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReimbursementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TenantRoleController;
use App\Http\Controllers\TenantUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/daftar', [RegistrationController::class, 'show'])->name('register');
Route::post('/daftar', [RegistrationController::class, 'store'])->name('register.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/{tenant:slug}/dashboard', [DashboardController::class, 'index'])->name('tenant.dashboard');
    Route::get('/geocode/cari', [GeocodeController::class, 'search'])->name('geocode.search');
    Route::get('/perusahaan', [TenantController::class, 'profile'])->name('tenant.profile');
    Route::get('/situs', [SiteSettingController::class, 'index'])->name('site.settings');
    Route::put('/situs', [SiteSettingController::class, 'update'])->name('site.settings.update');
    Route::get('/saya/akun', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/saya/akun', [AccountController::class, 'update'])->name('account.update');
    Route::post('/tenant/pindah', [TenantController::class, 'switch'])->name('tenant.switch');

    // Attendance: every logged-in employee can check in/out.
    Route::get('/absensi/saya', [AttendanceController::class, 'checkInForm'])->name('attendance.checkin');
    Route::post('/absensi/masuk', [AttendanceController::class, 'checkIn'])->name('attendance.checkin.store');
    Route::post('/absensi/pulang', [AttendanceController::class, 'checkOut'])->name('attendance.checkout.store');

    // ESS: karyawan sees only their own data; gates are enforced in EssController.
    Route::get('/saya/profil', [EssController::class, 'profile'])->name('ess.profile');
    Route::get('/saya/absensi', [EssController::class, 'attendance'])->name('ess.attendance');
    Route::get('/saya/slip', [EssController::class, 'slips'])->name('ess.slips');
    Route::get('/saya/slip/{payroll}', [EssController::class, 'slip'])->name('ess.slip');
    Route::get('/saya/pengumuman', [EssController::class, 'announcements'])->name('ess.announcements');

    // Leave + overtime: submit is open to all employees; approve/reject is admin-only.
    Route::resource('cuti', LeaveController::class)->only(['index', 'create', 'store'])->names('leaves')->parameters(['cuti' => 'leave']);
    Route::resource('lembur', OvertimeController::class)->only(['index', 'create', 'store'])->names('overtime')->parameters(['lembur' => 'overtime']);

    Route::resource('reimbursement', ReimbursementController::class)->only(['index', 'create', 'store'])->names('reimbursements');
    Route::resource('aktivitas', ActivityReportController::class)->only(['index', 'create', 'store', 'destroy'])->names('activity-reports')->parameters(['aktivitas' => 'report']);
    Route::resource('kpi', KpiSalesController::class)->only(['index'])->names('kpi-sales');
    Route::post('/kpi/target', [KpiSalesController::class, 'storeTarget'])->name('kpi-sales.target.store');
    Route::post('/kpi/penjualan', [KpiSalesController::class, 'storeSale'])->name('kpi-sales.sale.store');
    Route::delete('/kpi/penjualan/{record}', [KpiSalesController::class, 'destroySale'])->name('kpi-sales.sale.destroy');
    Route::get('/kpi/export', [KpiSalesController::class, 'exportCsv'])->name('kpi-sales.export');

    Route::middleware('role:admin_hr,owner')->group(function () {
        Route::get('/absensi', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/absensi/{attendance}', [AttendanceController::class, 'show'])->name('attendance.show');
        Route::resource('karyawan', EmployeeController::class)->names('employees')->parameters(['karyawan' => 'employee']);
        Route::resource('bagian', DepartmentController::class)->except(['show'])->names('departments')->parameters(['bagian' => 'department']);
        Route::resource('pengguna', TenantUserController::class)->except(['show'])->names('tenant-users')->parameters(['pengguna' => 'user']);
        Route::resource('peran', TenantRoleController::class)->except(['show'])->names('tenant-roles')->parameters(['peran' => 'role']);
        Route::get('/tenant/{tenant}/kelola', [TenantController::class, 'manage'])->name('tenant.manage');
        Route::resource('tenant', TenantController::class)->except(['show'])->names('tenants')->parameters(['tenant' => 'tenant']);
        Route::resource('shift', ShiftController::class)->except(['show'])->names('shifts');
        Route::resource('cabang', BranchController::class)->except(['show'])->names('branches')->parameters(['cabang' => 'branch']);
        Route::resource('pengumuman', AnnouncementController::class)->except(['show'])->names('announcements')->parameters(['pengumuman' => 'announcement']);
        Route::resource('libur', HolidayController::class)->except(['show'])->names('holidays')->parameters(['libur' => 'holiday']);
        Route::post('/cuti/{leave}/setujui', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('/cuti/{leave}/tolak', [LeaveController::class, 'reject'])->name('leaves.reject');
        Route::post('/lembur/{overtime}/setujui', [OvertimeController::class, 'approve'])->name('overtime.approve');
        Route::post('/lembur/{overtime}/tolak', [OvertimeController::class, 'reject'])->name('overtime.reject');
        Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::post('/payroll/hitung', [PayrollController::class, 'generate'])->name('payroll.generate');
        Route::get('/payroll/export', [PayrollController::class, 'exportCsv'])->name('payroll.export');
        Route::get('/payroll/pengaturan', [PayrollController::class, 'settings'])->name('payroll.settings');
        Route::post('/payroll/pengaturan', [PayrollController::class, 'updateSettings'])->name('payroll.settings.update');
        Route::get('/payroll/{payroll}', [PayrollController::class, 'show'])->name('payroll.show');
        Route::post('/payroll/{payroll}/setujui', [PayrollController::class, 'approve'])->name('payroll.approve');
        Route::post('/payroll/{payroll}/bayar', [PayrollController::class, 'markPaid'])->name('payroll.paid');
        Route::get('/laporan/kehadiran', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('/laporan/kehadiran/export', [ReportController::class, 'attendanceCsv'])->name('reports.attendance.export');

        Route::get('/reimbursement/export', [ReimbursementController::class, 'exportCsv'])->name('reimbursements.export');
        Route::post('/reimbursement/{reimbursement}/setujui', [ReimbursementController::class, 'approve'])->name('reimbursements.approve');
        Route::post('/reimbursement/{reimbursement}/tolak', [ReimbursementController::class, 'reject'])->name('reimbursements.reject');
        Route::get('/aktivitas/export', [ActivityReportController::class, 'exportCsv'])->name('activity-reports.export');
        Route::resource('jabatan', PositionController::class)->except(['show'])->names('positions')->parameters(['jabatan' => 'position']);
        Route::get('/keamanan-perangkat', [DeviceSecurityController::class, 'index'])->name('device-security.index');
        Route::post('/keamanan-perangkat/{device}/setujui', [DeviceSecurityController::class, 'approve'])->name('device-security.approve');
        Route::post('/keamanan-perangkat/{device}/tolak', [DeviceSecurityController::class, 'reject'])->name('device-security.reject');
        Route::post('/keamanan-perangkat/{device}/cabut', [DeviceSecurityController::class, 'revoke'])->name('device-security.revoke');
        Route::post('/keamanan-perangkat/tinjau/{attendance}', [DeviceSecurityController::class, 'review'])->name('device-security.review');
    });
});

Route::get('/{tenant:slug}', [TenantController::class, 'enter'])->name('tenant.enter');
