@extends('layouts.app')

@section('title', 'View Lesson')
@section('header', 'Lesson Viewer')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold">{{ $lesson->title }}</h2>
                <p class="text-sm text-slate-500">{{ $lesson->subject?->subject_title }} &middot; {{ $lesson->schedule?->class_group }} &middot; {{ $lesson->instructor?->name }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('student.lessons.index') }}" class="btn-secondary">Back</a>
                @if ($lesson->file_path)
                    <a href="{{ asset('storage/'.$lesson->file_path) }}" target="_blank" class="btn-info">Download</a>
                @endif
            </div>
        </div>

        <div class="card" x-data="{ current: 0, slides: @js($lesson->lesson_data ?? []) }">
            <div class="card-header flex items-center justify-between">
                <h3 class="text-base font-semibold">Lesson Content</h3>
                <div class="flex items-center gap-2 text-sm">
                    <span x-text="'Slide ' + (current + 1) + ' of ' + (slides.length || 1)"></span>
                </div>
            </div>
            <div class="card-body">
                <template x-if="slides.length">
                    <div>
                        <template x-for="(slide, i) in slides" :key="i">
                            <div x-show="current === i">
                                <h3 class="text-lg font-bold" x-text="slide.title"></h3>
                                <div class="mt-3 whitespace-pre-line text-sm leading-relaxed" x-text="slide.content"></div>
                            </div>
                        </template>
                        <div class="mt-6 flex items-center justify-between">
                            <button type="button" @click="current = Math.max(0, current - 1)" :disabled="current === 0" class="btn-secondary">Previous</button>
                            <button type="button" @click="current = Math.min(slides.length - 1, current + 1)" :disabled="current === slides.length - 1" class="btn-primary">Next</button>
                        </div>
                    </div>
                </template>
                <template x-if="!slides.length">
                    <div class="text-center">
                        @if ($lesson->file_path)
                            <p class="mb-4 text-sm text-slate-500">This lesson has a file attachment.</p>
                            <a href="{{ asset('storage/'.$lesson->file_path) }}" target="_blank" class="btn-primary">Open {{ $lesson->file_name }}</a>
                        @else
                            <p class="text-sm text-slate-500">No slides or files attached.</p>
                        @endif
                    </div>
                </template>
            </div>
        </div>
    </div>
@endsection
