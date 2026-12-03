<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\StudentGrade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function store(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $data = $request->validate([
            'grade_type' => ['required', 'in:module,participation,project,exam'],
            'module_title' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_score' => ['nullable', 'numeric', 'min:1', 'max:100'],
            'evaluated_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ], [
            'title.required' => 'Informe a descrição da avaliação ou participação.',
            'score.required' => 'Informe a nota obtida.',
        ]);

        $maxScore = isset($data['max_score']) && $data['max_score'] !== '' ? (float) $data['max_score'] : 10.0;
        $score = min($maxScore, (float) $data['score']);

        StudentGrade::create([
            'enrollment_id' => $enrollment->id,
            'student_id' => $enrollment->student_id,
            'teacher_id' => $request->user()->id,
            'grade_type' => $data['grade_type'],
            'module_title' => ($data['module_title'] ?? null) ?: null,
            'title' => $data['title'],
            'score' => $score,
            'max_score' => $maxScore,
            'evaluated_date' => $data['evaluated_date'],
            'notes' => ($data['notes'] ?? null) ?: null,
        ]);

        return back()->with('success', 'Nota lançada com sucesso! Já está visível no boletim e no histórico do aluno.');
    }

    public function destroy(StudentGrade $grade): RedirectResponse
    {
        $grade->delete();

        return back()->with('success', 'Nota removida do boletim.');
    }
}
