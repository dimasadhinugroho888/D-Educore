<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Enrollment::with(['student', 'schedule.subject', 'schedule.instructor'])
            ->when($request->status && $request->status !== 'all', function ($q) use ($request) {
                return $q->where('status', $request->status);
            })->when($request->search, function ($q) use ($request) {
                return $q->whereHas('student', function ($query) use ($request) {
                    $query->where('name', 'like', "%{$request->search}%")
                        ->orWhere('school_id', 'like', "%{$request->search}%");
                })->orWhereHas('schedule.subject', function ($query) use ($request) {
                    $query->where('subject_title', 'like', "%{$request->search}%")
                        ->orWhere('subject_code', 'like', "%{$request->search}%");
                });
            });

        $enrollments = $query->latest()->paginate(20)->withQueryString();
        $stats = [
            'pending' => Enrollment::where('status', 'pending')->count(),
            'approved' => Enrollment::where('status', 'approved')->count(),
            'rejected' => Enrollment::where('status', 'rejected')->count(),
        ];

        $schedules = Schedule::with('subject', 'instructor')->where('status', 'active')->orderBy('class_group')->get();
        $students = User::where('role', 'student')->where('status', 'active')->orderBy('name')->get();

        return view('admin.enrollments.index', compact('enrollments', 'stats', 'schedules', 'students'));
    }

    public function approve(Enrollment $enrollment): RedirectResponse
    {
        if ($enrollment->status !== 'pending') {
            return back()->with('info', 'This enrollment was already processed.');
        }

        $enrollment->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Enrollment approved for '.$enrollment->student->name.'.');
    }

    public function reject(Request $request, Enrollment $enrollment): RedirectResponse
    {
        if ($enrollment->status !== 'pending') {
            return back()->with('info', 'This enrollment was already processed.');
        }

        $request->validate(['rejection_reason' => ['nullable', 'string', 'max:255']]);

        $enrollment->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Enrollment rejected for '.$enrollment->student->name.'.');
    }

    public function enrollStudents(Request $request): RedirectResponse
    {
        $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['exists:users,id'],
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);
        $added = 0;
        $already = 0;

        foreach ($request->student_ids as $studentId) {
            $exists = Enrollment::where('student_id', $studentId)
                ->where('schedule_id', $schedule->id)
                ->exists();

            if ($exists) {
                $already++;
                continue;
            }

            Enrollment::create([
                'student_id' => $studentId,
                'schedule_id' => $schedule->id,
                'enrolled_by' => auth()->id(),
                'status' => 'approved',
                'enrolled_at' => now(),
                'approved_at' => now(),
            ]);

            $added++;
        }

        return back()->with('success', "Enrolled {$added} student(s) to {$schedule->class_group}".($already ? " ({$already} already enrolled)" : '').'.');
    }
}
