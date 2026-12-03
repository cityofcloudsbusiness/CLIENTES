@extends('layouts.portal')

@section('title', 'Área do Professor')
@section('page_title', 'Área do Professor')
@section('page_subtitle', 'Acesse a grade visual de chamadas em verde e vermelho, acompanhe conteúdos perdidos, reposições e necessidades dos alunos.')

@section('content')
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
                    <span class="text-xs font-semibold text-slate-400">Aula atual: #{{ $cg->current_sequence_number }}</span>
                    <a href="{{ route('teacher.grid', $cg) }}" class="px-4 py-2 rounded-xl bg-[#00BFA6] hover:bg-[#009B86] text-white text-xs font-extrabold shadow-xs transition">
                        Abrir Grade de Chamada →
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
                        @if($item->lesson_content)
                            <p class="text-xs text-slate-500 mt-0.5">{{ Str::limit($item->lesson_content, 110) }}</p>
                        @endif
                        <p class="text-[11px] text-slate-400 mt-1">
                            Data original: {{ $item->scheduled_date->format('d/m/Y') }}
                            @if($item->makeup_date)
                                • <strong class="text-amber-700">Reposição agendada: {{ $item->makeup_date->format('d/m/Y') }} {{ $item->makeup_time }}</strong>
                            @endif
                        </p>
                    </div>
                    <div class="shrink-0">
                        @if($item->enrollment->classGroup)
                            <a href="{{ route('teacher.grid', $item->enrollment->classGroup) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-brand-gold/40 text-brand-navy text-xs font-bold">
                                Marcar Reposição
                            </a>
                        @endif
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
