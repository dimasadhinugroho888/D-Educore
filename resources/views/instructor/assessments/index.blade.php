@extends('layouts.app')

@section('title', 'Assessments')
@section('header', 'Assessments')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-end">
            <a href="{{ route('instructor.assessments.create') }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Assessment
            </a>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Assessments ({{ $assessments->total() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Type</th>
                                <th>Module</th>
                                <th>Schedule</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($assessments as $assessment)
                                <tr>
                                    <td class="font-medium">{{ $assessment->title }}</td>
                                    <td>{{ $assessment->subject?->subject_code }}</td>
                                    <td>{{ $assessment->schedule?->class_group }}</td>
                                    <td><span class="badge bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ ucfirst($assessment->type) }}</span></td>
                                    <td>{{ $assessment->module_number ?? '—' }}</td>
                                    <td class="text-xs">
                                        @if ($assessment->start_time)
                                            {{ $assessment->start_time->format('M d, g:i A') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $assessment->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : ($assessment->status === 'draft' ? 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-200') }}">
                                            {{ ucfirst($assessment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('instructor.assessments.edit', $assessment) }}" class="btn-secondary px-3! py-1.5! text-xs">Edit</a>
                                            <form method="POST" action="{{ route('instructor.assessments.destroy', $assessment) }}" onsubmit="return confirm('Delete this assessment?')">
                                                @csrf @method('DELETE')
                                                <button class="btn-danger px-3! py-1.5! text-xs">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="py-8 text-center text-slate-500">No assessments created yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('partials.pagination', ['paginator' => $assessments])
    </div>
@endsection
