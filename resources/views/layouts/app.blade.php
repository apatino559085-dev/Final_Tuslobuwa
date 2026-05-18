<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Tuslob Buwa POS & Inventory Monitoring System">
    <title>{{ config('app.name', 'Tuslob Buwa POS') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,700;0,800;0,900;1,700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            --bg-body: #FAF7F2;
            --bg-sidebar: #FFFFFF;
            --bg-card: #FFFFFF;
            --accent: #5C3A21;
            --accent-glow: rgba(92, 58, 33, 0.1);
            --text-primary: #3E2723;
            --text-secondary: #8D6E63;
            --border: rgba(92, 58, 33, 0.15);
            --glass: rgba(255, 255, 255, 0.85);
            --radius-lg: 24px;
            --radius-md: 16px;
            --shadow-premium: 0 10px 30px -10px rgba(92, 58, 33, 0.1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-primary);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Noise Texture */
        body::after {
            content: ""; position: fixed; inset: 0; opacity: 0.02; z-index: 9999; pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        .sidebar {
            width: 320px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 2.5rem 1.5rem;
            flex-shrink: 0;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 3.5rem;
            padding: 0 1rem;
            text-decoration: none;
        }

        .brand-logo {
            width: 48px; height: 48px;
            background: var(--accent);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            color: #FFFFFF;
            box-shadow: 0 8px 20px rgba(92, 58, 33, 0.2);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        .nav-section { margin-bottom: 2.5rem; }
        .nav-label {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--text-secondary);
            margin-bottom: 1rem;
            padding-left: 1rem;
            opacity: 0.6;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 600;
            border-radius: var(--radius-md);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 0.5rem;
        }

        .nav-link:hover {
            color: var(--accent);
            background: var(--accent-glow);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: var(--accent);
            color: #FFFFFF;
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px var(--accent-glow);
        }

        .nav-link i { width: 20px; height: 20px; stroke-width: 2.2; }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }

        header {
            height: 100px;
            padding: 0 4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--glass);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            z-index: 50;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.01em;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.5rem 0.5rem 0.5rem 1.25rem;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 50px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 10px var(--accent-glow);
        }

        .user-profile:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
        }

        .user-info span { display: block; }
        .user-name { font-weight: 700; font-size: 0.9rem; color: var(--text-primary); }
        .user-role { font-size: 0.7rem; color: var(--accent); text-transform: uppercase; font-weight: 800; }

        .user-avatar {
            width: 40px; height: 40px;
            background: var(--accent);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; color: #FFFFFF;
        }

        .scroll-area {
            flex: 1;
            padding: 4rem;
            overflow-y: auto;
            scrollbar-width: none;
        }

        .scroll-area::-webkit-scrollbar { display: none; }

        /* Generic Premium Components */
        .card-premium {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 2.5rem;
            box-shadow: var(--shadow-premium);
            transition: transform 0.3s, border-color 0.3s;
        }

        .card-premium:hover {
            border-color: var(--accent);
            transform: translateY(-5px);
        }

        .btn-premium {
            background: var(--accent);
            color: #FFFFFF;
            padding: 1rem 2rem;
            border-radius: 12px;
            border: none;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px var(--accent-glow);
            filter: brightness(1.1);
        }

        .badge-premium {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Flash Messages */
        .flash-msg {
            position: fixed; top: 2rem; left: 50%; transform: translateX(-50%);
            background: #10B981; color: white;
            padding: 1.25rem 2.5rem; border-radius: 16px;
            font-weight: 700; z-index: 1000;
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.2);
            animation: slideDown 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex; align-items: center; gap: 10px;
        }

        @keyframes slideDown { from { transform: translate(-50%, -100%); opacity: 0; } to { transform: translate(-50%, 0); opacity: 1; } }
    </style>
</head>
<body>
    @if(session('success'))
        <div class="flash-msg">
            <i data-lucide="check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <aside class="sidebar">
        <a href="/" class="brand">
            <div class="brand-name">Tuslob Buwa</div>
        </a>

        <div class="nav-section">
            <p class="nav-label">Management</p>
            @if(auth()->check())
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i data-lucide="layout-grid"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.menu') }}" class="nav-link {{ request()->routeIs('admin.menu') ? 'active' : '' }}">
                        <i data-lucide="book-open"></i> Menu
                    </a>
                @endif

                @if(auth()->user()->role === 'cashier')
                    <a href="{{ route('cashier') }}" class="nav-link {{ request()->routeIs('cashier') ? 'active' : '' }}">
                        <i data-lucide="clipboard-list"></i> Active Orders
                    </a>
                @endif
            @endif
        </div>

        @if(auth()->check() && in_array(auth()->user()->role, ['owner', 'manager', 'admin']))
        <div class="nav-section">
            <p class="nav-label">Insights</p>
            <a href="{{ route('sales') }}" class="nav-link {{ request()->routeIs('sales') ? 'active' : '' }}">
                <i data-lucide="line-chart"></i> Sales Report
            </a>
        </div>
        @endif

        <div style="margin-top: auto;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="nav-link" style="color: #EF4444; opacity: 0.8;">
                    <i data-lucide="log-out"></i> Logout
                </a>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header>
            <div class="page-title">@yield('header_title', 'Overview')</div>
            <div class="header-right" style="display: flex; align-items: center; gap: 2rem;">
                <div style="text-align: right; opacity: 0.5; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;">
                    {{ now()->format('D, M d, Y') }}
                </div>
                @if(auth()->check())
                    <div class="user-profile">
                        <div class="user-info">
                            <span class="user-name">{{ Auth::user()->name }}</span>
                            <span class="user-role">{{ Auth::user()->role }}</span>
                        </div>
                        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->username ?? 'U', 0, 1)) }}</div>
                    </div>
                @endif
            </div>
        </header>

        <div class="scroll-area">
            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
