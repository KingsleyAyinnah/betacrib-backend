<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BetaCrib Admin Portal')</title>
    
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            purple: '#7000FF',
                            pink: '#FF007A',
                        },
                        dark: {
                            bg: '#050505',
                            card: '#1A1A1A',
                            text: '#F3F4F6',
                            border: '#2A2A2A',
                            muted: '#9CA3AF'
                        },
                        light: {
                            bg: '#FAFAFA',
                            card: '#FFFFFF',
                            text: '#111111',
                            border: '#E5E7EB',
                            muted: '#6B7280'
                        }
                    },
                    borderRadius: {
                        'premium': '16px',
                    }
                }
            }
        }
    </script>
    
    <!-- Custom styling to handle specific layout needs -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .brand-gradient-bg {
            background: linear-gradient(135deg, #7000FF 0%, #FF007A 100%);
        }
        .brand-gradient-text {
            background: linear-gradient(135deg, #7000FF 0%, #FF007A 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .brand-gradient-border {
            border-image: linear-gradient(135deg, #7000FF 0%, #FF007A 100%) 1;
        }
        /* Bento Box shadow details */
        .bento-shadow-light {
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
        }
        .bento-shadow-dark {
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.4);
        }
    </style>
    
    <!-- Initialize Theme Mode -->
    <script>
        if (localStorage.getItem('admin-theme') === 'dark' || (!('admin-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        } else {
            document.documentElement.classList.add('light');
            document.documentElement.classList.remove('dark');
        }
    </script>
    @yield('styles')
</head>
<body class="bg-light-bg text-light-text dark:bg-dark-bg dark:text-dark-text min-h-screen flex">

    <!-- Sidebar Navigation -->
    <aside class="w-64 border-r border-light-border dark:border-dark-border bg-light-card dark:bg-dark-card flex flex-col justify-between h-screen sticky top-0 z-30 transition-all duration-300">
        <div>
            <!-- Sidebar Brand Header -->
            <div class="p-6 border-b border-light-border dark:border-dark-border flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
                    <span class="brand-gradient-bg w-8 h-8 rounded-full flex items-center justify-center text-white font-display font-black text-lg">B</span>
                    <span class="font-display font-black text-xl tracking-tight brand-gradient-text">BetaCrib</span>
                </a>
                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider bg-brand-purple/10 text-brand-purple border border-brand-purple/20">Staff</span>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1 overflow-y-auto max-h-[calc(100vh-160px)]">
                <p class="text-[10px] font-bold text-light-muted dark:text-dark-muted uppercase tracking-wider px-3 mb-2">Core Console</p>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.dashboard') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.users.*') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span>Users Registry</span>
                </a>

                <a href="{{ route('admin.kyc.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.kyc.*') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <span>KYC Moderation</span>
                </a>

                <a href="{{ route('admin.properties.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.properties.*') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Properties Registry</span>
                </a>

                <p class="text-[10px] font-bold text-light-muted dark:text-dark-muted uppercase tracking-wider px-3 pt-4 mb-2">Fintech & PMS</p>

                <a href="{{ route('admin.leases.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.leases.*') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Leases Directory</span>
                </a>

                <a href="{{ route('admin.escrows.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.escrows.*') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span>Escrow Splits</span>
                </a>

                <a href="{{ route('admin.disputes.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.disputes.*') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span>Disputes Console</span>
                </a>

                <a href="{{ route('admin.maintenance.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.maintenance.*') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>Maintenance Tickets</span>
                </a>

                <p class="text-[10px] font-bold text-light-muted dark:text-dark-muted uppercase tracking-wider px-3 pt-4 mb-2">Backoffice</p>

                <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.reports') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Reports & Exports</span>
                </a>

                <a href="{{ route('admin.audit-logs') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.audit-logs') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Activity Audits</span>
                </a>

                <a href="{{ route('admin.settings') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-premium text-sm font-medium transition-all duration-200 {{ Route::is('admin.settings') ? 'brand-gradient-bg text-white shadow-md' : 'text-light-text hover:bg-black/5 dark:text-dark-text dark:hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                    <span>System Settings</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer Admin Profiling -->
        @if(isset($currentAdmin))
        <div class="p-4 border-t border-light-border dark:border-dark-border flex items-center justify-between">
            <div class="flex items-center space-x-3 overflow-hidden">
                <div class="w-9 h-9 rounded-full bg-brand-purple/20 flex items-center justify-center font-bold text-brand-purple border border-brand-purple/30 flex-shrink-0">
                    {{ strtoupper(substr($currentAdmin->full_name, 0, 2)) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold truncate">{{ $currentAdmin->full_name }}</p>
                    <p class="text-[10px] text-light-muted dark:text-dark-muted font-medium capitalize">{{ $currentAdmin->role->name ?? 'Staff' }}</p>
                </div>
            </div>
            
            <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-light-muted hover:text-red-500 dark:text-dark-muted dark:hover:text-red-400 p-1.5 rounded-premium hover:bg-red-500/10 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
        @endif
    </aside>

    <!-- Main Workspace Container -->
    <div class="flex-1 flex flex-col min-h-screen">
        
        <!-- Header -->
        <header class="h-16 border-b border-light-border dark:border-dark-border bg-light-card dark:bg-dark-card px-8 flex items-center justify-between sticky top-0 z-20 transition-all duration-300">
            <h1 class="font-display font-bold text-lg">@yield('page_title', 'System Console')</h1>
            
            <div class="flex items-center space-x-4">
                <!-- Theme Toggle Button -->
                <button id="theme-toggle" class="p-2 rounded-premium bg-light-bg hover:bg-black/5 dark:bg-dark-bg dark:hover:bg-white/5 border border-light-border dark:border-dark-border transition-all duration-200 text-light-muted dark:text-dark-muted">
                    <!-- Light Mode Icon -->
                    <svg id="theme-toggle-light-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m2.828 0l-.707-.707m12.02-12.02l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                    <!-- Dark Mode Icon -->
                    <svg id="theme-toggle-dark-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>
                
                <div class="h-6 w-px bg-light-border dark:bg-dark-border"></div>

                <!-- App Live indicator -->
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-semibold text-light-muted dark:text-dark-muted">API Online</span>
                </div>
            </div>
        </header>

        <!-- Main Inner Content View -->
        <main class="flex-1 p-8 overflow-y-auto">
            <!-- Alert Notifications -->
            @if(session('success'))
            <div class="mb-6 p-4 rounded-premium bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-sm font-semibold flex items-center space-x-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 p-4 rounded-premium bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 text-sm font-semibold space-y-1">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
            @endif

            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="py-4 border-t border-light-border dark:border-dark-border text-center text-xs text-light-muted dark:text-dark-muted font-medium transition-all duration-300">
            &copy; {{ date('Y') }} BetaCrib Nigeria. Proprietary Financial & Leasing Systems.
        </footer>
    </div>

    <!-- Theme Toggling Logic -->
    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        
        function updateIcons() {
            if (document.documentElement.classList.contains('dark')) {
                themeToggleLightIcon.classList.remove('hidden');
                themeToggleDarkIcon.classList.add('hidden');
            } else {
                themeToggleLightIcon.classList.add('hidden');
                themeToggleDarkIcon.classList.remove('hidden');
            }
        }
        
        updateIcons();
        
        themeToggleBtn.addEventListener('click', function() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
                localStorage.setItem('admin-theme', 'light');
            } else {
                document.documentElement.classList.remove('light');
                document.documentElement.classList.add('dark');
                localStorage.setItem('admin-theme', 'dark');
            }
            updateIcons();
        });
    </script>
    @yield('scripts')
</body>
</html>
