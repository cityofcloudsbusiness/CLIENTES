@extends('layouts.portal')

@section('title', 'Ficha do Aluno — '.$enrollment->student->name)
@section('page_title', $enrollment->student->name)
@section('page_subtitle', $enrollment->course->name.' • Frequência: '.$stats['attendance_rate'].'% • Progresso: '.$stats['progress_percent'].'%')

@section('header_actions')
    @if($enrollment->classGroup)
        <a href="{{ route('teacher.grid', $enrollment->classGroup) }}" class="px-3.5 py-2 rounded-xl bg-[#00BFA6] text-white text-xs font-bold">← Voltar à Grade</a>
    @endif
@endsection

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Left: Log Pedagogical Need + Missed Lessons -->
    <div class="lg:col-span-5 space-y-6">
        <div class="bg-white rounded-2xl border-2 border-amber-200 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-brand-navy mb-1">Registrar Necessidade / Reforço do Aluno</h2>
            <p class="text-xs text-slate-500 mb-4">O registro fica visível para a coordenação e para o Portal dos Pais acompanharem o desenvolvimento.</p>

            <form method="POST" action="{{ route('teacher.needs.store', $enrollment) }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Conteúdo / Tópico *</label>
                    <input type="text" name="topic" required placeholder="Ex: Fórmulas SE e PROCV no Excel" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nível de Atenção</label>
                        <select name="severity" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            <option value="info">Observação Pedagógica</option>
                            <option value="attention" selected>Atenção / Reforço</option>
                            <option value="urgent">Prioridade Alta</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Vincular à Aula</label>
                        <select name="student_lesson_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            <option value="">Geral</option>
                            @foreach($enrollment->lessons as $l)
                                <option value="{{ $l->id }}">Aula #{{ $l->sequence_number }} — {{ Str::limit($l->lesson_title, 22) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Descrição da Necessidade *</label>
                    <textarea name="description" rows="2" required placeholder="Explique em qual ponto o aluno apresentou dificuldade..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Recomendação / Plano de Reforço</label>
                    <textarea name="recommendation" rows="2" placeholder="Ex: Praticar lista de exercícios da página 18 da apostila." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"></textarea>
                </div>
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                    <input type="checkbox" name="visible_to_guardian" value="1" checked class="rounded border-slate-300">
                    <span>Visível no Portal dos Pais / Responsáveis</span>
                </label>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-xs cursor-pointer">
                    Salvar Acompanhamento Pedagógico
                </button>
            </form>
        </div>

        <!-- Existing Needs -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <h2 class="text-sm font-extrabold text-brand-navy mb-3">Histórico de Necessidades ({{ $enrollment->needs->count() }})</h2>
            <div class="space-y-3">
                @forelse($enrollment->needs as $need)
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $need->severityClasses() }}">{{ $need->severityLabel() }}</span>
                            <span class="text-[11px] font-bold text-slate-500">{{ $need->statusLabel() }}</span>
                        </div>
                        <p class="font-bold text-xs text-brand-navy mt-1.5">{{ $need->topic }}</p>
                        <p class="text-xs text-slate-600 mt-0.5">{{ $need->description }}</p>
                        @if($need->recommendation)
                            <p class="text-[11px] text-teal-700 font-semibold mt-1">Ação: {{ $need->recommendation }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Nenhuma necessidade registrada.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right: Student Timeline & Missed Lessons -->
    <div class="lg:col-span-7 space-y-6">
        @if($missedLessons->isNotEmpty())
            <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5">
                <h2 class="text-sm font-extrabold text-rose-800 mb-2">Conteúdos que o Aluno Deixou de Ver ({{ $missedLessons->count() }})</h2>
                <div class="space-y-2">
                    @foreach($missedLessons as $ml)
                        <div class="bg-white rounded-xl p-3 border border-rose-100 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold text-brand-navy">Aula #{{ $ml->sequence_number }} ({{ $ml->scheduled_date->format('d/m/Y') }}) — {{ $ml->lesson_title }}</p>
                                <p class="text-xs text-slate-500">{{ $ml->lesson_content }}</p>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $ml->statusPillClasses() }}">{{ $ml->statusLabel() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="font-extrabold text-brand-navy">Linha do Tempo de Aulas</h2>
            </div>
            <div class="divide-y divide-slate-100 max-h-[600px] overflow-y-auto">
                @foreach($enrollment->lessons as $lesson)
                    <div class="px-5 py-3 flex items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center font-extrabold shrink-0 {{ $lesson->statusBadgeClasses() }}">
                                {{ $lesson->statusShort() }}
                            </span>
                            <div class="min-w-0">
                                <p class="font-bold text-brand-navy truncate">Aula #{{ $lesson->sequence_number }} — {{ $lesson->lesson_title }}</p>
                                <p class="text-slate-400">{{ $lesson->scheduled_date->format('d/m/Y') }} • {{ $lesson->module_title }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full font-bold {{ $lesson->statusPillClasses() }}">{{ $lesson->statusLabel() }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
