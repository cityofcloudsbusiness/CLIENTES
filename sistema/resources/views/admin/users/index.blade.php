@extends('layouts.portal')

@section('title', 'Professores, Pais & Equipe')
@section('page_title', 'Professores, Pais/Responsáveis & Administradores')
@section('page_subtitle', 'Cadastre equipe e associe alunos aos pais com busca instantânea (preparado para 600+ alunos).')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Create User Form (with instant student search for Guardians!) -->
    <div class="lg:col-span-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs sticky top-24">
            <h2 class="text-base font-extrabold text-brand-navy mb-4">+ Novo Acesso</h2>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Perfil de Acesso *</label>
                    <select name="role" id="user-role-select" onchange="toggleGuardianStudents(this.value)" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                        <option value="teacher">Professor</option>
                        <option value="guardian">Pai / Mãe / Responsável</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nome Completo *</label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">E-mail de Login *</label>
                    <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Senha *</label>
                        <input type="text" name="password" required value="escola123" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Telefone</label>
                        <input type="text" name="phone" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <!-- Searchable Student Picker for New Guardian -->
                <div id="guardian-students-box" class="hidden pt-2 space-y-2">
                    <label class="block text-xs font-bold text-slate-700">Vincular Filhos / Alunos (Busca Rápida)</label>
                    <input type="text" id="create-student-search" oninput="filterCheckboxList('create-student-search', 'create-students-list')" placeholder="🔍 Pesquisar aluno por nome, e-mail ou CPF..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                    <div id="create-students-list" class="max-h-48 overflow-y-auto rounded-xl border border-slate-200 p-2.5 space-y-1.5 bg-slate-50">
                        @foreach($allStudents as $st)
                            <label data-search="{{ strtolower($st->name.' '.$st->email.' '.$st->cpf.' '.$st->phone) }}" class="search-item flex items-center gap-2 text-xs text-slate-700 cursor-pointer py-0.5">
                                <input type="checkbox" name="student_ids[]" value="{{ $st->id }}" class="rounded border-slate-300">
                                <span class="truncate"><strong>{{ $st->name }}</strong> <span class="text-slate-400">({{ $st->email }})</span></span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-sm cursor-pointer">
                    + Cadastrar Usuário
                </button>
            </form>
        </div>
    </div>

    <!-- Users List + Search + Quick Edit Linked Students for Guardians -->
    <div class="lg:col-span-8">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-extrabold text-brand-navy">Usuários do Sistema ({{ $users->count() }})</h2>
                    <div class="flex flex-wrap gap-1.5 text-xs font-bold">
                        @foreach(['all' => 'Todos', 'teacher' => 'Professores', 'guardian' => 'Pais', 'student' => 'Alunos', 'admin' => 'Admins'] as $k => $lbl)
                            <a href="{{ route('admin.users.index', ['role' => $k, 'q' => $search]) }}" class="px-3 py-1.5 rounded-lg {{ $roleFilter === $k ? 'bg-brand-navy text-brand-gold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">{{ $lbl }}</a>
                        @endforeach
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                    <input type="hidden" name="role" value="{{ $roleFilter }}">
                    <input type="text" name="q" value="{{ $search }}" placeholder="🔍 Pesquisar usuário por nome, e-mail, CPF ou telefone..." class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-xs">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy text-white text-xs font-bold cursor-pointer">Buscar</button>
                </form>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-slate-100 text-brand-navy font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $u->initials() }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="font-bold text-sm text-brand-navy truncate">{{ $u->name }}</p>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-slate-100 text-slate-600">{{ $u->roleLabel() }}</span>
                                    @if(!$u->is_active)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">Inativo</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500 truncate">{{ $u->email }} @if($u->phone) • {{ $u->phone }} @endif</p>
                                @if($u->isGuardian())
                                    <p class="text-[11px] text-rose-600 font-semibold">
                                        Acompanha: {{ $u->students->isNotEmpty() ? $u->students->pluck('name')->join(', ') : 'Nenhum aluno vinculado' }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if($u->isGuardian())
                                @php
                                    $linkPayload = [
                                        'id' => $u->id,
                                        'name' => $u->name,
                                        'action' => route('admin.guardians.students.update', $u),
                                        'linked' => $u->students->pluck('id')->all(),
                                    ];
                                @endphp
                                <button type="button"
                                        onclick='openLinkStudentsModal(@json($linkPayload))'
                                        class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-xs font-extrabold hover:bg-amber-100 cursor-pointer">
                                    🔍 Vincular Alunos
                                </button>
                            @endif
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">
                                        {{ $u->is_active ? 'Desativar' : 'Reativar' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- SEARCHABLE MODAL: ASSOCIATE STUDENTS TO GUARDIAN (BUILT FOR 600+ STUDENTS!) -->
<div id="link-students-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-brand-navy/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 bg-brand-navy text-white flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase text-[#FFC727]">Associação Pai ↔ Aluno</p>
                <h3 id="link-modal-title" class="text-base font-extrabold"></h3>
            </div>
            <button type="button" onclick="closeLinkStudentsModal()" class="p-1.5 rounded-lg bg-white/10 text-white cursor-pointer">✕</button>
        </div>
        <form id="link-modal-form" method="POST" action="" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pesquisar Aluno (nome, e-mail, CPF ou telefone)</label>
                <input type="text" id="modal-student-search" oninput="filterCheckboxList('modal-student-search', 'modal-students-list')" placeholder="🔍 Digite para filtrar instantaneamente entre todos os alunos..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                <p id="modal-selected-counter" class="text-[11px] font-bold text-brand-teal mt-1.5"></p>
            </div>
            <div id="modal-students-list" class="max-h-72 overflow-y-auto rounded-xl border border-slate-200 p-3 space-y-2 bg-slate-50">
                @foreach($allStudents as $st)
                    <label data-search="{{ strtolower($st->name.' '.$st->email.' '.$st->cpf.' '.$st->phone) }}" class="search-item flex items-center gap-2.5 text-xs text-slate-700 cursor-pointer py-1 px-2 rounded-lg hover:bg-white">
                        <input type="checkbox" name="student_ids[]" value="{{ $st->id }}" onchange="updateSelectedCounter()" class="modal-st-checkbox rounded border-slate-300">
                        <span class="min-w-0">
                            <strong class="text-brand-navy">{{ $st->name }}</strong>
                            <span class="block text-[11px] text-slate-400">{{ $st->email }} {{ $st->cpf ? '• CPF: '.$st->cpf : '' }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeLinkStudentsModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Cancelar</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-xs cursor-pointer">Salvar Vínculos</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function toggleGuardianStudents(role) {
        document.getElementById('guardian-students-box').classList.toggle('hidden', role !== 'guardian');
    }

    function filterCheckboxList(inputId, listId) {
        const q = document.getElementById(inputId).value.toLowerCase().trim();
        document.querySelectorAll('#' + listId + ' .search-item').forEach(el => {
            const checked = el.querySelector('input')?.checked;
            const match = q === '' || el.dataset.search.includes(q);
            el.classList.toggle('hidden', !match && !checked);
        });
    }

    function updateSelectedCounter() {
        const count = document.querySelectorAll('.modal-st-checkbox:checked').length;
        document.getElementById('modal-selected-counter').textContent = count + ' aluno(s) selecionado(s) (selecionados sempre permanecem visíveis no topo do filtro)';
    }

    function openLinkStudentsModal(data) {
        const modal = document.getElementById('link-students-modal');
        document.getElementById('link-modal-title').textContent = 'Responsável: ' + data.name;
        document.getElementById('link-modal-form').action = data.action;
        document.getElementById('modal-student-search').value = '';

        document.querySelectorAll('.modal-st-checkbox').forEach(cb => {
            cb.checked = data.linked.includes(Number(cb.value));
        });
        filterCheckboxList('modal-student-search', 'modal-students-list');
        updateSelectedCounter();

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => document.getElementById('modal-student-search').focus(), 100);
    }

    function closeLinkStudentsModal() {
        const modal = document.getElementById('link-students-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
