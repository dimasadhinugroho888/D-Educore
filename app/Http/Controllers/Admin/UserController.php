<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseProgram;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('courseProgram')->when($request->role && $request->role !== 'all', function ($q) use ($request) {
            return $q->where('role', $request->role);
        })->when($request->search, function ($q) use ($request) {
            return $q->where(function ($query) use ($request) {
                $query->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
                    ->orWhere('school_id', 'like', "%{$request->search}%")
                    ->orWhere('class_group', 'like', "%{$request->search}%");
            });
        });

        $users = $query->latest()->paginate(15)->withQueryString();
        $courses = CourseProgram::orderBy('code')->get();

        return view('admin.users.index', compact('users', 'courses'));
    }

    public function create(): View
    {
        $courses = CourseProgram::orderBy('code')->get();

        return view('admin.users.create', compact('courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        $data['password'] = Hash::make($request->password);

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        $courses = CourseProgram::orderBy('code')->get();

        return view('admin.users.edit', compact('user', 'courses'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validateData($request, $user);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->isSuperAdmin() && User::where('role', 'super_admin')->count() <= 1) {
            return back()->with('error', 'Cannot delete the last super admin account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $file = $request->file('csv_file');
        $rows = array_map('str_getcsv', file($file->getRealPath()));

        if (empty($rows)) {
            return back()->with('error', 'The CSV file is empty.');
        }

        $header = array_map('strtolower', array_map('trim', array_shift($rows)));

        $imported = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            if (count($row) < 2) {
                $skipped++;
                continue;
            }

            $record = array_combine($header, $row);

            $email = trim($record['email'] ?? '');
            $name = trim($record['name'] ?? $record['fullname'] ?? '');

            if (empty($email) || empty($name)) {
                $skipped++;
                continue;
            }

            if (User::where('email', $email)->exists()) {
                $skipped++;
                continue;
            }

            $course = CourseProgram::where('code', trim($record['course_program'] ?? ''))->first();

            $password = trim($record['password'] ?? 'password123');

            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => trim($record['role'] ?? 'student'),
                'school_id' => trim($record['school_id'] ?? '') ?: null,
                'course_program_id' => $course?->id,
                'year_level' => $record['year_level'] ?? null,
                'block' => trim($record['block'] ?? '') ?: null,
                'gender' => trim($record['gender'] ?? '') ?: null,
                'class_group' => trim($record['class_group'] ?? '') ?: null,
                'status' => 'active',
            ]);

            $imported++;
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Imported {$imported} users".($skipped ? ", skipped {$skipped}" : '').'.');
    }

    protected function validateData(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.($user?->id ?? 'NULL')],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:super_admin,clerk,instructor,student'],
            'school_id' => ['nullable', 'string', 'max:50', 'unique:users,school_id,'.($user?->id ?? 'NULL')],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'class_group' => ['nullable', 'string', 'max:50'],
            'course_program_id' => ['nullable', 'exists:course_programs,id'],
            'year_level' => ['nullable', 'integer', 'min:1', 'max:6'],
            'block' => ['nullable', 'string', 'max:10'],
            'gender' => ['nullable', 'in:Male,Female,Other'],
            'status' => ['required', 'in:active,inactive,suspended'],
        ]);
    }
}
