<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @php
        $siteUrl = rtrim(config('app.url') && config('app.url') !== 'http://localhost' ? config('app.url') : url('/'), '/');
        $pageTitle = 'Espaço Mariana Ribas — Saúde Corporal, Head Spa & Estética em Araguari - MG';
        $pageDescription = 'Espaço Mariana Ribas em Araguari - MG. Head Spa, Massagem Relaxante, Drenagem Linfática, Liberação Miofascial, Photon Dome, Banho Gold, Escalda Pés e Spa Noiva. Agende pelo WhatsApp (34) 99103-0026.';
        $ogImage = $siteUrl . '/images/opt/og-image.jpg';

        $whatsappNumber = '5534991030026';
        $whatsappBase = 'https://wa.me/' . $whatsappNumber;
        $whatsappDefault = $whatsappBase . '?text=' . rawurlencode('Olá! Gostaria de agendar um horário no Espaço Mariana Ribas.');
        $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Rua Padre Lafaiete, 646, Centro, Araguari - MG, 38440-220');

        $catalog = [
            // Serviços Avulsos
            [
                'cat' => 'avulsos', 'catLabel' => 'Serviço Avulso', 'badge' => 'Sessão avulsa',
                'name' => 'Spa Facial', 'price' => 'R$ 120,00', 'priceNum' => '120.00', 'unit' => '/ sessão',
                'desc' => 'Um ritual completo de limpeza profunda, hidratação intensa e revitalização para uma pele radiante e saudável.',
            ],
            [
                'cat' => 'avulsos', 'catLabel' => 'Serviço Avulso', 'badge' => 'Inclui ventosa',
                'name' => 'Liberação Miofascial', 'price' => 'R$ 120,00', 'priceNum' => '120.00', 'unit' => '/ sessão',
                'desc' => 'Alivia dores e tensões musculares, melhora a circulação, aumenta a flexibilidade e promove relaxamento profundo. Inclui aplicação de ventosa.',
            ],
            [
                'cat' => 'avulsos', 'catLabel' => 'Serviço Avulso', 'badge' => 'Sessão avulsa',
                'name' => 'Drenagem Facial', 'price' => 'R$ 80,00', 'priceNum' => '80.00', 'unit' => '/ sessão',
                'desc' => 'Técnica suave que estimula a circulação, reduz o inchaço e acentua os contornos do rosto para uma aparência mais descansada e definida.',
            ],
            [
                'cat' => 'avulsos', 'catLabel' => 'Serviço Avulso', 'badge' => 'Sessão avulsa',
                'name' => 'Drenagem Linfática', 'price' => 'R$ 80,00', 'priceNum' => '80.00', 'unit' => '/ sessão',
                'desc' => 'Técnica suave que estimula a circulação, reduz a retenção de líquidos e o inchaço, acentuando os contornos do corpo.',
            ],
            [
                'cat' => 'avulsos', 'catLabel' => 'Serviço Avulso', 'badge' => 'Sessão avulsa',
                'name' => 'Massagem Relaxante', 'price' => 'R$ 100,00', 'priceNum' => '100.00', 'unit' => '/ sessão',
                'desc' => 'Movimentos suaves e firmes para dissolver o estresse do dia a dia, aliviar dores musculares e proporcionar profundo relaxamento.',
            ],
            [
                'cat' => 'avulsos', 'catLabel' => 'Serviço Avulso', 'badge' => 'Sensorial',
                'name' => 'Massagem com Velas Quentes', 'price' => 'R$ 120,00', 'priceNum' => '120.00', 'unit' => '/ sessão',
                'desc' => 'Combina o calor suave das velas cosméticas com manobras de massagem, oferecendo relaxamento profundo e hidratação da pele.',
            ],
            [
                'cat' => 'avulsos', 'catLabel' => 'Serviço Avulso', 'badge' => 'Técnica oriental',
                'name' => 'Quick Massage', 'price' => 'R$ 50,00', 'priceNum' => '50.00', 'unit' => '/ sessão',
                'desc' => 'Combate dores nas costas e pescoço, reduz ansiedade e estresse, aumenta o foco e ajuda a evitar lesões por esforço repetitivo.',
            ],
            [
                'cat' => 'avulsos', 'catLabel' => 'Escalda Pés', 'badge' => 'Mimo avulso',
                'name' => 'Escalda Pés Simples', 'price' => 'R$ 40,00', 'priceNum' => '40.00', 'unit' => '/ sessão',
                'desc' => 'Imersão relaxante para aliviar o cansaço e suavizar a pele. Ideal para iniciar qualquer tratamento ou como um mimo avulso.',
            ],
            [
                'cat' => 'avulsos', 'catLabel' => 'Escalda Pés', 'badge' => 'Com massagem',
                'name' => 'Escalda Pés com Velas', 'price' => 'R$ 50,00', 'priceNum' => '50.00', 'unit' => '/ sessão',
                'desc' => 'Tratamento mais completo, unindo a imersão relaxante dos pés a uma massagem hidratante com velas quentes.',
            ],
            [
                'cat' => 'avulsos', 'catLabel' => 'Banho de Lua', 'badge' => 'Pele radiante',
                'name' => 'Spa Banho Gold', 'price' => 'R$ 150,00', 'priceNum' => '150.00', 'unit' => '/ sessão',
                'desc' => 'Muito além de clarear os pelos: esfolia, hidrata profundamente e promove renovação celular, deixando a pele aveludada e iluminada.',
            ],

            // Head Spa
            [
                'cat' => 'headspa', 'catLabel' => 'Head Spa', 'badge' => 'Nutrição capilar',
                'name' => 'Head Spa Expresso Nutre', 'price' => 'R$ 150,00', 'priceNum' => '150.00', 'unit' => '/ protocolo',
                'desc' => 'Momento de cuidado profundo que une relaxamento e nutrição capilar, aliviando tensões e revitalizando os fios da raiz às pontas.',
            ],
            [
                'cat' => 'headspa', 'catLabel' => 'Head Spa', 'badge' => 'Mais procurado',
                'name' => 'Head Spa Essência', 'price' => 'R$ 200,00', 'priceNum' => '200.00', 'unit' => '/ protocolo',
                'desc' => 'Experiência para renovar corpo e mente: inclui escalda pés relaxante, massagem terapêutica e hidratação capilar profunda.',
            ],
            [
                'cat' => 'headspa', 'catLabel' => 'Head Spa', 'badge' => 'Ritual completo', 'featured' => true,
                'name' => 'Head Spa Oásis', 'price' => 'R$ 250,00', 'priceNum' => '250.00', 'unit' => '/ protocolo',
                'desc' => 'Ritual integrado e sofisticado do início ao fim: inclui escalda pés, massagem relaxante, spa facial e hidratação capilar.',
            ],

            // Pacotes
            [
                'cat' => 'pacotes', 'catLabel' => 'Pacote', 'badge' => 'R$ 65,00 / sessão',
                'name' => 'Pacote 4 Sessões · Drenagem Linfática', 'price' => 'R$ 260,00', 'priceNum' => '260.00', 'unit' => '4 sessões',
                'desc' => 'Aproveite 4 sessões de drenagem linfática por um valor especial, ideal para iniciar um cuidado contínuo.',
            ],
            [
                'cat' => 'pacotes', 'catLabel' => 'Pacote', 'badge' => 'R$ 60,00 / sessão', 'featured' => true,
                'name' => 'Pacote 8 Sessões · Drenagem Linfática', 'price' => 'R$ 480,00', 'priceNum' => '480.00', 'unit' => '8 sessões',
                'desc' => 'O melhor custo-benefício para um cuidado prolongado, profundo e resultados consistentes.',
            ],
            [
                'cat' => 'pacotes', 'catLabel' => 'Pacote', 'badge' => 'R$ 75,00 / sessão',
                'name' => 'Pacote 4 Sessões · Liberação Miofascial', 'price' => 'R$ 300,00', 'priceNum' => '300.00', 'unit' => '4 sessões',
                'desc' => 'O melhor custo-benefício para alívio contínuo de tensões, dores musculares e estresse acumulado.',
            ],

            // Photon Dome
            [
                'cat' => 'photon', 'catLabel' => 'Photon Dome', 'badge' => 'Infravermelho longo',
                'name' => 'Photon Dome · Sessão Avulsa', 'price' => 'R$ 80,00', 'priceNum' => '80.00', 'unit' => '/ sessão',
                'desc' => 'Tecnologia de infravermelho longo para desintoxicação corporal, aceleração do metabolismo e relaxamento profundo.',
            ],
            [
                'cat' => 'photon', 'catLabel' => 'Photon Dome', 'badge' => 'R$ 70,00 / sessão',
                'name' => 'Photon Dome · Pacote 4 Sessões', 'price' => 'R$ 280,00', 'priceNum' => '280.00', 'unit' => '4 sessões',
                'desc' => 'Indicado para um ciclo inicial de desintoxicação, melhora da circulação e relaxamento corporal.',
            ],
            [
                'cat' => 'photon', 'catLabel' => 'Photon Dome', 'badge' => 'R$ 60,00 / sessão',
                'name' => 'Photon Dome · Pacote 8 Sessões', 'price' => 'R$ 480,00', 'priceNum' => '480.00', 'unit' => '8 sessões',
                'desc' => 'Para resultados mais consistentes e duradouros na desinflamação, metabolismo e bem-estar, com o melhor custo-benefício.',
            ],

            // Combos Potencializadores
            [
                'cat' => 'combos', 'catLabel' => 'Combo Potencializador', 'badge' => '04 sessões',
                'name' => 'Photon Dome + Roller', 'price' => 'R$ 380,00', 'priceNum' => '380.00', 'unit' => '4 sessões',
                'desc' => 'Ação modeladora para contornos mais definidos, tratamento de gordura localizada e melhora da aparência da pele e celulite.',
            ],
            [
                'cat' => 'combos', 'catLabel' => 'Combo Potencializador', 'badge' => '04 sessões',
                'name' => 'Photon Dome + Massagem Manual', 'price' => 'R$ 500,00', 'priceNum' => '500.00', 'unit' => '4 sessões',
                'desc' => 'Combinação perfeita para relaxamento profundo, alívio de tensões e eliminação de toxinas.',
            ],
            [
                'cat' => 'combos', 'catLabel' => 'Combo Potencializador', 'badge' => '04 sessões',
                'name' => 'Drenagem Corporal + Facial', 'price' => 'R$ 400,00', 'priceNum' => '400.00', 'unit' => '4 sessões',
                'desc' => 'Redução de inchaço e retenção de líquidos, melhora de dores e cansaço, revitalização facial e hidratação profunda em uma única sessão.',
            ],

            // Especiais
            [
                'cat' => 'especiais', 'catLabel' => 'Exclusivo', 'badge' => 'Personalizado', 'dark' => true,
                'name' => 'Spa Noiva', 'price' => 'Sob Orçamento', 'priceNum' => null, 'unit' => 'sob medida',
                'desc' => 'Seu momento de relaxamento antes do SIM! Protocolos exclusivos — além do Head Spa — personalizados conforme o desejo de cada noiva.',
            ],
            [
                'cat' => 'especiais', 'catLabel' => 'Exclusivo', 'badge' => 'Vale-presente / Combo', 'dark' => true,
                'name' => 'Personalize seu Combo', 'price' => 'Sob Consulta', 'priceNum' => null, 'unit' => 'sob medida',
                'desc' => 'Monte sua combinação ideal de tratamentos para relaxar, renovar energias, cuidar da autoestima ou presentear alguém especial com voucher.',
            ],
        ];

        $schemaOffers = [];
        foreach ($catalog as $item) {
            if ($item['priceNum'] !== null) {
                $schemaOffers[] = [
                    '@type' => 'Offer',
                    'priceCurrency' => 'BRL',
                    'price' => $item['priceNum'],
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $item['name'],
                        'description' => $item['desc'],
                    ],
                ];
            }
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'DaySpa',
            'name' => 'Espaço Mariana Ribas — Saúde Corporal',
            'description' => $pageDescription,
            'url' => $siteUrl,
            'image' => $ogImage,
            'logo' => $siteUrl . '/images/opt/logo.webp',
            'telephone' => '+55-34-99103-0026',
            'priceRange' => 'R$ 40 – R$ 500',
            'paymentAccepted' => 'PIX, Dinheiro, Cartão de Crédito, Cartão de Débito',
            'currenciesAccepted' => 'BRL',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Rua Padre Lafaiete, 646 — Centro',
                'addressLocality' => 'Araguari',
                'addressRegion' => 'MG',
                'postalCode' => '38440-220',
                'addressCountry' => 'BR',
            ],
            'sameAs' => [
                'https://www.instagram.com/marianaribas.spa/',
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Serviços, Pacotes e Combos — Espaço Mariana Ribas',
                'itemListElement' => $schemaOffers,
            ],
        ];
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}" />
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1" />
    <meta name="theme-color" content="#1A1714" />
    <link rel="canonical" href="{{ $siteUrl }}/" />

    {{-- Favicons --}}
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" />
    <link rel="icon" href="/favicon.ico" sizes="any" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />

    {{-- Open Graph / WhatsApp / Social --}}
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="pt_BR" />
    <meta property="og:site_name" content="Espaço Mariana Ribas" />
    <meta property="og:title" content="{{ $pageTitle }}" />
    <meta property="og:description" content="{{ $pageDescription }}" />
    <meta property="og:url" content="{{ $siteUrl }}/" />
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="Atendimento de Head Spa e bem-estar no Espaço Mariana Ribas em Araguari" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $pageTitle }}" />
    <meta name="twitter:description" content="{{ $pageDescription }}" />
    <meta name="twitter:image" content="{{ $ogImage }}" />

    {{-- Preload LCP Hero Image --}}
    <link rel="preload" as="image" href="/images/opt/hero-desktop.webp" media="(min-width: 768px)" fetchpriority="high" />
    <link rel="preload" as="image" href="/images/opt/hero-mobile.webp" media="(max-width: 767px)" fetchpriority="high" />

    {{-- Non-render-blocking Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet" />
    </noscript>

    {{-- Structured Data (JSON-LD for Google Rich Results) --}}
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

    <style>
        #mobile-menu { overflow:hidden; max-height:0; transition:max-height .45s cubic-bezier(.22,1,.36,1); }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:bg-ink focus:text-gold focus:px-4 focus:py-2 focus:text-xs focus:tracking-widest focus:uppercase">
    Pular para o conteúdo
</a>

{{-- NAVBAR --}}
<header>
    <nav id="navbar" aria-label="Navegação principal" class="fixed top-0 left-0 right-0 z-50 py-5 px-6 md:px-14">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-6">
            <a href="#hero" class="logo-entrance flex items-center shrink-0" aria-label="Espaço Mariana Ribas — Início">
                <img src="/images/opt/logo.webp" id="nav-logo-img" alt="Mariana Ribas Saúde Corporal" width="360" height="231" decoding="async" class="h-11 md:h-12 w-auto" />
            </a>
            <ul class="hidden lg:flex items-center gap-8">
                <li><a href="#espaco"      class="nav-link font-sans text-[0.62rem] tracking-[0.26em] uppercase text-white/80 hover:text-gold transition-colors">Espaço</a></li>
                <li><a href="#headspa"     class="nav-link font-sans text-[0.62rem] tracking-[0.26em] uppercase text-white/80 hover:text-gold transition-colors">Head Spa</a></li>
                <li><a href="#servicos"    class="nav-link font-sans text-[0.62rem] tracking-[0.26em] uppercase text-white/80 hover:text-gold transition-colors">Serviços &amp; Preços</a></li>
                <li><a href="#photon-dome" class="nav-link font-sans text-[0.62rem] tracking-[0.26em] uppercase text-white/80 hover:text-gold transition-colors">Photon Dome</a></li>
                <li><a href="#politica"    class="nav-link font-sans text-[0.62rem] tracking-[0.26em] uppercase text-white/80 hover:text-gold transition-colors">Agendamento</a></li>
                <li><a href="#galeria"     class="nav-link font-sans text-[0.62rem] tracking-[0.26em] uppercase text-white/80 hover:text-gold transition-colors">Galeria</a></li>
            </ul>
            <a href="#agendamento" class="nav-cta hidden lg:inline-block border border-white/45 text-white/90 font-sans text-[0.6rem] tracking-[0.32em] uppercase px-6 py-3 hover:border-gold hover:bg-gold hover:text-ink transition-all duration-400">
                Agendar
            </a>
            <button id="mobile-menu-btn" type="button" class="lg:hidden nav-logo-main text-white p-2 -mr-2" aria-expanded="false" aria-controls="mobile-menu" aria-label="Abrir menu">
                <svg width="24" height="16" viewBox="0 0 24 16" fill="none" aria-hidden="true">
                    <line x1="0" y1="1"  x2="24" y2="1"  stroke="currentColor" stroke-width="1.5"/>
                    <line x1="0" y1="8"  x2="24" y2="8"  stroke="currentColor" stroke-width="1.5"/>
                    <line x1="0" y1="15" x2="24" y2="15" stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </button>
        </div>
    </nav>

    {{-- MOBILE MENU --}}
    <div id="mobile-menu" class="fixed top-0 left-0 right-0 z-40 pt-20 lg:hidden">
        <div class="bg-cream border-b border-line px-8 py-8 flex flex-col gap-5 shadow-xl">
            <a href="#espaco"      class="font-sans text-[0.68rem] tracking-[0.35em] uppercase text-ink-soft hover:text-gold transition-colors py-1">O Espaço</a>
            <a href="#headspa"     class="font-sans text-[0.68rem] tracking-[0.35em] uppercase text-ink-soft hover:text-gold transition-colors py-1">Head Spa</a>
            <a href="#servicos"    class="font-sans text-[0.68rem] tracking-[0.35em] uppercase text-ink-soft hover:text-gold transition-colors py-1">Serviços &amp; Preços</a>
            <a href="#photon-dome" class="font-sans text-[0.68rem] tracking-[0.35em] uppercase text-ink-soft hover:text-gold transition-colors py-1">Photon Dome</a>
            <a href="#politica"    class="font-sans text-[0.68rem] tracking-[0.35em] uppercase text-ink-soft hover:text-gold transition-colors py-1">Manual &amp; Política</a>
            <a href="#galeria"     class="font-sans text-[0.68rem] tracking-[0.35em] uppercase text-ink-soft hover:text-gold transition-colors py-1">Galeria</a>
            <a href="#agendamento" class="btn-gold text-center mt-2">Agendar Experiência</a>
        </div>
    </div>
</header>

<main id="conteudo-principal">

{{-- ══════════════════════ HERO ══════════════════════ --}}
<section id="hero" class="relative min-h-[100svh] h-screen overflow-hidden bg-ink">
    <picture id="hero-media" class="absolute inset-0 block w-full h-full">
        <source media="(min-width: 768px)" srcset="/images/opt/hero-desktop.webp" type="image/webp" />
        <img src="/images/opt/hero-mobile.webp"
             alt="Atendimento terapêutico no Espaço Mariana Ribas em Araguari - MG"
             width="1440" height="900"
             fetchpriority="high" decoding="async"
             class="hero-bg-img w-full h-full object-cover object-center" />
    </picture>
    <div class="absolute inset-0 bg-gradient-to-b from-black/65 via-black/45 to-ink/90 pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-olive/40 via-transparent to-black/35 pointer-events-none"></div>

    {{-- Corner accents --}}
    <div class="absolute top-28 left-8 hidden md:block pointer-events-none" aria-hidden="true">
        <div class="w-10 h-px bg-white/25"></div><div class="w-px h-10 bg-white/25"></div>
    </div>
    <div class="absolute top-28 right-8 hidden md:block pointer-events-none" aria-hidden="true">
        <div class="w-10 h-px bg-white/25 ml-auto"></div><div class="w-px h-10 bg-white/25 ml-auto"></div>
    </div>

    <div id="hero-content" class="relative z-10 h-full flex flex-col items-center justify-center text-white text-center px-6 pt-16">
        <p class="hero-el font-sans text-[0.58rem] sm:text-[0.62rem] tracking-[0.45em] uppercase text-gold-light mb-6">
            ✦ &nbsp; Espaço Mariana Ribas · Araguari — MG &nbsp; ✦
        </p>
        <h1 class="hero-el font-serif font-light leading-[0.96] mb-6 text-5xl sm:text-6xl md:text-7xl lg:text-[5.25rem] max-w-4xl">
            Seu Refúgio de<br><em class="italic text-gold-light">Equilíbrio</em> e Bem-Estar.
        </h1>
        <div class="hero-el flex items-center gap-4 mb-7" aria-hidden="true">
            <div class="w-10 h-px bg-gold/60"></div>
            <div class="w-1.5 h-1.5 rotate-45 bg-gold/70 shrink-0"></div>
            <div class="w-10 h-px bg-gold/60"></div>
        </div>
        <p class="hero-el font-sans font-light text-white/80 text-sm sm:text-[0.92rem] max-w-xl mb-10 leading-[1.85]">
            No Espaço Mariana Ribas, unimos técnicas manuais e tecnologias terapêuticas para renovar sua energia,
            aliviar dores e promover o relaxamento profundo que seu corpo merece.
        </p>
        <div class="hero-el flex flex-col sm:flex-row items-center gap-4">
            <a href="#servicos" class="btn-gold-solid">Ver Serviços &amp; Preços</a>
            <a href="#agendamento" class="btn-outline-light">Agendar Horário</a>
        </div>
    </div>
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2.5 pointer-events-none" aria-hidden="true">
        <div class="scroll-line"></div>
        <span class="font-sans text-[0.5rem] tracking-[0.45em] uppercase text-white/45">Rolar</span>
    </div>
</section>

{{-- BRAND STRIP --}}
<div class="bg-olive py-5 border-y border-gold/15">
    <div class="max-w-7xl mx-auto flex items-center justify-center flex-wrap gap-x-7 gap-y-2 px-6">
        @foreach(['Head Spa', 'Drenagem Linfática', 'Liberação Miofascial', 'Photon Dome', 'Banho Gold', 'Escalda Pés', 'Spa Noiva'] as $idx => $tag)
            @if($idx > 0)<span class="text-gold/45 text-[0.55rem] shrink-0" aria-hidden="true">✦</span>@endif
            <span class="font-sans text-[0.56rem] tracking-[0.38em] uppercase text-white/70">{{ $tag }}</span>
        @endforeach
    </div>
</div>

{{-- ══════════════════════ NOSSO COMPROMISSO / O ESPAÇO ══════════════════════ --}}
<section id="espaco" class="py-24 md:py-32 bg-cream overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 md:px-14">
        <div class="max-w-3xl mx-auto text-center mb-16 md:mb-20">
            <p class="reveal font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">— Nosso Compromisso com o Bem-Estar —</p>
            <div class="gold-line w-14 mb-7 mx-auto"></div>
            <h2 class="reveal font-serif font-light leading-[1.06] mb-6 text-4xl md:text-5xl text-ink">
                Um Oásis de <em class="italic">Tranquilidade</em> e Cuidado Pessoal.
            </h2>
            <p class="reveal font-sans text-sm md:text-[0.92rem] text-ink-light font-light leading-[1.9]">
                Nosso espaço foi cuidadosamente projetado para proporcionar uma experiência de spa holística,
                onde cada detalhe é pensado para o seu conforto e revitalização. Deixe-se envolver pela atmosfera de paz e renovação.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="pillar-card reveal d1 p-8 md:p-9 bg-white">
                <span class="font-serif text-3xl font-light text-gold/75 block mb-4">01</span>
                <h3 class="font-serif text-2xl font-normal text-ink mb-3">Harmonia Completa</h3>
                <p class="font-sans text-[0.84rem] text-ink-light font-light leading-[1.85]">
                    Oferecemos uma jornada de equilíbrio entre corpo, mente e espírito, unindo conforto sensorial e técnicas terapêuticas.
                </p>
            </article>
            <article class="pillar-card reveal d2 p-8 md:p-9 bg-white">
                <span class="font-serif text-3xl font-light text-gold/75 block mb-4">02</span>
                <h3 class="font-serif text-2xl font-normal text-ink mb-3">Cuidado Personalizado</h3>
                <p class="font-sans text-[0.84rem] text-ink-light font-light leading-[1.85]">
                    Cada tratamento é adaptado às suas necessidades únicas para proporcionar alívio real e resultados duradouros.
                </p>
            </article>
            <article class="pillar-card reveal d3 p-8 md:p-9 bg-white">
                <span class="font-serif text-3xl font-light text-gold/75 block mb-4">03</span>
                <h3 class="font-serif text-2xl font-normal text-ink mb-3">Tranquilidade Renovadora</h3>
                <p class="font-sans text-[0.84rem] text-ink-light font-light leading-[1.85]">
                    Um ambiente sereno e acolhedor no centro de Araguari para você se desconectar da rotina e recarregar as energias.
                </p>
            </article>
        </div>
    </div>
</section>

{{-- ══════════════════════ HEAD SPA DESTAQUE ══════════════════════ --}}
<section id="headspa" class="py-24 md:py-36 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 md:px-14">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-24 items-center">

            <div class="reveal-left relative">
                <div class="absolute -top-6 -right-2 md:-right-6 font-serif text-[7rem] md:text-[9rem] font-light text-sand select-none leading-none z-0 pointer-events-none" aria-hidden="true">01</div>
                <div class="img-zoom relative z-10">
                    <img src="/images/opt/headspa-halo.webp"
                         alt="Head Spa com arco de água termal dourado no Espaço Mariana Ribas"
                         width="720" height="1280" loading="lazy" decoding="async"
                         class="w-full h-72 sm:h-80 md:h-[400px] object-cover object-top" />
                </div>
                <div class="img-zoom reveal d2 relative -mt-24 ml-10 md:ml-20 border-[5px] border-white shadow-2xl z-20">
                    <img src="/images/opt/headspa-client.webp"
                         alt="Cliente relaxando durante sessão de Head Spa"
                         width="900" height="1600" loading="lazy" decoding="async"
                         class="w-4/5 h-52 md:h-60 object-cover object-top" />
                </div>
                <div class="absolute -bottom-5 -left-5 w-20 h-20 border border-gold/25 z-0 pointer-events-none" aria-hidden="true"></div>
            </div>

            <div class="reveal-right">
                <p class="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">— Ritual Exclusivo · Head Spa —</p>
                <div class="gold-line w-14 mb-7"></div>
                <h2 class="font-serif font-light leading-[1.06] mb-6 text-4xl md:text-5xl text-ink">
                    Saúde Capilar, <em class="italic">Relaxamento</em> &amp; Experiência Sensorial.
                </h2>
                <p class="font-sans text-[0.88rem] text-ink-light font-light leading-[1.85] mb-8">
                    O Head Spa é um ritual de cuidado e relaxamento que une saúde capilar, bem-estar e experiência sensorial.
                    Através de técnicas terapêuticas, massagens e tratamentos específicos, proporciona alívio do estresse,
                    renovação da autoestima, equilíbrio do couro cabeludo e conexão consigo mesma.
                </p>

                {{-- 3 Protocolos do PDF --}}
                <div class="space-y-4 mb-9">
                    <div class="border border-line bg-cream/60 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-gold transition-colors">
                        <div>
                            <h3 class="font-serif text-xl text-ink mb-1">Head Spa Expresso Nutre</h3>
                            <p class="font-sans text-[0.78rem] text-ink-light font-light leading-relaxed">
                                Relaxamento e nutrição capilar que alivia tensões e revitaliza os fios da raiz às pontas.
                            </p>
                        </div>
                        <div class="sm:text-right shrink-0 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                            <span class="font-serif text-2xl text-olive font-medium">R$ 150,00</span>
                            <button type="button" data-select-service="Head Spa Expresso Nutre — R$ 150,00" class="font-sans text-[0.58rem] tracking-[0.28em] uppercase text-gold hover:text-ink transition-colors cursor-pointer">
                                Reservar →
                            </button>
                        </div>
                    </div>

                    <div class="border border-line bg-cream/60 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-gold transition-colors">
                        <div>
                            <h3 class="font-serif text-xl text-ink mb-1">Head Spa Essência</h3>
                            <p class="font-sans text-[0.78rem] text-ink-light font-light leading-relaxed">
                                Escalda pés relaxante, massagem terapêutica e hidratação capilar profunda para renovar corpo e mente.
                            </p>
                        </div>
                        <div class="sm:text-right shrink-0 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                            <span class="font-serif text-2xl text-olive font-medium">R$ 200,00</span>
                            <button type="button" data-select-service="Head Spa Essência — R$ 200,00" class="font-sans text-[0.58rem] tracking-[0.28em] uppercase text-gold hover:text-ink transition-colors cursor-pointer">
                                Reservar →
                            </button>
                        </div>
                    </div>

                    <div class="border border-gold/60 bg-olive p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-white">
                        <div>
                            <div class="flex items-center gap-2.5 mb-1">
                                <h3 class="font-serif text-xl text-white">Head Spa Oásis</h3>
                                <span class="font-sans text-[0.52rem] tracking-[0.25em] uppercase bg-gold/20 text-gold-light px-2.5 py-0.5">Completo</span>
                            </div>
                            <p class="font-sans text-[0.78rem] text-white/75 font-light leading-relaxed">
                                Escalda pés, massagem relaxante, spa facial e hidratação capilar em um ritual sofisticado do início ao fim.
                            </p>
                        </div>
                        <div class="sm:text-right shrink-0 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                            <span class="font-serif text-2xl text-gold-light font-medium">R$ 250,00</span>
                            <button type="button" data-select-service="Head Spa Oásis — R$ 250,00" class="font-sans text-[0.58rem] tracking-[0.28em] uppercase text-gold-light hover:text-white transition-colors cursor-pointer">
                                Reservar →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════ MENU COMPLETO DE SERVIÇOS, PACOTES & COMBOS ══════════════════════ --}}
