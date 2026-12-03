<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\IntensiveEnrollment;
use App\Models\IntensiveSession;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IntensiveController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->query('status', 'all');

        $query = IntensiveEnrollment::query()
            ->with(['student', 'teacher', 'course', 'sessions'])
            ->when($statusFilter !== 'all', fn ($q) => $q->where('status', $statusFilter))
            ->latest();

        if ($user->isTeacher()) {
            $myCount = (clone $query)->where('teacher_id', $user->id)->count();
            if ($myCount > 0) {
                $query->where('teacher_id', $user->id);
            }
        }

        $intensives = $query->get();
        $students = User::where('role', User::ROLE_STUDENT)->orderBy('name')->get(['id', 'name', 'email', 'cpf']);
        $teachers = User::whereIn('role', [User::ROLE_TEACHER, User::ROLE_ADMIN])->orderBy('name')->get(['id', 'name']);
        $courses = Course::where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('intensives.index', compact(
            'intensives',
            'statusFilter',
            'students',
            'teachers',
            'courses'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'planned_hours' => ['required', 'numeric', 'min:1', 'max:500'],
            'start_date' => ['required', 'date'],
            'expected_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'syllabus_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $intensive = IntensiveEnrollment::create([
            'student_id' => (int) $data['student_id'],
            'teacher_id' => ! empty($data['teacher_id']) ? (int) $data['teacher_id'] : ($request->user()->isTeacher() ? $request->user()->id : null),
            'course_id' => ! empty($data['course_id']) ? (int) $data['course_id'] : null,
            'title' => $data['title'],
            'planned_hours' => (float) $data['planned_hours'],
            'start_date' => $data['start_date'],
            'expected_end_date' => ($data['expected_end_date'] ?? null) ?: null,
            'syllabus_notes' => ($data['syllabus_notes'] ?? null) ?: null,
            'status' => IntensiveEnrollment::STATUS_ACTIVE,
        ]);

        return redirect()->route('intensives.show', $intensive)
            ->with('success', 'Ficha de Módulo Intensivo criada! Agora você pode registrar encontros com duração flexível.');
    }

    public function show(IntensiveEnrollment $intensive): View
    {
        $intensive->load(['student.guardians', 'teacher', 'course', 'sessions.teacher']);
        $metrics = $intensive->metrics();
        $teachers = User::whereIn('role', [User::ROLE_TEACHER, User::ROLE_ADMIN])->orderBy('name')->get(['id', 'name']);

        return view('intensives.show', compact('intensive', 'metrics', 'teachers'));
    }

    public function storeSession(Request $request, IntensiveEnrollment $intensive): RedirectResponse
    {
        $data = $request->validate([
            'session_date' => ['required', 'date'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:600'],
            'content_taught' => ['required', 'string', 'max:4000'],
            'attendance_status' => ['required', 'in:present,absent,makeup_scheduled,makeup_completed'],
            'makeup_date' => ['nullable', 'date'],
            'makeup_time' => ['nullable', 'string', 'max:10'],
            'makeup_notes' => ['nullable', 'string', 'max:1500'],
            'observations' => ['nullable', 'string', 'max:1500'],
        ], [
            'duration_minutes.required' => 'Informe o tempo gasto neste encontro (em minutos).',
            'content_taught.required' => 'Descreva o conteúdo trabalhado neste encontro intensivo.',
        ]);

        $intensive->sessions()->create([
            'teacher_id' => $request->user()->id,
            'session_date' => $data['session_date'],
            'start_time' => ($data['start_time'] ?? null) ?: null,
            'duration_minutes' => (int) $data['duration_minutes'],
            'content_taught' => $data['content_taught'],
            'attendance_status' => $data['attendance_status'],
            'makeup_date' => ($data['makeup_date'] ?? null) ?: null,
            'makeup_time' => ($data['makeup_time'] ?? null) ?: null,
            'makeup_notes' => ($data['makeup_notes'] ?? null) ?: null,
            'observations' => ($data['observations'] ?? null) ?: null,
        ]);

        return back()->with('success', "Encontro intensivo ({$data['duration_minutes']} min) registrado na ficha!");
    }

    public function updateSession(Request $request, IntensiveSession $session): RedirectResponse
    {
        $data = $request->validate([
            'attendance_status' => ['required', 'in:present,absent,makeup_scheduled,makeup_completed'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:600'],
            'makeup_date' => ['nullable', 'date'],
            'makeup_time' => ['nullable', 'string', 'max:10'],
            'makeup_notes' => ['nullable', 'string', 'max:1500'],
            'observations' => ['nullable', 'string', 'max:1500'],
        ]);

        $session->update($data);

        return back()->with('success', 'Encontro intensivo atualizado.');
    }

    public function destroySession(IntensiveSession $session): RedirectResponse
    {
        $session->delete();

        return back()->with('success', 'Registro de encontro removido.');
    }

    public function updateConclusion(Request $request, IntensiveEnrollment $intensive): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,completed,paused,cancelled'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'planned_hours' => ['required', 'numeric', 'min:1', 'max:500'],
            'final_grade' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'syllabus_notes' => ['nullable', 'string', 'max:3000'],
            'conclusion_notes' => ['nullable', 'string', 'max:4000'],
        ]);

        $completedAt = $data['status'] === IntensiveEnrollment::STATUS_COMPLETED
            ? ($intensive->completed_at ?: now())
            : null;

        $intensive->update([
            'status' => $data['status'],
            'teacher_id' => ! empty($data['teacher_id']) ? (int) $data['teacher_id'] : $intensive->teacher_id,
            'planned_hours' => (float) $data['planned_hours'],
            'final_grade' => isset($data['final_grade']) && $data['final_grade'] !== '' ? (float) $data['final_grade'] : null,
            'syllabus_notes' => ($data['syllabus_notes'] ?? null) ?: null,
            'conclusion_notes' => ($data['conclusion_notes'] ?? null) ?: null,
            'completed_at' => $completedAt,
        ]);

        return back()->with('success', 'Detalhamentos e status da ficha intensiva salvos com sucesso!');
    }

    public function destroy(IntensiveEnrollment $intensive): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $intensive->delete();

        return redirect()->route('intensives.index')->with('success', 'Ficha intensiva excluída.');
    }
}
