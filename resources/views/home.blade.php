@extends('layouts.app')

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
            'cats_sub' => 'تشكيلاتنا الفاخرة',
            'cats_title' => 'الأقسام الرئيسية',
            'featured_sub' => 'اخترنا لكِ',
            'featured_title' => 'المنتجات المميزة',
            'details' => 'التفاصيل',
            'consult_title' => 'استشارة طبيب مختص',
            'consult_sub' => 'مجاناً عبر البريد الإلكتروني',
            'email_col' => 'info@dleclat.com',
            'brand_desc' => 'نقدم لكِ في D’L ÉCLAT أفضل مستحضرات التجميل والعناية الفاخرة المصممة بمكونات طبيعية لتعزيز جمالك وإشراقتك اليومية.',
            'copyright' => 'D’L ÉCLAT. جميع الحقوق محفوظة.',
        ],
        'tr' => [
            'badge' => 'D’L ÉCLAT BOTANICALS',
            'hero_title_1' => 'Kalıcı Işıltının',
            'hero_title_2' => 'Sırrı',
            'hero_sub' => 'Doğal güzelliğinizle bütünleşen ve cildinize hak ettiği bakımı sunan özel formüller.',
            'cta_shop' => 'Koleksiyonu Keşfet',
            'cta_catalog' => 'Dijital Katalog',
            'cats_sub' => 'Lüks Serilerimiz',
            'cats_title' => 'Ana Kategoriler',
            'featured_sub' => 'Sizin İçin Seçtiklerimiz',
            'featured_title' => 'Öne Çıkan Ürünler',
            'details' => 'Detaylar',
            'consult_title' => 'Uzman Doktor Danışmanlığı',
            'consult_sub' => 'E-posta ile ücretsiz',
            'email_col' => 'info@dleclat.com',
            'brand_desc' => 'D’L ÉCLAT olarak günlük ışıltınızı öne çıkaran doğal içerikli lüks bakım ve kozmetik ürünleri sunuyoruz.',
            'copyright' => 'D’L ÉCLAT. Tüm hakları saklıdır.',
        ],
        'en' => [
            'badge' => 'D’L ÉCLAT BOTANICALS',
            'hero_title_1' => 'The Secret to',
            'hero_title_2' => 'Lasting Radiance',
            'hero_sub' => 'Crafted formulations designed to harmonize with your natural beauty and give your skin the care it deserves.',
            'cta_shop' => 'Explore Collection',
            'cta_catalog' => 'Digital Catalog',
            'cats_sub' => 'Luxury Curations',
            'cats_title' => 'Main Categories',
            'featured_sub' => 'Curated for You',
            'featured_title' => 'Featured Products',
            'details' => 'Details',
            'consult_title' => 'Specialist Consultation',
            'consult_sub' => 'Free via email',
            'email_col' => 'info@dleclat.com',
            'brand_desc' => 'At D’L ÉCLAT, we craft botanical luxury skincare and beauty essentials for your everyday glow.',
            'copyright' => 'D’L ÉCLAT. All rights reserved.',
        ],
    ][$locale] ?? [
        'badge' => 'D’L ÉCLAT BOTANICALS',
        'hero_title_1' => 'سر الإشراقة',
        'hero_title_2' => 'الدائمة',
        'hero_sub' => 'مستحضرات مصممة بعناية فائقة لتندمج مع جمالك الطبيعي وتمنح بشرتك العناية المستحقة.',
        'cta_shop' => 'تصفحي المجموعة',
        'cta_catalog' => 'الكتالوج الرقمي',
        'cats_sub' => 'تشكيلاتنا الفاخرة',
        'cats_title' => 'الأقسام الرئيسية',
        'featured_sub' => 'اخترنا لكِ',
        'featured_title' => 'المنتجات المميزة',
        'details' => 'التفاصيل',
        'consult_title' => 'استشارة طبيب مختص',
        'consult_sub' => 'مجاناً عبر البريد الإلكتروني',
        'email_col' => 'info@dleclat.com',
        'brand_desc' => 'نقدم لكِ في D’L ÉCLAT أفضل مستحضرات التجميل والعناية الفاخرة.',
        'copyright' => 'D’L ÉCLAT. جميع الحقوق محفوظة.',
    ];
@endphp

