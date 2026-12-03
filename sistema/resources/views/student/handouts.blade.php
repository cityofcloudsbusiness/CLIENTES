@extends('layouts.portal')

@section('title', 'Minhas Apostilas')
@section('page_title', 'Biblioteca de Apostilas')
@section('page_subtitle', 'Apostilas exclusivas dos cursos em que você está matriculado.')

@section('content')
<div class="space-y-6">
    @forelse($enrollments as $enrollment)
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 bg-brand-navy text-white flex items-center justify-between">
                <div>
                    <h2 class="font-extrabold text-base">{{ $enrollment->course->name }}</h2>
                    <p class="text-xs text-slate-300">{{ $enrollment->course->handouts->count() }} apostila(s) disponível(is)</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#FFC727] text-brand-navy text-xs font-extrabold">{{ $enrollment->course->duration_label }}</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($enrollment->course->handouts as $handout)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70">
                        <div class="flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 font-extrabold text-xs flex items-center justify-center shrink-0">PDF</div>
                            <div>
                                <p class="font-bold text-sm text-brand-navy">{{ $handout->title }}</p>
                                @if($handout->module)
                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[11px] font-semibold">{{ $handout->module->title }}</span>
                                @endif
                                @if($handout->description)
                                    <p class="text-xs text-slate-500 mt-1">{{ $handout->description }}</p>
                                @endif
                                <p class="text-[11px] text-slate-400 mt-1">{{ $handout->formattedSize() }}</p>
                            </div>
                        </div>
                        <a href="{{ route('handouts.download', $handout) }}" class="shrink-0 px-4 py-2.5 rounded-xl bg-[#00BFA6] hover:bg-[#009B86] text-white text-xs font-extrabold transition text-center">
                            ⬇ Baixar Apostila
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-400">Nenhuma apostila carregada para este curso ainda.</div>
                @endforelse
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-400">Sem cursos ativos.</div>
    @endforelse
</div>
@endsection
