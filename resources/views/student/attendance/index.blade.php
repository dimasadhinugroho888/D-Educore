@extends('layouts.app')

@section('title', 'Attendance')
@section('header', 'Attendance')

@section('content')
    <div class="space-y-6">
        <!-- Summary -->
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Present</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $summary['present'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Late</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $summary['late'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Absent</p>
                <p class="mt-1 text-2xl font-bold text-rose-600">{{ $summary['absent'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Excused</p>
                <p class="mt-1 text-2xl font-bold text-cyan-600">{{ $summary['excused'] }}</p>
            </div>
        </div>

        <!-- Mark attendance -->
        @if ($openSessions->isNotEmpty())
            <div class="card">
                <div class="card-header"><h3 class="text-base font-semibold">Mark Attendance</h3></div>
                <div class="card-body">
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        @foreach ($openSessions as $session)
                            <div class="rounded-lg border border-emerald-200 p-4 dark:border-emerald-900">
                                <p class="font-semibold">{{ $session->schedule?->subject?->subject_title }}</p>
                                <p class="text-xs text-slate-500">{{ $session->schedule?->class_group }} &middot; {{ $session->date_marked->format('M d, Y') }}</p>
                                <form method="POST" action="{{ route('student.attendance.verify') }}" class="mt-3 flex gap-2">
                                    @csrf
                                    <input type="hidden" name="attendance_id" value="{{ $session->id }}">
                                    <input type="text" name="code" placeholder="Enter code" class="form-input font-mono uppercase" required>
                                    <button class="btn-success shrink-0">Verify</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- History -->
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Attendance History</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Time In</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $log)
                                <tr>
                                    <td>{{ $log->attendance?->date_marked?->format('M d, Y') }}</td>
                                    <td>{{ $log->attendance?->schedule?->subject?->subject_code }}</td>
                                    <td>{{ $log->attendance?->schedule?->class_group }}</td>
                                    <td class="text-xs">{{ $log->time_in?->format('g:i A') ?? '—' }}</td>
                                    <td>
                                        <span class="badge
                                            {{ $log->status === 'present' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' :
                                               ($log->status === 'late' ? 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-200' :
                                               ($log->status === 'excused' ? 'bg-cyan-100 text-cyan-700 dark:bg-cyan-900 dark:text-cyan-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-200')) }}">
                                            {{ ucfirst($log->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-8 text-center text-slate-500">No attendance records yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{ $logs->links() }}
    </div>
@endsection
