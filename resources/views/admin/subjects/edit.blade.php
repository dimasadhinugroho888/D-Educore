@extends('layouts.app')

@section('title', 'Edit Subject')
@section('header', 'Edit Subject')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Edit {{ $subject->subject_code }}</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Subject Code *</label>
                            <input type="text" name="subject_code" value="{{ old('subject_code', $subject->subject_code) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Units *</label>
                            <input type="number" name="units" value="{{ old('units', $subject->units) }}" min="1" max="10" class="form-input" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Subject Title *</label>
                        <input type="text" name="subject_title" value="{{ old('subject_title', $subject->subject_title) }}" class="form-input" required>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Course Program</label>
                            <select name="course_program_id" class="form-input">
                                <option value="">None</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_program_id', $subject->course_program_id) == $course->id ? 'selected' : '' }}>{{ $course->code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select name="status" class="form-input">
                                <option value="active" {{ old('status', $subject->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $subject->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-input">{{ old('description', $subject->description) }}</textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.subjects.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Update Subject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
