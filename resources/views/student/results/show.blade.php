@extends('layouts.app')

@section('title', 'Exam Result')
@section('header', 'Exam Result')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <!-- Result summary -->
        <div class="card">
            <div class="card-body text-center">
                <p class="text-sm text-slate-500">{{ $exam?->exam_title }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $exam?->subject?->subject_title }}</p>
                <div class="mt-4">
                    <span class="badge {{ $result->status === 'passed' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-200' }}">
                        {{ strtoupper($result->status) }}
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-center gap-8">
                    <div>
                        <p class="text-3xl font-bold {{ $result->status === 'passed' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $result->percentage }}%</p>
                        <p class="text-xs uppercase text-slate-500">Score</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold">{{ $result->score }} / {{ $result->max_marks }}</p>
                        <p class="text-xs uppercase text-slate-500">Marks</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-slate-600">{{ $result->exam?->passing_score }}%</p>
                        <p class="text-xs uppercase text-slate-500">Passing</p>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-500">Submitted {{ $result->submitted_at?->format('M d, Y g:i A') }}</p>
                <a href="{{ route('student.results.index') }}" class="btn-secondary mt-4">Back to Results</a>
            </div>
        </div>

        <!-- Answer review -->
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Answer Review</h3></div>
            <div class="card-body space-y-4">
                @foreach ($exam?->questions ?? [] as $index => $question)
                    @php $answer = $answers->get($question->id); @endphp
                    <div class="rounded-lg border border-slate-200 p-4 dark:border-slate-700">
                        <div class="mb-2 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="badge bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-200">Q{{ $index + 1 }}</span>
                                @if ($question->isEssay())
                                    <span class="badge bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-200">Essay (manual)</span>
                                @else
                                    <span class="badge {{ $answer?->is_correct ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-200' }}">
                                        {{ $answer?->is_correct ? 'Correct' : 'Incorrect' }} ({{ $answer?->marks_earned ?? 0 }}/{{ $question->marks }} pts)
                                    </span>
                                @endif
                            </div>
                        </div>
                        <p class="font-medium">{{ $question->question_text }}</p>

                        @if ($question->isMcq())
                            <div class="mt-2 grid grid-cols-1 gap-1 sm:grid-cols-2">
                                @foreach ($question->options() as $letter => $option)
                                    <p class="text-xs {{ $question->correct_answer === $letter ? 'text-emerald-600' : ($answer?->selected_option === $letter ? 'text-rose-600' : 'text-slate-500') }}">
                                        <span class="font-semibold">{{ $letter }}.</span> {{ $option }}
                                        @if ($question->correct_answer === $letter)
                                            <span class="text-emerald-500">&#10003; (correct)</span>
                                        @elseif ($answer?->selected_option === $letter)
                                            <span class="text-rose-500">&#10007; (your answer)</span>
                                        @endif
                                    </p>
                                @endforeach
                            </div>
                        @elseif ($question->isTrueFalse())
                            <p class="mt-2 text-xs text-slate-500">
                                Your answer: <span class="font-semibold {{ $answer?->is_correct ? 'text-emerald-600' : 'text-rose-600' }}">{{ $answer?->selected_option ?? '—' }}</span>
                                &middot; Correct: <span class="font-semibold text-emerald-600">{{ $question->correct_answer }}</span>
                            </p>
                        @else
                            <p class="mt-2 rounded bg-slate-50 p-2 text-xs dark:bg-slate-700/50">
                                Your answer: <span class="font-semibold">{{ $answer?->selected_option ?? '—' }}</span>
                            </p>
                        @endif

                        @if ($question->explanation)
                            <p class="mt-2 rounded bg-primary-50 p-2 text-xs text-primary-700 dark:bg-primary-900/30 dark:text-primary-200">
                                <span class="font-semibold">Explanation:</span> {{ $question->explanation }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
