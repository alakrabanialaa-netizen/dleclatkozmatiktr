@extends('layouts.app')

@section('title', 'D’L ÉCLAT')

@section('content')
@php
    $locale = app()->getLocale();
    $copy = [
        'ar' => [
            'badge' => 'D’L ÉCLAT BOTANICALS',
            'hero_1' => 'سر الإشراقة',
            'hero_2' => 'الدائمة',
            'hero_sub' => 'مستحضرات مصممة بعناية فائقة لتندمج مع جمالك الطبيعي وتمنح بشرتك العناية المستحقة.',
            'cta_shop' => 'تصفحي المجموعة',
            'cta_catalog' => 'الكتالوج الرقمي',
            'float_tag' => 'Organic Formula',
            'float_title' => 'إكسير العناية الفائقة',
            'float_desc' => 'مكونات طبيعية 100% مستخلصة خصيصاً لاستعادة نضارة البشرة.',
            'stat_desc' => 'نتائج ملحوظة من الأسابيع الأولى',
            'cats_sub' => 'تشكيلاتنا الفاخرة',
            'cats_title' => 'الأقسام الرئيسية',
            'cats_desc' => 'منتجات مميزة ومصممة لعنايتك.',
            'cats_cta' => 'استكشفي المجموعات',
            'cats_empty' => 'لا توجد أقسام مضافة حالياً.',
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
            'f_brand_desc' => 'نقدم لكِ في D’L ÉCLAT أفضل مستحضرات التجميل والعناية الفاخرة المصممة بمكونات طبيعية.',
            'f_news_lbl' => 'اشتركي للتوصل بجديدنا',
            'f_news_ph' => 'البريد الإلكتروني...',
            'f_news_btn' => 'انضمام',
            'cookie_p1' => 'نستخدم ملفات تعريف الارتباط لتحسين تجربة التصفح في D’L ÉCLAT.',
            'cookie_p2' => 'للاطلاع على التفاصيل راجعي',
            'cookie_link' => 'سياسة الخصوصية',
            'cookie_btn' => 'موافقة وإغلاق',
            'copyright' => 'D’L ÉCLAT. جميع الحقوق محفوظة.',
        ],
        'tr' => [
            'badge' => 'D’L ÉCLAT BOTANICALS',
            'hero_1' => 'Kalıcı Işıltının',
            'hero_2' => 'Sırrı',
            'hero_sub' => 'Doğal güzelliğinizle bütünleşen ve cildinize hak ettiği bakımı sunan özel formüller.',
            'cta_shop' => 'Koleksiyonu Keşfet',
            'cta_catalog' => 'Dijital Katalog',
            'float_tag' => 'Organic Formula',
            'float_title' => 'Yoğun Bakım İksiri',
            'float_desc' => 'Cildin canlılığını geri kazandırmak için %100 doğal özler.',
            'stat_desc' => 'İlk haftalardan itibaren gözle görülür sonuç',
            'cats_sub' => 'Lüks Serilerimiz',
            'cats_title' => 'Ana Kategoriler',
            'cats_desc' => 'Bakımınız için özenle seçilmiş ürünler.',
            'cats_cta' => 'Koleksiyonları İncele',
            'cats_empty' => 'Henüz kategori eklenmedi.',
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
            'f_brand_desc' => 'D’L ÉCLAT olarak doğal içerikli lüks bakım ve kozmetik ürünleri sunuyoruz.',
            'f_news_lbl' => 'Yeniliklerden haberdar olun',
            'f_news_ph' => 'E-posta adresi...',
            'f_news_btn' => 'Katıl',
            'cookie_p1' => 'D’L ÉCLAT deneyimini iyileştirmek için çerezler kullanıyoruz.',
            'cookie_p2' => 'Detaylı bilgi için',
            'cookie_link' => 'Gizlilik Politikası',
            'cookie_btn' => 'Kabul et ve kapat',
            'copyright' => 'D’L ÉCLAT. Tüm hakları saklıdır.',
        ],
        'en' => [
            'badge' => 'D’L ÉCLAT BOTANICALS',
            'hero_1' => 'The Secret to',
            'hero_2' => 'Lasting Radiance',
            'hero_sub' => 'Crafted formulations designed to harmonize with your natural beauty and give your skin the care it deserves.',
            'cta_shop' => 'Explore Collection',
            'cta_catalog' => 'Digital Catalog',
            'float_tag' => 'Organic Formula',
            'float_title' => 'Ultra Care Elixir',
            'float_desc' => '100% botanical extracts formulated to restore skin vitality.',
            'stat_desc' => 'Visible results from the first weeks',
            'cats_sub' => 'Luxury Curations',
            'cats_title' => 'Main Categories',
            'cats_desc' => 'Signature products crafted for your routine.',
            'cats_cta' => 'Explore Collections',
            'cats_empty' => 'No categories available yet.',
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
            'f_brand_desc' => 'At D’L ÉCLAT, we craft botanical luxury skincare and beauty essentials.',
            'f_news_lbl' => 'Subscribe for updates',
            'f_news_ph' => 'Email address...',
            'f_news_btn' => 'Join',
            'cookie_p1' => 'We use cookies to deliver the best experience on D’L ÉCLAT.',
            'cookie_p2' => 'For more details, review our',
            'cookie_link' => 'Privacy Policy',
            'cookie_btn' => 'Accept and close',
            'copyright' => 'D’L ÉCLAT. All rights reserved.',
        ],
    ][$locale] ?? [];
