<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CurriculumLesson;
use App\Models\CurriculumModule;
use App\Models\CurriculumTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CurriculumTemplateController extends Controller
{
    public function index(): View
    {
        $templates = CurriculumTemplate::query()
            ->withCount(['modules', 'lessons', 'courses'])
            ->orderBy('name')
            ->get();

        return view('admin.templates.index', compact('templates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:curriculum_templates,code'],
            'description' => ['nullable', 'string'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:60'],
            'lessons_per_week' => ['required', 'integer', 'min:1', 'max:5'],
            'lesson_duration_minutes' => ['required', 'integer', 'min:30', 'max:360'],
            'external_source_url' => ['nullable', 'url', 'max:500'],
        ]);

        $template = CurriculumTemplate::create($data);

        return redirect()->route('admin.templates.show', $template)
            ->with('success', 'Recurso externo / grade modelo criado! Agora adicione os módulos e aulas.');
    }

    public function show(CurriculumTemplate $template): View
    {
        $template->load(['modules.lessons', 'courses']);

        return view('admin.templates.show', compact('template'));
    }

    public function update(Request $request, CurriculumTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:curriculum_templates,code,'.$template->id],
            'description' => ['nullable', 'string'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:60'],
            'lessons_per_week' => ['required', 'integer', 'min:1', 'max:5'],
            'lesson_duration_minutes' => ['required', 'integer', 'min:30', 'max:360'],
            'external_source_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $template->update($data);

        return back()->with('success', 'Grade modelo atualizada com sucesso.');
    }

    public function destroy(CurriculumTemplate $template): RedirectResponse
    {
        $template->delete();

        return redirect()->route('admin.templates.index')
            ->with('success', 'Recurso externo / grade modelo removido.');
    }

    public function storeModule(Request $request, CurriculumTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:20'],
            'order_index' => ['nullable', 'integer', 'min:1'],
        ]);

        $nextOrder = ($template->modules()->max('order_index') ?? 0) + 1;
        $template->modules()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?: '#0F2537',
            'order_index' => $data['order_index'] ?? $nextOrder,
        ]);

        return back()->with('success', 'Módulo adicionado à grade modelo.');
    }

    public function destroyModule(CurriculumTemplate $template, CurriculumModule $module): RedirectResponse
    {
        abort_unless($module->curriculum_template_id === $template->id, 404);
        $module->delete();
        $template->resequenceLessons();

        return back()->with('success', 'Módulo excluído e sequência de aulas reordenada.');
    }

    public function storeLesson(Request $request, CurriculumTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'curriculum_module_id' => ['required', 'exists:curriculum_modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'duration_minutes' => ['nullable', 'integer', 'min:30', 'max:360'],
            'external_resource_url' => ['nullable', 'url', 'max:500'],
        ]);

        $module = CurriculumModule::where('curriculum_template_id', $template->id)
            ->findOrFail($data['curriculum_module_id']);

        $maxSeq = ($template->lessons()->max('sequence_number') ?? 0) + 1;

        CurriculumLesson::create([
            'curriculum_template_id' => $template->id,
            'curriculum_module_id' => $module->id,
            'sequence_number' => $maxSeq,
            'title' => $data['title'],
            'content' => $data['content'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? $template->lesson_duration_minutes,
            'external_resource_url' => $data['external_resource_url'] ?? null,
        ]);

        $template->resequenceLessons();

        return back()->with('success', 'Aula adicionada ao módulo com sucesso!');
    }

    public function updateLesson(Request $request, CurriculumTemplate $template, CurriculumLesson $lesson): RedirectResponse
    {
        abort_unless($lesson->curriculum_template_id === $template->id, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'duration_minutes' => ['nullable', 'integer', 'min:30', 'max:360'],
            'external_resource_url' => ['nullable', 'url', 'max:500'],
        ]);

        $lesson->update($data);

        return back()->with('success', 'Conteúdo da aula atualizado.');
    }

    public function destroyLesson(CurriculumTemplate $template, CurriculumLesson $lesson): RedirectResponse
    {
        abort_unless($lesson->curriculum_template_id === $template->id, 404);
        $lesson->delete();
        $template->resequenceLessons();

        return back()->with('success', 'Aula removida e sequência recalculada.');
    }

    /**
     * Import external JSON syllabus into a reusable curriculum template.
     */
    public function importJson(Request $request, CurriculumTemplate $template): RedirectResponse
    {
        $request->validate([
            'json_payload' => ['required', 'string'],
            'replace_existing' => ['nullable', 'boolean'],
        ]);

        $decoded = json_decode($request->input('json_payload'), true);

        if (! is_array($decoded) || ! isset($decoded['modules']) || ! is_array($decoded['modules'])) {
            return back()->withErrors([
                'json_payload' => 'JSON inválido. Use o formato {"modules":[{"title":"Módulo 1","lessons":[{"title":"Aula 1","content":"..."}]}]}.',
            ]);
        }

        DB::transaction(function () use ($template, $decoded, $request) {
            if ($request->boolean('replace_existing')) {
                $template->modules()->delete();
            }

            $moduleOrder = ($template->modules()->max('order_index') ?? 0) + 1;
            $seq = ($template->lessons()->max('sequence_number') ?? 0) + 1;

            foreach ($decoded['modules'] as $modData) {
                if (empty($modData['title'])) {
                    continue;
                }

                $module = $template->modules()->create([
                    'order_index' => $moduleOrder++,
                    'title' => (string) $modData['title'],
                    'description' => $modData['description'] ?? null,
                    'color' => $modData['color'] ?? '#0F2537',
                ]);

                foreach ($modData['lessons'] ?? [] as $lessonData) {
                    if (empty($lessonData['title'])) {
                        continue;
                    }

                    CurriculumLesson::create([
                        'curriculum_template_id' => $template->id,
                        'curriculum_module_id' => $module->id,
                        'sequence_number' => $seq++,
                        'title' => (string) $lessonData['title'],
                        'content' => $lessonData['content'] ?? null,
                        'duration_minutes' => (int) ($lessonData['duration_minutes'] ?? $template->lesson_duration_minutes),
                        'external_resource_url' => $lessonData['external_resource_url'] ?? null,
                    ]);
                }
            }

            $template->resequenceLessons();
        });

        return back()->with('success', 'Recurso externo importado com sucesso! Todas as aulas já estão prontas para aplicar aos alunos.');
    }

    public function exportJson(CurriculumTemplate $template): Response
    {
        $template->load('modules.lessons');

        $payload = [
            'name' => $template->name,
            'code' => $template->code,
            'duration_months' => $template->duration_months,
            'lessons_per_week' => $template->lessons_per_week,
            'lesson_duration_minutes' => $template->lesson_duration_minutes,
            'modules' => $template->modules->map(fn (CurriculumModule $m) => [
                'title' => $m->title,
                'description' => $m->description,
                'color' => $m->color,
                'lessons' => $m->lessons->map(fn (CurriculumLesson $l) => [
                    'sequence_number' => $l->sequence_number,
                    'title' => $l->title,
                    'content' => $l->content,
                    'duration_minutes' => $l->duration_minutes,
                    'external_resource_url' => $l->external_resource_url,
                ])->values()->all(),
            ])->values()->all(),
        ];

        $filename = ($template->code ? strtolower($template->code) : 'grade-'.$template->id).'.json';

        return response(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 200, [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
