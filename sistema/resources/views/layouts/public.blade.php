<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    @php
        $schoolName = \App\Models\Setting::getValue('school_name', 'Flow Up • CNI Centro de Formação Profissional');
        $schoolShort = \App\Models\Setting::getValue('school_short_name', 'Flow Up • CNI');
        $defaultTitle = \App\Models\Setting::getValue('seo_title', $schoolName.' — Cursos Profissionalizantes e Portal Acadêmico');
        $defaultDesc = \App\Models\Setting::getValue('seo_description', 'Cursos profissionalizantes com aulas presenciais semanais de 1h30, cronograma inteligente com feriados nacionais, apostilas exclusivas e portal para alunos, professores e pais.');
        $defaultKeywords = \App\Models\Setting::getValue('seo_keywords', 'escola profissionalizante, Flow Up, CNI, curso de informática, portal do aluno, acompanhamento escolar, cursos presenciais');
        $metaTitle = trim($__env->yieldContent('meta_title')) ?: $defaultTitle;
        $metaDesc = trim($__env->yieldContent('meta_description')) ?: $defaultDesc;
        $canonicalUrl = trim($__env->yieldContent('canonical_url')) ?: url()->current();
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="{{ $defaultKeywords }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta name="theme-color" content="#FFC727">

    <!-- Open Graph / Social SEO -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="{{ $schoolName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ asset('images/hero-classroom.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">

    <!-- Preconnect for fast Google Core Web Vitals -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('structured_data')
</head>
<body class="min-h-screen bg-[#FFC727]/20 text-brand-navy antialiased selection:bg-brand-gold selection:text-brand-navy">
    @yield('content')
</body>
</html>
