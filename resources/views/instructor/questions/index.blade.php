@extends('layouts.app')

@section('title', 'Question Bank')
@section('header', 'Question Bank')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold">{{ $exam->exam_title }}</h2>
                <p class="text-sm text-slate-500">{{ $exam->subject?->subject_code }} &middot; {{ $exam->duration_minutes }} min &middot; Max marks: {{ $exam->maxMarks() }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('instructor.exams.index') }}" class="btn-secondary">Back to Exams</a>
                <a href="{{ route('instructor.exams.questions.create', $exam) }}" class="btn-primary">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Question
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Questions ({{ $questions->total() }})</h3></div>
            <div class="card-body space-y-4">
                @forelse ($questions as $index => $question)
                    <div class="rounded-lg border border-slate-200 p-4 dark:border-slate-700">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <div class="mb-2 flex flex-wrap items-center gap-2">
                                    <span class="badge bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-200">Q{{ $index + 1 }}</span>
                                    <span class="badge bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ str_replace('_', ' ', $question->question_type) }}</span>
                                    <span class="badge bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-200">{{ $question->difficulty_level }}</span>
                                    <span class="badge bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200">{{ $question->marks }} pt(s)</span>
                                </div>
                                <p class="text-sm font-medium">{{ $question->question_text }}</p>

                                @if ($question->isMcq())
                                    <div class="mt-2 grid grid-cols-1 gap-1 sm:grid-cols-2">
                                        @foreach ($question->options() as $letter => $option)
                                            <p class="text-xs text-slate-600 dark:text-slate-400">
                                                <span class="font-semibold {{ $question->correct_answer === $letter ? 'text-emerald-600' : '' }}">{{ $letter }}.</span>
                                                {{ $option }}
                                                @if ($question->correct_answer === $letter)
                                                    <span class="text-emerald-500">&#10003;</span>
                                                @endif
                                            </p>
                                        @endforeach
                                    </div>
                                @elseif ($question->isTrueFalse())
                                    <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                                        Correct answer: <span class="font-semibold text-emerald-600">{{ $question->correct_answer }}</span>
                                    </p>
                                @endif

                                @if ($question->explanation)
                                    <p class="mt-2 rounded bg-slate-50 p-2 text-xs text-slate-500 dark:bg-slate-700/50 dark:text-slate-400">
                                        <span class="font-semibold">Explanation:</span> {{ $question->explanation }}
                                    </p>
                                @endif
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <a href="{{ route('instructor.exams.questions.edit', [$exam, $question]) }}" class="btn-secondary px-3! py-1.5! text-xs">Edit</a>
                                <form method="POST" action="{{ route('instructor.exams.questions.destroy', [$exam, $question]) }}" onsubmit="return confirm('Delete this question?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger px-3! py-1.5! text-xs">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-slate-500">
                        No questions yet.
                        <a href="{{ route('instructor.exams.questions.create', $exam) }}" class="text-primary-600 hover:underline">Add the first question</a>.
                    </p>
                @endforelse
            </div>
        </div>

        {{ $questions->links() }}
    </div>
@endsection
