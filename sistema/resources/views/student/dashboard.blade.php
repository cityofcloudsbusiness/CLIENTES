@extends('layouts.portal')

@section('title', 'Portal do Aluno')
@section('page_title', 'Olá, '.$student->name.'!')
@section('page_subtitle', 'Acompanhe seu cronograma de aulas, presenças, reposições e apostilas exclusivas do seu curso.')

@section('header_actions')
    <a href="{{ route('student.handouts') }}" class="px-4 py-2 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy text-xs font-extrabold shadow-xs">
        📚 Minhas Apostilas
    </a>
@endsection

@section('content')
<div class="space-y-6">
    @forelse($enrollments as $enrollment)
        @php
            $stats = $enrollment->attendanceStats();
            $nextLesson = $enrollment->nextLesson();
            $latestLesson = $enrollment->latestCompletedLesson();
            $missedCount = $stats['absent'] + $stats['makeup_scheduled'];
        @endphp
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
            <!-- Course Header -->
            <div class="bg-brand-navy text-white p-6 sm:p-7 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-3 py-0.5 rounded-full bg-[#FFC727] text-brand-navy text-xs font-extrabold">{{ $enrollment->course->duration_label }}</span>
                        <span class="px-3 py-0.5 rounded-full bg-white/15 text-white text-xs font-bold">{{ $enrollment->dayOfWeekLabel() }} • {{ $enrollment->start_time }}</span>
                        @if($enrollment->classGroup?->teacher)
                            <span class="text-xs text-slate-300">Prof. {{ $enrollment->classGroup->teacher->name }}</span>
                        @endif
                    </div>
                    <h2 class="text-2xl font-extrabold">{{ $enrollment->course->name }}</h2>
                    <p class="text-xs text-slate-300 mt-1">
                        Início em {{ $enrollment->start_date->format('d/m/Y') }} • Previsão de conclusão: <strong class="text-[#FFC727]">{{ $enrollment->expected_end_date?->format('d/m/Y') ?: '—' }}</strong>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('reports.enrollment-pdf', $enrollment) }}" class="px-4 py-2.5 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-extrabold transition">
                        📄 Boletim PDF
                    </a>
                    <a href="{{ route('student.schedule', $enrollment) }}" class="px-5 py-2.5 rounded-full bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy text-xs font-extrabold shadow-md transition">
                        Cronograma & Notas →
                    </a>
                </div>
            </div>

            <!-- Progress & Metrics -->
            <div class="p-6 sm:p-7">
                <div class="mb-5">
                    <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                        <span class="text-slate-600">Progresso no Curso ({{ $stats['completed_effective'] }} de {{ $stats['total'] }} aulas)</span>
                        <span class="text-brand-navy">{{ $stats['progress_percent'] }}%</span>
                    </div>
                    <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-[#00BFA6] to-[#FFC727]" style="width: {{ $stats['progress_percent'] }}%"></div>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
                        <p class="text-[11px] font-bold uppercase text-emerald-700">Presenças</p>
                        <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['present'] + $stats['makeup_completed'] }}</p>
                        <p class="text-xs text-emerald-700/80">Frequência de {{ $stats['attendance_rate'] }}%</p>
                    </div>

                    <div class="rounded-2xl {{ $missedCount > 0 ? 'bg-rose-50 border-rose-200' : 'bg-slate-50 border-slate-200' }} border p-4">
                        <p class="text-[11px] font-bold uppercase {{ $missedCount > 0 ? 'text-rose-700' : 'text-slate-500' }}">Faltas / Reposições</p>
                        <p class="text-2xl font-extrabold {{ $missedCount > 0 ? 'text-rose-700' : 'text-brand-navy' }} mt-1">{{ $missedCount }}</p>
                        <p class="text-xs text-slate-500">{{ $stats['makeup_scheduled'] }} agendada(s) • {{ $stats['makeup_completed'] }} concluída(s)</p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 sm:col-span-2">
                        <p class="text-[11px] font-bold uppercase text-brand-teal">Próxima Aula Programada</p>
                        @if($nextLesson)
                            <p class="text-sm font-extrabold text-brand-navy mt-1">
                                Aula #{{ $nextLesson->sequence_number }} — {{ $nextLesson->lesson_title }}
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $nextLesson->scheduled_date->format('d/m/Y') }} às {{ $nextLesson->scheduled_time ?: $enrollment->start_time }} • {{ $nextLesson->module_title }}
                            </p>
                        @else
                            <p class="text-sm font-bold text-emerald-700 mt-1">Todas as aulas concluídas!</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center text-slate-400">
            Você ainda não possui matrículas ativas. Entre em contato com a secretaria!
        </div>
    @endforelse

    <div class="grid lg:grid-cols-12 gap-6">
        <!-- Handouts -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-extrabold text-brand-navy">Apostilas dos Meus Cursos</h2>
                <a href="{{ route('student.handouts') }}" class="text-xs font-bold text-brand-teal hover:underline">Ver todas →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($handouts->take(6) as $handout)
                    <div class="p-4 sm:px-6 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-amber-700">{{ $handout->course->name }}</p>
                            <p class="font-bold text-sm text-brand-navy truncate">{{ $handout->title }}</p>
                            <p class="text-xs text-slate-400">{{ $handout->formattedSize() }}</p>
                        </div>
                        <a href="{{ route('handouts.download', $handout) }}" class="shrink-0 px-3.5 py-2 rounded-xl bg-teal-50 text-teal-800 text-xs font-bold hover:bg-teal-100">
                            ⬇ Baixar
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-400">Nenhuma apostila disponível ainda.</div>
                @endforelse
            </div>
        </div>

        <!-- Teacher Tips & Holidays -->
        <div class="lg:col-span-5 space-y-6">
            @if($openNeeds->isNotEmpty())
                <div class="bg-amber-50/70 rounded-2xl border border-amber-200 p-5">
                    <h2 class="text-sm font-extrabold text-amber-900 mb-2">Dicas & Pontos de Reforço do Professor</h2>
                    <div class="space-y-2.5">
                        @foreach($openNeeds->take(4) as $need)
                            <div class="bg-white rounded-xl p-3 border border-amber-100 text-xs">
                                <p class="font-extrabold text-brand-navy">{{ $need->topic }}</p>
                                <p class="text-slate-600 mt-0.5">{{ $need->description }}</p>
                                @if($need->recommendation)
                                    <p class="text-teal-700 font-semibold mt-1">Dica: {{ $need->recommendation }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <h2 class="text-sm font-extrabold text-brand-navy mb-3">Próximos Feriados (Sem Aula)</h2>
                <div class="space-y-2">
                    @foreach($upcomingHolidays as $h)
                        <div class="flex items-center justify-between text-xs py-1.5 border-b border-slate-100 last:border-0">
                            <span class="font-semibold text-slate-700">{{ $h->name }}</span>
                            <span class="font-bold text-amber-800 bg-amber-50 px-2 py-0.5 rounded">{{ $h->start_date->format('d/m/Y') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
