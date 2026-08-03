@extends('layouts.app')

@section('title', 'Edit Schedule')
@section('header', 'Edit Schedule')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Edit Schedule</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Subject</label>
                            <select name="subject_id" class="form-input">
                                <option value="">None</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id', $schedule->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->subject_code }} - {{ $subject->subject_title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Instructor</label>
                            <select name="instructor_id" class="form-input">
                                <option value="">None</option>
                                @foreach ($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" {{ old('instructor_id', $schedule->instructor_id) == $instructor->id ? 'selected' : '' }}>{{ $instructor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Day of Week *</label>
                            <select name="day_of_week" class="form-input" required>
                                @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $d)
                                    <option value="{{ $d }}" {{ old('day_of_week', $schedule->day_of_week) === $d ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Class Group *</label>
                            <input type="text" name="class_group" value="{{ old('class_group', $schedule->class_group) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Start Time *</label>
                            <input type="time" name="start_time" value="{{ old('start_time', \Carbon\Carbon::parse($schedule->start_time)->format('H:i')) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">End Time *</label>
                            <input type="time" name="end_time" value="{{ old('end_time', \Carbon\Carbon::parse($schedule->end_time)->format('H:i')) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Room Number *</label>
                            <input type="text" name="room_number" value="{{ old('room_number', $schedule->room_number) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-input">
                                <option value="active" {{ old('status', $schedule->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="finished" {{ old('status', $schedule->status) === 'finished' ? 'selected' : '' }}>Finished</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Academic Year</label>
                            <input type="text" name="academic_year" value="{{ old('academic_year', $schedule->academic_year) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Semester</label>
                            <input type="text" name="semester" value="{{ old('semester', $schedule->semester) }}" class="form-input">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.schedules.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Update Schedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
