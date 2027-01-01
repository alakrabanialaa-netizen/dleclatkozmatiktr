<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'D’L ÉCLAT')</title>

    <link rel="icon" type="image/png" sizes="32x32" href="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG">
    <link rel="shortcut icon" href="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG">
    <link rel="apple-touch-icon" href="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Tajawal', sans-serif; } </style>
</head>
<body class="bg-stone-950 text-stone-100 flex flex-col min-h-screen">

    <header class="absolute top-0 left-0 w-full z-50 bg-gradient-to-b from-black/80 via-black/40 to-transparent">
        <div class="max-w-7xl mx-auto px-6 h-24 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-white drop-shadow">
                <img src="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG"
                     alt="D’L ÉCLAT"
                     class="h-10 w-auto object-contain">
                <span class="text-xl font-bold tracking-[0.08em] uppercase">D’L ÉCLAT</span>
            </a>

            <nav class="hidden md:flex space-x-8 space-x-reverse font-light text-stone-200 text-sm tracking-wide">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">الرئيسية</a>
                <a href="{{ route('shop.index') }}" class="hover:text-amber-400 transition">المتجر</a>
                <a href="{{ route('catalog') }}" class="hover:text-amber-400 transition">الكتالوج</a>
                <a href="{{ route('about') }}" class="hover:text-amber-400 transition">من نحن</a>
                <a href="{{ route('contact') }}" class="hover:text-amber-400 transition">تواصل معنا</a>
            </nav>

            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('cart') }}" class="relative p-2 text-stone-200 hover:text-amber-400 transition" aria-label="سلة التسوق">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </a>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-block text-xs border border-white/30 bg-white/10 backdrop-blur-md text-white px-4 py-2 rounded-full hover:bg-white hover:text-black transition">
                        لوحة التحكم
                    </a>
                @endauth

                <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden p-2 text-stone-200 hover:text-amber-400 transition" aria-label="القائمة">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <div id="mobileMenu" class="hidden md:hidden bg-stone-950/95 border-t border-stone-800 px-6 py-4 space-y-3 text-sm text-stone-200">
            <a href="{{ route('home') }}" class="block hover:text-amber-400">الرئيسية</a>
            <a href="{{ route('shop.index') }}" class="block hover:text-amber-400">المتجر</a>
            <a href="{{ route('catalog') }}" class="block hover:text-amber-400">الكتالوج</a>
            <a href="{{ route('about') }}" class="block hover:text-amber-400">من نحن</a>
            <a href="{{ route('contact') }}" class="block hover:text-amber-400">تواصل معنا</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block text-amber-400">لوحة التحكم</a>
            @endauth
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-black text-stone-500 py-12 border-t border-stone-900">
        <div class="max-w-7xl mx-auto px-4 text-center space-y-4">
            <div class="flex items-center justify-center gap-3">
                <img src="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG"
                     alt="D’L ÉCLAT"
                     class="h-9 w-auto object-contain">
                <h3 class="text-xl font-bold text-white tracking-widest uppercase">D’L ÉCLAT</h3>
            </div>
            <p class="text-xs text-stone-400">عناية فاخرة ومنتجات تجميل طبيعية مصممة خصيصاً لإبراز جمالك.</p>
            <p class="text-xs text-stone-600 pt-6 border-t border-stone-900">&copy; {{ date('Y') }} D’L ÉCLAT. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

</body>
</html>
