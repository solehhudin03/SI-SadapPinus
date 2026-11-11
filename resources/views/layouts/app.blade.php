<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sisadap-pinus.png') }}">
    <title>
@yield('title', 'Dashboard') — SI-Sadap Pinus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-logo">
<img src="{{ asset('images/logo-sisadap-pinus.png') }}" alt="Logo SI-Sadap Pinus">
</span>
                <span class="brand-copy">
<b>SI-Sadap Pinus</b>
<small>KPH Bandung Selatan</small>
</span>
            </a>

            <div class="role-box">
                <small>Masuk sebagai</small>
                <strong>{{ auth()->user()->role }}</strong>
            </div>

            @php
                $items = [
                    ['dashboard', '▦', 'Dashboard'],
                    ['profil-sadapan', '▤', 'Profil Sadapan'],
                    ['lokasi-penyadap', '♙', 'Lokasi & Data Penyadap'],
                    ['peludangan', '♧', 'Peludangan / Pemulungan'],
                    ['jadwal-quare', '▣', 'Jadwal Pembaharuan Quare'],
                    ['mutasi-getah', '⇄', 'Mutasi Getah'],
                    ['rencana-realisasi', '⌁', 'Rencana & Realisasi'],
                    ['monitoring', '▧', 'Monitoring'],
                    ['manajemen-pengguna', '⚙', 'Manajemen Pengguna'],
                ];
            @endphp

            <nav class="nav-menu">
                @foreach ($items as [$key, $icon, $label])
                    @if (($key !== 'manajemen-pengguna' || auth()->user()->canManageUsers()) && !(auth()->user()->isAdminWilayah() && in_array($key, ['mutasi-getah', 'rencana-realisasi'])))
                        @php($active = $key === 'dashboard' ? request()->routeIs('dashboard') : request()->is($key))
                        <a class="nav-link {{ $active ? 'active' : '' }}"
                           href="{{ $key === 'dashboard' ? route('dashboard') : url('/'.$key) }}"
                           title="{{ $label }}">
                            <span class="nav-icon">{{ $icon }}</span>
                            <span class="nav-label">{{ $label }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="sidebar-bottom">
                <a class="nav-link profile-nav {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <span class="nav-icon">♙</span>
<span class="nav-label">Edit Profil</span>
                </a>
                <div class="sidebar-foot">Sistem Informasi Sadapan<br>Perum Perhutani • KPH Bandung Selatan</div>
            </div>
        </aside>

        <div class="sidebar-overlay" id="sidebarOverlay">
</div>

        <main class="main-area" id="mainArea">
            <header class="topbar">
                <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka atau tutup navigasi" aria-expanded="false">☰</button>
                <div class="crumb">
                    <span>
@yield('title', 'Dashboard')</span>
                    <small>SI-Sadap Pinus / KPH Bandung Selatan</small>
                </div>
                <div class="user-area">
                    <span class="role-pill">{{ auth()->user()->role }}</span>
                    <a class="user-name" href="{{ route('profile.edit') }}" title="Edit profil">
                        <b>{{ auth()->user()->name }}</b>
                        <small>{{ auth()->user()->work_area }}</small>
                    </a>
                    <a class="avatar" href="{{ route('profile.edit') }}" aria-label="Edit profil">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout" type="submit" title="Keluar" aria-label="Keluar">↗</button>
                    </form>
                </div>
            </header>

            <section class="page-content">
                @if (session('success'))
                    <div class="alert-success">✓ {{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </section>
        </main>
    </div>

    <script>
        (() => {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('mainArea');
            const overlay = document.getElementById('sidebarOverlay');
            const toggle = document.getElementById('menuToggle');
            if (!sidebar || !toggle || !overlay) return;

            const isMobile = () => window.matchMedia('(max-width: 760px)').matches;
            const closeMobile = () => {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
                toggle.setAttribute('aria-expanded', 'false');
            };

            toggle.addEventListener('click', () => {
                if (isMobile()) {
                    const opened = sidebar.classList.toggle('open');
                    overlay.classList.toggle('show', opened);
                    toggle.setAttribute('aria-expanded', String(opened));
                } else {
                    const collapsed = sidebar.classList.toggle('collapsed');
                    main.classList.toggle('sidebar-collapsed', collapsed);
                    toggle.setAttribute('aria-expanded', String(!collapsed));
                }
            });

            overlay.addEventListener('click', closeMobile);
            sidebar.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
                if (isMobile()) closeMobile();
            }));
            window.addEventListener('resize', () => {
                if (!isMobile()) closeMobile();
            });
        })();
    </script>
</body>
</html>
