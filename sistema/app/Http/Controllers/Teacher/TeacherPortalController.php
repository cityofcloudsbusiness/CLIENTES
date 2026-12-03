<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\ClassSessionLog;
use App\Models\Enrollment;
use App\Models\StudentLesson;
use App\Models\StudentNeed;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $classesQuery = ClassGroup::query()
            ->where('is_active', true)
            ->with(['course.handouts', 'teacher', 'activeEnrollments.student', 'activeEnrollments.lessons', 'sessionLogs'])
            ->orderBy('day_of_week')
            ->orderBy('start_time');

        if ($user->isTeacher()) {
            $myClasses = (clone $classesQuery)->where('teacher_id', $user->id)->get();
            $classes = $myClasses->isNotEmpty() ? $myClasses : $classesQuery->get();
        } else {
            $classes = $classesQuery->get();
        }

        $classIds = $classes->pluck('id');

        $pendingAbsences = StudentLesson::query()
            ->with(['enrollment.student', 'enrollment.course', 'enrollment.classGroup'])
            ->whereHas('enrollment', fn ($q) => $q->whereIn('class_group_id', $classIds)->where('status', Enrollment::STATUS_ACTIVE))
            ->whereIn('attendance_status', [StudentLesson::STATUS_ABSENT, StudentLesson::STATUS_MAKEUP_SCHEDULED])
            ->orderByDesc('scheduled_date')
            ->limit(15)
            ->get();

        $openNeeds = StudentNeed::query()
            ->with(['student', 'enrollment.course', 'lesson', 'teacher'])
            ->whereHas('enrollment', fn ($q) => $q->whereIn('class_group_id', $classIds))
            ->whereIn('status', [StudentNeed::STATUS_OPEN, StudentNeed::STATUS_IN_PROGRESS])
            ->latest()
            ->limit(12)
            ->get();

        return view('teacher.dashboard', compact('classes', 'pendingAbsences', 'openNeeds'));
    }

    /**
     * Visual Green / Red Attendance Matrix Grid + Class Diary ("O que dei na aula") for a ClassGroup.
     */
    public function attendanceGrid(Request $request, ClassGroup $classGroup): View
    {
        $classGroup->load([
            'course.handouts',
            'course.curriculumTemplate.modules.lessons',
            'teacher',
            'sessionLogs.teacher',
        ]);

        $enrollments = Enrollment::query()
            ->where('class_group_id', $classGroup->id)
            ->where('status', Enrollment::STATUS_ACTIVE)
            ->with([
                'student',
                'lessons' => fn ($q) => $q->orderBy('sequence_number'),
                'needs' => fn ($q) => $q->latest(),
            ])
            ->get()
            ->sortBy(fn ($e) => $e->student->name)
            ->values();

        $sessionLogsBySeq = $classGroup->sessionLogs->keyBy('sequence_number');

        $showAll = $request->boolean('all');
        $allSequences = $enrollments
            ->flatMap(fn ($e) => $e->lessons)
            ->groupBy('sequence_number')
            ->sortKeys();

        $allColumns = $allSequences->map(function ($group, $seq) use ($sessionLogsBySeq) {
            $first = $group->first();
            $log = $sessionLogsBySeq->get((int) $seq);

            return [
                'sequence_number' => (int) $seq,
                'module_title' => $first->module_title,
                'lesson_title' => $first->lesson_title,
                'lesson_content' => $first->lesson_content,
                'sample_date' => $group->min('scheduled_date'),
                'has_diary' => $log !== null,
                'diary' => $log ? [
                    'session_date' => $log->session_date->toDateString(),
                    'taught_content' => $log->taught_content,
                    'homework_notes' => $log->homework_notes ?? '',
                    'observations' => $log->observations ?? '',
                ] : null,
            ];
        })->values();

        $columns = $allColumns;
        if (! $showAll && $columns->count() > 16) {
            $pivot = max(1, $classGroup->current_sequence_number - 6);
            $columns = $columns->filter(fn ($c) => $c['sequence_number'] >= $pivot)->take(16)->values();
        }

        $allClasses = ClassGroup::where('is_active', true)->with('course')->orderBy('name')->get();

        return view('teacher.grid', compact(
            'classGroup',
            'enrollments',
            'columns',
            'allColumns',
            'sessionLogsBySeq',
            'showAll',
            'allClasses'
        ));
    }

    /**
     * Save or update the teacher's Class Diary entry ("O que foi dado na aula naquele dia").
     */
    public function saveSessionLog(Request $request, ClassGroup $classGroup): RedirectResponse
    {
        $data = $request->validate([
            'sequence_number' => ['required', 'integer', 'min:1', 'max:300'],
            'session_date' => ['required', 'date'],
            'planned_title' => ['nullable', 'string', 'max:255'],
            'taught_content' => ['required', 'string', 'max:4000'],
            'homework_notes' => ['nullable', 'string', 'max:2000'],
            'observations' => ['nullable', 'string', 'max:2000'],
        ], [
            'taught_content.required' => 'Descreva o que foi dado na aula deste dia.',
        ]);

        $plannedTitle = $data['planned_title'] ?? null;
        if (! $plannedTitle) {
            $sample = StudentLesson::query()
                ->whereHas('enrollment', fn ($q) => $q->where('class_group_id', $classGroup->id))
                ->where('sequence_number', $data['sequence_number'])
                ->first();
            $plannedTitle = $sample?->lesson_title;
        }

        ClassSessionLog::updateOrCreate(
            [
                'class_group_id' => $classGroup->id,
                'sequence_number' => (int) $data['sequence_number'],
            ],
            [
                'teacher_id' => $request->user()->id,
                'session_date' => $data['session_date'],
                'planned_title' => $plannedTitle,
                'taught_content' => $data['taught_content'],
                'homework_notes' => $data['homework_notes'] ?? null,
                'observations' => $data['observations'] ?? null,
            ]
        );

        // Sync taught_content onto active student lessons for this class & sequence so students & parents see it immediately!
        $enrollmentIds = $classGroup->activeEnrollments()->pluck('id');
        StudentLesson::query()
            ->whereIn('enrollment_id', $enrollmentIds)
            ->where('sequence_number', (int) $data['sequence_number'])
            ->update(['taught_content' => $data['taught_content']]);

        return back()->with('success', "Diário da Aula #{$data['sequence_number']} salvo com sucesso! Alunos e pais já podem ver o conteúdo ministrado.");
    }

    /**
     * Instant attendance marking (supports 1-click AJAX cycle AND full modal submission).
     */
    public function updateAttendance(Request $request, StudentLesson $lesson): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'attendance_status' => ['required', 'in:scheduled,present,absent,makeup_scheduled,makeup_completed,excused'],
            'makeup_date' => ['nullable', 'date'],
            'makeup_time' => ['nullable', 'string', 'max:10'],
            'makeup_notes' => ['nullable', 'string', 'max:1000'],
            'teacher_notes' => ['nullable', 'string', 'max:1000'],
            'taught_content' => ['nullable', 'string', 'max:3000'],
            'student_need_flag' => ['nullable', 'boolean'],
            'student_need_level' => ['nullable', 'in:low,medium,high'],
            'student_need_details' => ['nullable', 'string', 'max:1000'],
            'need_recommendation' => ['nullable', 'string', 'max:1000'],
            'quick_toggle' => ['nullable', 'boolean'],
        ]);

        $isQuickToggle = $request->boolean('quick_toggle');

        if ($isQuickToggle) {
            $lesson->update([
                'attendance_status' => $data['attendance_status'],
                'attendance_marked_at' => now(),
                'attendance_marked_by' => $request->user()->id,
                'is_locked_history' => $data['attendance_status'] !== StudentLesson::STATUS_SCHEDULED,
            ]);
        } else {
            $needFlag = $request->boolean('student_need_flag') || ! empty($data['student_need_details']);

            $lesson->update([
                'attendance_status' => $data['attendance_status'],
                'makeup_date' => array_key_exists('makeup_date', $data) ? $data['makeup_date'] : $lesson->makeup_date,
                'makeup_time' => array_key_exists('makeup_time', $data) ? $data['makeup_time'] : $lesson->makeup_time,
                'makeup_notes' => array_key_exists('makeup_notes', $data) ? $data['makeup_notes'] : $lesson->makeup_notes,
                'teacher_notes' => array_key_exists('teacher_notes', $data) ? $data['teacher_notes'] : $lesson->teacher_notes,
                'taught_content' => array_key_exists('taught_content', $data) ? $data['taught_content'] : $lesson->taught_content,
                'student_need_flag' => $needFlag,
                'student_need_level' => $needFlag ? ($data['student_need_level'] ?: 'medium') : null,
                'student_need_details' => $needFlag ? ($data['student_need_details'] ?? $lesson->student_need_details) : null,
                'attendance_marked_at' => now(),
                'attendance_marked_by' => $request->user()->id,
                'is_locked_history' => $data['attendance_status'] !== StudentLesson::STATUS_SCHEDULED,
            ]);

            if ($needFlag && ! empty($data['student_need_details'])) {
                $severity = match ($data['student_need_level'] ?? 'medium') {
                    'high' => StudentNeed::SEVERITY_URGENT,
                    'low' => StudentNeed::SEVERITY_INFO,
                    default => StudentNeed::SEVERITY_ATTENTION,
                };

                StudentNeed::updateOrCreate(
                    [
                        'enrollment_id' => $lesson->enrollment_id,
                        'student_lesson_id' => $lesson->id,
                    ],
                    [
                        'student_id' => $lesson->enrollment->student_id,
                        'teacher_id' => $request->user()->id,
                        'topic' => "Aula {$lesson->sequence_number}: {$lesson->lesson_title}",
                        'severity' => $severity,
                        'description' => $data['student_need_details'],
                        'recommendation' => $data['need_recommendation'] ?? 'Revisar o conteúdo com apoio da apostila e exercícios guiados.',
                        'status' => StudentNeed::STATUS_OPEN,
                        'visible_to_guardian' => true,
                    ]
                );
            }
        }

        $lesson->refresh();
        $stats = $lesson->enrollment->fresh('lessons')->attendanceStats();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'lesson_id' => $lesson->id,
                'enrollment_id' => $lesson->enrollment_id,
                'status' => $lesson->attendance_status,
                'status_label' => $lesson->statusLabel(),
                'status_short' => $lesson->statusShort(),
                'badge_classes' => $lesson->statusBadgeClasses(),
                'student_need_flag' => $lesson->student_need_flag,
                'stats' => $stats,
            ]);
        }

        return back()->with('success', "Chamada atualizada ({$lesson->statusLabel()}) para {$lesson->enrollment->student->name}.");
    }

    public function studentProfile(Enrollment $enrollment): View
    {
        $enrollment->load([
            'student.guardians',
            'course.handouts',
            'classGroup.teacher',
            'lessons',
            'needs.teacher',
            'needs.lesson',
        ]);

        $stats = $enrollment->attendanceStats();
        $missedLessons = $enrollment->lessons->whereIn('attendance_status', [
            StudentLesson::STATUS_ABSENT,
            StudentLesson::STATUS_MAKEUP_SCHEDULED,
        ]);

        return view('teacher.student', compact('enrollment', 'stats', 'missedLessons'));
    }

    public function storeNeed(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $data = $request->validate([
            'student_lesson_id' => ['nullable', 'exists:student_lessons,id'],
            'topic' => ['required', 'string', 'max:255'],
            'severity' => ['required', 'in:info,attention,urgent'],
            'description' => ['required', 'string', 'max:2000'],
            'recommendation' => ['nullable', 'string', 'max:2000'],
            'visible_to_guardian' => ['nullable', 'boolean'],
        ]);

        StudentNeed::create([
            'enrollment_id' => $enrollment->id,
            'student_id' => $enrollment->student_id,
            'student_lesson_id' => $data['student_lesson_id'] ?? null,
            'teacher_id' => $request->user()->id,
            'topic' => $data['topic'],
            'severity' => $data['severity'],
            'description' => $data['description'],
            'recommendation' => $data['recommendation'] ?? null,
            'status' => StudentNeed::STATUS_OPEN,
            'visible_to_guardian' => $request->boolean('visible_to_guardian', true),
        ]);

        if (! empty($data['student_lesson_id'])) {
            StudentLesson::where('id', $data['student_lesson_id'])->update([
                'student_need_flag' => true,
                'student_need_details' => $data['description'],
                'student_need_level' => match ($data['severity']) {
                    'urgent' => 'high',
                    'info' => 'low',
                    default => 'medium',
                },
            ]);
        }

        return back()->with('success', 'Necessidade pedagógica registrada e compartilhada com a coordenação e responsáveis.');
    }

    public function updateNeedStatus(Request $request, StudentNeed $need): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved'],
        ]);

        $need->update(['status' => $data['status']]);

        return back()->with('success', 'Status da necessidade pedagógica atualizado.');
    }
}
