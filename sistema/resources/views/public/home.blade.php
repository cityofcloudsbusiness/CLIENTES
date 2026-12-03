@extends('layouts.public')

@php
    $schoolName = $settings['school_name'] ?? 'Flow Up • CNI Centro de Formação Profissional';
    $tagline = $settings['school_tagline'] ?? 'Ensino profissionalizante com controle inteligente de presenças, cronograma modular automático, reposições e acompanhamento para pais.';
@endphp

@push('structured_data')
@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => $schoolName,
        'url' => route('home'),
        'logo' => asset('images/logo-cni.png'),
        'description' => $tagline,
        'telephone' => $settings['phone'] ?? '(34) 3210-4500',
        'email' => $settings['email'] ?? 'contato@flowupcni.com.br',
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<!-- HERO SHELL INSPIRADO DIRETAMENTE NO LAYOUT DE REFERÊNCIA -->
<div class="bg-[#FFC727] pt-5 pb-12 sm:pt-8 sm:pb-16 px-3 sm:px-6 lg:px-10">
    <div class="max-w-7xl mx-auto bg-white rounded-3xl shadow-[0_24px_60px_-15px_rgba(15,37,55,0.22)] overflow-hidden">

        <!-- TOP NAVIGATION BAR -->
        <header class="px-5 sm:px-10 py-5 flex items-center justify-between gap-4 border-b border-slate-100">
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ $schoolName }}">
                    <img src="{{ asset('images/logo-cni.png') }}" alt="CNI Centro de Formação Profissional" width="160" height="44" class="h-10 sm:h-11 w-auto object-contain">
                </a>
                <span class="hidden xl:inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-brand-gold/25 text-brand-navy">
                    Flow Up
                </span>
            </div>

            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-brand-navy/85" aria-label="Navegação principal">
                <a href="#inicio" class="hover:text-brand-red transition">Início</a>
                <a href="#cursos" class="hover:text-brand-red transition">Cursos</a>
                <a href="#metodologia" class="hover:text-brand-red transition">Metodologia</a>
                <a href="#portais" class="hover:text-brand-red transition">Portais</a>
                <a href="#calendario" class="hover:text-brand-red transition">Calendário</a>
            </nav>

            <div class="flex items-center gap-3 sm:gap-5">
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="inline-flex items-center gap-2.5 pl-2 pr-5 py-1.5 rounded-full bg-[#FFC727] hover:bg-[#F5B800] text-white font-bold text-sm shadow-md shadow-amber-300/50 transition">
                        <span class="w-8 h-8 rounded-full bg-white text-brand-navy flex items-center justify-center font-extrabold text-xs">
                            {{ auth()->user()->initials() }}
                        </span>
                        <span class="text-brand-navy">Meu Portal</span>
                    </a>
                @else
                    <a href="{{ route('login', ['portal' => 'guardian']) }}" class="hidden sm:inline-block text-sm font-bold text-brand-navy hover:text-brand-red transition">
                        Área dos Pais
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2.5 pl-1.5 pr-5 py-1.5 rounded-full bg-[#FFC727] hover:bg-[#F5B800] text-white font-bold text-sm shadow-md shadow-amber-300/60 transition">
                        <span class="w-8 h-8 rounded-full bg-white text-[#FFC727] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12a5 5 0 100-10 5 5 0 000 10zm0 2c-5.33 0-8 2.67-8 4v2h16v-2c0-1.33-2.67-4-8-4z"/></svg>
                        </span>
                        <span class="text-white drop-shadow-xs">Entrar</span>
                    </a>
                @endauth
            </div>
        </header>

        <!-- HERO SPLIT SECTION -->
        <section id="inicio" class="px-5 sm:px-10 lg:px-14 py-10 sm:py-14 lg:py-16 grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Left Text Column -->
            <div class="lg:col-span-6 relative">
                <!-- Geometric 3 Triangles (Signature Accent from Reference Layout) -->
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs sm:text-sm font-bold uppercase tracking-[0.26em] text-[#E5A900]">
                        FLOW UP • CNI FORMAÇÃO
                    </span>
                    <div class="flex items-center gap-1" aria-hidden="true">
                        <svg class="w-5 h-5 text-[#00BFA6]" viewBox="0 0 20 20" fill="currentColor"><polygon points="16,2 4,10 16,18"/></svg>
                        <svg class="w-5 h-5 text-[#FFC727]" viewBox="0 0 20 20" fill="currentColor"><polygon points="16,2 4,10 16,18"/></svg>
                        <svg class="w-5 h-5 text-[#FF4D6D]" viewBox="0 0 20 20" fill="currentColor"><polygon points="16,2 4,10 16,18"/></svg>
                    </div>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[3.1rem] font-extrabold leading-[1.12] tracking-tight text-brand-navy">
                    A melhor escola<br>
                    <span class="text-[#FFC727]">de Formação Prática.</span>
                </h1>

                <p class="mt-5 text-slate-500 text-base sm:text-lg leading-relaxed max-w-xl">
                    {{ $tagline }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-3 px-7 py-3.5 rounded-full bg-[#FFC727] hover:bg-[#F2B705] text-white font-bold text-sm sm:text-base shadow-lg shadow-amber-300/60 transition">
                        <span>Acessar Portal</span>
                        <span class="w-5 h-5 rounded-full bg-white/30 flex items-center justify-center text-xs">➜</span>
                    </a>
                    <a href="#cursos" class="inline-flex items-center justify-center px-7 py-3.5 rounded-full border-2 border-[#FFC727] text-[#D49B00] hover:bg-[#FFC727]/10 font-bold text-sm sm:text-base transition">
                        Conhecer Cursos
                    </a>
                </div>

                <!-- Quick Trust Stats -->
                <div class="mt-9 pt-6 border-t border-slate-100 grid grid-cols-3 gap-4 max-w-md">
                    <div>
                        <p class="text-xl sm:text-2xl font-extrabold text-brand-navy">1h30</p>
                        <p class="text-xs text-slate-500 font-medium">Aulas semanais</p>
                    </div>
                    <div>
                        <p class="text-xl sm:text-2xl font-extrabold text-brand-navy">100%</p>
                        <p class="text-xs text-slate-500 font-medium">Feriados calculados</p>
                    </div>
                    <div>
                        <p class="text-xl sm:text-2xl font-extrabold text-brand-navy">4 Portais</p>
                        <p class="text-xs text-slate-500 font-medium">Admin, Prof, Aluno, Pais</p>
                    </div>
                </div>
            </div>

            <!-- Right Classroom Photo Column -->
            <div class="lg:col-span-6 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-brand-navy/15 ring-1 ring-slate-200/70">
                    <img
                        src="{{ asset('images/hero-classroom.jpg') }}"
                        alt="Alunos e professor em sala de informática da escola Flow Up CNI"
                        width="1280"
                        height="720"
                        fetchpriority="high"
                        class="w-full h-72 sm:h-96 object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/45 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-2">
                        <div class="bg-white/95 backdrop-blur-sm rounded-2xl px-4 py-2.5 shadow-lg flex items-center gap-3">
                            <div class="flex -space-x-1">
                                <span class="w-3.5 h-3.5 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                                <span class="w-3.5 h-3.5 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                                <span class="w-3.5 h-3.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                                <span class="w-3.5 h-3.5 rounded-full bg-teal-500 ring-2 ring-white"></span>
                            </div>
                            <div class="text-xs">
                                <p class="font-bold text-brand-navy leading-tight">Presença em Tempo Real</p>
                                <p class="text-slate-500">Verde, vermelho e reposição</p>
                            </div>
                        </div>
                        <span class="bg-[#FFC727] text-brand-navy text-xs font-extrabold px-3.5 py-2 rounded-full shadow-md">
                            Matrículas Abertas
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3-COLUMN FULL-WIDTH COLORED FEATURE STRIP (Direct Homage to Reference Image 1) -->
        <section id="metodologia" class="grid md:grid-cols-3">
            <!-- Coral Card -->
            <div class="bg-[#FF4D6D] text-white px-8 py-9 flex items-start gap-5">
                <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight">Professores & Chamada Visual</h2>
                    <p class="mt-2 text-sm text-white/90 leading-relaxed">
                        Grade intuitiva em verde e vermelho com alerta imediato do conteúdo perdido, agendamento de reposição e registro de necessidades de reforço.
                    </p>
                </div>
            </div>

            <!-- Amber/Gold Card -->
            <div class="bg-[#F7BE24] text-white px-8 py-9 flex items-start gap-5">
                <div class="w-12 h-12 rounded-2xl bg-white/25 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight">Cronograma & Apostilas</h2>
                    <p class="mt-2 text-sm text-white/95 leading-relaxed">
                        Basta definir a data de início: o sistema distribui módulos de 6 meses, 1 ano ou 2 anos pulando feriados nacionais e libera apostilas exclusivas.
                    </p>
                </div>
            </div>

            <!-- Teal Card -->
            <div class="bg-[#00BFA6] text-white px-8 py-9 flex items-start gap-5">
                <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight">Transparência para os Pais</h2>
                    <p class="mt-2 text-sm text-white/90 leading-relaxed">
                        Acesso exclusivo para pais e responsáveis acompanharem em qual módulo o aluno está, frequência, reposições e observações do professor.
                    </p>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- COURSES CATALOG SECTION -->
<section id="cursos" class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-[#00BFA6]">Formação Profissionalizante</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-brand-navy">Nossos Cursos e Grades Modulares</h2>
                <p class="mt-2 text-slate-500 max-w-2xl">
                    Cada curso conta com grade estruturada aula a aula (1h30 por semana), apostilas digitais exclusivas e acompanhamento pedagógico completo.
                </p>
            </div>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-red hover:underline">
                Já é aluno? Acesse suas apostilas →
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($courses as $course)
                @php
                    $accent = match($course->accent_color) {
                        'coral' => ['bar' => 'bg-[#FF4D6D]', 'badge' => 'bg-rose-50 text-rose-700', 'btn' => 'hover:border-[#FF4D6D] hover:text-[#FF4D6D]'],
                        'teal' => ['bar' => 'bg-[#00BFA6]', 'badge' => 'bg-teal-50 text-teal-700', 'btn' => 'hover:border-[#00BFA6] hover:text-[#00BFA6]'],
                        'navy' => ['bar' => 'bg-[#0F2537]', 'badge' => 'bg-slate-100 text-brand-navy', 'btn' => 'hover:border-brand-navy hover:text-brand-navy'],
                        default => ['bar' => 'bg-[#FFC727]', 'badge' => 'bg-amber-50 text-amber-800', 'btn' => 'hover:border-[#E5A900] hover:text-[#D49B00]'],
                    };
                @endphp
                <article class="group rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-200 overflow-hidden flex flex-col">
                    <div class="h-2 {{ $accent['bar'] }}"></div>
                    <div class="p-7 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $accent['badge'] }}">
                                {{ $course->duration_label }}
                            </span>
                            <span class="text-xs font-semibold text-slate-400">
                                {{ $course->lessons_per_week }}x/sem • {{ $course->lessonDurationFormatted() }}
                            </span>
                        </div>

                        <h3 class="text-xl font-extrabold text-brand-navy group-hover:text-brand-red transition">
                            <a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a>
                        </h3>

                        <p class="mt-3 text-sm text-slate-500 leading-relaxed flex-1">
                            {{ $course->short_description ?: Str::limit($course->description, 145) }}
                        </p>

                        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-semibold">
                            <span>{{ $course->curriculumTemplate?->modules->count() ?? 0 }} módulos</span>
                            <span>{{ $course->handouts_count }} apostila(s)</span>
                            <span>{{ $course->class_groups_count }} turma(s)</span>
                        </div>

                        <a href="{{ route('courses.show', $course) }}"
                           class="mt-5 inline-flex items-center justify-center w-full py-2.5 px-4 rounded-xl border border-slate-200 text-sm font-bold text-brand-navy {{ $accent['btn'] }} transition">
                            Ver Grade e Conteúdo Completo →
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 4 INTEGRATED PORTALS SECTION -->
<section id="portais" class="py-16 sm:py-20 bg-slate-50 border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-[#FF4D6D]">Ecossistema Completo</span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-brand-navy">Acesso Dedicado para Cada Perfil</h2>
            <p class="mt-2 text-slate-500">
                Tudo integrado em tempo real: quando a secretaria ajusta uma turma ou o professor registra uma falta, alunos e pais acompanham na hora.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="{{ route('login', ['portal' => 'admin']) }}" class="group bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-lg transition">
                <div class="w-12 h-12 rounded-2xl bg-brand-navy text-brand-gold flex items-center justify-center font-extrabold text-lg mb-4">AD</div>
                <h3 class="text-lg font-extrabold text-brand-navy group-hover:text-brand-red transition">Área Administrativa</h3>
                <p class="mt-2 text-sm text-slate-500">Cadastro de alunos, grades modelo externas, ajuste de turmas, apostilas por curso e feriados editáveis.</p>
                <span class="mt-4 inline-block text-xs font-bold text-brand-navy group-hover:underline">Entrar como Admin →</span>
            </a>

            <a href="{{ route('login', ['portal' => 'teacher']) }}" class="group bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-lg transition">
                <div class="w-12 h-12 rounded-2xl bg-[#00BFA6] text-white flex items-center justify-center font-extrabold text-lg mb-4">PR</div>
                <h3 class="text-lg font-extrabold text-brand-navy group-hover:text-[#00BFA6] transition">Área dos Professores</h3>
                <p class="mt-2 text-sm text-slate-500">Grade de chamadas verde e vermelho, conteúdo perdido por falta, agendamento de reposições e necessidades do aluno.</p>
                <span class="mt-4 inline-block text-xs font-bold text-[#009B86] group-hover:underline">Entrar como Professor →</span>
            </a>

            <a href="{{ route('login', ['portal' => 'student']) }}" class="group bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-lg transition">
                <div class="w-12 h-12 rounded-2xl bg-[#FFC727] text-brand-navy flex items-center justify-center font-extrabold text-lg mb-4">AL</div>
                <h3 class="text-lg font-extrabold text-brand-navy group-hover:text-[#D49B00] transition">Área do Aluno</h3>
                <p class="mt-2 text-sm text-slate-500">Cronograma completo com datas, módulos, status de presença/reposição e download das apostilas do curso.</p>
                <span class="mt-4 inline-block text-xs font-bold text-[#D49B00] group-hover:underline">Entrar como Aluno →</span>
            </a>

            <a href="{{ route('login', ['portal' => 'guardian']) }}" class="group bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-lg transition">
                <div class="w-12 h-12 rounded-2xl bg-[#FF4D6D] text-white flex items-center justify-center font-extrabold text-lg mb-4">PA</div>
                <h3 class="text-lg font-extrabold text-brand-navy group-hover:text-[#FF4D6D] transition">Portal dos Pais</h3>
                <p class="mt-2 text-sm text-slate-500">Veja onde seu filho está no curso, frequência, faltas, reposições agendadas e evolução pedagógica.</p>
                <span class="mt-4 inline-block text-xs font-bold text-[#FF4D6D] group-hover:underline">Entrar como Responsável →</span>
            </a>
        </div>
    </div>
</section>

<!-- UPCOMING HOLIDAYS / ACADEMIC CALENDAR -->
<section id="calendario" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="rounded-3xl bg-brand-navy text-white p-8 sm:p-12 grid lg:grid-cols-12 gap-8 items-center overflow-hidden relative">
            <div class="lg:col-span-5">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#FFC727] text-brand-navy">
                    Calendário Acadêmico Inteligente
                </span>
                <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold leading-tight">
                    Feriados Nacionais e Recessos Respeitados Automaticamente
                </h2>
                <p class="mt-3 text-slate-300 text-sm sm:text-base leading-relaxed">
                    Nenhuma aula é perdida por causa de feriados. Ao matricular o aluno ou editar o calendário na secretaria, todas as datas são ajustadas automaticamente.
                </p>
            </div>

            <div class="lg:col-span-7 grid sm:grid-cols-2 gap-3.5">
                @forelse($upcomingHolidays as $holiday)
                    <div class="rounded-2xl bg-white/10 border border-white/10 px-4 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-white truncate">{{ $holiday->name }}</p>
                            <p class="text-xs text-slate-300">{{ $holiday->typeLabel() }}</p>
                        </div>
                        <span class="shrink-0 px-3 py-1 rounded-xl bg-[#FFC727]/20 text-[#FFC727] font-bold text-xs">
                            {{ $holiday->start_date->format('d/m/Y') }}
                            @if(!$holiday->start_date->equalTo($holiday->end_date))
                                – {{ $holiday->end_date->format('d/m') }}
                            @endif
                        </span>
                    </div>
                @empty
                    <div class="sm:col-span-2 text-slate-300 text-sm">Consulte a secretaria para o calendário completo de feriados.</div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-slate-900 text-slate-300 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 grid md:grid-cols-3 gap-8 items-center">
        <div>
            <div class="inline-block bg-white rounded-xl px-3.5 py-2 mb-3">
                <img src="{{ asset('images/logo-cni.png') }}" alt="CNI Centro de Formação Profissional" class="h-8 w-auto">
            </div>
            <p class="text-xs text-slate-400 leading-relaxed max-w-xs">
                {{ $schoolName }} — Gestão escolar moderna com foco na aprendizagem prática e comunicação transparente com as famílias.
            </p>
        </div>

        <div class="text-sm space-y-1.5">
            <p class="font-bold text-white mb-2">Contato da Secretaria</p>
            <p>Telefone: {{ $settings['phone'] ?? '(34) 3210-4500' }}</p>
            <p>E-mail: {{ $settings['email'] ?? 'contato@flowupcni.com.br' }}</p>
            <p>Endereço: {{ $settings['address'] ?? 'Centro Educacional • Atendimento Seg a Sáb' }}</p>
        </div>

        <div class="md:text-right text-xs text-slate-400 space-y-2">
            <div class="flex md:justify-end gap-4 font-semibold text-slate-300">
                <a href="{{ route('login') }}" class="hover:text-[#FFC727]">Entrar no Portal</a>
                <a href="{{ route('sitemap') }}" class="hover:text-[#FFC727]">Sitemap XML</a>
            </div>
            <p>&copy; {{ now()->year }} {{ $schoolName }}. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>
@endsection
