@extends('layouts.app')

@section('title', 'Edit Assessment')
@section('header', 'Edit Assessment')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Edit Assessment</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('instructor.assessments.update', $assessment) }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="form-label">Class / Schedule *</label>
                        <select name="schedule_id" class="form-input" required>
                            <option value="">Select a class...</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}" {{ old('schedule_id', $assessment->schedule_id) == $schedule->id ? 'selected' : '' }}>
                                    {{ $schedule->class_group }} &mdash; {{ $schedule->subject?->subject_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" value="{{ old('title', $assessment->title) }}" class="form-input" required>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="form-label">Type *</label>
                            <select name="type" class="form-input">
                                <option value="quiz" {{ old('type', $assessment->type) === 'quiz' ? 'selected' : '' }}>Quiz</option>
                                <option value="exam" {{ old('type', $assessment->type) === 'exam' ? 'selected' : '' }}>Exam</option>
                                <option value="assignment" {{ old('type', $assessment->type) === 'assignment' ? 'selected' : '' }}>Assignment</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Module Number</label>
                            <input type="number" name="module_number" value="{{ old('module_number', $assessment->module_number) }}" min="1" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Category</label>
                            <input type="text" name="category" value="{{ old('category', $assessment->category) }}" class="form-input">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Start Time</label>
                            <input type="datetime-local" name="start_time" value="{{ old('start_time', $assessment->start_time?->format('Y-m-d\TH:i')) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">End Time</label>
                            <input type="datetime-local" name="end_time" value="{{ old('end_time', $assessment->end_time?->format('Y-m-d\TH:i')) }}" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-input">
                            <option value="draft" {{ old('status', $assessment->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="active" {{ old('status', $assessment->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $assessment->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('instructor.assessments.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Update Assessment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
