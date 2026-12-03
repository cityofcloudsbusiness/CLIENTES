@extends('layouts.portal')

@section('title', 'Acompanhamento — '.$student->name)
@section('page_title', 'Boletim & Desenvolvimento • '.$student->name)
@section('page_subtitle', 'Veja em detalhes as presenças em verde, faltas em vermelho, reposições, apostilas e parecer do professor.')

@section('header_actions')
    <a href="{{ route('guardian.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">← Voltar aos Filhos</a>
@endsection

@section('content')
<div class="space-y-8">
    @foreach($student->enrollments as $enrollment)
        @php
            $stats = $enrollment->attendanceStats();
            $missed = $missedByEnrollment[$enrollment->id] ?? collect();
        @endphp
        <div class="space-y-5">
            <!-- Course Summary Banner -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-xl font-extrabold text-brand-navy">{{ $enrollment->course->name }}</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Início: {{ $enrollment->start_date->format('d/m/Y') }} • Previsão de término: <strong>{{ $enrollment->expected_end_date?->format('d/m/Y') ?: '—' }}</strong> • Turma: {{ $enrollment->classGroup?->name ?: 'Individual' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold">{{ $stats['attendance_rate'] }}% Frequência</span>
                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-extrabold">{{ $stats['progress_percent'] }}% Concluído</span>
                        <a href="{{ route('reports.enrollment-pdf', $enrollment) }}" class="px-3 py-1 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold">📄 Boletim PDF</a>
                    </div>
                </div>

                <!-- Boletim de Notas (Módulo e Participação) -->
                @php $gStats = $enrollment->gradeStats(); @endphp
                <div class="mt-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-extrabold text-brand-navy">Boletim de Notas (Módulos & Participação)</h3>
                        @if($gStats['average'] !== null)
                            <span class="px-3 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-xs font-extrabold">Média Geral: {{ number_format($gStats['average'], 1, ',', '.') }}</span>
                        @endif
                    </div>
                    @if($enrollment->grades->isNotEmpty())
                        <div class="grid md:grid-cols-2 gap-2.5">
                            @foreach($enrollment->grades as $g)
                                <div class="rounded-xl border border-slate-200 p-3.5 bg-slate-50/70 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $g->typeBadgeClasses() }}">{{ $g->typeLabel() }}</span>
                                        <span class="text-[10px] text-slate-400 ml-1">{{ $g->evaluated_date->format('d/m/Y') }}</span>
                                        <p class="font-bold text-xs text-brand-navy mt-1">{{ $g->title }}</p>
                                        @if($g->notes) <p class="text-[11px] text-slate-500 italic">"{{ $g->notes }}"</p> @endif
                                    </div>
                                    <span class="shrink-0 px-2.5 py-1 rounded-xl border font-extrabold text-sm {{ $g->scoreColorClass() }}">
                                        {{ number_format((float)$g->score, 1, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400">Nenhuma nota lançada neste curso até o momento.</p>
                    @endif
                </div>

                <!-- Teacher Pedagogical Feedback / Needs -->
                <div class="mt-5">
                    <h3 class="text-sm font-extrabold text-brand-navy mb-2">Acompanhamento Pedagógico do Professor</h3>
                    @if($enrollment->needs->isNotEmpty())
                        <div class="grid md:grid-cols-2 gap-3">
                            @foreach($enrollment->needs as $need)
                                <div class="rounded-xl border border-slate-200 p-4 bg-slate-50/70">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $need->severityClasses() }}">{{ $need->severityLabel() }}</span>
                                        <span class="text-[11px] font-bold text-slate-500">{{ $need->statusLabel() }} • {{ $need->created_at->format('d/m/Y') }}</span>
                                    </div>
                                    <p class="font-bold text-xs text-brand-navy">{{ $need->topic }}</p>
                                    <p class="text-xs text-slate-600 mt-1">{{ $need->description }}</p>
                                    @if($need->recommendation)
                                        <p class="text-xs text-teal-700 font-semibold mt-1.5">Como apoiar em casa: {{ $need->recommendation }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-emerald-700 bg-emerald-50 rounded-xl px-4 py-3 font-semibold">
                            ✓ O aluno está acompanhando muito bem o conteúdo do curso, sem dificuldades registradas pelos professores.
                        </p>
                    @endif
                </div>

                <!-- Missed Content Alert -->
                @if($missed->isNotEmpty())
                    <div class="mt-5 rounded-xl bg-rose-50 border border-rose-200 p-4">
                        <h3 class="text-xs font-extrabold text-rose-800 uppercase tracking-wider mb-2">Conteúdos Pendentes de Reposição ({{ $missed->count() }})</h3>
                        <div class="space-y-2">
                            @foreach($missed as $ml)
                                <div class="bg-white rounded-lg px-3.5 py-2.5 border border-rose-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                                    <div>
                                        <p class="font-bold text-brand-navy">Aula #{{ $ml->sequence_number }} ({{ $ml->scheduled_date->format('d/m/Y') }}) — {{ $ml->lesson_title }}</p>
                                        <p class="text-slate-500">{{ $ml->lesson_content }}</p>
                                    </div>
                                    <span class="shrink-0 px-2.5 py-1 rounded-full font-bold {{ $ml->statusPillClasses() }}">
                                        {{ $ml->statusLabel() }}
                                        @if($ml->makeup_date) ({{ $ml->makeup_date->format('d/m') }}) @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Visual Attendance Timeline + Course Handouts -->
            <div class="grid lg:grid-cols-12 gap-6">
                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100">
                        <h3 class="font-extrabold text-brand-navy text-sm">Histórico e Cronograma Completo das Aulas</h3>
                    </div>
                    <div class="divide-y divide-slate-100 max-h-[520px] overflow-y-auto">
                        @foreach($enrollment->lessons as $lesson)
                            <div class="px-5 py-3 flex items-center justify-between gap-3 text-xs">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-8 h-8 rounded-lg flex items-center justify-center font-extrabold shrink-0 {{ $lesson->statusBadgeClasses() }}">
                                        {{ $lesson->statusShort() }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-bold text-brand-navy truncate">Aula #{{ $lesson->sequence_number }} — {{ $lesson->lesson_title }}</p>
                                        <p class="text-slate-400">{{ $lesson->scheduled_date->format('d/m/Y') }} • {{ $lesson->module_title }}</p>
                                        @if($lesson->taught_content)
                                            <p class="text-teal-800 bg-teal-50 rounded-md px-2 py-1 mt-1"><span class="font-bold">Dado em aula:</span> {{ $lesson->taught_content }}</p>
                                        @endif
                                        @if($lesson->teacher_notes)
                                            <p class="text-slate-500 italic mt-0.5">"{{ $lesson->teacher_notes }}"</p>
                                        @endif
                                    </div>
                                </div>
                                <span class="shrink-0 px-2.5 py-0.5 rounded-full font-bold {{ $lesson->statusPillClasses() }}">{{ $lesson->statusLabel() }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h3 class="font-extrabold text-brand-navy text-sm">Apostilas do Curso</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($enrollment->course->handouts as $handout)
                            <div class="p-4 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-bold text-xs text-brand-navy truncate">{{ $handout->title }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $handout->formattedSize() }}</p>
                                </div>
                                <a href="{{ route('handouts.download', $handout) }}" class="shrink-0 px-3 py-1.5 rounded-lg bg-teal-50 text-teal-800 text-xs font-bold hover:bg-teal-100">
                                    ⬇ Baixar
                                </a>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-400">Sem apostilas carregadas.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
