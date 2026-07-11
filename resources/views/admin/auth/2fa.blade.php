<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2FA Verification - BetaCrib</title>
    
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
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="brand-gradient-bg w-12 h-12 rounded-full flex items-center justify-center text-white mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h1 class="font-display font-black text-2xl tracking-tight brand-gradient-text">2FA Verification</h1>
            <p class="text-xs text-slate-500 mt-1">Open your authenticator app to get the verification code.</p>
        </div>

        @if($errors->any())
        <div class="mb-6 p-4 rounded-premium bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 text-xs font-semibold space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('admin.2fa.verify.post') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label for="code" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5 text-center">Enter 6-Digit Authenticator Code</label>
                <input type="text" name="code" id="code" required maxlength="6" placeholder="000 000" autofocus autocomplete="one-time-code"
                    class="w-full text-center px-4 py-4 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/20 focus:ring-2 focus:ring-brand-purple focus:border-transparent outline-none transition duration-200 text-2xl tracking-[0.4em] font-mono font-bold">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 shadow-lg shadow-brand-purple/20 active:scale-[0.98] transition-all duration-150 text-sm">
                Verify Code
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-light-border dark:border-dark-border text-center flex items-center justify-between text-[11px] text-slate-400">
            <a href="{{ route('admin.login') }}" class="hover:text-brand-purple transition">Back to Login</a>
            <span>BetaCrib Security Operations</span>
        </div>
    </div>
</body>
</html>
