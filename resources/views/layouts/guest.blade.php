<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#f5f7fb">
        <title>{{ config('app.name', 'Pelaporan Fasilitas') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-page">
        <main class="auth-shell">
            <section class="auth-brand-panel">
                <a class="auth-brand" href="{{ route('login') }}">
                    <span class="auth-brand-mark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 20V9l8-5 8 5v11"/>
                            <path d="M8 20v-7h8v7M9 9h6"/>
                        </svg>
                    </span>
                    <span>FasilitasKantor</span>
                </a>
                <div class="auth-brand-copy">
                    <span class="auth-kicker">Sistem Pelaporan Fasilitas</span>
                    <h1>Laporkan, pantau, dan selesaikan dengan <em>lebih cepat.</em></h1>
                    <p>Kelola kerusakan fasilitas kantor dalam satu platform yang mudah digunakan dan selalu terpantau.</p>
                </div>
                <div class="auth-decoration" aria-hidden="true">
                    <span></span><span></span><span></span>
                </div>
            </section>

            <section class="auth-form-panel">
                <a class="auth-mobile-brand" href="{{ route('login') }}">
                    <span class="auth-brand-mark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 20V9l8-5 8 5v11"/>
                            <path d="M8 20v-7h8v7M9 9h6"/>
                        </svg>
                    </span>
                    <span>FasilitasKantor</span>
                </a>
                <div class="auth-card">
                {{ $slot }}
                </div>
            </section>
        </main>
    </body>
</html>
