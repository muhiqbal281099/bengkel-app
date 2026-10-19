@php $bSetting = \App\Models\BengkelSetting::getSettings(); @endphp
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Gudang') - {{ $bSetting->nama_bengkel }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* TEMA STANDAR LAYANAN PUBLIK: DEFAULT LIGHT MODE */
        :root {
            --bg-body: #f8fafc;
            --surface: #ffffff;
            --surface-secondary: #f1f5f9;
            --border-color: #e2e8f0;
            --border-hover: #93c5fd;
            
            --text-main: #0f172a;
            --text-muted: #475569;
            --text-dim: #64748b;
            
            --primary: #1e40af; /* Biru Layanan Publik Resmi */
            --primary-blue: #2563eb;
            --primary-light: rgba(37, 99, 235, 0.1);
            
            --success: #16a34a;
            --warning: #d97706;
            --danger: #dc2626;
            --info: #0284c7;

            --input-bg: #ffffff;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 15px -3px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
        }

        /* DARK MODE OVERRIDES */
        [data-theme="dark"] {
            --bg-body: #0b1120;
            --surface: #131c31;
            --surface-secondary: #1a2642;
            --border-color: rgba(255, 255, 255, 0.1);
            --border-hover: rgba(96, 165, 250, 0.35);
            
            --text-main: #f8fafc;
            --text-muted: #cbd5e1;
            --text-dim: #94a3b8;
            
            --primary: #3b82f6;
            --primary-blue: #60a5fa;
            --primary-light: rgba(59, 130, 246, 0.2);
            
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;

            --input-bg: rgba(15, 23, 42, 0.7);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.2);
            --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 15px 30px rgba(0, 0, 0, 0.6);
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body, input, button, select, textarea {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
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

        .brand-logo-img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: contain;
            background: #fff;
            padding: 2px;
            border: 1px solid var(--border-color);
        }

        .brand-default-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #1e40af, #2563eb);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            box-shadow: 0 3px 8px rgba(30, 64, 175, 0.25);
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
            gap: 0.4rem;
            list-style: none;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--text-muted);
            text-decoration: none;
            padding: 0.5rem 0.95rem;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: var(--primary-blue);
            background: var(--surface-secondary);
        }

        .nav-link.active {
            color: var(--primary);
            background: var(--primary-light);
            border: 1px solid var(--primary-blue);
            font-weight: 700;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* THEME TOGGLE BUTTON */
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
        }

        .btn-theme-toggle:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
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
            background: #2563eb;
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
            background: rgba(30, 64, 175, 0.12);
            color: var(--primary-blue);
            border: 1px solid rgba(37, 99, 235, 0.25);
            padding: 0.12rem 0.5rem;
            border-radius: 99px;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn-logout {
            background: rgba(220, 38, 38, 0.1);
            color: var(--danger);
            border: 1px solid rgba(220, 38, 38, 0.25);
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.82rem;
        }

        .btn-logout:hover {
            background: var(--danger);
            color: #fff;
        }

        /* CONTAINER */
        .container {
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem 2rem;
            flex: 1;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.8rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title h2 {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--text-main);
            margin-bottom: 0.2rem;
        }

        .page-title p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .page-actions {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        /* BUTTONS */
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

        .btn-primary {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 2px 6px rgba(30, 64, 175, 0.2);
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: var(--surface-secondary);
            color: var(--text-main);
            border-color: var(--border-color);
        }

        .btn-secondary:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        .btn-success {
            background: var(--success);
            color: #fff;
        }

        .btn-warning {
            background: var(--warning);
            color: #fff;
        }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .btn-sm {
            padding: 0.38rem 0.75rem;
            font-size: 0.82rem;
            border-radius: 8px;
        }

        /* CARD */
        .card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.8rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 1.8rem;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.4rem;
        }

        .card-header h3 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-main);
        }

        /* ALERTS */
        .alert {
            padding: 0.9rem 1.3rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #15803d;
        }

        [data-theme="dark"] .alert-success {
            background: rgba(22, 163, 74, 0.2);
            border-color: rgba(22, 163, 74, 0.4);
            color: #86efac;
        }

        .alert-danger {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
        }

        [data-theme="dark"] .alert-danger {
            background: rgba(220, 38, 38, 0.2);
            border-color: rgba(220, 38, 38, 0.4);
            color: #fca5a5;
        }

        .alert-dismiss {
            background: transparent;
            border: none;
            color: currentColor;
            cursor: pointer;
            font-size: 1.1rem;
            opacity: 0.7;
        }

        /* TABLES */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            color: var(--text-main);
        }

        .table th {
            background: var(--surface-secondary);
            color: var(--text-muted);
            text-align: left;
            padding: 0.85rem 1rem;
            font-size: 0.82rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 2px solid var(--border-color);
        }

        .table td {
            padding: 0.95rem 1rem;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.92rem;
            vertical-align: middle;
        }

        .table tr:last-child td { border-bottom: none; }

        .table tbody tr:hover {
            background: var(--surface-secondary);
        }

        /* BADGES */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.65rem;
            border-radius: 99px;
            font-size: 0.76rem;
            font-weight: 800;
        }

        .badge-safe {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
        }

        .badge-warning {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fcd34d;
        }

        .badge-danger {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }

        .badge-category {
            background: var(--primary-light);
            color: var(--primary-blue);
            border: 1px solid var(--border-color);
        }

        [data-theme="dark"] .badge-safe {
            background: rgba(22, 163, 74, 0.2);
            color: #86efac;
            border-color: rgba(22, 163, 74, 0.4);
        }

        [data-theme="dark"] .badge-warning {
            background: rgba(217, 119, 6, 0.2);
            color: #fde68a;
            border-color: rgba(217, 119, 6, 0.4);
        }

        [data-theme="dark"] .badge-danger {
            background: rgba(220, 38, 38, 0.2);
            color: #fca5a5;
            border-color: rgba(220, 38, 38, 0.4);
        }

        [data-theme="dark"] .badge-category {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
            border-color: rgba(59, 130, 246, 0.35);
        }

        /* MODAL */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 1rem;
        }

        .modal-overlay.active { display: flex; }

        .modal-box {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            max-width: 480px;
            width: 100%;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
        }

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
            .navbar-nav { order: 3; width: 100%; overflow-x: auto; padding-top: 0.5rem; }
            .container { padding: 1.5rem 1rem; }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- TOP NAVBAR -->
    <nav class="navbar">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
            @if($bSetting->logo_url)
                <img src="{{ $bSetting->logo_url }}" alt="Logo" class="brand-logo-img">
            @else
                <div class="brand-default-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.77 3.77Z"/></svg>
                </div>
            @endif
            <div class="brand-text">
                <h1>{{ $bSetting->nama_bengkel }}</h1>
                <span>Panel Admin Gudang</span>
            </div>
        </a>

        <ul class="navbar-nav">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.spareparts.index') }}" class="nav-link {{ request()->routeIs('admin.spareparts.*') ? 'active' : '' }}">
                    Suku Cadang
                </a>
            </li>
            <li>
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    Jasa Servis
                </a>
            </li>
            <li>
                <a href="{{ route('admin.settings.edit') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    Profil Bengkel
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}" target="_blank" class="nav-link" title="Buka layar antrean di tab baru">
                    Layar Monitor &nearr;
                </a>
            </li>
        </ul>

        <div class="navbar-right">
            <!-- THEME TOGGLE (LIGHT / DARK) -->
            <button type="button" class="btn-theme-toggle" onclick="toggleTheme()" title="Ubah Mode Terang / Gelap">
                <span id="themeLabel">Mode Gelap</span>
            </button>

            <div class="user-pill">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <span class="role-badge">{{ auth()->user()->role }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout" title="Keluar">Logout</button>
            </form>
        </div>
    </nav>

    <!-- CONTENT WRAPPER -->
    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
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
        {{ $bSetting->nama_bengkel }} &bull; Sistem Terpadu Manajemen & POS Bengkel
    </footer>

    <script>
        // THEME MANAGEMENT (DEFAULT: LIGHT)
        function initTheme() {
            const savedTheme = localStorage.getItem('app-theme') || 'light';
            setTheme(savedTheme);
        }

        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('app-theme', theme);

            const label = document.getElementById('themeLabel');

            if (theme === 'dark') {
                if (label) label.textContent = 'Mode Terang';
            } else {
                if (label) label.textContent = 'Mode Gelap';
            }
        }

        function toggleTheme() {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            setTheme(next);
        }

        initTheme();
    </script>
    @yield('scripts')
</body>
</html>
