@extends('layouts.app')

@section('title', 'Instructor Dashboard')
@section('header', 'Instructor Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">My Classes</p>
                <p class="mt-1 text-2xl font-bold text-primary-600">{{ $myClasses->count() }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Students</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $totalStudents }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">My Exams</p>
                <p class="mt-1 text-2xl font-bold text-indigo-600">{{ $myExams->count() }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Active Exams</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $activeExams }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Total Questions</p>
                <p class="mt-1 text-2xl font-bold text-cyan-600">{{ $totalQuestions }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Avg Performance</p>
                <p class="mt-1 text-2xl font-bold {{ ($avgPerformance ?? 0) >= 50 ? 'text-emerald-600' : 'text-rose-600' }}">{{ round((float) ($avgPerformance ?? 0), 1) }}%</p>
            </div>
        </div>

        <!-- Today's schedule -->
        @if ($todaySchedules->isNotEmpty())
            <div class="card">
                <div class="card-header"><h3 class="text-base font-semibold">Today's Classes</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table-basic">
                            <thead><tr><th>Subject</th><th>Class</th><th>Time</th><th>Room</th><th>Students</th></tr></thead>
                            <tbody>
                                @foreach ($todaySchedules as $class)
                                    <tr>
                                        <td>{{ $class->subject?->subject_title }}</td>
                                        <td>{{ $class->class_group }}</td>
                                        <td class="text-xs">{{ \Carbon\Carbon::parse($class->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($class->end_time)->format('g:i A') }}</td>
                                        <td>{{ $class->room_number }}</td>
                                        <td>{{ $class->enrollments->count() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- My classes -->
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-semibold">My Classes</h3>
                    <a href="{{ route('instructor.classes.index') }}" class="text-sm text-primary-600 hover:underline">View all</a>
                </div>
                <div class="card-body">
                    @forelse ($myClasses as $class)
                        <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div>
                                <p class="text-sm font-semibold">{{ $class->subject?->subject_title }}</p>
                                <p class="text-xs text-slate-500">{{ $class->class_group }} &middot; {{ $class->day_of_week }} {{ \Carbon\Carbon::parse($class->start_time)->format('g:i A') }}</p>
                            </div>
                            <a href="{{ route('instructor.classes.show', $class) }}" class="btn-secondary px-3! py-1.5! text-xs">Open</a>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-slate-500">You have no assigned classes.</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent exams -->
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-semibold">Recent Exams</h3>
                    <a href="{{ route('instructor.exams.index') }}" class="text-sm text-primary-600 hover:underline">Manage</a>
                </div>
                <div class="card-body">
                    @forelse ($recentExams as $exam)
                        <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div>
                                <p class="text-sm font-semibold">{{ $exam->exam_title }}</p>
                                <p class="text-xs text-slate-500">{{ $exam->subject?->subject_code }} &middot; {{ $exam->duration_minutes }} min</p>
                            </div>
                            <span class="badge {{ $exam->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">
                                {{ ucfirst($exam->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-slate-500">No exams yet. <a href="{{ route('instructor.exams.create') }}" class="text-primary-600 hover:underline">Create one</a>.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
