@extends('layouts.app')

@section('title', 'Edit Course Program')
@section('header', 'Edit Course Program')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Edit {{ $program->code }}</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.programs.update', $program) }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Code *</label>
                            <input type="text" name="code" value="{{ old('code', $program->code) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Duration (Years) *</label>
                            <input type="number" name="duration_years" value="{{ old('duration_years', $program->duration_years) }}" min="1" max="6" class="form-input" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Program Name *</label>
                        <input type="text" name="name" value="{{ old('name', $program->name) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-input">{{ old('description', $program->description) }}</textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.programs.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Update Program</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
