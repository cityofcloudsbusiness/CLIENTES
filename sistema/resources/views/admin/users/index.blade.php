@extends('layouts.portal')

@section('title', 'Professores, Pais & Equipe')
@section('page_title', 'Professores, Pais/Responsáveis & Administradores')
@section('page_subtitle', 'Cadastre professores, contas de acompanhamento para pais/responsáveis e outros administradores.')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Create User Form -->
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

                <div id="guardian-students-box" class="hidden pt-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Vincular Filhos / Alunos</label>
                    <div class="max-h-36 overflow-y-auto rounded-xl border border-slate-200 p-2.5 space-y-1.5 bg-slate-50">
                        @foreach($allStudents as $st)
                            <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                <input type="checkbox" name="student_ids[]" value="{{ $st->id }}" class="rounded border-slate-300">
                                <span>{{ $st->name }}</span>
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

    <!-- Users List -->
    <div class="lg:col-span-8">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-extrabold text-brand-navy">Usuários do Sistema ({{ $users->count() }})</h2>
                <div class="flex flex-wrap gap-1.5 text-xs font-bold">
                    @foreach(['all' => 'Todos', 'teacher' => 'Professores', 'guardian' => 'Pais', 'student' => 'Alunos', 'admin' => 'Admins'] as $k => $lbl)
                        <a href="{{ route('admin.users.index', ['role' => $k]) }}" class="px-3 py-1.5 rounded-lg {{ $roleFilter === $k ? 'bg-brand-navy text-brand-gold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">{{ $lbl }}</a>
                    @endforeach
                </div>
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
                                @if($u->isGuardian() && $u->students->isNotEmpty())
                                    <p class="text-[11px] text-rose-600 font-semibold">Acompanha: {{ $u->students->pluck('name')->join(', ') }}</p>
                                @endif
                            </div>
                        </div>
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
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
    function toggleGuardianStudents(role) {
        document.getElementById('guardian-students-box').classList.toggle('hidden', role !== 'guardian');
    }
</script>
@endsection
