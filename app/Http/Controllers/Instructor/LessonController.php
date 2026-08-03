<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Syllabus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function index(): View
    {
        $lessons = Syllabus::with('subject', 'schedule')
            ->where('instructor_id', auth()->id())
            ->latest()->paginate(15);

        return view('instructor.lessons.index', compact('lessons'));
    }

    public function create(): View
    {
        $schedules = Schedule::with('subject')
            ->where('instructor_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('class_group')->get();

        return view('instructor.lessons.create', compact('schedules'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'title' => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'in:lesson,exam,syllabus'],
            'duration_minutes' => ['nullable', 'integer', 'min:0', 'max:600'],
            'slides' => ['nullable', 'array'],
            'slides.*.title' => ['required', 'string'],
            'slides.*.content' => ['required', 'string'],
            'file' => ['nullable', 'file', 'max:20480'],
        ]);

        $schedule = Schedule::with('subject')->findOrFail($request->schedule_id);
        abort_unless($schedule->instructor_id === auth()->id(), 403);

        $lesson = new Syllabus($data);
        $lesson->subject_id = $schedule->subject_id;
        $lesson->instructor_id = auth()->id();
        $lesson->schedule_id = $schedule->id;
        $lesson->lesson_data = json_encode($request->slides ?? []);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $lesson->file_path = $file->store('lessons', 'public');
            $lesson->file_name = $file->getClientOriginalName();
        }

        $lesson->save();

        return redirect()->route('instructor.lessons.index')->with('success', 'Lesson uploaded successfully.');
    }

    public function show(Syllabus $lesson): View
    {
        abort_unless($lesson->instructor_id === auth()->id(), 403);

        return view('instructor.lessons.show', compact('lesson'));
    }

    public function edit(Syllabus $lesson): View
    {
        abort_unless($lesson->instructor_id === auth()->id(), 403);
        $schedules = Schedule::with('subject')
            ->where('instructor_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('class_group')->get();

        return view('instructor.lessons.edit', compact('lesson', 'schedules'));
    }

    public function update(Request $request, Syllabus $lesson): RedirectResponse
    {
        abort_unless($lesson->instructor_id === auth()->id(), 403);

        $data = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'title' => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'in:lesson,exam,syllabus'],
            'duration_minutes' => ['nullable', 'integer', 'min:0', 'max:600'],
            'slides' => ['nullable', 'array'],
            'file' => ['nullable', 'file', 'max:20480'],
        ]);

        $schedule = Schedule::with('subject')->findOrFail($request->schedule_id);
        abort_unless($schedule->instructor_id === auth()->id(), 403);

        $lesson->fill($data);
        $lesson->subject_id = $schedule->subject_id;
        $lesson->schedule_id = $schedule->id;
        $lesson->lesson_data = json_encode($request->slides ?? []);

        if ($request->hasFile('file')) {
            if ($lesson->file_path) {
                Storage::disk('public')->delete($lesson->file_path);
            }
            $file = $request->file('file');
            $lesson->file_path = $file->store('lessons', 'public');
            $lesson->file_name = $file->getClientOriginalName();
        }

        $lesson->save();

        return redirect()->route('instructor.lessons.index')->with('success', 'Lesson updated successfully.');
    }

    public function destroy(Syllabus $lesson): RedirectResponse
    {
        abort_unless($lesson->instructor_id === auth()->id(), 403);

        if ($lesson->file_path) {
            Storage::disk('public')->delete($lesson->file_path);
        }

        $lesson->delete();

        return redirect()->route('instructor.lessons.index')->with('success', 'Lesson deleted successfully.');
    }
}
