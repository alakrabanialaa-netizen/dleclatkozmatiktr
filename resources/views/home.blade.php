@extends('layouts.app')

@section('title', 'D’L ÉCLAT')

@section('content')
@php
    $locale = app()->getLocale();
    $copy = [
        'ar' => [
            'badge' => 'D’L ÉCLAT BOTANICALS',
            'hero_title_1' => 'سر الإشراقة',
            'hero_title_2' => 'الدائمة',
            'hero_sub' => 'مستحضرات مصممة بعناية فائقة لتندمج مع جمالك الطبيعي وتمنح بشرتك العناية المستحقة.',
            'cta_shop' => 'تصفحي المجموعة',
            'cta_catalog' => 'الكتالوج الرقمي',
            'float_badge' => 'Organic Formula',
            'float_title' => 'إكسير العناية الفائقة',
            'float_desc' => 'مكونات طبيعية 100% مستخلصة خصيصاً لاستعادة نضارة البشرة.',
            'stat_desc' => 'نتائج ملحوظة من الأسابيع الأولى',
            'cats_sub' => 'تشكيلاتنا الفاخرة',
            'cats_title' => 'الأقسام الرئيسية',
            'cats_desc' => 'منتجات مميزة ومصممة لعنايتك.',
            'cats_cta' => 'استكشفي المجموعات',
            'cats_empty' => 'لا توجد أقسام مضافة حالياً.',
            's1_badge' => 'Premium Botanical Serum',
            's1_title_1' => 'Doğal Işıltınızı',
            's1_title_2' => 'Yeniden Keşfedin',
            's1_desc' => 'Formulated with pure botanical oils and hyaluronic acid to deeply hydrate, plump, and restore your skin’s youthful radiance. Dermatologically tested for sensitive skin.',
            's1_h1_t' => '%100 Organik',
            's1_h1_d' => '100% Organic Ingredients',
            's1_h2_t' => '24 Saat Nem',
            's1_h2_d' => '24h Deep Hydration',
            's1_cta' => 'Keşfet & Discover',
            's2_badge' => 'Velvet Matte Lipstick Collection',
            's2_title_1' => 'Kusursuz Dokunuş,',
            's2_title_2' => 'Kalıcı Şıklık',
            's2_desc' => 'Infused with jojoba oil and vitamin E, our velvet lipstick delivers rich pigmentation with an ultra-lightweight finish that lasts all day without drying your lips.',
            's2_cta' => 'İncele & Shop Now',
            's2_card_t' => 'مجموعة أحمر الشفاه المخملي',
            's2_card_d' => 'ألوان غنية وثبات يدوم طوال اليوم',
            'featured_sub' => 'اخترنا لكِ',
            'featured_title' => 'المنتجات المميزة',
            'featured_empty' => 'لا توجد منتجات مميزة لعرضها حالياً.',
            'details' => 'التفاصيل',
            'consult_btn' => 'استشارة طبيب مختص',
            'consult_sub' => 'مجاناً عبر البريد الإلكتروني',
            'consult_title' => 'استشارة أخصائي البشرة والتجميل',
            'consult_online' => 'متصل الآن لمساعدتك',
            'name_lbl' => 'الاسم الكامل *',
            'email_lbl' => 'البريد الإلكتروني *',
            'phone_lbl' => 'رقم الهاتف (اختياري)',
            'skin_lbl' => 'نوع البشرة',
            'msg_lbl' => 'مشكلتك أو استفسارك *',
            'msg_ph' => 'اشرحي حالة بشرتك أو المنتجات التي ترغبين في الاستفسار عنها...',
            'send_btn' => 'إرسال الاستشارة مجاناً',
            'sending' => 'جاري الإرسال...',
            'send_err' => 'حدث خطأ أثناء الإرسال، يرجى المحاولة لاحقاً.',
            'f_contact' => 'معلومات التواصل',
            'f_addr' => 'إسطنبول، تركيا - شارع الموضة',
            'f_hours' => 'الإثنين - السبت: 9:00 ص - 8:00 م',
            'f_products' => 'جميع المنتجات',
            'f_policies' => 'سياسة الخصوصية',
            'f_about' => 'عن الماركة',
            'f_brand_desc' => 'نقدم لكِ في D’L ÉCLAT أفضل مستحضرات التجميل والعناية الفاخرة المصممة بمكونات طبيعية لتعزيز جمالك وإشراقتك اليومية.',
            'f_news_lbl' => 'اشتركي للتوصل بجديدنا',
            'f_news_ph' => 'البريد الإلكتروني...',
            'f_news_btn' => 'انضمام',
            'cookie_p1' => 'نستخدم ملفات تعريف الارتباط وتقنيات التتبع لتقديم أفضل تجربة تصفح داخل D’L ÉCLAT.',
            'cookie_p2' => 'للمزيد من التفاصيل راجعي',
            'cookie_link' => 'سياسة الخصوصية',
            'cookie_btn' => 'موافقة وإغلاق',
            'copyright' => 'D’L ÉCLAT. جميع الحقوق محفوظة.',
        ],
        'tr' => [
            'badge' => 'D’L ÉCLAT BOTANICALS',
            'hero_title_1' => 'Kalıcı Işıltının',
            'hero_title_2' => 'Sırrı',
            'hero_sub' => 'Doğal güzelliğinizle bütünleşen ve cildinize hak ettiği bakımı sunan özel formüller.',
            'cta_shop' => 'Koleksiyonu Keşfet',
            'cta_catalog' => 'Dijital Katalog',
            'float_badge' => 'Organic Formula',
            'float_title' => 'Yoğun Bakım İksiri',
            'float_desc' => 'Cildin canlılığını geri kazandırmak için %100 doğal özler.',
            'stat_desc' => 'İlk haftalardan itibaren gözle görülür sonuç',
            'cats_sub' => 'Lüks Serilerimiz',
            'cats_title' => 'Ana Kategoriler',
            'cats_desc' => 'Bakımınız için özenle seçilmiş ürünler.',
            'cats_cta' => 'Koleksiyonları İncele',
            'cats_empty' => 'Henüz kategori eklenmedi.',
            's1_badge' => 'Premium Botanical Serum',
            's1_title_1' => 'Doğal Işıltınızı',
            's1_title_2' => 'Yeniden Keşfedin',
            's1_desc' => 'Formulated with pure botanical oils and hyaluronic acid to deeply hydrate, plump, and restore your skin’s youthful radiance. Dermatologically tested for sensitive skin.',
            's1_h1_t' => '%100 Organik',
            's1_h1_d' => '100% Organic Ingredients',
            's1_h2_t' => '24 Saat Nem',
            's1_h2_d' => '24h Deep Hydration',
            's1_cta' => 'Keşfet & Discover',
            's2_badge' => 'Velvet Matte Lipstick Collection',
            's2_title_1' => 'Kusursuz Dokunuş,',
            's2_title_2' => 'Kalıcı Şıklık',
            's2_desc' => 'Infused with jojoba oil and vitamin E, our velvet lipstick delivers rich pigmentation with an ultra-lightweight finish that lasts all day without drying your lips.',
            's2_cta' => 'İncele & Shop Now',
            's2_card_t' => 'Kadife Mat Ruj Serisi',
            's2_card_d' => 'Yoğun pigment ve gün boyu kalıcılık',
            'featured_sub' => 'Sizin İçin Seçtiklerimiz',
            'featured_title' => 'Öne Çıkan Ürünler',
            'featured_empty' => 'Şu anda öne çıkan ürün bulunmuyor.',
            'details' => 'Detaylar',
            'consult_btn' => 'Uzman Doktor Danışmanlığı',
            'consult_sub' => 'E-posta ile ücretsiz',
            'consult_title' => 'Cilt ve Güzellik Uzmanı Danışmanlığı',
            'consult_online' => 'Yardım için çevrimiçi',
            'name_lbl' => 'Ad Soyad *',
            'email_lbl' => 'E-posta *',
            'phone_lbl' => 'Telefon (İsteğe bağlı)',
            'skin_lbl' => 'Cilt Tipi',
            'msg_lbl' => 'Sorunuz veya Talebiniz *',
            'msg_ph' => 'Cilt durumunuzu veya sormak istediğiniz ürünleri yazın...',
            'send_btn' => 'Ücretsiz Danışmanlık Gönder',
            'sending' => 'Gönderiliyor...',
            'send_err' => 'Gönderim sırasında bir hata oluştu, lütfen tekrar deneyin.',
            'f_contact' => 'İletişim Bilgileri',
            'f_addr' => 'İstanbul, Türkiye - Moda Caddesi',
            'f_hours' => 'Pazartesi - Cumartesi: 09:00 - 20:00',
            'f_products' => 'Tüm Ürünler',
            'f_policies' => 'Gizlilik Politikası',
            'f_about' => 'Marka Hakkında',
            'f_brand_desc' => 'D’L ÉCLAT olarak günlük ışıltınızı öne çıkaran doğal içerikli lüks bakım ve kozmetik ürünleri sunuyoruz.',
            'f_news_lbl' => 'Yeniliklerden haberdar olun',
            'f_news_ph' => 'E-posta adresi...',
            'f_news_btn' => 'Katıl',
            'cookie_p1' => 'D’L ÉCLAT deneyimini iyileştirmek için çerezler ve izleme teknolojileri kullanıyoruz.',
            'cookie_p2' => 'Detaylı bilgi için',
            'cookie_link' => 'Gizlilik Politikası',
            'cookie_btn' => 'Kabul et ve kapat',
            'copyright' => 'D’L ÉCLAT. Tüm hakları saklıdır.',
        ],
        'en' => [
            'badge' => 'D’L ÉCLAT BOTANICALS',
            'hero_title_1' => 'The Secret to',
            'hero_title_2' => 'Lasting Radiance',
            'hero_sub' => 'Crafted formulations designed to harmonize with your natural beauty and give your skin the care it deserves.',
            'cta_shop' => 'Explore Collection',
            'cta_catalog' => 'Digital Catalog',
            'float_badge' => 'Organic Formula',
            'float_title' => 'Ultra Care Elixir',
            'float_desc' => '100% botanical extracts formulated to restore skin vitality.',
            'stat_desc' => 'Visible results from the first weeks',
            'cats_sub' => 'Luxury Curations',
            'cats_title' => 'Main Categories',
            'cats_desc' => 'Signature products crafted for your routine.',
            'cats_cta' => 'Explore Collections',
            'cats_empty' => 'No categories available yet.',
            's1_badge' => 'Premium Botanical Serum',
            's1_title_1' => 'Doğal Işıltınızı',
            's1_title_2' => 'Yeniden Keşfedin',
            's1_desc' => 'Formulated with pure botanical oils and hyaluronic acid to deeply hydrate, plump, and restore your skin’s youthful radiance. Dermatologically tested for sensitive skin.',
            's1_h1_t' => '%100 Organik',
            's1_h1_d' => '100% Organic Ingredients',
            's1_h2_t' => '24 Saat Nem',
            's1_h2_d' => '24h Deep Hydration',
            's1_cta' => 'Keşfet & Discover',
            's2_badge' => 'Velvet Matte Lipstick Collection',
            's2_title_1' => 'Kusursuz Dokunuş,',
            's2_title_2' => 'Kalıcı Şıklık',
            's2_desc' => 'Infused with jojoba oil and vitamin E, our velvet lipstick delivers rich pigmentation with an ultra-lightweight finish that lasts all day without drying your lips.',
            's2_cta' => 'İncele & Shop Now',
            's2_card_t' => 'Velvet Lipstick Collection',
            's2_card_d' => 'Rich pigment and all-day wear',
            'featured_sub' => 'Curated for You',
            'featured_title' => 'Featured Products',
            'featured_empty' => 'No featured products available right now.',
            'details' => 'Details',
            'consult_btn' => 'Specialist Consultation',
            'consult_sub' => 'Free via email',
            'consult_title' => 'Skin & Beauty Specialist Consultation',
            'consult_online' => 'Online now to help',
            'name_lbl' => 'Full Name *',
            'email_lbl' => 'Email Address *',
            'phone_lbl' => 'Phone (Optional)',
            'skin_lbl' => 'Skin Type',
            'msg_lbl' => 'Your Question or Concern *',
            'msg_ph' => 'Describe your skin condition or the products you want to ask about...',
            'send_btn' => 'Send Free Consultation',
            'sending' => 'Sending...',
            'send_err' => 'Something went wrong. Please try again later.',
            'f_contact' => 'Contact Info',
            'f_addr' => 'Istanbul, Turkey - Fashion Street',
            'f_hours' => 'Mon - Sat: 9:00 AM - 8:00 PM',
            'f_products' => 'All Products',
            'f_policies' => 'Privacy Policy',
            'f_about' => 'About the Brand',
            'f_brand_desc' => 'At D’L ÉCLAT, we craft botanical luxury skincare and beauty essentials for your everyday glow.',
            'f_news_lbl' => 'Subscribe for updates',
            'f_news_ph' => 'Email address...',
            'f_news_btn' => 'Join',
            'cookie_p1' => 'We use cookies and tracking tools to deliver the best experience on D’L ÉCLAT.',
            'cookie_p2' => 'For more details, review our',
            'cookie_link' => 'Privacy Policy',
            'cookie_btn' => 'Accept and close',
            'copyright' => 'D’L ÉCLAT. All rights reserved.',
        ],
    ][$locale] ?? [];
