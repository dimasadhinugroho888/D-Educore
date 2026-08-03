@extends('layouts.app')

@section('title', 'User Management')
@section('header', 'User Management')

@section('content')
    <div class="space-y-6">
        <!-- Actions -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('admin.users.create') }}" class="btn-primary">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add User
                </a>
                <button x-data @click="$refs.importModal.showModal()" class="btn-secondary ml-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    Import CSV
                </button>
            </div>

            <!-- Filters -->
            <form method="GET" class="flex flex-col gap-2 sm:flex-row">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, ID..."
                       class="form-input sm:w-64">
                <select name="role" class="form-input sm:w-40" onchange="this.form.submit()">
                    <option value="all">All Roles</option>
                    @foreach (['super_admin', 'clerk', 'instructor', 'student'] as $r)
                        <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $r)) }}</option>
                    @endforeach
                </select>
                <button class="btn-secondary">Filter</button>
            </form>
        </div>

        <!-- Users table -->
        <div class="card">
            <div class="card-header"><h3 class="text-base font-semibold">All Users ({{ $users->total() }})</h3></div>
            <div class="card-body-flush">
                <div class="table-responsive">
                    <table class="table-basic">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>School ID</th>
                                <th>Role</th>
                                <th>Course / Class</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            @if ($user->avatar)
                                                <img src="{{ asset('storage/'.$user->avatar) }}" class="h-8 w-8 rounded-full object-cover" alt="">
                                            @else
                                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-600 text-xs font-bold text-white">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-medium">{{ $user->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->school_id ?? '—' }}</td>
                                    <td><span class="badge bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-200">{{ ucwords(str_replace('_', ' ', $user->role)) }}</span></td>
                                    <td>
                                        @if ($user->courseProgram)
                                            <span class="text-xs">{{ $user->courseProgram->code }}</span>
                                        @endif
                                        @if ($user->class_group)
                                            <span class="text-xs text-slate-500">{{ $user->class_group }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $user->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-200' }}">
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </td>
                                    <td class="text-xs">{{ $user->last_login_at?->format('M d, Y H:i') ?? 'Never' }}</td>
                                    <td>
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-secondary px-3! py-1.5! text-xs">Edit</a>
                                            @if (! $user->is(auth()->user()))
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                      onsubmit="return confirm('Delete {{ $user->name }}? This will remove all related records.')">
                                                    @csrf @method('DELETE')
                                                    <button class="btn-danger px-3! py-1.5! text-xs">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-slate-500">No users found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('partials.pagination', ['paginator' => $users])

        <!-- Import modal -->
        <dialog ref="importModal" class="rounded-xl border border-slate-200 bg-white p-0 shadow-xl dark:border-slate-700 dark:bg-slate-800" @keydown.escape.window="$refs.importModal.close()">
            <div class="card-header flex items-center justify-between">
                <h3 class="text-base font-semibold">Import Users from CSV</h3>
                <button @click="$refs.importModal.close()" class="text-slate-500 hover:text-slate-700 dark:hover:text-slate-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="card-body">
                <p class="mb-3 text-sm text-slate-500">
                    Expected columns: <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs dark:bg-slate-700">name, email, password, role, school_id, course_program, year_level, block, gender, class_group</code>
                </p>
                <form method="POST" action="{{ route('admin.users.import') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="file" name="csv_file" accept=".csv,.txt" class="form-input" required>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="$refs.importModal.close()" class="btn-secondary">Cancel</button>
                        <button class="btn-primary">Import</button>
                    </div>
                </form>
            </div>
        </dialog>
    </div>
@endsection
