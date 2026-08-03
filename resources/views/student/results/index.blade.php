@extends('layouts.app')

@section('title', 'My Results')
@section('header', 'My Results')

@section('content')
    <div class="space-y-6">
        <!-- Summary -->
        <div class="grid grid-cols-3 gap-4">
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Exams Taken</p>
                <p class="mt-1 text-2xl font-bold text-primary-600">{{ $summary['total'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Passed</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $summary['passed'] }}</p>
            </div>
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase text-slate-500">Average</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $summary['avg'] }}%</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Exam Results</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Exam</th>
                                <th>Subject</th>
                                <th>Score</th>
                                <th>Percentage</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($results as $result)
                                <tr>
                                    <td class="font-medium">{{ $result->exam?->exam_title }}</td>
                                    <td>{{ $result->exam?->subject?->subject_code }}</td>
                                    <td>{{ $result->score }} / {{ $result->max_marks }}</td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                                <div class="h-full rounded-full {{ $result->status === 'passed' ? 'bg-emerald-500' : 'bg-rose-500' }}" style="width: {{ $result->percentage }}%"></div>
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
                                    <td>
                                        <div class="flex justify-end">
                                            <a href="{{ route('student.results.show', $result) }}" class="btn-secondary px-3! py-1.5! text-xs">Details</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-slate-500">No exam results yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{ $results->links() }}
    </div>
@endsection
