@extends('layouts.app')

@section('title', 'My Exams')
@section('header', 'My Exams')

@section('content')
    <div class="card">
        <div class="card-header"><h3 class="text-base font-semibold">Available Exams</h3></div>
        <div class="card-body-flush">
            <div class="table-responsive">
                <table class="table-basic">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Subject</th>
                            <th>Class</th>
                            <th>Duration</th>
                            <th>Questions</th>
                            <th>Availability</th>
                            <th>My Result</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($exams as $exam)
                            @php $myResult = $exam->examResults->first(); @endphp
                            <tr>
                                <td class="font-medium">{{ $exam->exam_title }}</td>
                                <td>{{ $exam->subject?->subject_code }}</td>
                                <td>{{ $exam->schedule?->class_group }}</td>
                                <td>{{ $exam->duration_minutes }} min</td>
                                <td>{{ $exam->total_questions }}</td>
                                <td>
                                    @if ($exam->isAvailable())
                                        <span class="badge bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200">Available</span>
                                    @else
                                        <span class="badge bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                                            {{ $exam->status === 'active' ? 'Not in window' : ucfirst($exam->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($myResult)
                                        <span class="badge {{ $myResult->status === 'passed' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-200' }}">
                                            {{ $myResult->percentage }}%
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">Not taken</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex justify-end gap-2">
                                        @if ($myResult)
                                            <a href="{{ route('student.results.show', $myResult) }}" class="btn-secondary px-3! py-1.5! text-xs">Result</a>
                                            @if ($exam->allow_retake && $exam->isAvailable() && $myResult->status === 'failed')
                                                <a href="{{ route('student.exams.take', $exam) }}" class="btn-primary px-3! py-1.5! text-xs">Retake</a>
                                            @endif
                                        @elseif ($exam->isAvailable())
                                            <a href="{{ route('student.exams.take', $exam) }}" class="btn-primary px-3! py-1.5! text-xs">Take Exam</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="py-8 text-center text-slate-500">No exams available for your classes.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $exams->links() }}
@endsection
