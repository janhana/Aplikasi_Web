<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f6f8fc">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

        <style>
            :root {
                color-scheme: light;
                --ink: #152238;
                --muted: #68748a;
                --line: #dde5ef;
                --surface: rgba(255, 255, 255, 0.86);
                --primary: #5b5fef;
                --primary-dark: #4648c7;
            }

            * {
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                margin: 0;
                min-height: 100vh;
                font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, -apple-system, sans-serif;
                color: var(--ink);
                background:
                    radial-gradient(circle at 12% 12%, rgba(91, 95, 239, 0.12), transparent 25rem),
                    radial-gradient(circle at 88% 18%, rgba(86, 185, 230, 0.12), transparent 24rem),
                    #f6f8fc;
            }

            a {
                color: inherit;
                text-decoration: none;
            }

            .shell {
                min-height: 100vh;
                overflow: hidden;
            }

            .container {
                width: min(1120px, calc(100% - 40px));
                margin: 0 auto;
            }

            .nav {
                height: 88px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: 12px;
                font-size: 18px;
                font-weight: 800;
                letter-spacing: -0.02em;
            }

            .brand-mark {
                width: 38px;
                height: 38px;
                display: grid;
                place-items: center;
                border-radius: 12px;
                color: white;
                background: linear-gradient(135deg, #7377ff, #4e53d9);
                box-shadow: 0 10px 24px rgba(91, 95, 239, 0.28);
            }

            .brand-mark svg {
                width: 20px;
                height: 20px;
            }

            .nav-actions {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .nav-link,
            .nav-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-height: 42px;
                padding: 0 16px;
                border-radius: 11px;
                font-size: 14px;
                font-weight: 700;
                transition: 180ms ease;
            }

            .nav-link:hover {
                background: rgba(91, 95, 239, 0.07);
                color: var(--primary);
            }

            .nav-button {
                color: white;
                background: var(--primary);
                box-shadow: 0 8px 18px rgba(91, 95, 239, 0.22);
            }

            .nav-button:hover {
                background: var(--primary-dark);
                transform: translateY(-1px);
            }

            .hero {
                min-height: calc(100vh - 88px);
                display: grid;
                grid-template-columns: 1.04fr 0.96fr;
                align-items: center;
                gap: 64px;
                padding: 54px 0 72px;
            }

            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 22px;
                padding: 8px 12px;
                border: 1px solid rgba(91, 95, 239, 0.12);
                border-radius: 999px;
                color: #555bd8;
                background: rgba(255, 255, 255, 0.72);
                font-size: 12px;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            }

            .eyebrow-dot {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: #64b8a6;
                box-shadow: 0 0 0 4px rgba(100, 184, 166, 0.12);
            }

            h1 {
                max-width: 680px;
                margin: 0;
                font-size: clamp(46px, 6vw, 76px);
                line-height: 1.02;
                letter-spacing: -0.065em;
            }

            .gradient-text {
                color: var(--primary);
                background: linear-gradient(135deg, #5256df 10%, #7e65dd 55%, #5aaeb9 100%);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .hero-copy {
                max-width: 560px;
                margin: 24px 0 32px;
                color: var(--muted);
                font-size: 17px;
                line-height: 1.75;
            }

            .hero-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
            }

            .primary-action,
            .secondary-action {
                min-height: 52px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                padding: 0 20px;
                border-radius: 13px;
                font-size: 14px;
                font-weight: 800;
                transition: 180ms ease;
            }

            .primary-action {
                color: white;
                background: var(--primary);
                box-shadow: 0 14px 30px rgba(91, 95, 239, 0.24);
            }

            .primary-action:hover {
                background: var(--primary-dark);
                transform: translateY(-2px);
                box-shadow: 0 18px 34px rgba(91, 95, 239, 0.28);
            }

            .secondary-action {
                border: 1px solid var(--line);
                background: rgba(255, 255, 255, 0.72);
            }

            .secondary-action:hover {
                border-color: #cdd5e4;
                background: white;
                transform: translateY(-2px);
            }

            .visual {
                position: relative;
                min-height: 510px;
            }

            .orb {
                position: absolute;
                width: 340px;
                height: 340px;
                right: 0;
                top: 50px;
                border-radius: 50%;
                background: linear-gradient(145deg, rgba(116, 121, 255, 0.22), rgba(124, 206, 216, 0.18));
                filter: blur(1px);
            }

            .dashboard {
                position: absolute;
                z-index: 1;
                width: 520px;
                max-width: 100%;
                right: 0;
                top: 40px;
                overflow: hidden;
                border: 1px solid rgba(221, 229, 239, 0.9);
                border-radius: 20px;
                background: var(--surface);
                box-shadow: 0 30px 70px rgba(50, 65, 105, 0.16);
                backdrop-filter: blur(18px);
            }

            .dashboard-bar {
                height: 54px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 18px;
                border-bottom: 1px solid #edf1f6;
            }

            .window-dots {
                display: flex;
                gap: 6px;
            }

            .window-dots span {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: #dfe5ef;
            }

            .dashboard-avatar {
                width: 28px;
                height: 28px;
                border-radius: 9px;
                background: linear-gradient(135deg, #777bff, #b1b3ff);
            }

            .dashboard-body {
                display: grid;
                grid-template-columns: 110px 1fr;
                min-height: 380px;
            }

            .sidebar {
                padding: 22px 14px;
                border-right: 1px solid #edf1f6;
            }

            .side-line {
                height: 9px;
                margin-bottom: 18px;
                border-radius: 999px;
                background: #edf1f6;
            }

            .side-line.active {
                height: 34px;
                background: rgba(91, 95, 239, 0.1);
                border-left: 3px solid var(--primary);
            }

            .main-panel {
                padding: 24px;
            }

            .panel-title {
                width: 130px;
                height: 18px;
                margin-bottom: 18px;
                border-radius: 6px;
                background: #25324a;
            }

            .stat-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }

            .stat-card {
                height: 78px;
                padding: 14px;
                border: 1px solid #edf1f6;
                border-radius: 12px;
                background: white;
            }

            .stat-card::before,
            .stat-card::after {
                content: "";
                display: block;
                border-radius: 5px;
            }

            .stat-card::before {
                width: 58%;
                height: 7px;
                margin-bottom: 12px;
                background: #e7ecf4;
            }

            .stat-card::after {
                width: 75%;
                height: 13px;
                background: #7380aa;
            }

            .chart {
                height: 180px;
                margin-top: 12px;
                display: flex;
                align-items: flex-end;
                gap: 12px;
                padding: 22px 18px 16px;
                border: 1px solid #edf1f6;
                border-radius: 12px;
                background: white;
            }

            .chart span {
                flex: 1;
                min-width: 12px;
                border-radius: 7px 7px 3px 3px;
                background: linear-gradient(180deg, #7479ef, #b7b9fb);
            }

            .chart span:nth-child(1) { height: 42%; }
            .chart span:nth-child(2) { height: 68%; }
            .chart span:nth-child(3) { height: 52%; }
            .chart span:nth-child(4) { height: 82%; }
            .chart span:nth-child(5) { height: 64%; }
            .chart span:nth-child(6) { height: 92%; }
            .chart span:nth-child(7) { height: 74%; }

            .floating-card {
                position: absolute;
                z-index: 2;
                right: -18px;
                bottom: 18px;
                width: 188px;
                padding: 15px;
                border: 1px solid rgba(221, 229, 239, 0.9);
                border-radius: 14px;
                background: rgba(255, 255, 255, 0.94);
                box-shadow: 0 18px 38px rgba(50, 65, 105, 0.14);
            }

            .floating-label {
                color: var(--muted);
                font-size: 11px;
                font-weight: 700;
            }

            .floating-value {
                display: flex;
                align-items: baseline;
                gap: 7px;
                margin-top: 5px;
                font-size: 22px;
                font-weight: 800;
            }

            .floating-value small {
                color: #4aaa91;
                font-size: 10px;
            }

            @media (max-width: 900px) {
                .hero {
                    grid-template-columns: 1fr;
                    gap: 20px;
                    padding-top: 54px;
                    text-align: center;
                }

                .hero-copy,
                h1 {
                    margin-left: auto;
                    margin-right: auto;
                }

                .hero-actions {
                    justify-content: center;
                }

                .visual {
                    min-height: 470px;
                    width: min(620px, 100%);
                    margin: 0 auto;
                }

                .dashboard {
                    left: 50%;
                    right: auto;
                    transform: translateX(-50%);
                }

                .orb {
                    left: 50%;
                    right: auto;
                    transform: translateX(-50%);
                }
            }

            @media (max-width: 600px) {
                .container {
                    width: min(100% - 28px, 1120px);
                }

                .nav {
                    height: 76px;
                }

                .brand-name {
                    display: none;
                }

                .nav-actions {
                    gap: 4px;
                }

                .nav-link,
                .nav-button {
                    min-height: 40px;
                    padding: 0 12px;
                    font-size: 13px;
                }

                .hero {
                    min-height: auto;
                    padding: 48px 0 40px;
                }

                h1 {
                    font-size: clamp(42px, 14vw, 58px);
                }

                .hero-copy {
                    font-size: 15px;
                }

                .hero-actions {
                    flex-direction: column;
                }

                .primary-action,
                .secondary-action {
                    width: 100%;
                }

                .visual {
                    min-height: 340px;
                    margin-top: 12px;
                }

                .dashboard {
                    top: 20px;
                    width: 100%;
                }

                .dashboard-body {
                    grid-template-columns: 72px 1fr;
                    min-height: 280px;
                }

                .sidebar {
                    padding: 16px 9px;
                }

                .main-panel {
                    padding: 16px 12px;
                }

                .stat-grid {
                    gap: 6px;
                }

                .stat-card {
                    height: 62px;
                    padding: 10px;
                }

                .chart {
                    height: 130px;
                    gap: 7px;
                    padding: 16px 10px 10px;
                }

                .floating-card {
                    right: -4px;
                    bottom: 0;
                    width: 150px;
                }
            }

            @media (prefers-reduced-motion: no-preference) {
                .dashboard {
                    animation: float 7s ease-in-out infinite;
                }

                @keyframes float {
                    0%, 100% { transform: translateY(0); }
                    50% { transform: translateY(-8px); }
                }

                @media (max-width: 900px) {
                    .dashboard {
                        animation: float-centered 7s ease-in-out infinite;
                    }

                    @keyframes float-centered {
                        0%, 100% { transform: translateX(-50%) translateY(0); }
                        50% { transform: translateX(-50%) translateY(-8px); }
                    }
                }
            }
        </style>
    </head>
    <body>
        <div class="shell">
            <div class="container">
                <header class="nav">
                    <a class="brand" href="{{ url('/') }}" aria-label="Beranda">
                        <span class="brand-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M5 17V7l7-4 7 4v10l-7 4-7-4Z"/>
                                <path d="m5 7 7 4 7-4M12 11v10"/>
                            </svg>
                        </span>
                        <span class="brand-name">{{ config('app.name', 'Laravel') }}</span>
                    </a>

                    @if (Route::has('login'))
                        <nav class="nav-actions" aria-label="Navigasi utama">
                            @auth
                                <a class="nav-button" href="{{ url('/dashboard') }}">Dashboard</a>
                            @else
                                <a class="nav-link" href="{{ route('login') }}">Masuk</a>

                                @if (Route::has('register'))
                                    <a class="nav-button" href="{{ route('register') }}">Daftar</a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </header>

                <main class="hero">
                    <section>
                        <div class="eyebrow">
                            <span class="eyebrow-dot"></span>
                            Platform siap digunakan
                        </div>

                        <h1>
                            Kelola semua <span class="gradient-text">dengan mudah.</span>
                        </h1>

                        <p class="hero-copy">
                            Satu ruang terpusat untuk mengelola data, memantau aktivitas, dan mengambil keputusan dengan lebih cepat.
                        </p>

                        <div class="hero-actions">
                            @auth
                                <a class="primary-action" href="{{ url('/dashboard') }}">
                                    Buka Dashboard
                                    <span aria-hidden="true">→</span>
                                </a>
                            @else
                                @if (Route::has('login'))
                                    <a class="primary-action" href="{{ route('login') }}">
                                        Mulai Sekarang
                                        <span aria-hidden="true">→</span>
                                    </a>
                                @endif
                            @endauth

                            <a class="secondary-action" href="https://laravel.com/docs" target="_blank" rel="noopener">
                                Pelajari Laravel
                            </a>
                        </div>
                    </section>

                    <section class="visual" aria-label="Pratinjau aplikasi">
                        <div class="orb"></div>
                        <div class="dashboard">
                            <div class="dashboard-bar">
                                <div class="window-dots" aria-hidden="true">
                                    <span></span><span></span><span></span>
                                </div>
                                <div class="dashboard-avatar"></div>
                            </div>
                            <div class="dashboard-body">
                                <aside class="sidebar" aria-hidden="true">
                                    <div class="side-line active"></div>
                                    <div class="side-line"></div>
                                    <div class="side-line"></div>
                                    <div class="side-line"></div>
                                </aside>
                                <div class="main-panel">
                                    <div class="panel-title"></div>
                                    <div class="stat-grid">
                                        <div class="stat-card"></div>
                                        <div class="stat-card"></div>
                                        <div class="stat-card"></div>
                                    </div>
                                    <div class="chart" aria-hidden="true">
                                        <span></span><span></span><span></span><span></span>
                                        <span></span><span></span><span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="floating-card">
                            <div class="floating-label">Aktivitas</div>
                            <div class="floating-value">
                                +24%
                                <small>bulan ini</small>
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </body>
</html>
