<?php

use App\Http\Controllers\Admin\{
    AnnouncementController,
    CourseProgramController,
    DashboardController,
    EnrollmentController,
    ReportController,
    ScheduleController,
    SettingController,
    SubjectController,
    UserController,
};
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    // Users
    Route::resource('users', UserController::class)->except('show');
    Route::post('users/import', [UserController::class, 'import'])->name('users.import');
    Route::post('users/import-template', [UserController::class, 'importTemplate'])->name('users.import-template');

    // Reports & export
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // System settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/lockdown', [SettingController::class, 'toggleLockdown'])->name('settings.lockdown');
    Route::post('/settings/purge', [SettingController::class, 'purge'])->name('settings.purge');
});

Route::middleware(['auth', 'role:super_admin,clerk'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboards (admin view for super_admin, clerk view for clerk)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Course programs
    Route::resource('programs', CourseProgramController::class)->except('show');

    // Subjects
    Route::resource('subjects', SubjectController::class)->except('show');

    // Schedules
    Route::resource('schedules', ScheduleController::class)->except('show');

    // Enrollments
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::post('/enrollments/{enrollment}/approve', [EnrollmentController::class, 'approve'])->name('enrollments.approve');
    Route::post('/enrollments/{enrollment}/reject', [EnrollmentController::class, 'reject'])->name('enrollments.reject');
    Route::post('/enrollments/enroll-students', [EnrollmentController::class, 'enrollStudents'])->name('enrollments.enroll-students');

    // Announcements
    Route::resource('announcements', AnnouncementController::class)->except('show');
});
