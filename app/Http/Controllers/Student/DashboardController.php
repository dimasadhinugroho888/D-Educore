<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\AttendanceLog;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamResult;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $student = auth()->user();

        $mySubjects = $student->enrollments()
            ->with('schedule.subject', 'schedule.instructor')
            ->where('status', 'approved')
            ->get();

        $upcomingExams = Exam::with('subject', 'schedule')
            ->where('status', 'active')
            ->whereIn('schedule_id', $mySubjects->pluck('schedule_id'))
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->latest()->take(5)->get();

        $results = ExamResult::with('exam.subject')
            ->where('student_id', $student->id)
            ->latest()->take(5)->get();

        $announcements = Announcement::with('postedBy')
            ->latest()->get()
            ->filter(fn ($a) => $a->isVisibleTo($student))
            ->take(5);

        $attendance = AttendanceLog::where('student_id', $student->id)
            ->where('status', 'present')
            ->count();

        $schedule = $mySubjects->pluck('schedule')->filter(function ($s) {
            return strtolower($s->day_of_week) === strtolower(now()->format('l'));
        });

        $stats = [
            'subjects' => $mySubjects->count(),
            'exams_taken' => $results->count(),
            'attendance_present' => $attendance,
            'avg_percentage' => round((float) ExamResult::where('student_id', $student->id)->avg('percentage'), 1),
        ];

        return view('student.dashboard', compact('mySubjects', 'upcomingExams', 'results', 'announcements', 'schedule', 'stats'));
    }

    public function subjects(): View
    {
        $mySubjects = auth()->user()->enrollments()
            ->with('schedule.subject', 'schedule.instructor', 'schedule.exams')
            ->where('status', 'approved')
            ->get();

        return view('student.subjects', compact('mySubjects'));
    }
}
