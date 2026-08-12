<!DOCTYPE html>
<html lang="en" class="dark" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CreatorBoost – AI-powered YouTube SEO optimization platform for creators in Davao City, Philippines. Boost views, grow your audience, and rank higher with ease.">
    <title>@yield('title', 'CreatorBoost – YouTube SEO Platform')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Inline critical theme script to prevent flash --}}
    <script>
        (function() {
            const theme = localStorage.getItem('cb-theme') || 'dark';
            const root = document.getElementById('html-root') || document.documentElement;
            root.className = theme;
        })();
    </script>
</head>
<body class="bg-cb-bg text-cb-text font-outfit antialiased transition-colors duration-300">

    @guest
        <main class="min-h-screen">
            @yield('content')
        </main>
    @endguest

    @auth
        {{-- Mobile overlay --}}
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

        <div class="flex h-screen overflow-hidden">

            {{-- ===================== SIDEBAR ===================== --}}
            <aside id="sidebar" class="sidebar fixed inset-y-0 left-0 z-50 flex flex-col w-64 bg-cb-surface border-r border-cb-border transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:z-auto">
            <div class="flex items-center gap-3 px-5 py-5 border-b border-cb-border flex-shrink-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cb-red to-cb-red-dark flex items-center justify-center shadow-lg shadow-cb-red/30">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.2 8.2 0 0 0 4.8 1.54V6.78a4.85 4.85 0 0 1-1.03-.09z"/></svg>
                </div>
                <div>
                    <div class="text-base font-bold text-cb-text leading-tight">CreatorBoost</div>
                    <div class="text-[10px] text-cb-muted uppercase tracking-widest font-medium">YT SEO Platform</div>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden ml-auto text-cb-muted hover:text-cb-text transition-colors p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Channel Badge --}}
            <div class="mx-4 mt-4 mb-2 p-3 rounded-xl bg-cb-surface-2 border border-cb-border flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-cb-accent to-purple-500 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()?->user()?->name ?? 'U', 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-sm font-semibold text-cb-text truncate">{{ auth()?->user()?->name ?? 'User' }}</div>
                    <div class="text-xs text-cb-muted truncate">{{ auth()?->user()?->email ?? 'user@example.com' }}</div>
                </div>
                <div class="flex-shrink-0">
                    @if(auth()->user()->is_super_admin)
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-cb-purple/15 text-cb-purple border border-cb-purple/25">ADMIN</span>
                    @elseif(auth()->user()->subscription_tier === 'pro')
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/25">PRO</span>
                    @elseif(auth()->user()->subscription_tier === 'premium')
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-cb-accent/15 text-cb-accent border border-cb-accent/25">PREM</span>
                    @else
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-cb-muted/15 text-cb-muted border border-cb-muted/25">FREE</span>
                    @endif
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto py-2 px-3 space-y-0.5">
                <p class="text-[10px] font-semibold text-cb-muted uppercase tracking-widest px-2 pt-3 pb-1.5">Main</p>
                @php
                    $navItems = [
                        ['id' => 'overview',     'label' => 'Overview',         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
                        ['id' => 'upload-video', 'label' => 'Upload Video',     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6H16a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v8"/>'],
                        ['id' => 'seo-scorer',   'label' => 'SEO Scorer',       'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'],
                        ['id' => 'ai-recommend', 'label' => 'AI Recommendations','icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>'],
                    ];
                @endphp
                @foreach($navItems as $item)
                <a href="#" data-tab="{{ $item['id'] }}" onclick="switchTab('{{ $item['id'] }}'); return false;"
                   class="nav-link {{ $item['id'] === 'overview' ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 group
                          text-cb-muted hover:text-cb-text hover:bg-cb-surface-2
                          [&.active]:bg-cb-red/10 [&.active]:text-cb-red [&.active]:shadow-sm">
                    <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                    <span>{{ $item['label'] }}</span>
                    @if($item['id'] === 'ai-recommend')
                        <span class="ml-auto px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-cb-accent/20 text-cb-accent">AI</span>
                    @endif
                </a>
                @endforeach

                <p class="text-[10px] font-semibold text-cb-muted uppercase tracking-widest px-2 pt-4 pb-1.5">Account</p>
                <a href="#" data-tab="settings" onclick="switchTab('settings'); return false;"
                   class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                          text-cb-muted hover:text-cb-text hover:bg-cb-surface-2
                          [&.active]:bg-cb-red/10 [&.active]:text-cb-red">
                    <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Settings</span>
                </a>

                @if(auth()->user()->is_super_admin)
                    <p class="text-[10px] font-semibold text-cb-muted uppercase tracking-widest px-2 pt-4 pb-1.5">Super Admin</p>
                    <a href="#" data-tab="admin" onclick="switchTab('admin'); return false;"
                       class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                              text-cb-muted hover:text-cb-text hover:bg-cb-surface-2
                              [&.active]:bg-cb-red/10 [&.active]:text-cb-red">
                        <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Accounts Monitor</span>
                    </a>
                @endif
            </nav>

            {{-- Sidebar Footer --}}
            <div class="px-4 py-4 border-t border-cb-border flex-shrink-0">
                <div class="flex items-center gap-2.5 p-2.5 rounded-xl bg-gradient-to-r from-cb-red/10 to-cb-accent/10 border border-cb-red/20">
                    <div class="w-7 h-7 rounded-lg bg-cb-red/20 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-cb-red" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-cb-text">YouTube Connected</p>
                        <p class="text-[10px] text-cb-muted truncate">juandcreates</p>
                    </div>
                    <div class="w-2 h-2 rounded-full bg-emerald-400 flex-shrink-0 ml-auto animate-pulse"></div>
                </div>
            </div>
        </aside>

        {{-- ===================== MAIN AREA ===================== --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            {{-- Top Header --}}
            <header class="flex-shrink-0 flex items-center gap-3 px-4 md:px-6 py-3.5 bg-cb-surface border-b border-cb-border">
                {{-- Mobile menu button --}}
                <button onclick="toggleSidebar()" class="lg:hidden text-cb-muted hover:text-cb-text transition-colors p-1.5 rounded-lg hover:bg-cb-surface-2" id="mobile-menu-btn" aria-label="Open menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                {{-- Page title --}}
                <div class="flex-1 min-w-0">
                    <h1 id="page-title" class="text-base font-bold text-cb-text truncate">Dashboard Overview</h1>
                    <p id="page-subtitle" class="text-xs text-cb-muted hidden sm:block">Welcome back, {{ explode(' ', auth()?->user()?->name ?? 'Guest')[0] }}! Your channel is growing.</p>
                </div>

                <div class="hidden lg:flex flex-1 justify-center px-4">
                    <div class="relative w-full max-w-md">
                        <input type="search" placeholder="Search videos, analytics, or keyword ideas..." class="cb-input pl-11 pr-4 py-3 w-full rounded-full" />
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-cb-muted">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1111.5 4.5a7.5 7.5 0 015.15 12.65z"/></svg>
                        </span>
                    </div>
                </div>

                {{-- Header actions --}}
                <div class="flex items-center gap-2">
                    <button onclick="toggleTheme()" id="theme-btn" aria-label="Toggle theme"
                        class="relative w-9 h-9 rounded-xl bg-cb-surface-2 border border-cb-border flex items-center justify-center text-cb-muted hover:text-cb-text hover:bg-cb-surface-3 transition-all duration-200">
                        <svg id="icon-moon" class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg id="icon-sun" class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>

                    {{-- Notifications --}}
                    <button class="relative w-9 h-9 rounded-xl bg-cb-surface-2 border border-cb-border flex items-center justify-center text-cb-muted hover:text-cb-text hover:bg-cb-surface-3 transition-all duration-200" aria-label="Notifications">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 rounded-full bg-cb-red"></span>
                    </button>

                    <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-cb-red hover:text-cb-text">Log out</button>
                    </form>

                    {{-- Avatar --}}
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cb-accent to-purple-500 flex items-center justify-center text-white text-sm font-bold cursor-pointer">JD</div>
                </div>
            </header>

            {{-- Main Content --}}
            <main class="flex-1 overflow-y-auto bg-cb-bg">
                @yield('content')
            </main>
        </div>
    </div>
    @endauth

    <script>
        // =========== THEME ===========
        function applyTheme(theme) {
            const root = document.getElementById('html-root') || document.documentElement;
            root.className = theme;
            localStorage.setItem('cb-theme', theme);
        }
        function toggleTheme() {
            const root = document.getElementById('html-root') || document.documentElement;
            applyTheme(root.classList.contains('dark') ? 'light' : 'dark');
        }

        // =========== SIDEBAR ===========
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const isOpen = !sidebar.classList.contains('-translate-x-full');
            sidebar.classList.toggle('-translate-x-full', isOpen);
            overlay.classList.toggle('hidden', isOpen);
        }

        // =========== TAB SWITCHING ===========
        const tabMeta = {
            'overview':      { title: 'Dashboard Overview',         subtitle: 'Welcome back, {{ explode(' ', auth()?->user()?->name ?? 'Guest')[0] }}! Your channel is growing.' },
            'upload-video':  { title: 'Upload Video',              subtitle: 'Upload and prep your next video for SEO scoring.' },
            'seo-scorer':    { title: 'SEO Scoring Engine',        subtitle: 'Analyze and optimize your video metadata in real-time.' },
            'ai-recommend':  { title: 'AI Recommendations',        subtitle: 'Generate AI-powered titles, tags & content inspiration.' },
            'settings':      { title: 'Settings',                  subtitle: 'Manage your preferences, theme, and API connections.' },
            'admin':         { title: 'Accounts & Subscriptions Monitor', subtitle: 'Manage registered user accounts, role definitions, and billing plans.' },
        };
        function switchTab(id) {
            // Update nav links
            document.querySelectorAll('.nav-link').forEach(el => {
                el.classList.toggle('active', el.dataset.tab === id);
            });
            // Update panels
            document.querySelectorAll('.tab-panel').forEach(el => {
                el.classList.toggle('hidden', el.dataset.panel !== id);
            });
            // Update header
            const meta = tabMeta[id];
            if (meta) {
                document.getElementById('page-title').textContent = meta.title;
                document.getElementById('page-subtitle').textContent = meta.subtitle;
            }
            // Close mobile sidebar
            if (window.innerWidth < 1024) toggleSidebar();
        }

        // Init: activate first tab
        document.addEventListener('DOMContentLoaded', () => {
            switchTab('overview');
        });
    </script>

    @stack('scripts')
</body>
</html>
