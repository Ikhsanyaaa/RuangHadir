<?php

use App\Http\Controllers\Admin\AttendanceAdminController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EmployeeController as AdminEmployeeController;
use App\Http\Controllers\Admin\LeaveAdminController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScheduleAdminController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Employee\AttendanceController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\HistoryController;
use App\Http\Controllers\Employee\LeaveController;
use App\Http\Controllers\Employee\ProfileController;
use App\Http\Controllers\Employee\ScheduleController as EmployeeScheduleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// ---- Public auth ----
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])->name('password.send');

// ---- Employee PWA ----
Route::middleware(['auth', 'employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', EmployeeDashboardController::class)->name('dashboard');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');
    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    Route::get('/schedule', [EmployeeScheduleController::class, 'index'])->name('schedule');
    Route::get('/leave-requests', [LeaveController::class, 'index'])->name('leave.index');
    Route::post('/leave-requests', [LeaveController::class, 'store'])->name('leave.store');
    Route::get('/leave-requests/{leaveRequest}/attachment', [LeaveController::class, 'attachment'])->name('leave.attachment');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/profile/photo', [ProfileController::class, 'photo'])->name('profile.photo');
    Route::get('/notifications', [ProfileController::class, 'notifications'])->name('notifications');
});

// ---- Admin dashboard ----
// Fine-grained authorization is enforced with `can:` middleware (gates defined
// from App\Support\RolePermissions) plus controller-level authorize() checks.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications');

    Route::middleware('can:manageOrganization')->group(function () {
        Route::resources([
            'departments' => DepartmentController::class,
            'positions' => PositionController::class,
            'shifts' => ShiftController::class,
            'locations' => LocationController::class,
        ]);
    });

    Route::middleware('can:manageEmployees')->group(function () {
        Route::resource('employees', AdminEmployeeController::class);
    });

    Route::middleware('can:manageUsers')->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::middleware('can:manageSchedules')->group(function () {
        Route::get('/schedules', [ScheduleAdminController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [ScheduleAdminController::class, 'store'])->name('schedules.store');
        Route::delete('/schedules/{schedule}', [ScheduleAdminController::class, 'destroy'])->name('schedules.destroy');
    });

    Route::get('/attendance', [AttendanceAdminController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/{attendance}', [AttendanceAdminController::class, 'show'])->name('attendance.show');
    Route::get('/attendance/{attendance}/photo', [AttendanceAdminController::class, 'photo'])->name('attendance.photo');
    Route::middleware('can:correctAttendance')->group(function () {
        Route::put('/attendance/{attendance}/correct', [AttendanceAdminController::class, 'correct'])->name('attendance.correct');
    });

    Route::get('/leave', [LeaveAdminController::class, 'index'])->name('leave.index');
    Route::get('/leave/{leaveRequest}', [LeaveAdminController::class, 'show'])->name('leave.show');
    Route::middleware('can:approveLeave')->group(function () {
        Route::post('/leave/{leaveRequest}/approve', [LeaveAdminController::class, 'approve'])->name('leave.approve');
        Route::post('/leave/{leaveRequest}/reject', [LeaveAdminController::class, 'reject'])->name('leave.reject');
    });
    Route::get('/leave/{leaveRequest}/attachment', [LeaveAdminController::class, 'attachment'])->name('leave.attachment');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    Route::middleware('can:viewAudit')->group(function () {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    });

    Route::middleware('can:manageSettings')->group(function () {
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});