<section id="servicos" class="py-24 md:py-36 bg-cream">
    <div class="max-w-7xl mx-auto px-6 md:px-14">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="reveal font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">— Portfólio Oficial &amp; Valores —</p>
            <div class="gold-line w-14 mb-7 mx-auto"></div>
            <h2 class="reveal font-serif font-light leading-[1.06] mb-5 text-4xl md:text-5xl text-ink">
                Relaxe e Curta <em class="italic">seu Momento.</em>
            </h2>
            <p class="reveal font-sans text-[0.88rem] text-ink-light font-light leading-[1.85]">
                Escolha entre serviços avulsos, pacotes econômicos, protocolos de Head Spa, Photon Dome, combos potencializadores ou experiências personalizadas.
            </p>
        </div>

        {{-- Category Filter Tabs --}}
        <div class="flex flex-wrap items-center justify-center gap-2.5 mb-12" role="tablist" aria-label="Filtrar serviços por categoria">
            @php
                $tabs = [
                    'todos'     => 'Todos',
                    'avulsos'   => 'Serviços Avulsos',
                    'headspa'   => 'Head Spa',
                    'pacotes'   => 'Pacotes',
                    'photon'    => 'Photon Dome',
                    'combos'    => 'Combos',
                    'especiais' => 'Spa Noiva & Personalizados',
                ];
            @endphp
            @foreach($tabs as $key => $label)
                <button type="button"
                        role="tab"
                        aria-selected="{{ $key === 'todos' ? 'true' : 'false' }}"
                        data-filter="{{ $key }}"
                        class="filter-tab {{ $key === 'todos' ? 'active' : '' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Services Grid --}}
        <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($catalog as $item)
                @php
                    $isDark = !empty($item['dark']);
                    $isFeatured = !empty($item['featured']);
                    $selectValue = $item['name'] . ' — ' . $item['price'];
                @endphp
                <article data-category="{{ $item['cat'] }}"
                         class="service-card flex flex-col justify-between p-7 md:p-8 {{ $isDark ? 'bg-olive text-white border-olive' : ($isFeatured ? 'bg-white border-gold/60' : 'bg-white') }}">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-5">
                            <span class="font-sans text-[0.55rem] tracking-[0.32em] uppercase {{ $isDark ? 'text-gold-light' : 'text-gold' }}">
                                {{ $item['catLabel'] }}
                            </span>
                            <span class="font-sans text-[0.56rem] tracking-[0.14em] uppercase px-2.5 py-1 {{ $isDark ? 'bg-white/10 text-white/80' : 'bg-sand text-ink-light' }}">
                                {{ $item['badge'] }}
                            </span>
                        </div>
                        <h3 class="font-serif text-[1.55rem] font-normal leading-snug mb-3 {{ $isDark ? 'text-white' : 'text-ink' }}">
                            {{ $item['name'] }}
                        </h3>
                        <p class="font-sans text-[0.8rem] font-light leading-[1.8] mb-7 {{ $isDark ? 'text-white/75' : 'text-ink-light' }}">
                            {{ $item['desc'] }}
                        </p>
                    </div>
                    <div class="flex items-end justify-between gap-4 pt-5 border-t {{ $isDark ? 'border-white/15' : 'border-line' }}">
                        <div>
                            <span class="font-serif text-2xl font-medium block leading-none {{ $isDark ? 'text-gold-light' : 'text-olive' }}">
                                {{ $item['price'] }}
                            </span>
                            <span class="font-sans text-[0.65rem] {{ $isDark ? 'text-white/55' : 'text-ink-light/80' }} mt-1 block">
                                {{ $item['unit'] }}
                            </span>
                        </div>
                        <button type="button"
                                data-select-service="{{ $selectValue }}"
                                class="font-sans text-[0.6rem] tracking-[0.28em] uppercase {{ $isDark ? 'text-gold-light hover:text-white' : 'text-ink-soft hover:text-gold' }} transition-colors cursor-pointer pb-0.5">
                            Reservar →
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════ PHOTON DOME & TERAPIAS INTEGRADAS ══════════════════════ --}}
<section id="photon-dome" class="relative py-24 md:py-36 bg-olive text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 md:px-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

            <div class="lg:col-span-7 reveal-left">
                <p class="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold-light mb-4">— Tecnologia Terapêutica · Infravermelho Longo —</p>
                <div class="h-px bg-gold/40 w-14 mb-7"></div>
                <h2 class="font-serif font-light text-white leading-[1.06] mb-6 text-4xl md:text-5xl">
                    Photon Dome: <em class="italic text-gold-light">Detox,</em> Metabolismo &amp; Alívio Profundo.
                </h2>
                <p class="font-sans text-[0.88rem] text-white/75 font-light leading-[1.9] mb-8">
                    Descubra os benefícios da tecnologia <strong class="text-white font-normal">Photon Dome</strong> para desintoxicação corporal,
                    aceleração do metabolismo e relaxamento profundo — potencializada quando combinada a massagem manual ou roller modelador.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-9">
                    @foreach([
                        'Desintoxicação corporal e desinflamação',
                        'Estímulo do metabolismo e queima calórica',
                        'Melhora da circulação sanguínea',
                        'Alívio de tensões e dores musculares',
                        'Melhora na aparência e firmeza da pele',
                        'Relaxamento corporal profundo',
                    ] as $benefit)
                        <div class="flex items-start gap-3">
                            <span class="text-gold-light text-[0.65rem] mt-1 shrink-0" aria-hidden="true">✦</span>
                            <span class="font-sans text-[0.82rem] text-white/85 font-light">{{ $benefit }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="button" data-select-service="Photon Dome · Sessão Avulsa — R$ 80,00" class="btn-gold-solid cursor-pointer">
                        Avulsa · R$ 80
                    </button>
                    <button type="button" data-select-service="Photon Dome · Pacote 4 Sessões — R$ 280,00" class="btn-outline-light cursor-pointer">
                        4 Sessões · R$ 280
                    </button>
                    <button type="button" data-select-service="Photon Dome · Pacote 8 Sessões — R$ 480,00" class="btn-outline-light cursor-pointer">
                        8 Sessões · R$ 480
                    </button>
                </div>
            </div>

            <div class="lg:col-span-5 reveal-right space-y-5">
                <div class="ancestor-card p-6 md:p-7">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-serif text-xl text-white">Photon Dome + Roller</h3>
                        <span class="font-serif text-xl text-gold-light">R$ 380,00</span>
                    </div>
                    <p class="font-sans text-[0.62rem] tracking-[0.25em] uppercase text-gold-light/80 mb-2">Combo 04 sessões</p>
                    <p class="font-sans text-[0.78rem] text-white/70 font-light leading-relaxed">
                        Ação modeladora para contornos definidos, gordura localizada e melhora da aparência da pele e celulite.
                    </p>
                </div>

                <div class="ancestor-card p-6 md:p-7">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-serif text-xl text-white">Photon Dome + Massagem Manual</h3>
                        <span class="font-serif text-xl text-gold-light">R$ 500,00</span>
                    </div>
                    <p class="font-sans text-[0.62rem] tracking-[0.25em] uppercase text-gold-light/80 mb-2">Combo 04 sessões</p>
                    <p class="font-sans text-[0.78rem] text-white/70 font-light leading-relaxed">
                        Combinação perfeita para relaxamento profundo e eliminação de toxinas.
                    </p>
                </div>

                <div class="ancestor-card p-6 md:p-7">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-serif text-xl text-white">Drenagem Corporal + Facial</h3>
                        <span class="font-serif text-xl text-gold-light">R$ 400,00</span>
                    </div>
                    <p class="font-sans text-[0.62rem] tracking-[0.25em] uppercase text-gold-light/80 mb-2">Combo 04 sessões</p>
                    <p class="font-sans text-[0.78rem] text-white/70 font-light leading-relaxed">
                        Redução de inchaço, retenção de líquidos, linhas de expressão e hidratação profunda em uma única sessão.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════ EXPERIÊNCIAS SENSORIAIS (ESCALDA PÉS, MASSAGENS & AROMATERAPIA) ══════════════════════ --}}
