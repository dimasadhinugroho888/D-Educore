@extends('layouts.app')

@section('title', 'Add Course Program')
@section('header', 'Add Course Program')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">New Course Program</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.programs.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Code *</label>
                            <input type="text" name="code" value="{{ old('code') }}" class="form-input" placeholder="e.g. BSIT" required>
                        </div>
                        <div>
                            <label class="form-label">Duration (Years) *</label>
                            <input type="number" name="duration_years" value="{{ old('duration_years', 4) }}" min="1" max="6" class="form-input" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Program Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-input">{{ old('description') }}</textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.programs.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Create Program</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
