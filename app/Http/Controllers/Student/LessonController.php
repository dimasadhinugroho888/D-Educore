<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Syllabus;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function index(): View
    {
        $myScheduleIds = auth()->user()->enrollments()
            ->where('status', 'approved')
            ->pluck('schedule_id');

        $lessons = Syllabus::with('subject', 'schedule', 'instructor')
            ->whereIn('schedule_id', $myScheduleIds)
            ->orderBy('content_type')
            ->latest()->paginate(15);

        return view('student.lessons.index', compact('lessons'));
    }

    public function show(Syllabus $lesson): View
    {
        $isEnrolled = Enrollment::where('student_id', auth()->id())
            ->where('schedule_id', $lesson->schedule_id)
            ->where('status', 'approved')
            ->exists();

        abort_unless($isEnrolled, 403, 'You are not enrolled in this class.');

        $lesson->load('subject', 'schedule', 'instructor');

        return view('student.lessons.show', compact('lesson'));
    }
}
