@extends('layouts.portal')

@section('title', 'Portal dos Pais e Responsáveis')
@section('page_title', 'Portal dos Pais • '.$guardian->name)
@section('page_subtitle', 'Acompanhe em tempo real onde seu filho está no curso, presenças, faltas, reposições e observações pedagógicas.')

@section('content')
<div class="space-y-6">
    @forelse($children as $child)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-5 bg-gradient-to-r from-brand-navy to-brand-navy-light text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#FFC727] text-brand-navy font-extrabold text-base flex items-center justify-center shrink-0">
                        {{ $child->initials() }}
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#FFC727]">Aluno Acompanhado</span>
                        <h2 class="text-xl font-extrabold">{{ $child->name }}</h2>
                    </div>
                </div>
                <a href="{{ route('guardian.child', $child) }}" class="px-5 py-2.5 rounded-full bg-[#FF4D6D] hover:bg-rose-600 text-white text-xs font-extrabold shadow-md transition text-center">
                    Ver Boletim & Evolução Detalhada →
                </a>
            </div>

            <div class="p-6 space-y-5">
                @forelse($child->enrollments as $enrollment)
                    @php
                        $stats = $enrollment->attendanceStats();
                        $latest = $enrollment->latestCompletedLesson();
                        $next = $enrollment->nextLesson();
                        $openNeeds = $enrollment->needs->where('status', '!=', 'resolved');
                    @endphp
                    <div class="rounded-2xl border border-slate-200 p-5 bg-slate-50/50">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <div>
                                <h3 class="text-base font-extrabold text-brand-navy">{{ $enrollment->course->name }}</h3>
                                <p class="text-xs text-slate-500">
                                    {{ $enrollment->dayOfWeekLabel() }} às {{ $enrollment->start_time }} • Prof. {{ $enrollment->classGroup?->teacher?->name ?: 'A definir' }} • Previsão término: {{ $enrollment->expected_end_date?->format('d/m/Y') ?: '—' }}
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold">
                                Frequência: {{ $stats['attendance_rate'] }}%
                            </span>
                        </div>

                        <!-- Progress bar -->
                        <div class="mb-4">
                            <div class="flex justify-between text-xs font-bold mb-1">
                                <span class="text-slate-600">Andamento do curso ({{ $stats['completed_effective'] }}/{{ $stats['total'] }} aulas)</span>
                                <span class="text-brand-navy">{{ $stats['progress_percent'] }}%</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-200 overflow-hidden">
                                <div class="h-full rounded-full bg-[#00BFA6]" style="width: {{ $stats['progress_percent'] }}%"></div>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3 text-xs">
                            <div class="bg-white rounded-xl p-3.5 border border-slate-200/80">
                                <p class="text-[11px] font-bold uppercase text-brand-teal">Onde o aluno está agora</p>
                                @if($latest)
                                    <p class="font-extrabold text-brand-navy mt-1">{{ $latest->module_title }}</p>
                                    <p class="text-slate-500 mt-0.5">Última aula vista: #{{ $latest->sequence_number }} — {{ $latest->lesson_title }}</p>
                                @elseif($next)
                                    <p class="font-extrabold text-brand-navy mt-1">{{ $next->module_title }}</p>
                                    <p class="text-slate-500 mt-0.5">Iniciando na Aula #{{ $next->sequence_number }}</p>
                                @endif
                            </div>

                            <div class="bg-white rounded-xl p-3.5 border border-slate-200/80">
                                <p class="text-[11px] font-bold uppercase text-slate-400">Resumo de Presenças</p>
                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">{{ $stats['present'] }} Presente(s)</span>
                                    <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold">{{ $stats['absent'] }} Falta(s)</span>
                                    <span class="px-2 py-0.5 rounded bg-teal-100 text-teal-800 font-bold">{{ $stats['makeup_completed'] }} Reposta(s)</span>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl p-3.5 border border-slate-200/80">
                                <p class="text-[11px] font-bold uppercase text-amber-600">Desenvolvimento / Reforço</p>
                                @if($openNeeds->isNotEmpty())
                                    <p class="font-extrabold text-amber-800 mt-1">{{ $openNeeds->count() }} ponto(s) de atenção</p>
                                    <p class="text-slate-500 truncate mt-0.5">{{ $openNeeds->first()->topic }}</p>
                                @else
                                    <p class="font-bold text-emerald-700 mt-1">Desenvolvimento excelente!</p>
                                    <p class="text-slate-500 mt-0.5">Sem dificuldades sinalizadas.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Nenhuma matrícula ativa para este aluno.</p>
                @endforelse
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center text-slate-400">
            Nenhum aluno vinculado ao seu cadastro de responsável. Solicite a vinculação na secretaria da escola.
        </div>
    @endforelse
</div>
@endsection
