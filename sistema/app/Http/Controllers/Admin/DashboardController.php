<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\CurriculumTemplate;
use App\Models\Enrollment;
use App\Models\Handout;
use App\Models\Holiday;
use App\Models\IntensiveEnrollment;
use App\Models\MakeupRequest;
use App\Models\StudentLesson;
use App\Models\StudentNeed;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'students' => User::where('role', User::ROLE_STUDENT)->count(),
            'teachers' => User::where('role', User::ROLE_TEACHER)->count(),
            'guardians' => User::where('role', User::ROLE_GUARDIAN)->count(),
            'courses' => Course::where('is_active', true)->count(),
            'templates' => CurriculumTemplate::count(),
            'class_groups' => ClassGroup::where('is_active', true)->count(),
            'active_enrollments' => Enrollment::where('status', Enrollment::STATUS_ACTIVE)->count(),
            'handouts' => Handout::count(),
            'pending_makeups' => StudentLesson::whereIn('attendance_status', [
                StudentLesson::STATUS_ABSENT,
                StudentLesson::STATUS_MAKEUP_SCHEDULED,
            ])->count(),
            'pending_makeup_approvals' => MakeupRequest::where('status', MakeupRequest::STATUS_PENDING)->count(),
            'active_intensives' => IntensiveEnrollment::where('status', IntensiveEnrollment::STATUS_ACTIVE)->count(),
            'open_needs' => StudentNeed::whereIn('status', [
                StudentNeed::STATUS_OPEN,
                StudentNeed::STATUS_IN_PROGRESS,
            ])->count(),
        ];

        $recentAbsences = StudentLesson::query()
            ->with(['enrollment.student', 'enrollment.course', 'enrollment.classGroup'])
            ->whereIn('attendance_status', [
                StudentLesson::STATUS_ABSENT,
                StudentLesson::STATUS_MAKEUP_SCHEDULED,
            ])
            ->orderByDesc('scheduled_date')
            ->limit(8)
            ->get();

        $openNeeds = StudentNeed::query()
            ->with(['student', 'teacher', 'enrollment.course'])
            ->whereIn('status', [StudentNeed::STATUS_OPEN, StudentNeed::STATUS_IN_PROGRESS])
            ->latest()
            ->limit(6)
            ->get();

        $upcomingHolidays = Holiday::query()
            ->where('is_active', true)
            ->whereDate('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->limit(6)
            ->get();

        $recentEnrollments = Enrollment::query()
            ->with(['student', 'course', 'classGroup'])
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentAbsences',
            'openNeeds',
            'upcomingHolidays',
            'recentEnrollments'
        ));
    }
}
