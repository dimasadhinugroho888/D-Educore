@extends('layouts.app')

@section('title', 'Mark Attendance')
@section('header', 'Mark Attendance')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold">{{ $attendance->schedule?->subject?->subject_title }}</h2>
                <p class="text-sm text-slate-500">
                    {{ $attendance->schedule?->class_group }} &middot; {{ $attendance->date_marked->format('l, M d, Y') }}
                </p>
                <p class="mt-1 text-sm">
                    Attendance Code: <span class="rounded bg-slate-800 px-2 py-0.5 font-mono font-bold text-emerald-400">{{ $attendance->attendance_code }}</span>
                </p>
            </div>
            <a href="{{ route('instructor.attendance.index') }}" class="btn-secondary">Back to Attendance</a>
        </div>

        @if ($attendance->status === 'open')
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-900/30 dark:text-emerald-200">
                This session is <strong>open</strong>. Students can mark their attendance using the code above.
                Students who have not marked within the session will be recorded as absent when you save.
            </div>
        @endif

        <form method="POST" action="{{ route('instructor.attendance.update', $attendance) }}">
            @csrf
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-semibold">Student Attendance ({{ $students->count() }})</h3>
                    <button class="btn-primary">Save Attendance</button>
                </div>
                <div class="card-body-flush">
                    <div class="table-responsive">
                        <table class="table-basic">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>School ID</th>
                                    <th>Time In</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $i => $student)
                                    @php
                                        $log = $logs->get($student->id);
                                        $current = $log?->status ?? 'absent';
                                    @endphp
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <p class="font-medium">{{ $student->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $student->email }}</p>
                                        </td>
                                        <td>{{ $student->school_id ?? '—' }}</td>
                                        <td class="text-xs">{{ $log?->time_in?->format('g:i A') ?? '—' }}</td>
                                        <td>
                                            <select name="statuses[{{ $student->id }}]" class="form-input w-32!">
                                                @foreach (['present', 'absent', 'late', 'excused'] as $status)
                                                    <option value="{{ $status }}" {{ $current === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-8 text-center text-slate-500">No enrolled students in this class.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button class="btn-primary">Save Attendance</button>
            </div>
        </form>
    </div>
@endsection
