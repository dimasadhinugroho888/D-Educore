@extends('layouts.app')

@section('title', 'Exam Results')
@section('header', 'Exam Results')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold">{{ $exam->exam_title }}</h2>
                <p class="text-sm text-slate-500">{{ $exam->subject?->subject_title }} &middot; {{ $exam->schedule?->class_group }} &middot; {{ $exam->duration_minutes }} min</p>
            </div>
            <a href="{{ route('instructor.exams.index') }}" class="btn-secondary">Back to Exams</a>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Submissions</p>
                <p class="mt-1 text-2xl font-bold">{{ $stats['total'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Passed</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['passed'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Failed</p>
                <p class="mt-1 text-2xl font-bold text-rose-600">{{ $stats['failed'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Avg Score</p>
                <p class="mt-1 text-2xl font-bold text-cyan-600">{{ $stats['avg'] }}%</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Student Results ({{ $results->total() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>School ID</th>
                                <th>Score</th>
                                <th>Percentage</th>
                                <th>Status</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($results as $result)
                                <tr>
                                    <td class="font-medium">{{ $result->student?->name }}</td>
                                    <td class="text-xs">{{ $result->student?->school_id ?? '—' }}</td>
                                    <td>{{ $result->score }} / {{ $result->max_marks }}</td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-700">
                                                <div class="h-full rounded-full {{ $result->percentage >= $exam->passing_score ? 'bg-emerald-500' : 'bg-rose-500' }}" style="width: {{ min(100, $result->percentage) }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold">{{ $result->percentage }}%</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $result->status === 'passed' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-200' }}">
                                            {{ ucfirst($result->status) }}
                                        </span>
                                    </td>
                                    <td class="text-xs">{{ $result->submitted_at?->format('M d, Y g:i A') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-8 text-center text-slate-500">No submissions yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{ $results->links() }}
    </div>
@endsection
