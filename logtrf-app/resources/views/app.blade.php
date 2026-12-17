<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="LOG TRF – Segurança em Jogo: plataforma gamificada PWA da Uberlândia Refrescos / Coca-Cola para direção defensiva, percepção de risco, RTM, HOP e sustentabilidade.">
    <meta name="theme-color" content="#F40009">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta property="og:title" content="LOG TRF – Segurança em Jogo | Uberlândia Refrescos">
    <meta property="og:description" content="Aprender, Decidir e Proteger: microlearning gamificado em Segurança do Trabalho, Direção Defensiva e ESG.">
    <meta property="og:type" content="website">
    <title>LOG TRF – Segurança em Jogo | Uberlândia Refrescos</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/svg+xml" href="/icons/icon-logtrf.svg">
    <link rel="preload" as="image" href="/images/avatar-motorista.jpg" fetchpriority="high">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/main.jsx'])
</head>
<body class="bg-[#F4F4F6] text-[#1E1E1E] antialiased selection:bg-[#F40009] selection:text-white">
    <div id="root"></div>
</body>
</html>
