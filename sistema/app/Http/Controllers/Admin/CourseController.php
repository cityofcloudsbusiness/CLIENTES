<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CurriculumTemplate;
use App\Models\Handout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()
            ->with(['curriculumTemplate'])
            ->withCount(['handouts', 'classGroups', 'enrollments'])
            ->orderBy('name')
            ->get();

        $templates = CurriculumTemplate::orderBy('name')->get();

        return view('admin.courses.index', compact('courses', 'templates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:280'],
            'description' => ['nullable', 'string'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:60'],
            'duration_label' => ['nullable', 'string', 'max:80'],
            'lesson_duration_minutes' => ['required', 'integer', 'min:30', 'max:360'],
            'lessons_per_week' => ['required', 'integer', 'min:1', 'max:5'],
            'curriculum_template_id' => ['nullable', 'exists:curriculum_templates,id'],
            'accent_color' => ['nullable', 'in:amber,coral,teal,navy'],
            'featured_on_home' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:300'],
        ]);

        $data['duration_label'] = $data['duration_label'] ?: $this->defaultDurationLabel((int) $data['duration_months']);
        $data['accent_color'] = $data['accent_color'] ?: 'amber';
        $data['featured_on_home'] = $request->boolean('featured_on_home', true);
        $data['is_active'] = true;

        $course = Course::create($data);

        return redirect()->route('admin.courses.show', $course)
            ->with('success', 'Curso criado com sucesso! Você já pode carregar as apostilas exclusivas deste curso.');
    }

    public function show(Course $course): View
    {
        $course->load([
            'curriculumTemplate.modules.lessons',
            'handouts.module',
            'classGroups.teacher',
        ]);

        $templates = CurriculumTemplate::orderBy('name')->get();

        return view('admin.courses.show', compact('course', 'templates'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:courses,slug,'.$course->id],
            'short_description' => ['nullable', 'string', 'max:280'],
            'description' => ['nullable', 'string'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:60'],
            'duration_label' => ['nullable', 'string', 'max:80'],
            'lesson_duration_minutes' => ['required', 'integer', 'min:30', 'max:360'],
            'lessons_per_week' => ['required', 'integer', 'min:1', 'max:5'],
            'curriculum_template_id' => ['nullable', 'exists:curriculum_templates,id'],
            'accent_color' => ['nullable', 'in:amber,coral,teal,navy'],
            'featured_on_home' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:300'],
        ]);

        if (! empty($data['slug'])) {
            $data['slug'] = Str::slug($data['slug']);
        } else {
            unset($data['slug']);
        }

        $data['duration_label'] = $data['duration_label'] ?: $this->defaultDurationLabel((int) $data['duration_months']);
        $data['featured_on_home'] = $request->boolean('featured_on_home');
        $data['is_active'] = $request->boolean('is_active');

        $course->update($data);

        return back()->with('success', 'Dados do curso atualizados.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        foreach ($course->handouts as $handout) {
            if ($handout->file_path) {
                Storage::disk('public')->delete($handout->file_path);
            }
        }

        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Curso removido com sucesso.');
    }

    /**
     * Upload an isolated Handout (Apostila) strictly bound to this Course.
     */
    public function storeHandout(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'curriculum_module_id' => ['nullable', 'exists:curriculum_modules,id'],
            'file' => ['nullable', 'file', 'max:25600', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,txt'],
            'external_url' => ['nullable', 'url', 'max:500'],
        ], [
            'file.max' => 'O arquivo da apostila deve ter no máximo 25 MB.',
            'file.mimes' => 'Formatos aceitos: PDF, Word, PowerPoint, Excel, ZIP ou TXT.',
        ]);

        if (! $request->hasFile('file') && empty($data['external_url'])) {
            return back()->withErrors([
                'file' => 'Envie um arquivo de apostila ou informe um link externo.',
            ]);
        }

        $filePath = null;
        $originalFilename = null;
        $fileSize = null;
        $mimeType = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalFilename = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            $mimeType = $file->getClientMimeType();
            $filePath = $file->store("handouts/course_{$course->id}", 'public');
        }

        $nextOrder = ($course->handouts()->max('order_index') ?? 0) + 1;

        $course->handouts()->create([
            'curriculum_module_id' => $data['curriculum_module_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => $filePath,
            'original_filename' => $originalFilename,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'external_url' => $data['external_url'] ?? null,
            'order_index' => $nextOrder,
            'uploaded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Apostila carregada e vinculada exclusivamente ao curso '.$course->name.'!');
    }

    public function destroyHandout(Course $course, Handout $handout): RedirectResponse
    {
        abort_unless($handout->course_id === $course->id, 404);

        if ($handout->file_path) {
            Storage::disk('public')->delete($handout->file_path);
        }

        $handout->delete();

        return back()->with('success', 'Apostila removida do curso.');
    }

    protected function defaultDurationLabel(int $months): string
    {
        return match ($months) {
            6 => '6 meses',
            12 => '1 ano',
            18 => '1 ano e 6 meses',
            24 => '2 anos',
            default => "{$months} meses",
        };
    }
}
