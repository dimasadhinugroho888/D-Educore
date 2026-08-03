<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Question;
use App\Models\StudentAnswer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(): View
    {
        $student = auth()->user();
        $myScheduleIds = $student->enrollments()
            ->where('status', 'approved')
            ->pluck('schedule_id');

        $exams = Exam::with(['subject', 'schedule', 'examResults' => function ($q) use ($student) {
            $q->where('student_id', $student->id);
        }])
            ->whereIn('schedule_id', $myScheduleIds)
            ->orderBy('status')
            ->latest()->paginate(15);

        return view('student.exams.index', compact('exams'));
    }

    public function take(Exam $exam): View
    {
        $student = auth()->user();

        $isEnrolled = Enrollment::where('student_id', $student->id)
            ->where('schedule_id', $exam->schedule_id)
            ->where('status', 'approved')
            ->exists();

        abort_unless($isEnrolled, 403, 'You are not enrolled in the class for this exam.');
        abort_unless($exam->isAvailable(), 403, 'This exam is not currently available.');

        $existing = ExamResult::where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->first();

        if ($existing && ! $exam->allow_retake) {
            return redirect()->route('student.results.show', $existing)
                ->with('info', 'You have already taken this exam and retakes are not allowed.');
        }

        if ($existing && $exam->allow_retake && $existing->status === 'passed') {
            return redirect()->route('student.results.show', $existing)
                ->with('info', 'You already passed this exam.');
        }

        $questions = $exam->questions()->get();

        return view('student.exams.take', compact('exam', 'questions'));
    }

    public function submit(Request $request, Exam $exam): RedirectResponse
    {
        $student = auth()->user();

        $isEnrolled = Enrollment::where('student_id', $student->id)
            ->where('schedule_id', $exam->schedule_id)
            ->where('status', 'approved')
            ->exists();

        abort_unless($isEnrolled, 403);
        abort_unless($exam->isAvailable(), 403);

        $existing = ExamResult::where('student_id', $student->id)->where('exam_id', $exam->id)->first();
        if ($existing && ! $exam->allow_retake) {
            return redirect()->route('student.exams.index')->with('info', 'You have already taken this exam.');
        }

        $questions = $exam->questions()->get();
        $answers = $request->input('answers', []);

        $exam->studentAnswers()->where('student_id', $student->id)->delete();

        $totalMarks = 0;
        $earnedMarks = 0;
        $correctCount = 0;
        $answeredCount = 0;

        foreach ($questions as $question) {
            $totalMarks += (float) $question->marks;
            $selected = $answers[$question->id] ?? null;

            if (is_array($selected)) {
                $selected = implode(',', array_map('strtoupper', $selected));
            }

            if ($selected === null || $selected === '') {
                StudentAnswer::create([
                    'student_id' => $student->id,
                    'exam_id' => $exam->id,
                    'question_id' => $question->id,
                    'selected_option' => null,
                    'is_correct' => false,
                    'marks_earned' => 0,
                    'answered_at' => now(),
                ]);
                continue;
            }

            $answeredCount++;

            if ($question->isEssay()) {
                StudentAnswer::create([
                    'student_id' => $student->id,
                    'exam_id' => $exam->id,
                    'question_id' => $question->id,
                    'selected_option' => $selected,
                    'is_correct' => false,
                    'marks_earned' => 0,
                    'answered_at' => now(),
                ]);
                continue;
            }

            $isCorrect = $this->checkAnswer($question, $selected);

            $answer = StudentAnswer::create([
                'student_id' => $student->id,
                'exam_id' => $exam->id,
                'question_id' => $question->id,
                'selected_option' => $selected,
                'is_correct' => $isCorrect,
                'marks_earned' => $isCorrect ? (float) $question->marks : 0,
                'answered_at' => now(),
            ]);

            if ($isCorrect) {
                $correctCount++;
                $earnedMarks += (float) $question->marks;
            }
        }

        $percentage = $totalMarks > 0 ? ($earnedMarks / $totalMarks) * 100 : 0;
        $passing = (float) $exam->passing_score;

        $result = ExamResult::updateOrCreate(
            ['student_id' => $student->id, 'exam_id' => $exam->id],
            [
                'schedule_id' => $exam->schedule_id,
                'score' => $earnedMarks,
                'total_questions' => $questions->count(),
                'max_marks' => $totalMarks,
                'percentage' => round($percentage, 2),
                'status' => $percentage >= $passing ? 'passed' : 'failed',
                'submitted_at' => now(),
            ]
        );

        return redirect()->route('student.results.show', $result)
            ->with('success', 'Your exam has been submitted successfully.');
    }

    protected function checkAnswer(Question $question, string $selected): bool
    {
        if ($question->isTrueFalse()) {
            return strtolower(trim($selected)) === strtolower(trim((string) $question->correct_answer));
        }

        if ($question->question_type === 'multiple_correct') {
            $correct = array_map('strtoupper', array_map('trim', explode(',', (string) $question->correct_answer)));
            $chosen = array_map('strtoupper', array_map('trim', explode(',', $selected)));
            sort($correct);
            sort($chosen);

            return $correct === $chosen;
        }

        // MCQ
        return strtoupper(trim($selected)) === strtoupper(trim((string) $question->correct_answer));
    }
}
