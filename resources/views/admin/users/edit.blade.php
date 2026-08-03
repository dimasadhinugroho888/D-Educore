@extends('layouts.app')

@section('title', 'Edit User')
@section('header', 'Edit User')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">Edit {{ $user->name }}</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4" x-data="{ role: '{{ old('role', $user->role) }}' }">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">School ID</label>
                            <input type="text" name="school_id" value="{{ old('school_id', $user->school_id) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">New Password (leave blank to keep)</label>
                            <input type="password" name="password" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Role *</label>
                            <select name="role" x-model="role" class="form-input" {{ $user->is(auth()->user()) ? 'disabled' : '' }}>
                                @foreach (['student', 'instructor', 'clerk', 'super_admin'] as $r)
                                    <option value="{{ $r }}" {{ old('role', $user->role) === $r ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $r)) }}</option>
                                @endforeach
                            </select>
                            @if ($user->is(auth()->user()))
                                <input type="hidden" name="role" value="{{ $user->role }}">
                            @endif
                        </div>

                        <template x-if="role === 'student'">
                            <div class="grid grid-cols-1 gap-4 sm:col-span-2 sm:grid-cols-3">
                                <div>
                                    <label class="form-label">Course Program</label>
                                    <select name="course_program_id" class="form-input">
                                        <option value="">None</option>
                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}" {{ old('course_program_id', $user->course_program_id) == $course->id ? 'selected' : '' }}>{{ $course->code }} - {{ $course->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Year Level</label>
                                    <select name="year_level" class="form-input">
                                        <option value="">None</option>
                                        @for ($i = 1; $i <= 6; $i++)
                                            <option value="{{ $i }}" {{ old('year_level', $user->year_level) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Block</label>
                                    <input type="text" name="block" value="{{ old('block', $user->block) }}" class="form-input">
                                </div>
                            </div>
                        </template>

                        <div>
                            <label class="form-label">Class Group</label>
                            <input type="text" name="class_group" value="{{ old('class_group', $user->class_group) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-input">
                                <option value="">None</option>
                                <option value="Male" {{ old('gender', $user->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $user->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $user->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-input">
                                <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="form-label">Address</label>
                            <textarea name="address" rows="2" class="form-input">{{ old('address', $user->address) }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
