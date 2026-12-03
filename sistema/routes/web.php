<?php

use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\ClassGroupController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CurriculumTemplateController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\Guardian\GuardianPortalController;
use App\Http\Controllers\HandoutDownloadController;
use App\Http\Controllers\IntensiveController;
use App\Http\Controllers\MakeupController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportPdfController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\Teacher\TeacherPortalController;
use Illuminate\Support\Facades\Route;

// Public SEO Pages
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/cursos/{course:slug}', [PublicController::class, 'courseShow'])->name('courses.show');
Route::get('/cursos/{course:slug}/ementa-pdf', [ReportPdfController::class, 'courseSyllabus'])->name('courses.syllabus-pdf');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('robots');

// Authentication
Route::get('/entrar', [AuthController::class, 'showLogin'])->name('login');
Route::post('/entrar', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/sair', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Secure Handout Download & PDF Reports
Route::middleware('auth')->group(function () {
    Route::get('/apostilas/{handout}/baixar', [HandoutDownloadController::class, 'download'])->name('handouts.download');

    // PDF Exports (Boletim/Histórico, Ficha Intensivo, Ementa, Relatório de Turma)
    Route::get('/relatorios/matricula/{enrollment}/boletim-pdf', [ReportPdfController::class, 'enrollmentReport'])->name('reports.enrollment-pdf');
    Route::get('/relatorios/intensivo/{intensive}/pdf', [ReportPdfController::class, 'intensiveReport'])->name('reports.intensive-pdf');
    Route::get('/relatorios/grade/{template}/pdf', [ReportPdfController::class, 'templateSyllabus'])->name('reports.template-pdf');
    Route::get('/relatorios/turma/{classGroup}/pdf', [ReportPdfController::class, 'classReport'])->name('reports.class-pdf');
});

// =========================================================================
// INTENSIVE MODULES AREA (Isolated Tab for Admin & Teachers)
// =========================================================================
Route::middleware(['auth', 'role:admin,teacher'])
    ->prefix('intensivos')
    ->name('intensives.')
    ->group(function () {
        Route::get('/', [IntensiveController::class, 'index'])->name('index');
        Route::post('/', [IntensiveController::class, 'store'])->name('store');
        Route::get('/{intensive}', [IntensiveController::class, 'show'])->name('show');
        Route::post('/{intensive}/encontros', [IntensiveController::class, 'storeSession'])->name('sessions.store');
        Route::put('/encontros/{session}', [IntensiveController::class, 'updateSession'])->name('sessions.update');
        Route::delete('/encontros/{session}', [IntensiveController::class, 'destroySession'])->name('sessions.destroy');
        Route::put('/{intensive}/conclusao', [IntensiveController::class, 'updateConclusion'])->name('conclusion.update');
        Route::delete('/{intensive}', [IntensiveController::class, 'destroy'])->name('destroy');
    });

// =========================================================================
// GRADES (Module & Participation) — Teachers & Admins
// =========================================================================
Route::middleware(['auth', 'role:admin,teacher'])->group(function () {
    Route::post('/matriculas/{enrollment}/notas', [GradeController::class, 'store'])->name('grades.store');
    Route::delete('/notas/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');
});

// =========================================================================
// ADMIN AREA
// =========================================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Makeup Confirmation & Assignment Queue (Admin confirms & assigns Teacher by ID, or creates direct!)
        Route::get('/reposicoes', [MakeupController::class, 'adminIndex'])->name('makeups.index');
        Route::post('/reposicoes', [MakeupController::class, 'storeDirect'])->name('makeups.store');
        Route::post('/reposicoes/{makeup}/confirmar', [MakeupController::class, 'confirm'])->name('makeups.confirm');
        Route::post('/reposicoes/{makeup}/recusar', [MakeupController::class, 'reject'])->name('makeups.reject');

        // Full System JSON Backup inside public_html/backup/
        Route::get('/backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('/backups/gerar', [BackupController::class, 'generate'])->name('backups.generate');
        Route::get('/backups/{filename}/baixar', [BackupController::class, 'download'])->name('backups.download');
        Route::delete('/backups/{filename}', [BackupController::class, 'destroy'])->name('backups.destroy');

        // Curriculum Templates (Recursos Externos / Grades Modelo)
        Route::get('/grades-modelo', [CurriculumTemplateController::class, 'index'])->name('templates.index');
        Route::post('/grades-modelo', [CurriculumTemplateController::class, 'store'])->name('templates.store');
        Route::get('/grades-modelo/{template}', [CurriculumTemplateController::class, 'show'])->name('templates.show');
        Route::put('/grades-modelo/{template}', [CurriculumTemplateController::class, 'update'])->name('templates.update');
        Route::delete('/grades-modelo/{template}', [CurriculumTemplateController::class, 'destroy'])->name('templates.destroy');
        Route::post('/grades-modelo/{template}/modulos', [CurriculumTemplateController::class, 'storeModule'])->name('templates.modules.store');
        Route::delete('/grades-modelo/{template}/modulos/{module}', [CurriculumTemplateController::class, 'destroyModule'])->name('templates.modules.destroy');
        Route::post('/grades-modelo/{template}/aulas', [CurriculumTemplateController::class, 'storeLesson'])->name('templates.lessons.store');
        Route::put('/grades-modelo/{template}/aulas/{lesson}', [CurriculumTemplateController::class, 'updateLesson'])->name('templates.lessons.update');
        Route::delete('/grades-modelo/{template}/aulas/{lesson}', [CurriculumTemplateController::class, 'destroyLesson'])->name('templates.lessons.destroy');
        Route::post('/grades-modelo/{template}/importar-json', [CurriculumTemplateController::class, 'importJson'])->name('templates.import');
        Route::get('/grades-modelo/{template}/exportar-json', [CurriculumTemplateController::class, 'exportJson'])->name('templates.export');

        // Courses & Isolated Course Handouts (Apostilas)
        Route::get('/cursos', [CourseController::class, 'index'])->name('courses.index');
        Route::post('/cursos', [CourseController::class, 'store'])->name('courses.store');
        Route::get('/cursos/{course}', [CourseController::class, 'show'])->name('courses.show');
        Route::put('/cursos/{course}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('/cursos/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
        Route::post('/cursos/{course}/apostilas', [CourseController::class, 'storeHandout'])->name('courses.handouts.store');
        Route::delete('/cursos/{course}/apostilas/{handout}', [CourseController::class, 'destroyHandout'])->name('courses.handouts.destroy');

        // Class Groups (Turmas + Collective Reschedule!)
        Route::get('/turmas', [ClassGroupController::class, 'index'])->name('classes.index');
        Route::post('/turmas', [ClassGroupController::class, 'store'])->name('classes.store');
        Route::put('/turmas/{classGroup}', [ClassGroupController::class, 'update'])->name('classes.update');
        Route::post('/turmas/{classGroup}/reajustar', [ClassGroupController::class, 'reschedule'])->name('classes.reschedule');
        Route::delete('/turmas/{classGroup}', [ClassGroupController::class, 'destroy'])->name('classes.destroy');

        // Students & Enrollments
        Route::get('/alunos', [StudentController::class, 'index'])->name('students.index');
        Route::post('/alunos', [StudentController::class, 'store'])->name('students.store');
        Route::get('/alunos/{student}/editar', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/alunos/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::post('/alunos/{student}/matricular', [StudentController::class, 'addEnrollment'])->name('students.enroll');

        // Enrollment Schedule Management & Class/Day/Time/Module Transfer Adjustment
        Route::get('/matriculas/{enrollment}', [EnrollmentController::class, 'show'])->name('enrollments.show');
        Route::post('/matriculas/{enrollment}/ajustar-cronograma', [EnrollmentController::class, 'adjustSchedule'])->name('enrollments.adjust');
        Route::patch('/matriculas/{enrollment}/status', [EnrollmentController::class, 'updateStatus'])->name('enrollments.status');
        Route::put('/aulas-aluno/{lesson}', [EnrollmentController::class, 'updateLesson'])->name('student-lessons.update');

        // Holidays & Academic Calendar (Editable)
        Route::get('/feriados', [HolidayController::class, 'index'])->name('holidays.index');
        Route::post('/feriados', [HolidayController::class, 'store'])->name('holidays.store');
        Route::put('/feriados/{holiday}', [HolidayController::class, 'update'])->name('holidays.update');
        Route::patch('/feriados/{holiday}/alternar', [HolidayController::class, 'toggle'])->name('holidays.toggle');
        Route::delete('/feriados/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');
        Route::post('/feriados/gerar-ano', [HolidayController::class, 'seedYear'])->name('holidays.seed-year');
        Route::post('/feriados/recalcular-cronogramas', [HolidayController::class, 'recalculateSchedules'])->name('holidays.recalculate');

        // Staff, Parents (with fast Search API for 600+ students!) & School Settings
        Route::get('/usuarios', [UserController::class, 'index'])->name('users.index');
        Route::post('/usuarios', [UserController::class, 'store'])->name('users.store');
        Route::put('/responsaveis/{user}/alunos', [UserController::class, 'updateGuardianStudents'])->name('guardians.students.update');
        Route::patch('/usuarios/{user}/alternar', [UserController::class, 'toggleActive'])->name('users.toggle');
        Route::get('/api/buscar-alunos', [UserController::class, 'searchStudents'])->name('api.search-students');
        Route::get('/api/buscar-responsaveis', [UserController::class, 'searchGuardians'])->name('api.search-guardians');
        Route::get('/configuracoes', [UserController::class, 'settings'])->name('settings');
        Route::put('/configuracoes', [UserController::class, 'updateSettings'])->name('settings.update');
    });

// =========================================================================
// TEACHER AREA (Accessible by Teachers and Admins)
// =========================================================================
Route::middleware(['auth', 'role:teacher,admin'])
    ->prefix('professor')
    ->name('teacher.')
    ->group(function () {
        Route::get('/', [TeacherPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/turmas/{classGroup}/chamada', [TeacherPortalController::class, 'attendanceGrid'])->name('grid');
        Route::post('/turmas/{classGroup}/diario', [TeacherPortalController::class, 'saveSessionLog'])->name('diary.store');
        Route::post('/aulas/{lesson}/presenca', [TeacherPortalController::class, 'updateAttendance'])->name('attendance.update');
        Route::get('/alunos/{enrollment}', [TeacherPortalController::class, 'studentProfile'])->name('student');
        Route::post('/alunos/{enrollment}/necessidades', [TeacherPortalController::class, 'storeNeed'])->name('needs.store');
        Route::patch('/necessidades/{need}/status', [TeacherPortalController::class, 'updateNeedStatus'])->name('needs.status');

        // Teacher Makeup Requests, Acknowledgement & Completion
        Route::post('/alunos/{enrollment}/reposicoes', [MakeupController::class, 'storeTeacherRequest'])->name('makeups.request');
        Route::post('/reposicoes/{makeup}/ciente', [MakeupController::class, 'acknowledge'])->name('makeups.acknowledge');
        Route::post('/reposicoes/{makeup}/concluir', [MakeupController::class, 'complete'])->name('makeups.complete');
    });

// =========================================================================
// STUDENT AREA
// =========================================================================
Route::middleware(['auth', 'role:student'])
    ->prefix('aluno')
    ->name('student.')
    ->group(function () {
        Route::get('/', [StudentPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/cronograma/{enrollment}', [StudentPortalController::class, 'schedule'])->name('schedule');
        Route::get('/apostilas', [StudentPortalController::class, 'handouts'])->name('handouts');
    });

// =========================================================================
// PARENT / GUARDIAN AREA
// =========================================================================
Route::middleware(['auth', 'role:guardian'])
    ->prefix('responsavel')
    ->name('guardian.')
    ->group(function () {
        Route::get('/', [GuardianPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/filho/{student}', [GuardianPortalController::class, 'childDetail'])->name('child');
    });
