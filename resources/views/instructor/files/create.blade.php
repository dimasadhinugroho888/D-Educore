@extends('layouts.app')

@section('title', 'Upload Class File')
@section('header', 'Upload Class File')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Upload File</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('instructor.class-files.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="form-label">Class / Schedule *</label>
                        <select name="schedule_id" class="form-input" required>
                            <option value="">Select a class...</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}" {{ old('schedule_id') == $schedule->id ? 'selected' : '' }}>
                                    {{ $schedule->class_group }} &mdash; {{ $schedule->subject?->subject_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">File *</label>
                        <input type="file" name="file" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Lesson Title</label>
                        <input type="text" name="lesson_title" value="{{ old('lesson_title') }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="2" class="form-input">{{ old('description') }}</textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('instructor.class-files.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Upload File</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
