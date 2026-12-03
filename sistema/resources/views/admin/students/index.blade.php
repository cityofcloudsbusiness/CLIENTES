@extends('layouts.portal')

@section('title', 'Alunos & Matrículas')
@section('page_title', 'Alunos & Matrículas')
@section('page_subtitle', 'Cadastre o aluno, vincule o pai/responsável, escolha o curso e a data de início — todo o cronograma cai automaticamente.')

@section('content')
<!-- Enrollment Creation Card -->
<div class="bg-white rounded-2xl border-2 border-[#FFC727]/60 p-6 shadow-xs mb-8">
    <div class="flex items-center justify-between mb-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[11px] font-extrabold uppercase tracking-wider">Geração Automática de Cronograma</span>
            <h2 class="text-lg font-extrabold text-brand-navy mt-1">Cadastrar Novo Aluno + Matrícula</h2>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.students.store') }}" class="space-y-6">
        @csrf

        <!-- Step 1: Student info -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Nome Completo do Aluno *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ex: Maria Clara Oliveira" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">E-mail de Acesso do Aluno *</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="maria.aluno@email.com" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Senha Inicial (padrão: aluno123)</label>
                <input type="text" name="password" value="{{ old('password') }}" placeholder="aluno123" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp / Telefone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="(34) 99999-0000" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">CPF</label>
                <input type="text" name="cpf" value="{{ old('cpf') }}" placeholder="000.000.000-00" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Data de Nascimento</label>
                <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Observações</label>
                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Opcional" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <!-- Step 2: Course & Auto-Schedule -->
        <div class="pt-5 border-t border-slate-100">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-brand-teal mb-3">2. Curso, Turma e Data de Início (Calcula Cronograma + Feriados Automaticamente)</h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Curso Escolhido *</label>
                    <select name="course_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }} ({{ $course->duration_label }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Turma (Opcional)</label>
                    <select name="class_group_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                        <option value="">Sem turma fixa / usar dia abaixo</option>
                        @foreach($classGroups as $cg)
                            <option value="{{ $cg->id }}">{{ $cg->name }} ({{ $cg->course->name }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Data de Início *</label>
                    <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Começar da Aula #</label>
                    <input type="number" name="start_sequence" value="{{ old('start_sequence', 1) }}" min="1" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                </div>
            </div>
        </div>

        <!-- Step 3: Parent / Guardian Account -->
        <div class="pt-5 border-t border-slate-100">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#FF4D6D] mb-3">3. Acesso para Pai / Mãe / Responsável</h3>
            <div class="flex flex-wrap gap-4 mb-3 text-xs font-bold text-slate-700">
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                    <input type="radio" name="guardian_mode" value="none" checked onchange="toggleGuardianMode(this.value)"> Vincular depois
                </label>
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                    <input type="radio" name="guardian_mode" value="existing" onchange="toggleGuardianMode(this.value)"> Vincular responsável já cadastrado
                </label>
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                    <input type="radio" name="guardian_mode" value="new" onchange="toggleGuardianMode(this.value)"> Criar acesso para novo responsável agora
                </label>
            </div>

            <div id="guardian-existing-box" class="hidden grid sm:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pesquisar e Selecionar Responsável</label>
                    <input type="text" id="search-existing-guardian" oninput="filterGuardianSelect(this.value)" placeholder="Buscar pai/mãe por nome ou e-mail..." class="w-full rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs mb-1.5">
                    <select id="existing-guardian-select" name="existing_guardian_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">Escolha...</option>
                        @foreach($guardians as $g)
                            <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Parentesco</label>
                    <input type="text" name="guardian_relationship" value="Responsável" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
            </div>

            <div id="guardian-new-box" class="hidden grid sm:grid-cols-2 lg:grid-cols-4 gap-4 bg-rose-50/40 border border-rose-100 p-4 rounded-xl">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nome do Pai / Mãe</label>
                    <input type="text" name="guardian_name" placeholder="Ex: Carlos Oliveira" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">E-mail de Acesso (Portal Pais)</label>
                    <input type="email" name="guardian_email" placeholder="carlos.pai@email.com" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Telefone</label>
                    <input type="text" name="guardian_phone" placeholder="(34) 99999-1111" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Senha Inicial (padrão: pais123)</label>
                    <input type="text" name="guardian_password" placeholder="pais123" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-sm shadow-sm cursor-pointer transition">
                ✓ Cadastrar Aluno e Gerar Cronograma Automático
            </button>
        </div>
    </form>
</div>

<!-- Filter & Students Table -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="font-extrabold text-brand-navy">Alunos Cadastrados ({{ $students->total() }})</h2>
        <form method="GET" action="{{ route('admin.students.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Buscar nome, e-mail ou CPF..." class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs sm:text-sm">
            <select name="course_id" class="rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm bg-white">
                <option value="">Todos os cursos</option>
                @foreach($courses as $c)
                    <option value="{{ $c->id }}" @selected($courseFilter == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy text-white text-xs font-bold cursor-pointer">Filtrar</button>
        </form>
    </div>

    <div class="divide-y divide-slate-100">
        @forelse($students as $student)
            <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-slate-50/70">
                <div class="flex items-start gap-3.5 min-w-0">
                    <div class="w-11 h-11 rounded-2xl bg-brand-navy text-brand-gold font-extrabold text-sm flex items-center justify-center shrink-0">
                        {{ $student->initials() }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-extrabold text-brand-navy">{{ $student->name }}</p>
                        <p class="text-xs text-slate-500">{{ $student->email }} @if($student->phone) • {{ $student->phone }} @endif</p>
                        @if($student->guardians->isNotEmpty())
                            <p class="text-xs text-rose-600 font-semibold mt-1">
                                Responsável: {{ $student->guardians->pluck('name')->join(', ') }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach($student->enrollments as $enr)
                        @php $st = $enr->attendanceStats(); @endphp
                        <a href="{{ route('admin.enrollments.show', $enr) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-brand-gold/30 text-xs transition flex items-center gap-2">
                            <span class="font-bold text-brand-navy">{{ $enr->course->name }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold">{{ $st['attendance_rate'] }}%</span>
                            <span class="text-slate-500">Cronograma →</span>
                        </a>
                    @endforeach
                    <a href="{{ route('admin.students.edit', $student) }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100">
                        Editar
                    </a>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-sm text-slate-400">Nenhum aluno encontrado.</div>
        @endforelse
    </div>

    @if($students->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $students->links() }}</div>
    @endif
</div>

<script>
    function toggleGuardianMode(mode) {
        document.getElementById('guardian-existing-box').classList.toggle('hidden', mode !== 'existing');
        document.getElementById('guardian-new-box').classList.toggle('hidden', mode !== 'new');
    }

    function filterGuardianSelect(term) {
        const q = term.toLowerCase().trim();
        const select = document.getElementById('existing-guardian-select');
        Array.from(select.options).forEach((opt, idx) => {
            if (idx === 0) return;
            opt.hidden = q !== '' && !opt.text.toLowerCase().includes(q);
        });
    }
</script>
@endsection
