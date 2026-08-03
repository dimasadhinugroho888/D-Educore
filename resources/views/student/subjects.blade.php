@extends('layouts.app')

@section('title', 'My Subjects')
@section('header', 'My Subjects')

@section('content')
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($mySubjects as $enrollment)
            @php $schedule = $enrollment->schedule; @endphp
            <div class="card">
                <div class="card-body">
                    <div class="mb-2 flex items-start justify-between">
                        <span class="badge bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-200">{{ $schedule->subject?->subject_code }}</span>
                        <span class="badge bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ $schedule->class_group }}</span>
                    </div>
                    <h3 class="text-base font-semibold">{{ $schedule->subject?->subject_title }}</h3>
                    <div class="mt-3 space-y-1 text-sm text-slate-500">
                        <p>Instructor: <span class="text-slate-700 dark:text-slate-300">{{ $schedule->instructor?->name }}</span></p>
                        <p>{{ $schedule->day_of_week }} {{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}</p>
                        <p>Room: {{ $schedule->room_number }}</p>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('student.exams.index') }}" class="btn-secondary px-3! py-1.5! text-xs">Exams</a>
                        <a href="{{ route('student.lessons.index') }}" class="btn-secondary px-3! py-1.5! text-xs">Lessons</a>
                        <a href="{{ route('student.files.index') }}" class="btn-secondary px-3! py-1.5! text-xs">Files</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="card card-body col-span-full text-center text-slate-500">
                You are not enrolled in any subjects yet.
            </div>
        @endforelse
    </div>
@endsection
