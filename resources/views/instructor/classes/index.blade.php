@extends('layouts.app')

@section('title', 'My Classes')
@section('header', 'My Classes')

@section('content')
    <div class="space-y-6">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Classes I Teach ({{ $classes->count() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Class Group</th>
                                <th>Schedule</th>
                                <th>Room</th>
                                <th>Students</th>
                                <th>Exams</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($classes as $class)
                                <tr>
                                    <td>
                                        <p class="font-medium">{{ $class->subject?->subject_title }}</p>
                                        <p class="text-xs text-slate-500">{{ $class->subject?->subject_code }}</p>
                                    </td>
                                    <td class="font-semibold">{{ $class->class_group }}</td>
                                    <td class="text-xs">{{ $class->day_of_week }} {{ \Carbon\Carbon::parse($class->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($class->end_time)->format('g:i A') }}</td>
                                    <td>{{ $class->room_number }}</td>
                                    <td>{{ $class->enrollments->count() }}</td>
                                    <td>{{ $class->exams->count() }}</td>
                                    <td>
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('instructor.classes.show', $class) }}" class="btn-secondary px-3! py-1.5! text-xs">Details</a>
                                            <a href="{{ route('instructor.classes.roster', $class) }}" class="btn-primary px-3! py-1.5! text-xs">Roster</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-slate-500">You have no assigned classes.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
