<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    @php
        $schoolShort = \App\Models\Setting::getValue('school_short_name', 'Flow Up • CNI');
        $user = auth()->user();
    @endphp
    <title>@yield('title', 'Portal') — {{ $schoolShort }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-brand-navy antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Overlay -->
        <div id="sidebar-backdrop" onclick="togglePortalSidebar()" class="fixed inset-0 z-30 bg-brand-navy/50 backdrop-blur-xs hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="portal-sidebar" class="fixed inset-y-0 left-0 z-40 w-72 bg-white border-r border-slate-200/80 shadow-xl lg:shadow-none transform -translate-x-full lg:translate-x-0 transition-transform duration-200 flex flex-col">
            <!-- Brand Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group" title="Voltar para o site">
                    <img src="{{ asset('images/logo-cni.png') }}" alt="CNI Centro de Formação Profissional" class="h-10 w-auto object-contain">
                </a>
                <button type="button" onclick="togglePortalSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:bg-slate-100" aria-label="Fechar menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Role Pill -->
            <div class="px-6 pt-4 pb-2">
                @php
                    $roleBadge = match($user->role) {
                        'admin' => ['label' => 'Área Administrativa', 'bg' => 'bg-brand-navy text-white'],
                        'teacher' => ['label' => 'Área do Professor', 'bg' => 'bg-brand-teal text-white'],
                        'guardian' => ['label' => 'Portal dos Pais', 'bg' => 'bg-brand-coral text-white'],
                        default => ['label' => 'Portal do Aluno', 'bg' => 'bg-brand-gold text-brand-navy'],
                    };
                @endphp
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold tracking-wide {{ $roleBadge['bg'] }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-80"></span>
                    {{ $roleBadge['label'] }}
                </span>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-3 space-y-1 overflow-y-auto text-sm font-medium">
                @if($user->isAdmin())
                    <x-portal-nav-link route="admin.dashboard" label="Visão Geral" icon="home" />
                    <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Acadêmico</div>
                    <x-portal-nav-link route="admin.students.index" label="Alunos & Matrículas" icon="users" />
                    <x-portal-nav-link route="admin.classes.index" label="Turmas & Horários" icon="grid" />
                    <x-portal-nav-link route="admin.makeups.index" label="Confirmação Reposições" icon="check" />
                    <x-portal-nav-link route="intensives.index" label="Módulos Intensivos" icon="layers" />
                    <x-portal-nav-link route="admin.courses.index" label="Cursos & Apostilas" icon="book" />
                    <x-portal-nav-link route="admin.templates.index" label="Grades Modelo / Externo" icon="layers" />
                    <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Calendário & Sistema</div>
                    <x-portal-nav-link route="admin.holidays.index" label="Feriados & Recessos" icon="calendar" />
                    <x-portal-nav-link route="teacher.dashboard" label="Grade de Chamada" icon="check" />
                    <x-portal-nav-link route="admin.users.index" label="Professores & Pais" icon="shield" />
                    <x-portal-nav-link route="admin.backups.index" label="Backup Geral JSON" icon="layers" />
                    <x-portal-nav-link route="admin.settings" label="Configurações & SEO" icon="settings" />
                @elseif($user->isTeacher())
                    <x-portal-nav-link route="teacher.dashboard" label="Minhas Turmas & Reposições" icon="home" />
                    <x-portal-nav-link route="intensives.index" label="Módulos Intensivos" icon="layers" />
                    <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Chamadas Rápidas</div>
                    @foreach(\App\Models\ClassGroup::where('is_active', true)->orderBy('day_of_week')->get()->take(8) as $cg)
                        <a href="{{ route('teacher.grid', $cg) }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->url() === route('teacher.grid', $cg) ? 'bg-brand-gold/25 text-brand-navy font-bold' : 'text-slate-600 hover:bg-slate-100' }}">
                            <span class="w-2 h-2 rounded-full bg-brand-teal shrink-0"></span>
                            <span class="truncate">{{ $cg->name }}</span>
                        </a>
                    @endforeach
                @elseif($user->isStudent())
                    <x-portal-nav-link route="student.dashboard" label="Meu Painel & Cronograma" icon="home" />
                    <x-portal-nav-link route="student.handouts" label="Minhas Apostilas" icon="book" />
                @elseif($user->isGuardian())
                    <x-portal-nav-link route="guardian.dashboard" label="Acompanhamento dos Filhos" icon="home" />
                    @foreach($user->students as $child)
                        <a href="{{ route('guardian.child', $child) }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->url() === route('guardian.child', $child) ? 'bg-brand-coral/15 text-brand-navy font-bold' : 'text-slate-600 hover:bg-slate-100' }}">
                            <span class="w-6 h-6 rounded-full bg-brand-gold/40 text-brand-navy text-xs font-bold flex items-center justify-center shrink-0">{{ $child->initials() }}</span>
                            <span class="truncate">{{ $child->name }}</span>
                        </a>
                    @endforeach
                @endif
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-slate-100 bg-slate-50/70">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-brand-navy text-brand-gold font-bold flex items-center justify-center text-sm shrink-0">
                        {{ $user->initials() }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-brand-navy truncate">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="flex-1 text-center text-xs font-semibold py-2 px-3 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition">
                        Site Público
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full text-xs font-semibold py-2 px-3 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition cursor-pointer">
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 lg:pl-72 flex flex-col min-w-0">
            <!-- Top Header -->
            <header class="sticky top-0 z-20 bg-white/90 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="togglePortalSidebar()" class="lg:hidden p-2 rounded-xl bg-brand-gold/25 text-brand-navy hover:bg-brand-gold/40" aria-label="Abrir menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-lg sm:text-xl font-bold text-brand-navy truncate">@yield('page_title', 'Painel')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-xs sm:text-sm text-slate-500 truncate">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @yield('header_actions')
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 text-sm text-emerald-900 flex items-start gap-3 shadow-xs">
                        <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-500 text-white text-xs font-bold shrink-0">✓</span>
                        <div class="font-medium">{{ session('success') }}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm text-rose-900 flex items-start gap-3 shadow-xs">
                        <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-rose-600 text-white text-xs font-bold shrink-0">!</span>
                        <div class="font-medium">{{ session('error') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm text-rose-900 shadow-xs">
                        <p class="font-bold mb-1">Verifique os campos informados:</p>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function togglePortalSidebar() {
            const sb = document.getElementById('portal-sidebar');
            const bd = document.getElementById('sidebar-backdrop');
            sb.classList.toggle('-translate-x-full');
            bd.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