@endphp

<!-- Luxury Hero Banner -->
<section class="relative w-full h-screen min-h-[620px] flex items-center justify-center overflow-hidden bg-[#FAF8F5]">
    <style>
        @keyframes float-subtle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-subtle { animation: float-subtle 5s ease-in-out infinite; }
    </style>

    <video autoplay loop muted playsinline preload="metadata"
           class="absolute inset-0 w-full h-full object-cover opacity-80">
        <source src="https://qgcogsubsyvabqppkfbk.supabase.co/storage/v1/object/public/branding/1.mp4" type="video/mp4">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-woman-applying-creams-to-her-face-41553-large.mp4" type="video/mp4">
    </video>

    <div class="absolute inset-0 bg-gradient-to-t from-[#FAF8F5] via-[#FAF8F5]/20 to-[#FAF8F5]/75"></div>

    <div class="absolute top-1/3 start-[6%] z-20 hidden xl:block animate-subtle pointer-events-none">
        <div class="bg-white/85 backdrop-blur-xl border border-[#E7E2D8] p-5 rounded-2xl shadow-lg max-w-xs space-y-2 text-start">
            <span class="text-[10px] tracking-[0.2em] text-amber-800 font-semibold uppercase">{{ $copy['float_tag'] }}</span>
            <h4 class="text-sm font-semibold text-stone-900">{{ $copy['float_title'] }}</h4>
            <p class="text-xs text-stone-600 font-light leading-relaxed">{{ $copy['float_desc'] }}</p>
        </div>
    </div>

    <div class="absolute bottom-1/3 end-[6%] z-20 hidden xl:block animate-subtle pointer-events-none" style="animation-delay: 2s;">
        <div class="bg-white/85 backdrop-blur-xl border border-[#E7E2D8] p-5 rounded-2xl shadow-lg text-end space-y-1">
            <div class="text-2xl font-semibold text-amber-800 tracking-wider">98%</div>
            <p class="text-xs text-stone-700 font-light">{{ $copy['stat_desc'] }}</p>
        </div>
    </div>

    <div class="relative z-10 text-center text-stone-900 px-6 space-y-8 max-w-3xl pt-12">
        <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-md border border-[#E7E2D8] px-5 py-2 rounded-full">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-700 animate-pulse"></span>
            <span class="text-xs uppercase tracking-[0.25em] font-medium text-stone-700">{{ $copy['badge'] }}</span>
        </div>

        <h1 class="text-4xl sm:text-6xl md:text-7xl font-extrabold tracking-tight leading-tight text-stone-900">
            {{ $copy['hero_1'] }} <br> <span class="font-light italic text-amber-800">{{ $copy['hero_2'] }}</span>
        </h1>

        <p class="text-stone-700 text-sm sm:text-base md:text-lg font-normal max-w-xl mx-auto leading-relaxed">
            {{ $copy['hero_sub'] }}
        </p>

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('shop.index') }}" class="w-full sm:w-auto bg-amber-700 hover:bg-amber-800 text-white font-medium text-xs tracking-widest uppercase px-9 py-4 rounded-full transition-all duration-300 shadow-lg">
                {{ $copy['cta_shop'] }}
            </a>
            <a href="{{ route('catalog') }}" class="w-full sm:w-auto bg-white/85 hover:bg-white border border-[#DFD8CC] text-stone-900 font-medium text-xs tracking-widest uppercase px-9 py-4 rounded-full transition-all duration-300">
                {{ $copy['cta_catalog'] }}
            </a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="flex flex-col items-center space-y-3 mb-16 text-center">
        <span class="text-xs text-amber-800 uppercase tracking-[0.2em] font-semibold">{{ $copy['cats_sub'] }}</span>
        <h2 class="text-3xl sm:text-4xl font-bold text-stone-900 tracking-wide">{{ $copy['cats_title'] }}</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($categories as $category)
            <div class="group bg-white border border-[#E7E2D8] rounded-2xl p-8 text-center space-y-4 hover:border-amber-700/50 transition-all duration-300 flex flex-col justify-between shadow-sm">
                <div class="space-y-3">
                    <h3 class="text-xl font-semibold text-stone-900 group-hover:text-amber-800 transition">{{ $category->name }}</h3>
                    <p class="text-xs text-stone-600 font-light leading-relaxed">{{ $category->description ?? $copy['cats_desc'] }}</p>
                </div>
                <div class="pt-4 border-t border-[#EFEAE0]">
                    <a href="{{ route('shop.index', ['category' => $category->id]) }}" class="inline-block text-amber-800 font-medium hover:underline text-xs tracking-wider">
                        {{ $copy['cats_cta'] }} &rarr;
                    </a>
                </div>
            </div>
        @empty
            <p class="text-center text-stone-500 col-span-4">{{ $copy['cats_empty'] }}</p>
        @endforelse
    </div>
