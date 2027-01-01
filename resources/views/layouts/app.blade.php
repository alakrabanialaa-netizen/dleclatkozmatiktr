@php
    $locale = app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';

    $t = [
        'ar' => [
            'announce'     => 'استشارة مجانية مع أخصائي البشرة والتجميل عبر البريد الإلكتروني',
            'announce_cta' => 'احجزي استشارتك',
            'search'       => 'ابحثي عن منتج...',
            'login'        => 'تسجيل الدخول',
            'dashboard'    => 'لوحة التحكم',
            'cart'         => 'سلة التسوق',
            'menu'         => 'القائمة',
            'close'        => 'إغلاق',
            'home'         => 'الرئيسية',
            'shop'         => 'المتجر',
            'catalog'      => 'الكتالوج',
            'about'        => 'من نحن',
            'contact'      => 'تواصل معنا',
            'tagline'      => 'Botanicals',
            'footer_desc'  => 'عناية فاخرة ومنتجات تجميل طبيعية مصممة خصيصاً لإبراز جمالك.',
            'rights'       => 'جميع الحقوق محفوظة.',
            'f_contact'    => 'معلومات التواصل',
            'f_addr'       => 'إسطنبول، تركيا - شارع الموضة',
            'f_hours'      => 'الإثنين - السبت: 9:00 ص - 8:00 م',
            'f_products'   => 'المنتجات',
            'f_links'      => 'روابط سريعة',
            'f_about'      => 'عن الماركة',
            'f_cats'       => 'الأقسام الرئيسية',
            'f_news_lbl'   => 'اشتركي للتوصل بجديدنا',
            'f_news_ph'    => 'البريد الإلكتروني...',
            'f_news_btn'   => 'انضمام',
            'f_news_ok'    => 'شكراً لاشتراكك! تم الاستلام بنجاح.',
            'privacy'      => 'سياسة الخصوصية',
        ],
        'tr' => [
            'announce'     => 'Cilt ve güzellik uzmanımızdan e-posta ile ücretsiz danışmanlık',
            'announce_cta' => 'Danışmanlık Al',
            'search'       => 'Ürün ara...',
            'login'        => 'Giriş Yap',
            'dashboard'    => 'Yönetim Paneli',
            'cart'         => 'Sepet',
            'menu'         => 'Menü',
            'close'        => 'Kapat',
            'home'         => 'Ana Sayfa',
            'shop'         => 'Mağaza',
            'catalog'      => 'Katalog',
            'about'        => 'Hakkımızda',
            'contact'      => 'İletişim',
            'tagline'      => 'Botanicals',
            'footer_desc'  => 'Doğal güzelliğinizi öne çıkarmak için tasarlanmış lüks bakım ve kozmetik ürünleri.',
            'rights'       => 'Tüm hakları saklıdır.',
            'f_contact'    => 'İletişim Bilgileri',
            'f_addr'       => 'İstanbul, Türkiye - Moda Caddesi',
            'f_hours'      => 'Pazartesi - Cumartesi: 09:00 - 20:00',
            'f_products'   => 'Ürünler',
            'f_links'      => 'Hızlı Bağlantılar',
            'f_about'      => 'Marka Hakkında',
            'f_cats'       => 'Ana Kategoriler',
            'f_news_lbl'   => 'Yeniliklerden haberdar olun',
            'f_news_ph'    => 'E-posta adresi...',
            'f_news_btn'   => 'Katıl',
            'f_news_ok'    => 'Katıldığınız için teşekkürler!',
            'privacy'      => 'Gizlilik Politikası',
        ],
        'en' => [
            'announce'     => 'Free consultation with our skin & beauty specialist via email',
            'announce_cta' => 'Book yours',
            'search'       => 'Search products...',
            'login'        => 'Sign In',
            'dashboard'    => 'Dashboard',
            'cart'         => 'Shopping Cart',
            'menu'         => 'Menu',
            'close'        => 'Close',
            'home'         => 'Home',
            'shop'         => 'Shop',
            'catalog'      => 'Catalog',
            'about'        => 'About',
            'contact'      => 'Contact',
            'tagline'      => 'Botanicals',
            'footer_desc'  => 'Luxury skincare and natural beauty essentials crafted to enhance your radiance.',
            'rights'       => 'All rights reserved.',
            'f_contact'    => 'Contact Info',
            'f_addr'       => 'Istanbul, Turkey - Fashion Street',
            'f_hours'      => 'Mon - Sat: 9:00 AM - 8:00 PM',
            'f_products'   => 'Products',
            'f_links'      => 'Quick Links',
            'f_about'      => 'About the Brand',
            'f_cats'       => 'Main Categories',
            'f_news_lbl'   => 'Subscribe for updates',
            'f_news_ph'    => 'Email address...',
            'f_news_btn'   => 'Join',
            'f_news_ok'    => 'Thanks for subscribing!',
            'privacy'      => 'Privacy Policy',
        ],
    ][$locale] ?? [
        'announce'     => 'استشارة مجانية مع أخصائي البشرة والتجميل عبر البريد الإلكتروني',
        'announce_cta' => 'احجزي استشارتك',
        'search'       => 'ابحثي عن منتج...',
        'login'        => 'تسجيل الدخول',
        'dashboard'    => 'لوحة التحكم',
        'cart'         => 'سلة التسوق',
        'menu'         => 'القائمة',
        'close'        => 'إغلاق',
        'home'         => 'الرئيسية',
        'shop'         => 'المتجر',
        'catalog'      => 'الكتالوج',
        'about'       => 'من نحن',
        'contact'      => 'تواصل معنا',
        'tagline'      => 'Botanicals',
        'footer_desc'  => 'عناية فاخرة ومنتجات تجميل طبيعية مصممة خصيصاً لإبراز جمالك.',
        'rights'       => 'جميع الحقوق محفوظة.',
        'f_contact'    => 'معلومات التواصل',
        'f_addr'       => 'إسطنبول، تركيا - شارع الموضة',
        'f_hours'      => 'الإثنين - السبت: 9:00 ص - 8:00 م',
        'f_products'   => 'المنتجات',
        'f_links'      => 'روابط سريعة',
        'f_about'      => 'عن الماركة',
        'f_cats'       => 'الأقسام الرئيسية',
        'f_news_lbl'   => 'اشتركي للتوصل بجديدنا',
        'f_news_ph'    => 'البريد الإلكتروني...',
        'f_news_btn'   => 'انضمام',
        'f_news_ok'    => 'شكراً لاشتراكك! تم الاستلام بنجاح.',
        'privacy'      => 'سياسة الخصوصية',
    ];

    $currentRoute = Route::currentRouteName();
    $cartCount = is_array(session('cart')) ? count(session('cart')) : 0;
    $logoUrl = 'https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/CE6D2D27-FB6D-4FD9-A583-E17935F454AD.PNG';

    $navLinks = [
        ['route' => 'home',        'label' => $t['home'],    'active' => $currentRoute === 'home'],
        ['route' => 'shop.index',  'label' => $t['shop'],    'active' => str_starts_with((string) $currentRoute, 'shop.')],
        ['route' => 'catalog',     'label' => $t['catalog'], 'active' => $currentRoute === 'catalog'],
        ['route' => 'about',       'label' => $t['about'],   'active' => $currentRoute === 'about'],
        ['route' => 'contact',     'label' => $t['contact'], 'active' => $currentRoute === 'contact'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $dir }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $t['footer_desc'] }}">
    <title>@yield('title', 'D’L ÉCLAT')</title>

    <!-- أيقونة شريط كروم (Favicon) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $logoUrl }}">
    <link rel="shortcut icon" href="{{ $logoUrl }}">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; }
        .font-brand { font-family: 'Playfair Display', serif; }
        #siteHeader { transition: box-shadow .3s ease; }
        #siteHeader.scrolled { box-shadow: 0 10px 30px -12px rgba(120, 90, 40, .18); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FAF8F5] text-stone-800 flex flex-col min-h-screen antialiased">

    <!-- شريط إعلان رفيع (يختفي عند التمرير) -->
    <div class="bg-amber-800 text-white text-center text-[11px] sm:text-xs font-light px-4 py-2">
        <span>{{ $t['announce'] }}</span>
        <a href="{{ route('home') }}#concerns" class="font-semibold underline underline-offset-4 hover:text-amber-200 transition ms-2">{{ $t['announce_cta'] }}</a>
    </div>

    <header id="siteHeader" class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-[#E7E2D8]">

        <!-- الصف الرئيسي: لوغو + بحث + إجراءات -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-[72px] flex items-center justify-between gap-3 sm:gap-6">

            <!-- اللوغو -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group" aria-label="D’L ÉCLAT">
                <img src="{{ $logoUrl }}" alt="D’L ÉCLAT" class="h-11 w-11 object-contain">
                <span class="hidden sm:flex flex-col leading-none">
                    <span class="font-brand text-xl font-semibold tracking-[0.14em] text-stone-900 group-hover:text-amber-800 transition">D’L ÉCLAT</span>
                    <span class="text-[9px] tracking-[0.35em] uppercase text-amber-700 mt-1">{{ $t['tagline'] }}</span>
                </span>
            </a>

            <!-- البحث (شاشات متوسطة وفوق) -->
            <form action="{{ route('shop.index') }}" method="GET" class="hidden md:block flex-1 max-w-lg" dir="{{ $dir }}" role="search">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q', request('search')) }}"
                           placeholder="{{ $t['search'] }}"
                           class="w-full bg-[#FAF8F5] border border-[#DFD8CC] focus:border-amber-700 rounded-full py-2.5 ps-5 pe-12 text-sm text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-700/15 transition">
                    <button type="submit" aria-label="{{ $t['search'] }}" class="absolute end-4 top-1/2 -translate-y-1/2 text-stone-400 hover:text-amber-800 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.5 5.5a7.5 7.5 0 0011.15 11.15z"/>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- الإجراءات -->
            <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-block text-xs font-medium border border-amber-700/40 bg-amber-700/10 text-amber-800 px-4 py-2 rounded-full hover:bg-amber-700 hover:text-white transition">
                        {{ $t['dashboard'] }}
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="hidden sm:inline-block text-xs font-medium border border-[#DFD8CC] bg-white text-stone-800 px-4 py-2 rounded-full hover:bg-amber-700 hover:border-amber-700 hover:text-white transition">
                            {{ $t['login'] }}
                        </a>
                    @endif
                @endauth

                <a href="{{ route('cart') }}" class="relative p-2.5 rounded-full text-stone-700 hover:text-amber-800 hover:bg-amber-700/10 transition" aria-label="{{ $t['cart'] }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    @if($cartCount > 0)
                        <span class="absolute -top-0.5 -end-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-amber-700 text-white text-[10px] font-bold flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                <div class="flex items-center bg-[#FAF8F5] border border-[#DFD8CC] rounded-full p-0.5 text-[11px] font-semibold" dir="ltr">
                    @foreach (['ar' => 'AR', 'tr' => 'TR', 'en' => 'EN'] as $code => $label)
                        <a href="{{ Route::has('locale.switch') ? route('locale.switch', $code) : '?lang=' . $code }}"
                           class="px-2.5 py-1 rounded-full transition {{ $locale === $code ? 'bg-amber-700 text-white shadow-sm' : 'text-stone-500 hover:text-amber-800' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <button type="button" id="mobileMenuBtn" class="md:hidden p-2.5 rounded-full text-stone-700 hover:text-amber-800 hover:bg-amber-700/10 transition" aria-label="{{ $t['menu'] }}" aria-expanded="false">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- بحث الموبايل -->
        <form action="{{ route('shop.index') }}" method="GET" class="md:hidden px-4 pb-3" dir="{{ $dir }}" role="search">
            <div class="relative">
                <input type="text" name="q" value="{{ request('q', request('search')) }}"
                       placeholder="{{ $t['search'] }}"
                       class="w-full bg-[#FAF8F5] border border-[#DFD8CC] focus:border-amber-700 rounded-full py-2.5 ps-5 pe-12 text-sm text-stone-900 placeholder-stone-400 focus:outline-none">
                <button type="submit" aria-label="{{ $t['search'] }}" class="absolute end-4 top-1/2 -translate-y-1/2 text-stone-400 hover:text-amber-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.5 5.5a7.5 7.5 0 0011.15 11.15z"/>
                    </svg>
                </button>
            </div>
        </form>

        <!-- شريط التنقل للشاشات المتوسطة والكبيرة -->
        <nav class="hidden md:block border-t border-[#EFEAE0]" dir="{{ $dir }}" aria-label="Main">
            <div class="max-w-7xl mx-auto px-6 flex justify-center gap-10">
                @foreach($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="relative py-3 text-sm tracking-wide transition {{ $link['active'] ? 'text-amber-800 font-semibold' : 'text-stone-600 font-light hover:text-amber-800' }}">
                        {{ $link['label'] }}
                        <span class="absolute bottom-0 start-0 end-0 h-0.5 bg-amber-700 rounded-full transition-transform duration-300 {{ $link['active'] ? 'scale-x-100' : 'scale-x-0' }}"></span>
                    </a>
                @endforeach
            </div>
        </nav>

        <!-- قائمة الموبايل -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-[#EFEAE0] px-6 py-4 shadow-lg" dir="{{ $dir }}">
            <nav class="space-y-1 text-sm" aria-label="Mobile">
                @foreach($navLinks as $link)
                    <a href="{{ route($link['route']) }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ $link['active'] ? 'bg-amber-700/10 text-amber-800 font-semibold' : 'text-stone-700 hover:bg-[#FAF8F5] hover:text-amber-800' }}">
                        <span>{{ $link['label'] }}</span>
                        <span class="rtl:rotate-180 text-amber-700" aria-hidden="true">&rarr;</span>
                    </a>
                @endforeach
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-xl bg-amber-700/10 text-amber-800 font-semibold">{{ $t['dashboard'] }}</a>
                @elseif (Route::has('login'))
                    <a href="{{ route('login') }}" class="block px-3 py-2.5 rounded-xl bg-amber-700 text-white text-center font-semibold mt-2">{{ $t['login'] }}</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- الفوتر الرسمي (مرة واحدة من الـ layout — احذف أي فوتر داخل الصفحات) -->
    <footer class="bg-[#FAF8F5] text-stone-600 border-t border-[#E7E2D8] pt-16 pb-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-[#EFEAE0]">

                <div class="space-y-4">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ $logoUrl }}" alt="D’L ÉCLAT" class="h-10 w-10 object-contain">
                        <span class="flex flex-col leading-none">
                            <span class="font-brand text-lg font-semibold tracking-[0.14em] text-stone-900">D’L ÉCLAT</span>
                            <span class="text-[9px] tracking-[0.35em] uppercase text-amber-700 mt-1">{{ $t['tagline'] }}</span>
                        </span>
                    </div>
                    <p class="text-xs font-light leading-relaxed">{{ $t['footer_desc'] }}</p>
                </div>

                <div class="space-y-3">
                    <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2">{{ $t['f_contact'] }}</h3>
                    <ul class="space-y-2.5 text-xs font-light">
                        <li>📍 {{ $t['f_addr'] }}</li>
                        <li dir="ltr" class="text-end">📞 +90 (555) 000-0000</li>
                        <li>✉️ <a href="mailto:info@dleclat.com" class="hover:text-amber-800 transition">info@dleclat.com</a></li>
                        <li>🕒 {{ $t['f_hours'] }}</li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2">{{ $t['f_products'] }}</h3>
                    <ul class="space-y-2 text-xs font-light">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-amber-800 transition">D’L ÉCLAT</a></li>
                        <li><a href="{{ route('home') }}#categories" class="hover:text-amber-800 transition">{{ $t['f_cats'] }}</a></li>
                        <li><a href="{{ route('catalog') }}" class="hover:text-amber-800 transition">{{ $t['catalog'] }}</a></li>
                    </ul>
                    <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2 pt-4">{{ $t['f_links'] }}</h3>
                    <ul class="space-y-2 text-xs font-light">
                        <li><a href="{{ route('about') }}" class="hover:text-amber-800 transition">{{ $t['f_about'] }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-amber-800 transition">{{ $t['contact'] }}</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-amber-800 transition">{{ $t['privacy'] }}</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2">{{ $t['f_about'] }}</h3>
                    <p class="text-xs font-light leading-relaxed">{{ $t['footer_desc'] }}</p>
                    <form id="newsletterForm" class="flex items-center pt-1" dir="{{ $dir }}">
                        <input type="email" required placeholder="{{ $t['f_news_ph'] }}" class="bg-white text-xs text-stone-900 px-3 py-2.5 rounded-s-lg border border-[#DFD8CC] focus:outline-none focus:border-amber-700 w-full">
                        <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white text-xs px-4 py-2.5 rounded-e-lg transition">{{ $t['f_news_btn'] }}</button>
                    </form>
                    <p id="newsletterMsg" class="hidden text-[11px] text-emerald-700"></p>
                </div>
            </div>

            <div class="text-center text-[11px] text-stone-500 pt-8">
                &copy; {{ date('Y') }} D’L ÉCLAT. {{ $t['rights'] }}
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu
        const menuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        menuBtn.addEventListener('click', () => {
            const open = mobileMenu.classList.toggle('hidden') === false;
            menuBtn.setAttribute('aria-expanded', open);
        });

        // Header shadow on scroll
        const header = document.getElementById('siteHeader');
        window.addEventListener('scroll', () => {
            header.classList.toggle('scrolled', window.scrollY > 8);
        }, { passive: true });

        // Newsletter (front-end feedback; connect to your route here if needed)
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const msg = document.getElementById('newsletterMsg');
                msg.innerText = @json($t['f_news_ok']);
                msg.classList.remove('hidden');
                this.reset();
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
