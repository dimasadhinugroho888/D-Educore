@extends('layouts.app')

@section('title', 'Reports')
@section('header', 'Reports & Analytics')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-end">
            <a href="{{ route('admin.reports.export') }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export All (CSV)
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Subject performance -->
            <div class="card">
                <div class="card-header"><h3 class="text-base font-semibold">Subject Performance</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table-basic">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Exams</th>
                                    <th>Avg Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($subjectPerformance as $item)
                                    <tr>
                                        <td>{{ $item->subject->subject_code }}</td>
                                        <td>{{ $item->total_exams }}</td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                                    <div class="h-full rounded-full bg-primary-600" style="width: {{ $item->average_percentage }}%"></div>
                                                </div>
                                                <span class="text-xs">{{ $item->average_percentage }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="py-6 text-center text-slate-500">No exam results yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Top students -->
            <div class="card">
                <div class="card-header"><h3 class="text-base font-semibold">Top Performing Students</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table-basic">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>Exams</th>
                                    <th>Avg</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topStudents as $i => $item)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $item->student->name }}</td>
                                        <td>{{ $item->exams_taken }}</td>
                                        <td><span class="badge bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200">{{ $item->average_percentage }}%</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="py-6 text-center text-slate-500">No data yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Attendance summary -->
            <div class="card">
                <div class="card-header"><h3 class="text-base font-semibold">Attendance Summary</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table-basic">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Present</th>
                                    <th>Late</th>
                                    <th>Absent</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($attendanceSummary as $item)
                                    <tr>
                                        <td>{{ $item->student->name }}</td>
                                        <td class="text-emerald-600">{{ $item->present }}</td>
                                        <td class="text-amber-600">{{ $item->late }}</td>
                                        <td class="text-rose-600">{{ $item->absent }}</td>
                                        <td>{{ $item->total }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-6 text-center text-slate-500">No attendance records.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Enrollment by class -->
            <div class="card">
                <div class="card-header"><h3 class="text-base font-semibold">Enrollments by Class</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table-basic">
                            <thead>
                                <tr>
                                    <th>Class Group</th>
                                    <th>Approved</th>
                                    <th>Pending</th>
                                    <th>Rejected</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($enrollmentStats as $item)
                                    <tr>
                                        <td class="font-medium">{{ $item->class_group }}</td>
                                        <td class="text-emerald-600">{{ $item->approved }}</td>
                                        <td class="text-amber-600">{{ $item->pending }}</td>
                                        <td class="text-rose-600">{{ $item->rejected }}</td>
                                        <td>{{ $item->total }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-6 text-center text-slate-500">No enrollments yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
