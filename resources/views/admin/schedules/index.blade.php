@extends('layouts.app')

@section('title', 'Schedules')
@section('header', 'Schedules')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('admin.schedules.create') }}" class="btn-primary w-fit">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Schedule
            </a>
            <form method="GET" class="flex flex-col gap-2 sm:flex-row">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search room, class..." class="form-input sm:w-56">
                <select name="day" class="form-input sm:w-36" onchange="this.form.submit()">
                    <option value="">All Days</option>
                    @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $d)
                        <option value="{{ $d }}" {{ request('day') === $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
                <button class="btn-secondary">Filter</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">All Schedules ({{ $schedules->total() }})</h3></div>
            <div class="card-body-flush">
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
                                <th>Students</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($schedules as $schedule)
                                <tr>
                                    <td class="font-medium">{{ $schedule->class_group }}</td>
                                    <td>{{ $schedule->subject?->subject_code ?? '—' }}</td>
                                    <td>{{ $schedule->instructor?->name ?? '—' }}</td>
                                    <td>{{ $schedule->day_of_week }}</td>
                                    <td class="text-xs">{{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}</td>
                                    <td class="font-mono text-xs">{{ $schedule->room_number }}</td>
                                    <td>{{ $schedule->enrollments_count ?? $schedule->enrollments->where('status', 'approved')->count() }}</td>
                                    <td>
                                        <span class="badge {{ $schedule->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">
                                            {{ ucfirst($schedule->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn-secondary px-3! py-1.5! text-xs">Edit</a>
                                            <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" onsubmit="return confirm('Delete this schedule? Related enrollments will be removed.')">
                                                @csrf @method('DELETE')
                                                <button class="btn-danger px-3! py-1.5! text-xs">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="py-8 text-center text-slate-500">No schedules found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('partials.pagination', ['paginator' => $schedules])
    </div>
@endsection
