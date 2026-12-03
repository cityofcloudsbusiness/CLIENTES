<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Handout;
use App\Models\Holiday;
use App\Models\StudentLesson;
use App\Models\StudentNeed;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $student = $request->user();

        $enrollments = $student->enrollments()
            ->with([
                'course.handouts.module',
                'classGroup.teacher',
                'lessons',
                'needs.teacher',
                'grades.teacher',
            ])
            ->orderByDesc('created_at')
            ->get();

        $intensives = $student->intensiveEnrollments()->with(['teacher', 'sessions'])->get();

        $courseIds = $enrollments->pluck('course_id')->unique();

        $handouts = Handout::query()
            ->whereIn('course_id', $courseIds)
            ->with(['course', 'module'])
            ->orderBy('course_id')
            ->orderBy('order_index')
            ->get();

        $upcomingHolidays = Holiday::query()
            ->where('is_active', true)
            ->whereDate('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $openNeeds = StudentNeed::query()
            ->where('student_id', $student->id)
            ->with(['teacher', 'enrollment.course'])
            ->latest()
            ->get();

        return view('student.dashboard', compact(
            'student',
            'enrollments',
            'intensives',
            'handouts',
            'upcomingHolidays',
            'openNeeds'
        ));
    }

    public function schedule(Request $request, Enrollment $enrollment): View
    {
        abort_unless($enrollment->student_id === $request->user()->id, 403);

        $enrollment->load([
            'course.handouts.module',
            'classGroup.teacher',
            'lessons',
            'needs.teacher',
            'grades.teacher',
        ]);

        $stats = $enrollment->attendanceStats();
        $gradeStats = $enrollment->gradeStats();
        $missedLessons = $enrollment->lessons->whereIn('attendance_status', [
            StudentLesson::STATUS_ABSENT,
            StudentLesson::STATUS_MAKEUP_SCHEDULED,
        ]);

        $holidays = Holiday::query()
            ->where('is_active', true)
            ->whereDate('end_date', '>=', $enrollment->start_date)
            ->orderBy('start_date')
            ->get();

        return view('student.schedule', compact('enrollment', 'stats', 'gradeStats', 'missedLessons', 'holidays'));
    }

    public function handouts(Request $request): View
    {
        $student = $request->user();
        $enrollments = $student->enrollments()->with(['course.handouts.module'])->get();

        return view('student.handouts', compact('student', 'enrollments'));
    }
}
