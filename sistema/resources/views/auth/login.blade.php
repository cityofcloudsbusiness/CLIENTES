@extends('layouts.public')

@section('meta_title', 'Entrar no Portal — Flow Up • CNI')

@section('content')
<div class="min-h-screen bg-[#FFC727] flex items-center justify-center p-4 sm:p-8">
    <div class="max-w-5xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden grid lg:grid-cols-12">
        <!-- Left Brand Panel -->
        <div class="lg:col-span-5 bg-brand-navy text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
            <div>
                <a href="{{ route('home') }}" class="inline-block bg-white rounded-2xl px-4 py-2.5 shadow-md">
                    <img src="{{ asset('images/logo-cni.png') }}" alt="CNI Centro de Formação Profissional" class="h-10 w-auto">
                </a>

                <div class="mt-8 flex items-center gap-1" aria-hidden="true">
                    <svg class="w-4 h-4 text-[#00BFA6]" viewBox="0 0 20 20" fill="currentColor"><polygon points="16,2 4,10 16,18"/></svg>
                    <svg class="w-4 h-4 text-[#FFC727]" viewBox="0 0 20 20" fill="currentColor"><polygon points="16,2 4,10 16,18"/></svg>
                    <svg class="w-4 h-4 text-[#FF4D6D]" viewBox="0 0 20 20" fill="currentColor"><polygon points="16,2 4,10 16,18"/></svg>
                </div>

                <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold leading-tight">
                    Portal Integrado <span class="text-[#FFC727]">Flow Up • CNI</span>
                </h1>
                <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                    Acesse com seu e-mail e senha. O sistema identifica automaticamente se você é Administrador, Professor, Aluno ou Pai/Responsável.
                </p>
            </div>

            <div class="mt-8 pt-6 border-t border-white/10">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#FFC727] mb-3">Acesso Rápido de Demonstração (1 clique)</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button type="button" onclick="fillDemo('admin@flowupcni.com.br', 'admin123')" class="text-left px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition cursor-pointer">
                        <span class="block font-bold text-white">Administrador</span>
                        <span class="text-[11px] text-slate-300">Gestão completa</span>
                    </button>
                    <button type="button" onclick="fillDemo('victor.breno@flowupcni.com.br', 'prof123')" class="text-left px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition cursor-pointer">
                        <span class="block font-bold text-[#00BFA6]">Prof. Victor Breno</span>
                        <span class="text-[11px] text-slate-300">Chamada 3 cliques & Diário</span>
                    </button>
                    <button type="button" onclick="fillDemo('lucas.aluno@flowupcni.com.br', 'aluno123')" class="text-left px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition cursor-pointer">
                        <span class="block font-bold text-[#FFC727]">Aluno</span>
                        <span class="text-[11px] text-slate-300">Cronograma & Apostilas</span>
                    </button>
                    <button type="button" onclick="fillDemo('roberto.pai@flowupcni.com.br', 'pais123')" class="text-left px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition cursor-pointer">
                        <span class="block font-bold text-[#FF4D6D]">Pai / Responsável</span>
                        <span class="text-[11px] text-slate-300">Acompanhamento</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-extrabold text-brand-navy">Bem-vindo de volta</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        @switch($portal)
                            @case('admin') Acesso à Área Administrativa @break
                            @case('teacher') Acesso à Área dos Professores @break
                            @case('student') Acesso ao Portal do Aluno @break
                            @case('guardian') Acesso ao Portal dos Pais e Responsáveis @break
                            @default Informe suas credenciais para continuar
                        @endswitch
                    </p>
                </div>
                <a href="{{ route('home') }}" class="text-xs font-bold text-slate-400 hover:text-brand-navy">← Voltar ao site</a>
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-bold text-brand-navy mb-1.5">E-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="seuemail@flowupcni.com.br"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/40 outline-none transition">
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-brand-navy mb-1.5">Senha</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/40 outline-none transition">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-navy focus:ring-brand-gold">
                        <span>Manter conectado</span>
                    </label>
                    <span class="text-xs text-slate-400">Esqueceu? Solicite à secretaria</span>
                </div>

                <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-[#FFC727] hover:bg-[#F2B705] text-brand-navy font-extrabold text-sm shadow-lg shadow-amber-300/50 transition cursor-pointer">
                    Entrar no Portal →
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
