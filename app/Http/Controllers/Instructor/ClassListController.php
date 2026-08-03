<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Schedule;
use Illuminate\View\View;

class ClassListController extends Controller
{
    public function index(): View
    {
        $classes = Schedule::with(['subject', 'enrollments' => function ($q) {
            $q->where('status', 'approved');
        }, 'attendance', 'exams'])
            ->where('instructor_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('class_group')
            ->get();

        return view('instructor.classes.index', compact('classes'));
    }

    public function show(Schedule $schedule): View
    {
        $this->authorize('access', $schedule);

        $schedule->load(['subject', 'exams' => fn ($q) => $q->withCount('questions')]);

        return view('instructor.classes.show', compact('schedule'));
    }

    public function roster(Schedule $schedule): View
    {
        $this->authorize('access', $schedule);

        $students = $schedule->enrolledStudents()
            ->orderBy('name')
            ->with('courseProgram')
            ->get();

        return view('instructor.classes.roster', compact('schedule', 'students'));
    }

    private function authorize(string $ability, Schedule $schedule): void
    {
        abort_unless($schedule->instructor_id === auth()->id(), 403, 'You do not have access to this class.');
    }
}
