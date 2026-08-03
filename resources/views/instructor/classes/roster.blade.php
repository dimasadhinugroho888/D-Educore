@extends('layouts.app')

@section('title', 'Student Roster')
@section('header', 'Student Roster')

@section('content')
    <div class="space-y-6">
        <div class="card">
            <div class="card-header flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-base font-semibold">{{ $schedule->class_group }} - {{ $schedule->subject?->subject_code }} ({{ $students->count() }} students)</h3>
                <a href="{{ route('instructor.classes.show', $schedule) }}" class="btn-secondary px-3! py-1.5! text-xs">Back to Class</a>
            </div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>School ID</th>
                                <th>Course</th>
                                <th>Year / Block</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $i => $student)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        <p class="font-medium">{{ $student->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $student->email }}</p>
                                    </td>
                                    <td>{{ $student->school_id ?? '—' }}</td>
                                    <td>{{ $student->courseProgram?->code ?? '—' }}</td>
                                    <td>{{ $student->year_level ?? '—' }}{{ $student->block ? '-'.$student->block : '' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-8 text-center text-slate-500">No approved students in this class.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
