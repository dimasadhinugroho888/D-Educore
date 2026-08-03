@extends('layouts.app')

@section('title', 'Lessons')
@section('header', 'Lessons & Materials')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-end">
            <a href="{{ route('instructor.lessons.create') }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Upload Lesson
            </a>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">My Lessons ({{ $lessons->total() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Type</th>
                                <th>Duration</th>
                                <th>Uploaded</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lessons as $lesson)
                                <tr>
                                    <td class="font-medium">{{ $lesson->title }}</td>
                                    <td>{{ $lesson->subject?->subject_code }}</td>
                                    <td>{{ $lesson->schedule?->class_group }}</td>
                                    <td><span class="badge bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ ucfirst($lesson->content_type) }}</span></td>
                                    <td>{{ $lesson->duration_minutes ? $lesson->duration_minutes.' min' : '—' }}</td>
                                    <td class="text-xs">{{ $lesson->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('instructor.lessons.show', $lesson) }}" class="btn-secondary px-3! py-1.5! text-xs">View</a>
                                            <a href="{{ route('instructor.lessons.edit', $lesson) }}" class="btn-secondary px-3! py-1.5! text-xs">Edit</a>
                                            @if ($lesson->file_path)
                                                <a href="{{ asset('storage/'.$lesson->file_path) }}" target="_blank" class="btn-info px-3! py-1.5! text-xs">File</a>
                                            @endif
                                            <form method="POST" action="{{ route('instructor.lessons.destroy', $lesson) }}" onsubmit="return confirm('Delete this lesson?')">
                                                @csrf @method('DELETE')
                                                <button class="btn-danger px-3! py-1.5! text-xs">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-slate-500">No lessons uploaded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('partials.pagination', ['paginator' => $lessons])
    </div>
@endsection
