@extends('layouts.portal')

@section('title', 'Grade de Chamada — '.$classGroup->name)
@section('page_title', 'Grade de Chamada • '.$classGroup->name)
@section('page_subtitle', $classGroup->course->name.' • '.$classGroup->dayOfWeekLabel().' às '.$classGroup->start_time.' • Prof. '.($classGroup->teacher?->name ?: 'Não definido'))

@section('header_actions')
    <a href="{{ route('teacher.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">← Turmas</a>
    <a href="#diario-classe" class="px-3.5 py-2 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy text-xs font-extrabold shadow-xs">📝 Diário da Aula</a>
    @if($showAll)
        <a href="{{ route('teacher.grid', $classGroup) }}" class="px-3.5 py-2 rounded-xl bg-brand-navy text-white text-xs font-bold">Período Atual</a>
    @else
        <a href="{{ route('teacher.grid', [$classGroup, 'all' => 1]) }}" class="px-3.5 py-2 rounded-xl bg-brand-navy text-white text-xs font-bold">Todas (42 aulas)</a>
    @endif
@endsection

@section('content')
<!-- Quick 3-Click Instructions + Class Switcher -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs mb-6 space-y-3">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <span class="px-3 py-1.5 rounded-xl bg-brand-navy text-[#FFC727] font-extrabold">Chamada Rápida:</span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-500 text-white">1º clique → P (Presente)</span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-600 text-white">2º clique → F (Faltou)</span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-400 text-slate-900">3º clique → Reposição / Detalhes</span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-teal-600 text-white">RF • Reposição Feita</span>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <label for="switch-class" class="text-xs font-bold text-slate-500">Trocar turma:</label>
            <select id="switch-class" onchange="if(this.value) window.location.href=this.value" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-bold bg-white">
                @foreach($allClasses as $other)
                    <option value="{{ route('teacher.grid', $other) }}" @selected($other->id === $classGroup->id)>
                        {{ $other->name }} ({{ $other->course->name }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <p class="text-[11px] text-slate-500">
        Dica: clique com o <strong>botão direito</strong> em qualquer célula para abrir o modal de detalhes/necessidades imediatamente. Clique no cabeçalho <strong>📝 Diário</strong> de qualquer aula para preencher o que você ministrou naquele dia.
    </p>
</div>

<!-- Toast Feedback -->
<div id="quick-toast" class="fixed bottom-5 right-5 z-50 hidden items-center gap-2.5 px-4 py-3 rounded-2xl bg-brand-navy text-white text-xs font-bold shadow-2xl border border-white/10">
    <span id="quick-toast-dot" class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
    <span id="quick-toast-text">Salvo!</span>
</div>

<!-- VISUAL ATTENDANCE MATRIX (FAST 3-CLICK GREEN / RED / MAKEUP GRID) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mb-8">
    @if($enrollments->isEmpty())
        <div class="p-12 text-center text-sm text-slate-400">
            Nenhum aluno ativo matriculado nesta turma ainda.
        </div>
    @else
        <div class="overflow-x-auto matrix-scroll">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="bg-brand-navy text-white">
                        <th class="sticky left-0 z-10 bg-brand-navy py-3.5 px-4 min-w-[235px] border-r border-white/10 text-xs font-extrabold uppercase tracking-wider">
                            Aluno / Frequência
                        </th>
                        @foreach($columns as $col)
                            <th class="py-2.5 px-2 text-center min-w-[84px] border-r border-white/10 align-top" title="{{ $col['module_title'] }} — {{ $col['lesson_title'] }}">
                                <div class="text-[11px] font-extrabold text-[#FFC727]">Aula {{ str_pad((string)$col['sequence_number'], 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="text-[10px] text-slate-300 font-medium mt-0.5">
                                    {{ $col['sample_date'] ? \Carbon\Carbon::parse($col['sample_date'])->format('d/m') : '—' }}
                                </div>
                                <div class="text-[9px] text-slate-400 truncate max-w-[76px] mx-auto mt-0.5">{{ $col['lesson_title'] }}</div>
                                <button
                                    type="button"
                                    onclick="selectDiaryLesson({{ $col['sequence_number'] }})"
                                    class="mt-1.5 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-extrabold transition cursor-pointer {{ $col['has_diary'] ? 'bg-emerald-500/25 text-emerald-300 hover:bg-emerald-500/40' : 'bg-white/10 text-slate-300 hover:bg-[#FFC727] hover:text-brand-navy' }}">
                                    {{ $col['has_diary'] ? '✓ Diário' : '📝 Diário' }}
                                </button>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($enrollments as $enrollment)
                        @php
                            $stats = $enrollment->attendanceStats();
                            $lessonsBySeq = $enrollment->lessons->keyBy('sequence_number');
                        @endphp
                        <tr class="hover:bg-slate-50/90 transition">
                            <td class="sticky left-0 z-10 bg-white py-3 px-4 border-r border-slate-200 shadow-[4px_0_12px_-6px_rgba(0,0,0,0.08)]">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <a href="{{ route('teacher.student', $enrollment) }}" class="font-extrabold text-sm text-brand-navy hover:text-brand-red truncate block">
                                            {{ $enrollment->student->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5 text-[11px]">
                                            <span id="stat-rate-{{ $enrollment->id }}" class="font-bold text-emerald-700">{{ $stats['attendance_rate'] }}% freq.</span>
                                            <span id="stat-absent-{{ $enrollment->id }}" class="px-1.5 py-0.2 rounded bg-rose-100 text-rose-700 font-extrabold {{ $stats['absent'] > 0 ? '' : 'hidden' }}">{{ $stats['absent'] }} falta(s)</span>
                                            @if($enrollment->needs->where('status', '!=', 'resolved')->count() > 0)
                                                <span class="text-amber-600 font-bold" title="Possui necessidade pedagógica em aberto">⚠ Reforço</span>
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ route('teacher.student', $enrollment) }}" class="text-xs font-bold text-slate-400 hover:text-brand-navy" title="Ver ficha completa do aluno">→</a>
                                </div>
                            </td>

                            @foreach($columns as $col)
                                @php $cell = $lessonsBySeq->get($col['sequence_number']); @endphp
                                <td class="py-2.5 px-1.5 text-center border-r border-slate-100">
                                    @if($cell)
                                        @php
                                            $payload = [
                                                'id' => $cell->id,
                                                'enrollment_id' => $enrollment->id,
                                                'action' => route('teacher.attendance.update', $cell),
                                                'student_name' => $enrollment->student->name,
                                                'sequence_number' => $cell->sequence_number,
                                                'module_title' => $cell->module_title,
                                                'lesson_title' => $cell->lesson_title,
                                                'lesson_content' => $cell->lesson_content ?: 'Conteúdo conforme plano de aula.',
                                                'taught_content' => $cell->taught_content ?? '',
                                                'scheduled_date' => $cell->scheduled_date->format('d/m/Y'),
                                                'status' => $cell->attendance_status,
                                                'makeup_date' => $cell->makeup_date?->toDateString() ?? '',
                                                'makeup_time' => $cell->makeup_time ?? '',
                                                'makeup_notes' => $cell->makeup_notes ?? '',
                                                'teacher_notes' => $cell->teacher_notes ?? '',
                                                'student_need_flag' => (bool) $cell->student_need_flag,
                                                'student_need_level' => $cell->student_need_level ?? 'medium',
                                                'student_need_details' => $cell->student_need_details ?? '',
                                            ];
                                        @endphp
                                        <button
                                            type="button"
                                            id="cell-btn-{{ $cell->id }}"
                                            data-lesson='@json($payload)'
                                            onclick="handleCellClick(this)"
                                            oncontextmenu="event.preventDefault(); openLessonModal(JSON.parse(this.dataset.lesson));"
                                            title="{{ $cell->statusLabel() }} • {{ $cell->scheduled_date->format('d/m/Y') }} • Clique para alternar (Presente → Falta → Reposição)"
                                            class="relative w-12 h-11 rounded-xl border font-extrabold text-xs transition transform hover:scale-105 active:scale-95 cursor-pointer flex flex-col items-center justify-center mx-auto select-none {{ $cell->statusBadgeClasses() }}">
                                            <span class="cell-short">{{ $cell->statusShort() }}</span>
                                            <span class="text-[9px] font-semibold opacity-85">{{ $cell->scheduled_date->format('d/m') }}</span>
                                            @if($cell->student_need_flag)
                                                <span class="cell-need-dot absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-amber-400 border-2 border-white" title="Necessidade sinalizada"></span>
                                            @endif
                                        </button>
                                    @else
                                        <span class="text-slate-200 text-xs">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- CLASS DIARY: O QUE O PROFESSOR DEU NA AULA NAQUELE DIA -->
<div id="diario-classe" class="bg-white rounded-2xl border-2 border-[#FFC727]/70 p-6 shadow-xs mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
        <div>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[11px] font-extrabold uppercase tracking-wider">Diário de Classe do Professor</span>
            <h2 class="text-lg font-extrabold text-brand-navy mt-1">Registrar o que foi dado na aula</h2>
            <p class="text-xs text-slate-500">Escreva exatamente o que foi trabalhado em sala naquele dia. O registro fica salvo no histórico da turma e visível para alunos e pais.</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-6">
        <!-- Diary Editor Form -->
        <div class="lg:col-span-7">
            <form method="POST" action="{{ route('teacher.diary.store', $classGroup) }}" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Selecione a Aula *</label>
                        <select id="diary-sequence" name="sequence_number" onchange="syncDiaryForm(this.value)" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-xs font-bold bg-white">
                            @foreach($allColumns as $col)
                                <option value="{{ $col['sequence_number'] }}" @selected($col['sequence_number'] === $classGroup->current_sequence_number)>
                                    Aula #{{ str_pad((string)$col['sequence_number'], 2, '0', STR_PAD_LEFT) }} — {{ Str::limit($col['lesson_title'], 45) }} {{ $col['has_diary'] ? '✓' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Data da Aula *</label>
                        <input type="date" id="diary-date" name="session_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                    </div>
                </div>

                <!-- Reference from Syllabus -->
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5 text-xs">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-brand-teal">Previsto na Apostila / Grade</p>
                    <p id="diary-planned-title" class="font-bold text-brand-navy mt-0.5"></p>
                    <p id="diary-planned-content" class="text-slate-500 mt-0.5 leading-relaxed"></p>
                    <input type="hidden" id="diary-planned-input" name="planned_title" value="">
                </div>

                <div>
                    <label for="diary-taught" class="block text-xs font-extrabold text-brand-navy mb-1">O que foi dado nesta aula hoje? *</label>
                    <textarea id="diary-taught" name="taught_content" rows="4" required placeholder="Ex: Fizemos a demonstração ao vivo de listas e dicionários em Python, todos os alunos completaram o exercício da página 22 e iniciamos o projeto do módulo..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30 outline-none"></textarea>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label for="diary-homework" class="block text-xs font-bold text-slate-700 mb-1">Atividade / Tarefa de Casa (opcional)</label>
                        <input type="text" id="diary-homework" name="homework_notes" placeholder="Ex: Praticar os 3 desafios finais da apostila" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs">
                    </div>
                    <div>
                        <label for="diary-observations" class="block text-xs font-bold text-slate-700 mb-1">Observações da Turma (opcional)</label>
                        <input type="text" id="diary-observations" name="observations" placeholder="Ex: Turma muito engajada; revisar laço for na próxima semana" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-xs shadow-xs cursor-pointer transition">
                        ✓ Salvar O Que Foi Dado na Aula
                    </button>
                </div>
            </form>
        </div>

        <!-- History of Filled Session Logs -->
        <div class="lg:col-span-5">
            <div class="rounded-2xl border border-slate-200 bg-slate-50/70 overflow-hidden h-full flex flex-col">
                <div class="px-4 py-3 border-b border-slate-200 bg-white flex items-center justify-between">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-brand-navy">Histórico Registrado ({{ $classGroup->sessionLogs->count() }})</h3>
                    <span class="text-[11px] text-slate-400">Clique para editar</span>
                </div>
                <div class="divide-y divide-slate-200/70 max-h-[340px] overflow-y-auto">
                    @forelse($classGroup->sessionLogs->sortByDesc('sequence_number') as $log)
                        <button type="button" onclick="selectDiaryLesson({{ $log->sequence_number }})" class="w-full text-left p-3.5 hover:bg-amber-50/60 transition cursor-pointer">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2 py-0.5 rounded bg-brand-navy text-[#FFC727] text-[10px] font-extrabold">Aula #{{ str_pad((string)$log->sequence_number, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-[11px] font-semibold text-slate-400">{{ $log->session_date->format('d/m/Y') }}</span>
                            </div>
                            <p class="text-xs font-bold text-brand-navy mt-1">{{ $log->planned_title }}</p>
                            <p class="text-xs text-slate-600 mt-0.5 line-clamp-2">{{ $log->taught_content }}</p>
                            @if($log->homework_notes)
                                <p class="text-[11px] text-teal-700 font-semibold mt-1">Tarefa: {{ $log->homework_notes }}</p>
                            @endif
                        </button>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">
                            Nenhuma aula preenchida no diário ainda. Use o formulário ao lado para registrar o conteúdo ministrado!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lower Row: Missed Content Summary + Course Handouts -->
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-extrabold text-brand-navy">Resumo de Faltas & Conteúdos que Precisam de Reposição</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @php
                $missedInClass = $enrollments->flatMap(fn($e) => $e->lessons->whereIn('attendance_status', ['absent', 'makeup_scheduled'])->map(fn($l) => ['enrollment' => $e, 'lesson' => $l]));
            @endphp
            @forelse($missedInClass as $m)
                <div class="p-4 sm:px-6 flex items-start justify-between gap-3">
                    <div>
                        <p class="font-extrabold text-sm text-brand-navy">{{ $m['enrollment']->student->name }}</p>
                        <p class="text-xs font-bold text-rose-700 mt-0.5">
                            Aula #{{ $m['lesson']->sequence_number }} ({{ $m['lesson']->scheduled_date->format('d/m/Y') }}) — {{ $m['lesson']->lesson_title }}
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $m['lesson']->taught_content ?: $m['lesson']->lesson_content }}</p>
                    </div>
                    <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-bold {{ $m['lesson']->statusPillClasses() }}">
                        {{ $m['lesson']->statusLabel() }}
                    </span>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-400">Todos os alunos desta turma estão com o conteúdo em dia!</div>
            @endforelse
        </div>
    </div>

    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-extrabold text-brand-navy">Apostilas de {{ $classGroup->course->name }}</h2>
            <p class="text-xs text-slate-500">Material didático oficial exclusivo deste curso.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($classGroup->course->handouts as $handout)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-bold text-sm text-brand-navy truncate">{{ $handout->title }}</p>
                        <p class="text-[11px] text-slate-400">{{ $handout->formattedSize() }}</p>
                    </div>
                    <a href="{{ route('handouts.download', $handout) }}" class="shrink-0 px-3 py-1.5 rounded-lg bg-teal-50 text-teal-800 text-xs font-bold hover:bg-teal-100">
                        ⬇ Baixar PDF
                    </a>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-400">Nenhuma apostila cadastrada neste curso.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- MODAL DE REPOSIÇÃO, CONTEÚDO DADO E NECESSIDADE DO ALUNO (Abre no 3º clique ou botão direito) -->
<div id="lesson-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-brand-navy/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
        <div class="px-6 py-4 bg-brand-navy text-white flex items-center justify-between">
            <div>
                <p id="modal-module" class="text-[11px] font-bold uppercase tracking-wider text-[#FFC727]"></p>
                <h3 id="modal-title" class="text-base font-extrabold"></h3>
                <p id="modal-student" class="text-xs text-slate-300 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeLessonModal()" class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white cursor-pointer">✕</button>
        </div>

        <form id="modal-form" method="POST" action="" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5">
                <p class="text-[11px] font-bold uppercase text-slate-400 mb-1">Conteúdo Previsto na Apostila (1h30)</p>
                <p id="modal-content" class="text-xs text-slate-700 leading-relaxed"></p>
            </div>

            <!-- Status Selector -->
            <div>
                <label class="block text-xs font-extrabold text-brand-navy mb-2">Situação da Presença / Reposição</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="attendance_status" value="makeup_scheduled" class="peer sr-only">
                        <div class="px-3 py-2.5 rounded-xl border-2 border-slate-200 text-center text-xs font-extrabold text-slate-600 peer-checked:bg-amber-400 peer-checked:text-slate-900 peer-checked:border-amber-500 transition">
                            ◷ Reposição Agend.
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="attendance_status" value="makeup_completed" class="peer sr-only">
                        <div class="px-3 py-2.5 rounded-xl border-2 border-slate-200 text-center text-xs font-extrabold text-slate-600 peer-checked:bg-teal-600 peer-checked:text-white peer-checked:border-teal-700 transition">
                            ✓ Reposição Feita
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="attendance_status" value="present" class="peer sr-only">
                        <div class="px-3 py-2.5 rounded-xl border-2 border-slate-200 text-center text-xs font-extrabold text-slate-600 peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:border-emerald-600 transition">
                            ✓ Presente (Verde)
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="attendance_status" value="absent" class="peer sr-only">
                        <div class="px-3 py-2.5 rounded-xl border-2 border-slate-200 text-center text-xs font-extrabold text-slate-600 peer-checked:bg-rose-600 peer-checked:text-white peer-checked:border-rose-700 transition">
                            ✕ Faltou (Vermelho)
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="attendance_status" value="excused" class="peer sr-only">
                        <div class="px-3 py-2.5 rounded-xl border-2 border-slate-200 text-center text-xs font-extrabold text-slate-600 peer-checked:bg-sky-500 peer-checked:text-white peer-checked:border-sky-600 transition">
                            Justificada
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="attendance_status" value="scheduled" class="peer sr-only">
                        <div class="px-3 py-2.5 rounded-xl border-2 border-slate-200 text-center text-xs font-extrabold text-slate-600 peer-checked:bg-slate-600 peer-checked:text-white peer-checked:border-slate-700 transition">
                            • Limpar (Agendada)
                        </div>
                    </label>
                </div>
            </div>

            <!-- Makeup Class Details -->
            <div class="rounded-2xl bg-amber-50/60 border border-amber-200/80 p-4 space-y-3">
                <p class="text-xs font-extrabold text-amber-900">Detalhes da Aula de Reposição</p>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Data da Reposição</label>
                        <input type="date" id="modal-makeup-date" name="makeup_date" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs bg-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Horário</label>
                        <input type="time" id="modal-makeup-time" name="makeup_time" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs bg-white">
                    </div>
                </div>
                <input type="text" id="modal-makeup-notes" name="makeup_notes" placeholder="Explique como será ou foi a reposição deste conteúdo..." class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs bg-white">
            </div>

            <!-- What was taught in this lesson -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">O que foi dado nesta aula / reposição (opcional)</label>
                <textarea id="modal-taught-content" name="taught_content" rows="2" placeholder="Descreva o que foi praticado com o aluno nesta aula..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs"></textarea>
            </div>

            <!-- Pedagogical Need / Difficulty for Student -->
            <div class="rounded-2xl bg-rose-50/40 border border-rose-200/70 p-4 space-y-3">
                <label class="inline-flex items-center gap-2 text-xs font-extrabold text-rose-900 cursor-pointer">
                    <input type="checkbox" id="modal-need-flag" name="student_need_flag" value="1" class="rounded border-rose-300 text-rose-600">
                    <span>Sinalizar Necessidade / Dificuldade do Aluno neste Conteúdo</span>
                </label>
                <div class="grid sm:grid-cols-3 gap-2">
                    <select id="modal-need-level" name="student_need_level" class="rounded-xl border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                        <option value="low">Observação Leve</option>
                        <option value="medium" selected>Atenção / Reforço</option>
                        <option value="high">Prioridade Alta</option>
                    </select>
                    <input type="text" id="modal-need-details" name="student_need_details" placeholder="Descreva a dificuldade do aluno neste tópico..." class="sm:col-span-2 rounded-xl border border-slate-300 px-3 py-1.5 text-xs bg-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Observação do Professor</label>
                <input type="text" id="modal-teacher-notes" name="teacher_notes" placeholder="Ex: Concluiu todos os exercícios práticos." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeLessonModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Cancelar</button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy text-xs font-extrabold shadow-xs cursor-pointer">
                    Salvar Detalhes
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const diaryCatalog = @json($allColumns->keyBy('sequence_number'));

    // 3-CLICK FAST ATTENDANCE CYCLE:
    // 1st click (scheduled) -> Presente (Green) via AJAX immediately
    // 2nd click (present)   -> Faltou (Red) via AJAX immediately
    // 3rd click (absent)    -> Opens Modal pre-selected to Reposição (makeup_scheduled)
    async function handleCellClick(button) {
        const data = JSON.parse(button.dataset.lesson);

        if (data.status === 'scheduled') {
            await quickUpdateCell(button, data, 'present');
            return;
        }

        if (data.status === 'present') {
            await quickUpdateCell(button, data, 'absent');
            return;
        }

        if (data.status === 'absent') {
            // 3rd click: open modal directly on Reposição so teacher can explain everything!
            openLessonModal({ ...data, status: 'makeup_scheduled' });
            return;
        }

        // For makeup_scheduled, makeup_completed, excused: open modal to manage/complete
        openLessonModal(data);
    }

    async function quickUpdateCell(button, data, newStatus) {
        button.disabled = true;
        button.classList.add('opacity-60');

        try {
            const response = await fetch(data.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    attendance_status: newStatus,
                    quick_toggle: true,
                }),
            });

            if (!response.ok) throw new Error('Erro ao salvar');
            const result = await response.json();

            // Update button dataset & visual colors immediately
            data.status = result.status;
            button.dataset.lesson = JSON.stringify(data);
            button.className = 'relative w-12 h-11 rounded-xl border font-extrabold text-xs transition transform hover:scale-105 active:scale-95 cursor-pointer flex flex-col items-center justify-center mx-auto select-none ' + result.badge_classes;
            button.querySelector('.cell-short').textContent = result.status_short;
            button.title = result.status_label + ' • ' + data.scheduled_date + ' • Clique para alternar';

            // Update student's live attendance stats in the left sticky column
            if (result.stats) {
                const rateEl = document.getElementById('stat-rate-' + data.enrollment_id);
                if (rateEl) rateEl.textContent = result.stats.attendance_rate + '% freq.';
                const absentEl = document.getElementById('stat-absent-' + data.enrollment_id);
                if (absentEl) {
                    absentEl.textContent = result.stats.absent + ' falta(s)';
                    absentEl.classList.toggle('hidden', result.stats.absent <= 0);
                }
            }

            showToast(
                data.student_name + ' — Aula #' + String(data.sequence_number).padStart(2, '0') + ': ' + result.status_label,
                newStatus === 'present' ? 'bg-emerald-400' : 'bg-rose-500'
            );
        } catch (err) {
            showToast('Não foi possível salvar. Tente novamente.', 'bg-rose-500');
        } finally {
            button.disabled = false;
            button.classList.remove('opacity-60');
        }
    }

    let toastTimer = null;
    function showToast(message, dotClass) {
        const toast = document.getElementById('quick-toast');
        document.getElementById('quick-toast-text').textContent = message;
        document.getElementById('quick-toast-dot').className = 'w-2.5 h-2.5 rounded-full ' + dotClass;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }, 2600);
    }

    function openLessonModal(data) {
        const modal = document.getElementById('lesson-modal');
        document.getElementById('modal-form').action = data.action;
        document.getElementById('modal-module').textContent = data.module_title + ' • ' + data.scheduled_date;
        document.getElementById('modal-title').textContent = 'Aula #' + String(data.sequence_number).padStart(2, '0') + ' — ' + data.lesson_title;
        document.getElementById('modal-student').textContent = 'Aluno: ' + data.student_name;
        document.getElementById('modal-content').textContent = data.lesson_content;

        document.querySelectorAll('#modal-form input[name="attendance_status"]').forEach(el => {
            el.checked = (el.value === data.status);
        });

        document.getElementById('modal-makeup-date').value = data.makeup_date || '';
        document.getElementById('modal-makeup-time').value = data.makeup_time || '';
        document.getElementById('modal-makeup-notes').value = data.makeup_notes || '';
        document.getElementById('modal-taught-content').value = data.taught_content || '';
        document.getElementById('modal-teacher-notes').value = data.teacher_notes || '';
        document.getElementById('modal-need-flag').checked = !!data.student_need_flag;
        document.getElementById('modal-need-level').value = data.student_need_level || 'medium';
        document.getElementById('modal-need-details').value = data.student_need_details || '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeLessonModal() {
        const modal = document.getElementById('lesson-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function syncDiaryForm(seq) {
        const item = diaryCatalog[seq];
        if (!item) return;

        document.getElementById('diary-planned-title').textContent = item.module_title + ' — ' + item.lesson_title;
        document.getElementById('diary-planned-content').textContent = item.lesson_content || '';
        document.getElementById('diary-planned-input').value = item.lesson_title || '';

        if (item.diary) {
            document.getElementById('diary-date').value = item.diary.session_date;
            document.getElementById('diary-taught').value = item.diary.taught_content || '';
            document.getElementById('diary-homework').value = item.diary.homework_notes || '';
            document.getElementById('diary-observations').value = item.diary.observations || '';
        } else {
            const sampleDate = item.sample_date ? String(item.sample_date).substring(0, 10) : '{{ now()->toDateString() }}';
            document.getElementById('diary-date').value = sampleDate;
            document.getElementById('diary-taught').value = '';
            document.getElementById('diary-homework').value = '';
            document.getElementById('diary-observations').value = '';
        }
    }

    function selectDiaryLesson(seq) {
        const sel = document.getElementById('diary-sequence');
        if (sel) {
            sel.value = String(seq);
            syncDiaryForm(seq);
            document.getElementById('diario-classe').scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(() => document.getElementById('diary-taught')?.focus(), 350);
        }
    }

    // Initialize diary form on page load
    document.addEventListener('DOMContentLoaded', () => {
        const sel = document.getElementById('diary-sequence');
        if (sel && sel.value) syncDiaryForm(sel.value);
    });
</script>
@endpush
@endsection
