@extends('layouts.portal')

@section('title', 'Meu Cronograma — '.$enrollment->course->name)
@section('page_title', 'Cronograma • '.$enrollment->course->name)
@section('page_subtitle', 'Início '.$enrollment->start_date->format('d/m/Y').' • Previsão de término '.($enrollment->expected_end_date?->format('d/m/Y') ?: '—').' • Feriados já descontados.')

@section('header_actions')
    <a href="{{ route('reports.enrollment-pdf', $enrollment) }}" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold">📄 Exportar Boletim PDF</a>
    <a href="{{ route('student.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">← Meu Painel</a>
@endsection

@section('content')
@if($enrollment->grades->isNotEmpty())
    <div class="mb-6 bg-white rounded-2xl border border-indigo-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 bg-indigo-50/70 border-b border-indigo-100 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-extrabold text-brand-navy text-sm">Meu Boletim de Notas (Módulos & Participação)</h2>
                <p class="text-xs text-slate-500">Média Geral: <strong class="text-indigo-800">{{ number_format((float)$gradeStats['average'], 1, ',', '.') }}</strong></p>
            </div>
            <a href="{{ route('reports.enrollment-pdf', $enrollment) }}" class="text-xs font-extrabold text-rose-600 hover:underline">Baixar PDF completo →</a>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($enrollment->grades as $g)
                <div class="px-6 py-3 flex items-center justify-between gap-3 text-xs">
                    <div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $g->typeBadgeClasses() }}">{{ $g->typeLabel() }}</span>
                        <span class="text-slate-400 ml-1">{{ $g->evaluated_date->format('d/m/Y') }}</span>
                        <p class="font-bold text-brand-navy mt-1">{{ $g->title }}</p>
                        @if($g->notes) <p class="text-slate-500 italic">"{{ $g->notes }}"</p> @endif
                    </div>
                    <span class="px-3 py-1 rounded-xl border font-extrabold text-sm {{ $g->scoreColorClass() }}">
                        {{ number_format((float)$g->score, 1, ',', '.') }} / {{ number_format((float)$g->max_score, 0) }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
@endif
@if($missedLessons->isNotEmpty())
    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-5">
        <h2 class="text-sm font-extrabold text-rose-800 mb-2">Aulas para Reposição ({{ $missedLessons->count() }})</h2>
        <div class="grid sm:grid-cols-2 gap-3">
            @foreach($missedLessons as $ml)
                <div class="bg-white rounded-xl p-3.5 border border-rose-100">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-brand-navy">Aula #{{ $ml->sequence_number }} — {{ $ml->lesson_title }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $ml->statusPillClasses() }}">{{ $ml->statusLabel() }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">{{ $ml->lesson_content }}</p>
                    @if($ml->makeup_date)
                        <p class="text-xs font-bold text-amber-800 mt-1.5">Reposição marcada: {{ $ml->makeup_date->format('d/m/Y') }} {{ $ml->makeup_time }}</p>
                    @else
                        <p class="text-[11px] text-rose-600 mt-1.5">Converse com seu professor para agendar sua aula de reposição.</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="font-extrabold text-brand-navy">Todas as Aulas ({{ $enrollment->lessons->count() }})</h2>
        <span class="text-xs font-bold text-emerald-700">Frequência: {{ $stats['attendance_rate'] }}%</span>
    </div>

    <div class="divide-y divide-slate-100">
        @foreach($enrollment->lessons as $lesson)
            <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70">
                <div class="flex items-start gap-3.5 min-w-0">
                    <span class="w-10 h-10 rounded-xl flex items-center justify-center font-extrabold text-xs shrink-0 {{ $lesson->statusBadgeClasses() }}">
                        #{{ str_pad((string)$lesson->sequence_number, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-teal">{{ $lesson->module_title }} • {{ $lesson->scheduled_date->format('d/m/Y') }}</p>
                        <p class="font-bold text-sm text-brand-navy">{{ $lesson->lesson_title }}</p>
                        @if($lesson->lesson_content)
                            <p class="text-xs text-slate-500 mt-0.5">{{ $lesson->lesson_content }}</p>
                        @endif
                        @if($lesson->taught_content)
                            <div class="mt-1.5 rounded-lg bg-teal-50/80 border border-teal-200/70 px-3 py-1.5 text-xs text-teal-900">
                                <span class="font-extrabold">📝 O que foi dado na aula:</span> {{ $lesson->taught_content }}
                            </div>
                        @endif
                        @if($lesson->external_resource_url)
                            <a href="{{ $lesson->external_resource_url }}" target="_blank" rel="noopener" class="inline-block mt-1 text-xs font-bold text-brand-teal hover:underline">Abrir material complementar ↗</a>
                        @endif
                    </div>
                </div>
                <div class="shrink-0 flex flex-col sm:items-end gap-1">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $lesson->statusPillClasses() }}">{{ $lesson->statusLabel() }}</span>
                    @if($lesson->makeup_date)
                        <span class="text-[11px] font-semibold text-teal-700">Reposição: {{ $lesson->makeup_date->format('d/m/Y') }}</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
