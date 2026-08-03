@extends('layouts.app')

@section('title', 'Announcements')
@section('header', 'Announcements')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-end">
            <a href="{{ route('admin.announcements.create') }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Post Announcement
            </a>
        </div>

        <div class="space-y-4">
            @forelse ($announcements as $announcement)
                <div class="card">
                    <div class="card-body">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-semibold">{{ $announcement->title }}</h3>
                                    <span class="badge bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-200">{{ ucwords(str_replace('_', ' ', $announcement->target_audience)) }}</span>
                                    @if ($announcement->class_group)
                                        <span class="badge bg-cyan-100 text-cyan-700 dark:bg-cyan-900 dark:text-cyan-200">{{ $announcement->class_group }}</span>
                                    @endif
                                </div>
                                <p class="mt-2 whitespace-pre-line text-sm text-slate-600 dark:text-slate-300">{{ $announcement->content }}</p>
                                <div class="mt-3 flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                    <span>By {{ $announcement->postedBy?->name }}</span>
                                    <span>{{ $announcement->created_at->format('M d, Y g:i A') }}</span>
                                    @if ($announcement->file_path)
                                        <a href="{{ asset('storage/'.$announcement->file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-primary-600 hover:underline">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                            {{ $announcement->file_name }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn-secondary px-3! py-1.5! text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger px-3! py-1.5! text-xs">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card card-body text-center text-slate-500">No announcements posted yet.</div>
            @endforelse
        </div>

        {{ $announcements->links() }}
    </div>
@endsection
