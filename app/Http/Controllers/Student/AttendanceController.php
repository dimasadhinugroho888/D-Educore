<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(): View
    {
        $logs = AttendanceLog::with(['attendance.schedule.subject', 'attendance.schedule.instructor'])
            ->where('student_id', auth()->id())
            ->latest()->paginate(15);

        $summary = [
            'present' => AttendanceLog::where('student_id', auth()->id())->where('status', 'present')->count(),
            'late' => AttendanceLog::where('student_id', auth()->id())->where('status', 'late')->count(),
            'absent' => AttendanceLog::where('student_id', auth()->id())->where('status', 'absent')->count(),
            'excused' => AttendanceLog::where('student_id', auth()->id())->where('status', 'excused')->count(),
        ];

        $mySchedules = auth()->user()->enrollments()
            ->with('schedule.subject')
            ->where('status', 'approved')
            ->get();

        $openSessions = Attendance::with('schedule.subject')
            ->where('status', 'open')
            ->whereIn('schedule_id', $mySchedules->pluck('schedule_id'))
            ->latest()->get();

        return view('student.attendance.index', compact('logs', 'summary', 'openSessions'));
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'attendance_id' => ['required', 'exists:attendance,id'],
            'code' => ['required', 'string', 'max:10'],
        ]);

        $attendance = Attendance::with('schedule')->findOrFail($request->attendance_id);

        if ($attendance->status !== 'open') {
            return back()->with('error', 'This attendance session is already closed.');
        }

        if (strtoupper($attendance->attendance_code) !== strtoupper($request->code)) {
            return back()->with('error', 'Invalid attendance code.');
        }

        $isEnrolled = Enrollment::where('student_id', auth()->id())
            ->where('schedule_id', $attendance->schedule_id)
            ->where('status', 'approved')
            ->exists();

        if (! $isEnrolled) {
            return back()->with('error', 'You are not enrolled in this class.');
        }

        $existing = AttendanceLog::where('attendance_id', $attendance->id)
            ->where('student_id', auth()->id())
            ->first();

        if ($existing) {
            return back()->with('info', 'You have already marked your attendance for this session.');
        }

        AttendanceLog::create([
            'attendance_id' => $attendance->id,
            'student_id' => auth()->id(),
            'status' => 'present',
            'time_in' => now(),
        ]);

        return back()->with('success', 'Attendance marked successfully.');
    }
}
