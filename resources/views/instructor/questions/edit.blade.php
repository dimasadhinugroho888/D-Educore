@extends('layouts.app')

@section('title', 'Edit Question')
@section('header', 'Edit Question')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h3 class="text-base font-semibold">Edit Question</h3>
                <a href="{{ route('instructor.exams.questions.index', $exam) }}" class="text-sm text-primary-600 hover:underline">Back to questions</a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('instructor.exams.questions.update', [$exam, $question]) }}" class="space-y-4" x-data="questionForm()">
                    @csrf @method('PUT')

                    <div>
                        <label class="form-label">Question Type *</label>
                        <select name="question_type" x-model="type" class="form-input" required>
                            <option value="mcq" {{ old('question_type', $question->question_type) === 'mcq' ? 'selected' : '' }}>Multiple Choice (single answer)</option>
                            <option value="multiple_correct" {{ old('question_type', $question->question_type) === 'multiple_correct' ? 'selected' : '' }}>Multiple Correct Answers</option>
                            <option value="true_false" {{ old('question_type', $question->question_type) === 'true_false' ? 'selected' : '' }}>True / False</option>
                            <option value="essay" {{ old('question_type', $question->question_type) === 'essay' ? 'selected' : '' }}>Essay</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Question Text *</label>
                        <textarea name="question_text" rows="3" class="form-input" required>{{ old('question_text', $question->question_text) }}</textarea>
                    </div>

                    <template x-if="type === 'mcq' || type === 'multiple_correct'">
                        <div>
                            <label class="form-label">Options</label>
                            <div class="space-y-2">
                                @foreach (['a', 'b', 'c', 'd', 'e'] as $letter)
                                    <div class="flex items-center gap-2">
                                        <span class="w-5 text-center font-mono text-sm font-bold">{{ strtoupper($letter) }}.</span>
                                        <input type="text" name="option_{{ $letter }}" value="{{ old('option_'.$letter, $question->{'option_'.$letter}) }}" class="form-input">
                                    </div>
                                @endforeach
                            </div>
                            <p class="mt-2 text-xs text-slate-500">Leave unused options blank.</p>

                            <label class="mt-3 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Correct Answer (for multiple correct, separate letters with commas, e.g. A,C)
                            </label>
                            <input type="text" name="correct_answer" value="{{ old('correct_answer', $question->correct_answer) }}" class="form-input">
                        </div>
                    </template>

                    <template x-if="type === 'true_false'">
                        <div>
                            <label class="form-label">Correct Answer *</label>
                            <select name="correct_answer" class="form-input">
                                <option value="true" {{ old('correct_answer', $question->correct_answer) === 'true' ? 'selected' : '' }}>True</option>
                                <option value="false" {{ old('correct_answer', $question->correct_answer) === 'false' ? 'selected' : '' }}>False</option>
                            </select>
                        </div>
                    </template>

                    <template x-if="type === 'essay'">
                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800 dark:border-amber-900 dark:bg-amber-900/30 dark:text-amber-200">
                            Essay questions are not auto-graded. The instructor grades them manually from the exam results.
                        </div>
                    </template>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Difficulty *</label>
                            <select name="difficulty_level" class="form-input">
                                <option value="easy" {{ old('difficulty_level', $question->difficulty_level) === 'easy' ? 'selected' : '' }}>Easy</option>
                                <option value="medium" {{ old('difficulty_level', $question->difficulty_level) === 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="hard" {{ old('difficulty_level', $question->difficulty_level) === 'hard' ? 'selected' : '' }}>Hard</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Marks *</label>
                            <input type="number" name="marks" value="{{ old('marks', $question->marks) }}" step="0.5" min="0.5" max="100" class="form-input" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Explanation (shown after grading)</label>
                        <textarea name="explanation" rows="2" class="form-input">{{ old('explanation', $question->explanation) }}</textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('instructor.exams.questions.index', $exam) }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Update Question</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function questionForm() {
            return {
                type: '{{ old('question_type', $question->question_type) }}',
            };
        }
    </script>
@endsection
