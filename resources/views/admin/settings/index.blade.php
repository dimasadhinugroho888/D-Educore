@extends('layouts.app')

@section('title', 'System Settings')
@section('header', 'System Settings')

@section('content')
    <div class="space-y-6">
        <!-- Lockdown banner -->
        @if ($lockdown)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-rose-300 bg-rose-50 p-4 dark:border-rose-800 dark:bg-rose-950">
                <div>
                    <p class="font-semibold text-rose-700 dark:text-rose-300">Emergency lockdown is currently ENABLED</p>
                    <p class="text-sm text-rose-600 dark:text-rose-400">All non-admin users are blocked from accessing the system.</p>
                </div>
                <form method="POST" action="{{ route('admin.settings.lockdown') }}">
                    @csrf
                    <button class="btn-danger">Disable Lockdown</button>
                </form>
            </div>
        @endif

        <!-- General settings -->
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">General Settings</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">School Name</label>
                            <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name']) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Default Passing Score (%)</label>
                            <input type="number" name="default_passing_score" min="0" max="100" value="{{ old('default_passing_score', $settings['default_passing_score']) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Academic Year</label>
                            <input type="text" name="academic_year" value="{{ old('academic_year', $settings['academic_year']) }}" class="form-input" placeholder="e.g. 2025-2026">
                        </div>
                        <div>
                            <label class="form-label">Semester</label>
                            <input type="text" name="semester" value="{{ old('semester', $settings['semester']) }}" class="form-input" placeholder="e.g. 1st Semester">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="allow_registration" value="1" {{ $settings['allow_registration'] ? 'checked' : '' }} class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                            Allow public registration
                        </label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="allow_student_self_enroll" value="1" {{ $settings['allow_student_self_enroll'] ? 'checked' : '' }} class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                            Allow students to enroll themselves
                        </label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="maintenance_mode" value="1" {{ $settings['maintenance_mode'] ? 'checked' : '' }} class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                            Maintenance mode (temporarily block access)
                        </label>
                    </div>

                    <div class="flex justify-end">
                        <button class="btn-primary">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Emergency lockdown -->
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Emergency Lockdown</h3></div>
            <div class="card-body">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-300">Immediately block all non-admin users from accessing the system. Useful during incidents, emergencies, or exam integrity breaches.</p>
                        <p class="mt-1 text-xs text-slate-500">Only <span class="font-semibold">super_admin</span> accounts can access the system while lockdown is enabled.</p>
                    </div>
                    @if (! $lockdown)
                        <form method="POST" action="{{ route('admin.settings.lockdown') }}" onsubmit="return confirm('Are you sure? This will block ALL non-admin users immediately.')">
                            @csrf
                            <button class="btn-danger">Enable Lockdown</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Purge tools -->
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">System Purge Tools</h3></div>
            <div class="card-body">
                <div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ([
                        'users' => 'Users',
                        'enrollments' => 'Enrollments',
                        'exams' => 'Exams',
                        'questions' => 'Questions',
                        'examResults' => 'Exam Results',
                        'studentAnswers' => 'Student Answers',
                        'schedules' => 'Schedules',
                        'attendance' => 'Attendance Sessions',
                        'attendanceLogs' => 'Attendance Logs',
                        'assessments' => 'Assessments',
                        'syllabi' => 'Syllabi / Lessons',
                        'classFiles' => 'Class Files',
                        'announcements' => 'Announcements',
                    ] as $key => $label)
                        <div class="rounded-lg border border-slate-200 p-3 text-center dark:border-slate-700">
                            <p class="text-xl font-bold">{{ $stats[$key] }}</p>
                            <p class="text-xs text-slate-500">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('admin.settings.purge') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end" onsubmit="return confirm('WARNING: This will permanently delete records. Type YES to confirm.')">
                    @csrf
                    <div class="w-full sm:w-64">
                        <label class="form-label">Data to purge *</label>
                        <select name="target" class="form-input" required>
                            <option value="">Select...</option>
                            <option value="exam_results">Exam results + student answers ({{ $stats['examResults'] }} records)</option>
                            <option value="student_answers">Student answers only ({{ $stats['studentAnswers'] }} records)</option>
                            <option value="attendance_logs">Attendance logs ({{ $stats['attendanceLogs'] }} records)</option>
                            <option value="enrollments_pending">Pending enrollments ({{ $stats['enrollments'] }} total)</option>
                            <option value="all">All examination & attendance data</option>
                        </select>
                    </div>
                    <div class="w-full sm:w-48">
                        <label class="form-label">Type YES *</label>
                        <input type="text" name="confirm" class="form-input font-mono" required>
                    </div>
                    <button class="btn-danger">Purge</button>
                </form>
                <p class="mt-2 text-xs text-slate-500">Purge actions are permanent and cannot be undone. Always back up your database first.</p>
            </div>
        </div>
    </div>
@endsection
