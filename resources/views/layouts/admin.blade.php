<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ $settings->site_name ?? config('app.name') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --black: #0a0a0a;
            --black2: #111111;
            --black3: #1a1a1a;
            --black4: #222222;
            --red: #c0392b;
            --red-dim: #7f1d1d;
            --gold: #d4af37;
            --gold-dim: #a07c20;
            --white: #f5f5f5;
            --muted: #6b6b6b;
            --border: #2a2a2a;
            --sidebar-w: 260px;
            --topbar-h: 64px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            font-size: 15px;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--black);
            color: var(--white);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: var(--black2);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--red-dim);
            border-radius: 2px;
        }

        /* ─────────── SIDEBAR ─────────── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--black2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-brand .logo-text {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 3px;
            color: var(--white);
            line-height: 1;
        }

        .sidebar-brand .logo-text span {
            color: var(--red);
        }

        .sidebar-brand .logo-sub {
            font-size: 0.65rem;
            letter-spacing: 4px;
            color: var(--muted);
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 16px 0;
        }

        .nav-section-label {
            font-size: 0.6rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--muted);
            padding: 14px 20px 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: #9a9a9a;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .2s ease;
            position: relative;
        }

        .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 0.9rem;
        }

        .nav-link .badge {
            margin-left: auto;
            background: var(--red);
            color: #fff;
            font-size: 0.65rem;
            font-family: 'JetBrains Mono', monospace;
            padding: 2px 7px;
            border-radius: 10px;
        }

        .nav-link:hover {
            color: var(--white);
            background: rgba(255, 255, 255, 0.04);
            border-left-color: var(--red-dim);
        }

        .nav-link.active {
            color: var(--white);
            background: rgba(192, 57, 43, 0.12);
            border-left-color: var(--red);
        }

        .nav-link.active i {
            color: var(--red);
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--red), var(--red-dim));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem;
            color: #fff;
            flex-shrink: 0;
        }

        .admin-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--white);
        }

        .admin-role {
            font-size: 0.65rem;
            color: var(--gold);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 9px 14px;
            background: rgba(192, 57, 43, 0.1);
            border: 1px solid rgba(192, 57, 43, 0.3);
            color: var(--red);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: var(--red);
            color: #fff;
        }

        /* ─────────── MAIN AREA ─────────── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ─────────── TOPBAR ─────────── */
        .topbar {
            height: var(--topbar-h);
            background: var(--black2);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 28px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .topbar-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.4rem;
            letter-spacing: 2px;
            color: var(--white);
        }

        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            color: var(--muted);
            margin-left: auto;
        }

        .topbar-breadcrumb a {
            color: var(--muted);
            text-decoration: none;
        }

        .topbar-breadcrumb a:hover {
            color: var(--gold);
        }

        .topbar-breadcrumb span {
            color: var(--red);
        }

        /* ─────────── CONTENT ─────────── */
        .content {
            flex: 1;
            padding: 28px;
        }

        /* ─────────── ALERTS ─────────── */
        .alert {
            padding: 12px 18px;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 3px solid transparent;
        }

        .alert-success {
            background: rgba(22, 101, 52, 0.2);
            border-left-color: #22c55e;
            color: #86efac;
        }

        .alert-danger {
            background: rgba(127, 29, 29, 0.3);
            border-left-color: var(--red);
            color: #fca5a5;
        }

        .alert-info {
            background: rgba(30, 58, 138, 0.2);
            border-left-color: #3b82f6;
            color: #93c5fd;
        }

        /* ─────────── CARD ─────────── */
        .card {
            background: var(--black3);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        .card-header {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem;
            letter-spacing: 2px;
            color: var(--white);
        }

        .card-body {
            padding: 22px;
        }

        /* ─────────── FORM ELEMENTS ─────────── */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            background: var(--black4);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.15);
        }

        .form-control::placeholder {
            color: #555;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        /* ─────────── BUTTONS ─────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 6px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .2s;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: var(--red);
            color: #fff;
        }

        .btn-primary:hover {
            background: #a93226;
            color: #fff;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--black);
        }

        .btn-gold:hover {
            background: var(--gold-dim);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--white);
        }

        .btn-outline:hover {
            border-color: var(--muted);
        }

        .btn-danger {
            background: rgba(192, 57, 43, 0.2);
            border: 1px solid var(--red-dim);
            color: var(--red);
        }

        .btn-danger:hover {
            background: var(--red);
            color: #fff;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.78rem;
        }

        /* ─────────── TABLE ─────────── */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        thead th {
            padding: 10px 16px;
            text-align: left;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }

        tbody td {
            padding: 13px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            color: #ccc;
            vertical-align: middle;
        }

        tbody tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* ─────────── BADGE ─────────── */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .badge-active {
            background: rgba(34, 197, 94, 0.15);
            color: #86efac;
        }

        .badge-inactive {
            background: rgba(107, 114, 128, 0.2);
            color: #9ca3af;
        }

        .badge-unread {
            background: rgba(59, 130, 246, 0.15);
            color: #93c5fd;
        }

        .badge-read {
            background: rgba(107, 114, 128, 0.2);
            color: #9ca3af;
        }

        .badge-replied {
            background: rgba(212, 175, 55, 0.15);
            color: var(--gold);
        }

        /* ─────────── MOBILE ─────────── */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--white);
            font-size: 1.2rem;
            cursor: pointer;
            padding: 4px 8px;
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- ── SIDEBAR ── --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="logo-text">K<span>ii</span>oshi</div>
            <div class="logo-sub">Admin Panel</div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>

            <div class="nav-section-label">Content</div>
            <a href="{{ route('admin.hero.index') }}"
                class="nav-link {{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Hero Section
            </a>
            <a href="{{ route('admin.profile.index') }}"
                class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-tie"></i> Profile
            </a>
            <a href="{{ route('admin.projects.index') }}"
                class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                <i class="fa-solid fa-folder-open"></i> Projects
            </a>
            <a href="{{ route('admin.skills.index') }}"
                class="nav-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bolt"></i> Skills
            </a>
            <a href="{{ route('admin.services.index') }}"
                class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i> Services
            </a>

            <div class="nav-section-label">Inbox</div>
            <a href="{{ route('admin.messages.index') }}"
                class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope"></i> Messages
                @php $unread = \App\Models\Message::where('status','unread')->count(); @endphp
                @if($unread > 0)
                <span class="badge">{{ $unread }}</span>
                @endif
            </a>

            <div class="nav-section-label">System</div>
            <a href="{{ route('admin.settings.index') }}"
                class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders"></i> Site Settings
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="admin-info">
                <div class="admin-avatar">{{ strtoupper(substr(Auth::user()->username, 0, 1)) }}</div>
                <div>
                    <div class="admin-name">{{ Auth::user()->username }}</div>
                    <div class="admin-role">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- ── MAIN ── --}}
    <div class="main-wrapper">

        {{-- TOPBAR --}}
        <header class="topbar">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <nav class="topbar-breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Home</a>
                <span>/</span>
                @yield('breadcrumb', 'Dashboard')
            </nav>
        </header>

        {{-- ALERTS --}}
        <div style="padding: 0 28px; padding-top: 22px;">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
            </div>
            @endif
            @if($errors->any())
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- PAGE CONTENT --}}
        <main class="content">
            @yield('content')
        </main>

    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        // Auto-dismiss alerts after 4s
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => {
                el.style.transition = 'opacity .4s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 400);
            });
        }, 4000);
    </script>

    @stack('scripts')
</body>

</html>