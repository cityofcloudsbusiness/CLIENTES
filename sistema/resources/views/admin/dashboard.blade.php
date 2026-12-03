@extends('layouts.portal')

@section('title', 'Painel Administrativo')
@section('page_title', 'Painel Administrativo')
@section('page_subtitle', 'Visão geral da escola, presenças, reposições, grades modelo e calendário acadêmico.')

@section('header_actions')
    <a href="{{ route('admin.students.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-bold text-xs sm:text-sm shadow-xs transition">
        + Matricular Aluno
    </a>
@endsection

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Alunos</p>
        <p class="mt-2 text-3xl font-extrabold text-brand-navy">{{ $stats['students'] }}</p>
        <p class="text-xs text-slate-500 mt-1">{{ $stats['active_enrollments'] }} matrícula(s) ativa(s)</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Cursos & Grades</p>
        <p class="mt-2 text-3xl font-extrabold text-brand-navy">{{ $stats['courses'] }}</p>
        <p class="text-xs text-slate-500 mt-1">{{ $stats['templates'] }} grade(s) modelo • {{ $stats['handouts'] }} apostila(s)</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Turmas Ativas</p>
        <p class="mt-2 text-3xl font-extrabold text-brand-teal">{{ $stats['class_groups'] }}</p>
        <p class="text-xs text-slate-500 mt-1">{{ $stats['teachers'] }} professor(es)</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-rose-200/80 bg-rose-50/30 shadow-xs">
        <p class="text-xs font-bold uppercase tracking-wider text-rose-500">Faltas / Reposições</p>
        <p class="mt-2 text-3xl font-extrabold text-rose-600">{{ $stats['pending_makeups'] }}</p>
        <p class="text-xs text-rose-600/80 mt-1">Pendentes de conclusão</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-amber-200/80 bg-amber-50/30 shadow-xs">
        <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Necessidades</p>
        <p class="mt-2 text-3xl font-extrabold text-amber-700">{{ $stats['open_needs'] }}</p>
        <p class="text-xs text-amber-700/80 mt-1">Sinalizadas por profs</p>
    </div>
</div>

<!-- Quick Shortcuts -->
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('admin.templates.index') }}" class="rounded-2xl bg-brand-navy text-white p-5 hover:bg-brand-navy-light transition shadow-sm">
        <p class="text-xs font-bold text-[#FFC727] uppercase tracking-wider">Recurso Externo</p>
        <p class="mt-1 font-bold text-base">Grades Modelo & Aulas</p>
        <p class="mt-1 text-xs text-slate-300">Alimente módulos, aulas de 1h30 e aplique automaticamente aos alunos.</p>
    </a>
    <a href="{{ route('admin.courses.index') }}" class="rounded-2xl bg-[#FFC727] text-brand-navy p-5 hover:bg-[#F2B705] transition shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider opacity-75">Biblioteca por Curso</p>
        <p class="mt-1 font-extrabold text-base">Cursos & Apostilas</p>
        <p class="mt-1 text-xs opacity-85">Suba apostilas isoladas para cada curso (6 meses, 1 ano, 2 anos).</p>
    </a>
    <a href="{{ route('admin.holidays.index') }}" class="rounded-2xl bg-[#00BFA6] text-white p-5 hover:bg-[#009B86] transition shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-white/80">Calendário Editável</p>
        <p class="mt-1 font-extrabold text-base">Feriados & Recessos</p>
        <p class="mt-1 text-xs text-white/90">Feriados nacionais pré-carregados e recálculo automático de datas.</p>
    </a>
    <a href="{{ route('teacher.dashboard') }}" class="rounded-2xl bg-[#FF4D6D] text-white p-5 hover:bg-rose-600 transition shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-white/80">Chamada Visual</p>
        <p class="mt-1 font-extrabold text-base">Grade dos Professores</p>
        <p class="mt-1 text-xs text-white/90">Presenças em verde, faltas em vermelho, reposições e reforços.</p>
    </a>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <!-- Left 7 cols -->
    <div class="lg:col-span-7 space-y-6">
        <!-- Pending Absences / Makeups -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-brand-navy">Faltas e Reposições Pendentes</h2>
                    <p class="text-xs text-slate-500">Conteúdos perdidos que aguardam reposição.</p>
                </div>
                <a href="{{ route('teacher.dashboard') }}" class="text-xs font-bold text-brand-teal hover:underline">Abrir chamadas →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentAbsences as $item)
                    <div class="px-6 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-brand-navy truncate">
                                <a href="{{ route('admin.enrollments.show', $item->enrollment) }}" class="hover:text-brand-red">{{ $item->enrollment->student->name }}</a>
                                <span class="text-xs font-normal text-slate-400">• {{ $item->enrollment->course->name }}</span>
                            </p>
                            <p class="text-xs text-slate-600 truncate">
                                Aula {{ $item->sequence_number }}: {{ $item->lesson_title }} ({{ $item->scheduled_date->format('d/m/Y') }})
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->statusPillClasses() }}">
                                {{ $item->statusLabel() }}
                                @if($item->makeup_date)
                                    • {{ $item->makeup_date->format('d/m') }}
                                @endif
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400">Nenhuma falta pendente de reposição no momento!</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Enrollments -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-brand-navy">Matrículas Recentes</h2>
                <a href="{{ route('admin.students.index') }}" class="text-xs font-bold text-brand-navy hover:underline">Ver todos os alunos →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentEnrollments as $enrollment)
                    <a href="{{ route('admin.enrollments.show', $enrollment) }}" class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-brand-navy truncate">{{ $enrollment->student->name }}</p>
                            <p class="text-xs text-slate-500 truncate">
                                {{ $enrollment->course->name }} • Início {{ $enrollment->start_date->format('d/m/Y') }}
                                @if($enrollment->expected_end_date)
                                    → Previsão {{ $enrollment->expected_end_date->format('d/m/Y') }}
                                @endif
                            </p>
                        </div>
                        <span class="shrink-0 text-xs font-bold text-brand-teal">Cronograma →</span>
                    </a>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400">Nenhuma matrícula cadastrada ainda.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right 5 cols -->
    <div class="lg:col-span-5 space-y-6">
        <!-- Open Pedagogical Needs -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="font-bold text-brand-navy">Necessidades Pedagógicas em Aberto</h2>
                <p class="text-xs text-slate-500">Pontos de reforço apontados pelos professores.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($openNeeds as $need)
                    <div class="px-6 py-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-bold text-brand-navy">{{ $need->student->name }}</p>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $need->severityClasses() }}">{{ $need->severityLabel() }}</span>
                        </div>
                        <p class="text-xs font-semibold text-slate-700 mt-1">{{ $need->topic }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ Str::limit($need->description, 110) }}</p>
                    </div>
                @empty
                    <div class="px-6 py-6 text-center text-sm text-slate-400">Nenhuma necessidade em aberto.</div>
                @endforelse
            </div>
        </div>

        <!-- Upcoming Holidays -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-brand-navy">Próximos Feriados / Recessos</h2>
                <a href="{{ route('admin.holidays.index') }}" class="text-xs font-bold text-brand-teal hover:underline">Gerenciar →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($upcomingHolidays as $holiday)
                    <div class="px-6 py-3 flex items-center justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-brand-navy truncate">{{ $holiday->name }}</p>
                            <p class="text-xs text-slate-400">{{ $holiday->typeLabel() }}</p>
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 font-bold text-xs">
                            {{ $holiday->start_date->format('d/m/Y') }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-6 text-center text-sm text-slate-400">Sem feriados futuros cadastrados.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
