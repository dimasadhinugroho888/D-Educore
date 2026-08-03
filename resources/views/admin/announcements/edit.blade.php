@extends('layouts.app')

@section('title', 'Edit Announcement')
@section('header', 'Edit Announcement')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Edit Announcement</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data" class="space-y-4" x-data="{ audience: '{{ old('target_audience', $announcement->target_audience) }}' }">
                    @csrf @method('PUT')
                    <div>
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" value="{{ old('title', $announcement->title) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Content *</label>
                        <textarea name="content" rows="5" class="form-input" required>{{ old('content', $announcement->content) }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Target Audience *</label>
                            <select name="target_audience" x-model="audience" class="form-input">
                                <option value="all">All Users</option>
                                <option value="students">Students Only</option>
                                <option value="instructors">Instructors Only</option>
                                <option value="specific_class">Specific Class</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Class Group (if specific)</label>
                            <input type="text" name="class_group" value="{{ old('class_group', $announcement->class_group) }}" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Replace Attachment</label>
                        <input type="file" name="file" class="form-input">
                        @if ($announcement->file_path)
                            <p class="mt-1 text-xs text-slate-500">Current: {{ $announcement->file_name }}</p>
                        @endif
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.announcements.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Update Announcement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
