<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Schedule::with('subject', 'instructor', 'enrollments')
            ->when($request->search, function ($q) use ($request) {
                return $q->where(function ($query) use ($request) {
                    $query->where('room_number', 'like', "%{$request->search}%")
                        ->orWhere('class_group', 'like', "%{$request->search}%")
                        ->orWhere('academic_year', 'like', "%{$request->search}%");
                });
            })->when($request->day, function ($q) use ($request) {
                return $q->where('day_of_week', $request->day);
            });

        $schedules = $query->latest()->paginate(15)->withQueryString();
        $subjects = Subject::where('status', 'active')->orderBy('subject_code')->get();
        $instructors = User::where('role', 'instructor')->where('status', 'active')->orderBy('name')->get();

        return view('admin.schedules.index', compact('schedules', 'subjects', 'instructors'));
    }

    public function create(): View
    {
        $subjects = Subject::where('status', 'active')->orderBy('subject_code')->get();
        $instructors = User::where('role', 'instructor')->where('status', 'active')->orderBy('name')->get();

        return view('admin.schedules.create', compact('subjects', 'instructors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        $conflict = $this->findConflict($data);

        if ($conflict) {
            return back()->withInput()->withErrors([
                'room_number' => "Conflict detected: {$conflict['type']} already has a class at this time (Room: {$conflict['room']}, Day: {$data['day_of_week']}, {$data['start_time']}-{$data['end_time']}).",
            ]);
        }

        Schedule::create($data);

        return redirect()->route('admin.schedules.index')->with('success', 'Schedule created successfully.');
    }

    public function edit(Schedule $schedule): View
    {
        $subjects = Subject::where('status', 'active')->orderBy('subject_code')->get();
        $instructors = User::where('role', 'instructor')->where('status', 'active')->orderBy('name')->get();

        return view('admin.schedules.edit', compact('schedule', 'subjects', 'instructors'));
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $data = $this->validateData($request);

        $conflict = $this->findConflict($data, $schedule->id);

        if ($conflict) {
            return back()->withInput()->withErrors([
                'room_number' => "Conflict detected: {$conflict['type']} already has a class at this time (Room: {$conflict['room']}).",
            ]);
        }

        $schedule->update($data);

        return redirect()->route('admin.schedules.index')->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('success', 'Schedule deleted successfully.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'instructor_id' => ['nullable', 'exists:users,id'],
            'day_of_week' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room_number' => ['required', 'string', 'max:50'],
            'class_group' => ['required', 'string', 'max:50'],
            'academic_year' => ['nullable', 'string', 'max:20'],
            'semester' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:active,finished'],
        ]);
    }

    protected function findConflict(array $data, ?int $excludeId = null): ?array
    {
        $start = Carbon::createFromFormat('H:i', $data['start_time']);
        $end = Carbon::createFromFormat('H:i', $data['end_time']);

        $overlapping = Schedule::where('day_of_week', $data['day_of_week'])
            ->where('status', 'active')
            ->where('id', '!=', $excludeId)
            ->where(function ($q) use ($start, $end) {
                $q->whereRaw('TIME(start_time) < ? AND TIME(end_time) > ?', [$end->format('H:i:s'), $start->format('H:i:s')]);
            });

        // Room conflict
        $roomConflict = (clone $overlapping)->where('room_number', $data['room_number'])->first();
        if ($roomConflict) {
            return ['type' => 'The room', 'room' => $data['room_number']];
        }

        // Instructor conflict
        if (! empty($data['instructor_id'])) {
            $instructorConflict = (clone $overlapping)->where('instructor_id', $data['instructor_id'])->first();
            if ($instructorConflict) {
                $instructor = User::find($data['instructor_id']);

                return ['type' => 'The instructor ('.$instructor?->name.')', 'room' => $instructorConflict->room_number];
            }
        }

        return null;
    }
}
