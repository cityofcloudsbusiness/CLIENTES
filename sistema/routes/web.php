<?php

use App\Http\Controllers\Admin\ClassGroupController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CurriculumTemplateController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Guardian\GuardianPortalController;
use App\Http\Controllers\HandoutDownloadController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\Teacher\TeacherPortalController;
use Illuminate\Support\Facades\Route;

// Public SEO Pages
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/cursos/{course:slug}', [PublicController::class, 'courseShow'])->name('courses.show');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('robots');

// Authentication
Route::get('/entrar', [AuthController::class, 'showLogin'])->name('login');
Route::post('/entrar', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/sair', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Secure Handout Download (strictly isolated by course & role)
Route::get('/apostilas/{handout}/baixar', [HandoutDownloadController::class, 'download'])
    ->middleware('auth')
    ->name('handouts.download');

// =========================================================================
// ADMIN AREA
// =========================================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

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

        // Class Groups (Turmas)
        Route::get('/turmas', [ClassGroupController::class, 'index'])->name('classes.index');
        Route::post('/turmas', [ClassGroupController::class, 'store'])->name('classes.store');
        Route::put('/turmas/{classGroup}', [ClassGroupController::class, 'update'])->name('classes.update');
        Route::delete('/turmas/{classGroup}', [ClassGroupController::class, 'destroy'])->name('classes.destroy');

        // Students & Enrollments
        Route::get('/alunos', [StudentController::class, 'index'])->name('students.index');
        Route::post('/alunos', [StudentController::class, 'store'])->name('students.store');
        Route::get('/alunos/{student}/editar', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/alunos/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::post('/alunos/{student}/matricular', [StudentController::class, 'addEnrollment'])->name('students.enroll');

        // Enrollment Schedule Management & Class/Module Transfer Adjustment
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

        // Staff, Parents & School Settings
        Route::get('/usuarios', [UserController::class, 'index'])->name('users.index');
        Route::post('/usuarios', [UserController::class, 'store'])->name('users.store');
        Route::patch('/usuarios/{user}/alternar', [UserController::class, 'toggleActive'])->name('users.toggle');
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
