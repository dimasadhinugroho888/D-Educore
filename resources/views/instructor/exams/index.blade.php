@extends('layouts.app')

@section('title', 'My Exams')
@section('header', 'My Exams')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-end">
            <a href="{{ route('instructor.exams.create') }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Exam
            </a>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">My Exams ({{ $exams->total() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Duration</th>
                                <th>Questions</th>
                                <th>Passing</th>
                                <th>Submissions</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($exams as $exam)
                                <tr>
                                    <td class="font-medium">{{ $exam->exam_title }}</td>
                                    <td>{{ $exam->subject?->subject_code }}</td>
                                    <td>{{ $exam->duration_minutes }} min</td>
                                    <td>{{ $exam->questions_count }}</td>
                                    <td>{{ $exam->passing_score }}%</td>
                                    <td>{{ $exam->exam_results_count }}</td>
                                    <td>
                                        <span class="badge
                                            {{ $exam->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' :
                                               ($exam->status === 'draft' ? 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-200') }}">
                                            {{ ucfirst($exam->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('instructor.exams.results', $exam) }}" class="btn-info px-3! py-1.5! text-xs">Results</a>
                                            <a href="{{ route('instructor.exams.questions.index', $exam) }}" class="btn-secondary px-3! py-1.5! text-xs">Questions</a>
                                            <a href="{{ route('instructor.exams.edit', $exam) }}" class="btn-secondary px-3! py-1.5! text-xs">Edit</a>
                                            <form method="POST" action="{{ route('instructor.exams.toggle', $exam) }}">
                                                @csrf
                                                <button class="btn-info px-3! py-1.5! text-xs">
                                                    {{ $exam->status === 'active' ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('instructor.exams.destroy', $exam) }}" onsubmit="return confirm('Delete this exam and all its questions/results?')">
                                                @csrf @method('DELETE')
                                                <button class="btn-danger px-3! py-1.5! text-xs">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="py-8 text-center text-slate-500">No exams yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('partials.pagination', ['paginator' => $exams])
    </div>
@endsection
