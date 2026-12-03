<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassGroupController extends Controller
{
    public function index(): View
    {
        $classGroups = ClassGroup::query()
            ->with(['course', 'teacher'])
            ->withCount('activeEnrollments')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $courses = Course::where('is_active', true)->orderBy('name')->get();
        $teachers = User::where('role', User::ROLE_TEACHER)->orderBy('name')->get();

        return view('admin.classes.index', compact('classGroups', 'courses', 'teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'day_of_week' => ['required', 'integer', 'min:0', 'max:6'],
            'start_time' => ['required', 'string', 'max:10'],
            'duration_minutes' => ['required', 'integer', 'min:30', 'max:360'],
            'room' => ['nullable', 'string', 'max:60'],
            'max_students' => ['required', 'integer', 'min:1', 'max:200'],
            'current_sequence_number' => ['nullable', 'integer', 'min:1'],
        ]);

        $data['current_sequence_number'] = $data['current_sequence_number'] ?? 1;
        $data['is_active'] = true;

        ClassGroup::create($data);

        return back()->with('success', 'Turma criada com sucesso!');
    }

    public function update(Request $request, ClassGroup $classGroup): RedirectResponse
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'day_of_week' => ['required', 'integer', 'min:0', 'max:6'],
            'start_time' => ['required', 'string', 'max:10'],
            'duration_minutes' => ['required', 'integer', 'min:30', 'max:360'],
            'room' => ['nullable', 'string', 'max:60'],
            'max_students' => ['required', 'integer', 'min:1', 'max:200'],
            'current_sequence_number' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $classGroup->update($data);

        return back()->with('success', 'Turma atualizada.');
    }

    public function destroy(ClassGroup $classGroup): RedirectResponse
    {
        $classGroup->delete();

        return back()->with('success', 'Turma excluída.');
    }
}
