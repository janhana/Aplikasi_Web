<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Pelaporan Fasilitas') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="app-page">
    <nav class="app-nav">
        <div class="app-nav-inner">
            <div class="app-nav-left">
                <a href="{{ route('dashboard') }}" class="app-brand">
                    <span class="app-brand-mark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 20V9l8-5 8 5v11"/>
                            <path d="M8 20v-7h8v7M9 9h6"/>
                        </svg>
                    </span>
                    <span>FasilitasKantor</span>
                </a>
                <div class="app-nav-links">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        {{ auth()->user()->isKaryawan() ? 'Laporan Saya' : 'Semua Laporan' }}
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            Users
                        </a>
                    @endif
                    @if(auth()->user()->isGa())
                        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            Kategori
                        </a>
                        <a href="{{ route('admin.locations.index') }}" class="{{ request()->routeIs('admin.locations.*') ? 'active' : '' }}">
                            Lokasi
                        </a>
                    @endif
                </div>
            </div>

                <div class="app-nav-right">
                    @php
                        $unreadNotifs = auth()->user()->appNotifications()->where('is_read', false)->take(5)->get();
                    @endphp
                    <div class="notification-wrap" x-data="{ open: false }">
                        <button @click="open = !open" class="notification-button" aria-label="Notifikasi">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                            @if($unreadNotifs->count() > 0)
                                <span class="notification-count">
                                    {{ $unreadNotifs->count() }}
                                </span>
                            @endif
                        </button>
                        <div x-show="open" @click.away="open = false" class="notification-menu" style="display: none;">
                            <div class="notification-header">
                                <span>Notifikasi</span>
                                @if($unreadNotifs->count() > 0)
                                    <form action="{{ route('notifications.readAll') }}" method="POST">
                                        @csrf
                                        <button type="submit">Tandai dibaca</button>
                                    </form>
                                @endif
                            </div>
                            <div class="notification-list">
                                @forelse($unreadNotifs as $notif)
                                    <form action="{{ route('notifications.read', $notif) }}" method="POST">
                                        @csrf
                                        <button type="submit">
                                            <strong>{{ $notif->title }}</strong>
                                            <span>{{ $notif->message }}</span>
                                            <small>{{ $notif->created_at->diffForHumans() }}</small>
                                        </button>
                                    </form>
                                @empty
                                    <p>Tidak ada notifikasi baru.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="user-menu">
                        <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="user-details">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ ucfirst(auth()->user()->role) }}</small>
                        </span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-button" aria-label="Keluar">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/></svg>
                        </button>
                    </form>
                </div>
        </div>
    </nav>

    <main class="app-main">
        @if(session('success'))
            <div class="app-alert app-alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="app-alert app-alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
