@extends('layouts.app')

@section('title', 'D’L ÉCLAT')

@section('content')
@php
    $locale = app()->getLocale();

    $allCopy = [
        'ar' => [
            // ---- Top bar (hair categories) ----
            'bar_1' => 'سيروم وزيت الشعر',
            'bar_2' => 'شامبو',
            'bar_3' => 'تونيك الشعر',
            'bar_4' => 'بلسم الشعر',
            'bar_5' => 'مجموعة العناية بالشعر',
            // ---- Concerns section ----
            'concerns_sub'   => 'تشخيص سريع',
            'concerns_title' => 'ما المشكلة التي تبحثين عن حلّها؟',
            'concerns_desc'  => 'اختاري حاجة شعرك واكتشفي المنتجات المناسبة لكِ.',
            'c1' => 'مظهر خفيف',
            'c2' => 'فقدان الحجم',
            'c3' => 'الجفاف',
            'c4' => 'أطراف متقصّفة',
            'c5' => 'مظهر باهت',
            'c6' => 'العناية بفروة الرأس',
            // ---- Categories ----
            'cats_sub'       => 'تشكيلاتنا الفاخرة',
            'cats_title'     => 'الأقسام الرئيسية',
            'cats_desc'      => 'منتجات مميزة ومصممة لعنايتك.',
            'cats_cta'       => 'استكشفي المجموعات',
            'cats_empty'     => 'لا توجد أقسام مضافة حالياً.',
            // ---- Showcase 1 ----
            's1_badge'       => 'سيروم نباتي فاخر',
            's1_title_1'     => 'اكتشفي من جديد',
            's1_title_2'     => 'إشراقتك الطبيعية',
            's1_desc'        => 'تركيبة من الزيوت النباتية النقية وحمض الهيالورونيك لترطيب عميق وملء البشرة واستعادة نضارتها الشبابية. مختبرة جلدياً ومناسبة للبشرة الحساسة.',
            's1_h1_t'        => '100% طبيعي',
            's1_h1_d'        => 'مكونات عضوية نقية',
            's1_h2_t'        => 'ترطيب 24 ساعة',
            's1_h2_d'        => 'ترطيب عميق يدوم طوال اليوم',
            's1_cta'         => 'اكتشفي الآن',
            's1_card_t'      => 'تركيبة متقدمة لتجديد البشرة',
            's1_card_d'      => 'Advanced Skin Renewal Formula',
            // ---- Showcase 2 ----
            's2_badge'       => 'مجموعة أحمر الشفاه المخملي',
            's2_title_1'     => 'لمسة مثالية،',
            's2_title_2'     => 'أناقة تدوم',
            's2_desc'        => 'غني بزيت الجوجوبا وفيتامين E، يمنحك أحمر الشفاه المخملي لوناً كثيفاً فاخراً بلمسة خفيفة تدوم طوال اليوم دون أن يجفف شفتيك.',
            's2_cta'         => 'تسوّقي الآن',
            's2_card_t'      => 'مجموعة أحمر الشفاه المخملي',
            's2_card_d'      => 'ألوان غنية وثبات يدوم طوال اليوم',
            's2_feat_1'      => 'نباتي وخالٍ من القسوة',
            's2_feat_2'      => 'ثبات 12 ساعة',
            's2_feat_3'      => 'لون غني وكثيف',
            // ---- Featured ----
            'featured_sub'   => 'اخترنا لكِ',
            'featured_title' => 'المنتجات المميزة',
            'featured_empty' => 'لا توجد منتجات مميزة لعرضها حالياً.',
            'details'        => 'التفاصيل',
            'cta_catalog'    => 'الكتالوج الرقمي',
            // ---- Consultation ----
            'consult_btn'    => 'استشارة طبيب مختص',
            'consult_sub'    => 'مجاناً عبر البريد الإلكتروني',
            'consult_title'  => 'استشارة أخصائي البشرة والتجميل',
            'consult_online' => 'متصل الآن لمساعدتك',
            'name_lbl'       => 'الاسم الكامل *',
            'email_lbl'      => 'البريد الإلكتروني *',
            'phone_lbl'      => 'رقم الهاتف (اختياري)',
            'skin_lbl'       => 'نوع البشرة',
            'skin_normal'    => 'عادية',
            'skin_dry'       => 'جافة',
            'skin_oily'      => 'دهنية',
            'skin_comb'      => 'مختلطة',
            'skin_sens'      => 'حساسة',
            'msg_lbl'        => 'مشكلتك أو استفسارك *',
            'msg_ph'         => 'اشرحي حالة بشرتك أو المنتجات التي ترغبين في الاستفسار عنها...',
            'send_btn'       => 'إرسال الاستشارة مجاناً',
            'sending'        => 'جاري الإرسال...',
            'send_err'       => 'حدث خطأ أثناء الإرسال، يرجى المحاولة لاحقاً.',
            // ---- Footer ----
            'f_contact'      => 'معلومات التواصل',
            'f_addr'         => 'إسطنبول، تركيا - شارع الموضة',
            'f_hours'        => 'الإثنين - السبت: 9:00 ص - 8:00 م',
            'f_products'     => 'جميع المنتجات',
            'f_policies'     => 'روابط سريعة',
            'f_about'        => 'عن الماركة',
            'f_brand_desc'   => 'نقدم لكِ في D’L ÉCLAT أفضل مستحضرات التجميل والعناية الفاخرة المصممة بمكونات طبيعية لتعزيز جمالك وإشراقتك اليومية.',
            'f_news_lbl'     => 'اشتركي للتوصل بجديدنا',
            'f_news_ph'      => 'البريد الإلكتروني...',
            'f_news_btn'     => 'انضمام',
            'f_news_ok'      => 'شكراً لاشتراكك! تم الاستلام بنجاح.',
            'cookie_p1'      => 'نستخدم ملفات تعريف الارتباط وتقنيات التتبع لتقديم أفضل تجربة تصفح داخل D’L ÉCLAT.',
            'cookie_p2'      => 'للمزيد من التفاصيل راجعي',
            'cookie_link'    => 'سياسة الخصوصية',
            'cookie_btn'     => 'موافقة وإغلاق',
            'copyright'      => 'D’L ÉCLAT. جميع الحقوق محفوظة.',
        ],
        'tr' => [
            'bar_1' => 'Saç Serum ve Yağı',
            'bar_2' => 'Şampuan',
            'bar_3' => 'Saç Toniği',
            'bar_4' => 'Saç Kremi',
            'bar_5' => 'Saç Bakım Seti',
            'concerns_sub'   => 'Hızlı Teşhis',
            'concerns_title' => 'Hangi soruna çözüm arıyorsun?',
            'concerns_desc'  => 'Saçının ihtiyacını seç, sana uygun ürünleri keşfet.',
            'c1' => 'Seyrek görünüm',
            'c2' => 'Hacim kaybı',
            'c3' => 'Kuruluk',
            'c4' => 'Yıpranmış uçlar',
            'c5' => 'Mat görünüm',
            'c6' => 'Saç derisi bakımı',
            'cats_sub'       => 'Lüks Serilerimiz',
            'cats_title'     => 'Ana Kategoriler',
            'cats_desc'      => 'Bakımınız için özenle seçilmiş ürünler.',
            'cats_cta'       => 'Koleksiyonları İncele',
            'cats_empty'     => 'Henüz kategori eklenmedi.',
            's1_badge'       => 'Premium Botanik Serum',
            's1_title_1'     => 'Doğal Işıltınızı',
            's1_title_2'     => 'Yeniden Keşfedin',
            's1_desc'        => 'Saf botanik yağlar ve hyaluronik asit ile derinlemesine nemlendiren, dolgunlaştıran ve cildin genç ışıltısını geri kazandıran özel formül. Hassas ciltler için dermatolojik olarak test edilmiştir.',
            's1_h1_t'        => '%100 Organik',
            's1_h1_d'        => '100% Organik İçerik',
            's1_h2_t'        => '24 Saat Nem',
            's1_h2_d'        => '24 Saat Derin Nemlendirme',
            's1_cta'         => 'Şimdi Keşfet',
            's1_card_t'      => 'Gelişmiş Cilt Yenileme Formülü',
            's1_card_d'      => 'Advanced Skin Renewal Formula',
            's2_badge'       => 'Kadife Mat Ruj Koleksiyonu',
            's2_title_1'     => 'Kusursuz Dokunuş,',
            's2_title_2'     => 'Kalıcı Şıklık',
            's2_desc'        => 'Jojoba yağı ve E vitamini ile zenginleştirilmiş kadife rujumuz, dudakları kurutmadan tüm gün kalıcı, yoğun pigmentli ve ultra hafif bir bitiş sunar.',
            's2_cta'         => 'Şimdi İncele',
            's2_card_t'      => 'Kadife Mat Ruj Serisi',
            's2_card_d'      => 'Yoğun pigment ve gün boyu kalıcılık',
            's2_feat_1'      => 'Vegan & Hayvan Deneysiz',
            's2_feat_2'      => '12 Saat Kalıcılık',
            's2_feat_3'      => 'Yoğun Pigment',
            'featured_sub'   => 'Sizin İçin Seçtiklerimiz',
            'featured_title' => 'Öne Çıkan Ürünler',
            'featured_empty' => 'Şu anda öne çıkan ürün bulunmuyor.',
            'details'        => 'Detaylar',
            'cta_catalog'    => 'Dijital Katalog',
            'consult_btn'    => 'Uzman Doktor Danışmanlığı',
            'consult_sub'    => 'E-posta ile ücretsiz',
            'consult_title'  => 'Cilt ve Güzellik Uzmanı Danışmanlığı',
            'consult_online' => 'Yardım için çevrimiçi',
            'name_lbl'       => 'Ad Soyad *',
            'email_lbl'      => 'E-posta *',
            'phone_lbl'      => 'Telefon (İsteğe bağlı)',
            'skin_lbl'       => 'Cilt Tipi',
            'skin_normal'    => 'Normal',
            'skin_dry'       => 'Kuru',
            'skin_oily'      => 'Yağlı',
            'skin_comb'      => 'Karma',
            'skin_sens'      => 'Hassas',
            'msg_lbl'        => 'Sorunuz veya Talebiniz *',
            'msg_ph'         => 'Cilt durumunuzu veya sormak istediğiniz ürünleri yazın...',
            'send_btn'       => 'Ücretsiz Danışmanlık Gönder',
            'sending'        => 'Gönderiliyor...',
            'send_err'       => 'Gönderim sırasında bir hata oluştu, lütfen tekrar deneyin.',
            'f_contact'      => 'İletişim Bilgileri',
            'f_addr'         => 'İstanbul, Türkiye - Moda Caddesi',
            'f_hours'        => 'Pazartesi - Cumartesi: 09:00 - 20:00',
            'f_products'     => 'Tüm Ürünler',
            'f_policies'     => 'Hızlı Bağlantılar',
            'f_about'        => 'Marka Hakkında',
            'f_brand_desc'   => 'D’L ÉCLAT olarak günlük ışıltınızı öne çıkaran doğal içerikli lüks bakım ve kozmetik ürünleri sunuyoruz.',
            'f_news_lbl'     => 'Yeniliklerden haberdar olun',
            'f_news_ph'      => 'E-posta adresi...',
            'f_news_btn'     => 'Katıl',
            'f_news_ok'      => 'Katıldığınız için teşekkürler!',
            'cookie_p1'      => 'D’L ÉCLAT deneyimini iyileştirmek için çerezler ve izleme teknolojileri kullanıyoruz.',
            'cookie_p2'      => 'Detaylı bilgi için',
            'cookie_link'    => 'Gizlilik Politikası',
            'cookie_btn'     => 'Kabul et ve kapat',
            'copyright'      => 'D’L ÉCLAT. Tüm hakları saklıdır.',
        ],
        'en' => [
            'bar_1' => 'Hair Serum & Oil',
            'bar_2' => 'Shampoo',
            'bar_3' => 'Hair Tonic',
            'bar_4' => 'Hair Conditioner',
            'bar_5' => 'Hair Care Set',
            'concerns_sub'   => 'Quick Diagnosis',
            'concerns_title' => 'What problem are you looking for a solution to?',
            'concerns_desc'  => 'Choose your hair’s need and discover products suited for you.',
            'c1' => 'Thinning look',
            'c2' => 'Volume loss',
            'c3' => 'Dryness',
            'c4' => 'Damaged ends',
            'c5' => 'Dull look',
            'c6' => 'Scalp care',
            'cats_sub'       => 'Luxury Curations',
            'cats_title'     => 'Main Categories',
            'cats_desc'      => 'Signature products crafted for your routine.',
            'cats_cta'       => 'Explore Collections',
            'cats_empty'     => 'No categories available yet.',
            's1_badge'       => 'Premium Botanical Serum',
            's1_title_1'     => 'Rediscover Your',
            's1_title_2'     => 'Natural Radiance',
            's1_desc'        => 'Formulated with pure botanical oils and hyaluronic acid to deeply hydrate, plump, and restore your skin’s youthful radiance. Dermatologically tested for sensitive skin.',
            's1_h1_t'        => '100% Organic',
            's1_h1_d'        => '100% Organic Ingredients',
            's1_h2_t'        => '24h Hydration',
            's1_h2_d'        => '24h Deep Hydration',
            's1_cta'         => 'Discover Now',
            's1_card_t'      => 'Advanced Skin Renewal Formula',
            's1_card_d'      => 'Advanced Skin Renewal Formula',
            's2_badge'       => 'Velvet Matte Lipstick Collection',
            's2_title_1'     => 'Flawless Touch,',
            's2_title_2'     => 'Lasting Elegance',
            's2_desc'        => 'Infused with jojoba oil and vitamin E, our velvet lipstick delivers rich pigmentation with an ultra-lightweight finish that lasts all day without drying your lips.',
            's2_cta'         => 'Shop Now',
            's2_card_t'      => 'Velvet Lipstick Collection',
            's2_card_d'      => 'Rich pigment and all-day wear',
            's2_feat_1'      => 'Vegan & Cruelty-Free',
            's2_feat_2'      => '12 Hours Wear',
            's2_feat_3'      => 'Rich Pigment',
            'featured_sub'   => 'Curated for You',
            'featured_title' => 'Featured Products',
            'featured_empty' => 'No featured products available right now.',
            'details'        => 'Details',
            'cta_catalog'    => 'Digital Catalog',
            'consult_btn'    => 'Specialist Consultation',
            'consult_sub'    => 'Free via email',
            'consult_title'  => 'Skin & Beauty Specialist Consultation',
            'consult_online' => 'Online now to help',
            'name_lbl'       => 'Full Name *',
            'email_lbl'      => 'Email Address *',
            'phone_lbl'      => 'Phone (Optional)',
            'skin_lbl'       => 'Skin Type',
            'skin_normal'    => 'Normal',
            'skin_dry'       => 'Dry',
            'skin_oily'      => 'Oily',
            'skin_comb'      => 'Combination',
            'skin_sens'      => 'Sensitive',
            'msg_lbl'        => 'Your Question or Concern *',
            'msg_ph'         => 'Describe your skin condition or the products you want to ask about...',
            'send_btn'       => 'Send Free Consultation',
            'sending'        => 'Sending...',
            'send_err'       => 'Something went wrong. Please try again later.',
            'f_contact'      => 'Contact Info',
            'f_addr'         => 'Istanbul, Turkey - Fashion Street',
            'f_hours'        => 'Mon - Sat: 9:00 AM - 8:00 PM',
            'f_products'     => 'All Products',
            'f_policies'     => 'Quick Links',
            'f_about'        => 'About the Brand',
            'f_brand_desc'   => 'At D’L ÉCLAT, we craft botanical luxury skincare and beauty essentials for your everyday glow.',
            'f_news_lbl'     => 'Subscribe for updates',
            'f_news_ph'      => 'Email address...',
            'f_news_btn'     => 'Join',
            'f_news_ok'      => 'Thanks for subscribing!',
            'cookie_p1'      => 'We use cookies and tracking tools to deliver the best experience on D’L ÉCLAT.',
            'cookie_p2'      => 'For more details, review our',
            'cookie_link'    => 'Privacy Policy',
            'cookie_btn'     => 'Accept and close',
            'copyright'      => 'D’L ÉCLAT. All rights reserved.',
        ],
    ];

    $copy = $allCopy[$locale] ?? $allCopy['en'];

    // Top bar items: [translation key, search term sent to shop]
    // NOTE: if your shop filters by category id instead of search, change 'search' below to your param.
    $barItems = [
        ['key' => 'bar_1', 'q' => 'Saç Serum ve Yağı'],
        ['key' => 'bar_2', 'q' => 'Şampuan'],
        ['key' => 'bar_3', 'q' => 'Saç Toniği'],
        ['key' => 'bar_4', 'q' => 'Saç Kremi'],
        ['key' => 'bar_5', 'q' => 'Saç Bakım Seti'],
    ];

    // Hair concerns: [translation key, search term, image]
    $concerns = [
        ['key' => 'c1', 'q' => 'Seyrek görünüm',   'img' => 'https://images.unsplash.com/photo-1562322140-8baeececf3df?q=80&w=800&auto=format&fit=crop'],
        ['key' => 'c2', 'q' => 'Hacim kaybı',       'img' => 'https://images.unsplash.com/photo-1492106087820-71f1a00d2b11?q=80&w=800&auto=format&fit=crop'],
        ['key' => 'c3', 'q' => 'Kuruluk',           'img' => 'https://images.unsplash.com/photo-1522337660859-02fbefca4702?q=80&w=800&auto=format&fit=crop'],
        ['key' => 'c4', 'q' => 'Yıpranmış uçlar',   'img' => 'https://images.unsplash.com/photo-1580618672591-eb180b1a973f?q=80&w=800&auto=format&fit=crop'],
        ['key' => 'c5', 'q' => 'Mat görünüm',       'img' => 'https://images.unsplash.com/photo-1519699047748-de8e457a634e?q=80&w=800&auto=format&fit=crop'],
        ['key' => 'c6', 'q' => 'Saç derisi bakımı', 'img' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?q=80&w=800&auto=format&fit=crop'],
    ];
@endphp

<style>
    .reveal{opacity:0;transform:translateY(26px);transition:opacity .7s ease,transform .7s ease}
    .reveal.visible{opacity:1;transform:translateY(0)}
    .no-scrollbar::-webkit-scrollbar{display:none}
    .no-scrollbar{-ms-overflow-style:none;scrollbar-width:none}
    @media (prefers-reduced-motion: reduce){
        .reveal{opacity:1;transform:none;transition:none}
    }
</style>

<div class="bg-[#FAF8F5] text-stone-800">

    {{-- ============ TOP BAR (sticky, above everything) ============ --}}
    <nav class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-[#E7E2D8] shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <ul class="flex items-center gap-2 sm:gap-3 overflow-x-auto no-scrollbar py-3 justify-start sm:justify-center whitespace-nowrap">
                @foreach($barItems as $item)
                    <li>
                        <a href="{{ route('shop.index', ['search' => $item['q']]) }}"
                           class="inline-block bg-[#FAF8F5] hover:bg-amber-700 border border-[#DFD8CC] hover:border-amber-700 text-stone-800 hover:text-white text-xs sm:text-sm font-medium px-4 sm:px-5 py-2 rounded-full transition-all duration-300">
                            {{ $copy[$item['key']] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>

    {{-- ============ HERO VIDEO (clean, no text) ============ --}}
    <section class="relative w-full h-screen min-h-[520px] max-h-[860px] overflow-hidden bg-[#FAF8F5]">
        <video autoplay loop muted playsinline preload="metadata"
               poster="https://images.unsplash.com/photo-1562322140-8baeececf3df?q=80&w=1600&auto=format&fit=crop"
               class="absolute inset-0 w-full h-full object-cover">
            <source src="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/1.mp4" type="video/mp4">
            <source src="https://assets.mixkit.co/videos/preview/mixkit-woman-applying-creams-to-her-face-41553-large.mp4" type="video/mp4">
        </video>
        {{-- soft fade only at the bottom so the video blends into the next section --}}
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#FAF8F5] to-transparent pointer-events-none"></div>
    </section>

    {{-- ============ HAIR CONCERNS (directly under the video) ============ --}}
    <section id="concerns" class="max-w-7xl mx-auto px-6 py-20 scroll-mt-24">
        <div class="flex flex-col items-center space-y-3 mb-12 text-center reveal">
            <span class="text-xs text-amber-800 uppercase tracking-[0.2em] font-semibold">{{ $copy['concerns_sub'] }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-stone-900 tracking-wide">{{ $copy['concerns_title'] }}</h2>
            <p class="text-stone-600 text-sm sm:text-base font-light max-w-xl">{{ $copy['concerns_desc'] }}</p>
            <span class="w-16 h-px bg-amber-700/50"></span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 sm:gap-5">
            @foreach($concerns as $concern)
                <a href="{{ route('shop.index', ['search' => $concern['q']]) }}"
                   class="group bg-white border border-[#E7E2D8] rounded-2xl overflow-hidden shadow-sm hover:shadow-lg hover:border-amber-700/50 hover:-translate-y-1 transition-all duration-300 reveal">
                    <div class="aspect-[4/5] overflow-hidden">
                        <img src="{{ $concern['img'] }}" alt="{{ $copy[$concern['key']] }}" loading="lazy"
                             class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                    </div>
                    <div class="flex items-center justify-between gap-2 px-4 py-3.5">
                        <span class="text-sm font-semibold text-stone-900 group-hover:text-amber-800 transition">{{ $copy[$concern['key']] }}</span>
                        <span class="text-amber-700 font-bold rtl:rotate-180 group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ============ CATEGORIES ============ --}}
    <section id="categories" class="max-w-7xl mx-auto px-6 py-20 scroll-mt-24">
        <div class="flex flex-col items-center space-y-3 mb-14 text-center reveal">
            <span class="text-xs text-amber-800 uppercase tracking-[0.2em] font-semibold">{{ $copy['cats_sub'] }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-stone-900 tracking-wide">{{ $copy['cats_title'] }}</h2>
            <span class="w-16 h-px bg-amber-700/50"></span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($categories as $category)
                <div class="group bg-white border border-[#E7E2D8] rounded-2xl p-8 text-center space-y-4 hover:border-amber-700/50 hover:shadow-lg hover:-translate-y-1 transition-all duration-500 flex flex-col justify-between reveal">
                    @if(!empty($category->image))
                        <img src="{{ $category->image }}" alt="{{ $category->name }}" loading="lazy" class="w-full h-36 object-cover rounded-xl mb-2">
                    @endif
                    <div class="space-y-3">
                        <h3 class="text-xl font-semibold text-stone-900 group-hover:text-amber-800 transition">{{ $category->name }}</h3>
                        <p class="text-xs text-stone-600 font-light leading-relaxed">{{ $category->description ?? $copy['cats_desc'] }}</p>
                    </div>
                    <div class="pt-4 border-t border-[#EFEAE0]">
                        <a href="{{ route('shop.index', ['category' => $category->id]) }}" class="inline-flex items-center gap-2 text-amber-800 font-medium hover:text-amber-700 text-xs tracking-wider">
                            {{ $copy['cats_cta'] }}
                            <span class="rtl:rotate-180" aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-center text-stone-500 col-span-4">{{ $copy['cats_empty'] }}</p>
            @endforelse
        </div>
    </section>

    {{-- ============ SHOWCASE 1 : SERUM ============ --}}
    <section id="showcase-serum" class="bg-white border-y border-[#E7E2D8] py-20 overflow-hidden scroll-mt-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative group reveal">
                    <div class="absolute -inset-1 bg-gradient-to-r from-amber-600/20 to-amber-900/10 rounded-3xl blur-2xl opacity-60 group-hover:opacity-90 transition duration-1000"></div>
                    <div class="relative aspect-[4/5] rounded-3xl overflow-hidden border border-[#E7E2D8] shadow-xl">
                        <img src="https://images.unsplash.com/photo-1608248597260-8f9f60bc9318?q=80&w=1000&auto=format&fit=crop"
                             alt="Botanical Serum" loading="lazy"
                             class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 start-6 end-6 p-4 bg-white/85 backdrop-blur-md rounded-xl border border-white/60 text-start">
                            <p class="text-amber-800 font-serif italic text-sm">{{ $copy['s1_card_t'] }}</p>
                            <p class="text-xs text-stone-600">{{ $copy['s1_card_d'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 text-start reveal">
                    <span class="inline-flex items-center gap-2 px-3 py-1 bg-amber-700/10 border border-amber-700/25 rounded-full text-amber-800 text-xs font-mono tracking-widest uppercase">
                        {{ $copy['s1_badge'] }}
                    </span>
                    <h2 class="text-3xl sm:text-5xl font-light tracking-tight text-stone-900 leading-tight font-serif">
                        {{ $copy['s1_title_1'] }} <br>
                        <span class="italic text-amber-800">{{ $copy['s1_title_2'] }}</span>
                    </h2>
                    <p class="text-stone-600 text-sm sm:text-base font-light leading-relaxed">{{ $copy['s1_desc'] }}</p>

                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <div class="border-s border-amber-700/40 ps-4 py-1">
                            <h4 class="text-stone-900 font-medium text-sm">{{ $copy['s1_h1_t'] }}</h4>
                            <p class="text-xs text-stone-500">{{ $copy['s1_h1_d'] }}</p>
                        </div>
                        <div class="border-s border-amber-700/40 ps-4 py-1">
                            <h4 class="text-stone-900 font-medium text-sm">{{ $copy['s1_h2_t'] }}</h4>
                            <p class="text-xs text-stone-500">{{ $copy['s1_h2_d'] }}</p>
                        </div>
                    </div>

                    <div class="pt-6">
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-3 bg-stone-900 border border-stone-900 hover:bg-amber-700 hover:border-amber-700 text-white px-8 py-3.5 rounded-full text-xs uppercase tracking-widest transition duration-300">
                            <span>{{ $copy['s1_cta'] }}</span>
                            <span class="rtl:rotate-180" aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ SHOWCASE 2 : LIPSTICK ============ --}}
    <section id="showcase-lipstick" class="py-20 overflow-hidden scroll-mt-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6 text-start reveal order-2 lg:order-1">
                    <span class="inline-flex items-center gap-2 px-3 py-1 bg-rose-500/10 border border-rose-500/25 rounded-full text-rose-700 text-xs font-mono tracking-widest uppercase">
                        {{ $copy['s2_badge'] }}
                    </span>
                    <h2 class="text-3xl sm:text-5xl font-light tracking-tight text-stone-900 leading-tight font-serif">
                        {{ $copy['s2_title_1'] }} <br>
                        <span class="italic text-rose-600">{{ $copy['s2_title_2'] }}</span>
                    </h2>
                    <p class="text-stone-600 text-sm sm:text-base font-light leading-relaxed">{{ $copy['s2_desc'] }}</p>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <span class="bg-white border border-[#E7E2D8] text-stone-700 text-xs px-4 py-2 rounded-lg">{{ $copy['s2_feat_1'] }}</span>
                        <span class="bg-white border border-[#E7E2D8] text-stone-700 text-xs px-4 py-2 rounded-lg">{{ $copy['s2_feat_2'] }}</span>
                        <span class="bg-white border border-[#E7E2D8] text-stone-700 text-xs px-4 py-2 rounded-lg">{{ $copy['s2_feat_3'] }}</span>
                    </div>

                    <div class="pt-6">
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-3 bg-amber-700 hover:bg-amber-800 text-white px-8 py-3.5 rounded-full text-xs uppercase tracking-widest transition duration-300 shadow-lg">
                            <span>{{ $copy['s2_cta'] }}</span>
                            <span class="rtl:rotate-180" aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="relative group reveal order-1 lg:order-2">
                    <div class="absolute -inset-1 bg-gradient-to-r from-rose-500/15 to-amber-600/15 rounded-3xl blur-2xl opacity-60 group-hover:opacity-90 transition duration-1000"></div>
                    <div class="relative aspect-[4/5] rounded-3xl overflow-hidden border border-[#E7E2D8] shadow-xl">
                        <img src="https://images.unsplash.com/photo-1586495777744-4413f21062fa?q=80&w=1000&auto=format&fit=crop"
                             alt="Luxury Lipstick" loading="lazy"
                             class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 start-6 end-6 p-4 bg-white/85 backdrop-blur-md rounded-xl border border-white/60 text-start">
                            <p class="text-rose-700 font-medium text-sm">{{ $copy['s2_card_t'] }}</p>
                            <p class="text-xs text-stone-600">{{ $copy['s2_card_d'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ FEATURED PRODUCTS ============ --}}
    <section id="featured" class="bg-white border-t border-[#E7E2D8] py-24 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col items-center space-y-3 mb-16 text-center reveal">
                <span class="text-xs text-amber-800 uppercase tracking-[0.2em] font-semibold">{{ $copy['featured_sub'] }}</span>
                <h2 class="text-3xl font-bold text-stone-900 tracking-wide">{{ $copy['featured_title'] }}</h2>
                <span class="w-16 h-px bg-amber-700/50"></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @forelse($featuredProducts as $product)
                    <div class="bg-[#FAF8F5] border border-[#E7E2D8] rounded-2xl overflow-hidden flex flex-col justify-between hover:border-amber-700/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group reveal">
                        @if(!empty($product->image))
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-44 object-cover">
                        @endif
                        <div class="p-6 space-y-3">
                            <h3 class="font-semibold text-stone-900 text-base group-hover:text-amber-800 transition">{{ $product->name }}</h3>
                            <p class="text-xs text-stone-600 font-light line-clamp-2 leading-relaxed">{{ $product->description }}</p>
                        </div>
                        <div class="p-6 border-t border-[#EFEAE0] flex items-center justify-between">
                            <span class="font-semibold text-amber-800 text-sm">${{ number_format($product->price, 2) }}</span>
                            <a href="{{ route('shop.show', $product->slug) }}" class="bg-white border border-[#DFD8CC] text-stone-900 text-xs px-4 py-2 rounded-full hover:bg-amber-700 hover:border-amber-700 hover:text-white transition-all">{{ $copy['details'] }}</a>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-stone-500 col-span-4">{{ $copy['featured_empty'] }}</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ============ FLOATING CONSULTATION BUTTON ============ --}}
    <div class="fixed bottom-6 end-6 z-40">
        <button type="button" onclick="toggleConsultationModal(true)" class="group flex items-center gap-3 bg-white hover:bg-amber-700 border border-[#DFD8CC] hover:border-amber-700 text-stone-900 hover:text-white p-3 sm:px-5 sm:py-3.5 rounded-full shadow-xl transition-all duration-300 hover:scale-105">
            <span class="relative text-xl">
                🩺
                <span class="absolute -top-1 -end-1 w-2.5 h-2.5 bg-emerald-500 rounded-full animate-ping"></span>
                <span class="absolute -top-1 -end-1 w-2.5 h-2.5 bg-emerald-500 rounded-full"></span>
            </span>
            <span class="text-start hidden sm:block">
                <span class="block text-xs font-semibold">{{ $copy['consult_btn'] }}</span>
                <span class="block text-[10px] opacity-80 font-light">{{ $copy['consult_sub'] }}</span>
            </span>
        </button>
    </div>

    {{-- ============ CONSULTATION MODAL ============ --}}
    <div id="consultationModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-stone-900/50 backdrop-blur-sm" role="dialog" aria-modal="true">
        <div class="bg-white border border-[#E7E2D8] rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <div class="bg-[#FAF8F5] p-6 border-b border-[#E7E2D8] flex items-center justify-between sticky top-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-amber-700/10 border border-amber-700/30 flex items-center justify-center text-xl">👨‍⚕️</div>
                    <div>
                        <h3 class="text-sm font-semibold text-stone-900">{{ $copy['consult_title'] }}</h3>
                        <p class="text-[11px] text-emerald-700 font-light flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> {{ $copy['consult_online'] }}
                        </p>
                    </div>
                </div>
                <button type="button" onclick="toggleConsultationModal(false)" class="text-stone-500 hover:text-stone-900 text-xl font-bold" aria-label="Close">&times;</button>
            </div>

            <form id="consultationForm" onsubmit="submitConsultation(event)" class="p-6 space-y-4 text-start">
                @csrf
                <div id="responseAlert" class="hidden p-3 rounded-xl text-xs"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-stone-600 mb-1">{{ $copy['name_lbl'] }}</label>
                        <input type="text" name="name" required class="w-full bg-[#FAF8F5] border border-[#DFD8CC] rounded-xl px-3 py-2.5 text-xs text-stone-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs text-stone-600 mb-1">{{ $copy['email_lbl'] }}</label>
                        <input type="email" name="email" required class="w-full bg-[#FAF8F5] border border-[#DFD8CC] rounded-xl px-3 py-2.5 text-xs text-stone-900 focus:outline-none focus:border-amber-700">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-stone-600 mb-1">{{ $copy['phone_lbl'] }}</label>
                        <input type="text" name="phone" class="w-full bg-[#FAF8F5] border border-[#DFD8CC] rounded-xl px-3 py-2.5 text-xs text-stone-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs text-stone-600 mb-1">{{ $copy['skin_lbl'] }}</label>
                        <select name="skin_type" class="w-full bg-[#FAF8F5] border border-[#DFD8CC] rounded-xl px-3 py-2.5 text-xs text-stone-900 focus:outline-none focus:border-amber-700">
                            <option value="normal">{{ $copy['skin_normal'] }}</option>
                            <option value="dry">{{ $copy['skin_dry'] }}</option>
                            <option value="oily">{{ $copy['skin_oily'] }}</option>
                            <option value="combination">{{ $copy['skin_comb'] }}</option>
                            <option value="sensitive">{{ $copy['skin_sens'] }}</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-stone-600 mb-1">{{ $copy['msg_lbl'] }}</label>
                    <textarea name="message" rows="4" required placeholder="{{ $copy['msg_ph'] }}" class="w-full bg-[#FAF8F5] border border-[#DFD8CC] rounded-xl p-3 text-xs text-stone-900 focus:outline-none focus:border-amber-700"></textarea>
                </div>

                <button type="submit" id="submitBtn" class="w-full bg-amber-700 hover:bg-amber-800 text-white py-3 rounded-xl text-xs font-semibold uppercase tracking-wider transition duration-300 disabled:opacity-60">
                    {{ $copy['send_btn'] }}
                </button>
            </form>
        </div>
    </div>

    {{-- ============ COOKIE BANNER ============ --}}
    <div id="cookieBanner" class="fixed bottom-24 sm:bottom-6 start-4 end-4 sm:end-auto sm:max-w-sm z-40 hidden">
        <div class="bg-white border border-[#E7E2D8] rounded-2xl p-5 space-y-3 shadow-2xl text-start">
            <p class="text-xs text-stone-700 font-light leading-relaxed">{{ $copy['cookie_p1'] }}</p>
            <p class="text-xs text-stone-500">
                {{ $copy['cookie_p2'] }} <a href="{{ route('about') }}" class="text-amber-800 underline hover:text-amber-700 transition">{{ $copy['cookie_link'] }}</a>.
            </p>
            <button type="button" id="cookieAccept" class="bg-stone-900 text-white hover:bg-amber-700 font-medium text-xs px-8 py-2.5 rounded-full transition shadow-md w-full sm:w-auto">
                {{ $copy['cookie_btn'] }}
            </button>
        </div>
    </div>

    {{-- ============ FOOTER ============ --}}
    <footer class="bg-[#FAF8F5] text-stone-600 border-t border-[#E7E2D8] pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-[#EFEAE0]">
                <div class="space-y-3">
                    <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2">{{ $copy['f_contact'] }}</h3>
                    <ul class="space-y-2.5 text-xs font-light">
                        <li>📍 {{ $copy['f_addr'] }}</li>
                        <li dir="ltr">📞 +90 (555) 000-0000</li>
                        <li>✉️ <a href="mailto:info@dleclat.com" class="hover:text-amber-800 transition">info@dleclat.com</a></li>
                        <li>🕒 {{ $copy['f_hours'] }}</li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2">{{ $copy['f_products'] }}</h3>
                    <ul class="space-y-2 text-xs font-light">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-amber-800 transition">D’L ÉCLAT</a></li>
                        <li><a href="#categories" class="hover:text-amber-800 transition">{{ $copy['cats_title'] }}</a></li>
                        <li><a href="{{ route('catalog') }}" class="hover:text-amber-800 transition">{{ $copy['cta_catalog'] }}</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2">{{ $copy['f_policies'] }}</h3>
                    <ul class="space-y-2 text-xs font-light">
                        <li><a href="{{ route('about') }}" class="hover:text-amber-800 transition">{{ $copy['f_about'] }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-amber-800 transition">{{ $copy['f_contact'] }}</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-amber-800 transition">{{ $copy['cookie_link'] }}</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2">{{ $copy['f_about'] }}</h3>
                    <p class="text-xs text-stone-600 font-light leading-relaxed">{{ $copy['f_brand_desc'] }}</p>
                    <form id="newsletterForm" class="flex items-center pt-1">
                        <input type="email" required placeholder="{{ $copy['f_news_ph'] }}" class="bg-white text-xs text-stone-900 px-3 py-2 rounded-s-lg border border-[#DFD8CC] focus:outline-none focus:border-amber-700 w-full">
                        <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white text-xs px-4 py-2 rounded-e-lg transition">{{ $copy['f_news_btn'] }}</button>
                    </form>
                    <p id="newsletterMsg" class="hidden text-[11px] text-emerald-700"></p>
                </div>
            </div>

            <div class="text-center text-[11px] text-stone-500 pt-8">
                &copy; {{ date('Y') }} {{ $copy['copyright'] }}
            </div>
        </div>
    </footer>
</div>

<script>
    function toggleConsultationModal(open) {
        const modal = document.getElementById('consultationModal');
        const show = typeof open === 'boolean' ? open : modal.classList.contains('hidden');
        modal.classList.toggle('hidden', !show);
        modal.classList.toggle('flex', show);
        document.body.style.overflow = show ? 'hidden' : '';
        if (show) modal.querySelector('input[name="name"]')?.focus();
    }
    document.getElementById('consultationModal').addEventListener('click', function (e) {
        if (e.target === this) toggleConsultationModal(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') toggleConsultationModal(false);
    });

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
                alertBox.className = "p-3 rounded-xl text-xs bg-emerald-50 text-emerald-800 border border-emerald-200";
                alertBox.innerText = data.message;
                alertBox.classList.remove('hidden');
                form.reset();
                setTimeout(() => toggleConsultationModal(false), 3000);
            } else {
                throw new Error('failed');
            }
        } catch (error) {
            alertBox.className = "p-3 rounded-xl text-xs bg-rose-50 text-rose-800 border border-rose-200";
            alertBox.innerText = @json($copy['send_err']);
            alertBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.innerText = @json($copy['send_btn']);
        }
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); } });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    const cookieBanner = document.getElementById('cookieBanner');
    if (!localStorage.getItem('dleclat_cookie_ok')) cookieBanner.classList.remove('hidden');
    document.getElementById('cookieAccept').addEventListener('click', () => {
        localStorage.setItem('dleclat_cookie_ok', '1');
        cookieBanner.remove();
    });

    document.getElementById('newsletterForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const msg = document.getElementById('newsletterMsg');
        msg.innerText = @json($copy['f_news_ok']);
        msg.classList.remove('hidden');
        this.reset();
    });
</script>
@endsection
