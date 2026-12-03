@extends('layouts.portal')

@section('title', 'Cronograma & Boletim — '.$enrollment->student->name)
@section('page_title', $enrollment->student->name.' • '.$enrollment->course->name)
@section('page_subtitle', 'Início '.$enrollment->start_date->format('d/m/Y').' → Previsão de término '.($enrollment->expected_end_date?->format('d/m/Y') ?: '—').' • '.$enrollment->dayOfWeekLabel().' às '.$enrollment->start_time)

@section('header_actions')
    <a href="{{ route('admin.students.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">← Alunos</a>
    <a href="{{ route('reports.enrollment-pdf', $enrollment) }}" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-xs">📄 Exportar Boletim PDF</a>
    @if($enrollment->classGroup)
        <a href="{{ route('teacher.grid', $enrollment->classGroup) }}" class="px-3.5 py-2 rounded-xl bg-[#00BFA6] text-white text-xs font-bold hover:bg-[#009B86]">Grade de Chamada</a>
    @endif
@endsection

@section('content')
<!-- Progress & Grade KPIs -->
<div class="grid grid-cols-2 lg:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80">
        <p class="text-[11px] font-bold uppercase text-slate-400">Progresso</p>
        <p class="text-2xl font-extrabold text-brand-navy mt-1">{{ $stats['progress_percent'] }}%</p>
        <p class="text-xs text-slate-500">{{ $stats['completed_effective'] }}/{{ $stats['total'] }} aulas</p>
    </div>
    <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-200">
        <p class="text-[11px] font-bold uppercase text-emerald-700">Presenças</p>
        <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['present'] }}</p>
        <p class="text-xs text-emerald-700/80">Frequência: {{ $stats['attendance_rate'] }}%</p>
    </div>
    <div class="bg-rose-50 rounded-2xl p-4 border border-rose-200">
        <p class="text-[11px] font-bold uppercase text-rose-700">Faltas</p>
        <p class="text-2xl font-extrabold text-rose-700 mt-1">{{ $stats['absent'] }}</p>
        <p class="text-xs text-rose-700/80">{{ $stats['makeup_scheduled'] }} repos. agend.</p>
    </div>
    <div class="bg-teal-50 rounded-2xl p-4 border border-teal-200">
        <p class="text-[11px] font-bold uppercase text-teal-700">Reposições Feitas</p>
        <p class="text-2xl font-extrabold text-teal-700 mt-1">{{ $stats['makeup_completed'] }}</p>
        <p class="text-xs text-teal-700/80">Conteúdo recuperado</p>
    </div>
    <div class="bg-indigo-50 rounded-2xl p-4 border border-indigo-200">
        <p class="text-[11px] font-bold uppercase text-indigo-700">Média Geral</p>
        <p class="text-2xl font-extrabold text-indigo-800 mt-1">{{ $gradeStats['average'] !== null ? number_format($gradeStats['average'], 1, ',', '.') : '—' }}</p>
        <p class="text-xs text-indigo-700/80">{{ $gradeStats['count'] }} nota(s)</p>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80">
        <p class="text-[11px] font-bold uppercase text-slate-400">Término Previsto</p>
        <p class="text-lg font-extrabold text-brand-navy mt-1">{{ $enrollment->expected_end_date?->format('d/m/Y') ?: '—' }}</p>
        <p class="text-xs text-slate-500 truncate">{{ $enrollment->dayOfWeekLabel() }} {{ $enrollment->start_time }}</p>
    </div>
</div>

