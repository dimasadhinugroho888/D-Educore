<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $schedules = Schedule::with('subject')
            ->where('instructor_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('class_group')->get();

        $query = Attendance::with(['schedule.subject', 'logs'])
            ->whereHas('schedule', fn ($q) => $q->where('instructor_id', auth()->id()))
            ->when($request->schedule_id, fn ($q) => $q->where('schedule_id', $request->schedule_id))
            ->when($request->date, fn ($q) => $q->whereDate('date_marked', $request->date));

        $attendance = $query->latest()->paginate(15)->withQueryString();

        return view('instructor.attendance.index', compact('schedules', 'attendance'));
    }

    public function open(Request $request): RedirectResponse
    {
        $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'date_marked' => ['required', 'date'],
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);
        abort_unless($schedule->instructor_id === auth()->id(), 403);

        $attendance = Attendance::create([
            'schedule_id' => $schedule->id,
            'date_marked' => $request->date_marked,
            'attendance_code' => strtoupper(Str::random(6)),
            'status' => 'open',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('instructor.attendance.mark', $attendance)
            ->with('success', 'Attendance opened. Share this code with students: '.$attendance->attendance_code);
    }

    public function mark(Attendance $attendance): View
    {
        abort_unless($attendance->schedule->instructor_id === auth()->id(), 403);

        $students = $attendance->schedule->enrolledStudents()->orderBy('name')->get();
        $logs = $attendance->logs()->with('student')->get()->keyBy('student_id');

        return view('instructor.attendance.mark', compact('attendance', 'students', 'logs'));
    }

    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        abort_unless($attendance->schedule->instructor_id === auth()->id(), 403);

        $statuses = $request->input('statuses', []);

        foreach ($statuses as $studentId => $status) {
            $log = AttendanceLog::firstOrNew([
                'attendance_id' => $attendance->id,
                'student_id' => $studentId,
            ]);

            $log->status = $status;
            $log->time_in = $log->time_in ?? now();
            $log->save();
        }

        // Mark any enrolled student without a log as absent
        $enrolled = $attendance->schedule->enrolledStudents()->pluck('users.id');
        foreach ($enrolled as $studentId) {
            if (! $attendance->logs()->where('student_id', $studentId)->exists()) {
                AttendanceLog::create([
                    'attendance_id' => $attendance->id,
                    'student_id' => $studentId,
                    'status' => 'absent',
                    'time_in' => now(),
                ]);
            }
        }

        return back()->with('success', 'Attendance recorded successfully.');
    }

    public function close(Attendance $attendance): RedirectResponse
    {
        abort_unless($attendance->schedule->instructor_id === auth()->id(), 403);

        $attendance->update(['status' => 'closed']);

        return redirect()->route('instructor.attendance.index')->with('success', 'Attendance session closed.');
    }
}
