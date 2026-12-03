@extends('layouts.portal')

@section('title', 'Cursos & Apostilas')
@section('page_title', 'Cursos & Apostilas')
@section('page_subtitle', 'Gerencie os cursos da escola, vincule a grade modelo e carregue apostilas isoladas por curso.')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- New Course Form -->
    <div class="lg:col-span-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs sticky top-24">
            <h2 class="text-base font-extrabold text-brand-navy mb-4">+ Cadastrar Novo Curso</h2>
            <form method="POST" action="{{ route('admin.courses.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nome do Curso *</label>
                    <input type="text" name="name" required placeholder="Ex: Informática Profissional" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Grade Modelo (Recurso Externo)</label>
                    <select name="curriculum_template_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                        <option value="">Selecione uma grade modelo...</option>
                        @foreach($templates as $tpl)
                            <option value="{{ $tpl->id }}">{{ $tpl->name }} ({{ $tpl->durationFormatted() }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Duração *</label>
                        <select name="duration_months" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                            <option value="6">6 meses</option>
                            <option value="12" selected>1 ano</option>
                            <option value="18">1 ano e 6 meses</option>
                            <option value="24">2 anos</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Cor Destaque</label>
                        <select name="accent_color" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                            <option value="amber">Amarelo Ouro</option>
                            <option value="teal">Verde Água</option>
                            <option value="coral">Coral / Vermelho</option>
                            <option value="navy">Azul Marinho</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Aulas / semana</label>
                        <input type="number" name="lessons_per_week" value="1" min="1" max="5" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Duração aula (min)</label>
                        <input type="number" name="lesson_duration_minutes" value="90" min="30" max="360" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Resumo para SEO / Página Inicial</label>
                    <textarea name="short_description" rows="2" placeholder="Descrição atrativa do curso para o site..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-sm cursor-pointer">
                    + Criar Curso
                </button>
            </form>
        </div>
    </div>

    <!-- Course Cards -->
    <div class="lg:col-span-8 space-y-4">
        @forelse($courses as $course)
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800">{{ $course->duration_label }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600">{{ $course->lessons_per_week }}x/sem • {{ $course->lessonDurationFormatted() }}</span>
                        @if($course->curriculumTemplate)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-teal-800">Grade: {{ $course->curriculumTemplate->code ?: $course->curriculumTemplate->name }}</span>
                        @endif
                    </div>
                    <h3 class="text-lg font-extrabold text-brand-navy">{{ $course->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $course->short_description }}</p>
                    <div class="mt-3 flex items-center gap-4 text-xs font-semibold text-slate-500">
                        <span>📚 {{ $course->handouts_count }} apostila(s)</span>
                        <span>🏫 {{ $course->class_groups_count }} turma(s)</span>
                        <span>🎓 {{ $course->enrollments_count }} matrícula(s)</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.courses.show', $course) }}" class="px-4 py-2.5 rounded-xl bg-brand-navy text-white text-xs font-bold hover:bg-brand-navy-light transition">
                        Apostilas & Editar →
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-400">Nenhum curso cadastrado.</div>
        @endforelse
    </div>
</div>
@endsection
