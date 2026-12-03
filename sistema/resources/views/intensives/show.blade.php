@extends('layouts.portal')

@section('title', 'Ficha Intensivo — '.$intensive->student->name)
@section('page_title', $intensive->title)
@section('page_subtitle', 'Aluno: '.$intensive->student->name.' • Prof. '.($intensive->teacher?->name ?: 'A definir').' • Início '.$intensive->start_date->format('d/m/Y'))

@section('header_actions')
    <a href="{{ route('intensives.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">← Intensivos</a>
    <a href="{{ route('reports.intensive-pdf', $intensive) }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-xs">
        📄 Exportar Ficha em PDF
    </a>
@endsection

@section('content')
<!-- KPIs -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80">
        <p class="text-[11px] font-bold uppercase text-slate-400">Carga Cumprida</p>
        <p class="text-2xl font-extrabold text-brand-navy mt-1">{{ $metrics['formatted_time'] }}</p>
        <p class="text-xs text-slate-500">de {{ number_format((float)$intensive->planned_hours, 1, ',', '.') }}h previstas ({{ $metrics['progress_percent'] }}%)</p>
    </div>
    <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-200">
        <p class="text-[11px] font-bold uppercase text-emerald-700">Presenças</p>
        <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $metrics['present_count'] }}</p>
        <p class="text-xs text-emerald-700/80">{{ $metrics['makeup_completed_count'] }} reposição(ões) feita(s)</p>
    </div>
    <div class="bg-rose-50 rounded-2xl p-4 border border-rose-200">
        <p class="text-[11px] font-bold uppercase text-rose-700">Faltas / Reposições</p>
        <p class="text-2xl font-extrabold text-rose-700 mt-1">{{ $metrics['absent_count'] }}</p>
        <p class="text-xs text-rose-700/80">{{ $metrics['makeup_scheduled_count'] }} agendada(s)</p>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80">
        <p class="text-[11px] font-bold uppercase text-slate-400">Situação da Ficha</p>
        <p class="mt-1.5"><span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $intensive->statusBadgeClasses() }}">{{ $intensive->statusLabel() }}</span></p>
        @if($intensive->final_grade !== null)
            <p class="text-xs font-bold text-emerald-700 mt-1">Nota Final: {{ number_format((float)$intensive->final_grade, 1, ',', '.') }}</p>
        @endif
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <!-- Left Forms: Log Variable-Time Session + Conclusion Details -->
    <div class="lg:col-span-5 space-y-6">
        <div class="bg-white rounded-2xl border-2 border-[#00BFA6]/60 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-brand-navy mb-1">+ Registrar Encontro do Intensivo</h2>
            <p class="text-xs text-slate-500 mb-4">O tempo gasto é livre conforme a disponibilidade do aluno (ex: 60, 90, 120, 150 ou 180 minutos).</p>

            <form method="POST" action="{{ route('intensives.sessions.store', $intensive) }}" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Data *</label>
                        <input type="date" name="session_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Hora Início</label>
                        <input type="time" name="start_time" value="14:00" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Tempo (min) *</label>
                        <input type="number" name="duration_minutes" value="120" min="15" max="600" step="15" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Situação *</label>
                    <select name="attendance_status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold bg-white">
                        <option value="present">✓ Presente (conta na carga horária)</option>
                        <option value="absent">✕ Faltou</option>
                        <option value="makeup_scheduled">◷ Reposição Agendada</option>
                        <option value="makeup_completed">✓ Reposição Concluída (conta na carga horária)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Conteúdo Trabalhado neste Encontro *</label>
                    <textarea name="content_taught" rows="3" required placeholder="Descreva os módulos, práticas e exercícios feitos hoje..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Data Reposição (se falta)</label>
                        <input type="date" name="makeup_date" class="w-full rounded-xl border border-slate-300 px-2.5 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Hora Reposição</label>
                        <input type="time" name="makeup_time" class="w-full rounded-xl border border-slate-300 px-2.5 py-1.5 text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Observações / Notas de Reposição</label>
                    <input type="text" name="observations" placeholder="Opcional" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#00BFA6] hover:bg-[#009B86] text-white font-extrabold text-xs cursor-pointer">
                    ✓ Salvar Encontro na Ficha
                </button>
            </form>
        </div>

        <!-- Conclusion & Finalization Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-brand-navy mb-3">Detalhamento & Conclusão da Ficha do Intensivo</h2>
            <form method="POST" action="{{ route('intensives.conclusion.update', $intensive) }}" class="space-y-3.5">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold bg-white">
                            <option value="active" @selected($intensive->status === 'active')>Em Andamento</option>
                            <option value="completed" @selected($intensive->status === 'completed')>Concluído</option>
                            <option value="paused" @selected($intensive->status === 'paused')>Pausado</option>
                            <option value="cancelled" @selected($intensive->status === 'cancelled')>Cancelado</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nota Final (0 a 10)</label>
                        <input type="number" name="final_grade" value="{{ old('final_grade', $intensive->final_grade) }}" step="0.1" min="0" max="10" placeholder="Ex: 9.5" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Horas Previstas</label>
                        <input type="number" name="planned_hours" value="{{ old('planned_hours', $intensive->planned_hours) }}" step="0.5" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Professor</label>
                        <select name="teacher_id" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs bg-white">
                            <option value="">Sem professor</option>
                            @foreach($teachers as $t)
                                <option value="{{ $t->id }}" @selected($intensive->teacher_id === $t->id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ementa / Escopo</label>
                    <textarea name="syllabus_notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">{{ old('syllabus_notes', $intensive->syllabus_notes) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Parecer / Detalhamentos para Conclusão da Ficha</label>
                    <textarea name="conclusion_notes" rows="3" placeholder="Descreva o aproveitamento final, competências concluídas e recomendações para emissão do certificado..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">{{ old('conclusion_notes', $intensive->conclusion_notes) }}</textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-xs cursor-pointer">
                    Salvar Conclusão da Ficha
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Timeline of Sessions -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-brand-navy">Histórico de Encontros ({{ $intensive->sessions->count() }})</h2>
                <p class="text-xs text-slate-500">Cada encontro registra exatamente o tempo real cumprido e o conteúdo dado.</p>
            </div>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($intensive->sessions as $idx => $s)
                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3 hover:bg-slate-50/70">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-lg bg-brand-navy text-[#FFC727] text-xs font-extrabold">
                                Encontro #{{ $idx + 1 }} • {{ $s->session_date->format('d/m/Y') }} {{ $s->start_time }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-lg bg-indigo-50 text-indigo-800 text-xs font-extrabold">
                                ⏱ {{ $s->formattedDuration() }} ({{ $s->duration_minutes }} min)
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $s->statusPillClasses() }}">
                                {{ $s->statusLabel() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-700 mt-1.5 leading-relaxed">{{ $s->content_taught }}</p>
                        @if($s->makeup_date)
                            <p class="text-[11px] text-amber-800 font-bold mt-1">Reposição: {{ $s->makeup_date->format('d/m/Y') }} {{ $s->makeup_time }} {{ $s->makeup_notes ? '— '.$s->makeup_notes : '' }}</p>
                        @endif
                        @if($s->observations)
                            <p class="text-[11px] text-slate-500 italic mt-0.5">"{{ $s->observations }}"</p>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('intensives.sessions.destroy', $s) }}" onsubmit="return confirm('Remover este encontro?')" class="shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Excluir</button>
                    </form>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-400">Nenhum encontro registrado nesta ficha ainda.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
