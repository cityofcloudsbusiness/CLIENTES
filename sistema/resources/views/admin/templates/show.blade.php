@extends('layouts.portal')

@section('title', $template->name)
@section('page_title', $template->name)
@section('page_subtitle', $template->durationFormatted().' • '.$template->lessons_per_week.'x por semana • '.$template->lessonDurationFormatted().' por aula')

@section('header_actions')
    <a href="{{ route('admin.templates.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200">← Grades Modelo</a>
    <a href="{{ route('reports.template-pdf', $template) }}" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold">📄 Ementa PDF</a>
    <a href="{{ route('admin.templates.export', $template) }}" class="px-3.5 py-2 rounded-xl bg-brand-navy text-white text-xs font-bold hover:bg-brand-navy-light">Exportar JSON</a>
@endsection

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Left Sidebar Forms -->
    <div class="lg:col-span-4 space-y-6">
        <!-- Add Module -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <h2 class="font-extrabold text-brand-navy text-sm mb-3">+ Adicionar Módulo</h2>
            <form method="POST" action="{{ route('admin.templates.modules.store', $template) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Título do Módulo *</label>
                    <input type="text" name="title" required placeholder="Ex: Módulo 1 — Windows e Organização" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1">Descrição</label>
                        <input type="text" name="description" placeholder="Opcional" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Cor</label>
                        <input type="color" name="color" value="#00BFA6" class="w-full h-9 rounded-xl border border-slate-300 p-1 cursor-pointer">
                    </div>
                </div>
                <button type="submit" class="w-full py-2 rounded-xl bg-brand-navy text-white text-xs font-bold hover:bg-brand-navy-light cursor-pointer">Salvar Módulo</button>
            </form>
        </div>

        <!-- Add Lesson -->
        @if($template->modules->isNotEmpty())
        <div class="bg-white rounded-2xl border border-amber-200 bg-amber-50/20 p-5 shadow-xs">
            <h2 class="font-extrabold text-brand-navy text-sm mb-3">+ Alimentar Nova Aula (1h30)</h2>
            <form method="POST" action="{{ route('admin.templates.lessons.store', $template) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Módulo *</label>
                    <select name="curriculum_module_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach($template->modules as $mod)
                            <option value="{{ $mod->id }}">{{ $mod->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Título da Aula *</label>
                    <input type="text" name="title" required placeholder="Ex: Introdução a Planilhas e Fórmulas" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Conteúdo / O que o aluno verá nesta aula</label>
                    <textarea name="content" rows="3" placeholder="Tópicos práticos, exercícios e atividades de 1h30..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Recurso Externo da Aula (URL opcional)</label>
                    <input type="url" name="external_resource_url" placeholder="https://drive.google.com/..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy text-xs font-extrabold cursor-pointer">
                    + Adicionar Aula na Sequência
                </button>
            </form>
        </div>
        @endif

        <!-- Import External JSON -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <h2 class="font-extrabold text-brand-navy text-sm mb-1">Importar Recurso Externo (JSON)</h2>
            <p class="text-xs text-slate-500 mb-3">Cole uma grade completa em JSON para alimentar todos os módulos e aulas de uma vez.</p>
            <form method="POST" action="{{ route('admin.templates.import', $template) }}" class="space-y-3">
                @csrf
                <textarea name="json_payload" rows="4" placeholder='{"modules":[{"title":"Módulo 1","lessons":[{"title":"Aula 1","content":"..."}]}]}' class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono"></textarea>
                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="replace_existing" value="1" class="rounded border-slate-300">
                    <span>Substituir módulos existentes</span>
                </label>
                <button type="submit" class="w-full py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold cursor-pointer">Importar Grade JSON</button>
            </form>
        </div>
    </div>

    <!-- Right Modules & Lessons Builder -->
    <div class="lg:col-span-8 space-y-5">
        @forelse($template->modules as $module)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background-color: {{ $module->color ?: '#0F2537' }}"></span>
                        <div class="min-w-0">
                            <h3 class="font-extrabold text-brand-navy truncate">{{ $module->title }}</h3>
                            @if($module->description)
                                <p class="text-xs text-slate-500 truncate">{{ $module->description }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="text-xs font-bold text-slate-500">{{ $module->lessons->count() }} aula(s)</span>
                        <form method="POST" action="{{ route('admin.templates.modules.destroy', [$template, $module]) }}" onsubmit="return confirm('Excluir este módulo e suas aulas?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Excluir</button>
                        </form>
                    </div>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($module->lessons as $lesson)
                        <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3 hover:bg-slate-50/70">
                            <div class="flex items-start gap-3 min-w-0">
                                <span class="shrink-0 px-2.5 py-1 rounded-lg bg-brand-navy text-brand-gold text-xs font-extrabold">
                                    #{{ str_pad((string)$lesson->sequence_number, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-brand-navy">{{ $lesson->title }}</p>
                                    @if($lesson->content)
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $lesson->content }}</p>
                                    @endif
                                    <div class="mt-1.5 flex items-center gap-3 text-[11px] text-slate-400">
                                        <span>Duração: {{ $lesson->duration_minutes }} min</span>
                                        @if($lesson->external_resource_url)
                                            <a href="{{ $lesson->external_resource_url }}" target="_blank" rel="noopener" class="text-brand-teal font-semibold hover:underline">Recurso externo ↗</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.templates.lessons.destroy', [$template, $lesson]) }}" onsubmit="return confirm('Remover esta aula?')" class="shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-slate-400 hover:text-rose-600 font-semibold cursor-pointer">Remover</button>
                            </form>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">Nenhuma aula neste módulo ainda. Use o formulário ao lado para adicionar.</div>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-400">
                Adicione seu primeiro módulo ao lado ou importe um JSON completo.
            </div>
        @endforelse
    </div>
</div>
@endsection
