@extends('layouts.app')

@section('title', 'Add User')
@section('header', 'Add User')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">New User</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4" x-data="{ role: '{{ old('role', 'student') }}' }">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">School ID</label>
                            <input type="text" name="school_id" value="{{ old('school_id') }}" class="form-input" placeholder="e.g. 2023-70342">
                        </div>
                        <div>
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Confirm Password *</label>
                            <input type="password" name="password_confirmation" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Role *</label>
                            <select name="role" x-model="role" class="form-input" required>
                                @foreach (['student', 'instructor', 'clerk', 'super_admin'] as $r)
                                    <option value="{{ $r }}" {{ old('role') === $r ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $r)) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <template x-if="role === 'student'">
                            <div class="grid grid-cols-1 gap-4 sm:col-span-2 sm:grid-cols-3">
                                <div>
                                    <label class="form-label">Course Program</label>
                                    <select name="course_program_id" class="form-input">
                                        <option value="">None</option>
                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}" {{ old('course_program_id') == $course->id ? 'selected' : '' }}>{{ $course->code }} - {{ $course->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Year Level</label>
                                    <select name="year_level" class="form-input">
                                        <option value="">None</option>
                                        @for ($i = 1; $i <= 6; $i++)
                                            <option value="{{ $i }}" {{ old('year_level') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Block</label>
                                    <input type="text" name="block" value="{{ old('block') }}" class="form-input">
                                </div>
                            </div>
                        </template>

                        <div>
                            <label class="form-label">Class Group</label>
                            <input type="text" name="class_group" value="{{ old('class_group') }}" class="form-input" placeholder="e.g. BSCS-3C">
                        </div>
                        <div>
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-input">
                                <option value="">None</option>
                                <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-input">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="form-label">Address</label>
                            <textarea name="address" rows="2" class="form-input">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
