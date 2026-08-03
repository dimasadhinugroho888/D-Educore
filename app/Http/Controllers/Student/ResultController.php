<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ExamResult;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function index(): View
    {
        $results = ExamResult::with('exam.subject')
            ->where('student_id', auth()->id())
            ->latest()->paginate(15);

        $summary = [
            'total' => ExamResult::where('student_id', auth()->id())->count(),
            'passed' => ExamResult::where('student_id', auth()->id())->where('status', 'passed')->count(),
            'avg' => round((float) ExamResult::where('student_id', auth()->id())->avg('percentage'), 1),
        ];

        return view('student.results.index', compact('results', 'summary'));
    }

    public function show(ExamResult $result): View
    {
        abort_unless($result->student_id === auth()->id(), 403);

        $exam = $result->exam()->with('questions')->first();
        $answers = $exam->studentAnswers()
            ->where('student_id', auth()->id())
            ->with('question')
            ->get()
            ->keyBy('question_id');

        return view('student.results.show', compact('result', 'exam', 'answers'));
    }
}
