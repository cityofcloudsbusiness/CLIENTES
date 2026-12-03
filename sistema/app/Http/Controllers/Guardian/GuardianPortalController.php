<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\StudentLesson;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuardianPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $guardian = $request->user();

        $children = $guardian->students()
            ->with([
                'enrollments.course.handouts',
                'enrollments.classGroup.teacher',
                'enrollments.lessons',
                'enrollments.grades.teacher',
                'enrollments.needs' => fn ($q) => $q->where('visible_to_guardian', true)->with('teacher')->latest(),
                'intensiveEnrollments.sessions',
            ])
            ->orderBy('name')
            ->get();

        $upcomingHolidays = Holiday::query()
            ->where('is_active', true)
            ->whereDate('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        return view('guardian.dashboard', compact('guardian', 'children', 'upcomingHolidays'));
    }

    public function childDetail(Request $request, User $student): View
    {
        $guardian = $request->user();

        abort_unless(
            $guardian->students()->where('users.id', $student->id)->exists(),
            403,
            'Você só pode visualizar alunos vinculados ao seu cadastro de responsável.'
        );

        $student->load([
            'enrollments.course.handouts.module',
            'enrollments.classGroup.teacher',
            'enrollments.lessons',
            'enrollments.grades.teacher',
            'enrollments.needs' => fn ($q) => $q->where('visible_to_guardian', true)->with(['teacher', 'lesson'])->latest(),
            'intensiveEnrollments.teacher',
            'intensiveEnrollments.sessions',
        ]);

        $missedByEnrollment = [];
        foreach ($student->enrollments as $enrollment) {
            $missedByEnrollment[$enrollment->id] = $enrollment->lessons->whereIn('attendance_status', [
                StudentLesson::STATUS_ABSENT,
                StudentLesson::STATUS_MAKEUP_SCHEDULED,
            ]);
        }

        return view('guardian.child', compact('guardian', 'student', 'missedByEnrollment'));
    }
}
