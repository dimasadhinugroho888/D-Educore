@extends('layouts.app')

@section('title', 'Attendance')
@section('header', 'Attendance Management')

@section('content')
    <div class="space-y-6">
        <!-- Open new session -->
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Open Attendance Session</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('instructor.attendance.open') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    @csrf
                    <div class="flex-1">
                        <label class="form-label">Class *</label>
                        <select name="schedule_id" class="form-input" required>
                            <option value="">Select a class...</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}" {{ old('schedule_id') == $schedule->id ? 'selected' : '' }}>
                                    {{ $schedule->class_group }} &mdash; {{ $schedule->subject?->subject_code }} ({{ $schedule->day_of_week }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Date *</label>
                        <input type="date" name="date_marked" value="{{ old('date_marked', now()->format('Y-m-d')) }}" class="form-input" required>
                    </div>
                    <button class="btn-primary">Open Session</button>
                </form>
            </div>
        </div>

        <!-- Filters -->
        <form method="GET" class="flex flex-col gap-2 sm:flex-row">
            <select name="schedule_id" class="form-input sm:w-64">
                <option value="">All Classes</option>
                @foreach ($schedules as $schedule)
                    <option value="{{ $schedule->id }}" {{ request('schedule_id') == $schedule->id ? 'selected' : '' }}>
                        {{ $schedule->class_group }} - {{ $schedule->subject?->subject_code }}
                    </option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}" class="form-input">
            <button class="btn-secondary">Filter</button>
        </form>

        <!-- Sessions list -->
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Attendance Sessions ({{ $attendance->total() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Code</th>
                                <th>Records</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($attendance as $session)
                                <tr>
                                    <td>{{ $session->schedule?->class_group }}</td>
                                    <td>{{ $session->schedule?->subject?->subject_code }}</td>
                                    <td>{{ $session->date_marked->format('M d, Y') }}</td>
                                    <td class="font-mono text-xs">{{ $session->attendance_code }}</td>
                                    <td>{{ $session->logs_count ?? $session->logs->count() }}</td>
                                    <td>
                                        <span class="badge {{ $session->status === 'open' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">
                                            {{ ucfirst($session->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('instructor.attendance.mark', $session) }}" class="btn-primary px-3! py-1.5! text-xs">Mark</a>
                                            @if ($session->status === 'open')
                                                <form method="POST" action="{{ route('instructor.attendance.close', $session) }}">
                                                    @csrf
                                                    <button class="btn-warning px-3! py-1.5! text-xs">Close</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-slate-500">No attendance sessions found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('partials.pagination', ['paginator' => $attendance])
    </div>
@endsection
