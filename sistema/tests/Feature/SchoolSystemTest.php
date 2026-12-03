<?php

namespace Tests\Feature;

use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Handout;
use App\Models\Holiday;
use App\Models\StudentLesson;
use App\Models\User;
use App\Services\ScheduleGeneratorService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_seo_pages_and_sitemap_render(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Flow Up')
            ->assertSee('Informática Profissional')
            ->assertSee('logo-cni.png');

        $this->get('/cursos/informatica-profissional')
            ->assertOk()
            ->assertSee('Grade Curricular Completa');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/cursos/informatica-profissional');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap:');
    }

    public function test_all_four_role_portals_render_correctly(): void
    {
        $admin = User::where('email', 'admin@flowupcni.com.br')->firstOrFail();
        $teacher = User::where('email', 'professor@flowupcni.com.br')->firstOrFail();
        $student = User::where('email', 'lucas.aluno@flowupcni.com.br')->firstOrFail();
        $guardian = User::where('email', 'roberto.pai@flowupcni.com.br')->firstOrFail();

        // Admin pages
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Painel Administrativo');
        $this->actingAs($admin)->get('/admin/grades-modelo')->assertOk();
        $this->actingAs($admin)->get('/admin/cursos')->assertOk();
        $this->actingAs($admin)->get('/admin/turmas')->assertOk();
        $this->actingAs($admin)->get('/admin/alunos')->assertOk();
        $this->actingAs($admin)->get('/admin/feriados')->assertOk();
        $this->actingAs($admin)->get('/admin/usuarios')->assertOk();
        $this->actingAs($admin)->get('/admin/configuracoes')->assertOk();

        // Teacher pages (including Green/Red Attendance Grid)
        $classGroup = ClassGroup::firstOrFail();
        $this->actingAs($teacher)->get('/professor')->assertOk()->assertSee('Minhas Turmas Ativas');
        $this->actingAs($teacher)->get("/professor/turmas/{$classGroup->id}/chamada")
            ->assertOk()
            ->assertSee('Grade de Chamada')
            ->assertSee('Lucas Ferreira');

        // Student pages
        $enrollment = $student->enrollments()->firstOrFail();
        $this->actingAs($student)->get('/aluno')->assertOk()->assertSee('Informática Profissional');
        $this->actingAs($student)->get("/aluno/cronograma/{$enrollment->id}")->assertOk();
        $this->actingAs($student)->get('/aluno/apostilas')->assertOk();

        // Parent/Guardian pages
        $this->actingAs($guardian)->get('/responsavel')->assertOk()->assertSee('Lucas Ferreira');
        $this->actingAs($guardian)->get("/responsavel/filho/{$student->id}")
            ->assertOk()
            ->assertSee('Acompanhamento Pedagógico do Professor');
    }

    public function test_schedule_generator_skips_active_holidays(): void
    {
        // Create an explicit holiday on a Monday (e.g., 2027-04-12)
        Holiday::create([
            'name' => 'Feriado Teste Segunda',
            'start_date' => '2027-04-12',
            'end_date' => '2027-04-12',
            'type' => Holiday::TYPE_MUNICIPAL,
            'is_active' => true,
        ]);

        $student = User::where('email', 'lucas.aluno@flowupcni.com.br')->firstOrFail();
        $course = Course::where('slug', 'auxiliar-administrativo')->firstOrFail();

        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'curriculum_template_id' => $course->curriculum_template_id,
            'start_date' => '2027-04-05', // Monday
            'day_of_week' => 1, // Monday
            'start_time' => '14:00',
            'lessons_per_week' => 1,
            'current_sequence_offset' => 1,
            'status' => Enrollment::STATUS_ACTIVE,
        ]);

        $result = app(ScheduleGeneratorService::class)->generateFullSchedule(
            $enrollment,
            1,
            Carbon::parse('2027-04-05')
        );

        $this->assertEquals(24, $result['generated']);
        $dates = $enrollment->lessons()->pluck('scheduled_date')->map(fn ($d) => $d->toDateString())->all();

        $this->assertContains('2027-04-05', $dates);
        $this->assertNotContains('2027-04-12', $dates); // Holiday skipped!
        $this->assertContains('2027-04-19', $dates); // Next Monday automatically used!
    }

    public function test_transfer_adjustment_preserves_history_and_recalculates_future(): void
    {
        $admin = User::where('email', 'admin@flowupcni.com.br')->firstOrFail();
        $lucas = User::where('email', 'lucas.aluno@flowupcni.com.br')->firstOrFail();
        $enrollment = $lucas->enrollments()->firstOrFail();
        $saturdayClass = ClassGroup::where('day_of_week', 6)->firstOrFail();

        $pastMarkedBefore = $enrollment->lessons()
            ->where('attendance_status', '!=', StudentLesson::STATUS_SCHEDULED)
            ->count();

        $this->assertGreaterThan(0, $pastMarkedBefore);

        $this->actingAs($admin)
            ->post("/admin/matriculas/{$enrollment->id}/ajustar-cronograma", [
                'class_group_id' => $saturdayClass->id,
                'from_sequence' => 12,
                'effective_date' => now()->addDay()->toDateString(),
                'note' => 'Mudou para turma de sábado avançando para aula 12.',
            ])
            ->assertRedirect();

        $enrollment->refresh();
        $this->assertEquals($saturdayClass->id, $enrollment->class_group_id);
        $this->assertEquals(6, $enrollment->day_of_week);

        // Historical attendance records preserved!
        $pastMarkedAfter = $enrollment->lessons()
            ->where('attendance_status', '!=', StudentLesson::STATUS_SCHEDULED)
            ->count();
        $this->assertEquals($pastMarkedBefore, $pastMarkedAfter);

        // New future lessons start at sequence 12 and are all on Saturdays (dayOfWeek === 6)
        $futureLessons = $enrollment->lessons()
            ->where('attendance_status', StudentLesson::STATUS_SCHEDULED)
            ->orderBy('scheduled_date')
            ->get();

        $this->assertEquals(12, $futureLessons->first()->sequence_number);
        foreach ($futureLessons as $fl) {
            $this->assertEquals(6, $fl->scheduled_date->dayOfWeek);
        }
    }

    public function test_handouts_are_strictly_isolated_per_course(): void
    {
        $lucas = User::where('email', 'lucas.aluno@flowupcni.com.br')->firstOrFail(); // Enrolled ONLY in Informática
        $courseInfo = Course::where('slug', 'informatica-profissional')->firstOrFail();
        $courseAdm = Course::where('slug', 'auxiliar-administrativo')->firstOrFail();

        $infoHandout = Handout::where('course_id', $courseInfo->id)->firstOrFail();
        $admHandout = Handout::where('course_id', $courseAdm->id)->firstOrFail();

        $this->actingAs($lucas)->get("/apostilas/{$infoHandout->id}/baixar")->assertOk();
        $this->actingAs($lucas)->get("/apostilas/{$admHandout->id}/baixar")->assertForbidden();
    }

    public function test_teacher_can_mark_attendance_makeup_and_need(): void
    {
        $teacher = User::where('email', 'professor@flowupcni.com.br')->firstOrFail();
        $lucas = User::where('email', 'lucas.aluno@flowupcni.com.br')->firstOrFail();
        $lesson = $lucas->enrollments()->firstOrFail()->lessons()->where('sequence_number', 10)->firstOrFail();

        $this->actingAs($teacher)
            ->post("/professor/aulas/{$lesson->id}/presenca", [
                'attendance_status' => 'makeup_scheduled',
                'makeup_date' => now()->addDays(5)->toDateString(),
                'makeup_time' => '16:00',
                'makeup_notes' => 'Reposição marcada no Lab 01',
                'student_need_flag' => '1',
                'student_need_level' => 'high',
                'student_need_details' => 'Reforçar uso de formulários online.',
            ])
            ->assertRedirect();

        $lesson->refresh();
        $this->assertEquals('makeup_scheduled', $lesson->attendance_status);
        $this->assertTrue($lesson->student_need_flag);
        $this->assertDatabaseHas('student_needs', [
            'student_lesson_id' => $lesson->id,
            'severity' => 'urgent',
        ]);
    }
}