</section>

<!-- Featured Products Section -->
<section class="bg-white border-t border-[#E7E2D8] py-24">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col items-center space-y-3 mb-16 text-center">
            <span class="text-xs text-amber-800 uppercase tracking-[0.2em] font-semibold">{{ $copy['featured_sub'] }}</span>
            <h2 class="text-3xl font-bold text-stone-900 tracking-wide">{{ $copy['featured_title'] }}</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
                <div class="bg-[#FAF8F5] border border-[#E7E2D8] rounded-2xl overflow-hidden flex flex-col justify-between hover:border-amber-700/40 transition-all duration-300 group">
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

<!-- Floating Consultation Widget -->
<div class="fixed bottom-6 end-6 z-40">
    <button type="button" onclick="toggleConsultationModal()" class="group flex items-center gap-3 bg-white hover:bg-amber-700 border border-[#DFD8CC] text-stone-900 hover:text-white p-3 sm:px-5 sm:py-3.5 rounded-full shadow-xl transition-all duration-300">
        <span class="text-xl">🩺</span>
        <div class="text-start hidden sm:block">
            <p class="text-xs font-semibold">{{ $copy['consult_btn'] }}</p>
            <p class="text-[10px] opacity-80 font-light">{{ $copy['consult_sub'] }}</p>
        </div>
    </button>
</div>

