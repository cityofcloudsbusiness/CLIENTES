<?php

namespace App\Http\Controllers;

use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\CurriculumTemplate;
use App\Models\Enrollment;
use App\Models\IntensiveEnrollment;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ReportPdfController extends Controller
{
    protected function schoolLogoBase64(): ?string
    {
        $path = public_path('images/logo-cni.png');
        if (! file_exists($path)) {
            $path = dirname(base_path()).'/images/logo-cni.png';
        }
        if (file_exists($path)) {
            return 'data:image/png;base64,'.base64_encode((string) file_get_contents($path));
        }

        return null;
    }

    /**
     * Export Student Bulletin + Complete Lesson History + Grades as PDF.
     */
    public function enrollmentReport(Request $request, Enrollment $enrollment): Response
    {
        $user = $request->user();
        $canView = $user->isAdmin()
            || $user->isTeacher()
            || ($user->isStudent() && $enrollment->student_id === $user->id)
            || ($user->isGuardian() && $user->students()->where('users.id', $enrollment->student_id)->exists());

        abort_unless($canView, 403);

        $enrollment->load([
            'student.guardians',
            'course',
            'classGroup.teacher',
            'lessons',
            'grades.teacher',
            'needs.teacher',
        ]);

        $stats = $enrollment->attendanceStats();
        $gradeStats = $enrollment->gradeStats();
        $logo = $this->schoolLogoBase64();
        $schoolName = Setting::getValue('school_name', 'Flow Up • CNI Centro de Formação Profissional');

        $pdf = Pdf::loadView('pdf.enrollment-report', compact(
            'enrollment',
            'stats',
            'gradeStats',
            'logo',
            'schoolName'
        ))->setPaper('a4', 'portrait');

        $filename = 'boletim-historico-'.Str::slug($enrollment->student->name).'-'.Str::slug($enrollment->course->name).'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export Intensive Module Ficha (variable duration sessions, hours, absences, makeups, conclusion) as PDF.
     */
    public function intensiveReport(Request $request, IntensiveEnrollment $intensive): Response
    {
        $user = $request->user();
        $canView = $user->isAdmin()
            || $user->isTeacher()
            || ($user->isStudent() && $intensive->student_id === $user->id)
            || ($user->isGuardian() && $user->students()->where('users.id', $intensive->student_id)->exists());

        abort_unless($canView, 403);

        $intensive->load(['student.guardians', 'teacher', 'course', 'sessions.teacher']);
        $metrics = $intensive->metrics();
        $logo = $this->schoolLogoBase64();
        $schoolName = Setting::getValue('school_name', 'Flow Up • CNI Centro de Formação Profissional');

        $pdf = Pdf::loadView('pdf.intensive-report', compact(
            'intensive',
            'metrics',
            'logo',
            'schoolName'
        ))->setPaper('a4', 'portrait');

        $filename = 'ficha-intensivo-'.Str::slug($intensive->student->name).'-'.Str::slug($intensive->title).'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export Complete Course Syllabus (Ementa + Carga Horária) as PDF.
     */
    public function courseSyllabus(Course $course): Response
    {
        $course->load(['curriculumTemplate.modules.lessons', 'handouts', 'classGroups.teacher']);
        $logo = $this->schoolLogoBase64();
        $schoolName = Setting::getValue('school_name', 'Flow Up • CNI Centro de Formação Profissional');

        $pdf = Pdf::loadView('pdf.course-syllabus', compact(
            'course',
            'logo',
            'schoolName'
        ))->setPaper('a4', 'portrait');

        $filename = 'ementa-'.Str::slug($course->name).'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export Curriculum Template Syllabus as PDF.
     */
    public function templateSyllabus(CurriculumTemplate $template): Response
    {
        $template->load('modules.lessons');
        $logo = $this->schoolLogoBase64();
        $schoolName = Setting::getValue('school_name', 'Flow Up • CNI Centro de Formação Profissional');

        $pdf = Pdf::loadView('pdf.template-syllabus', compact(
            'template',
            'logo',
            'schoolName'
        ))->setPaper('a4', 'portrait');

        $filename = 'grade-modelo-'.Str::slug($template->code ?: $template->name).'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export Class Group Summary (Students, Attendance, Grade Averages, Class Diary) as PDF.
     */
    public function classReport(Request $request, ClassGroup $classGroup): Response
    {
        abort_unless($request->user()->isAdmin() || $request->user()->isTeacher(), 403);

        $classGroup->load([
            'course',
            'teacher',
            'activeEnrollments.student',
            'activeEnrollments.lessons',
            'activeEnrollments.grades',
            'sessionLogs.teacher',
        ]);

        $logo = $this->schoolLogoBase64();
        $schoolName = Setting::getValue('school_name', 'Flow Up • CNI Centro de Formação Profissional');

        $pdf = Pdf::loadView('pdf.class-report', compact(
            'classGroup',
            'logo',
            'schoolName'
        ))->setPaper('a4', 'landscape');

        $filename = 'relatorio-turma-'.Str::slug($classGroup->name).'.pdf';

        return $pdf->download($filename);
    }
}
