@extends('layouts.app')

@section('title', 'Subjects')
@section('header', 'Subjects')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('admin.subjects.create') }}" class="btn-primary w-fit">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Subject
            </a>
            <form method="GET" class="flex flex-col gap-2 sm:flex-row">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code or title..." class="form-input sm:w-64">
                <select name="course_program_id" class="form-input sm:w-48" onchange="this.form.submit()">
                    <option value="">All Programs</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course_program_id') == $course->id ? 'selected' : '' }}>{{ $course->code }}</option>
                    @endforeach
                </select>
                <button class="btn-secondary">Filter</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">All Subjects ({{ $subjects->total() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Title</th>
                                <th>Program</th>
                                <th>Units</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($subjects as $subject)
                                <tr>
                                    <td class="font-mono text-xs font-semibold">{{ $subject->subject_code }}</td>
                                    <td>{{ $subject->subject_title }}</td>
                                    <td>{{ $subject->courseProgram?->code ?? '—' }}</td>
                                    <td>{{ $subject->units }}</td>
                                    <td>
                                        <span class="badge {{ $subject->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">
                                            {{ ucfirst($subject->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn-secondary px-3! py-1.5! text-xs">Edit</a>
                                            <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" onsubmit="return confirm('Delete {{ $subject->subject_code }}?')">
                                                @csrf @method('DELETE')
                                                <button class="btn-danger px-3! py-1.5! text-xs">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-8 text-center text-slate-500">No subjects found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('partials.pagination', ['paginator' => $subjects])
    </div>
@endsection
