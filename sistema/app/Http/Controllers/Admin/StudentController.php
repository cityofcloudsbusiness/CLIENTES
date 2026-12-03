<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\CurriculumTemplate;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\ScheduleGeneratorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $courseFilter = $request->query('course_id');

        $studentsQuery = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->with(['enrollments.course', 'enrollments.classGroup', 'enrollments.lessons', 'guardians'])
            ->orderBy('name');

        if ($search !== '') {
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('cpf', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($courseFilter) {
            $studentsQuery->whereHas('enrollments', fn ($q) => $q->where('course_id', $courseFilter));
        }

        $students = $studentsQuery->paginate(15)->withQueryString();
        $courses = Course::where('is_active', true)->with('curriculumTemplate')->orderBy('name')->get();
        $classGroups = ClassGroup::where('is_active', true)->with(['course', 'teacher'])->orderBy('name')->get();
        $guardians = User::where('role', User::ROLE_GUARDIAN)->orderBy('name')->get();
        $templates = CurriculumTemplate::where('is_active', true)->orderBy('name')->get();

        return view('admin.students.index', compact(
            'students',
            'courses',
            'classGroups',
            'guardians',
            'templates',
            'search',
            'courseFilter'
        ));
    }

    /**
     * Register a new student + optional guardian + initial enrollment with automatic schedule generation!
     */
    public function store(Request $request, ScheduleGeneratorService $scheduler): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'cpf' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],

            // Optional guardian link or creation
            'guardian_mode' => ['nullable', 'in:none,existing,new'],
            'existing_guardian_id' => ['nullable', 'exists:users,id'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'guardian_password' => ['nullable', 'string', 'min:6'],
            'guardian_relationship' => ['nullable', 'string', 'max:50'],

            // Initial course enrollment (auto-generates entire schedule!)
            'course_id' => ['required', 'exists:courses,id'],
            'class_group_id' => ['nullable', 'exists:class_groups,id'],
            'curriculum_template_id' => ['nullable', 'exists:curriculum_templates,id'],
            'start_date' => ['required', 'date'],
            'day_of_week' => ['nullable', 'integer', 'min:0', 'max:6'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'lessons_per_week' => ['nullable', 'integer', 'min:1', 'max:5'],
            'start_sequence' => ['nullable', 'integer', 'min:1'],
        ]);

        $enrollment = null;
        $scheduleSummary = null;

        DB::transaction(function () use ($data, $scheduler, &$enrollment, &$scheduleSummary) {
            $student = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password'] ?: 'aluno123'),
                'role' => User::ROLE_STUDENT,
                'phone' => $data['phone'] ?? null,
                'cpf' => $data['cpf'] ?? null,
                'birth_date' => $data['birth_date'] ?? null,
                'notes' => $data['notes'] ?? null,
                'is_active' => true,
            ]);

            $relationship = $data['guardian_relationship'] ?: 'Responsável';

            if (($data['guardian_mode'] ?? 'none') === 'existing' && ! empty($data['existing_guardian_id'])) {
                $student->guardians()->syncWithoutDetaching([
                    $data['existing_guardian_id'] => ['relationship' => $relationship],
                ]);
            } elseif (($data['guardian_mode'] ?? 'none') === 'new' && ! empty($data['guardian_name']) && ! empty($data['guardian_email'])) {
                $guardian = User::create([
                    'name' => $data['guardian_name'],
                    'email' => $data['guardian_email'],
                    'password' => Hash::make($data['guardian_password'] ?: 'pais123'),
                    'role' => User::ROLE_GUARDIAN,
                    'phone' => $data['guardian_phone'] ?? null,
                    'is_active' => true,
                ]);

                $student->guardians()->syncWithoutDetaching([
                    $guardian->id => ['relationship' => $relationship],
                ]);
            }

            $course = Course::with('curriculumTemplate')->findOrFail($data['course_id']);
            $classGroup = ! empty($data['class_group_id']) ? ClassGroup::find($data['class_group_id']) : null;
            $startDate = Carbon::parse($data['start_date']);

            $dayOfWeek = isset($data['day_of_week']) && $data['day_of_week'] !== ''
                ? (int) $data['day_of_week']
                : ($classGroup ? $classGroup->day_of_week : $startDate->dayOfWeek);

            $startTime = ! empty($data['start_time'])
                ? $data['start_time']
                : ($classGroup ? $classGroup->start_time : '14:00');

            $templateId = ! empty($data['curriculum_template_id'])
                ? (int) $data['curriculum_template_id']
                : $course->curriculum_template_id;

            $startSeq = max(1, (int) ($data['start_sequence'] ?? ($classGroup?->current_sequence_number ?: 1)));

            $enrollment = Enrollment::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'class_group_id' => $classGroup?->id,
                'curriculum_template_id' => $templateId,
                'start_date' => $startDate->toDateString(),
                'day_of_week' => $dayOfWeek,
                'start_time' => $startTime,
                'lessons_per_week' => (int) ($data['lessons_per_week'] ?: $course->lessons_per_week ?: 1),
                'current_sequence_offset' => $startSeq,
                'status' => Enrollment::STATUS_ACTIVE,
            ]);

            $scheduleSummary = $scheduler->generateFullSchedule($enrollment, $startSeq, $startDate);
        });

        $skippedCount = count($scheduleSummary['skipped_holidays'] ?? []);
        $endFormatted = $scheduleSummary['expected_end_date']
            ? Carbon::parse($scheduleSummary['expected_end_date'])->format('d/m/Y')
            : '—';

        return redirect()->route('admin.enrollments.show', $enrollment)
            ->with('success', "Aluno matriculado! Cronograma gerado automaticamente com {$scheduleSummary['generated']} aulas (término previsto: {$endFormatted}, {$skippedCount} feriado(s) pulado(s)).");
    }

    public function edit(User $student): View
    {
        abort_unless($student->isStudent(), 404);
        $student->load(['guardians', 'enrollments.course', 'enrollments.classGroup']);
        $guardians = User::where('role', User::ROLE_GUARDIAN)->orderBy('name')->get();
        $courses = Course::where('is_active', true)->orderBy('name')->get();
        $classGroups = ClassGroup::where('is_active', true)->with('course')->orderBy('name')->get();

        return view('admin.students.edit', compact('student', 'guardians', 'courses', 'classGroups'));
    }

    public function update(Request $request, User $student): RedirectResponse
    {
        abort_unless($student->isStudent(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$student->id],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'cpf' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'guardian_ids' => ['nullable', 'array'],
            'guardian_ids.*' => ['exists:users,id'],
        ]);

        $update = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'cpf' => $data['cpf'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'notes' => $data['notes'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }

        $student->update($update);

        if ($request->has('guardian_ids_submitted')) {
            $syncData = [];
            foreach ($data['guardian_ids'] ?? [] as $gid) {
                $syncData[$gid] = ['relationship' => 'Responsável'];
            }
            $student->guardians()->sync($syncData);
        }

        return back()->with('success', 'Dados do aluno e responsáveis atualizados.');
    }

    public function addEnrollment(Request $request, User $student, ScheduleGeneratorService $scheduler): RedirectResponse
    {
        abort_unless($student->isStudent(), 404);

        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'class_group_id' => ['nullable', 'exists:class_groups,id'],
            'start_date' => ['required', 'date'],
            'day_of_week' => ['nullable', 'integer', 'min:0', 'max:6'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'start_sequence' => ['nullable', 'integer', 'min:1'],
        ]);

        $course = Course::with('curriculumTemplate')->findOrFail($data['course_id']);
        $classGroup = ! empty($data['class_group_id']) ? ClassGroup::find($data['class_group_id']) : null;
        $startDate = Carbon::parse($data['start_date']);
        $startSeq = max(1, (int) ($data['start_sequence'] ?? 1));

        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'class_group_id' => $classGroup?->id,
            'curriculum_template_id' => $course->curriculum_template_id,
            'start_date' => $startDate->toDateString(),
            'day_of_week' => isset($data['day_of_week']) && $data['day_of_week'] !== ''
                ? (int) $data['day_of_week']
                : ($classGroup ? $classGroup->day_of_week : $startDate->dayOfWeek),
            'start_time' => $data['start_time'] ?: ($classGroup?->start_time ?: '14:00'),
            'lessons_per_week' => $course->lessons_per_week ?: 1,
            'current_sequence_offset' => $startSeq,
            'status' => Enrollment::STATUS_ACTIVE,
        ]);

        $summary = $scheduler->generateFullSchedule($enrollment, $startSeq, $startDate);

        return redirect()->route('admin.enrollments.show', $enrollment)
            ->with('success', "Nova matrícula criada com {$summary['generated']} aulas geradas automaticamente!");
    }
}
