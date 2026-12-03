@extends('layouts.portal')

@section('title', 'Área do Professor')
@section('page_title', 'Área do Professor')
@section('page_subtitle', 'Acesse suas turmas, grade de 3 cliques, reposições atribuídas a você, notas e módulos intensivos.')

@section('header_actions')
    <a href="{{ route('intensives.index') }}" class="px-4 py-2 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy text-xs font-extrabold shadow-xs">
        ⚡ Módulos Intensivos ({{ $myIntensivesCount }})
    </a>
@endsection

@section('content')
<!-- ASSIGNED MAKEUP CLASSES ALERT PANEL (Teacher sees exact makeups assigned to their user ID!) -->
@if($assignedMakeups->isNotEmpty())
<div class="mb-8 bg-white rounded-2xl border-2 border-sky-300 shadow-sm overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-brand-navy to-sky-900 text-white flex flex-wrap items-center justify-between gap-2">
        <div>
            <span class="px-2.5 py-0.5 rounded-full bg-[#FFC727] text-brand-navy text-[10px] font-extrabold uppercase">Agenda de Reposições do Professor</span>
            <h2 class="text-base font-extrabold mt-1">Reposições Associadas a Você ({{ $assignedMakeups->count() }})</h2>
        </div>
        @php $unacked = $assignedMakeups->where('status', 'confirmed')->whereNull('teacher_acknowledged_at')->count(); @endphp
        @if($unacked > 0)
            <span class="px-3 py-1 rounded-full bg-rose-500 text-white text-xs font-extrabold animate-pulse">
                🔔 {{ $unacked }} nova(s) aguardando sua ciência
            </span>
        @endif
    </div>
    <div class="divide-y divide-slate-100">
        @foreach($assignedMakeups as $mk)
            <div class="p-4 sm:px-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4 {{ $mk->status === 'confirmed' && !$mk->teacher_acknowledged_at ? 'bg-amber-50/60' : '' }}">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $mk->statusBadgeClasses() }}">{{ $mk->statusLabel() }}</span>
                        <span class="px-2.5 py-0.5 rounded-lg bg-brand-navy text-[#FFC727] text-xs font-extrabold">
                            📅 {{ $mk->scheduled_date->format('d/m/Y') }} às {{ $mk->scheduled_time }} ({{ $mk->duration_minutes }} min)
                        </span>
                        @if($mk->room)
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs font-bold">{{ $mk->room }}</span>
                        @endif
                    </div>
                    <p class="font-extrabold text-sm text-brand-navy">
                        {{ $mk->student->name }} <span class="text-xs font-normal text-slate-500">• {{ $mk->enrollment->course->name }}</span>
                    </p>
                    <p class="text-xs font-bold text-brand-teal mt-0.5">{{ $mk->lesson_summary }}</p>
                    @if($mk->admin_notes)
                        <p class="text-xs text-slate-500 mt-0.5">Direção: "{{ $mk->admin_notes }}"</p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    @if($mk->status === 'confirmed')
                        @if(!$mk->teacher_acknowledged_at)
                            <form method="POST" action="{{ route('teacher.makeups.acknowledge', $mk) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy text-xs font-extrabold cursor-pointer shadow-xs">
                                    ✓ Estou Ciente
                                </button>
                            </form>
                        @else
                            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">✓ Ciente</span>
                        @endif

                        <form method="POST" action="{{ route('teacher.makeups.complete', $mk) }}" onsubmit="return confirm('Confirmar que esta reposição foi ministrada e concluída?')">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-extrabold cursor-pointer">
                                ✓ Concluir Reposição
                            </button>
                        </form>
                    @else
                        <span class="text-xs text-amber-700 font-semibold">Aguardando direção confirmar</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Teacher Classes Cards -->