<section class="py-24 md:py-32 bg-sand overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 md:px-14">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
            <article class="bg-white border border-line overflow-hidden reveal d1 flex flex-col">
                <div class="img-zoom h-64">
                    <img src="/images/opt/escalda-pes.webp" alt="Escalda Pés com ervas e flores no Espaço Mariana Ribas" width="960" height="1664" loading="lazy" decoding="async" class="w-full h-full object-cover object-center" />
                </div>
                <div class="p-7 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-gold mb-2">A partir de R$ 40,00</p>
                        <h3 class="font-serif text-2xl text-ink mb-3">Escalda Pés</h3>
                        <p class="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                            Um momento de puro carinho para seus pés — a porta de entrada para um relaxamento completo.
                            Disponível na versão Simples (R$ 40) ou com Massagem de Velas Quentes (R$ 50).
                        </p>
                    </div>
                    <button type="button" data-select-service="Escalda Pés com Velas — R$ 50,00" class="mt-6 text-left font-sans text-[0.6rem] tracking-[0.28em] uppercase text-olive hover:text-gold transition-colors cursor-pointer">
                        Agendar Escalda Pés →
                    </button>
                </div>
            </article>

            <article class="bg-white border border-line overflow-hidden reveal d2 flex flex-col">
                <div class="img-zoom h-64">
                    <img src="/images/opt/massagem.webp" alt="Massagem terapêutica relaxante e liberação miofascial" width="900" height="1600" loading="lazy" decoding="async" class="w-full h-full object-cover object-center" />
                </div>
                <div class="p-7 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-gold mb-2">Alívio &amp; Bem-Estar</p>
                        <h3 class="font-serif text-2xl text-ink mb-3">Massagens &amp; Liberação</h3>
                        <p class="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                            Da Quick Massage (R$ 50) à Massagem Relaxante (R$ 100), Velas Quentes (R$ 120) e Liberação Miofascial com ventosa (R$ 120),
                            cada protocolo dissolve tensões e renova sua energia.
                        </p>
                    </div>
                    <button type="button" data-select-service="Massagem Relaxante — R$ 100,00" class="mt-6 text-left font-sans text-[0.6rem] tracking-[0.28em] uppercase text-olive hover:text-gold transition-colors cursor-pointer">
                        Agendar Massagem →
                    </button>
                </div>
            </article>

            <article class="bg-white border border-line overflow-hidden reveal d3 flex flex-col">
                <div class="img-zoom h-64">
                    <img src="/images/opt/aromaterapia.webp" alt="Óleos essenciais puros utilizados nas sessões do Espaço Mariana Ribas" width="720" height="1280" loading="lazy" decoding="async" class="w-full h-full object-cover object-center" />
                </div>
                <div class="p-7 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-gold mb-2">Sob Medida</p>
                        <h3 class="font-serif text-2xl text-ink mb-3">Spa Noiva &amp; Vale-Presente</h3>
                        <p class="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                            Seu momento de relaxamento antes do SIM ou um presente inesquecível para quem você ama.
                            Personalize combinações exclusivas com aromaterapia e protocolos sob medida.
                        </p>
                    </div>
                    <button type="button" data-select-service="Spa Noiva — Sob Orçamento" class="mt-6 text-left font-sans text-[0.6rem] tracking-[0.28em] uppercase text-olive hover:text-gold transition-colors cursor-pointer">
                        Solicitar Orçamento →
                    </button>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- ══════════════════════ GALERIA ══════════════════════ --}}
