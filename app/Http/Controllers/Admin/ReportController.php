<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Schedule;
use App\Models\StudentAnswer;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $subjectPerformance = Subject::withCount('exams')
            ->with(['exams' => function ($q) {
                $q->withAvg('examResults as average_percentage', 'percentage')
                    ->withCount('examResults');
            }])
            ->get()
            ->map(function ($subject) {
                $avg = $subject->exams->avg('average_percentage');

                return (object) [
                    'subject' => $subject,
                    'exams_count' => $subject->exams_count,
                    'total_exams' => $subject->exams->count(),
                    'average_percentage' => round((float) $avg, 2),
                ];
            });

        $topStudents = User::where('role', 'student')
            ->withCount('examResults')
            ->whereHas('examResults')
            ->get()
            ->map(function ($student) {
                $avg = (float) $student->examResults->avg('percentage');

                return (object) [
                    'student' => $student,
                    'exams_taken' => $student->examResults->count(),
                    'average_percentage' => round($avg, 2),
                ];
            })
            ->sortByDesc('average_percentage')
            ->take(10)
            ->values();

        $attendanceSummary = \App\Models\AttendanceLog::select(
            'student_id',
            DB::raw('COUNT(*) as total'),
            DB::raw("SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present"),
            DB::raw("SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late"),
            DB::raw("SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent")
        )
            ->with('student')
            ->groupBy('student_id')
            ->having('total', '>', 0)
            ->orderByDesc('total')
            ->take(10)
            ->get();

        $enrollmentStats = Enrollment::select(
            DB::raw('COALESCE(schedules.class_group, "Unassigned") as class_group'),
            DB::raw("SUM(CASE WHEN enrollments.status = 'approved' THEN 1 ELSE 0 END) as approved"),
            DB::raw("SUM(CASE WHEN enrollments.status = 'pending' THEN 1 ELSE 0 END) as pending"),
            DB::raw("SUM(CASE WHEN enrollments.status = 'rejected' THEN 1 ELSE 0 END) as rejected"),
            DB::raw('COUNT(*) as total')
        )
            ->leftJoin('schedules', 'enrollments.schedule_id', '=', 'schedules.id')
            ->groupBy('schedules.class_group')
            ->orderBy('total', 'desc')
            ->get();

        return view('admin.reports.index', compact('subjectPerformance', 'topStudents', 'attendanceSummary', 'enrollmentStats'));
    }

    public function export(): RedirectResponse
    {
        $filename = 'deducore_export_'.now()->format('Y-m-d_His').'.csv';
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, ['D-EduCore System Export - '.now()->format('Y-m-d H:i:s')]);
        fputcsv($handle, []);

        // Users
        fputcsv($handle, ['USERS']);
        fputcsv($handle, ['ID', 'Name', 'Email', 'Role', 'School ID', 'Class Group', 'Status']);
        foreach (User::orderBy('id')->get() as $u) {
            fputcsv($handle, [$u->id, $u->name, $u->email, $u->role, $u->school_id, $u->class_group, $u->status]);
        }
        fputcsv($handle, []);

        // Subjects
        fputcsv($handle, ['SUBJECTS']);
        fputcsv($handle, ['ID', 'Code', 'Title', 'Units', 'Status']);
        foreach (Subject::orderBy('id')->get() as $s) {
            fputcsv($handle, [$s->id, $s->subject_code, $s->subject_title, $s->units, $s->status]);
        }
        fputcsv($handle, []);

        // Schedules
        fputcsv($handle, ['SCHEDULES']);
        fputcsv($handle, ['ID', 'Subject', 'Instructor', 'Day', 'Start', 'End', 'Room', 'Class Group', 'Status']);
        foreach (Schedule::with('subject', 'instructor')->orderBy('id')->get() as $s) {
            fputcsv($handle, [
                $s->id, $s->subject?->subject_title, $s->instructor?->name, $s->day_of_week,
                $s->start_time, $s->end_time, $s->room_number, $s->class_group, $s->status,
            ]);
        }
        fputcsv($handle, []);

        // Exams
        fputcsv($handle, ['EXAMS']);
        fputcsv($handle, ['ID', 'Title', 'Subject', 'Instructor', 'Duration (min)', 'Total Questions', 'Passing %', 'Status']);
        foreach (Exam::with('subject', 'instructor')->orderBy('id')->get() as $e) {
            fputcsv($handle, [
                $e->id, $e->exam_title, $e->subject?->subject_title, $e->instructor?->name,
                $e->duration_minutes, $e->total_questions, $e->passing_score, $e->status,
            ]);
        }
        fputcsv($handle, []);

        // Exam results
        fputcsv($handle, ['EXAM RESULTS']);
        fputcsv($handle, ['ID', 'Student', 'Exam', 'Score', 'Total', 'Percentage', 'Status', 'Submitted']);
        foreach (ExamResult::with('student', 'exam')->orderBy('id')->get() as $r) {
            fputcsv($handle, [
                $r->id, $r->student?->name, $r->exam?->exam_title, $r->score, $r->total_questions,
                $r->percentage, $r->status, $r->submitted_at,
            ]);
        }
        fputcsv($handle, []);

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return Response::streamDownload(function () use ($content) {
            echo $content;
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
