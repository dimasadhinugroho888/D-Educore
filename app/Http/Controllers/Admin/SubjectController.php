<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseProgram;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Subject::with('courseProgram')->when($request->search, function ($q) use ($request) {
            return $q->where(function ($query) use ($request) {
                $query->where('subject_code', 'like', "%{$request->search}%")
                    ->orWhere('subject_title', 'like', "%{$request->search}%");
            });
        })->when($request->course_program_id, function ($q) use ($request) {
            return $q->where('course_program_id', $request->course_program_id);
        });

        $subjects = $query->latest()->paginate(15)->withQueryString();
        $courses = CourseProgram::orderBy('code')->get();

        return view('admin.subjects.index', compact('subjects', 'courses'));
    }

    public function create(): View
    {
        $courses = CourseProgram::orderBy('code')->get();

        return view('admin.subjects.create', compact('courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        Subject::create($this->validateData($request));

        return redirect()->route('admin.subjects.index')->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject): View
    {
        $courses = CourseProgram::orderBy('code')->get();

        return view('admin.subjects.edit', compact('subject', 'courses'));
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $subject->update($this->validateData($request, $subject));

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted successfully.');
    }

    protected function validateData(Request $request, ?Subject $subject = null): array
    {
        return $request->validate([
            'subject_code' => ['required', 'string', 'max:20', 'unique:subjects,subject_code,'.($subject?->id ?? 'NULL')],
            'subject_title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'units' => ['required', 'integer', 'min:1', 'max:10'],
            'course_program_id' => ['nullable', 'exists:course_programs,id'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
