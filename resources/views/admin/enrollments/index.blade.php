@extends('layouts.app')

@section('title', 'Enrollments')
@section('header', 'Enrollments')

@section('content')
    <div class="space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4">
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Pending</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Approved</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['approved'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Rejected</p>
                <p class="mt-1 text-2xl font-bold text-rose-600">{{ $stats['rejected'] }}</p>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <button x-data @click="$refs.enrollModal.showModal()" class="btn-primary w-fit">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Enroll Students
            </button>
            <form method="GET" class="flex flex-col gap-2 sm:flex-row">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student or subject..." class="form-input sm:w-64">
                <select name="status" class="form-input sm:w-36" onchange="this.form.submit()">
                    <option value="all">All Statuses</option>
                    @foreach (['pending', 'approved', 'rejected'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn-secondary">Filter</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Enrollment Records ({{ $enrollments->total() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Subject</th>
                                <th>Class Group</th>
                                <th>Instructor</th>
                                <th>Enrolled</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($enrollments as $enrollment)
                                <tr>
                                    <td>
                                        <p class="font-medium">{{ $enrollment->student->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $enrollment->student->school_id ?? '' }}</p>
                                    </td>
                                    <td>{{ $enrollment->schedule->subject?->subject_code ?? 'N/A' }}</td>
                                    <td>{{ $enrollment->schedule->class_group }}</td>
                                    <td>{{ $enrollment->schedule->instructor?->name ?? '—' }}</td>
                                    <td class="text-xs">{{ $enrollment->enrolled_at?->format('M d, Y') ?? $enrollment->created_at->format('M d, Y') }}</td>
                                    <td>
                                        @if ($enrollment->status === 'pending')
                                            <span class="badge bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-200">Pending</span>
                                        @elseif ($enrollment->status === 'approved')
                                            <span class="badge bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200">Approved</span>
                                        @else
                                            <span class="badge bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-200">Rejected</span>
                                        @endif
                                        @if ($enrollment->rejection_reason)
                                            <p class="mt-1 text-xs text-rose-500">{{ $enrollment->rejection_reason }}</p>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($enrollment->status === 'pending')
                                            <div class="flex justify-end gap-2">
                                                <form method="POST" action="{{ route('admin.enrollments.approve', $enrollment) }}">
                                                    @csrf
                                                    <button class="btn-success px-3! py-1.5! text-xs">Approve</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.enrollments.reject', $enrollment) }}">
                                                    @csrf
                                                    <button class="btn-danger px-3! py-1.5! text-xs">Reject</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">Processed</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-slate-500">No enrollment records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('partials.pagination', ['paginator' => $enrollments])

        <!-- Bulk enroll modal -->
        <dialog ref="enrollModal" class="w-full max-w-lg rounded-xl border border-slate-200 bg-white p-0 shadow-xl dark:border-slate-700 dark:bg-slate-800">
            <div class="card-header flex items-center justify-between">
                <h3 class="text-base font-semibold">Enroll Students to Class</h3>
                <button @click="$refs.enrollModal.close()" class="text-slate-500 hover:text-slate-700 dark:hover:text-slate-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.enrollments.enroll-students') }}" class="space-y-4" x-data="{ selected: [] }">
                    @csrf
                    <div>
                        <label class="form-label">Schedule / Class *</label>
                        <select name="schedule_id" class="form-input" required>
                            <option value="">Select a class...</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}">
                                    {{ $schedule->class_group }} &mdash; {{ $schedule->subject?->subject_code }} ({{ $schedule->day_of_week }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Select Students *</label>
                        <div class="max-h-64 overflow-y-auto rounded-lg border border-slate-200 p-2 dark:border-slate-700">
                            @foreach ($students as $student)
                                <label class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-sm hover:bg-slate-50 dark:hover:bg-slate-700">
                                    <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800">
                                    <span>{{ $student->name }}</span>
                                    <span class="ml-auto text-xs text-slate-400">{{ $student->school_id ?? '' }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="$refs.enrollModal.close()" class="btn-secondary">Cancel</button>
                        <button class="btn-primary">Enroll Selected</button>
                    </div>
                </form>
            </div>
        </dialog>
    </div>
@endsection
