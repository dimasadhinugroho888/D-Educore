<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseProgramController extends Controller
{
    public function index(): View
    {
        $programs = CourseProgram::withCount('students', 'subjects')->orderBy('code')->get();

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        CourseProgram::create($this->validateData($request));

        return redirect()->route('admin.programs.index')->with('success', 'Course program created successfully.');
    }

    public function edit(CourseProgram $program): View
    {
        return view('admin.programs.edit', compact('program'));
    }

    public function update(Request $request, CourseProgram $program): RedirectResponse
    {
        $program->update($this->validateData($request, $program));

        return redirect()->route('admin.programs.index')->with('success', 'Course program updated successfully.');
    }

    public function destroy(CourseProgram $program): RedirectResponse
    {
        if ($program->students()->count() > 0 || $program->subjects()->count() > 0) {
            return back()->with('error', 'Cannot delete a course program that has students or subjects assigned.');
        }

        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Course program deleted successfully.');
    }

    protected function validateData(Request $request, ?CourseProgram $program = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:course_programs,code,'.($program?->id ?? 'NULL')],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_years' => ['required', 'integer', 'min:1', 'max:6'],
        ]);
    }
}
