@php
    $bSetting = \App\Models\BengkelSetting::getSettings();
    $activeCount = 0;
    if (auth()->check()) {
        $kendaraanIds = auth()->user()->kendaraans()->pluck('id');
        $activeCount = \App\Models\Queue::whereIn('kendaraan_id', $kendaraanIds)
            ->whereDoesntHave('transaction')
            ->where('status', '!=', 'cancelled')
            ->count();
    }
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Pelanggan') - {{ $bSetting->nama_bengkel }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f8fafc;
            --surface: #ffffff;
            --surface-secondary: #f1f5f9;
            --border-color: #e2e8f0;

            --text-main: #0f172a;
            --text-muted: #475569;
            --text-dim: #64748b;

            --primary: #0284c7;
            --primary-blue: #0284c7;
            --primary-light: rgba(2, 132, 199, 0.1);

            --success: #16a34a;
            --success-light: rgba(22, 163, 74, 0.1);
            --warning: #d97706;
            --warning-light: rgba(217, 119, 6, 0.1);
            --danger: #dc2626;
            --danger-light: rgba(220, 38, 38, 0.1);

            --accent: #0284c7;
            --accent-light: rgba(2, 132, 199, 0.1);

            --input-bg: #ffffff;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 15px -3px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 25px -5px rgba(0,0,0,0.08);
        }

        [data-theme="dark"] {
            --bg-body: #0b1120;
            --surface: #131c31;
            --surface-secondary: #1a2642;
            --border-color: rgba(255,255,255,0.1);

            --text-main: #f8fafc;
            --text-muted: #cbd5e1;
            --text-dim: #94a3b8;

            --primary: #38bdf8;
            --primary-blue: #38bdf8;
            --primary-light: rgba(56, 189, 248, 0.15);

            --success: #10b981;
            --success-light: rgba(16, 185, 129, 0.15);
            --warning: #f59e0b;
            --warning-light: rgba(245, 158, 11, 0.15);
            --danger: #ef4444;
            --danger-light: rgba(239, 68, 68, 0.15);

            --accent: #38bdf8;
            --accent-light: rgba(56, 189, 248, 0.15);

            --input-bg: rgba(15,23,42,0.7);
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.2);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.4);
            --shadow-lg: 0 15px 30px rgba(0,0,0,0.6);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body, input, button, select, textarea {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .navbar {
            background: var(--surface);
            border-bottom: 2px solid var(--border-color);
            padding: 0.85rem 2.2rem;
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow-sm);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
        }

        .brand-default-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            box-shadow: 0 3px 8px rgba(2,132,199,0.3);
            color: white;
        }

        .brand-logo-img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: contain;
            background: #fff;
            padding: 2px;
            border: 1px solid var(--border-color);
        }

        .brand-text h1 {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: var(--primary);
            margin: 0;
            line-height: 1.1;
        }

        .brand-text span {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--text-dim);
            font-weight: 700;
        }

        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--text-muted);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: var(--primary);
            background: var(--primary-light);
        }

        .nav-link.active {
            color: var(--primary);
            background: var(--primary-light);
            border: 1px solid rgba(2, 132, 199, 0.3);
            font-weight: 700;
        }

        .badge-count {
            background: var(--primary);
            color: white;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 0.15rem 0.5rem;
            border-radius: 99px;
            margin-left: 0.35rem;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-theme-toggle {
            background: var(--surface-secondary);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.45rem 0.85rem;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.2s ease;
        }

        .btn-theme-toggle:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            background: var(--surface-secondary);
            border: 1px solid var(--border-color);
            padding: 0.35rem 0.8rem;
            border-radius: 99px;
        }

        .user-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            color: white;
        }

        .user-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .role-badge {
            background: var(--primary-light);
            color: var(--primary);
            border: 1px solid rgba(2,132,199,0.25);
            padding: 0.12rem 0.5rem;
            border-radius: 99px;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn-logout {
            background: rgba(220,38,38,0.1);
            color: var(--danger);
            border: 1px solid rgba(220,38,38,0.25);
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.82rem;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background: var(--danger);
            color: #fff;
        }

        .container {
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem;
            flex: 1;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.8rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 1.8rem;
            transition: all 0.2s ease;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.2rem;
        }

        .card-header h3 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-main);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.65rem 1.3rem;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 2px 6px rgba(2,132,199,0.3); }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-secondary { background: var(--surface-secondary); color: var(--text-main); border-color: var(--border-color); }
        .btn-secondary:hover { border-color: var(--primary); color: var(--primary); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-sm { padding: 0.38rem 0.75rem; font-size: 0.82rem; border-radius: 8px; }

        .alert {
            padding: 1rem 1.4rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.92rem;
            font-weight: 600;
        }

        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #15803d; }
        [data-theme="dark"] .alert-success { background: rgba(22,163,74,0.2); border-color: rgba(22,163,74,0.4); color: #86efac; }
        .alert-info { background: #e0f2fe; border: 1px solid #bae6fd; color: #0369a1; }
        [data-theme="dark"] .alert-info { background: rgba(2,132,199,0.2); border-color: rgba(2,132,199,0.4); color: #7dd3fc; }
        .alert-danger { background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; }
        [data-theme="dark"] .alert-danger { background: rgba(220,38,38,0.2); border-color: rgba(220,38,38,0.4); color: #fca5a5; }
        .alert-dismiss { background: transparent; border: none; color: currentColor; cursor: pointer; font-size: 1.1rem; opacity: 0.7; }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.65rem;
            border-radius: 99px;
            font-size: 0.76rem;
            font-weight: 800;
        }

        .badge-waiting   { background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }
        .badge-checking  { background: #dbeafe; color: #1d4ed8; border: 1px solid #93c5fd; }
        .badge-service   { background: #ede9fe; color: #6d28d9; border: 1px solid #c4b5fd; }
        .badge-completed { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
        .badge-cancelled { background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; }
        [data-theme="dark"] .badge-waiting   { background: rgba(180,83,9,0.2);   color: #fcd34d; border-color: rgba(252,211,77,0.3); }
        [data-theme="dark"] .badge-checking  { background: rgba(29,78,216,0.25); color: #93c5fd; border-color: rgba(147,197,253,0.3); }
        [data-theme="dark"] .badge-service   { background: rgba(109,40,217,0.2); color: #c4b5fd; border-color: rgba(196,181,253,0.3); }
        [data-theme="dark"] .badge-completed { background: rgba(22,163,74,0.2);  color: #86efac; border-color: rgba(134,239,172,0.3); }
        [data-theme="dark"] .badge-cancelled { background: rgba(100,116,139,0.2);color: #94a3b8; border-color: rgba(148,163,184,0.3); }

        .footer {
            text-align: center;
            padding: 1.5rem;
            color: var(--text-dim);
            font-size: 0.85rem;
            border-top: 1px solid var(--border-color);
            background: var(--surface);
            margin-top: auto;
        }

        @media (max-width: 950px) {
            .navbar { padding: 0.85rem 1.2rem; flex-wrap: wrap; gap: 0.8rem; }
            .container { padding: 1.5rem 1rem; }
        }
    </style>
    @yield('styles')
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('pelanggan.dashboard') }}" class="navbar-brand">
            @if($bSetting->logo_url)
                <img src="{{ $bSetting->logo_url }}" alt="Logo" class="brand-logo-img">
            @else
                <div class="brand-default-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.77 3.77Z"/></svg>
                </div>
            @endif
            <div class="brand-text">
                <h1>{{ $bSetting->nama_bengkel }}</h1>
                <span>Portal Pelanggan</span>
            </div>
        </a>

        <ul class="navbar-nav">
            <li>
                <a href="{{ route('pelanggan.dashboard') }}"
                   class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}">
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.active') }}"
                   class="nav-link {{ request()->routeIs('pelanggan.active') ? 'active' : '' }}">
                    Servis Berjalan
                    @if($activeCount > 0)
                        <span class="badge-count">{{ $activeCount }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.history') }}"
                   class="nav-link {{ request()->routeIs('pelanggan.history*') ? 'active' : '' }}">
                    Riwayat Servis
                </a>
            </li>
        </ul>

        <div class="navbar-right">
            <!-- FITUR GANTI TEMA (DEFAULT TERANG) -->
            <button type="button" class="btn-theme-toggle" onclick="toggleTheme()" id="btnThemeToggle">
                <span id="themeIcon">🌙</span>
                <span id="themeLabel">Mode Gelap</span>
            </button>

            <div class="user-pill">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <span class="role-badge">Pelanggan</span>
            </div>

            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
                <button class="alert-dismiss" onclick="this.parentElement.remove()">✕</button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info">
                <span>{{ session('info') }}</span>
                <button class="alert-dismiss" onclick="this.parentElement.remove()">✕</button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                <span>{{ session('error') }}</span>
                <button class="alert-dismiss" onclick="this.parentElement.remove()">✕</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        {{ $bSetting->nama_bengkel }} &bull; Portal Layanan Pelanggan Servis Motor
    </footer>

    <!-- SCRIPT TEMA (DEFAULT MODE TERANG) -->
    <script>
        function initTheme() {
            // Default adalah 'light'
            const savedTheme = localStorage.getItem('app-theme') || 'light';
            setTheme(savedTheme);
        }
        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('app-theme', theme);
            const label = document.getElementById('themeLabel');
            const icon = document.getElementById('themeIcon');
            if (theme === 'dark') {
                if (label) label.textContent = 'Mode Terang';
                if (icon) icon.textContent = '☀️';
            } else {
                if (label) label.textContent = 'Mode Gelap';
                if (icon) icon.textContent = '🌙';
            }
        }
        function toggleTheme() {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            setTheme(current === 'dark' ? 'light' : 'dark');
        }
        initTheme();
    </script>
    @yield('scripts')
</body>
</html>

