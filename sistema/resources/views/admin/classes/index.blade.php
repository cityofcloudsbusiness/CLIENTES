@extends('layouts.portal')

@section('title', 'Turmas & Horários')
@section('page_title', 'Turmas & Horários')
@section('page_subtitle', 'Crie turmas, exporte relatórios em PDF ou reajuste o dia/horário/módulo de uma turma inteira de uma vez.')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- New Class Form -->
    <div class="lg:col-span-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs sticky top-24">
            <h2 class="text-base font-extrabold text-brand-navy mb-4">+ Nova Turma</h2>
            <form method="POST" action="{{ route('admin.classes.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nome da Turma *</label>
                    <input type="text" name="name" required placeholder="Ex: Lógica Python - Segunda 14h00" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Curso *</label>
                    <select name="course_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Professor Responsável</label>
                    <select name="teacher_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                        <option value="">Definir depois</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Dia da Semana *</label>
                        <select name="day_of_week" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            @foreach(\App\Models\ClassGroup::DAYS_OF_WEEK as $num => $label)
                                <option value="{{ $num }}" @selected($num === 1)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Horário *</label>
                        <input type="time" name="start_time" value="14:00" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Min/aula</label>
                        <input type="number" name="duration_minutes" value="90" min="30" max="360" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sala/Lab</label>
                        <input type="text" name="room" placeholder="Lab 01" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Vagas</label>
                        <input type="number" name="max_students" value="18" min="1" max="100" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Aula Atual da Turma (Sequência)</label>
                    <input type="number" name="current_sequence_number" value="1" min="1" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-sm cursor-pointer">
                    + Criar Turma
                </button>
            </form>
        </div>
    </div>

    <!-- Class Groups List + Collective Reschedule Drawer -->
    <div class="lg:col-span-8 space-y-4">
        @forelse($classGroups as $cg)
            @php $tplLessons = $cg->course->curriculumTemplate?->lessons ?? collect(); @endphp
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full bg-brand-navy text-brand-gold text-xs font-bold">{{ $cg->dayOfWeekLabel() }} • {{ $cg->start_time }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-800 text-xs font-bold">{{ $cg->course->name }}</span>
                            @if($cg->room)
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">{{ $cg->room }}</span>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold text-brand-navy">{{ $cg->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Professor: <strong class="text-slate-700">{{ $cg->teacher?->name ?: 'Não definido' }}</strong> •
                            {{ $cg->active_enrollments_count }}/{{ $cg->max_students }} alunos •
                            Andamento atual: Aula #{{ $cg->current_sequence_number }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('reports.class-pdf', $cg) }}" class="px-3 py-2 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-extrabold">
                            📄 PDF
                        </a>
                        <a href="{{ route('teacher.grid', $cg) }}" class="px-3.5 py-2 rounded-xl bg-[#00BFA6] hover:bg-[#009B86] text-white text-xs font-bold transition">
                            Grade de Chamada →
                        </a>
                        <button type="button" onclick="document.getElementById('reschedule-box-{{ $cg->id }}').classList.toggle('hidden')" class="px-3 py-2 rounded-xl bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100 text-xs font-extrabold cursor-pointer">
                            ↻ Mudar Dia/Hora da Turma
                        </button>
                    </div>
                </div>

                <!-- Collective Class Reschedule Form (Hidden until toggled) -->
                <div id="reschedule-box-{{ $cg->id }}" class="hidden pt-4 border-t border-slate-100 bg-amber-50/40 -mx-5 -mb-5 px-5 py-4 rounded-b-2xl">
                    <p class="text-xs font-extrabold text-brand-navy mb-1">Reajustar Turma Inteira (Dia, Horário e Retomada de Conteúdo)</p>
                    <p class="text-[11px] text-slate-500 mb-3">Preserva todo o histórico de presenças de todos os alunos da turma e recalcula automaticamente todas as próximas aulas pulando feriados.</p>
                    <form method="POST" action="{{ route('admin.classes.reschedule', $cg) }}" onsubmit="return confirm('Reajustar o dia, horário e cronograma futuro de TODOS os alunos ativos desta turma?')" class="grid sm:grid-cols-12 gap-3 items-end">
                        @csrf
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Novo Dia *</label>
                            <select name="day_of_week" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                                @foreach(\App\Models\ClassGroup::DAYS_OF_WEEK as $num => $label)
                                    <option value="{{ $num }}" @selected($cg->day_of_week === $num)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Novo Horário *</label>
                            <input type="time" name="start_time" value="{{ $cg->start_time }}" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Retomar a partir do Conteúdo *</label>
                            @if($tplLessons->isNotEmpty())
                                <select name="from_sequence" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                                    @foreach($tplLessons as $tl)
                                        <option value="{{ $tl->sequence_number }}" @selected($tl->sequence_number === $cg->current_sequence_number)>
                                            #{{ str_pad((string)$tl->sequence_number, 2, '0', STR_PAD_LEFT) }} • {{ Str::limit($tl->title, 34) }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="number" name="from_sequence" value="{{ $cg->current_sequence_number }}" min="1" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                            @endif
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">A partir da Data *</label>
                            <input type="date" name="effective_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                        </div>
                        <div class="sm:col-span-8">
                            <input type="text" name="note" placeholder="Motivo da alteração (ex: Turma passou para quinta 19h a partir do Módulo 2)..." class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-4 flex justify-end gap-2">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy hover:bg-brand-navy-light text-[#FFC727] font-extrabold text-xs cursor-pointer">
                                ✓ Aplicar em Toda a Turma
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-400">Nenhuma turma cadastrada ainda.</div>
        @endforelse
    </div>
</div>
@endsection
