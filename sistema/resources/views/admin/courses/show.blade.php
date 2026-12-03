@extends('layouts.portal')

@section('title', $course->name.' — Apostilas e Curso')
@section('page_title', $course->name)
@section('page_subtitle', 'Gerencie as apostilas isoladas exclusivamente para este curso e configurações de SEO.')

@section('header_actions')
    <a href="{{ route('admin.courses.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">← Todos os Cursos</a>
    <a href="{{ route('courses.syllabus-pdf', $course) }}" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold">📄 Ementa PDF</a>
    <a href="{{ route('courses.show', $course) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-teal-50 text-teal-800 text-xs font-bold hover:bg-teal-100">Ver Página SEO ↗</a>
@endsection

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Upload Handout (Isolated to THIS course) -->
    <div class="lg:col-span-5 space-y-6">
        <div class="bg-white rounded-2xl border-2 border-[#FFC727]/60 p-6 shadow-xs">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[11px] font-extrabold uppercase tracking-wider mb-2">Exclusivo deste Curso</span>
            <h2 class="text-base font-extrabold text-brand-navy mb-1">Carregar Nova Apostila</h2>
            <p class="text-xs text-slate-500 mb-4">Apenas alunos matriculados em <strong>{{ $course->name }}</strong>, seus pais e professores terão acesso a este material.</p>

            <form method="POST" action="{{ route('admin.courses.handouts.store', $course) }}" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Título da Apostila *</label>
                    <input type="text" name="title" required placeholder="Ex: Apostila Módulo 1 — Windows e Office" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                @if($course->curriculumTemplate && $course->curriculumTemplate->modules->isNotEmpty())
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Vincular a um Módulo (opcional)</label>
                    <select name="curriculum_module_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">Geral do Curso</option>
                        @foreach($course->curriculumTemplate->modules as $mod)
                            <option value="{{ $mod->id }}">{{ $mod->title }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Arquivo da Apostila (PDF, DOCX, PPTX, ZIP — até 25MB)</label>
                    <input type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.txt" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-navy file:text-white hover:file:bg-brand-navy-light cursor-pointer">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ou Link Externo (Google Drive / PDF online)</label>
                    <input type="url" name="external_url" placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Observações</label>
                    <textarea name="description" rows="2" placeholder="Ex: Trazer impressa ou acompanhar no computador da sala." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-sm cursor-pointer">
                    ⬆ Salvar Apostila no Curso
                </button>
            </form>
        </div>

        <!-- Edit Course Details -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-brand-navy mb-4">Editar Configurações do Curso & SEO</h2>
            <form method="POST" action="{{ route('admin.courses.update', $course) }}" class="space-y-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nome do Curso *</label>
                    <input type="text" name="name" value="{{ old('name', $course->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Grade Modelo Vinculada</label>
                    <select name="curriculum_template_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">Sem grade modelo</option>
                        @foreach($templates as $tpl)
                            <option value="{{ $tpl->id }}" @selected($course->curriculum_template_id === $tpl->id)>{{ $tpl->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Duração (meses)</label>
                        <input type="number" name="duration_months" value="{{ old('duration_months', $course->duration_months) }}" min="1" max="60" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rótulo</label>
                        <input type="text" name="duration_label" value="{{ old('duration_label', $course->duration_label) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Aulas/semana</label>
                        <input type="number" name="lessons_per_week" value="{{ old('lessons_per_week', $course->lessons_per_week) }}" min="1" max="5" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Minutos/aula</label>
                        <input type="number" name="lesson_duration_minutes" value="{{ old('lesson_duration_minutes', $course->lesson_duration_minutes) }}" min="30" max="360" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Descrição Curta</label>
                    <textarea name="short_description" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('short_description', $course->short_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">SEO Title (Google)</label>
                    <input type="text" name="seo_title" value="{{ old('seo_title', $course->seo_title) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">SEO Meta Description (Google)</label>
                    <textarea name="seo_description" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('seo_description', $course->seo_description) }}</textarea>
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold text-slate-700">
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="featured_on_home" value="1" @checked($course->featured_on_home)> Destaque na Home</label>
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" @checked($course->is_active)> Curso Ativo</label>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-navy text-white text-xs font-bold hover:bg-brand-navy-light cursor-pointer">Atualizar Curso</button>
            </form>
        </div>
    </div>

    <!-- Course Handouts List -->
    <div class="lg:col-span-7 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-extrabold text-brand-navy">Apostilas de {{ $course->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $course->handouts->count() }} material(is) isolado(s) neste curso</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($course->handouts as $handout)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 font-extrabold text-xs flex items-center justify-center shrink-0">
                                PDF
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-sm text-brand-navy">{{ $handout->title }}</p>
                                @if($handout->module)
                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[11px] font-semibold">{{ $handout->module->title }}</span>
                                @endif
                                @if($handout->description)
                                    <p class="text-xs text-slate-500 mt-1">{{ $handout->description }}</p>
                                @endif
                                <p class="text-[11px] text-slate-400 mt-1">
                                    {{ $handout->original_filename ?: ($handout->external_url ? 'Link externo' : 'Arquivo') }} • {{ $handout->formattedSize() }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('handouts.download', $handout) }}" class="px-3.5 py-2 rounded-xl bg-teal-50 text-teal-800 text-xs font-bold hover:bg-teal-100 transition">
                                ⬇ Baixar
                            </a>
                            <form method="POST" action="{{ route('admin.courses.handouts.destroy', [$course, $handout]) }}" onsubmit="return confirm('Excluir esta apostila?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-2 rounded-xl bg-rose-50 text-rose-700 text-xs font-bold hover:bg-rose-100 cursor-pointer">Excluir</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">
                        Nenhuma apostila carregada para este curso ainda. Use o formulário ao lado para subir o primeiro PDF!
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