<!-- Consultation Modal -->
<div id="consultationModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-stone-900/50 backdrop-blur-sm">
    <div class="bg-white border border-[#E7E2D8] rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl relative">
        <div class="bg-[#FAF8F5] p-6 border-b border-[#E7E2D8] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-stone-900">{{ $copy['consult_title'] }}</h3>
                <p class="text-[11px] text-emerald-700 font-light">{{ $copy['consult_online'] }}</p>
            </div>
            <button type="button" onclick="toggleConsultationModal()" class="text-stone-500 hover:text-stone-900 text-xl font-bold">&times;</button>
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
                        <option value="normal">Normal</option>
                        <option value="dry">Dry</option>
                        <option value="oily">Oily</option>
                        <option value="combination">Combination</option>
                        <option value="sensitive">Sensitive</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs text-stone-600 mb-1">{{ $copy['msg_lbl'] }}</label>
                <textarea name="message" rows="4" required placeholder="{{ $copy['msg_ph'] }}" class="w-full bg-[#FAF8F5] border border-[#DFD8CC] rounded-xl p-3 text-xs text-stone-900 focus:outline-none focus:border-amber-700"></textarea>
            </div>

            <button type="submit" id="submitBtn" class="w-full bg-amber-700 hover:bg-amber-800 text-white py-3 rounded-xl text-xs font-semibold uppercase tracking-wider transition">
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
                alertBox.className = "p-3 rounded-xl text-xs bg-emerald-50 text-emerald-800 border border-emerald-200";
                alertBox.innerText = data.message;
                alertBox.classList.remove('hidden');
                form.reset();
                setTimeout(() => toggleConsultationModal(), 3000);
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
</script>

<!-- Footer Details -->
<footer class="bg-[#FAF8F5] text-stone-600 border-t border-[#E7E2D8] pt-16 pb-12">
    <div class="max-w-7xl mx-auto px-6 space-y-10">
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
                    <li><a href="{{ route('catalog') }}" class="hover:text-amber-800 transition">{{ $copy['cta_catalog'] }}</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2">{{ $copy['f_policies'] }}</h3>
                <ul class="space-y-2 text-xs font-light">
                    <li><a href="{{ route('about') }}" class="hover:text-amber-800 transition">{{ $copy['f_about'] }}</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-amber-800 transition">{{ $copy['f_contact'] }}</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <h3 class="text-stone-900 text-sm font-semibold border-b border-amber-700/30 pb-2">{{ $copy['f_about'] }}</h3>
                <p class="text-xs text-stone-600 font-light leading-relaxed">{{ $copy['f_brand_desc'] }}</p>
                <form class="flex items-center pt-1">
                    <input type="email" placeholder="{{ $copy['f_news_ph'] }}" class="bg-white text-xs text-stone-900 px-3 py-2 rounded-s-lg border border-[#DFD8CC] focus:outline-none focus:border-amber-700 w-full">
                    <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white text-xs px-4 py-2 rounded-e-lg transition">{{ $copy['f_news_btn'] }}</button>
                </form>
            </div>
        </div>

        <div class="bg-white border border-[#E7E2D8] rounded-2xl p-6 text-center space-y-3 max-w-3xl mx-auto shadow-sm">
            <p class="text-xs text-stone-700 font-light leading-relaxed">{{ $copy['cookie_p1'] }}</p>
            <p class="text-xs text-stone-500">
                {{ $copy['cookie_p2'] }} <a href="{{ route('about') }}" class="text-amber-800 underline">{{ $copy['cookie_link'] }}</a>.
            </p>
            <button type="button" onclick="this.parentElement.remove()" class="bg-stone-900 text-white hover:bg-amber-700 font-medium text-xs px-8 py-2.5 rounded-full transition">
                {{ $copy['cookie_btn'] }}
            </button>
        </div>

        <div class="text-center text-[11px] text-stone-500 pt-2">
            &copy; {{ date('Y') }} {{ $copy['copyright'] }}
        </div>
    </div>
</footer>
@endsection
