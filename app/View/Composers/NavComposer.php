<?php

namespace App\View\Composers;

use Illuminate\Support\Facades\View;
use Illuminate\View\View as ViewInstance;

class NavComposer
{
    public function compose(ViewInstance $view): void
    {
        $user = auth()->user();

        if (! $user) {
            return;
        }

        $view->with('navGroups', match ($user->role) {
            'super_admin' => $this->adminNav(),
            'clerk' => $this->clerkNav(),
            'instructor' => $this->instructorNav(),
            'student' => $this->studentNav(),
            default => [],
        });
    }

    protected function icon(string $path): string
    {
        return '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="'.$path.'"/></svg>';
    }

    protected function adminNav(): array
    {
        return [
            ['label' => 'Dashboard', 'route' => route('admin.dashboard'), 'active' => 'admin.dashboard', 'icon' => $this->icon('M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6')],
            [
                'label' => 'User Management',
                'icon' => $this->icon('M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'),
                'active' => ['admin.users.*'],
                'children' => [
                    ['label' => 'All Users', 'route' => route('admin.users.index'), 'active' => 'admin.users.index'],
                    ['label' => 'Add User', 'route' => route('admin.users.create'), 'active' => 'admin.users.create'],
                ],
            ],
            [
                'label' => 'Academics',
                'icon' => $this->icon('M4 6h16M4 10h16M4 14h16M4 18h16'),
                'active' => ['admin.programs.*', 'admin.subjects.*', 'admin.schedules.*'],
                'children' => [
                    ['label' => 'Course Programs', 'route' => route('admin.programs.index'), 'active' => 'admin.programs.index'],
                    ['label' => 'Subjects', 'route' => route('admin.subjects.index'), 'active' => 'admin.subjects.index'],
                    ['label' => 'Schedules', 'route' => route('admin.schedules.index'), 'active' => 'admin.schedules.index'],
                ],
            ],
            ['label' => 'Enrollments', 'route' => route('admin.enrollments.index'), 'active' => 'admin.enrollments.*', 'icon' => $this->icon('M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z')],
            ['label' => 'Announcements', 'route' => route('admin.announcements.index'), 'active' => 'admin.announcements.*', 'icon' => $this->icon('M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z')],
            ['label' => 'Reports', 'route' => route('admin.reports.index'), 'active' => 'admin.reports.*', 'icon' => $this->icon('M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z')],
            ['label' => 'System Settings', 'route' => route('admin.settings.index'), 'active' => 'admin.settings.*', 'icon' => $this->icon('M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z')],
        ];
    }

    protected function clerkNav(): array
    {
        return [
            ['label' => 'Dashboard', 'route' => route('admin.dashboard'), 'active' => 'admin.dashboard', 'icon' => $this->icon('M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6')],
            [
                'label' => 'Academics',
                'icon' => $this->icon('M4 6h16M4 10h16M4 14h16M4 18h16'),
                'active' => ['admin.programs.*', 'admin.subjects.*', 'admin.schedules.*'],
                'children' => [
                    ['label' => 'Course Programs', 'route' => route('admin.programs.index'), 'active' => 'admin.programs.index'],
                    ['label' => 'Subjects', 'route' => route('admin.subjects.index'), 'active' => 'admin.subjects.index'],
                    ['label' => 'Schedules', 'route' => route('admin.schedules.index'), 'active' => 'admin.schedules.index'],
                ],
            ],
            ['label' => 'Enrollments', 'route' => route('admin.enrollments.index'), 'active' => 'admin.enrollments.*', 'icon' => $this->icon('M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z')],
            ['label' => 'Announcements', 'route' => route('admin.announcements.index'), 'active' => 'admin.announcements.*', 'icon' => $this->icon('M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z')],
        ];
    }

    protected function instructorNav(): array
    {
        return [
            ['label' => 'Dashboard', 'route' => route('instructor.dashboard'), 'active' => 'instructor.dashboard', 'icon' => $this->icon('M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6')],
            ['label' => 'My Classes', 'route' => route('instructor.classes.index'), 'active' => 'instructor.classes.*', 'icon' => $this->icon('M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10')],
            [
                'label' => 'Exams',
                'icon' => $this->icon('M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'),
                'active' => ['instructor.exams.*'],
                'children' => [
                    ['label' => 'All Exams', 'route' => route('instructor.exams.index'), 'active' => 'instructor.exams.index'],
                    ['label' => 'Create Exam', 'route' => route('instructor.exams.create'), 'active' => 'instructor.exams.create'],
                ],
            ],
            ['label' => 'Lessons', 'route' => route('instructor.lessons.index'), 'active' => 'instructor.lessons.*', 'icon' => $this->icon('M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253')],
            ['label' => 'Attendance', 'route' => route('instructor.attendance.index'), 'active' => 'instructor.attendance.*', 'icon' => $this->icon('M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z')],
            ['label' => 'Assessments', 'route' => route('instructor.assessments.index'), 'active' => 'instructor.assessments.*', 'icon' => $this->icon('M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4')],
            ['label' => 'Class Files', 'route' => route('instructor.class-files.index'), 'active' => 'instructor.class-files.*', 'icon' => $this->icon('M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12')],
        ];
    }

    protected function studentNav(): array
    {
        return [
            ['label' => 'Dashboard', 'route' => route('student.dashboard'), 'active' => 'student.dashboard', 'icon' => $this->icon('M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6')],
            ['label' => 'My Subjects', 'route' => route('student.subjects'), 'active' => 'student.subjects', 'icon' => $this->icon('M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253')],
            ['label' => 'Exams', 'route' => route('student.exams.index'), 'active' => 'student.exams.*', 'icon' => $this->icon('M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2')],
            ['label' => 'My Results', 'route' => route('student.results.index'), 'active' => 'student.results.*', 'icon' => $this->icon('M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z')],
            ['label' => 'Lessons', 'route' => route('student.lessons.index'), 'active' => 'student.lessons.*', 'icon' => $this->icon('M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253')],
            ['label' => 'Attendance', 'route' => route('student.attendance.index'), 'active' => 'student.attendance.*', 'icon' => $this->icon('M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z')],
            ['label' => 'Announcements', 'route' => route('student.announcements.index'), 'active' => 'student.announcements.*', 'icon' => $this->icon('M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z')],
            ['label' => 'Class Files', 'route' => route('student.files.index'), 'active' => 'student.files.*', 'icon' => $this->icon('M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12')],
        ];
    }
}
