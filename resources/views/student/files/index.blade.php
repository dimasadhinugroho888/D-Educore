@extends('layouts.app')

@section('title', 'Class Files')
@section('header', 'Class Files')

@section('content')
    <div class="card">
        <div class="card-header"><h3 class="text-base font-semibold">Downloadable Files ({{ $files->total() }})</h3></div>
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
                            <th>Instructor</th>
                            <th class="text-right">Action</th>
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
                                <td>{{ $file->instructor?->name }}</td>
                                <td>
                                    <div class="flex justify-end">
                                        <a href="{{ asset('storage/'.$file->file_path) }}" target="_blank" class="btn-primary px-3! py-1.5! text-xs">Download</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-8 text-center text-slate-500">No files available for your classes.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $files->links() }}
@endsection
