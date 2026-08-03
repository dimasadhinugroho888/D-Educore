@extends('layouts.app')

@section('title', 'Class Files')
@section('header', 'Class Files')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-end">
            <a href="{{ route('instructor.class-files.create') }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Upload File
            </a>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Uploaded Files ({{ $files->total() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>File</th>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Type</th>
                                <th>Size</th>
                                <th>Uploaded</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($files as $file)
                                <tr>
                                    <td class="max-w-xs">
                                        <p class="truncate font-medium">{{ $file->file_name }}</p>
                                        @if ($file->lesson_title)
                                            <p class="text-xs text-slate-500">{{ $file->lesson_title }}</p>
                                        @endif
                                    </td>
                                    <td>{{ $file->subject?->subject_code }}</td>
                                    <td>{{ $file->schedule?->class_group }}</td>
                                    <td><span class="badge bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ strtoupper($file->file_type) }}</span></td>
                                    <td>{{ $file->file_size ? round($file->file_size / 1024).' KB' : '—' }}</td>
                                    <td class="text-xs">{{ $file->uploaded_at?->format('M d, Y') }}</td>
                                    <td>
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ asset('storage/'.$file->file_path) }}" target="_blank" class="btn-info px-3! py-1.5! text-xs">Download</a>
                                            <form method="POST" action="{{ route('instructor.class-files.destroy', $file) }}" onsubmit="return confirm('Delete this file?')">
                                                @csrf @method('DELETE')
                                                <button class="btn-danger px-3! py-1.5! text-xs">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-slate-500">No files uploaded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('partials.pagination', ['paginator' => $files])
    </div>
@endsection