<div class="mb-8">
    <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-400 mb-3">Minhas Turmas Ativas</h2>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($classes as $cg)
            @php
                $totalStudents = $cg->activeEnrollments->count();
                $totalAbsent = $cg->activeEnrollments->sum(fn($e) => $e->lessons->where('attendance_status', 'absent')->count());
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-brand-navy text-brand-gold text-xs font-bold">{{ $cg->dayOfWeekLabel() }} • {{ $cg->start_time }}</span>
                        @if($totalAbsent > 0)
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-xs font-extrabold">{{ $totalAbsent }} falta(s)</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">Em dia</span>
                        @endif
                    </div>
                    <h3 class="text-lg font-extrabold text-brand-navy">{{ $cg->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $cg->course->name }} • {{ $cg->room ?: 'Lab' }} • {{ $totalStudents }} aluno(s)</p>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                    <a href="{{ route('reports.class-pdf', $cg) }}" class="text-xs font-bold text-rose-600 hover:underline">📄 PDF Turma</a>
                    <a href="{{ route('teacher.grid', $cg) }}" class="px-4 py-2 rounded-xl bg-[#00BFA6] hover:bg-[#009B86] text-white text-xs font-extrabold shadow-xs transition">
                        Grade de Chamada →
                    </a>
                </div>
            </div>
        @empty
            <div class="md:col-span-3 bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-400">
                Nenhuma turma ativa encontrada.
            </div>
        @endforelse
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <!-- Pending Absences & Missed Contents -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-brand-navy">Conteúdos Perdidos (Faltas & Reposições)</h2>
                <p class="text-xs text-slate-500">Veja rapidamente qual aula e assunto o aluno deixou de ver.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-extrabold">{{ $pendingAbsences->count() }} pendente(s)</span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($pendingAbsences as $item)
                <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-rose-50/30 transition">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ $item->attendance_status === 'absent' ? 'bg-rose-600' : 'bg-amber-400' }}"></span>
                            <a href="{{ route('teacher.student', $item->enrollment) }}" class="font-extrabold text-sm text-brand-navy hover:text-brand-red">
                                {{ $item->enrollment->student->name }}
                            </a>
                            <span class="text-xs text-slate-400">• {{ $item->enrollment->classGroup?->name ?: $item->enrollment->course->name }}</span>
                        </div>
                        <p class="text-xs font-bold text-rose-700 mt-1">
                            Perdeu: Aula #{{ $item->sequence_number }} — {{ $item->lesson_title }}
                        </p>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Data original: {{ $item->scheduled_date->format('d/m/Y') }}
                            @if($item->makeup_date)
                                • <strong class="text-amber-700">Reposição: {{ $item->makeup_date->format('d/m/Y') }} {{ $item->makeup_time }}</strong>
                            @endif
                        </p>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ route('teacher.student', $item->enrollment) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-brand-gold/40 text-brand-navy text-xs font-bold">
                            Notas & Reposição
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-400">Nenhuma falta pendente de reposição nas suas turmas!</div>
            @endforelse
        </div>
    </div>

    <!-- Pedagogical Needs Tracked -->
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-extrabold text-brand-navy">Necessidades dos Alunos</h2>
            <p class="text-xs text-slate-500">Reforços e dificuldades sinalizadas nas aulas.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($openNeeds as $need)
                <div class="p-4 sm:px-5">
                    <div class="flex items-center justify-between gap-2">
                        <a href="{{ route('teacher.student', $need->enrollment) }}" class="font-extrabold text-sm text-brand-navy hover:text-brand-teal">{{ $need->student->name }}</a>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $need->severityClasses() }}">{{ $need->severityLabel() }}</span>
                    </div>
                    <p class="text-xs font-bold text-slate-700 mt-1">{{ $need->topic }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $need->description }}</p>
                    <div class="mt-2.5 flex items-center justify-between">
                        <span class="text-[11px] text-slate-400">{{ $need->created_at->format('d/m/Y') }}</span>
                        <form method="POST" action="{{ route('teacher.needs.status', $need) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="resolved">
                            <button type="submit" class="text-[11px] font-bold text-emerald-700 hover:underline cursor-pointer">✓ Marcar como Superado</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-400">Nenhuma necessidade em aberto.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