<section id="galeria" class="py-24 md:py-32 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 md:px-14 mb-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div>
                <p class="reveal font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">— Nosso Espaço —</p>
                <div class="gold-line w-14 mb-5"></div>
                <h2 class="reveal font-serif font-light leading-[1.06] text-4xl md:text-5xl text-ink">
                    Cuidado em <em class="italic">Cada Detalhe.</em>
                </h2>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <button id="gallery-prev" type="button" aria-label="Slide anterior" class="w-11 h-11 border border-line flex items-center justify-center text-ink-light text-sm hover:border-gold hover:text-gold transition-all duration-300 cursor-pointer">←</button>
                <button id="gallery-next" type="button" aria-label="Próximo slide"  class="w-11 h-11 border border-line flex items-center justify-center text-ink-light text-sm hover:border-gold hover:text-gold transition-all duration-300 cursor-pointer">→</button>
            </div>
        </div>
    </div>

    <div class="overflow-hidden">
        <div id="gallery-track" class="gallery-track">
            <div class="gallery-slide px-6 md:px-14">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 h-64 sm:h-80 md:h-[430px]">
                    <div class="img-zoom col-span-1 md:col-span-2">
                        <img src="/images/opt/hero-spa.webp" alt="Mariana Ribas realizando atendimento de Head Spa" width="720" height="1280" loading="lazy" decoding="async" class="w-full h-full object-cover object-center" />
                    </div>
                    <div class="img-zoom">
                        <img src="/images/opt/headspa-dark.webp" alt="Massagem craniana relaxante no Head Spa" width="900" height="1655" loading="lazy" decoding="async" class="w-full h-full object-cover object-center" />
                    </div>
                </div>
            </div>
            <div class="gallery-slide px-6 md:px-14">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 h-64 sm:h-80 md:h-[430px]">
                    <div class="img-zoom">
                        <img src="/images/opt/headspa-halo.webp" alt="Arco de água termal dourado do Head Spa" width="720" height="1280" loading="lazy" decoding="async" class="w-full h-full object-cover object-top" />
                    </div>
                    <div class="img-zoom col-span-1 md:col-span-2">
                        <img src="/images/opt/headspa-client.webp" alt="Experiência sensorial de Head Spa" width="900" height="1600" loading="lazy" decoding="async" class="w-full h-full object-cover object-top" />
                    </div>
                </div>
            </div>
            <div class="gallery-slide px-6 md:px-14">
                <div class="grid grid-cols-3 gap-3 h-64 sm:h-80 md:h-[430px]">
                    <div class="img-zoom">
                        <img src="/images/opt/aromaterapia.webp" alt="Óleos essenciais terapêuticos" width="720" height="1280" loading="lazy" decoding="async" class="w-full h-full object-cover" />
                    </div>
                    <div class="img-zoom">
                        <img src="/images/opt/massagem.webp" alt="Massagem terapêutica cervical" width="900" height="1600" loading="lazy" decoding="async" class="w-full h-full object-cover object-center" />
                    </div>
                    <div class="img-zoom">
                        <img src="/images/opt/escalda-pes.webp" alt="Escalda pés com ervas e flores medicinais" width="960" height="1664" loading="lazy" decoding="async" class="w-full h-full object-cover" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center gap-2.5 mt-8">
        <button type="button" class="gallery-dot active" aria-label="Ir para slide 1"></button>
        <button type="button" class="gallery-dot" aria-label="Ir para slide 2"></button>
        <button type="button" class="gallery-dot" aria-label="Ir para slide 3"></button>
    </div>
