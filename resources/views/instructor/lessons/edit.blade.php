@extends('layouts.app')

@section('title', 'Edit Lesson')
@section('header', 'Edit Lesson')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Edit Lesson</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('instructor.lessons.update', $lesson) }}" enctype="multipart/form-data" class="space-y-4"
                      x-data="{ slides: @js(old('slides', $lesson->lesson_data ?? [['title' => '', 'content' => '']])), type: '{{ old('content_type', $lesson->content_type) }}' }">
                    @csrf @method('PUT')
                    <div>
                        <label class="form-label">Class / Schedule *</label>
                        <select name="schedule_id" class="form-input" required>
                            <option value="">Select a class...</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}" {{ old('schedule_id', $lesson->schedule_id) == $schedule->id ? 'selected' : '' }}>
                                    {{ $schedule->class_group }} &mdash; {{ $schedule->subject?->subject_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" value="{{ old('title', $lesson->title) }}" class="form-input" required>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Content Type *</label>
                            <select name="content_type" x-model="type" class="form-input">
                                <option value="lesson">Lesson</option>
                                <option value="syllabus">Syllabus</option>
                                <option value="exam">Exam Guide</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Duration (minutes)</label>
                            <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $lesson->duration_minutes) }}" min="0" max="600" class="form-input">
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label class="form-label mb-0!">Lesson Slides</label>
                            <button type="button" @click="slides.push({ title: '', content: '' })" class="btn-secondary px-3! py-1! text-xs">+ Add Slide</button>
                        </div>
                        <template x-for="(slide, i) in slides" :key="i">
                            <div class="mb-3 rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-500" x-text="'Slide ' + (i + 1)"></span>
                                    <button type="button" @click="slides.splice(i, 1)" x-show="slides.length > 1" class="text-xs text-rose-500 hover:underline">Remove</button>
                                </div>
                                <input type="text" x-model="slide.title" :name="`slides[${i}][title]`" placeholder="Slide title" class="form-input mb-2">
                                <textarea x-model="slide.content" :name="`slides[${i}][content]`" rows="3" placeholder="Slide content" class="form-input"></textarea>
                            </div>
                        </template>
                    </div>

                    <div>
                        <label class="form-label">Replace Attachment</label>
                        <input type="file" name="file" class="form-input">
                        @if ($lesson->file_path)
                            <p class="mt-1 text-xs text-slate-500">Current: {{ $lesson->file_name }}</p>
                        @endif
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('instructor.lessons.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Update Lesson</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
