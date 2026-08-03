@extends('layouts.app')

@section('title', 'Lessons')
@section('header', 'Lessons & Materials')

@section('content')
    <div class="card">
        <div class="card-header"><h3 class="text-base font-semibold">Available Lessons ({{ $lessons->total() }})</h3></div>
        <div class="card-body-flush">
            <div class="table-responsive">
                <table class="table-basic">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Subject</th>
                            <th>Class</th>
                            <th>Type</th>
                            <th>Instructor</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lessons as $lesson)
                            <tr>
                                <td class="font-medium">{{ $lesson->title }}</td>
                                <td>{{ $lesson->subject?->subject_code }}</td>
                                <td>{{ $lesson->schedule?->class_group }}</td>
                                <td><span class="badge bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ ucfirst($lesson->content_type) }}</span></td>
                                <td>{{ $lesson->instructor?->name }}</td>
                                <td>
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('student.lessons.show', $lesson) }}" class="btn-primary px-3! py-1.5! text-xs">Open</a>
                                        @if ($lesson->file_path)
                                            <a href="{{ asset('storage/'.$lesson->file_path) }}" target="_blank" class="btn-info px-3! py-1.5! text-xs">File</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-slate-500">No lessons available for your classes.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $lessons->links() }}
@endsection
