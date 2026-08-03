<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ClassFile;
use App\Models\Enrollment;
use Illuminate\View\View;

class ClassFileController extends Controller
{
    public function index(): View
    {
        $myScheduleIds = auth()->user()->enrollments()
            ->where('status', 'approved')
            ->pluck('schedule_id');

        $files = ClassFile::with('subject', 'schedule', 'instructor')
            ->whereIn('schedule_id', $myScheduleIds)
            ->latest()->paginate(20);

        return view('student.files.index', compact('files'));
    }
}
