@extends('layouts.app')

@section('title', 'Clerk Dashboard')
@section('header', 'Clerk Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Students</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['students'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Instructors</p>
                <p class="mt-1 text-2xl font-bold text-cyan-600">{{ $stats['instructors'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Subjects</p>
                <p class="mt-1 text-2xl font-bold text-indigo-600">{{ $stats['subjects'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Active Schedules</p>
                <p class="mt-1 text-2xl font-bold text-primary-600">{{ $stats['activeSchedules'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Approved Enroll</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['approvedEnrollments'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Pending Enroll</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['pendingEnrollments'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Pending enrollments -->
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-semibold">Pending Enrollments</h3>
                    <a href="{{ route('admin.enrollments.index') }}" class="text-sm text-primary-600 hover:underline">View all</a>
                </div>
                <div class="card-body">
                    @forelse ($pendingEnrollments as $enrollment)
                        <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div>
                                <p class="text-sm font-semibold">{{ $enrollment->student->name }}</p>
                                <p class="text-xs text-slate-500">{{ $enrollment->schedule->subject?->subject_code }} &middot; {{ $enrollment->schedule->class_group }}</p>
                            </div>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.enrollments.approve', $enrollment) }}">
                                    @csrf
                                    <button class="btn-success px-3! py-1.5! text-xs">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.enrollments.reject', $enrollment) }}">
                                    @csrf
                                    <button class="btn-danger px-3! py-1.5! text-xs">Reject</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-slate-500">No pending enrollments.</p>
                    @endforelse
                </div>
            </div>

            <!-- Announcements -->
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-semibold">Recent Announcements</h3>
                    <a href="{{ route('admin.announcements.index') }}" class="text-sm text-primary-600 hover:underline">View all</a>
                </div>
                <div class="card-body">
                    @forelse ($announcements as $announcement)
                        <div class="mb-3 rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <p class="text-sm font-semibold">{{ $announcement->title }}</p>
                            <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ $announcement->content }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $announcement->created_at->format('M d, Y') }}</p>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-slate-500">No announcements yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Active schedules -->
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h3 class="text-base font-semibold">Active Schedules</h3>
                <a href="{{ route('admin.schedules.index') }}" class="text-sm text-primary-600 hover:underline">Manage</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Class Group</th>
                                <th>Subject</th>
                                <th>Instructor</th>
                                <th>Day</th>
                                <th>Time</th>
                                <th>Room</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($schedules as $schedule)
                                <tr>
                                    <td class="font-medium">{{ $schedule->class_group }}</td>
                                    <td>{{ $schedule->subject?->subject_code }}</td>
                                    <td>{{ $schedule->instructor?->name }}</td>
                                    <td>{{ $schedule->day_of_week }}</td>
                                    <td class="text-xs">{{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}</td>
                                    <td>{{ $schedule->room_number }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-6 text-center text-slate-500">No active schedules.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