</section>

{{-- ══════════════════════ MANUAL DE ATENDIMENTO, PAGAMENTO & POLÍTICA ══════════════════════ --}}
<section id="politica" class="py-24 md:py-32 bg-cream border-t border-line">
    <div class="max-w-7xl mx-auto px-6 md:px-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <div class="lg:col-span-5 reveal-left">
                <p class="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold mb-4">— Manual de Atendimento —</p>
                <div class="gold-line w-14 mb-7"></div>
                <h2 class="font-serif font-light leading-[1.06] mb-6 text-4xl md:text-5xl text-ink">
                    Termos de <em class="italic">Agendamento</em> &amp; Pagamento.
                </h2>
                <p class="font-sans text-[0.86rem] text-ink-light font-light leading-[1.85] mb-8">
                    Para garantir a exclusividade do espaço, a preparação personalizada e o respeito ao horário de cada cliente,
                    trabalhamos com políticas transparentes e simples.
                </p>

                {{-- Formas de Pagamento --}}
                <div class="bg-white border border-line p-6 mb-5">
                    <p class="font-sans text-[0.6rem] tracking-[0.35em] uppercase text-gold mb-4">Formas de Pagamento</p>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach(['PIX', 'Dinheiro', 'Cartão de Débito', 'Cartão de Crédito'] as $pay)
                            <span class="font-sans text-xs text-ink-soft bg-sand px-3.5 py-2 border border-line">{{ $pay }}</span>
                        @endforeach
                    </div>
                </div>

                {{-- Prazos --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white border border-line p-5">
                        <p class="font-serif text-3xl text-olive font-light leading-none mb-2">30 dias</p>
                        <p class="font-sans text-[0.68rem] uppercase tracking-[0.18em] text-ink-light">Validade de Vouchers</p>
                    </div>
                    <div class="bg-white border border-line p-5">
                        <p class="font-serif text-3xl text-olive font-light leading-none mb-2">40 dias</p>
                        <p class="font-sans text-[0.68rem] uppercase tracking-[0.18em] text-ink-light">Prazo de Pacotes</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 reveal-right grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white border border-line p-6">
                    <p class="font-sans text-[0.6rem] tracking-[0.32em] uppercase text-gold mb-2">01 · Reserva de Horário</p>
                    <h3 class="font-serif text-xl text-ink mb-2">Sinal de 40%</h3>
                    <p class="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                        A confirmação do agendamento ocorre mediante pagamento antecipado de 40% do valor total do procedimento,
                        descontado integralmente no dia do atendimento.
                    </p>
                </div>

                <div class="bg-white border border-line p-6">
                    <p class="font-sans text-[0.6rem] tracking-[0.32em] uppercase text-gold mb-2">02 · Remarcações</p>
                    <h3 class="font-serif text-xl text-ink mb-2">Mínimo 24h Antes</h3>
                    <p class="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                        Solicitações de remarcação feitas com pelo menos 24 horas de antecedência mantêm a transferência integral do sinal
                        para a nova data combinada.
                    </p>
                </div>

                <div class="bg-white border border-line p-6">
                    <p class="font-sans text-[0.6rem] tracking-[0.32em] uppercase text-gold mb-2">03 · Cancelamentos</p>
                    <h3 class="font-serif text-xl text-ink mb-2">Falta ou Aviso Tardio</h3>
                    <p class="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                        Cancelamentos ou remarcações com menos de 24 horas de antecedência, bem como ausência sem aviso prévio,
                        resultam na perda do sinal de reserva.
                    </p>
                </div>

                <div class="bg-white border border-line p-6">
                    <p class="font-sans text-[0.6rem] tracking-[0.32em] uppercase text-gold mb-2">04 · Pontualidade</p>
                    <h3 class="font-serif text-xl text-ink mb-2">Tolerância de 10 min</h3>
                    <p class="font-sans text-[0.8rem] text-ink-light font-light leading-[1.8]">
                        Trabalhamos com tolerância de até 10 minutos de atraso. Atrasos superiores podem reduzir o tempo da sessão
                        para preservar a agenda das demais clientes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

</main>

{{-- ══════════════════════ FOOTER / AGENDAMENTO ══════════════════════ --}}
<footer id="agendamento" class="bg-ink py-24 md:py-32 text-white">
    <div class="max-w-7xl mx-auto px-6 md:px-14">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24">

            <div class="reveal-left">
                <p class="font-sans text-[0.62rem] tracking-[0.48em] uppercase text-gold-light mb-4">— Agendamento &amp; Contato —</p>
                <div class="h-px bg-gold/30 w-14 mb-7"></div>
                <h2 class="font-serif font-light text-white leading-[1.06] mb-6 text-4xl md:text-5xl">
                    Reserve <em class="italic text-gold-light">Sua Experiência.</em>
                </h2>
                <p class="font-sans text-[0.88rem] text-white/65 font-light leading-[1.9] mb-10">
                    Preencha o formulário ao lado para iniciar seu atendimento direto no WhatsApp com todos os detalhes escolhidos,
                    ou fale conosco pelos canais abaixo.
                </p>

                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <span class="text-gold-light text-[0.65rem] mt-1 shrink-0" aria-hidden="true">◆</span>
                        <div>
                            <p class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/45 mb-1">WhatsApp</p>
                            <a href="{{ $whatsappDefault }}" target="_blank" rel="noopener noreferrer" class="font-sans text-[0.95rem] text-white/90 hover:text-gold-light transition-colors">
                                (34) 99103-0026
                            </a>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-gold-light text-[0.65rem] mt-1 shrink-0" aria-hidden="true">◆</span>
                        <div>
                            <p class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/45 mb-1">Instagram</p>
                            <a href="https://www.instagram.com/marianaribas.spa/" target="_blank" rel="noopener noreferrer" class="font-sans text-[0.95rem] text-white/90 hover:text-gold-light transition-colors">
                                @marianaribas.spa
                            </a>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-gold-light text-[0.65rem] mt-1 shrink-0" aria-hidden="true">◆</span>
                        <div>
                            <p class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/45 mb-1">Endereço</p>
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="font-sans text-[0.92rem] text-white/85 hover:text-gold-light transition-colors leading-relaxed block">
                                Rua Padre Lafaiete, 646 — Centro<br>
                                Araguari - MG · CEP 38440-220
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="reveal-right">
                <form id="appointment-form" data-whatsapp="{{ $whatsappNumber }}" class="space-y-7" novalidate>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-7">
                        <div>
                            <label for="f-name" class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2">Seu nome *</label>
                            <input id="f-name" type="text" name="name" required autocomplete="name" placeholder="Digite seu nome completo" class="form-input" />
                        </div>
                        <div>
                            <label for="f-phone" class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2">Seu WhatsApp</label>
                            <input id="f-phone" type="tel" name="phone" autocomplete="tel" placeholder="(34) 99999-9999" class="form-input" />
                        </div>
                    </div>

                    <div>
                        <label for="f-service" class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2">Serviço, pacote ou combo *</label>
                        <select id="f-service" name="service" required class="form-input">
                            <option value="" disabled selected>Selecione uma opção</option>
                            <optgroup label="Head Spa">
                                <option>Head Spa Expresso Nutre — R$ 150,00</option>
                                <option>Head Spa Essência — R$ 200,00</option>
                                <option>Head Spa Oásis — R$ 250,00</option>
                            </optgroup>
                            <optgroup label="Serviços Avulsos">
                                <option>Spa Facial — R$ 120,00</option>
                                <option>Liberação Miofascial — R$ 120,00</option>
                                <option>Drenagem Facial — R$ 80,00</option>
                                <option>Drenagem Linfática — R$ 80,00</option>
                                <option>Massagem Relaxante — R$ 100,00</option>
                                <option>Massagem com Velas Quentes — R$ 120,00</option>
                                <option>Quick Massage — R$ 50,00</option>
                                <option>Escalda Pés Simples — R$ 40,00</option>
                                <option>Escalda Pés com Velas — R$ 50,00</option>
                                <option>Spa Banho Gold — R$ 150,00</option>
                            </optgroup>
                            <optgroup label="Pacotes">
                                <option>Pacote 4 Sessões · Drenagem Linfática — R$ 260,00</option>
                                <option>Pacote 8 Sessões · Drenagem Linfática — R$ 480,00</option>
                                <option>Pacote 4 Sessões · Liberação Miofascial — R$ 300,00</option>
                            </optgroup>
                            <optgroup label="Photon Dome">
                                <option>Photon Dome · Sessão Avulsa — R$ 80,00</option>
                                <option>Photon Dome · Pacote 4 Sessões — R$ 280,00</option>
                                <option>Photon Dome · Pacote 8 Sessões — R$ 480,00</option>
                            </optgroup>
                            <optgroup label="Combos Potencializadores (4 sessões)">
                                <option>Photon Dome + Roller — R$ 380,00</option>
                                <option>Photon Dome + Massagem Manual — R$ 500,00</option>
                                <option>Drenagem Corporal + Facial — R$ 400,00</option>
                            </optgroup>
                            <optgroup label="Experiências Personalizadas">
                                <option>Spa Noiva — Sob Orçamento</option>
                                <option>Personalize seu Combo — Sob Consulta</option>
                            </optgroup>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-7">
                        <div>
                            <label for="f-date" class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2">Data preferida</label>
                            <input id="f-date" type="date" name="date" class="form-input" />
                        </div>
                        <div>
                            <label for="f-period" class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2">Período preferido</label>
                            <select id="f-period" name="period" class="form-input">
                                <option value="">Qualquer período</option>
                                <option>Manhã</option>
                                <option>Tarde</option>
                                <option>Final da tarde / Noite</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="f-notes" class="font-sans text-[0.58rem] tracking-[0.35em] uppercase text-white/55 block mb-2">Observações (opcional)</label>
                        <input id="f-notes" type="text" name="notes" placeholder="Ex.: Vale-presente, combo personalizado ou dúvidas" class="form-input" />
                    </div>

                    <p id="form-feedback" class="hidden font-sans text-xs text-gold-light" role="status" aria-live="polite"></p>

                    <button type="submit" id="submit-btn" class="btn-gold-solid w-full text-center py-4 cursor-pointer">
                        Enviar pelo WhatsApp →
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-20 pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-center md:text-left">
                <p class="font-serif text-base text-white/80 tracking-[0.28em] uppercase font-light">Espaço Mariana Ribas</p>
                <p class="font-sans text-[0.52rem] tracking-[0.45em] uppercase text-gold-light/70 mt-1">Saúde Corporal · Araguari — MG</p>
            </div>
            <p class="font-sans text-[0.65rem] text-white/40 tracking-wider text-center md:text-right">
                © {{ date('Y') }} Espaço Mariana Ribas Saúde Corporal. Todos os direitos reservados.
            </p>
        </div>
    </div>
</footer>

{{-- Floating WhatsApp Button --}}
<a href="{{ $whatsappDefault }}"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Conversar no WhatsApp com o Espaço Mariana Ribas"
   class="whatsapp-float fixed bottom-5 right-5 z-40 flex items-center gap-2.5 bg-olive text-white border border-gold/50 px-4 py-3 shadow-xl hover:bg-gold hover:text-ink transition-all duration-300">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12.03 2C6.51 2 2.02 6.49 2.02 12c0 1.77.46 3.49 1.34 5.01L2 22l5.12-1.34A9.96 9.96 0 0 0 12.03 22C17.55 22 22 17.51 22 12S17.55 2 12.03 2Zm5.82 14.12c-.25.7-1.45 1.34-2 1.42-.52.08-1.18.11-1.91-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5.01-4.38-5.16-4.58-.15-.2-1.23-1.64-1.23-3.13 0-1.49.78-2.22 1.06-2.52.28-.3.6-.38.8-.38h.58c.19 0 .44-.07.69.53.25.6.86 2.09.93 2.24.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.31.31-.13.61.18.3.79 1.31 1.7 2.12 1.17 1.04 2.16 1.37 2.46 1.52.3.15.48.13.66-.08.18-.2.75-.88.95-1.18.2-.3.4-.25.68-.15.28.1 1.76.83 2.06.98.3.15.5.23.58.35.08.13.08.73-.17 1.43Z"/>
    </svg>
    <span class="hidden sm:inline font-sans text-[0.62rem] tracking-[0.25em] uppercase">WhatsApp</span>
</a>

</body>
</html>
