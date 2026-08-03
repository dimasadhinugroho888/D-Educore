<?php

use App\Http\Controllers\Instructor\{
    AssessmentController,
    AttendanceController,
    ClassFileController,
    ClassListController,
    DashboardController,
    ExamController,
    LessonController,
    QuestionController,
};
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // My classes
    Route::get('/classes', [ClassListController::class, 'index'])->name('classes.index');
    Route::get('/classes/{schedule}', [ClassListController::class, 'show'])->name('classes.show');
    Route::get('/classes/{schedule}/roster', [ClassListController::class, 'roster'])->name('classes.roster');

    // Exams
    Route::resource('exams', ExamController::class)->except('show');
    Route::get('exams/{exam}/results', [ExamController::class, 'results'])->name('exams.results');
    Route::post('exams/{exam}/toggle', [ExamController::class, 'toggle'])->name('exams.toggle');

    // Questions
    Route::get('exams/{exam}/questions', [QuestionController::class, 'index'])->name('exams.questions.index');
    Route::get('exams/{exam}/questions/create', [QuestionController::class, 'create'])->name('exams.questions.create');
    Route::post('exams/{exam}/questions', [QuestionController::class, 'store'])->name('exams.questions.store');
    Route::get('exams/{exam}/questions/{question}/edit', [QuestionController::class, 'edit'])->name('exams.questions.edit');
    Route::put('exams/{exam}/questions/{question}', [QuestionController::class, 'update'])->name('exams.questions.update');
    Route::delete('exams/{exam}/questions/{question}', [QuestionController::class, 'destroy'])->name('exams.questions.destroy');

    // Lessons
    Route::resource('lessons', LessonController::class)->except('show');
    Route::get('lessons/{lesson}/view', [LessonController::class, 'show'])->name('lessons.show');

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/open', [AttendanceController::class, 'open'])->name('attendance.open');
    Route::get('/attendance/{attendance}/mark', [AttendanceController::class, 'mark'])->name('attendance.mark');
    Route::post('/attendance/{attendance}/update', [AttendanceController::class, 'update'])->name('attendance.update');
    Route::post('/attendance/{attendance}/close', [AttendanceController::class, 'close'])->name('attendance.close');

    // Assessments
    Route::resource('assessments', AssessmentController::class)->except('show');

    // Class files
    Route::resource('class-files', ClassFileController::class)->except('show');
});
