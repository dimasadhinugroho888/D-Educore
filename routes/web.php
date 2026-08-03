<?php

use App\Http\Controllers\Admin\{
    AnnouncementController as AdminAnnouncementController,
    CourseProgramController,
    DashboardController as AdminDashboardController,
    EnrollmentController as AdminEnrollmentController,
    ReportController,
    ScheduleController as AdminScheduleController,
    SubjectController as AdminSubjectController,
    UserController,
};
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Instructor\{
    AssessmentController,
    AttendanceController as InstructorAttendanceController,
    ClassFileController,
    ClassListController,
    ExamController,
    LessonController,
    QuestionController,
    DashboardController as InstructorDashboardController,
};
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\{
    AnnouncementController as StudentAnnouncementController,
    AttendanceController as StudentAttendanceController,
    ClassFileController as StudentClassFileController,
    ExamController as StudentExamController,
    LessonController as StudentLessonController,
    ResultController as StudentResultController,
    DashboardController as StudentDashboardController,
};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('home') : view('welcome');
});

Route::get('/home', HomeController::class)
    ->middleware(['auth', 'verified'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/admin.php';
require __DIR__.'/clerk.php';
require __DIR__.'/instructor.php';
require __DIR__.'/student.php';
require __DIR__.'/auth.php';
