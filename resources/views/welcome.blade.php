<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Wave of Study</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body, button, a {
                font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            }

            body {
                background-color: #f9e6f7 !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 900' preserveAspectRatio='none'%3E%3Cdefs%3E%3Cfilter id='shadow' x='-10%25' y='-10%25' width='120%25' height='120%25'%3E%3CfeDropShadow dx='0' dy='-6' stdDeviation='10' flood-color='%23831843' flood-opacity='0.16'/%3E%3C/filter%3E%3C/defs%3E%3Crect width='1440' height='900' fill='%23fae8f8'/%3E%3Cpath d='M0,160 C320,240 480,60 840,140 C1150,210 1300,90 1440,130 L1440,900 L0,900 Z' fill='%23f7d2f0' filter='url(%23shadow)'/%3E%3Cpath d='M0,330 C280,250 560,420 920,310 C1180,230 1320,360 1440,320 L1440,900 L0,900 Z' fill='%23f6b7e2' filter='url(%23shadow)'/%3E%3Cpath d='M0,510 C360,590 620,410 980,500 C1220,560 1340,460 1440,490 L1440,900 L0,900 Z' fill='%23f599cf' filter='url(%23shadow)'/%3E%3Cpath d='M0,690 C300,610 640,770 1020,670 C1240,610 1360,710 1440,680 L1440,900 L0,900 Z' fill='%23f37ab8' filter='url(%23shadow)'/%3E%3Cpath d='M0,820 C420,880 780,760 1440,830 L1440,900 L0,900 Z' fill='%23ee5ea6' filter='url(%23shadow)'/%3E%3C/svg%3E") !important;
                background-size: cover !important;
                background-attachment: fixed !important;
                background-position: center !important;
                margin: 0;
            }

            /* === LOGO EXATAMENTE IGUAL AO DASHBOARD === */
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
        </style>
    </head>
    <body>
        <div class="min-h-screen flex flex-col justify-center items-center px-4">
            <div style="margin-bottom: 18px;">
                <a href="/" style="display: inline-flex; flex-direction: row; align-items: center; gap: 12px; text-decoration: none;" class="select-none">
                    <div class="cal-3d-wrapper">
                        <div class="cal-3d-body">
                            <div class="cal-3d-header">
                                <span class="cal-ring"></span>
                                <span class="cal-ring"></span>
                            </div>
                            <div class="cal-3d-base-page">
                                <span class="cal-wave-mini"></span>
                            </div>
                            <div class="cal-flower-badge" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="6.5" r="4" fill="#f9a8d4" stroke="#ffffff" stroke-width="1.2"/>
                                    <circle cx="17.2" cy="10.3" r="4" fill="#f472b6" stroke="#ffffff" stroke-width="1.2"/>
                                    <circle cx="15.2" cy="16.5" r="4" fill="#f9a8d4" stroke="#ffffff" stroke-width="1.2"/>
                                    <circle cx="8.8" cy="16.5" r="4" fill="#f472b6" stroke="#ffffff" stroke-width="1.2"/>
                                    <circle cx="6.8" cy="10.3" r="4" fill="#f9a8d4" stroke="#ffffff" stroke-width="1.2"/>
                                    <circle cx="12" cy="12" r="2.8" fill="#fef08a" stroke="#db2777" stroke-width="1"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <span style="font-weight: 800; letter-spacing: -0.02em; color: #831843; font-size: 1.2rem;">
                        Wave of Study
                    </span>
                </a>
            </div>

            <div style="width: 100%; max-width: 440px; background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border: 1.5px solid rgba(255, 255, 255, 0.95); border-radius: 24px; padding: 34px 30px; box-shadow: 0 18px 40px rgba(157, 23, 77, 0.14); text-align: center;">
                <h1 style="font-size: 1.35rem; font-weight: 800; color: #831843; margin: 0 0 10px 0;">
                    Organizador de Estudos para Provas
                </h1>
                <p style="font-size: 0.88rem; color: #6b7280; line-height: 1.5; margin: 0 0 24px 0;">
                    Organize suas aulas, provas e entregas em um cronograma mensal prático e visual.
                </p>

                <div style="display: flex; justify-content: center; gap: 12px;">
                    @auth
                        <a href="{{ route('dashboard') }}" style="background: linear-gradient(135deg, #f43f8e 0%, #be185d 100%); color: #ffffff; border-radius: 14px; padding: 11px 26px; font-weight: 800; font-size: 0.875rem; text-decoration: none; box-shadow: 0 6px 18px rgba(219, 39, 119, 0.32);">
                            Ir para Meus Calendários
                        </a>
                    @else
                        <a href="{{ route('login') }}" style="background: linear-gradient(135deg, #f43f8e 0%, #be185d 100%); color: #ffffff; border-radius: 14px; padding: 11px 28px; font-weight: 800; font-size: 0.875rem; text-decoration: none; box-shadow: 0 6px 18px rgba(219, 39, 119, 0.32);">
                            Entrar
                        </a>
                        <a href="{{ route('register') }}" style="background: #ffffff; color: #831843; border: 1.5px solid #fbcfe8; border-radius: 14px; padding: 11px 24px; font-weight: 800; font-size: 0.875rem; text-decoration: none;">
                            Criar Conta
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </body>
</html>