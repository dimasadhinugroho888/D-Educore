@extends('layouts.app')

@section('title', 'Class Details')
@section('header', 'Class Details')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold">{{ $schedule->subject?->subject_title }}</h2>
                <p class="text-sm text-slate-500">
                    {{ $schedule->class_group }} &middot; {{ $schedule->day_of_week }}
                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}
                    &middot; {{ $schedule->room_number }}
                </p>
            </div>
            <a href="{{ route('instructor.classes.roster', $schedule) }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                View Roster
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Exams -->
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-semibold">Exams</h3>
                    <a href="{{ route('instructor.exams.create') }}" class="text-sm text-primary-600 hover:underline">Create Exam</a>
                </div>
                <div class="card-body">
                    @forelse ($schedule->exams as $exam)
                        <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div>
                                <p class="text-sm font-semibold">{{ $exam->exam_title }}</p>
                                <p class="text-xs text-slate-500">{{ $exam->duration_minutes }} min &middot; {{ $exam->questions_count }} questions</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="badge {{ $exam->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">{{ ucfirst($exam->status) }}</span>
                                <a href="{{ route('instructor.exams.questions.index', $exam) }}" class="btn-secondary px-3! py-1.5! text-xs">Questions</a>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-slate-500">No exams for this class.</p>
                    @endforelse
                </div>
            </div>

            <!-- Files -->
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-semibold">Class Files</h3>
                    <a href="{{ route('instructor.class-files.create') }}" class="text-sm text-primary-600 hover:underline">Upload</a>
                </div>
                <div class="card-body">
                    @forelse ($schedule->classFiles as $file)
                        <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium">{{ $file->file_name }}</p>
                                <p class="text-xs text-slate-500">{{ $file->file_type }} &middot; {{ round($file->file_size / 1024) }} KB</p>
                            </div>
                            <a href="{{ asset('storage/'.$file->file_path) }}" target="_blank" class="btn-secondary px-3! py-1.5! text-xs">Download</a>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-slate-500">No files uploaded.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
