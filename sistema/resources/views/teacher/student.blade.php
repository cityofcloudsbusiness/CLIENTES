@extends('layouts.portal')

@section('title', 'Ficha & Notas — '.$enrollment->student->name)
@section('page_title', $enrollment->student->name)
@section('page_subtitle', $enrollment->course->name.' • Frequência: '.$stats['attendance_rate'].'% • Média: '.($gradeStats['average'] !== null ? number_format($gradeStats['average'], 1, ',', '.') : '—'))

@section('header_actions')
    <a href="{{ route('reports.enrollment-pdf', $enrollment) }}" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold">📄 Boletim PDF</a>
    @if($enrollment->classGroup)
        <a href="{{ route('teacher.grid', $enrollment->classGroup) }}" class="px-3.5 py-2 rounded-xl bg-[#00BFA6] text-white text-xs font-bold">← Voltar à Grade</a>
    @endif
@endsection

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Left Column: Launch Grades + Request Makeup + Log Need -->
    <div class="lg:col-span-5 space-y-6">
        <!-- LAUNCH GRADES (BY MODULE OR PARTICIPATION) -->
        <div class="bg-white rounded-2xl border-2 border-indigo-200 p-6 shadow-xs">
            <span class="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[10px] font-extrabold uppercase">Boletim & Histórico</span>
            <h2 class="text-base font-extrabold text-brand-navy mt-1 mb-1">+ Lançar Nota (Módulo ou Participação)</h2>
            <p class="text-xs text-slate-500 mb-4">Sai automaticamente no Boletim do Aluno, no Portal dos Pais e na exportação em PDF.</p>

            <form method="POST" action="{{ route('grades.store', $enrollment) }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Tipo da Nota *</label>
                        <select name="grade_type" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs font-bold bg-white">
                            <option value="module">Nota por Módulo</option>
                            <option value="participation">Participação Individual</option>
                            <option value="project">Projeto Prático</option>
                            <option value="exam">Avaliação / Prova</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Data *</label>
                        <input type="date" name="evaluated_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Módulo Relacionado (opcional)</label>
                    <select name="module_title" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                        <option value="">Geral / Sem módulo específico</option>
                        @foreach($moduleTitles as $mt)
                            <option value="{{ $mt }}">{{ $mt }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Descrição da Nota *</label>
                    <input type="text" name="title" required placeholder="Ex: Fechamento Módulo 1 ou Participação Prática em Sala" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nota Obtida *</label>
                        <input type="number" name="score" step="0.1" min="0" max="100" required placeholder="Ex: 9.5" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-extrabold">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nota Máxima</label>
                        <input type="number" name="max_score" step="0.1" min="1" max="100" value="10" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Feedback / Justificativa</label>
                    <input type="text" name="notes" placeholder="Ex: Excelente raciocínio lógico e entrega completa." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs cursor-pointer">
                    ✓ Lançar Nota no Boletim
                </button>
            </form>
        </div>

        <!-- REQUEST MAKEUP CLASS FOR ADMIN APPROVAL -->
        <div class="bg-white rounded-2xl border border-sky-200 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-brand-navy mb-1">Solicitar Reposição (Vai p/ Confirmação da Direção)</h2>
            <p class="text-xs text-slate-500 mb-4">Indique data e horário sugeridos. A administração confirma e associa o professor responsável.</p>

            <form method="POST" action="{{ route('teacher.makeups.request', $enrollment) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Aula Perdida / Conteúdo</label>
                    <select name="student_lesson_id" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                        <option value="">Conteúdo livre (descrever abaixo)</option>
                        @foreach($enrollment->lessons as $l)
                            <option value="{{ $l->id }}" @selected($l->attendance_status === 'absent')>
                                Aula #{{ $l->sequence_number }} ({{ $l->statusLabel() }}) — {{ Str::limit($l->lesson_title, 30) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Data Sugerida *</label>
                        <input type="date" name="scheduled_date" value="{{ now()->addDays(3)->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Horário *</label>
                        <input type="time" name="scheduled_time" value="15:30" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                    </div>
                </div>
                <input type="text" name="request_notes" placeholder="Observações sobre o que será reposto..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs cursor-pointer">
                    Enviar para Confirmação da Direção
                </button>
            </form>
        </div>

        <!-- LOG PEDAGOGICAL NEED -->
        <div class="bg-white rounded-2xl border border-amber-200 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-brand-navy mb-1">Registrar Necessidade / Reforço do Aluno</h2>
            <p class="text-xs text-slate-500 mb-4">Fica visível para coordenação e Portal dos Pais.</p>

            <form method="POST" action="{{ route('teacher.needs.store', $enrollment) }}" class="space-y-3">
                @csrf
                <input type="text" name="topic" required placeholder="Conteúdo / Tópico *" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <div class="grid grid-cols-2 gap-2">
                    <select name="severity" class="rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                        <option value="info">Observação Pedagógica</option>
                        <option value="attention" selected>Atenção / Reforço</option>
                        <option value="urgent">Prioridade Alta</option>
                    </select>
                    <select name="student_lesson_id" class="rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                        <option value="">Aula (opcional)</option>
                        @foreach($enrollment->lessons as $l)
                            <option value="{{ $l->id }}">Aula #{{ $l->sequence_number }}</option>
                        @endforeach
                    </select>
                </div>
                <textarea name="description" rows="2" required placeholder="Descrição da dificuldade..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                <textarea name="recommendation" rows="2" placeholder="Recomendação de estudo / reforço..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                    <input type="checkbox" name="visible_to_guardian" value="1" checked class="rounded border-slate-300">
                    <span>Visível no Portal dos Pais</span>
                </label>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-xs cursor-pointer">
                    Salvar Necessidade Pedagógica
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Grades List + Missed Lessons + Timeline -->
    <div class="lg:col-span-7 space-y-6">
        <!-- Grades History -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-extrabold text-brand-navy">Notas Lançadas no Boletim ({{ $enrollment->grades->count() }})</h2>
                    <p class="text-xs text-slate-500">
                        Média Geral: <strong>{{ $gradeStats['average'] !== null ? number_format($gradeStats['average'], 1, ',', '.') : '—' }}</strong>
                        @if($gradeStats['module_average'] !== null) • Módulos: <strong>{{ number_format($gradeStats['module_average'], 1, ',', '.') }}</strong> @endif
                        @if($gradeStats['participation_average'] !== null) • Participação: <strong>{{ number_format($gradeStats['participation_average'], 1, ',', '.') }}</strong> @endif
                    </p>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($enrollment->grades as $g)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $g->typeBadgeClasses() }}">{{ $g->typeLabel() }}</span>
                                <span class="text-[11px] text-slate-400">{{ $g->evaluated_date->format('d/m/Y') }}</span>
                            </div>
                            <p class="font-bold text-xs text-brand-navy mt-1">{{ $g->title }}</p>
                            @if($g->module_title) <p class="text-[11px] text-brand-teal">{{ $g->module_title }}</p> @endif
                            @if($g->notes) <p class="text-[11px] text-slate-500 italic">"{{ $g->notes }}"</p> @endif
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <span class="px-3 py-1 rounded-xl border font-extrabold text-sm {{ $g->scoreColorClass() }}">
                                {{ number_format((float)$g->score, 1, ',', '.') }}/{{ number_format((float)$g->max_score, 0) }}
                            </span>
                            <form method="POST" action="{{ route('grades.destroy', $g) }}" onsubmit="return confirm('Excluir esta nota?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 font-bold cursor-pointer">✕</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">Nenhuma nota lançada ainda. Use o formulário ao lado!</div>
                @endforelse
            </div>
        </div>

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
            <div class="divide-y divide-slate-100 max-h-[500px] overflow-y-auto">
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
