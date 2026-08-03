<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $student = auth()->user();

        $announcements = Announcement::with('postedBy')
            ->latest()
            ->get()
            ->filter(fn ($a) => $a->isVisibleTo($student))
            ->values()
            ->take(30);

        return view('student.announcements.index', compact('announcements'));
    }
}
