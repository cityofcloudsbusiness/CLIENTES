@extends('layouts.portal')

@section('title', 'Cronograma — '.$enrollment->student->name)
@section('page_title', $enrollment->student->name.' • '.$enrollment->course->name)
@section('page_subtitle', 'Início '.$enrollment->start_date->format('d/m/Y').' → Previsão de término '.($enrollment->expected_end_date?->format('d/m/Y') ?: '—').' • '.$enrollment->dayOfWeekLabel().' às '.$enrollment->start_time)

@section('header_actions')
    <a href="{{ route('admin.students.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">← Alunos</a>
    @if($enrollment->classGroup)
        <a href="{{ route('teacher.grid', $enrollment->classGroup) }}" class="px-3.5 py-2 rounded-xl bg-[#00BFA6] text-white text-xs font-bold hover:bg-[#009B86]">Grade de Chamada</a>
    @endif
@endsection

@section('content')
<!-- Progress KPIs -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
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
        <p class="text-xs text-rose-700/80">{{ $stats['makeup_scheduled'] }} reposição(ões) agendada(s)</p>
    </div>
    <div class="bg-teal-50 rounded-2xl p-4 border border-teal-200">
        <p class="text-[11px] font-bold uppercase text-teal-700">Reposições Feitas</p>
        <p class="text-2xl font-extrabold text-teal-700 mt-1">{{ $stats['makeup_completed'] }}</p>
        <p class="text-xs text-teal-700/80">Conteúdo recuperado</p>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80">
        <p class="text-[11px] font-bold uppercase text-slate-400">Término Previsto</p>
        <p class="text-xl font-extrabold text-brand-navy mt-1">{{ $enrollment->expected_end_date?->format('d/m/Y') ?: '—' }}</p>
        <p class="text-xs text-slate-500">{{ $enrollment->classGroup?->name ?: 'Sem turma fixa' }}</p>
    </div>
</div>

<!-- CLASS / MODULE TRANSFER ADJUSTMENT CARD -->
<div class="bg-white rounded-2xl border-2 border-[#00BFA6]/50 p-6 shadow-xs mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full bg-teal-100 text-teal-900 text-[11px] font-extrabold uppercase tracking-wider">Reajuste Inteligente</span>
            <h2 class="text-base font-extrabold text-brand-navy mt-1">Mudar de Turma ou Avançar / Voltar Módulo</h2>
            <p class="text-xs text-slate-500">Ao ajustar abaixo, todas as presenças e faltas já registradas são mantidas e <strong>todas as próximas aulas são recalculadas automaticamente</strong> (respeitando feriados).</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.enrollments.adjust', $enrollment) }}" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
        @csrf
        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1">Nova Turma (opcional)</label>
            <select name="class_group_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Manter turma atual ({{ $enrollment->classGroup?->name ?: 'Individual' }})</option>
                @foreach($sameCourseClasses as $cg)
                    <option value="{{ $cg->id }}" @selected($enrollment->class_group_id === $cg->id)>
                        {{ $cg->name }} — {{ $cg->dayShort() }} {{ $cg->start_time }} (Aula #{{ $cg->current_sequence_number }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1">Continuar a partir de qual Módulo / Aula *</label>
            @if($templateLessons->isNotEmpty())
                <select name="from_sequence" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach($templateLessons as $tl)
                        <option value="{{ $tl->sequence_number }}" @selected($tl->sequence_number === ($enrollment->nextLesson()?->sequence_number ?? 1))>
                            #{{ str_pad((string)$tl->sequence_number, 2, '0', STR_PAD_LEFT) }} • {{ Str::limit($tl->module?->title, 22) }} — {{ Str::limit($tl->title, 34) }}
                        </option>
                    @endforeach
                </select>
            @else
                <input type="number" name="from_sequence" value="{{ $enrollment->nextLesson()?->sequence_number ?? 1 }}" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            @endif
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">A partir da Data *</label>
            <input type="date" name="effective_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#00BFA6] hover:bg-[#009B86] text-white font-extrabold text-xs cursor-pointer transition">
                ↻ Recalcular Agora
            </button>
        </div>

        <div class="sm:col-span-2 lg:col-span-6">
            <input type="text" name="note" placeholder="Motivo do ajuste (ex: Aluno mudou para turma de sábado, adiantado 2 aulas no Módulo 2)" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs">
        </div>
    </form>
</div>

<!-- Full Chronological Schedule Table -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-extrabold text-brand-navy">Cronograma Completo do Aluno ({{ $enrollment->lessons->count() }} aulas)</h2>
            <p class="text-xs text-slate-500">Verde = Presente • Vermelho = Faltou • Amarelo = Reposição Agendada • Verde Água = Reposição Feita</p>
        </div>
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
                            @if($lesson->lesson_content)
                                <p class="text-xs text-slate-500 mt-0.5">{{ $lesson->lesson_content }}</p>
                            @endif
                            @if($lesson->student_need_flag && $lesson->student_need_details)
                                <p class="mt-1 inline-block px-2 py-0.5 rounded bg-amber-50 text-amber-900 text-[11px] font-semibold">
                                    ⚠ Reforço: {{ $lesson->student_need_details }}
                                </p>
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
@endsection