@endphp

<!-- Full-Viewport Hero Banner -->
<section class="relative w-full h-screen min-h-[640px] flex items-center justify-center overflow-hidden bg-stone-950">
    <style>
        @keyframes float-subtle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-subtle { animation: float-subtle 5s ease-in-out infinite; }
    </style>

    <!-- Background Video (ضع الفيديو الجديد في public/videos/hero.mp4 أو غيّر الرابط) -->
    <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover opacity-55">
        <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-woman-applying-creams-to-her-face-41553-large.mp4" type="video/mp4">
    </video>

    <!-- Vignette Overlay -->
    <div class="absolute inset-0 bg-gradient-to-t from-stone-950 via-stone-950/25 to-stone-950/80"></div>

    <!-- Floating Product Badge -->
    <div class="absolute top-1/3 start-[6%] z-20 hidden xl:block animate-subtle pointer-events-none">
        <div class="bg-black/40 backdrop-blur-2xl border border-white/10 p-5 rounded-2xl shadow-2xl max-w-xs space-y-2 text-start">
            <span class="text-[10px] tracking-[0.2em] text-amber-400 font-semibold uppercase">{{ $copy['float_badge'] }}</span>
            <h4 class="text-sm font-medium text-white">{{ $copy['float_title'] }}</h4>
            <p class="text-xs text-stone-400 font-light leading-relaxed">{{ $copy['float_desc'] }}</p>
        </div>
    </div>

    <!-- Floating Stat Badge -->
    <div class="absolute bottom-1/3 end-[6%] z-20 hidden xl:block animate-subtle pointer-events-none" style="animation-delay: 2s;">
        <div class="bg-black/40 backdrop-blur-2xl border border-white/10 p-5 rounded-2xl shadow-2xl text-end space-y-1">
            <div class="text-2xl font-light text-amber-200 tracking-wider">98%</div>
            <p class="text-xs text-stone-300 font-light">{{ $copy['stat_desc'] }}</p>
        </div>
    </div>

    <!-- Main Hero Content -->
    <div class="relative z-10 text-center text-white px-6 space-y-8 max-w-3xl pt-12">
        <div class="inline-flex items-center gap-2 bg-white/5 backdrop-blur-md border border-white/10 px-5 py-2 rounded-full">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
            <span class="text-xs uppercase tracking-[0.25em] font-light text-stone-300">{{ $copy['badge'] }}</span>
        </div>

        <h1 class="text-4xl sm:text-6xl md:text-7xl font-extrabold tracking-tight leading-tight text-stone-100 drop-shadow-2xl">
            {{ $copy['hero_title_1'] }} <br> <span class="font-light italic text-amber-200/90">{{ $copy['hero_title_2'] }}</span>
        </h1>

        <p class="text-stone-300 text-sm sm:text-base md:text-lg font-light max-w-xl mx-auto leading-relaxed drop-shadow">
            {{ $copy['hero_sub'] }}
        </p>

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('shop.index') }}" class="w-full sm:w-auto bg-amber-600 hover:bg-amber-500 text-white font-medium text-xs tracking-widest uppercase px-9 py-4 rounded-full transition-all duration-300 shadow-xl hover:scale-105">
                {{ $copy['cta_shop'] }}
            </a>
            <a href="{{ route('catalog') }}" class="w-full sm:w-auto bg-white/5 hover:bg-white/10 border border-white/20 backdrop-blur-md text-white font-medium text-xs tracking-widest uppercase px-9 py-4 rounded-full transition-all duration-300">
                {{ $copy['cta_catalog'] }}
            </a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="max-w-7xl mx-auto px-6 py-24 bg-stone-950">
    <div class="flex flex-col items-center space-y-3 mb-16 text-center">
        <span class="text-xs text-amber-500 uppercase tracking-[0.2em] font-medium">{{ $copy['cats_sub'] }}</span>
        <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-wide">{{ $copy['cats_title'] }}</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($categories as $category)
            <div class="group bg-stone-900/40 border border-stone-800/80 rounded-2xl p-8 text-center space-y-4 hover:border-amber-500/50 hover:bg-stone-900/80 transition-all duration-500 flex flex-col justify-between">
                <div class="space-y-3">
                    <h3 class="text-xl font-medium text-stone-100 group-hover:text-amber-300 transition">{{ $category->name }}</h3>
                    <p class="text-xs text-stone-400 font-light leading-relaxed">{{ $category->description ?? $copy['cats_desc'] }}</p>
                </div>
                <div class="pt-4 border-t border-stone-800/40">
                    <a href="{{ route('shop.index', ['category' => $category->id]) }}" class="inline-block text-amber-400 font-medium hover:underline text-xs tracking-wider">
                        {{ $copy['cats_cta'] }} &rarr;
                    </a>
                </div>
            </div>
        @empty
            <p class="text-center text-stone-500 col-span-4">{{ $copy['cats_empty'] }}</p>
        @endforelse
    </div>