<!-- Full-Screen Hero Banner -->
<section class="relative w-full h-screen flex items-center justify-center overflow-hidden bg-stone-950">
    <style>
        @keyframes float-subtle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-subtle { animation: float-subtle 5s ease-in-out infinite; }
    </style>

    <!-- Full-Viewport Background Video (غيّر HERO_VIDEO_URL أو ضع ملفك في public/videos/hero-new.mp4) -->
    <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover opacity-55">
        <source src="{{ config('branding.hero_video_url', asset('videos/hero-new.mp4')) }}" type="video/mp4">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-woman-applying-creams-to-her-face-41553-large.mp4" type="video/mp4">
    </video>

    <div class="absolute inset-0 bg-gradient-to-t from-stone-950 via-stone-950/25 to-stone-950/80"></div>

    <div class="relative z-10 text-center text-white px-6 space-y-8 max-w-3xl pt-16">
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
                    <p class="text-xs text-stone-400 font-light leading-relaxed">{{ $category->description ?? $copy['hero_sub'] }}</p>
                </div>
                <div class="pt-4 border-t border-stone-800/40">
                    <a href="{{ route('shop.index', ['category' => $category->id]) }}" class="inline-block text-amber-400 font-medium hover:underline text-xs tracking-wider">
                        {{ $copy['cta_shop'] }} &rarr;
                    </a>
                </div>
            </div>
        @empty
            <p class="text-center text-stone-500 col-span-4">—</p>
        @endforelse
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
                <p class="text-center text-stone-500 col-span-4">—</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Floating Doctor Consultation Widget -->
<div class="fixed bottom-6 right-6 z-50">
    <button type="button" onclick="toggleConsultationModal()" class="group flex items-center gap-3 bg-stone-900/90 hover:bg-amber-600 border border-amber-500/40 text-white p-3 sm:px-5 sm:py-3.5 rounded-full shadow-2xl backdrop-blur-xl transition-all duration-300 hover:scale-105">
        <span class="text-xl">🩺</span>
        <div class="text-start hidden sm:block">
            <p class="text-xs font-semibold text-amber-300 group-hover:text-white transition">{{ $copy['consult_title'] }}</p>
            <p class="text-[10px] text-stone-300 group-hover:text-stone-100 font-light">{{ $copy['consult_sub'] }}</p>
        </div>
    </button>
</div>

<!-- Consultation Modal -->
<div id="consultationModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
    <div class="bg-stone-950 border border-stone-800 rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl relative">
        <div class="bg-stone-900 p-6 border-b border-stone-800 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-white">{{ $copy['consult_title'] }}</h3>
            <button type="button" onclick="toggleConsultationModal()" class="text-stone-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form id="consultationForm" onsubmit="submitConsultation(event)" class="p-6 space-y-4">
            @csrf
            <div id="responseAlert" class="hidden p-3 rounded-xl text-xs"></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="name" required placeholder="Name" class="w-full bg-stone-900 border border-stone-800 rounded-xl px-3 py-2.5 text-xs text-white">
                <input type="email" name="email" required placeholder="Email" class="w-full bg-stone-900 border border-stone-800 rounded-xl px-3 py-2.5 text-xs text-white">
            </div>
            <textarea name="message" rows="4" required class="w-full bg-stone-900 border border-stone-800 rounded-xl p-3 text-xs text-white"></textarea>
            <button type="submit" id="submitBtn" class="w-full bg-amber-600 hover:bg-amber-500 text-white py-3 rounded-xl text-xs font-semibold uppercase tracking-wider transition">Send</button>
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
            alertBox.innerText = "Error";
            alertBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
        }
    }
</script>

<!-- Footer -->
<footer class="bg-stone-950 text-stone-400 border-t border-stone-800/80 pt-16 pb-10">
    <div class="max-w-7xl mx-auto px-6 space-y-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-10 border-b border-stone-900 text-xs">
            <div class="space-y-3">
                <h3 class="text-white text-sm font-semibold">D’L ÉCLAT</h3>
                <p class="text-stone-400 leading-relaxed">{{ $copy['brand_desc'] }}</p>
            </div>
            <div class="space-y-2">
                <a href="mailto:{{ $copy['email_col'] }}" class="block hover:text-amber-400 transition">{{ $copy['email_col'] }}</a>
                <span class="block text-stone-500" dir="ltr">+90 (555) 000-0000</span>
            </div>
            <form class="flex items-center">
                <input type="email" placeholder="Email..." class="bg-stone-900 text-xs text-white px-3 py-2 rounded-s-lg border border-stone-800 w-full">
                <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white text-xs px-4 py-2 rounded-e-lg transition">OK</button>
            </form>
        </div>
        <div class="text-center text-[11px] text-stone-600">
            &copy; {{ date('Y') }} {{ $copy['copyright'] }}
        </div>
    </div>
</footer>
@endsection
