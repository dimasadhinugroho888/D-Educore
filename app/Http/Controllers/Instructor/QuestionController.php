<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(Exam $exam): View
    {
        $this->authorizeExam($exam);
        $questions = $exam->questions()->paginate(20);

        return view('instructor.questions.index', compact('exam', 'questions'));
    }

    public function create(Exam $exam): View
    {
        $this->authorizeExam($exam);

        return view('instructor.questions.create', compact('exam'));
    }

    public function store(Request $request, Exam $exam): RedirectResponse
    {
        $this->authorizeExam($exam);
        $data = $this->validateData($request);

        $data['order'] = $exam->questions()->count() + 1;

        $exam->questions()->create($data);
        $exam->update(['total_questions' => $exam->questions()->count()]);

        return redirect()->route('instructor.exams.questions.index', $exam)
            ->with('success', 'Question added successfully.');
    }

    public function edit(Exam $exam, Question $question): View
    {
        $this->authorizeExam($exam);

        return view('instructor.questions.edit', compact('exam', 'question'));
    }

    public function update(Request $request, Exam $exam, Question $question): RedirectResponse
    {
        $this->authorizeExam($exam);
        $question->update($this->validateData($request));

        return redirect()->route('instructor.exams.questions.index', $exam)
            ->with('success', 'Question updated successfully.');
    }

    public function destroy(Exam $exam, Question $question): RedirectResponse
    {
        $this->authorizeExam($exam);
        $question->delete();
        $exam->update(['total_questions' => $exam->questions()->count()]);

        return redirect()->route('instructor.exams.questions.index', $exam)
            ->with('success', 'Question deleted successfully.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'question_text' => ['required', 'string'],
            'question_type' => ['required', 'in:mcq,multiple_correct,true_false,essay'],
            'option_a' => ['nullable', 'string'],
            'option_b' => ['nullable', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'option_e' => ['nullable', 'string'],
            'correct_answer' => ['nullable', 'string', 'max:255'],
            'explanation' => ['nullable', 'string'],
            'difficulty_level' => ['required', 'in:easy,medium,hard'],
            'marks' => ['required', 'numeric', 'min:0.5', 'max:100'],
        ]);
    }

    private function authorizeExam(Exam $exam): void
    {
        abort_unless($exam->instructor_id === auth()->id(), 403, 'You do not have access to this exam.');
    }
}
