@extends('layouts.portal')

@section('title', 'Grades Modelo / Recursos Externos')
@section('page_title', 'Grades Modelo & Recursos Externos')
@section('page_subtitle', 'Crie grades reutilizáveis (6 meses, 1 ano, 2 anos) com aulas de 1h30 e aplique automaticamente na matrícula de cada aluno.')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Create New Template Form -->
    <div class="lg:col-span-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs sticky top-24">
            <h2 class="text-base font-extrabold text-brand-navy mb-1">Nova Grade Modelo (Recurso Externo)</h2>
            <p class="text-xs text-slate-500 mb-5">Defina a estrutura padrão do curso. Depois de alimentada, basta informar a data de início do aluno.</p>

            <form method="POST" action="{{ route('admin.templates.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nome da Grade *</label>
                    <input type="text" name="name" required placeholder="Ex: Informática Profissional (1 Ano)" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Código</label>
                        <input type="text" name="code" placeholder="Ex: INF-12M" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Duração *</label>
                        <select name="duration_months" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                            <option value="6">6 meses</option>
                            <option value="12" selected>1 ano (12 meses)</option>
                            <option value="18">1 ano e 6 meses</option>
                            <option value="24">2 anos (24 meses)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Aulas / semana *</label>
                        <input type="number" name="lessons_per_week" value="1" min="1" max="5" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Minutos / aula *</label>
                        <input type="number" name="lesson_duration_minutes" value="90" min="30" max="360" step="15" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link de Recurso Externo (Drive / Portal)</label>
                    <input type="url" name="external_source_url" placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Descrição</label>
                    <textarea name="description" rows="2" placeholder="Objetivo geral da trilha de aprendizagem..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-sm shadow-xs transition cursor-pointer">
                    + Criar Grade Modelo
                </button>
            </form>
        </div>
    </div>

    <!-- Templates List -->
    <div class="lg:col-span-8 space-y-4">
        @forelse($templates as $tpl)
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            @if($tpl->code)
                                <span class="px-2.5 py-0.5 rounded-lg bg-brand-navy text-brand-gold text-xs font-extrabold">{{ $tpl->code }}</span>
                            @endif
                            <span class="px-2.5 py-0.5 rounded-lg bg-amber-50 text-amber-800 text-xs font-bold">{{ $tpl->durationFormatted() }}</span>
                            <span class="px-2.5 py-0.5 rounded-lg bg-teal-50 text-teal-800 text-xs font-bold">{{ $tpl->lessons_per_week }}x/sem • {{ $tpl->lessonDurationFormatted() }}</span>
                        </div>
                        <h3 class="text-lg font-extrabold text-brand-navy">{{ $tpl->name }}</h3>
                        @if($tpl->description)
                            <p class="text-sm text-slate-500 mt-1">{{ $tpl->description }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('admin.templates.show', $tpl) }}" class="px-4 py-2 rounded-xl bg-brand-navy text-white text-xs font-bold hover:bg-brand-navy-light transition">
                            Editar Módulos & Aulas →
                        </a>
                        <a href="{{ route('admin.templates.export', $tpl) }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200 transition" title="Exportar JSON reutilizável">
                            JSON
                        </a>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 font-semibold">
                    <div class="flex items-center gap-4">
                        <span>{{ $tpl->modules_count }} módulo(s)</span>
                        <span>{{ $tpl->lessons_count }} aula(s) cadastrada(s)</span>
                        <span>Usado em {{ $tpl->courses_count }} curso(s)</span>
                    </div>
                    @if($tpl->external_source_url)
                        <a href="{{ $tpl->external_source_url }}" target="_blank" rel="noopener" class="text-brand-teal hover:underline">Abrir link externo ↗</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-400">
                Nenhuma grade modelo cadastrada. Crie a primeira ao lado!
            </div>
        @endforelse
    </div>
</div>
@endsection
