@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Users</p>
                <p class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['totalUsers'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Students</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['students'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Instructors</p>
                <p class="mt-1 text-2xl font-bold text-cyan-600">{{ $stats['instructors'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active Schedules</p>
                <p class="mt-1 text-2xl font-bold text-indigo-600">{{ $stats['activeSchedules'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active Exams</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['activeExams'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pending Enroll</p>
                <p class="mt-1 text-2xl font-bold text-rose-600">{{ $stats['pendingEnrollments'] }}</p>
            </div>
        </div>

        <!-- Role distribution -->
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">User Role Distribution</h3></div>
            <div class="card-body">
                <div class="flex flex-wrap gap-3">
                    @foreach ($roleCounts as $role => $count)
                        <div class="badge bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                            {{ ucwords(str_replace('_', ' ', $role)) }}: {{ $count }}
                        </div>
                    @endforeach
                </div>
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
                                <p class="text-xs text-slate-500">
                                    {{ $enrollment->schedule->subject->subject_code ?? 'N/A' }} &middot;
                                    {{ $enrollment->schedule->class_group ?? 'N/A' }}
                                </p>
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

            <!-- Recent exams -->
            <div class="card">
                <div class="card-header"><h3 class="text-base font-semibold">Recent Exams</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table-basic">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentExams as $exam)
                                    <tr>
                                        <td>{{ $exam->exam_title }}</td>
                                        <td>{{ $exam->subject?->subject_code }}</td>
                                        <td>
                                            <span class="badge {{ $exam->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">
                                                {{ ucfirst($exam->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-slate-500">No exams yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent users -->
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h3 class="text-base font-semibold">Recently Registered Users</h3>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-primary-600 hover:underline">Manage users</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Class Group</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentUsers as $user)
                                <tr>
                                    <td class="font-medium">{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="badge bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-200">{{ ucwords(str_replace('_', ' ', $user->role)) }}</span></td>
                                    <td>{{ $user->class_group ?? '—' }}</td>
                                    <td>
                                        <span class="badge {{ $user->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-200' }}">
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-slate-500">No users yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
