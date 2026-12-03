<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\CurriculumLesson;
use App\Models\Enrollment;
use App\Models\StudentLesson;
use App\Services\ScheduleGeneratorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function show(Enrollment $enrollment): View
    {
        $enrollment->load([
            'student.guardians',
            'course.handouts',
            'classGroup.teacher',
            'curriculumTemplate.modules.lessons',
            'lessons',
            'needs.teacher',
            'grades.teacher',
            'makeupRequests.assignedTeacher',
        ]);

        $template = $enrollment->curriculumTemplate ?? $enrollment->course->curriculumTemplate;
        $templateLessons = $template
            ? CurriculumLesson::with('module')
                ->where('curriculum_template_id', $template->id)
                ->orderBy('sequence_number')
                ->get()
            : collect();

        $sameCourseClasses = ClassGroup::query()
            ->where('course_id', $enrollment->course_id)
            ->where('is_active', true)
            ->with('teacher')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $stats = $enrollment->attendanceStats();
        $gradeStats = $enrollment->gradeStats();

        return view('admin.enrollments.show', compact(
            'enrollment',
            'templateLessons',
            'sameCourseClasses',
            'stats',
            'gradeStats'
        ));
    }

    /**
     * Transfer student to another class OR change weekday/time OR jump forward/backward to a specific module/lesson,
     * automatically recalculating all upcoming lessons while preserving attendance history!
     */
    public function adjustSchedule(Request $request, Enrollment $enrollment, ScheduleGeneratorService $scheduler): RedirectResponse
    {
        $data = $request->validate([
            'class_group_id' => ['nullable', 'exists:class_groups,id'],
            'from_sequence' => ['required', 'integer', 'min:1'],
            'effective_date' => ['required', 'date'],
            'day_of_week' => ['nullable', 'integer', 'min:0', 'max:6'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $dayOfWeek = array_key_exists('day_of_week', $data) && $data['day_of_week'] !== null && $data['day_of_week'] !== ''
            ? (int) $data['day_of_week']
            : null;
        $startTime = ($data['start_time'] ?? null) ?: null;
        $note = ($data['note'] ?? null) ?: 'Ajuste administrativo de turma/dia/módulo.';

        $result = $scheduler->adjustScheduleForTransfer(
            enrollment: $enrollment,
            newClassGroupId: ! empty($data['class_group_id']) ? (int) $data['class_group_id'] : null,
            fromSequence: (int) $data['from_sequence'],
            effectiveDate: Carbon::parse($data['effective_date']),
            dayOfWeek: $dayOfWeek,
            startTime: $startTime,
            note: $note
        );

        $endStr = $result['expected_end_date']
            ? Carbon::parse($result['expected_end_date'])->format('d/m/Y')
            : '—';

        return back()->with(
            'success',
            "Cronograma reajustado automaticamente! {$result['preserved']} aula(s) já realizadas preservadas, {$result['generated']} próxima(s) aula(s) recalculadas a partir da Aula #{$data['from_sequence']} (novo término previsto: {$endStr})."
        );
    }

    public function updateStatus(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,completed,paused,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        $enrollment->update($data);

        return back()->with('success', 'Situação da matrícula atualizada.');
    }

    public function updateLesson(Request $request, StudentLesson $lesson): RedirectResponse
    {
        $data = $request->validate([
            'attendance_status' => ['required', 'in:scheduled,present,absent,makeup_scheduled,makeup_completed,excused'],
            'scheduled_date' => ['required', 'date'],
            'makeup_date' => ['nullable', 'date'],
            'makeup_time' => ['nullable', 'string', 'max:10'],
            'makeup_notes' => ['nullable', 'string', 'max:1000'],
            'teacher_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $lesson->update([
            'attendance_status' => $data['attendance_status'],
            'scheduled_date' => $data['scheduled_date'],
            'makeup_date' => $data['makeup_date'] ?? null,
            'makeup_time' => $data['makeup_time'] ?? null,
            'makeup_notes' => $data['makeup_notes'] ?? null,
            'teacher_notes' => $data['teacher_notes'] ?? null,
            'attendance_marked_at' => now(),
            'attendance_marked_by' => $request->user()->id,
            'is_locked_history' => $data['attendance_status'] !== StudentLesson::STATUS_SCHEDULED,
        ]);

        return back()->with('success', 'Registro da aula atualizado.');
    }
}
