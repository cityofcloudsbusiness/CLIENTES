@extends('layouts.portal')

@section('title', 'Editar Aluno — '.$student->name)
@section('page_title', $student->name)
@section('page_subtitle', 'Atualize dados pessoais, responsáveis vinculados ou adicione uma nova matrícula.')

@section('header_actions')
    <a href="{{ route('admin.students.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">← Lista de Alunos</a>
@endsection

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Edit Student Profile -->
    <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
        <h2 class="text-base font-extrabold text-brand-navy mb-4">Dados Cadastrais & Pais Vinculados</h2>
        <form method="POST" action="{{ route('admin.students.update', $student) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="guardian_ids_submitted" value="1">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nome Completo *</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nova Senha (deixe vazio p/ manter)</label>
                    <input type="text" name="password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>
            <div class="grid sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Telefone</label>
                    <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">CPF</label>
                    <input type="text" name="cpf" value="{{ old('cpf', $student->cpf) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nascimento</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date?->toDateString()) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pais / Responsáveis com Acesso ao Acompanhamento</label>
                @php $linkedIds = $student->guardians->pluck('id')->all(); @endphp
                <input type="text" oninput="filterEditGuardians(this.value)" placeholder="🔍 Pesquisar pai/mãe por nome, e-mail ou telefone..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs mb-2 bg-white">
                <div id="edit-guardians-list" class="max-h-48 overflow-y-auto rounded-xl border border-slate-200 p-3 space-y-2 bg-slate-50">
                    @forelse($guardians as $g)
                        <label data-search="{{ strtolower($g->name.' '.$g->email.' '.$g->phone.' '.$g->cpf) }}" class="guardian-item flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                            <input type="checkbox" name="guardian_ids[]" value="{{ $g->id }}" @checked(in_array($g->id, $linkedIds)) class="rounded border-slate-300">
                            <span><strong>{{ $g->name }}</strong> ({{ $g->email }}){{ $g->phone ? ' • '.$g->phone : '' }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400">Nenhum responsável cadastrado em "Professores & Pais".</p>
                    @endforelse
                </div>
            </div>
            <script>
                function filterEditGuardians(term) {
                    const q = term.toLowerCase().trim();
                    document.querySelectorAll('#edit-guardians-list .guardian-item').forEach(el => {
                        const checked = el.querySelector('input')?.checked;
                        const match = q === '' || el.dataset.search.includes(q);
                        el.classList.toggle('hidden', !match && !checked);
                    });
                }
            </script>

            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked($student->is_active)> Acesso ativo no portal
            </label>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-navy text-white text-sm font-bold hover:bg-brand-navy-light cursor-pointer">
                Salvar Alterações
            </button>
        </form>
    </div>

    <!-- Enrollments + Add New Enrollment -->
    <div class="lg:col-span-6 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-brand-navy mb-3">Matrículas Atuais</h2>
            <div class="space-y-3">
                @foreach($student->enrollments as $enr)
                    <a href="{{ route('admin.enrollments.show', $enr) }}" class="block p-4 rounded-xl border border-slate-200 hover:border-brand-gold transition">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-brand-navy">{{ $enr->course->name }}</p>
                            <span class="text-xs font-bold text-brand-teal">Gerenciar Cronograma →</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Turma: {{ $enr->classGroup?->name ?: 'Individual' }} • Início: {{ $enr->start_date->format('d/m/Y') }}
                            @if($enr->expected_end_date) • Término: {{ $enr->expected_end_date->format('d/m/Y') }} @endif
                        </p>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-amber-200 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-brand-navy mb-3">+ Matricular em Outro Curso</h2>
            <form method="POST" action="{{ route('admin.students.enroll', $student) }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Curso *</label>
                    <select name="course_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->duration_label }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Turma</label>
                    <select name="class_group_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">Usar dia da data de início</option>
                        @foreach($classGroups as $cg)
                            <option value="{{ $cg->id }}">{{ $cg->name }} ({{ $cg->course->name }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Data de Início *</label>
                        <input type="date" name="start_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Iniciar na Aula #</label>
                        <input type="number" name="start_sequence" value="1" min="1" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy text-xs font-extrabold cursor-pointer">
                    + Matricular e Gerar Cronograma
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
