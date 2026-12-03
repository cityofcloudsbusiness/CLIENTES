@extends('layouts.portal')

@section('title', 'Módulos Intensivos')
@section('page_title', 'Módulos Intensivos (Agenda Flexível)')
@section('page_subtitle', 'Área dedicada exclusivamente aos intensivos — sem interferir no fluxograma regular, com tempo variável por aula, faltas, reposições e ficha em PDF.')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Left: Create New Intensive Ficha -->
    <div class="lg:col-span-4">
        <div class="bg-white rounded-2xl border-2 border-[#FFC727]/70 p-6 shadow-xs sticky top-24">
            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold uppercase">Nova Ficha de Intensivo</span>
            <h2 class="text-base font-extrabold text-brand-navy mt-1 mb-4">+ Abrir Módulo Intensivo</h2>

            <form method="POST" action="{{ route('intensives.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pesquisar Aluno *</label>
                    <input type="text" id="int-student-search" oninput="filterIntensiveStudents()" placeholder="Digite nome, e-mail ou CPF..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs mb-1.5">
                    <select id="int-student-select" name="student_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                        <option value="">Selecione o aluno...</option>
                        @foreach($students as $st)
                            <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Título do Módulo Intensivo *</label>
                    <input type="text" name="title" required placeholder="Ex: Intensivo Python + SQLite para Vestibular / Mercado" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Professor Responsável</label>
                        <select name="teacher_id" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                            <option value="">Definir depois</option>
                            @foreach($teachers as $t)
                                <option value="{{ $t->id }}" @selected(auth()->id() === $t->id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Curso Base (Opcional)</label>
                        <select name="course_id" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                            <option value="">Personalizado</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Carga Horária Prevista (h) *</label>
                        <input type="number" name="planned_hours" value="15" step="0.5" min="1" max="500" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Data de Início *</label>
                        <input type="date" name="start_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ementa / Conteúdo Previsto do Intensivo</label>
                    <textarea name="syllabus_notes" rows="3" placeholder="Tópicos que o aluno precisa cumprir neste intensivo..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-xs cursor-pointer transition">
                    + Criar Ficha do Intensivo
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Intensive Cards -->
    <div class="lg:col-span-8 space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-extrabold text-brand-navy text-sm">Fichas de Intensivos ({{ $intensives->count() }})</h2>
            <div class="flex gap-1.5 text-xs font-bold">
                @foreach(['all' => 'Todos', 'active' => 'Em Andamento', 'completed' => 'Concluídos', 'paused' => 'Pausados'] as $k => $lbl)
                    <a href="{{ route('intensives.index', ['status' => $k]) }}" class="px-3 py-1.5 rounded-lg {{ $statusFilter === $k ? 'bg-brand-navy text-[#FFC727]' : 'bg-slate-100 text-slate-600' }}">{{ $lbl }}</a>
                @endforeach
            </div>
        </div>

        @forelse($intensives as $int)
            @php $m = $int->metrics(); @endphp
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $int->statusBadgeClasses() }}">{{ $int->statusLabel() }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[11px] font-bold">
                                {{ $m['formatted_time'] }} cumpridas de {{ number_format((float)$int->planned_hours, 1, ',', '.') }}h
                            </span>
                            @if($int->final_grade !== null)
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold">Nota Final: {{ number_format((float)$int->final_grade, 1, ',', '.') }}</span>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold text-brand-navy">{{ $int->title }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Aluno: <strong class="text-brand-navy">{{ $int->student->name }}</strong> •
                            Prof.: {{ $int->teacher?->name ?: 'A definir' }} •
                            Início: {{ $int->start_date->format('d/m/Y') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('reports.intensive-pdf', $int) }}" class="px-3 py-2 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-extrabold">
                            📄 PDF
                        </a>
                        <a href="{{ route('intensives.show', $int) }}" class="px-4 py-2 rounded-xl bg-brand-navy text-white hover:bg-brand-navy-light text-xs font-bold">
                            Abrir Ficha →
                        </a>
                    </div>
                </div>

                <!-- Progress bar -->
                <div class="mt-4">
                    <div class="flex justify-between text-[11px] font-bold text-slate-500 mb-1">
                        <span>{{ $m['total_sessions'] }} encontro(s) registrado(s) • {{ $m['absent_count'] }} falta(s)</span>
                        <span>{{ $m['progress_percent'] }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-[#00BFA6] to-[#FFC727]" style="width: {{ $m['progress_percent'] }}%"></div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-400">
                Nenhum módulo intensivo aberto ainda. Use o formulário ao lado para criar a primeira ficha!
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    function filterIntensiveStudents() {
        const term = document.getElementById('int-student-search').value.toLowerCase().trim();
        const select = document.getElementById('int-student-select');
        Array.from(select.options).forEach((opt, idx) => {
            if (idx === 0) return;
            opt.hidden = term !== '' && !opt.text.toLowerCase().includes(term);
        });
    }
</script>
@endpush
@endsection
