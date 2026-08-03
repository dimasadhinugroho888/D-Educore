<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $instructorId = auth()->id();

        $myClasses = Schedule::with(['subject', 'enrollments' => function ($q) {
            $q->where('status', 'approved');
        }])
            ->where('instructor_id', $instructorId)
            ->where('status', 'active')
            ->get();

        $totalStudents = $myClasses->sum(function ($class) {
            return $class->enrollments->count();
        });

        $myExams = Exam::with('subject')->where('instructor_id', $instructorId)->get();
        $activeExams = $myExams->where('status', 'active')->count();
        $totalQuestions = $myExams->sum(function ($exam) {
            return $exam->total_questions;
        });

        $avgPerformance = ExamResult::whereIn('exam_id', $myExams->pluck('id'))->avg('percentage');

        $recentExams = Exam::with('subject')
            ->where('instructor_id', $instructorId)
            ->latest()->take(5)->get();

        $pendingEnrollments = Enrollment::with(['student', 'schedule.subject'])
            ->whereHas('schedule', fn ($q) => $q->where('instructor_id', $instructorId))
            ->where('status', 'pending')->latest()->take(5)->get();

        $todaySchedules = $myClasses->filter(function ($class) {
            return strtolower($class->day_of_week) === strtolower(now()->format('l'));
        });

        return view('instructor.dashboard', compact(
            'myClasses', 'totalStudents', 'myExams', 'activeExams', 'totalQuestions',
            'avgPerformance', 'recentExams', 'pendingEnrollments', 'todaySchedules'
        ));
    }
}
