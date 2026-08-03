<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        if (auth()->user()->isClerk()) {
            return $this->clerk();
        }

        return $this->admin();
    }

    protected function admin(): View
    {
        $stats = [
            'totalUsers' => User::count(),
            'students' => User::where('role', 'student')->count(),
            'instructors' => User::where('role', 'instructor')->count(),
            'pendingEnrollments' => Enrollment::where('status', 'pending')->count(),
            'activeSchedules' => Schedule::where('status', 'active')->count(),
            'activeExams' => Exam::where('status', 'active')->count(),
        ];

        $recentUsers = User::latest()->take(8)->get();
        $recentExams = Exam::with('subject', 'instructor')->latest()->take(8)->get();
        $pendingEnrollments = Enrollment::with(['student', 'schedule.subject', 'schedule.instructor'])
            ->where('status', 'pending')->latest()->take(8)->get();

        $roleCounts = [
            'super_admin' => User::where('role', 'super_admin')->count(),
            'clerk' => User::where('role', 'clerk')->count(),
            'instructor' => User::where('role', 'instructor')->count(),
            'student' => User::where('role', 'student')->count(),
        ];

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentExams', 'pendingEnrollments', 'roleCounts'));
    }

    protected function clerk(): View
    {
        $stats = [
            'students' => User::where('role', 'student')->count(),
            'subjects' => \App\Models\Subject::count(),
            'activeSchedules' => Schedule::where('status', 'active')->count(),
            'pendingEnrollments' => Enrollment::where('status', 'pending')->count(),
            'approvedEnrollments' => Enrollment::where('status', 'approved')->count(),
            'instructors' => User::where('role', 'instructor')->count(),
        ];

        $pendingEnrollments = Enrollment::with(['student', 'schedule.subject', 'schedule.instructor'])
            ->where('status', 'pending')->latest()->take(10)->get();
        $schedules = Schedule::with('subject', 'instructor')->where('status', 'active')->take(8)->get();
        $announcements = Announcement::with('postedBy')->latest()->take(5)->get();

        return view('clerk.dashboard', compact('stats', 'pendingEnrollments', 'schedules', 'announcements'));
    }
}
