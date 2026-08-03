<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\ClassFile;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClassFileController extends Controller
{
    public function index(): View
    {
        $files = ClassFile::with('subject', 'schedule')
            ->where('instructor_id', auth()->id())
            ->latest()->paginate(15);

        return view('instructor.files.index', compact('files'));
    }

    public function create(): View
    {
        $schedules = Schedule::with('subject')
            ->where('instructor_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('class_group')->get();

        return view('instructor.files.create', compact('schedules'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'lesson_title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'max:51200'],
        ]);

        $schedule = Schedule::with('subject')->findOrFail($request->schedule_id);
        abort_unless($schedule->instructor_id === auth()->id(), 403);

        $file = $request->file('file');
        $path = $file->store('class_files', 'public');

        ClassFile::create([
            'subject_id' => $schedule->subject_id,
            'schedule_id' => $schedule->id,
            'instructor_id' => auth()->id(),
            'lesson_title' => $request->lesson_title,
            'description' => $request->description,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'uploaded_at' => now(),
        ]);

        return redirect()->route('instructor.class-files.index')->with('success', 'File uploaded successfully.');
    }

    public function destroy(ClassFile $classFile): RedirectResponse
    {
        abort_unless($classFile->instructor_id === auth()->id(), 403);

        Storage::disk('public')->delete($classFile->file_path);
        $classFile->delete();

        return back()->with('success', 'File deleted successfully.');
    }
}
