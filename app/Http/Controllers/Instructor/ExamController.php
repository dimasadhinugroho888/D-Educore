<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(): View
    {
        $exams = Exam::with('subject', 'schedule')
            ->where('instructor_id', auth()->id())
            ->withCount('questions', 'examResults')
            ->latest()->paginate(15);

        return view('instructor.exams.index', compact('exams'));
    }

    public function create(): View
    {
        $schedules = Schedule::with('subject')
            ->where('instructor_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('class_group')->get();

        return view('instructor.exams.create', compact('schedules'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['instructor_id'] = auth()->id();
        $data['status'] = 'draft';

        $exam = Exam::create($data);

        return redirect()->route('instructor.exams.questions.index', $exam)
            ->with('success', 'Exam created. Now add questions to your exam.');
    }

    public function edit(Exam $exam): View
    {
        $this->authorizeExam($exam);
        $schedules = Schedule::with('subject')
            ->where('instructor_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('class_group')->get();

        return view('instructor.exams.edit', compact('exam', 'schedules'));
    }

    public function update(Request $request, Exam $exam): RedirectResponse
    {
        $this->authorizeExam($exam);
        $exam->update($this->validateData($request));

        return redirect()->route('instructor.exams.index')->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $this->authorizeExam($exam);
        $exam->delete();

        return redirect()->route('instructor.exams.index')->with('success', 'Exam deleted successfully.');
    }

    public function toggle(Exam $exam): RedirectResponse
    {
        $this->authorizeExam($exam);

        $statuses = ['draft' => 'active', 'active' => 'inactive', 'inactive' => 'active', 'archived' => 'draft'];
        $newStatus = $statuses[$exam->status] ?? 'draft';

        if ($newStatus === 'active' && $exam->questions()->count() === 0) {
            return back()->with('error', 'You cannot activate an exam without questions.');
        }

        $exam->update(['status' => $newStatus]);

        return back()->with('success', "Exam status changed to {$newStatus}.");
    }

    public function results(Exam $exam): View
    {
        $this->authorizeExam($exam);

        $results = ExamResult::with('student')
            ->where('exam_id', $exam->id)
            ->orderByDesc('percentage')
            ->paginate(20);

        $stats = [
            'total' => $results->total(),
            'passed' => ExamResult::where('exam_id', $exam->id)->where('status', 'passed')->count(),
            'failed' => ExamResult::where('exam_id', $exam->id)->where('status', 'failed')->count(),
            'avg' => round((float) ExamResult::where('exam_id', $exam->id)->avg('percentage'), 1),
        ];

        return view('instructor.exams.results', compact('exam', 'results', 'stats'));
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'schedule_id' => ['nullable', 'exists:schedules,id'],
            'exam_title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'passing_score' => ['required', 'integer', 'min:0', 'max:100'],
            'allow_retake' => ['boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ]);
    }

    private function authorizeExam(Exam $exam): void
    {
        abort_unless($exam->instructor_id === auth()->id(), 403, 'You do not have access to this exam.');
    }
}
