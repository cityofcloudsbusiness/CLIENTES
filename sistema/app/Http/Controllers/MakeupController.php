<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\MakeupRequest;
use App\Models\StudentLesson;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MakeupController extends Controller
{
    /**
     * Admin: Confirmation & Management tab for Makeup Classes (Reposições).
     */
    public function adminIndex(Request $request): View
    {
        $statusFilter = $request->query('status', 'all');

        $requests = MakeupRequest::query()
            ->with([
                'student',
                'enrollment.course',
                'enrollment.classGroup',
                'studentLesson',
                'requester',
                'assignedTeacher',
                'confirmer',
            ])
            ->when($statusFilter !== 'all', fn ($q) => $q->where('status', $statusFilter))
            ->orderByRaw("CASE status WHEN 'pending_approval' THEN 1 WHEN 'confirmed' THEN 2 WHEN 'completed' THEN 3 ELSE 4 END")
            ->orderBy('scheduled_date')
            ->get();

        $counts = [
            'pending' => MakeupRequest::where('status', MakeupRequest::STATUS_PENDING)->count(),
            'confirmed' => MakeupRequest::where('status', MakeupRequest::STATUS_CONFIRMED)->count(),
            'completed' => MakeupRequest::where('status', MakeupRequest::STATUS_COMPLETED)->count(),
        ];

        $teachers = User::whereIn('role', [User::ROLE_TEACHER, User::ROLE_ADMIN])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $activeEnrollments = Enrollment::query()
            ->where('status', Enrollment::STATUS_ACTIVE)
            ->with(['student', 'course', 'classGroup'])
            ->get()
            ->sortBy(fn ($e) => $e->student->name)
            ->values();

        return view('admin.makeups.index', compact(
            'requests',
            'counts',
            'statusFilter',
            'teachers',
            'activeEnrollments'
        ));
    }

    /**
     * Admin creates a Makeup Class directly (without needing teacher request) and assigns a Teacher by ID!
     */
    public function storeDirect(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'enrollment_id' => ['required', 'exists:enrollments,id'],
            'student_lesson_id' => ['nullable', 'exists:student_lessons,id'],
            'lesson_summary' => ['nullable', 'string', 'max:255'],
            'assigned_teacher_id' => ['required', 'exists:users,id'],
            'scheduled_date' => ['required', 'date'],
            'scheduled_time' => ['required', 'string', 'max:10'],
            'duration_minutes' => ['nullable', 'integer', 'min:30', 'max:240'],
            'room' => ['nullable', 'string', 'max:60'],
            'admin_notes' => ['nullable', 'string', 'max:1500'],
        ], [
            'assigned_teacher_id.required' => 'Selecione o professor responsável por ministrar a reposição.',
        ]);

        $enrollment = Enrollment::with(['student', 'course'])->findOrFail($data['enrollment_id']);
        $lesson = ! empty($data['student_lesson_id']) ? StudentLesson::find($data['student_lesson_id']) : null;

        $summary = ($data['lesson_summary'] ?? null)
            ?: ($lesson ? "Aula #{$lesson->sequence_number} — {$lesson->lesson_title}" : "Reposição de {$enrollment->course->name}");

        $makeup = MakeupRequest::create([
            'enrollment_id' => $enrollment->id,
            'student_id' => $enrollment->student_id,
            'student_lesson_id' => $lesson?->id,
            'lesson_summary' => $summary,
            'requested_by' => $request->user()->id,
            'requested_by_role' => 'admin',
            'assigned_teacher_id' => (int) $data['assigned_teacher_id'],
            'confirmed_by' => $request->user()->id,
            'scheduled_date' => $data['scheduled_date'],
            'scheduled_time' => $data['scheduled_time'],
            'duration_minutes' => (int) (($data['duration_minutes'] ?? null) ?: 90),
            'room' => ($data['room'] ?? null) ?: null,
            'status' => MakeupRequest::STATUS_CONFIRMED,
            'confirmed_at' => now(),
            'admin_notes' => ($data['admin_notes'] ?? null) ?: null,
        ]);

        if ($lesson) {
            $lesson->update([
                'attendance_status' => StudentLesson::STATUS_MAKEUP_SCHEDULED,
                'makeup_date' => $data['scheduled_date'],
                'makeup_time' => $data['scheduled_time'],
                'makeup_notes' => ($data['admin_notes'] ?? null) ?: 'Reposição agendada pela direção.',
            ]);
        }

        $teacher = User::find($makeup->assigned_teacher_id);

        return back()->with('success', "Reposição criada e confirmada! O professor {$teacher?->name} já foi associado e verá o aviso no painel dele.");
    }

    /**
     * Admin confirms a pending Makeup Request and assigns the responsible teacher by ID.
     */
    public function confirm(Request $request, MakeupRequest $makeup): RedirectResponse
    {
        $data = $request->validate([
            'assigned_teacher_id' => ['required', 'exists:users,id'],
            'scheduled_date' => ['required', 'date'],
            'scheduled_time' => ['required', 'string', 'max:10'],
            'room' => ['nullable', 'string', 'max:60'],
            'admin_notes' => ['nullable', 'string', 'max:1500'],
        ], [
            'assigned_teacher_id.required' => 'Associe um professor para confirmar a reposição.',
        ]);

        $makeup->update([
            'assigned_teacher_id' => (int) $data['assigned_teacher_id'],
            'scheduled_date' => $data['scheduled_date'],
            'scheduled_time' => $data['scheduled_time'],
            'room' => ($data['room'] ?? null) ?: $makeup->room,
            'admin_notes' => ($data['admin_notes'] ?? null) ?: $makeup->admin_notes,
            'status' => MakeupRequest::STATUS_CONFIRMED,
            'confirmed_by' => $request->user()->id,
            'confirmed_at' => now(),
            'teacher_acknowledged_at' => null, // Reset acknowledgement so the assigned teacher gets notified!
        ]);

        if ($makeup->studentLesson) {
            $makeup->studentLesson->update([
                'attendance_status' => StudentLesson::STATUS_MAKEUP_SCHEDULED,
                'makeup_date' => $data['scheduled_date'],
                'makeup_time' => $data['scheduled_time'],
                'makeup_notes' => $makeup->admin_notes ?: $makeup->request_notes,
            ]);
        }

        $teacher = User::find($makeup->assigned_teacher_id);

        return back()->with('success', "Reposição confirmada! Professor {$teacher?->name} foi associado e notificado em seu painel.");
    }

    public function reject(Request $request, MakeupRequest $makeup): RedirectResponse
    {
        $data = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $makeup->update([
            'status' => MakeupRequest::STATUS_REJECTED,
            'confirmed_by' => $request->user()->id,
            'admin_notes' => ($data['admin_notes'] ?? null) ?: 'Solicitação recusada pela administração.',
        ]);

        return back()->with('success', 'Solicitação de reposição recusada.');
    }

    /**
     * Teacher requests a makeup class -> goes to Admin Confirmation Queue (pending_approval).
     */
    public function storeTeacherRequest(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $data = $request->validate([
            'student_lesson_id' => ['nullable', 'exists:student_lessons,id'],
            'lesson_summary' => ['nullable', 'string', 'max:255'],
            'scheduled_date' => ['required', 'date'],
            'scheduled_time' => ['required', 'string', 'max:10'],
            'duration_minutes' => ['nullable', 'integer', 'min:30', 'max:240'],
            'request_notes' => ['nullable', 'string', 'max:1500'],
        ]);

        $lesson = ! empty($data['student_lesson_id']) ? StudentLesson::find($data['student_lesson_id']) : null;
        $summary = ($data['lesson_summary'] ?? null)
            ?: ($lesson ? "Aula #{$lesson->sequence_number} — {$lesson->lesson_title}" : "Reposição de {$enrollment->course->name}");

        MakeupRequest::create([
            'enrollment_id' => $enrollment->id,
            'student_id' => $enrollment->student_id,
            'student_lesson_id' => $lesson?->id,
            'lesson_summary' => $summary,
            'requested_by' => $request->user()->id,
            'requested_by_role' => $request->user()->isAdmin() ? 'admin' : 'teacher',
            'assigned_teacher_id' => $request->user()->isTeacher() ? $request->user()->id : $enrollment->classGroup?->teacher_id,
            'scheduled_date' => $data['scheduled_date'],
            'scheduled_time' => $data['scheduled_time'],
            'duration_minutes' => (int) (($data['duration_minutes'] ?? null) ?: 90),
            'status' => MakeupRequest::STATUS_PENDING,
            'request_notes' => ($data['request_notes'] ?? null) ?: null,
        ]);

        return back()->with('success', 'Solicitação de reposição enviada para confirmação da administração!');
    }

    /**
     * Teacher explicitly acknowledges an assigned makeup class so Admin & Teacher know it's confirmed.
     */
    public function acknowledge(Request $request, MakeupRequest $makeup): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $makeup->assigned_teacher_id === $user->id, 403);

        $makeup->update(['teacher_acknowledged_at' => now()]);

        return back()->with('success', 'Ciência registrada! A reposição está confirmada na sua agenda.');
    }

    /**
     * Mark a confirmed makeup as completed (updates linked StudentLesson to makeup_completed!).
     */
    public function complete(Request $request, MakeupRequest $makeup): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $makeup->assigned_teacher_id === $user->id, 403);

        $data = $request->validate([
            'completion_notes' => ['nullable', 'string', 'max:1500'],
        ]);

        $makeup->update([
            'status' => MakeupRequest::STATUS_COMPLETED,
            'teacher_acknowledged_at' => $makeup->teacher_acknowledged_at ?: now(),
            'completed_at' => now(),
            'completion_notes' => ($data['completion_notes'] ?? null) ?: 'Reposição concluída com sucesso.',
        ]);

        if ($makeup->studentLesson) {
            $makeup->studentLesson->update([
                'attendance_status' => StudentLesson::STATUS_MAKEUP_COMPLETED,
                'makeup_date' => $makeup->scheduled_date->toDateString(),
                'makeup_time' => $makeup->scheduled_time,
                'makeup_notes' => $makeup->completion_notes,
                'attendance_marked_at' => now(),
                'attendance_marked_by' => $user->id,
                'is_locked_history' => true,
            ]);
        }

        return back()->with('success', 'Reposição marcada como CONCLUÍDA e atualizada na grade do aluno!');
    }
}