</section>

<!-- Showcase Section 1 -->
<section class="bg-stone-950 py-20 border-t border-stone-900 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="relative group order-1">
                <div class="absolute -inset-1 bg-gradient-to-r from-amber-600/30 to-amber-900/20 rounded-3xl blur-2xl opacity-50 group-hover:opacity-80 transition duration-1000"></div>
                <div class="relative aspect-[4/5] rounded-3xl overflow-hidden border border-stone-800 shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1608248597260-8f9f60bc9318?q=80&w=1000&auto=format&fit=crop"
                         alt="Botanical Serum"
                         class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 start-6 end-6 p-4 bg-black/40 backdrop-blur-md rounded-xl border border-white/10">
                        <p class="text-amber-300 font-serif italic text-sm">Gelişmiş Cilt Yenileme Formülü</p>
                        <p class="text-xs text-stone-300">Advanced Skin Renewal Formula</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6 order-2 text-start" dir="ltr">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-amber-500/10 border border-amber-500/20 rounded-full text-amber-400 text-xs font-mono tracking-widest uppercase">
                    {{ $copy['s1_badge'] }}
                </div>

                <h2 class="text-3xl sm:text-5xl font-light tracking-tight text-white leading-tight font-serif">
                    {{ $copy['s1_title_1'] }} <br> <span class="italic text-amber-200">{{ $copy['s1_title_2'] }}</span>
                </h2>

                <p class="text-stone-400 text-sm sm:text-base font-light leading-relaxed">
                    {{ $copy['s1_desc'] }}
                </p>

                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="border-l border-amber-500/40 pl-4 py-1">
                        <h4 class="text-white font-medium text-sm">{{ $copy['s1_h1_t'] }}</h4>
                        <p class="text-xs text-stone-500">{{ $copy['s1_h1_d'] }}</p>
                    </div>
                    <div class="border-l border-amber-500/40 pl-4 py-1">
                        <h4 class="text-white font-medium text-sm">{{ $copy['s1_h2_t'] }}</h4>
                        <p class="text-xs text-stone-500">{{ $copy['s1_h2_d'] }}</p>
                    </div>
                </div>

                <div class="pt-6">
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-3 bg-stone-900 border border-stone-700 hover:border-amber-500 text-stone-100 px-8 py-3.5 rounded-full text-xs uppercase tracking-widest transition duration-300 hover:bg-amber-600 hover:text-white">
                        <span>{{ $copy['s1_cta'] }}</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Showcase Section 2 -->
