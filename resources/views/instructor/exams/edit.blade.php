@extends('layouts.app')

@section('title', 'Edit Exam')
@section('header', 'Edit Exam')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Edit {{ $exam->exam_title }}</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('instructor.exams.update', $exam) }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Class / Schedule *</label>
                            <select name="schedule_id" class="form-input" required>
                                <option value="">Select a class...</option>
                                @foreach ($schedules as $schedule)
                                    <option value="{{ $schedule->id }}" {{ old('schedule_id', $exam->schedule_id) == $schedule->id ? 'selected' : '' }}>
                                        {{ $schedule->class_group }} &mdash; {{ $schedule->subject?->subject_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Subject</label>
                            <select name="subject_id" class="form-input" required>
                                <option value="">Select subject...</option>
                                @foreach ($schedules->unique('subject_id') as $schedule)
                                    <option value="{{ $schedule->subject_id }}" {{ old('subject_id', $exam->subject_id) == $schedule->subject_id ? 'selected' : '' }}>
                                        {{ $schedule->subject?->subject_code }} - {{ $schedule->subject?->subject_title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Exam Title *</label>
                        <input type="text" name="exam_title" value="{{ old('exam_title', $exam->exam_title) }}" class="form-input" required>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="form-label">Duration (minutes) *</label>
                            <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes) }}" min="1" max="600" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Passing Score (%) *</label>
                            <input type="number" name="passing_score" value="{{ old('passing_score', $exam->passing_score) }}" min="0" max="100" class="form-input" required>
                        </div>
                        <div class="flex items-end pb-1">
                            <label class="flex cursor-pointer items-center gap-2 text-sm">
                                <input type="checkbox" name="allow_retake" value="1" {{ old('allow_retake', $exam->allow_retake) ? 'checked' : '' }} class="rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800">
                                Allow retakes
                            </label>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Starts At</label>
                            <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $exam->starts_at?->format('Y-m-d\TH:i')) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Ends At</label>
                            <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $exam->ends_at?->format('Y-m-d\TH:i')) }}" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-input">{{ old('description', $exam->description) }}</textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('instructor.exams.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Update Exam</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
