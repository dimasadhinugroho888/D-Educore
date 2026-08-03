@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('header', 'Student Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">My Subjects</p>
                <p class="mt-1 text-2xl font-bold text-primary-600">{{ $stats['subjects'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Exams Taken</p>
                <p class="mt-1 text-2xl font-bold text-indigo-600">{{ $stats['exams_taken'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Attendance</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['attendance_present'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Average Score</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['avg_percentage'] }}%</p>
            </div>
        </div>

        <!-- Today's classes -->
        @if ($schedule->isNotEmpty())
            <div class="card">
                <div class="card-header"><h3 class="text-base font-semibold">Today's Classes</h3></div>
                <div class="card-body">
                    <div class="flex flex-wrap gap-3">
                        @foreach ($schedule as $class)
                            <div class="rounded-lg border border-slate-200 p-4 dark:border-slate-700">
                                <p class="font-semibold">{{ $class->subject?->subject_code }}</p>
                                <p class="text-xs text-slate-500">{{ $class->subject?->subject_title }}</p>
                                <p class="mt-1 text-xs">{{ $class->day_of_week }} {{ \Carbon\Carbon::parse($class->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($class->end_time)->format('g:i A') }}</p>
                                <p class="text-xs text-slate-500">{{ $class->room_number }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Upcoming exams -->
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-semibold">Available Exams</h3>
                    <a href="{{ route('student.exams.index') }}" class="text-sm text-primary-600 hover:underline">View all</a>
                </div>
                <div class="card-body">
                    @forelse ($upcomingExams as $exam)
                        <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div>
                                <p class="text-sm font-semibold">{{ $exam->exam_title }}</p>
                                <p class="text-xs text-slate-500">{{ $exam->subject?->subject_code }} &middot; {{ $exam->duration_minutes }} min</p>
                            </div>
                            <a href="{{ route('student.exams.take', $exam) }}" class="btn-primary px-3! py-1.5! text-xs">Take Exam</a>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-slate-500">No active exams available right now.</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent results -->
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-semibold">Recent Results</h3>
                    <a href="{{ route('student.results.index') }}" class="text-sm text-primary-600 hover:underline">View all</a>
                </div>
                <div class="card-body">
                    @forelse ($results as $result)
                        <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div>
                                <p class="text-sm font-semibold">{{ $result->exam?->exam_title }}</p>
                                <p class="text-xs text-slate-500">{{ $result->submitted_at?->format('M d, Y g:i A') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="badge {{ $result->status === 'passed' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-200' }}">
                                    {{ $result->percentage }}%
                                </span>
                                <a href="{{ route('student.results.show', $result) }}" class="btn-secondary px-3! py-1.5! text-xs">Details</a>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-slate-500">No exam results yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Announcements -->
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h3 class="text-base font-semibold">Announcements</h3>
                <a href="{{ route('student.announcements.index') }}" class="text-sm text-primary-600 hover:underline">View all</a>
            </div>
            <div class="card-body space-y-3">
                @forelse ($announcements as $announcement)
                    <div class="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold">{{ $announcement->title }}</p>
                            <span class="text-xs text-slate-400">{{ $announcement->created_at->format('M d, Y') }}</span>
                        </div>
                        <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $announcement->content }}</p>
                    </div>
                @empty
                    <p class="py-2 text-center text-sm text-slate-500">No announcements.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
