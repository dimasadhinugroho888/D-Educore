@extends('layouts.app')

@section('title', 'Take Exam: '.$exam->exam_title)
@section('header', $exam->exam_title)

@section('content')
    <div class="mx-auto max-w-3xl" x-data="examRunner({
        duration: {{ $exam->duration_minutes }},
        totalQuestions: {{ $questions->count() }},
    })">
        <!-- Timer bar -->
        <div class="sticky top-16 z-10 mb-6 rounded-xl border border-slate-200 bg-white/95 p-4 shadow-sm backdrop-blur dark:border-slate-700 dark:bg-slate-800/95">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold">{{ $exam->exam_title }}</p>
                    <p class="text-xs text-slate-500">{{ $exam->subject?->subject_code }} &middot; {{ $questions->count() }} questions</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-semibold uppercase text-slate-500">Time Remaining</p>
                    <p class="font-mono text-2xl font-bold" :class="remaining <= 60 ? 'text-rose-600' : 'text-slate-800 dark:text-white'" x-text="formatTime(remaining)"></p>
                </div>
            </div>
            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                <div class="h-full rounded-full bg-primary-600 transition-all" :style="`width: ${progress}%`"></div>
            </div>
            <div class="mt-1 flex items-center justify-between">
                <p class="text-xs text-slate-500" x-text="answeredCount + ' of ' + totalQuestions + ' answered'"></p>
                <p class="text-xs font-semibold text-rose-600" x-show="warnings > 0" x-text="warnings + ' warning(s) for leaving the exam tab'"></p>
            </div>
        </div>

        <div x-show="warnings >= maxWarnings" x-cloak class="mb-4 rounded-lg border border-rose-300 bg-rose-50 p-3 text-sm font-semibold text-rose-700 dark:border-rose-800 dark:bg-rose-950 dark:text-rose-300">
            You have left the exam tab too many times. The exam will be submitted automatically.
        </div>

        <!-- Exam form -->
        <form method="POST" action="{{ route('student.exams.submit', $exam) }}" id="examForm">
            @csrf
            <div class="space-y-4">
                @foreach ($questions as $index => $question)
                    <div class="card" :id="'q-' + {{ $question->id }}">
                        <div class="card-body">
                            <div class="mb-3 flex items-center justify-between">
                                <span class="badge bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-200">Question {{ $index + 1 }}</span>
                                <span class="badge bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ $question->marks }} pt(s)</span>
                            </div>
                            <p class="mb-4 font-medium">{{ $question->question_text }}</p>

                            @if ($question->isMcq())
                                <div class="space-y-2">
                                    @foreach ($question->options() as $letter => $option)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 p-3 transition hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-700/50">
                                            @if ($question->question_type === 'multiple_correct')
                                                <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $letter }}" class="mt-0.5 rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800"
                                                       @change="toggleAnswer({{ $question->id }}, '{{ $letter }}')">
                                            @else
                                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $letter }}" class="mt-0.5 border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800"
                                                       @change="setAnswer({{ $question->id }})">
                                            @endif
                                            <span class="text-sm">
                                                <span class="font-semibold">{{ $letter }}.</span> {{ $option }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            @elseif ($question->isTrueFalse())
                                <div class="flex gap-3">
                                    <label class="flex flex-1 cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-3 transition hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-700/50">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="true" class="border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800" @change="setAnswer({{ $question->id }})">
                                        <span class="text-sm font-medium">True</span>
                                    </label>
                                    <label class="flex flex-1 cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-3 transition hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-700/50">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="false" class="border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800" @change="setAnswer({{ $question->id }})">
                                        <span class="text-sm font-medium">False</span>
                                    </label>
                                </div>
                            @elseif ($question->isEssay())
                                <textarea name="answers[{{ $question->id }}]" rows="4" class="form-input" placeholder="Type your answer here..." @input="setAnswer({{ $question->id }})"></textarea>
                                <p class="mt-2 text-xs text-slate-500">This is an essay question and will be graded manually by your instructor.</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-between">
                <p class="text-sm text-slate-500">Auto-submit occurs when the timer reaches zero.</p>
                <button type="button" @click="submitExam()" class="btn-success px-8!">Submit Exam</button>
            </div>
        </form>
    </div>

    <script>
        function examRunner(config) {
            return {
                remaining: config.duration * 60,
                totalQuestions: config.totalQuestions,
                answered: new Set(),
                interval: null,
                warnings: 0,
                maxWarnings: 3,
                locked: false,

                init() {
                    this.interval = setInterval(() => {
                        this.remaining--;
                        if (this.remaining <= 0) {
                            clearInterval(this.interval);
                            this.submitExam(true);
                        }
                    }, 1000);

                    document.addEventListener('visibilitychange', () => {
                        if (document.hidden) {
                            this.registerWarning();
                        }
                    });

                    window.addEventListener('blur', () => {
                        if (!document.hidden) {
                            this.registerWarning();
                        }
                    });

                    document.addEventListener('contextmenu', (e) => e.preventDefault());
                    document.addEventListener('copy', (e) => e.preventDefault());
                    document.addEventListener('paste', (e) => e.preventDefault());
                    document.addEventListener('cut', (e) => e.preventDefault());
                },

                registerWarning() {
                    if (this.locked) return;
                    this.warnings++;
                    if (this.warnings >= this.maxWarnings) {
                        this.locked = true;
                        setTimeout(() => this.submitExam(true), 1000);
                    }
                },

                get progress() {
                    return ((config.duration * 60 - this.remaining) / (config.duration * 60)) * 100;
                },

                get answeredCount() {
                    return this.answered.size;
                },

                formatTime(seconds) {
                    const m = Math.floor(seconds / 60).toString().padStart(2, '0');
                    const s = Math.floor(seconds % 60).toString().padStart(2, '0');
                    return m + ':' + s;
                },

                setAnswer(questionId) {
                    this.answered.add(questionId);
                },

                toggleAnswer(questionId, letter) {
                    const key = questionId + '-' + letter;
                    const boxes = document.querySelectorAll('input[name="answers[' + questionId + '][]"]');
                    const checked = Array.from(boxes).filter(b => b.checked).length;
                    if (checked > 0) {
                        this.answered.add(questionId);
                    } else {
                        this.answered.delete(questionId);
                    }
                },

                submitExam(auto = false) {
                    if (!auto && !confirm('Are you sure you want to submit your exam?')) {
                        return;
                    }
                    clearInterval(this.interval);
                    document.getElementById('examForm').submit();
                },
            };
        }
    </script>
@endsection
