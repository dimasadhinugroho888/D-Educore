<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function index(): View
    {
        $assessments = Assessment::with('subject', 'schedule')
            ->where('instructor_id', auth()->id())
            ->latest()->paginate(15);

        return view('instructor.assessments.index', compact('assessments'));
    }

    public function create(): View
    {
        $schedules = Schedule::with('subject')
            ->where('instructor_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('class_group')->get();

        return view('instructor.assessments.create', compact('schedules'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $schedule = Schedule::findOrFail($request->schedule_id);
        abort_unless($schedule->instructor_id === auth()->id(), 403);

        $data['instructor_id'] = auth()->id();
        $data['subject_id'] = $schedule->subject_id;

        Assessment::create($data);

        return redirect()->route('instructor.assessments.index')->with('success', 'Assessment created successfully.');
    }

    public function edit(Assessment $assessment): View
    {
        abort_unless($assessment->instructor_id === auth()->id(), 403);
        $schedules = Schedule::with('subject')
            ->where('instructor_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('class_group')->get();

        return view('instructor.assessments.edit', compact('assessment', 'schedules'));
    }

    public function update(Request $request, Assessment $assessment): RedirectResponse
    {
        abort_unless($assessment->instructor_id === auth()->id(), 403);
        $data = $this->validateData($request);
        $schedule = Schedule::findOrFail($request->schedule_id);
        abort_unless($schedule->instructor_id === auth()->id(), 403);

        $data['subject_id'] = $schedule->subject_id;
        $assessment->update($data);

        return redirect()->route('instructor.assessments.index')->with('success', 'Assessment updated successfully.');
    }

    public function destroy(Assessment $assessment): RedirectResponse
    {
        abort_unless($assessment->instructor_id === auth()->id(), 403);
        $assessment->delete();

        return redirect()->route('instructor.assessments.index')->with('success', 'Assessment deleted successfully.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'title' => ['required', 'string', 'max:255'],
            'module_number' => ['nullable', 'integer', 'min:1'],
            'category' => ['nullable', 'string', 'max:100'],
            'type' => ['required', 'in:quiz,exam,assignment'],
            'start_time' => ['nullable', 'date'],
            'end_time' => ['nullable', 'date', 'after:start_time'],
            'status' => ['required', 'in:draft,active,inactive'],
        ]);
    }
}