<section class="bg-stone-900/30 py-20 border-t border-stone-900 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6 text-start" dir="ltr">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-rose-500/10 border border-rose-500/20 rounded-full text-rose-300 text-xs font-mono tracking-widest uppercase">
                    {{ $copy['s2_badge'] }}
                </div>

                <h2 class="text-3xl sm:text-5xl font-light tracking-tight text-white leading-tight font-serif">
                    {{ $copy['s2_title_1'] }} <br> <span class="italic text-rose-200">{{ $copy['s2_title_2'] }}</span>
                </h2>

                <p class="text-stone-400 text-sm sm:text-base font-light leading-relaxed">
                    {{ $copy['s2_desc'] }}
                </p>

                <div class="flex flex-wrap gap-3 pt-2">
                    <span class="bg-stone-950 border border-stone-800 text-stone-300 text-xs px-4 py-2 rounded-lg">Vegan & Cruelty-Free</span>
                    <span class="bg-stone-950 border border-stone-800 text-stone-300 text-xs px-4 py-2 rounded-lg">12 Hours Wear</span>
                    <span class="bg-stone-950 border border-stone-800 text-stone-300 text-xs px-4 py-2 rounded-lg">Rich Pigment</span>
                </div>

                <div class="pt-6">
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-3 bg-amber-600 hover:bg-amber-500 text-white px-8 py-3.5 rounded-full text-xs uppercase tracking-widest transition duration-300 shadow-lg">
                        <span>{{ $copy['s2_cta'] }}</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-rose-600/20 to-amber-600/20 rounded-3xl blur-2xl opacity-50 group-hover:opacity-80 transition duration-1000"></div>
                <div class="relative aspect-[4/5] rounded-3xl overflow-hidden border border-stone-800 shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1586495777744-4413f21062fa?q=80&w=1000&auto=format&fit=crop"
                         alt="Luxury Lipstick"
                         class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 start-6 end-6 p-4 bg-black/40 backdrop-blur-md rounded-xl border border-white/10 text-start">
                        <p class="text-rose-300 font-medium text-sm">{{ $copy['s2_card_t'] }}</p>
                        <p class="text-xs text-stone-300">{{ $copy['s2_card_d'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="bg-stone-950 border-t border-stone-900 py-24">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col items-center space-y-3 mb-16 text-center">
            <span class="text-xs text-amber-500 uppercase tracking-[0.2em] font-medium">{{ $copy['featured_sub'] }}</span>
            <h2 class="text-3xl font-bold text-white tracking-wide">{{ $copy['featured_title'] }}</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
                <div class="bg-stone-950 border border-stone-800/80 rounded-2xl overflow-hidden flex flex-col justify-between hover:border-amber-500/30 transition-all duration-300 group">
                    <div class="p-6 space-y-3">
                        <h3 class="font-medium text-stone-100 text-base group-hover:text-amber-200 transition">{{ $product->name }}</h3>
                        <p class="text-xs text-stone-400 font-light line-clamp-2 leading-relaxed">{{ $product->description }}</p>
                    </div>
                    <div class="p-6 border-t border-stone-900 flex items-center justify-between">
                        <span class="font-semibold text-amber-400 text-sm">${{ number_format($product->price, 2) }}</span>
                        <a href="{{ route('shop.show', $product->slug) }}" class="bg-stone-900 border border-stone-700 text-stone-200 text-xs px-4 py-2 rounded-full hover:bg-amber-600 hover:border-amber-600 hover:text-white transition-all">{{ $copy['details'] }}</a>
                    </div>
                </div>
            @empty
                <p class="text-center text-stone-500 col-span-4">{{ $copy['featured_empty'] }}</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Floating Doctor Consultation Widget -->
<div class="fixed bottom-6 end-6 z-40">
    <button type="button" onclick="toggleConsultationModal()" class="group flex items-center gap-3 bg-stone-900/90 hover:bg-amber-600 border border-amber-500/40 text-white p-3 sm:px-5 sm:py-3.5 rounded-full shadow-2xl backdrop-blur-xl transition-all duration-300 hover:scale-105">
        <div class="relative">
            <span class="text-xl">🩺</span>
            <span class="absolute -top-1 -end-1 w-2.5 h-2.5 bg-emerald-500 rounded-full animate-ping"></span>
            <span class="absolute -top-1 -end-1 w-2.5 h-2.5 bg-emerald-500 rounded-full"></span>
        </div>
        <div class="text-start hidden sm:block">
            <p class="text-xs font-semibold text-amber-300 group-hover:text-white transition">{{ $copy['consult_btn'] }}</p>
            <p class="text-[10px] text-stone-300 group-hover:text-stone-100 font-light">{{ $copy['consult_sub'] }}</p>
        </div>
    </button>
</div>

<!-- Consultation Modal -->
<div id="consultationModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
    <div class="bg-stone-950 border border-stone-800 rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl relative">
        <div class="bg-stone-900 p-6 border-b border-stone-800 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-amber-500/20 border border-amber-500/40 flex items-center justify-center text-xl">
                    👨‍⚕️
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white">{{ $copy['consult_title'] }}</h3>
                    <p class="text-[11px] text-emerald-400 font-light flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> {{ $copy['consult_online'] }}
                    </p>
                </div>
            </div>
            <button type="button" onclick="toggleConsultationModal()" class="text-stone-400 hover:text-white text-xl font-bold">&times;</button>
        </div>

        <form id="consultationForm" onsubmit="submitConsultation(event)" class="p-6 space-y-4 text-start">
            @csrf

            <div id="responseAlert" class="hidden p-3 rounded-xl text-xs"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-stone-400 mb-1">{{ $copy['name_lbl'] }}</label>
                    <input type="text" name="name" required class="w-full bg-stone-900 border border-stone-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-xs text-stone-400 mb-1">{{ $copy['email_lbl'] }}</label>
                    <input type="email" name="email" required class="w-full bg-stone-900 border border-stone-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-stone-400 mb-1">{{ $copy['phone_lbl'] }}</label>
                    <input type="text" name="phone" class="w-full bg-stone-900 border border-stone-800 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-xs text-stone-400 mb-1">{{ $copy['skin_lbl'] }}</label>
                    <select name="skin_type" class="w-full bg-stone-900 border border-stone-800 rounded-xl px-3 py-2.5 text-xs text-stone-300 focus:outline-none focus:border-amber-500">
                        <option value="normal">Normal</option>
                        <option value="dry">Dry</option>
                        <option value="oily">Oily</option>
                        <option value="combination">Combination</option>
                        <option value="sensitive">Sensitive</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs text-stone-400 mb-1">{{ $copy['msg_lbl'] }}</label>
                <textarea name="message" rows="4" required placeholder="{{ $copy['msg_ph'] }}" class="w-full bg-stone-900 border border-stone-800 rounded-xl p-3 text-xs text-white focus:outline-none focus:border-amber-500"></textarea>
            </div>

            <button type="submit" id="submitBtn" class="w-full bg-amber-600 hover:bg-amber-500 text-white py-3 rounded-xl text-xs font-semibold uppercase tracking-wider transition duration-300">
                {{ $copy['send_btn'] }}
            </button>
        </form>
    </div>
</div>

<script>
    function toggleConsultationModal() {
        document.getElementById('consultationModal').classList.toggle('hidden');
    }

    async function submitConsultation(e) {
        e.preventDefault();
        const form = document.getElementById('consultationForm');
        const btn = document.getElementById('submitBtn');
        const alertBox = document.getElementById('responseAlert');

        btn.disabled = true;
        btn.innerText = @json($copy['sending']);

        try {
            const response = await fetch("{{ route('consultation.send') }}", {
                method: "POST",
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: new FormData(form)
            });
            const data = await response.json();

            if (data.success) {
                alertBox.className = "p-3 rounded-xl text-xs bg-emerald-500/20 text-emerald-300 border border-emerald-500/30";
                alertBox.innerText = data.message;
                alertBox.classList.remove('hidden');
                form.reset();
                setTimeout(() => toggleConsultationModal(), 3000);
            }
        } catch (error) {
            alertBox.className = "p-3 rounded-xl text-xs bg-rose-500/20 text-rose-300 border border-rose-500/30";
            alertBox.innerText = @json($copy['send_err']);
            alertBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.innerText = @json($copy['send_btn']);
        }
    }
</script>

<!-- Main Luxury Footer -->
<footer class="bg-stone-950 text-stone-400 border-t border-stone-800/80 pt-20 pb-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-16 border-b border-stone-900">
            <div class="space-y-4">
                <h3 class="text-white text-base font-semibold tracking-wider uppercase border-b border-amber-500/30 pb-3">{{ $copy['f_contact'] }}</h3>
                <ul class="space-y-3 text-xs font-light">
                    <li class="flex items-center gap-3"><span class="text-amber-500 text-sm">📍</span><span>{{ $copy['f_addr'] }}</span></li>
                    <li class="flex items-center gap-3"><span class="text-amber-500 text-sm">📞</span><span dir="ltr">+90 (555) 000-0000</span></li>
                    <li class="flex items-center gap-3"><span class="text-amber-500 text-sm">✉️</span><a href="mailto:info@dleclat.com" class="hover:text-amber-400 transition">info@dleclat.com</a></li>
                    <li class="flex items-center gap-3"><span class="text-amber-500 text-sm">🕒</span><span>{{ $copy['f_hours'] }}</span></li>
                </ul>
            </div>

            <div class="space-y-4">
                <h3 class="text-white text-base font-semibold tracking-wider uppercase border-b border-amber-500/30 pb-3">{{ $copy['f_products'] }}</h3>
                <ul class="space-y-2.5 text-xs font-light">
                    <li><a href="{{ route('shop.index') }}" class="hover:text-amber-400 transition">D’L ÉCLAT</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-amber-400 transition">{{ $copy['cats_title'] }}</a></li>
                    <li><a href="{{ route('catalog') }}" class="hover:text-amber-400 transition">{{ $copy['cta_catalog'] }}</a></li>
                </ul>
            </div>

            <div class="space-y-4">
                <h3 class="text-white text-base font-semibold tracking-wider uppercase border-b border-amber-500/30 pb-3">{{ $copy['f_policies'] }}</h3>
                <ul class="space-y-2.5 text-xs font-light">
                    <li><a href="{{ route('about') }}" class="hover:text-amber-400 transition">{{ $copy['f_about'] }}</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-amber-400 transition">{{ $copy['f_contact'] }}</a></li>
                </ul>
            </div>

            <div class="space-y-4">
                <h3 class="text-white text-base font-semibold tracking-wider uppercase border-b border-amber-500/30 pb-3">{{ $copy['f_about'] }}</h3>
                <p class="text-xs text-stone-400 font-light leading-relaxed">{{ $copy['f_brand_desc'] }}</p>
                <div class="pt-2">
                    <span class="text-[10px] uppercase tracking-widest text-amber-500 font-semibold block mb-2">{{ $copy['f_news_lbl'] }}</span>
                    <form class="flex items-center">
                        <input type="email" placeholder="{{ $copy['f_news_ph'] }}" class="bg-stone-900 text-xs text-white px-3 py-2 rounded-s-lg border border-stone-800 focus:outline-none focus:border-amber-500 w-full">
                        <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white text-xs px-4 py-2 rounded-e-lg transition">{{ $copy['f_news_btn'] }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="bg-stone-900/80 border border-stone-800 rounded-2xl p-6 text-center space-y-3 max-w-3xl mx-auto mt-10 shadow-2xl backdrop-blur-md">
            <p class="text-xs text-stone-300 font-light leading-relaxed">{{ $copy['cookie_p1'] }}</p>
            <p class="text-xs text-stone-400">
                {{ $copy['cookie_p2'] }} <a href="#" class="text-amber-400 underline hover:text-amber-300 transition">{{ $copy['cookie_link'] }}</a>.
            </p>
            <div class="pt-2">
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="bg-white text-black hover:bg-stone-200 font-medium text-xs px-8 py-2.5 rounded-full transition shadow-md">
                    {{ $copy['cookie_btn'] }}
                </button>
            </div>
        </div>

        <div class="text-center text-[11px] text-stone-600 pt-8 font-light">
            &copy; {{ date('Y') }} {{ $copy['copyright'] }}
        </div>
    </div>
</footer>
@endsection
