<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\ClassFile;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Question;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\StudentAnswer;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'enrollments' => Enrollment::count(),
            'exams' => Exam::count(),
            'questions' => Question::count(),
            'examResults' => ExamResult::count(),
            'studentAnswers' => StudentAnswer::count(),
            'schedules' => Schedule::count(),
            'attendance' => Attendance::count(),
            'attendanceLogs' => AttendanceLog::count(),
            'assessments' => Assessment::count(),
            'syllabi' => Syllabus::count(),
            'classFiles' => ClassFile::count(),
            'announcements' => Announcement::count(),
        ];

        return view('admin.settings.index', [
            'settings' => $this->allSettings(),
            'stats' => $stats,
            'lockdown' => Setting::isLockdownEnabled(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'academic_year' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:50'],
            'allow_registration' => ['nullable', 'boolean'],
            'allow_student_self_enroll' => ['nullable', 'boolean'],
            'default_passing_score' => ['required', 'integer', 'min:0', 'max:100'],
            'maintenance_mode' => ['nullable', 'boolean'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, 'general');
        }

        return back()->with('success', 'System settings updated successfully.');
    }

    public function toggleLockdown(): RedirectResponse
    {
        $enabled = ! Setting::isLockdownEnabled();
        Setting::set('lockdown_enabled', $enabled, 'security');

        return back()->with(
            'success',
            $enabled
                ? 'EMERGENCY LOCKDOWN ENABLED. All non-admin users will be blocked from the system.'
                : 'Lockdown mode disabled. Users can access the system again.'
        );
    }

    public function purge(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target' => ['required', 'string', 'in:exam_results,student_answers,attendance_logs,enrollments_pending,all'],
            'confirm' => ['required', 'string', 'in:yes'],
        ]);

        $count = 0;

        DB::transaction(function () use ($validated, &$count) {
            switch ($validated['target']) {
                case 'exam_results':
                    $count = ExamResult::count();
                    ExamResult::query()->delete();
                    StudentAnswer::query()->delete();
                    break;

                case 'student_answers':
                    $count = StudentAnswer::count();
                    StudentAnswer::query()->delete();
                    break;

                case 'attendance_logs':
                    $count = AttendanceLog::count();
                    AttendanceLog::query()->delete();
                    break;

                case 'enrollments_pending':
                    $count = Enrollment::where('status', 'pending')->count();
                    Enrollment::where('status', 'pending')->delete();
                    break;

                case 'all':
                    $count = AttendanceLog::count() + StudentAnswer::count() + ExamResult::count();
                    AttendanceLog::query()->delete();
                    StudentAnswer::query()->delete();
                    ExamResult::query()->delete();
                    break;
            }
        });

        return back()->with('success', "Purge complete: {$count} record(s) deleted.");
    }

    private function allSettings(): array
    {
        $settings = Setting::all()->pluck('value', 'key');

        return array_merge([
            'school_name' => config('app.name'),
            'academic_year' => '',
            'semester' => '',
            'allow_registration' => true,
            'allow_student_self_enroll' => true,
            'default_passing_score' => 50,
            'maintenance_mode' => false,
        ], $settings->toArray());
    }
}
