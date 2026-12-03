@extends('layouts.public')

@section('meta_title', $course->seo_title ?: ($course->name.' — Flow Up • CNI'))
@section('meta_description', $course->seo_description ?: ($course->short_description ?: Str::limit($course->description, 155)))
@section('canonical_url', route('courses.show', $course))

@push('structured_data')
@php
    $courseSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => $course->name,
        'description' => $course->short_description ?: \Illuminate\Support\Str::limit($course->description, 200),
        'provider' => [
            '@type' => 'EducationalOrganization',
            'name' => $settings['school_name'] ?? 'Flow Up • CNI Centro de Formação Profissional',
            'sameAs' => route('home'),
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($courseSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="bg-[#FFC727] py-5 px-3 sm:px-6 lg:px-10">
    <div class="max-w-6xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden">
        <header class="px-6 sm:px-10 py-5 flex items-center justify-between border-b border-slate-100">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-cni.png') }}" alt="CNI" class="h-10 w-auto">
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-600 hover:text-brand-navy">← Todos os Cursos</a>
                <a href="{{ route('courses.syllabus-pdf', $course) }}" class="px-4 py-2 rounded-full bg-rose-50 text-rose-700 font-bold text-xs hover:bg-rose-100 transition">📄 Baixar Ementa PDF</a>
                <a href="{{ route('login') }}" class="px-5 py-2 rounded-full bg-[#FFC727] text-brand-navy font-bold text-sm hover:bg-[#F2B705] transition">Entrar no Portal</a>
            </div>
        </header>

        <div class="p-6 sm:p-10 lg:p-12">
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <span class="px-3.5 py-1 rounded-full text-xs font-extrabold bg-brand-gold/25 text-brand-navy">Duração: {{ $course->duration_label }}</span>
                <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-800">{{ $course->lessons_per_week }}x por semana • {{ $course->lessonDurationFormatted() }} por aula</span>
                <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ $course->handouts->count() }} apostila(s) exclusiva(s)</span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold text-brand-navy">{{ $course->name }}</h1>
            <p class="mt-4 text-slate-600 text-base sm:text-lg leading-relaxed max-w-3xl">
                {{ $course->description ?: $course->short_description }}
            </p>

            @if($course->classGroups->isNotEmpty())
                <div class="mt-8">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-400 mb-3">Turmas Disponíveis</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($course->classGroups as $cg)
                            <div class="rounded-2xl border border-slate-200 p-4 bg-slate-50/70">
                                <p class="font-bold text-brand-navy">{{ $cg->name }}</p>
                                <p class="text-xs text-slate-500 mt-1">{{ $cg->dayOfWeekLabel() }} às {{ $cg->start_time }} • {{ $cg->room ?: 'Laboratório' }}</p>
                                @if($cg->teacher)
                                    <p class="text-xs text-teal-700 font-semibold mt-1">Prof. {{ $cg->teacher->name }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($course->curriculumTemplate && $course->curriculumTemplate->modules->isNotEmpty())
                <div class="mt-10">
                    <h2 class="text-2xl font-extrabold text-brand-navy mb-2">Grade Curricular Completa</h2>
                    <p class="text-sm text-slate-500 mb-6">Ao realizar a matrícula com a data de início, todas as aulas abaixo são distribuídas automaticamente no calendário do aluno respeitando os feriados nacionais.</p>

                    <div class="space-y-4">
                        @foreach($course->curriculumTemplate->modules as $module)
                            <div class="rounded-2xl border border-slate-200 overflow-hidden">
                                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="w-3 h-3 rounded-full" style="background-color: {{ $module->color ?: '#0F2537' }}"></span>
                                        <h3 class="font-bold text-brand-navy">{{ $module->title }}</h3>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-500">{{ $module->lessons->count() }} aula(s)</span>
                                </div>
                                <div class="divide-y divide-slate-100">
                                    @foreach($module->lessons as $lesson)
                                        <div class="px-5 py-3 flex items-start gap-4 text-sm">
                                            <span class="shrink-0 px-2.5 py-0.5 rounded-lg bg-brand-navy/5 text-brand-navy font-bold text-xs">
                                                Aula {{ str_pad((string)$lesson->sequence_number, 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-brand-navy">{{ $lesson->title }}</p>
                                                @if($lesson->content)
                                                    <p class="text-xs text-slate-500 mt-0.5">{{ $lesson->content }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
