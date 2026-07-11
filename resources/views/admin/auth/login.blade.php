<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BetaCrib</title>
    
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
                        },
                        light: {
                            bg: '#FAFAFA',
                            card: '#FFFFFF',
                            text: '#111111',
                            border: '#E5E7EB',
                        }
                    },
                    borderRadius: {
                        'premium': '16px',
                    }
                }
            }
        }
    </script>
    <style>
        .brand-gradient-bg {
            background: linear-gradient(135deg, #7000FF 0%, #FF007A 100%);
        }
        .brand-gradient-text {
            background: linear-gradient(135deg, #7000FF 0%, #FF007A 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
    <script>
        if (localStorage.getItem('admin-theme') === 'dark' || (!('admin-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.add('light');
        }
    </script>
</head>
<body class="bg-light-bg text-light-text dark:bg-dark-bg dark:text-dark-text min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border p-8 rounded-premium shadow-2xl transition-all duration-300">
        
        <!-- Logo / Brand Header -->
        <div class="text-center mb-8">
            <span class="brand-gradient-bg w-12 h-12 rounded-full flex items-center justify-center text-white font-display font-black text-2xl mx-auto mb-3">B</span>
            <h1 class="font-display font-black text-2xl tracking-tight brand-gradient-text">BetaCrib Console</h1>
            <p class="text-xs text-slate-500 mt-1">Authorized personnel only. Activities are audited.</p>
        </div>

        @if($errors->any())
        <div class="mb-6 p-4 rounded-premium bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 text-xs font-semibold space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        @if(session('success'))
        <div class="mb-6 p-4 rounded-premium bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Email Address</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-3 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/20 focus:ring-2 focus:ring-brand-purple focus:border-transparent outline-none transition duration-200 text-sm">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Password</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-4 py-3 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/20 focus:ring-2 focus:ring-brand-purple focus:border-transparent outline-none transition duration-200 text-sm">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 shadow-lg shadow-brand-purple/20 active:scale-[0.98] transition-all duration-150 text-sm">
                Access Console
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-light-border dark:border-dark-border text-center flex items-center justify-between text-[11px] text-slate-400">
            <span>Server Time: {{ date('H:i T') }}</span>
            <button onclick="toggleTheme()" class="hover:text-brand-purple transition">Toggle Theme</button>
        </div>
    </div>

    <script>
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
                localStorage.setItem('admin-theme', 'light');
            } else {
                document.documentElement.classList.remove('light');
                document.documentElement.classList.add('dark');
                localStorage.setItem('admin-theme', 'dark');
            }
        }
    </script>
</body>
</html>
