<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#171613">
    <meta name="description" content="Borges Costa Advogados: orientação e defesa jurídica em Direito de Trânsito. Atuação em multas, CNH, Lei Seca, suspensão e processos administrativos.">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="Borges Costa Advogados">
    <meta property="og:title" content="Borges Costa Advogados | Direito de Trânsito">
    <meta property="og:description" content="Atuação estratégica e atendimento próximo em Direito de Trânsito.">
    <meta property="og:image" content="{{ url('/images/hero/advogada-retrato.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <title>Borges Costa Advogados | Direito de Trânsito</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/logo-bc-mark.png') }}">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="{{ asset('images/hero/advogada-retrato.jpg') }}" fetchpriority="high">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "LegalService",
            "name": "Borges Costa Advogados",
            "url": {{ \Illuminate\Support\Js::from(url('/')) }},
            "description": "Escritório de advocacia com atuação em Direito de Trânsito, incluindo defesa de multas, processos de suspensão e cassação da CNH e Lei Seca.",
            "sameAs": ["https://www.instagram.com/borgescosta25/"],
            "knowsAbout": ["Direito de Trânsito", "Direito de Família", "Defesa de multas", "Processo de suspensão da CNH", "Lei Seca"]
        }
    </script>
</head>
<body>
    <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
    <div class="topline"><div class="container topline-inner"><span>Atuação dedicada em Direito de Trânsito</span><a href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Acompanhe nosso trabalho <span aria-hidden="true">↗</span></a></div></div>
    <header class="site-header" id="inicio">
        <div class="container nav-wrap">
            <a class="brand brand-official" href="#inicio" aria-label="Borges Costa Advogados, início">
                <img class="brand-logo-mark" src="{{ asset('images/brand/logo-bc-mark.png') }}" alt="" width="44" height="44" decoding="async">
                <img class="brand-logo-wordmark" src="{{ asset('images/brand/logo-wordmark.png') }}" alt="Borges Costa Advogados" width="168" height="36" decoding="async">
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Abrir menu"><span></span><span></span></button>
            <nav class="main-nav" id="main-nav" aria-label="Navegação principal">
                <a href="#atuacao">Atuação</a><a href="#equipe">Equipe</a><a href="#avaliacoes">Avaliações</a><a href="#sobre">O escritório</a><a href="#contato">Contato</a>
                <a class="nav-cta" href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Fale com a equipe <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>

    <main id="conteudo">
        <section class="hero" aria-labelledby="hero-title" data-hero-showcase>
            <div class="hero-backdrop" aria-hidden="true"></div>
            <div class="container hero-content">
                <div class="hero-grid">
                    <div class="hero-copy">
                        <p class="eyebrow eyebrow-light"><span></span> BORGES COSTA ADVOGADOS</p>
                        <h1 id="hero-title">Seu direito de dirigir merece <em>uma defesa à altura.</em></h1>
                        <p class="hero-lede">Orientação jurídica clara e atuação estratégica em Direito de Trânsito — com atenção a cada detalhe do seu caso.</p>
                        <div class="hero-actions">
                            <a class="button button-gold" href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Converse com a equipe <span aria-hidden="true">↗</span></a>
                            <a class="text-link text-link-light" href="#atuacao">Conheça nossa atuação <span aria-hidden="true">↓</span></a>
                        </div>
                        <div class="hero-note">
                            <span class="note-icon" aria-hidden="true">✳</span>
                            <span>Atendimento humano, análise responsável<br>e compromisso com a informação.</span>
                        </div>
                    </div>

                    <div class="hero-stage">
                        <div class="hero-frame">
                            <span class="hero-corner" aria-hidden="true"></span>
                            <div class="hero-media">
                                <figure class="hero-slide is-active" data-hero-slide="0" data-index="01 / 03" data-label="Direito de Trânsito">
                                    <img src="{{ asset('images/hero/advogada-retrato.jpg') }}" alt="Retrato editorial da advogada da Borges Costa Advogados no escritório" width="840" height="766" fetchpriority="high" decoding="async">
                                </figure>
                                <figure class="hero-slide" data-hero-slide="1" data-index="02 / 03" data-label="Atuação Estratégica" aria-hidden="true">
                                    <img src="{{ asset('images/hero/socias-escritorio.jpg') }}" alt="Advogadas sócias da Borges Costa Advogados em mesa de atendimento no escritório" width="840" height="765" loading="lazy" decoding="async">
                                </figure>
                                <figure class="hero-slide" data-hero-slide="2" data-index="03 / 03" data-label="Presença & Confiança" aria-hidden="true">
                                    <img src="{{ asset('images/hero/socias-perfil.jpg') }}" alt="Retrato institucional das advogadas da Borges Costa Advogados" width="840" height="792" loading="lazy" decoding="async">
                                </figure>
                            </div>
                            <div class="hero-frame-veil" aria-hidden="true"></div>
                            <div class="hero-plate-meta" aria-live="polite">
                                <span class="hero-plate-index" data-hero-index>01 / 03</span>
                                <span class="caption-line" aria-hidden="true"></span>
                                <span class="hero-plate-label" data-hero-label>Direito de Trânsito</span>
                            </div>
                        </div>

                        <div class="hero-gallery" role="group" aria-label="Retratos do escritório Borges Costa Advogados">
                            <button class="hero-thumb is-active" type="button" data-hero-trigger="0" aria-pressed="true" aria-label="Exibir retrato 01: Direito de Trânsito">
                                <span class="hero-thumb-bar" aria-hidden="true"></span>
                                <img src="{{ asset('images/hero/advogada-retrato-thumb.jpg') }}" alt="" width="220" height="201" decoding="async">
                                <span class="hero-thumb-meta"><em>01</em><span>Retrato</span></span>
                            </button>
                            <button class="hero-thumb" type="button" data-hero-trigger="1" aria-pressed="false" aria-label="Exibir retrato 02: Atuação Estratégica">
                                <span class="hero-thumb-bar" aria-hidden="true"></span>
                                <img src="{{ asset('images/hero/socias-escritorio-thumb.jpg') }}" alt="" width="220" height="200" loading="lazy" decoding="async">
                                <span class="hero-thumb-meta"><em>02</em><span>Escritório</span></span>
                            </button>
                            <button class="hero-thumb" type="button" data-hero-trigger="2" aria-pressed="false" aria-label="Exibir retrato 03: Presença e Confiança">
                                <span class="hero-thumb-bar" aria-hidden="true"></span>
                                <img src="{{ asset('images/hero/socias-perfil-thumb.jpg') }}" alt="" width="220" height="207" loading="lazy" decoding="async">
                                <span class="hero-thumb-meta"><em>03</em><span>Presença</span></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-bottom-wrap">
                <div class="container hero-bottom">
                    <span>ESTRATÉGIA · PRESENÇA · CONFIANÇA</span>
                    <span>Atendimento próximo · análise individual</span>
                </div>
            </div>
        </section>

        <section class="intro section-pad" id="sobre">
            <div class="container intro-grid">
                <div class="section-label"><span class="eyebrow">NOSSA ESSÊNCIA</span><span class="gold-rule"></span><span class="label-number">01</span></div>
                <div class="intro-main"><h2>Firmeza na atuação.<br><em>Clareza em cada passo.</em></h2><p class="intro-lede">Uma questão no trânsito pode trazer dúvidas, prazos e consequências importantes. Nosso papel é ajudar você a entender o cenário e avaliar, com responsabilidade, os caminhos possíveis.</p><a class="under-link" href="#contato">Entenda como podemos ajudar <span aria-hidden="true">↗</span></a></div>
                <div class="intro-side"><span class="quote-mark">“</span><p>Advocacia próxima, com estratégia jurídica e respeito pela história de cada pessoa.</p><span class="side-line"></span><small>BORGES COSTA ADVOGADOS</small></div>
            </div>
        </section>

        <section class="practice showcase-section section-pad" id="atuacao" aria-labelledby="practice-title" data-bento-showcase>
            <div class="showcase-hex" aria-hidden="true"></div>

            <div class="container showcase-inner">
                <div class="showcase-head" data-reveal>
                    <div class="showcase-head-copy">
                        <p class="eyebrow eyebrow-light"><span></span> ADVOCACIA ESPECIALIZADA EM DIREITO DE TRÂNSITO</p>
                        <h2 id="practice-title">Atuação completa,<br><em>estratégia individual.</em></h2>
                    </div>
                    <div class="showcase-head-side">
                        <p>Defesa de condutores em autuações e processos de trânsito, com avaliação detalhada de cada caso e condução jurídica alinhada à legislação.</p>
                        <div class="showcase-filters" role="tablist" aria-label="Filtrar áreas de atuação">
                            <span class="filter-pill-indicator" aria-hidden="true"></span>
                            <button class="filter-tab is-active" type="button" role="tab" aria-selected="true" data-filter="all">Todas <span>06</span></button>
                            <button class="filter-tab" type="button" role="tab" aria-selected="false" data-filter="cnh">CNH &amp; Autuações <span>03</span></button>
                            <button class="filter-tab" type="button" role="tab" aria-selected="false" data-filter="judicial">Acidentes &amp; Judicial <span>03</span></button>
                        </div>
                    </div>
                </div>

                <div class="bento-grid" data-bento-grid>
                    <article class="bento-card bento-photo-hero span-7" data-bento-card data-tilt data-category="feature" data-reveal>
                        <div class="bento-photo-media">
                            <img src="{{ asset('images/hero/socias-escritorio.jpg') }}" alt="Advogadas da Borges Costa Advogados no escritório com obras de Direito de Trânsito" width="840" height="765" loading="lazy" decoding="async">
                        </div>
                        <div class="bento-photo-scrim" aria-hidden="true"></div>
                        <div class="bento-sheen" aria-hidden="true"></div>
                        <div class="bento-spotlight" aria-hidden="true"></div>
                        <div class="bento-photo-body">
                            <div class="bento-chip">
                                <span class="chip-dot" aria-hidden="true"></span>
                                <span>Análise Individualizada</span>
                            </div>
                            <h3>Atuação em <em>Direito de Trânsito</em></h3>
                            <p>Cada demanda é <strong>analisada de forma individual</strong>, considerando os detalhes da autuação e as <strong>possibilidades legais</strong> de atuação em cada etapa.</p>
                            <div class="bento-photo-foot">
                                <span>BORGES COSTA ADVOGADOS</span>
                                <span class="bento-rule" aria-hidden="true"></span>
                                <span>Condução técnica e ética</span>
                            </div>
                        </div>
                    </article>

                    <article class="bento-card bento-service span-5" data-bento-card data-tilt data-category="cnh" data-reveal>
                        <div class="bento-spotlight" aria-hidden="true"></div>
                        <span class="bento-corner-tl" aria-hidden="true"></span>
                        <div class="bento-top">
                            <span class="bento-num">01</span>
                            <span class="bento-tag">Autuação &amp; Defesa</span>
                            <span class="bento-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z"/><path d="M9.5 12.2l1.8 1.8 3.6-3.8"/></svg>
                            </span>
                        </div>
                        <div class="bento-body">
                            <h3>Lei Seca / Bafômetro</h3>
                            <p>Defesa em autuações da Lei Seca, com análise rigorosa do procedimento, dos registros lavrados e de possíveis irregularidades.</p>
                        </div>
                        <div class="bento-foot">
                            <a class="bento-link" href="https://wa.me/5534988352868?text=Ol%C3%A1%2C%20gostaria%20de%20orienta%C3%A7%C3%A3o%20sobre%20Lei%20Seca%20%2F%20Baf%C3%B4metro." target="_blank" rel="noopener noreferrer">Analisar meu caso <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>

                    <article class="bento-card bento-service span-4" data-bento-card data-tilt data-category="cnh" data-reveal>
                        <div class="bento-spotlight" aria-hidden="true"></div>
                        <span class="bento-corner-tl" aria-hidden="true"></span>
                        <div class="bento-top">
                            <span class="bento-num">02</span>
                            <span class="bento-tag">Habilitação</span>
                            <span class="bento-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="1.5"/><circle cx="8.5" cy="11.5" r="2"/><path d="M13 10h5M13 14h3.5"/></svg>
                            </span>
                        </div>
                        <div class="bento-body">
                            <h3>Suspensão ou Cassação da CNH</h3>
                            <p>Atuação em processos administrativos de risco à CNH, com acompanhamento estratégico em todas as fases.</p>
                        </div>
                        <div class="bento-foot">
                            <a class="bento-link" href="https://wa.me/5534988352868?text=Ol%C3%A1%2C%20preciso%20de%20orienta%C3%A7%C3%A3o%20sobre%20Suspens%C3%A3o%20ou%20Cassa%C3%A7%C3%A3o%20da%20CNH." target="_blank" rel="noopener noreferrer">Analisar meu caso <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>

                    <article class="bento-card bento-service span-4" data-bento-card data-tilt data-category="cnh" data-reveal>
                        <div class="bento-spotlight" aria-hidden="true"></div>
                        <span class="bento-corner-tl" aria-hidden="true"></span>
                        <div class="bento-top">
                            <span class="bento-num">03</span>
                            <span class="bento-tag">Recursos</span>
                            <span class="bento-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></svg>
                            </span>
                        </div>
                        <div class="bento-body">
                            <h3>Multas de Trânsito</h3>
                            <p>Análise de infrações e elaboração de recursos administrativos conforme os documentos e prazos de cada caso.</p>
                        </div>
                        <div class="bento-foot">
                            <a class="bento-link" href="https://wa.me/5534988352868?text=Ol%C3%A1%2C%20gostaria%20de%20orienta%C3%A7%C3%A3o%20sobre%20Multas%20de%20Tr%C3%A2nsito." target="_blank" rel="noopener noreferrer">Analisar meu caso <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>

                    <article class="bento-card bento-service span-4" data-bento-card data-tilt data-category="judicial" data-reveal>
                        <div class="bento-spotlight" aria-hidden="true"></div>
                        <span class="bento-corner-tl" aria-hidden="true"></span>
                        <div class="bento-top">
                            <span class="bento-num">04</span>
                            <span class="bento-tag">Colisões</span>
                            <span class="bento-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 8v4.2l2.8 1.8"/></svg>
                            </span>
                        </div>
                        <div class="bento-body">
                            <h3>Acidentes de Trânsito</h3>
                            <p>Orientação jurídica em colisões, com análise de responsabilidade e definição das medidas cabíveis.</p>
                        </div>
                        <div class="bento-foot">
                            <a class="bento-link" href="https://wa.me/5534988352868?text=Ol%C3%A1%2C%20preciso%20de%20orienta%C3%A7%C3%A3o%20sobre%20Acidentes%20de%20Tr%C3%A2nsito." target="_blank" rel="noopener noreferrer">Analisar meu caso <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>

                    <article class="bento-card bento-service span-4" data-bento-card data-tilt data-category="judicial" data-reveal>
                        <div class="bento-spotlight" aria-hidden="true"></div>
                        <span class="bento-corner-tl" aria-hidden="true"></span>
                        <div class="bento-top">
                            <span class="bento-num">05</span>
                            <span class="bento-tag">Indenizações</span>
                            <span class="bento-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M4 7h16M6 7l-2 6h4l-2-6zm12 0l-2 6h4l-2-6zM8 21h8"/></svg>
                            </span>
                        </div>
                        <div class="bento-body">
                            <h3>Conflitos com Seguradoras</h3>
                            <p>Suporte jurídico em negativas de cobertura e dificuldades no recebimento de indenizações devidas.</p>
                        </div>
                        <div class="bento-foot">
                            <a class="bento-link" href="https://wa.me/5534988352868?text=Ol%C3%A1%2C%20preciso%20de%20suporte%20em%20Conflitos%20com%20Seguradoras." target="_blank" rel="noopener noreferrer">Analisar meu caso <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>

                    <article class="bento-card bento-service span-4" data-bento-card data-tilt data-category="judicial" data-reveal>
                        <div class="bento-spotlight" aria-hidden="true"></div>
                        <span class="bento-corner-tl" aria-hidden="true"></span>
                        <div class="bento-top">
                            <span class="bento-num">06</span>
                            <span class="bento-tag">Esfera Completa</span>
                            <span class="bento-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18M5 10v8M10 10v8M14 10v8M19 10v8M3 20h18M12 3l9 5H3l9-5z"/></svg>
                            </span>
                        </div>
                        <div class="bento-body">
                            <h3>Defesa Administrativa e Judicial</h3>
                            <p>Atuação completa na defesa dos direitos do condutor, tanto na esfera administrativa quanto judicial.</p>
                        </div>
                        <div class="bento-foot">
                            <a class="bento-link" href="https://wa.me/5534988352868?text=Ol%C3%A1%2C%20gostaria%20de%20orienta%C3%A7%C3%A3o%20sobre%20Defesa%20Administrativa%20e%20Judicial." target="_blank" rel="noopener noreferrer">Analisar meu caso <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>

                    <article class="bento-card bento-photo-side span-4" data-bento-card data-tilt data-category="feature" data-reveal>
                        <div class="bento-photo-media">
                            <img src="{{ asset('images/hero/socias-perfil.jpg') }}" alt="Retrato das advogadas da Borges Costa Advogados" width="840" height="792" loading="lazy" decoding="async">
                        </div>
                        <div class="bento-photo-scrim bento-photo-scrim-soft" aria-hidden="true"></div>
                        <div class="bento-sheen" aria-hidden="true"></div>
                        <div class="bento-spotlight" aria-hidden="true"></div>
                        <div class="bento-photo-body bento-photo-side-body">
                            <span class="bento-side-kicker">PRESENÇA &amp; FIRMEZA</span>
                            <p>Atendimento próximo, clareza técnica e postura firme na proteção do seu direito de dirigir.</p>
                        </div>
                    </article>

                    <article class="bento-card bento-concierge span-12" data-bento-card data-category="always" data-reveal>
                        <div class="bento-spotlight" aria-hidden="true"></div>
                        <div class="concierge-portrait">
                            <img src="{{ asset('images/hero/advogada-retrato-thumb.jpg') }}" alt="Advogada Borges Costa Advogados disponível para atendimento" width="220" height="201" loading="lazy" decoding="async">
                            <span class="concierge-ring" aria-hidden="true"></span>
                        </div>
                        <div class="concierge-hours">
                            <div class="concierge-status" data-office-status>
                                <span class="status-pulse" aria-hidden="true"></span>
                                <span data-office-status-text>Horário de atendimento</span>
                            </div>
                            <h3>Segunda-feira à Sexta-feira</h3>
                            <p class="concierge-time">09:00h às 18:00h</p>
                        </div>
                        <div class="concierge-divider" aria-hidden="true"></div>
                        <div class="concierge-contacts">
                            <span class="concierge-label">CONTATO DIRETO · BORGES COSTA ADVOGADOS</span>
                            <div class="concierge-actions">
                                <a class="concierge-btn concierge-btn-gold" href="https://wa.me/5534988352868?text=Ol%C3%A1%2C%20gostaria%20de%20agendar%20uma%20orienta%C3%A7%C3%A3o%20em%20Direito%20de%20Tr%C3%A2nsito." target="_blank" rel="noopener noreferrer">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.5 7.5L3 20.5l1.6-5.2A8.5 8.5 0 1 1 21 11.5z"/><path d="M9.5 9.2c.3-.6.7-.6 1-.6h.4c.2 0 .4.1.5.4l.7 1.6c.1.3.1.5-.1.7l-.5.6c.6 1 1.4 1.8 2.4 2.4l.6-.5c.2-.2.5-.2.7-.1l1.6.7c.3.1.4.3.4.5v.4c0 .3 0 .7-.6 1-.6.3-1.8.4-3.7-.6-1.9-1-3.3-2.5-4.1-4.1-.8-1.6-.6-2.4-.3-2.4z"/></svg>
                                    <span><small>WhatsApp</small><strong>(34) 9 8835-2868</strong></span>
                                    <em aria-hidden="true">↗</em>
                                </a>
                                <a class="concierge-btn concierge-btn-glass" href="tel:+553434352868">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                                    <span><small>Telefone</small><strong>(34) 3435-2868</strong></span>
                                    <em aria-hidden="true">↗</em>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                <p class="practice-disclaimer" data-reveal>Cada situação exige análise individual. A atuação e as possibilidades dependem dos documentos, dos prazos e das circunstâncias específicas, sempre alinhadas à legislação vigente.</p>
            </div>
        </section>

        <section class="team-section section-pad" id="equipe" aria-labelledby="team-title">
            <div class="container">
                <div class="section-heading team-heading">
                    <div>
                        <p class="eyebrow"><span></span> NOSSA EQUIPE</p>
                        <h2 id="team-title">Especialistas à frente<br><em>do seu atendimento.</em></h2>
                    </div>
                    <p>Atuação próxima e técnica conduzida diretamente pelas sócias da Borges Costa Advogados, unindo especialização jurídica e escuta cuidadosa.</p>
                </div>

                <div class="team-grid">
                    <article class="team-card">
                        <div class="team-media">
                            <img src="{{ asset('images/equipe/rosana.jpg') }}" alt="Dra. Rosana, advogada especialista em Direito de Trânsito na Borges Costa Advogados" width="600" height="690" loading="lazy" decoding="async">
                            <span class="team-badge">Especialista em Direito de Trânsito</span>
                        </div>
                        <div class="team-body">
                            <div class="team-role-row">
                                <span class="team-index">01</span>
                                <span class="team-role">Sócia · Direito de Trânsito</span>
                            </div>
                            <h3>Dra. Rosana</h3>
                            <p>Especialista em <strong>Direito de Trânsito</strong>, dedicada à defesa estratégica de condutores em autuações da Lei Seca, suspensão ou cassação da CNH, multas, acidentes de trânsito e conflitos com seguradoras — nas esferas administrativa e judicial.</p>
                            <div class="team-tags">
                                <span>Lei Seca &amp; CNH</span>
                                <span>Recursos Administrativos</span>
                                <span>Defesa Judicial</span>
                            </div>
                            <a class="team-cta" href="https://wa.me/5534988352868?text=Ol%C3%A1%2C%20gostaria%20de%20falar%20com%20a%20Dra.%20Rosana%20sobre%20Direito%20de%20Tr%C3%A2nsito." target="_blank" rel="noopener noreferrer">Falar com a Dra. Rosana <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>

                    <article class="team-card">
                        <div class="team-media">
                            <img src="{{ asset('images/equipe/leticia.jpg') }}" alt="Dra. Letícia, advogada especialista em Direito de Família na Borges Costa Advogados" width="440" height="506" loading="lazy" decoding="async">
                            <span class="team-badge">Especialista em Direito de Família</span>
                        </div>
                        <div class="team-body">
                            <div class="team-role-row">
                                <span class="team-index">02</span>
                                <span class="team-role">Sócia · Direito de Família</span>
                            </div>
                            <h3>Dra. Letícia</h3>
                            <p>Especialista em <strong>Direito de Família</strong>, com atuação sensível, estratégica e resolutiva em divórcios, guarda e convivência, pensão alimentícia, partilha de bens e acordos familiares — unindo acolhimento humano e segurança jurídica.</p>
                            <div class="team-tags">
                                <span>Divórcio &amp; Partilha</span>
                                <span>Guarda &amp; Convivência</span>
                                <span>Pensão Alimentícia</span>
                            </div>
                            <a class="team-cta" href="https://wa.me/5534988352868?text=Ol%C3%A1%2C%20gostaria%20de%20falar%20com%20a%20Dra.%20Let%C3%ADcia%20sobre%20Direito%20de%20Fam%C3%ADlia." target="_blank" rel="noopener noreferrer">Falar com a Dra. Letícia <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="approach section-pad">
            <div class="container approach-grid">
                <div class="approach-image"><img src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1000&q=85" alt="Colunas clássicas em edifício institucional, referência à tradição jurídica" loading="lazy" decoding="async" width="1000" height="1200"><span class="image-stamp image-stamp-official"><img src="{{ asset('images/brand/logo-bc-mark.png') }}" alt="Borges Costa Advogados" width="40" height="40" loading="lazy" decoding="async"><small>ADVOGADOS</small></span></div>
                <div class="approach-copy"><p class="eyebrow">NOSSO JEITO DE ADVOGAR</p><h2>Estratégia com<br><em>olhar humano.</em></h2><p class="approach-lede">Acreditamos que uma boa orientação começa pela escuta. Analisamos cada situação com critério, explicamos os próximos passos em linguagem acessível e mantemos você informado durante o atendimento.</p>
                    <div class="approach-points"><div><span>01</span><p><strong>Escuta atenta</strong><small>Entendemos o contexto antes de orientar.</small></p></div><div><span>02</span><p><strong>Análise criteriosa</strong><small>Documentos e prazos avaliados caso a caso.</small></p></div><div><span>03</span><p><strong>Comunicação clara</strong><small>Você acompanha cada etapa com transparência.</small></p></div></div>
                    <a class="button button-dark" href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Conheça o escritório <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section class="process section-pad" aria-labelledby="process-title">
            <div class="container">
                <div class="section-heading process-heading"><div><p class="eyebrow">UM CAMINHO MAIS CLARO</p><h2 id="process-title">Do primeiro contato<br><em>à orientação jurídica.</em></h2></div><p>Um processo de atendimento pensado para que você saiba o que esperar e quais informações são importantes.</p></div>
                <div class="process-list"><article><span>01</span><div><h3>Conte o que aconteceu</h3><p>Compartilhe um resumo da situação e os documentos ou notificações que recebeu.</p></div></article><article><span>02</span><div><h3>Avaliamos o cenário</h3><p>A equipe analisa as informações disponíveis e identifica prazos e pontos relevantes.</p></div></article><article><span>03</span><div><h3>Receba orientação</h3><p>Você recebe explicações sobre os caminhos possíveis e os próximos passos, sem garantia de resultado.</p></div></article></div>
            </div>
        </section>

        <section class="reviews-section section-pad" id="avaliacoes" aria-labelledby="reviews-title">
            <div class="container">
                <div class="reviews-head">
                    <div>
                        <p class="eyebrow eyebrow-light"><span></span> QUEM CONFIA NO NOSSO TRABALHO</p>
                        <h2 id="reviews-title">Reconhecimento de quem<br><em>caminhou conosco.</em></h2>
                    </div>
                    <div class="reviews-summary">
                        <div class="reviews-score">
                            <strong>5,0</strong>
                            <div>
                                <div class="stars-row" aria-label="Avaliação 5 de 5 estrelas">
                                    <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                    <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                    <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                    <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                    <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                </div>
                                <span>Avaliações verificadas · Instagram</span>
                            </div>
                        </div>
                        <a class="reviews-ig-link" href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">@borgescosta25 <span aria-hidden="true">↗</span></a>
                    </div>
                </div>

                <div class="reviews-grid">
                    <article class="review-card">
                        <div class="review-top">
                            <div class="stars-row" aria-label="5 de 5 estrelas">
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                            </div>
                            <span class="review-area">Direito de Trânsito</span>
                        </div>
                        <blockquote>“Excelente atendimento da Borges Costa Advogados. A Dra. Rosana explicou cada etapa do meu processo de trânsito com muita clareza e transparência. Gratidão pelo profissionalismo e pela atenção desde o primeiro contato!”</blockquote>
                        <div class="review-author">
                            <span class="review-avatar review-avatar-photo"><img src="{{ asset('images/avaliacoes/joedson.jpg') }}" alt="Foto de perfil de Joedson Costa" width="120" height="120" loading="lazy" decoding="async"></span>
                            <div>
                                <strong>Joedson Costa</strong>
                                <a href="https://www.instagram.com/joedson8263/" target="_blank" rel="noopener noreferrer">@joedson8263</a>
                            </div>
                        </div>
                    </article>

                    <article class="review-card">
                        <div class="review-top">
                            <div class="stars-row" aria-label="5 de 5 estrelas">
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                            </div>
                            <span class="review-area">Direito de Família</span>
                        </div>
                        <blockquote>“Sou muito grata à Dra. Letícia e a toda a equipe da Borges Costa. Em um momento delicado de família, fui acolhida com respeito, sensibilidade e muita firmeza técnica. Recomendo de olhos fechados!”</blockquote>
                        <div class="review-author">
                            <span class="review-avatar review-avatar-photo"><img src="{{ asset('images/avaliacoes/idayana.jpg') }}" alt="Foto de perfil de Idayana Chiozini" width="120" height="120" loading="lazy" decoding="async"></span>
                            <div>
                                <strong>Idayana Chiozini</strong>
                                <a href="https://www.instagram.com/idayana__chiozini/" target="_blank" rel="noopener noreferrer">@idayana__chiozini</a>
                            </div>
                        </div>
                    </article>

                    <article class="review-card">
                        <div class="review-top">
                            <div class="stars-row" aria-label="5 de 5 estrelas">
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                            </div>
                            <span class="review-area">Direito de Trânsito</span>
                        </div>
                        <blockquote>“Atendimento diferenciado demais! A Dra. Rosana conduziu tudo com seriedade, agilidade nas informações e total comprometimento. Muito obrigado à advocacia pelo suporte impecável.”</blockquote>
                        <div class="review-author">
                            <span class="review-avatar review-avatar-initials" aria-hidden="true">PS</span>
                            <div>
                                <strong>Pedro Silva</strong>
                                <a href="https://www.instagram.com/peedrosilvabarber_/" target="_blank" rel="noopener noreferrer">@peedrosilvabarber_</a>
                            </div>
                        </div>
                    </article>

                    <article class="review-card">
                        <div class="review-top">
                            <div class="stars-row" aria-label="5 de 5 estrelas">
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                            </div>
                            <span class="review-area">Atendimento</span>
                        </div>
                        <blockquote>“Escritório sério, organizado e muito transparente. As advogadas passam segurança desde a primeira conversa e acompanham tudo de perto. Só tenho a agradecer pelo cuidado com o meu caso.”</blockquote>
                        <div class="review-author">
                            <span class="review-avatar review-avatar-initials" aria-hidden="true">MV</span>
                            <div>
                                <strong>Marcus Vinícius</strong>
                                <a href="https://www.instagram.com/marcusvinicius5161/" target="_blank" rel="noopener noreferrer">@marcusvinicius5161</a>
                            </div>
                        </div>
                    </article>

                    <article class="review-card">
                        <div class="review-top">
                            <div class="stars-row" aria-label="5 de 5 estrelas">
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                            </div>
                            <span class="review-area">Direito de Trânsito</span>
                        </div>
                        <blockquote>“Parabéns à Borges Costa Advogados e à Dra. Rosana pelo trabalho exemplar! Esclareceram todas as minhas dúvidas sobre CNH e multas sem enrolação. Profissionalismo nota mil!”</blockquote>
                        <div class="review-author">
                            <span class="review-avatar review-avatar-initials" aria-hidden="true">NN</span>
                            <div>
                                <strong>Nhew Neves</strong>
                                <a href="https://www.instagram.com/nhew.neves/" target="_blank" rel="noopener noreferrer">@nhew.neves</a>
                            </div>
                        </div>
                    </article>

                    <article class="review-card">
                        <div class="review-top">
                            <div class="stars-row" aria-label="5 de 5 estrelas">
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8-4.3-4.1 5.9-.9L10 1.5z"/></svg>
                            </div>
                            <span class="review-area">Direito de Família</span>
                        </div>
                        <blockquote>“Agradeço imensamente à Dra. Letícia e à equipe pelo olhar humano e pela dedicação em cada detalhe. Sentir que você tem advogadas preparadas e presentes faz toda a diferença!”</blockquote>
                        <div class="review-author">
                            <span class="review-avatar review-avatar-photo"><img src="{{ asset('images/avaliacoes/rebeca.jpg') }}" alt="Foto de perfil de Rebeca Guimarães" width="120" height="120" loading="lazy" decoding="async"></span>
                            <div>
                                <strong>Rebeca Guimarães</strong>
                                <a href="https://www.instagram.com/rebecca.ngd/" target="_blank" rel="noopener noreferrer">@rebecca.ngd</a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="insights section-pad" id="conteudos" aria-labelledby="insights-title">
            <div class="container">
                <div class="section-heading"><div><p class="eyebrow">INFORMAÇÃO QUE ORIENTA</p><h2 id="insights-title">Trânsito e direitos:<br><em>o que você precisa saber.</em></h2></div><a class="under-link" href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Mais conteúdos no Instagram <span aria-hidden="true">↗</span></a></div>
                <div class="insight-grid">
                    <article class="insight-card"><div class="insight-art art-one"><span>01 / CNH</span><strong>CNH<br>em risco?</strong><small>ENTENDA OS PRÓXIMOS PASSOS</small></div><div class="insight-meta"><span>HABILITAÇÃO</span><span>LEITURA · 4 MIN</span></div><h3>Recebeu uma notificação de suspensão da CNH?</h3><p>Veja quais informações conferir e por que observar os prazos é importante.</p><a href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Leia no Instagram <span aria-hidden="true">↗</span></a></article>
                    <article class="insight-card"><div class="insight-art art-two"><span>02 / MULTAS</span><strong>Notificação<br>de multa</strong><small>ATENÇÃO AOS DETALHES</small></div><div class="insight-meta"><span>INFRAÇÕES</span><span>LEITURA · 3 MIN</span></div><h3>O que observar ao receber uma multa de trânsito?</h3><p>Dados da autuação, prazos e documentos podem ser relevantes na análise.</p><a href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Leia no Instagram <span aria-hidden="true">↗</span></a></article>
                    <article class="insight-card"><div class="insight-art art-three"><span>03 / LEI SECA</span><strong>Informação<br>é proteção</strong><small>CONHEÇA SEUS DIREITOS</small></div><div class="insight-meta"><span>LEI SECA</span><span>LEITURA · 5 MIN</span></div><h3>Lei Seca: saiba como buscar orientação jurídica</h3><p>Entenda por que cada situação precisa ser analisada de forma individual.</p><a href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Leia no Instagram <span aria-hidden="true">↗</span></a></article>
                </div>
            </div>
        </section>

        <section class="faq section-pad" aria-labelledby="faq-title">
            <div class="container faq-grid"><div><p class="eyebrow">DÚVIDAS FREQUENTES</p><h2 id="faq-title">Respostas sem<br><em>juridiquês.</em></h2><p class="faq-intro">Se a sua dúvida não estiver aqui, fale com a equipe para receber uma orientação inicial.</p><a class="under-link" href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Enviar uma pergunta <span aria-hidden="true">↗</span></a></div>
                <div class="faq-list"><details><summary>Posso recorrer de uma multa de trânsito?<span aria-hidden="true">+</span></summary><p>Em muitos casos existem etapas administrativas para apresentação de defesa ou recurso. A possibilidade depende da notificação, dos prazos e das particularidades da autuação; uma análise individual é necessária.</p></details><details><summary>O que fazer ao receber notificação de suspensão da CNH?<span aria-hidden="true">+</span></summary><p>Confira a data de recebimento, os prazos indicados e os dados do processo. Reúna a notificação e documentos relacionados para que a situação possa ser avaliada.</p></details><details><summary>É possível analisar uma autuação da Lei Seca?<span aria-hidden="true">+</span></summary><p>Sim. O procedimento, os registros e as circunstâncias podem ser analisados por profissional habilitado. O resultado depende dos fatos e documentos de cada caso.</p></details><details><summary>O atendimento pode ser feito à distância?<span aria-hidden="true">+</span></summary><p>O primeiro contato pode ser iniciado pelos canais digitais. A possibilidade de conduzir o atendimento remotamente depende da natureza da demanda e da documentação necessária.</p></details></div>
            </div>
        </section>

        <section class="contact" id="contato"><div class="container contact-inner"><div><p class="eyebrow eyebrow-light">BORGES COSTA ADVOGADOS</p><h2>Informação é o<br>primeiro passo.</h2><p>Converse com a equipe e conte o que aconteceu. Vamos avaliar a melhor forma de orientar você.</p></div><a class="button button-gold contact-button" href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Inicie uma conversa <span aria-hidden="true">↗</span></a><span class="contact-watermark" aria-hidden="true">BC</span></div></section>
    </main>

    <footer class="site-footer"><div class="container footer-main"><a class="brand footer-brand footer-brand-official" href="#inicio" aria-label="Borges Costa Advogados, voltar ao início"><img class="footer-brand-logo" src="{{ asset('images/brand/logo-borges-costa.png') }}" alt="Borges Costa Advogados" width="150" height="87" loading="lazy" decoding="async"></a><p>Advocacia com estratégia,<br>presença e clareza.</p><nav aria-label="Links do rodapé"><a href="#atuacao">Áreas de atuação</a><a href="#equipe">Nossa equipe</a><a href="#avaliacoes">Avaliações</a><a href="https://www.instagram.com/borgescosta25/" target="_blank" rel="noopener noreferrer">Instagram ↗</a></nav><a class="back-top" href="#inicio">Voltar ao topo ↑</a></div><div class="container footer-bottom"><p>© {{ date('Y') }} Borges Costa Advogados. Todos os direitos reservados.</p><p>Conteúdo informativo. A análise e orientação dependem das circunstâncias de cada caso.</p></div></footer>
</body>
</html>
