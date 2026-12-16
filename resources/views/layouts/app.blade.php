<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Wave of Study</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* === TIPOGRAFIA & FUNDO ONDAS ROSA === */
            body, button, input, select, textarea {
                font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            }

            body {
                background-color: #f9e6f7 !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 900' preserveAspectRatio='none'%3E%3Cdefs%3E%3Cfilter id='shadow' x='-10%25' y='-10%25' width='120%25' height='120%25'%3E%3CfeDropShadow dx='0' dy='-6' stdDeviation='10' flood-color='%23831843' flood-opacity='0.16'/%3E%3C/filter%3E%3C/defs%3E%3Crect width='1440' height='900' fill='%23fae8f8'/%3E%3Cpath d='M0,160 C320,240 480,60 840,140 C1150,210 1300,90 1440,130 L1440,900 L0,900 Z' fill='%23f7d2f0' filter='url(%23shadow)'/%3E%3Cpath d='M0,330 C280,250 560,420 920,310 C1180,230 1320,360 1440,320 L1440,900 L0,900 Z' fill='%23f6b7e2' filter='url(%23shadow)'/%3E%3Cpath d='M0,510 C360,590 620,410 980,500 C1220,560 1340,460 1440,490 L1440,900 L0,900 Z' fill='%23f599cf' filter='url(%23shadow)'/%3E%3Cpath d='M0,690 C300,610 640,770 1020,670 C1240,610 1360,710 1440,680 L1440,900 L0,900 Z' fill='%23f37ab8' filter='url(%23shadow)'/%3E%3Cpath d='M0,820 C420,880 780,760 1440,830 L1440,900 L0,900 Z' fill='%23ee5ea6' filter='url(%23shadow)'/%3E%3C/svg%3E") !important;
                background-size: cover !important;
                background-attachment: fixed !important;
                background-position: center !important;
                color: #1f2937 !important;
            }

            .min-h-screen.bg-gray-100 {
                background-color: transparent !important;
            }

            /* === BARRA DE NAVEGAÇÃO FLUTUANTE MODERNA === */
            nav {
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
            }

            /* === TÍTULO ROSA GARANTIDO NA TELA === */
            .titulo-rosa-wave,
            .titulo-rosa-wave h1,
            .titulo-rosa-wave h2,
            .titulo-rosa-wave span {
                color: #831843 !important;
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                font-weight: 800 !important;
                letter-spacing: -0.02em !important;
                font-size: 1.3rem !important;
                margin: 0 !important;
            }

            .titulo-rosa-wave a {
                color: #be185d !important;
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                font-weight: 800 !important;
                font-size: 0.82rem !important;
            }

            /* === LOGO WAVE OF STUDY (ESTÁTICA E IDÊNTICA EM TODAS AS TELAS) === */
            .cal-3d-wrapper {
                width: 44px;
                height: 44px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .cal-3d-body {
                width: 38px;
                height: 38px;
                border-radius: 11px;
                background: #ffffff;
                box-shadow: 0 6px 14px rgba(219, 39, 119, 0.28), 0 0 0 1.5px rgba(244, 114, 182, 0.45);
                position: relative;
                overflow: visible;
            }

            .cal-flower-badge {
                position: absolute;
                bottom: -6px;
                right: -7px;
                z-index: 50 !important;
                pointer-events: none;
                filter: drop-shadow(0 2px 4px rgba(157, 23, 77, 0.35));
            }

            .cal-3d-header {
                height: 12px;
                background: linear-gradient(135deg, #f43f8e 0%, #be185d 100%);
                border-radius: 10px 10px 0 0;
                display: flex;
                justify-content: space-around;
                align-items: center;
                padding: 0 6px;
                position: relative;
                z-index: 30;
            }

            .cal-ring {
                width: 3.5px;
                height: 7px;
                background: #ffffff;
                border-radius: 2px;
                margin-top: -5px;
                box-shadow: 0 1px 2px rgba(131, 24, 67, 0.4);
            }

            .cal-3d-base-page {
                height: 26px;
                background: #fff5fa;
                border-radius: 0 0 10px 10px;
                position: relative;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                align-items: center;
                padding-top: 4px;
                z-index: 10;
            }

            .cal-3d-base-page::before {
                content: "";
                width: 22px;
                height: 9px;
                background-image: radial-gradient(#ec4899 1.5px, transparent 1.5px);
                background-size: 7px 5px;
                opacity: 0.85;
            }

            .cal-wave-mini {
                width: 100%;
                height: 10px;
                background: linear-gradient(90deg, #f9a8d4, #f472b6);
                border-radius: 50% 50% 0 0 / 35% 35% 0 0;
            }

            .cal-3d-leaf,
            .leaf-1,
            .leaf-2 {
                display: none !important;
            }

            /* === CARTÕES COM EFEITO VIDRO MODERNO (GLASSMORPHISM) === */
            .bg-white.shadow, .bg-white.sm\:rounded-lg {
                background: rgba(255, 255, 255, 0.85) !important;
                backdrop-filter: blur(18px) !important;
                -webkit-backdrop-filter: blur(18px) !important;
                border: 1.5px solid rgba(255, 255, 255, 0.95) !important;
                border-radius: 22px !important;
                box-shadow: 0 14px 35px rgba(157, 23, 77, 0.10), inset 0 1px 0 rgba(255, 255, 255, 1) !important;
                transition: transform 0.22s ease, box-shadow 0.22s ease !important;
            }

            a .bg-white.shadow:hover, .grid > div.bg-white.shadow:hover {
                transform: translateY(-4px) !important;
                box-shadow: 0 20px 40px rgba(157, 23, 77, 0.16), inset 0 1px 0 rgba(255, 255, 255, 1) !important;
            }

            /* === TÍTULOS MODERNOS === */
            h3 {
                font-weight: 800 !important;
                color: #831843 !important;
                letter-spacing: -0.015em !important;
            }

            /* === BOTÕES ESTILO APPLE / FRUTIGER MODERNO === */
            .bg-indigo-600, button[style*="#4f46e5"], .bg-gray-800 {
                background: linear-gradient(135deg, #f43f8e 0%, #db2777 50%, #be185d 100%) !important;
                border: 1px solid rgba(255, 255, 255, 0.35) !important;
                border-radius: 14px !important;
                box-shadow: 0 6px 18px rgba(219, 39, 119, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.45) !important;
                color: #ffffff !important;
                font-weight: 700 !important;
                letter-spacing: 0.01em !important;
                transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
            }

            .bg-indigo-600:hover, button[style*="#4f46e5"]:hover, .bg-gray-800:hover {
                transform: translateY(-2px) !important;
                box-shadow: 0 10px 24px rgba(219, 39, 119, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.6) !important;
                filter: brightness(1.05) !important;
            }

            button[onclick="window.print()"] {
                background: #fdf2f8 !important;
                color: #831843 !important;
                border: 1.5px solid #fbcfe8 !important;
                border-radius: 14px !important;
                font-weight: 800 !important;
                box-shadow: 0 4px 12px rgba(157, 23, 77, 0.08) !important;
                transition: all 0.2s ease !important;
            }

            button[onclick="window.print()"]:hover {
                transform: translateY(-2px) !important;
                background: #fce7f3 !important;
            }

            /* === INPUTS E SELECTS ARREDONDADOS === */
            input[type="text"], input[type="email"], input[type="password"], input[type="date"], select {
                background-color: rgba(255, 255, 255, 0.95) !important;
                border: 1.5px solid #f5c2e0 !important;
                border-radius: 12px !important;
                padding: 10px 14px !important;
                font-size: 0.92rem !important;
                transition: all 0.2s ease !important;
            }

            input:focus, select:focus {
                border-color: #ec4899 !important;
                box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.16) !important;
                outline: none !important;
            }

            /* === LINKS E PILLS === */
            .text-indigo-600, .text-indigo-700 {
                color: #be185d !important;
                font-weight: 700 !important;
            }

            .border-indigo-400 {
                border-color: #ec4899 !important;
            }

            /* === TABELA DO CALENDÁRIO MODERNA === */
            table {
                border-collapse: collapse !important;
                border: 1.5px solid #f472b6 !important;
            }

            table th {
                background: linear-gradient(180deg, #fdf2f8 0%, #fce7f3 100%) !important;
                color: #831843 !important;
                font-weight: 700 !important;
                text-transform: uppercase !important;
                font-size: 0.75rem !important;
                letter-spacing: 0.06em !important;
                border: 1px solid #f472b6 !important;
                padding: 12px 8px !important;
            }

            table td {
                border: 1px solid #f9a8d4 !important;
                transition: background-color 0.15s ease !important;
            }

            table td:hover {
                background-color: rgba(253, 242, 248, 0.75) !important;
            }

            /* === IMPRESSÃO COM O FUNDO ROSA IGUAL AO SITE === */
            @media print {
                * {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                body {
                    background-color: #f9e6f7 !important;
                    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 900' preserveAspectRatio='none'%3E%3Crect width='1440' height='900' fill='%23fae8f8'/%3E%3Cpath d='M0,160 C320,240 480,60 840,140 C1150,210 1300,90 1440,130 L1440,900 L0,900 Z' fill='%23f7d2f0'/%3E%3Cpath d='M0,330 C280,250 560,420 920,310 C1180,230 1320,360 1440,320 L1440,900 L0,900 Z' fill='%23f6b7e2'/%3E%3Cpath d='M0,510 C360,590 620,410 980,500 C1220,560 1340,460 1440,490 L1440,900 L0,900 Z' fill='%23f599cf'/%3E%3Cpath d='M0,690 C300,610 640,770 1020,670 C1240,610 1360,710 1440,680 L1440,900 L0,900 Z' fill='%23f37ab8'/%3E%3Cpath d='M0,820 C420,880 780,760 1440,830 L1440,900 L0,900 Z' fill='%23ee5ea6'/%3E%3C/svg%3E") !important;
                    background-size: cover !important;
                    background-position: center !important;
                }
                .no-print, nav, header {
                    display: none !important;
                }
                .bg-white.shadow {
                    background: rgba(255, 255, 255, 0.92) !important;
                    box-shadow: none !important;
                    border: 1.5px solid #fbcfe8 !important;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            @isset($header)
                <div class="no-print" style="width: 100%; padding: 14px 16px 0 16px;">
                    <div style="max-width: 1152px; margin: 0 auto; background: rgba(255, 255, 255, 0.90); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-radius: 22px; padding: 16px 28px; box-shadow: 0 10px 28px rgba(157, 23, 77, 0.09); border: 1.5px solid rgba(255, 255, 255, 0.95); text-align: left;">
                        <div class="titulo-rosa-wave">
                            {{ $header }}
                        </div>
                    </div>
                </div>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>