@extends('layouts.portal')

@section('title', 'Confirmação de Reposições')
@section('page_title', 'Confirmação & Gestão de Reposições')
@section('page_subtitle', 'Confirme solicitações de professores associando o docente responsável por ID, ou agende reposições diretamente pela direção.')

@section('content')
<!-- KPI Counters -->
<div class="grid grid-cols-3 gap-4 mb-6">
    <a href="{{ route('admin.makeups.index', ['status' => 'pending_approval']) }}" class="bg-amber-50 border border-amber-200 rounded-2xl p-4 hover:shadow-xs transition">
        <p class="text-[11px] font-extrabold uppercase text-amber-700">Aguardando Confirmação</p>
        <p class="text-3xl font-extrabold text-amber-800 mt-1">{{ $counts['pending'] }}</p>
    </a>
    <a href="{{ route('admin.makeups.index', ['status' => 'confirmed']) }}" class="bg-sky-50 border border-sky-200 rounded-2xl p-4 hover:shadow-xs transition">
        <p class="text-[11px] font-extrabold uppercase text-sky-700">Confirmadas (Na Agenda do Prof.)</p>
        <p class="text-3xl font-extrabold text-sky-800 mt-1">{{ $counts['confirmed'] }}</p>
    </a>
    <a href="{{ route('admin.makeups.index', ['status' => 'completed']) }}" class="bg-teal-50 border border-teal-200 rounded-2xl p-4 hover:shadow-xs transition">
        <p class="text-[11px] font-extrabold uppercase text-teal-700">Concluídas</p>
        <p class="text-3xl font-extrabold text-teal-800 mt-1">{{ $counts['completed'] }}</p>
    </a>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <!-- Left: Direct Scheduling by Administration -->
    <div class="lg:col-span-4">
        <div class="bg-white rounded-2xl border-2 border-[#00BFA6]/60 p-6 shadow-xs sticky top-24">
            <span class="px-2.5 py-0.5 rounded-full bg-teal-100 text-teal-900 text-[10px] font-extrabold uppercase">Agendamento Direto pela Direção</span>
            <h2 class="text-base font-extrabold text-brand-navy mt-1 mb-1">+ Marcar Reposição Diretamente</h2>
            <p class="text-xs text-slate-500 mb-4">Agende mesmo sem solicitação do professor. O docente associado receberá o aviso imediato no painel dele.</p>

            <form method="POST" action="{{ route('admin.makeups.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Filtrar Aluno / Matrícula *</label>
                    <input type="text" id="makeup-enr-filter" oninput="filterSelectOptions('makeup-enr-filter', 'makeup-enr-select')" placeholder="Digite o nome do aluno ou curso..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs mb-1.5">
                    <select id="makeup-enr-select" name="enrollment_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                        <option value="">Selecione o aluno / curso...</option>
                        @foreach($activeEnrollments as $enr)
                            <option value="{{ $enr->id }}">{{ $enr->student->name }} — {{ $enr->course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Conteúdo / Aula da Reposição *</label>
                    <input type="text" name="lesson_summary" required placeholder="Ex: Aula #05 — Fluxogramas e Teste de Mesa" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Professor Associado (quem vai ministrar) *</label>
                    <select name="assigned_teacher_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold bg-white">
                        <option value="">Escolha o professor...</option>
                        @foreach($teachers as $t)
                            <option value="{{ $t->id }}">{{ $t->name }} (ID #{{ $t->id }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Data *</label>
                        <input type="date" name="scheduled_date" value="{{ now()->addDays(2)->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Horário *</label>
                        <input type="time" name="scheduled_time" value="15:00" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Duração (min)</label>
                        <input type="number" name="duration_minutes" value="90" min="30" max="240" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sala / Lab</label>
                        <input type="text" name="room" placeholder="Lab Tech 01" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Orientações para o Professor</label>
                    <textarea name="admin_notes" rows="2" placeholder="Observações sobre o aluno ou material..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#00BFA6] hover:bg-[#009B86] text-white font-extrabold text-xs cursor-pointer transition">
                    ✓ Agendar & Notificar Professor
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Approval Queue & Scheduled List -->
    <div class="lg:col-span-8 space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-extrabold text-brand-navy text-sm">Fila de Reposições ({{ $requests->count() }})</h2>
            <div class="flex flex-wrap gap-1.5 text-xs font-bold">
                @foreach(['all' => 'Todas', 'pending_approval' => 'Pendentes', 'confirmed' => 'Confirmadas', 'completed' => 'Concluídas', 'rejected' => 'Recusadas'] as $stKey => $stLbl)
                    <a href="{{ route('admin.makeups.index', ['status' => $stKey]) }}"
                       class="px-3 py-1.5 rounded-lg {{ $statusFilter === $stKey ? 'bg-brand-navy text-[#FFC727]' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $stLbl }}
                    </a>
                @endforeach
            </div>
        </div>

        @forelse($requests as $mk)
            <div class="bg-white rounded-2xl border {{ $mk->status === 'pending_approval' ? 'border-amber-300 ring-2 ring-amber-200/60' : 'border-slate-200/80' }} p-5 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $mk->statusBadgeClasses() }}">{{ $mk->statusLabel() }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-brand-navy text-[#FFC727] text-[11px] font-extrabold">
                                {{ $mk->scheduled_date->format('d/m/Y') }} às {{ $mk->scheduled_time }} ({{ $mk->duration_minutes }} min)
                            </span>
                            @if($mk->room)
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[11px] font-bold">{{ $mk->room }}</span>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold text-brand-navy">
                            {{ $mk->student->name }}
                            <span class="text-xs font-semibold text-slate-400">• {{ $mk->enrollment->course->name }}</span>
                        </h3>
                        <p class="text-xs font-bold text-brand-teal mt-0.5">{{ $mk->lesson_summary }}</p>
                        @if($mk->request_notes)
                            <p class="text-xs text-slate-600 mt-1">Solicitação ({{ $mk->requester?->name ?: 'Sistema' }}): "{{ $mk->request_notes }}"</p>
                        @endif
                        @if($mk->admin_notes)
                            <p class="text-xs text-slate-500 mt-0.5">Direção: "{{ $mk->admin_notes }}"</p>
                        @endif
                    </div>

                    <div class="text-xs sm:text-right shrink-0 space-y-1">
                        @if($mk->assignedTeacher)
                            <p class="font-bold text-brand-navy">Prof. Associado: <span class="text-teal-700">{{ $mk->assignedTeacher->name }}</span></p>
                            @if($mk->status === 'confirmed')
                                @if($mk->teacher_acknowledged_at)
                                    <span class="inline-block px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">✓ Professor ciente ({{ $mk->teacher_acknowledged_at->format('d/m H:i') }})</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">⏳ Aguardando ciência do professor</span>
                                @endif
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Admin Confirmation Form for Pending Requests -->
                @if($mk->status === 'pending_approval')
                    <form method="POST" action="{{ route('admin.makeups.confirm', $mk) }}" class="pt-4 border-t border-slate-100 grid sm:grid-cols-12 gap-3 items-end">
                        @csrf
                        <div class="sm:col-span-4">
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Associar Professor *</label>
                            <select name="assigned_teacher_id" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs font-bold bg-white">
                                <option value="">Selecione o professor...</option>
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}" @selected($mk->assigned_teacher_id === $t->id)>{{ $t->name }} (ID #{{ $t->id }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Data</label>
                            <input type="date" name="scheduled_date" value="{{ $mk->scheduled_date->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Hora</label>
                            <input type="time" name="scheduled_time" value="{{ $mk->scheduled_time }}" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Sala</label>
                            <input type="text" name="room" value="{{ $mk->room }}" placeholder="Lab 01" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-7">
                            <input type="text" name="admin_notes" placeholder="Observação da direção ao confirmar (opcional)..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-5 flex gap-2 justify-end">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs cursor-pointer">
                                ✓ Confirmar Reposição
                            </button>
                            <button type="submit" formaction="{{ route('admin.makeups.reject', $mk) }}" onclick="return confirm('Recusar esta solicitação de reposição?')" class="px-3 py-2 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 font-bold text-xs cursor-pointer">
                                Recusar
                            </button>
                        </div>
                    </form>
                @elseif($mk->status === 'confirmed')
                    <div class="pt-3 border-t border-slate-100 flex justify-end">
                        <form method="POST" action="{{ route('teacher.makeups.complete', $mk) }}" class="flex items-center gap-2">
                            @csrf
                            <input type="text" name="completion_notes" placeholder="Resumo da reposição concluída..." class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs w-60">
                            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-extrabold cursor-pointer">
                                ✓ Marcar Concluída
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-400">
                Nenhuma solicitação ou agendamento de reposição neste filtro.
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    function filterSelectOptions(inputId, selectId) {
        const term = document.getElementById(inputId).value.toLowerCase().trim();
        const select = document.getElementById(selectId);
        Array.from(select.options).forEach((opt, idx) => {
            if (idx === 0) return;
            opt.hidden = term !== '' && !opt.text.toLowerCase().includes(term);
        });
    }
</script>
@endpush
@endsection