<!-- CLASS / DAY / TIME / MODULE TRANSFER ADJUSTMENT CARD -->
<div class="bg-white rounded-2xl border-2 border-[#00BFA6]/60 p-6 shadow-xs mb-6">
    <div class="mb-4">
        <span class="px-2.5 py-0.5 rounded-full bg-teal-100 text-teal-900 text-[11px] font-extrabold uppercase tracking-wider">Reajuste Inteligente (Turma, Dia, Horário e Módulo)</span>
        <h2 class="text-base font-extrabold text-brand-navy mt-1">Mudar de Turma, Alterar Dia/Horário ou Avançar/Voltar Módulo</h2>
        <p class="text-xs text-slate-500">Você pode escolher qualquer dia da semana e qualquer horário. Todas as presenças passadas são mantidas e as datas são recalculadas exatamente a partir do módulo/aula selecionado (pulando feriados).</p>
    </div>

    <form method="POST" action="{{ route('admin.enrollments.adjust', $enrollment) }}" class="grid sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
        @csrf
        <div class="lg:col-span-3">
            <label class="block text-xs font-bold text-slate-700 mb-1">Nova Turma (opcional)</label>
            <select name="class_group_id" id="adjust-class-select" onchange="prefillClassDayTime(this)" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                <option value="">Manter turma ({{ $enrollment->classGroup?->name ?: 'Individual' }})</option>
                @foreach($sameCourseClasses as $cg)
                    <option value="{{ $cg->id }}" data-dow="{{ $cg->day_of_week }}" data-time="{{ $cg->start_time }}" @selected($enrollment->class_group_id === $cg->id)>
                        {{ $cg->name }} — {{ $cg->dayShort() }} {{ $cg->start_time }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1">Dia da Semana *</label>
            <select name="day_of_week" id="adjust-dow" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                @foreach(\App\Models\ClassGroup::DAYS_OF_WEEK as $num => $label)
                    <option value="{{ $num }}" @selected((int)$enrollment->day_of_week === $num)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1">Horário *</label>
            <input type="time" name="start_time" id="adjust-time" value="{{ $enrollment->start_time ?: '14:00' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
        </div>

        <div class="lg:col-span-3">
            <label class="block text-xs font-bold text-slate-700 mb-1">Recalcular a partir do Módulo / Aula *</label>
            @if($templateLessons->isNotEmpty())
                <select name="from_sequence" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                    @foreach($templateLessons as $tl)
                        <option value="{{ $tl->sequence_number }}" @selected($tl->sequence_number === ($enrollment->nextLesson()?->sequence_number ?? 1))>
                            #{{ str_pad((string)$tl->sequence_number, 2, '0', STR_PAD_LEFT) }} • {{ Str::limit($tl->module?->title, 20) }} — {{ Str::limit($tl->title, 30) }}
                        </option>
                    @endforeach
                </select>
            @else
                <input type="number" name="from_sequence" value="{{ $enrollment->nextLesson()?->sequence_number ?? 1 }}" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
            @endif
        </div>

        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1">A partir da Data *</label>
            <input type="date" name="effective_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
        </div>

        <div class="sm:col-span-2 lg:col-span-9">
            <input type="text" name="note" placeholder="Motivo do ajuste (ex: Aluno passou para sábado 09h a partir do Módulo 2)..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs">
        </div>

        <div class="sm:col-span-2 lg:col-span-3">
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#00BFA6] hover:bg-[#009B86] text-white font-extrabold text-xs cursor-pointer transition">
                ↻ Recalcular Cronograma Agora
            </button>
        </div>
    </form>
</div>

<!-- Boletim de Notas (Módulo & Participação) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="font-extrabold text-brand-navy">Boletim de Notas (Por Módulo e Participação)</h2>
            <p class="text-xs text-slate-500">Notas visíveis para o aluno, pais/responsáveis e exportadas automaticamente no PDF do boletim.</p>
        </div>
    </div>
    <div class="p-5 grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('grades.store', $enrollment) }}" class="space-y-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                @csrf
                <p class="text-xs font-extrabold text-brand-navy">+ Lançar Nota</p>
                <div class="grid grid-cols-2 gap-2">
                    <select name="grade_type" required class="rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white font-bold">
                        <option value="module">Nota de Módulo</option>
                        <option value="participation">Participação</option>
                        <option value="project">Projeto Prático</option>
                        <option value="exam">Avaliação / Prova</option>
                    </select>
                    <input type="date" name="evaluated_date" value="{{ now()->toDateString() }}" required class="rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                </div>
                <select name="module_title" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                    <option value="">Módulo (opcional)</option>
                    @foreach($enrollment->lessons->pluck('module_title')->unique() as $modTitle)
                        <option value="{{ $modTitle }}">{{ $modTitle }}</option>
                    @endforeach
                </select>
                <input type="text" name="title" required placeholder="Título (ex: Avaliação Módulo 1 ou Participação em Sala)" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" name="score" step="0.1" min="0" max="10" required placeholder="Nota (ex: 9.0)" class="rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white font-bold">
                    <input type="number" name="max_score" step="0.1" min="1" max="100" value="10" placeholder="Máximo (10)" class="rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                </div>
                <input type="text" name="notes" placeholder="Feedback / observação (opcional)" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                <button type="submit" class="w-full py-2 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-xs cursor-pointer">Salvar Nota</button>
            </form>
        </div>
        <div class="lg:col-span-7 divide-y divide-slate-100">
            @forelse($enrollment->grades as $g)
                <div class="py-3 flex items-center justify-between gap-3">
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
                            {{ number_format((float)$g->score, 1, ',', '.') }} / {{ number_format((float)$g->max_score, 0) }}
                        </span>
                        <form method="POST" action="{{ route('grades.destroy', $g) }}" onsubmit="return confirm('Remover esta nota?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 font-bold cursor-pointer">✕</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-slate-400">Nenhuma nota lançada ainda.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Full Chronological Schedule Table -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
        <h2 class="font-extrabold text-brand-navy">Cronograma Completo do Aluno ({{ $enrollment->lessons->count() }} aulas)</h2>
        <p class="text-xs text-slate-500">Verde = Presente • Vermelho = Faltou • Amarelo = Reposição Agendada • Verde Água = Reposição Feita</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-3 px-4">Aula</th>
                    <th class="py-3 px-4">Data</th>
                    <th class="py-3 px-4">Módulo & Conteúdo</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4">Reposição / Obs.</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($enrollment->lessons as $lesson)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl font-extrabold text-xs {{ $lesson->statusBadgeClasses() }}">
                                {{ str_pad((string)$lesson->sequence_number, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <p class="font-bold text-brand-navy">{{ $lesson->scheduled_date->format('d/m/Y') }}</p>
                            <p class="text-[11px] text-slate-400">{{ $lesson->scheduled_time ?: $enrollment->start_time }}</p>
                        </td>
                        <td class="py-3 px-4 max-w-md">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-teal">{{ $lesson->module_title }}</p>
                            <p class="font-bold text-brand-navy">{{ $lesson->lesson_title }}</p>
                            @if($lesson->taught_content)
                                <p class="text-xs text-teal-800 bg-teal-50 rounded px-2 py-1 mt-1"><strong>Dado em aula:</strong> {{ $lesson->taught_content }}</p>
                            @elseif($lesson->lesson_content)
                                <p class="text-xs text-slate-500 mt-0.5">{{ $lesson->lesson_content }}</p>
                            @endif
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold {{ $lesson->statusPillClasses() }}">
                                {{ $lesson->statusLabel() }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600">
                            @if($lesson->makeup_date)
                                <p class="font-bold text-teal-700">Reposição: {{ $lesson->makeup_date->format('d/m/Y') }} {{ $lesson->makeup_time }}</p>
                            @endif
                            @if($lesson->makeup_notes)
                                <p class="text-slate-500">{{ $lesson->makeup_notes }}</p>
                            @endif
                            @if($lesson->teacher_notes)
                                <p class="italic text-slate-500">"{{ $lesson->teacher_notes }}"</p>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    function prefillClassDayTime(selectEl) {
        const opt = selectEl.options[selectEl.selectedIndex];
        if (!opt || !opt.value) return;
        const dow = opt.getAttribute('data-dow');
        const time = opt.getAttribute('data-time');
        if (dow !== null && dow !== '') document.getElementById('adjust-dow').value = dow;
        if (time) document.getElementById('adjust-time').value = time;
    }
</script>
@endpush
@endsection
