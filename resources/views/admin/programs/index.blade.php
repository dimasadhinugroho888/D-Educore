@extends('layouts.app')

@section('title', 'Course Programs')
@section('header', 'Course Programs')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between">
            <p class="text-sm text-slate-500">{{ $programs->count() }} program(s)</p>
            <a href="{{ route('admin.programs.create') }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Program
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($programs as $program)
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="badge bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-200">{{ $program->code }}</span>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.programs.edit', $program) }}" class="btn-secondary px-2.5! py-1! text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" onsubmit="return confirm('Delete this program?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger px-2.5! py-1! text-xs">Delete</button>
                                </form>
                            </div>
                        </div>
                        <h3 class="text-base font-semibold">{{ $program->name }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $program->description ?: 'No description.' }}</p>
                        <div class="mt-4 flex gap-4 text-sm">
                            <span class="text-slate-500">{{ $program->duration_years }} year(s)</span>
                            <span class="text-slate-500">{{ $program->students_count }} students</span>
                            <span class="text-slate-500">{{ $program->subjects_count }} subjects</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card card-body col-span-full text-center text-slate-500">No course programs yet.</div>
            @endforelse
        </div>
    </div>
@endsection
