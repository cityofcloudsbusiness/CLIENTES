@extends('layouts.portal')

@section('title', 'Feriados & Calendário Escolar')
@section('page_title', 'Feriados Nacionais & Recessos')
@section('page_subtitle', 'Gerencie todas as datas festivas e recessos. O gerador de cronogramas pula automaticamente os feriados ativos.')

@section('header_actions')
    <form method="POST" action="{{ route('admin.holidays.recalculate') }}" onsubmit="return confirm('Recalcular as datas das próximas aulas de todos os alunos ativos para respeitar os feriados atuais?')">
        @csrf
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#00BFA6] hover:bg-[#009B86] text-white text-xs sm:text-sm font-bold shadow-xs cursor-pointer transition">
            ↻ Recalcular Cronogramas Ativos
        </button>
    </form>
@endsection

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Left Forms -->
    <div class="lg:col-span-4 space-y-6">
        <!-- Add Custom Holiday / Recess -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-brand-navy mb-3">+ Adicionar Feriado ou Recesso</h2>
            <form method="POST" action="{{ route('admin.holidays.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nome da Data / Recesso *</label>
                    <input type="text" name="name" required placeholder="Ex: Aniversário da Cidade / Recesso de Julho" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Data Início *</label>
                        <input type="date" name="start_date" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Data Fim (opcional)</label>
                        <input type="date" name="end_date" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Categoria *</label>
                    <select name="type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="national">Feriado Nacional</option>
                        <option value="state">Feriado Estadual</option>
                        <option value="municipal">Feriado Municipal</option>
                        <option value="school_recess">Recesso / Parada Escolar</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Observações</label>
                    <input type="text" name="notes" placeholder="Opcional" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="is_recurring_annual" value="1" class="rounded border-slate-300">
                    <span>Repetir todos os anos na mesma data</span>
                </label>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-sm cursor-pointer">
                    + Salvar no Calendário
                </button>
            </form>
        </div>

        <!-- Auto-Seed National Holidays for any Year -->
        <div class="bg-brand-navy text-white rounded-2xl p-6 shadow-xs">
            <h2 class="text-sm font-extrabold text-[#FFC727] mb-1">Carregar Feriados Nacionais do Brasil</h2>
            <p class="text-xs text-slate-300 mb-4">Gera automaticamente todos os feriados nacionais (incluindo Carnaval, Sexta-feira Santa e Corpus Christi) para qualquer ano.</p>
            <form method="POST" action="{{ route('admin.holidays.seed-year') }}" class="flex gap-2">
                @csrf
                <input type="number" name="seed_year" value="{{ now()->year + 1 }}" min="2024" max="2035" required class="flex-1 rounded-xl bg-white/10 border border-white/20 px-3 py-2 text-sm text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#FFC727] text-brand-navy font-extrabold text-xs cursor-pointer hover:bg-[#F2B705]">
                    Gerar Ano
                </button>
            </form>
        </div>
    </div>

    <!-- Holidays Table -->
    <div class="lg:col-span-8">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-extrabold text-brand-navy">Calendário de {{ $year }}</h2>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($availableYears as $yr)
                        <a href="{{ route('admin.holidays.index', ['year' => $yr]) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $year === $yr ? 'bg-brand-navy text-brand-gold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $yr }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($holidays as $holiday)
                    <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ !$holiday->is_active ? 'opacity-50 bg-slate-50' : '' }}">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-lg bg-amber-100 text-amber-900 font-extrabold text-xs">
                                    {{ $holiday->start_date->format('d/m/Y') }}
                                    @if(!$holiday->start_date->equalTo($holiday->end_date))
                                        → {{ $holiday->end_date->format('d/m/Y') }}
                                    @endif
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">{{ $holiday->typeLabel() }}</span>
                                @if(!$holiday->is_active)
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[11px] font-bold">Desativado (Haverá Aula)</span>
                                @endif
                            </div>
                            <p class="font-bold text-brand-navy mt-1">{{ $holiday->name }}</p>
                            @if($holiday->notes)
                                <p class="text-xs text-slate-500">{{ $holiday->notes }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <form method="POST" action="{{ route('admin.holidays.toggle', $holiday) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition cursor-pointer {{ $holiday->is_active ? 'border-slate-200 text-slate-600 hover:bg-slate-100' : 'border-emerald-300 bg-emerald-50 text-emerald-800' }}">
                                    {{ $holiday->is_active ? 'Desativar' : 'Reativar' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.holidays.destroy', $holiday) }}" onsubmit="return confirm('Remover esta data do calendário?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-bold hover:bg-rose-100 cursor-pointer">Excluir</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">Nenhum feriado cadastrado para {{ $year }}. Use o botão "Gerar Ano" ao lado!</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
