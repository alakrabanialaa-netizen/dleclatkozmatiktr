@php
    $locale = app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
    $t = [
        'ar' => [
            'search' => 'ابحثي عن منتج...',
            'login' => 'تسجيل الدخول',
            'dashboard' => 'لوحة التحكم',
            'cart' => 'سلة التسوق',
            'menu' => 'القائمة',
            'home' => 'الرئيسية',
            'shop' => 'المتجر',
            'catalog' => 'الكتالوج',
            'about' => 'من نحن',
            'contact' => 'تواصل معنا',
            'footer_desc' => 'عناية فاخرة ومنتجات تجميل طبيعية مصممة خصيصاً لإبراز جمالك.',
            'rights' => 'جميع الحقوق محفوظة.',
        ],
        'tr' => [
            'search' => 'Ürün ara...',
            'login' => 'Giriş Yap',
            'dashboard' => 'Yönetim Paneli',
            'cart' => 'Sepet',
            'menu' => 'Menü',
            'home' => 'Ana Sayfa',
            'shop' => 'Mağaza',
            'catalog' => 'Katalog',
            'about' => 'Hakkımızda',
            'contact' => 'İletişim',
            'footer_desc' => 'Doğal güzelliğinizi öne çıkarmak için tasarlanmış lüks bakım ve kozmetik ürünleri.',
            'rights' => 'Tüm hakları saklıdır.',
        ],
        'en' => [
            'search' => 'Search products...',
            'login' => 'Sign In',
            'dashboard' => 'Dashboard',
            'cart' => 'Shopping Cart',
            'menu' => 'Menu',
            'home' => 'Home',
            'shop' => 'Shop',
            'catalog' => 'Catalog',
            'about' => 'About',
            'contact' => 'Contact',
            'footer_desc' => 'Luxury skincare and natural beauty essentials crafted to enhance your radiance.',
            'rights' => 'All rights reserved.',
        ],
    ][$locale] ?? [
        'search' => 'ابحثي عن منتج...',
        'login' => 'تسجيل الدخول',
        'dashboard' => 'لوحة التحكم',
        'cart' => 'سلة التسوق',
        'menu' => 'القائمة',
        'home' => 'الرئيسية',
        'shop' => 'المتجر',
        'catalog' => 'الكتالوج',
        'about' => 'من نحن',
        'contact' => 'تواصل معنا',
        'footer_desc' => 'عناية فاخرة ومنتجات تجميل طبيعية مصممة خصيصاً لإبراز جمالك.',
        'rights' => 'جميع الحقوق محفوظة.',
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $dir }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'D’L ÉCLAT')</title>

    <!-- أيقونة شريط كروم (Favicon) -->
    <link rel="icon" type="image/png" sizes="32x32" href="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG">
    <link rel="shortcut icon" href="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG">
    <link rel="apple-touch-icon" href="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Tajawal', sans-serif; } </style>
</head>
<body class="bg-stone-950 text-stone-100 flex flex-col min-h-screen">

    <header class="sticky top-0 left-0 w-full z-50 bg-gradient-to-b from-black/90 via-black/75 to-black/40 backdrop-blur-md border-b border-stone-800/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-4" dir="ltr">

            <!-- يسار: اللوغو -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-white drop-shadow shrink-0">
                <img src="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG"
                     alt="D’L ÉCLAT"
                     class="h-10 w-auto object-contain">
                <span class="text-base sm:text-lg font-bold tracking-[0.08em] uppercase hidden sm:inline">D’L ÉCLAT</span>
            </a>

            <!-- وسط: شريط البحث -->
            <form action="{{ route('shop.index') }}" method="GET" class="flex-1 max-w-md" dir="{{ $dir }}">
                <div class="relative flex items-center">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="{{ $t['search'] }}"
                           class="w-full bg-stone-900/90 border border-stone-700/80 focus:border-amber-500 rounded-full py-2 px-4 text-xs text-white placeholder-stone-400 focus:outline-none">
                    <button type="submit" aria-label="{{ $t['search'] }}" class="absolute end-3 text-stone-400 hover:text-amber-400 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.5 5.5a7.5 7.5 0 0011.15 11.15z"/>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- يمين: تسجيل الدخول + السلة + اللغات + زر الموبايل -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-block text-xs border border-amber-500/40 bg-amber-500/10 text-amber-200 px-3.5 py-1.5 rounded-full hover:bg-amber-500 hover:text-black transition">
                        {{ $t['dashboard'] }}
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="hidden sm:inline-block text-xs border border-white/30 bg-white/10 backdrop-blur-md text-white px-3.5 py-1.5 rounded-full hover:bg-white hover:text-black transition">
                            {{ $t['login'] }}
                        </a>
                    @endif
                @endauth

                <a href="{{ route('cart') }}" class="relative p-2 text-stone-200 hover:text-amber-400 transition" aria-label="{{ $t['cart'] }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </a>

                <div class="flex items-center bg-stone-900 border border-stone-800 rounded-full p-0.5 text-[11px] font-semibold">
                    @foreach (['ar' => 'AR', 'tr' => 'TR', 'en' => 'EN'] as $code => $label)
                        <a href="{{ Route::has('locale.switch') ? route('locale.switch', $code) : '?lang=' . $code }}"
                           class="px-2 py-1 rounded-full transition {{ $locale === $code ? 'bg-amber-600 text-white' : 'text-stone-400 hover:text-white' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden p-2 text-stone-200 hover:text-amber-400 transition" aria-label="{{ $t['menu'] }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- شريط التنقل للشاشات المتوسطة والكبيرة -->
        <nav class="hidden md:flex justify-center gap-8 py-2.5 border-t border-stone-800/60 bg-black/50 font-light text-stone-200 text-xs tracking-wide" dir="{{ $dir }}">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition">{{ $t['home'] }}</a>
            <a href="{{ route('shop.index') }}" class="hover:text-amber-400 transition">{{ $t['shop'] }}</a>
            <a href="{{ route('catalog') }}" class="hover:text-amber-400 transition">{{ $t['catalog'] }}</a>
            <a href="{{ route('about') }}" class="hover:text-amber-400 transition">{{ $t['about'] }}</a>
            <a href="{{ route('contact') }}" class="hover:text-amber-400 transition">{{ $t['contact'] }}</a>
        </nav>

        <!-- قائمة الموبايل -->
        <div id="mobileMenu" class="hidden md:hidden bg-stone-950/95 border-t border-stone-800 px-6 py-4 space-y-3 text-sm text-stone-200" dir="{{ $dir }}">
            <a href="{{ route('home') }}" class="block hover:text-amber-400">{{ $t['home'] }}</a>
            <a href="{{ route('shop.index') }}" class="block hover:text-amber-400">{{ $t['shop'] }}</a>
            <a href="{{ route('catalog') }}" class="block hover:text-amber-400">{{ $t['catalog'] }}</a>
            <a href="{{ route('about') }}" class="block hover:text-amber-400">{{ $t['about'] }}</a>
            <a href="{{ route('contact') }}" class="block hover:text-amber-400">{{ $t['contact'] }}</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block text-amber-400">{{ $t['dashboard'] }}</a>
            @elseif (Route::has('login'))
                <a href="{{ route('login') }}" class="block text-amber-400">{{ $t['login'] }}</a>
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
            <p class="text-xs text-stone-400">{{ $t['footer_desc'] }}</p>
            <p class="text-xs text-stone-600 pt-6 border-t border-stone-900">&copy; {{ date('Y') }} D’L ÉCLAT. {{ $t['rights'] }}</p>
        </div>
    </footer>

</body>
</html>
