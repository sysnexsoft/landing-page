<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Fresh Organic Mangoes Delivered Across Bangladesh – Farm fresh, chemical-free, naturally sweet mangoes directly from our orchard. Order online with Cash on Delivery.">
    <meta name="keywords" content="organic mango Bangladesh, fresh mango buy online, Himsagar mango, Langra mango, Fazli mango, Amrapali mango, COD mango delivery">
    <title>আম বাগান | Premium Organic Mangoes — Bangladesh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/landing-page-3/assets/css/spectrum.min.css') }}">
    <link rel="stylesheet" href="{{asset('landing-page/landing-page-3/bootstrap.min.css')}}">
    @if (isset($enableEdit))
        <link rel="stylesheet" href="{{asset('landing-page/landing-page-3/editor.css')}}">
    @else
        <style>
            .section-off-on-buttons span,
            .card_list_append_button,
            .card_list_delete_button{
                display: none;
            }
            .lp_image_editable{
                cursor:pointer;
                overflow:hidden;
            }

            .lp_image_editable img{
                transition:0.4s;
            }

            .lp_image_editable:hover img{
                transform:scale(1.05);
            }
        </style>
    @endif
    <style>
        :root {
            --amber: #F59E0B;
            --golden: #D97706;
            --deep-amber: #92400E;
            --mango-yellow: #FDE68A;
            --mango-orange: #FB923C;
            --leaf-green: #16A34A;
            --leaf-light: #BBF7D0;
            --cream: #FFFBEB;
            --white: #FFFFFF;
            --charcoal: #1C1917;
            --warm-gray: #78716C;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
        }

        /* ── TYPOGRAPHY ── */
        .font-display { font-family: 'Playfair Display', serif; }
        .font-editorial { font-family: 'Cormorant Garamond', serif; }

        /* ── ANIMATIONS ── */
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-18px) rotate(2deg); }
        }
        @keyframes blob {
            0%, 100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            50% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(2); opacity: 0; }
        }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        @keyframes spin-slow { to { transform: rotate(360deg); } }

        .float { animation: float 5s ease-in-out infinite; }
        .blob { animation: blob 8s ease-in-out infinite; }
        .fade-up { animation: fadeUp 0.8s ease forwards; }
        .spin-slow { animation: spin-slow 20s linear infinite; }

        /* ── SCROLL REVEAL ── */
        .reveal { opacity: 0; transform: translateY(50px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-left { opacity: 0; transform: translateX(-50px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-left.visible { opacity: 1; transform: translateX(0); }
        .reveal-right { opacity: 0; transform: translateX(50px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-right.visible { opacity: 1; transform: translateX(0); }

        /* ── GLASS ── */
        .glass {
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.4);
        }
        .glass-dark {
            background: rgba(28,25,23,0.55);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.12);
        }

        /* ── BUTTONS ── */
        .btn-primary {
            background: linear-gradient(135deg, #D97706, #F59E0B, #FB923C);
            background-size: 200%;
            color: white;
            font-weight: 600;
            letter-spacing: 0.02em;
            border-radius: 100px;
            padding: 14px 36px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(217,119,6,0.4);
        }
        .btn-primary:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 16px 48px rgba(217,119,6,0.55);
        }
        .btn-whatsapp {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            font-weight: 600;
            border-radius: 100px;
            padding: 14px 36px;
            transition: all 0.4s ease;
            box-shadow: 0 8px 32px rgba(37,211,102,0.35);
        }
        .btn-whatsapp:hover { transform: translateY(-2px); box-shadow: 0 16px 48px rgba(37,211,102,0.5); }

        /* ── HERO ── */
        .hero-bg {
            background: radial-gradient(ellipse at 70% 50%, #FDE68A 0%, #FCD34D 30%, #F59E0B 60%, #D97706 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-blob-1 {
            position: absolute; width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(251,146,60,0.4) 0%, transparent 70%);
            top: -100px; right: -100px;
            animation: blob 10s ease-in-out infinite;
        }
        .hero-blob-2 {
            position: absolute; width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(22,163,74,0.2) 0%, transparent 70%);
            bottom: -50px; left: -50px;
            animation: blob 12s ease-in-out infinite reverse;
        }

        /* ── MARQUEE ── */
        .marquee-track { animation: marquee 20s linear infinite; white-space: nowrap; }

        /* ── VARIETY CARDS ── */
        .variety-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            position: relative;
        }
        .variety-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 24px 64px rgba(217,119,6,0.2);
        }
        .variety-card .badge {
            position: absolute; top: 16px; right: 16px;
            background: linear-gradient(135deg, #D97706, #F59E0B);
            color: white; font-size: 11px; font-weight: 700;
            padding: 4px 12px; border-radius: 100px; letter-spacing: 0.05em;
        }
        .sweetness-bar {
            height: 6px; border-radius: 100px;
            background: linear-gradient(90deg, #FCD34D, #F59E0B, #D97706);
            transition: width 1s ease;
        }

        /* ── REVIEWS ── */
        .review-card {
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
        }
        .review-card:hover { transform: translateY(-6px); box-shadow: 0 16px 48px rgba(0,0,0,0.1); }

        /* ── GALLERY ── */
        .gallery-item {
            overflow: hidden; border-radius: 20px;
            transition: all 0.4s ease;
        }
        .gallery-item:hover img { transform: scale(1.08); }
        .gallery-item img { transition: transform 0.6s cubic-bezier(0.16,1,0.3,1); width: 100%; height: 100%; object-fit: cover; }
        /* ── FAQ ── */
        .faq-item { border-radius: 16px; overflow: hidden; margin-bottom: 12px; }
        .faq-question {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 24px; cursor: pointer; background: white;
            transition: all 0.3s ease; font-weight: 500;
        }
        .faq-question:hover { background: #FFFBEB; }
        .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.4s ease, padding 0.3s ease; background: #FFFBEB; }
        .faq-answer.open { max-height: 200px; padding: 0 24px 20px; }
        .faq-icon { transition: transform 0.3s ease; font-size: 20px; flex-shrink: 0; }
        .faq-item.open .faq-icon { transform: rotate(45deg); }

        /* ── FLOATING BUTTONS ── */
        .float-whatsapp {
            position: fixed; bottom: 24px; right: 24px; z-index: 999;
            width: 60px; height: 60px; border-radius: 50%;
            background: linear-gradient(135deg, #25D366, #128C7E);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 32px rgba(37,211,102,0.5);
            transition: all 0.3s ease; cursor: pointer;
        }
        .float-whatsapp:hover { transform: scale(1.1); }
        .float-whatsapp::before {
            content: ''; position: absolute; width: 60px; height: 60px;
            border-radius: 50%; background: rgba(37,211,102,0.4);
            animation: pulse-ring 2s ease-out infinite;
        }

        /* ── OFFER BANNER ── */
        .offer-banner {
            background: linear-gradient(135deg, #16A34A, #15803D, #14532D);
            position: relative; overflow: hidden;
        }
        .offer-banner::before {
            content: ''; position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* ── SHIMMER TEXT ── */
        .shimmer-text {
            background: linear-gradient(90deg, #D97706, #F59E0B, #FCD34D, #F59E0B, #D97706);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 3s linear infinite;
        }

        /* ── NAV ── */
        .nav-blur {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: rgba(255,251,235,0.85);
            border-bottom: 1px solid rgba(245,158,11,0.15);
        }

        /* ── SECTION DIVIDER ── */
        .wave-divider { display: block; width: 100%; }

        /* Stars */
        .stars { color: #F59E0B; letter-spacing: 2px; }

        /* Trust badges */
        .trust-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.35);
            padding: 8px 18px; border-radius: 100px;
            font-size: 13px; font-weight: 600; color: var(--charcoal);
        }

        /* WhyUs icon wrap */
        .why-icon {
            width: 64px; height: 64px; border-radius: 20px;
            background: linear-gradient(135deg, #FDE68A, #FCD34D);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(245,158,11,0.25);
            transition: transform 0.3s ease;
        }
        .why-card:hover .why-icon { transform: scale(1.1) rotate(5deg); }

        /* Section label */
        .section-label {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 12px; font-weight: 700; letter-spacing: 0.12em;
            text-transform: uppercase; color: #D97706;
            padding: 6px 16px; border-radius: 100px;
            background: rgba(217,119,6,0.1); margin-bottom: 16px;
        }

        /* Highlight section bg */
        .highlights-bg {
            background: linear-gradient(160deg, #1C1917 0%, #292524 50%, #1C1917 100%);
        }

        @media (max-width: 640px) {
            .hero-title { font-size: 2.4rem !important; }
            .hero-sub { font-size: 1rem !important; }
        }
    </style>

</head>
<body>

@php
    $content = json_decode($landingPage->content ?? '[]', true);
    $style = json_decode($landingPage->style ?? '[]', true);
    $section_status = $content['section_status'] ?? [
        'hero_section' => 'section_on',
        'product_highlight_section' => 'section_on',
        'varieties_section' => 'section_on',
        'offer_banner_section' => 'section_on',
        'gallery_section' => 'section_on',
        'customer_review_section' => 'section_on',
        'place_order_section' => 'section_on',
    ];
@endphp
<!-- ══════════════════════════════════════════════
     NAV
════════════════════════════════════════════════ -->
<nav class="nav-blur fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-20">

        {{-- LOGO --}}
        <a href="" class="flex items-center shrink-0">

            @if($web_settings->get_logo->file_url)

                <img
                    src="{{ asset($web_settings->get_logo->file_url) }}"
                    alt="Logo"
                    class="object-contain" style="height: 75px"
                >

            @else

                <div class="flex items-center gap-2">

                    <span class="text-3xl">🥭</span>

                    <div>
                        <div class="font-display text-lg font-bold text-amber-700 leading-tight">
                            আম বাগান
                        </div>

                        <div class="text-[10px] font-semibold tracking-widest text-amber-500 uppercase">
                            Premium Organics
                        </div>
                    </div>

                </div>

            @endif

        </a>

        {{-- MENU --}}
        <div class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-600">
            <a href="#varieties" class="hover:text-amber-600 transition-colors">
                Varieties
            </a>

            <a href="#reviews" class="hover:text-amber-600 transition-colors">
                Reviews
            </a>

            <a href="#order" class="hover:text-amber-600 transition-colors">
                Order
            </a>
        </div>

        {{-- BUTTON --}}
        <a href="#order"
           class="btn-primary text-xs sm:text-sm px-3 py-2 md:inline-block whitespace-nowrap shrink-0">
            Order Now
        </a>

    </div>
</nav>

<!-- ══════════════════════════════════════════════
     HERO
════════════════════════════════════════════════ -->
<section class="hero-bg hero_section min-h-screen flex items-center pt-16 relative {{empty($enableEdit) && $section_status['hero_section'] !== 'section_on' ? 'd-none' : ''}}" id="home">
    <div class="section-off-on-buttons">
        <input type="checkbox" name="hero_section" class="section_switch" hidden="hidden" data-section="hero_section"
               id="section_one_switch" {{ $section_status['hero_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="section_one_switch"></label><span>1</span>
    </div>
    <div class="hero-blob-1"></div>
    <div class="hero-blob-2"></div>

    <!-- Decorative circles -->
    <div class="absolute top-20 left-10 w-3 h-3 rounded-full bg-white opacity-50 float" style="animation-delay:0s"></div>
    <div class="absolute top-40 right-20 w-5 h-5 rounded-full bg-amber-800 opacity-20 float" style="animation-delay:1s"></div>
    <div class="absolute bottom-40 left-20 w-4 h-4 rounded-full bg-green-600 opacity-30 float" style="animation-delay:2s"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 grid lg:grid-cols-2 gap-12 items-center w-full">
        <!-- Left -->
        <div class="order-2 order-lg-1">
            <div class="lp_text_editable section-label fade-up text-white hero_section_text_one" style="animation-delay:0.1s" data-key="hero_badge">
                {!! $content['hero_badge'] ?? '🌿 100% Organic — Chemical Free' !!}
            </div>
            <h1 data-key="hero_title" class="font-display hero_section_text_two lp_text_editable hero-title text-5xl lg:text-6xl xl:text-7xl font-black text-stone-900 leading-[1.05] mb-6 fade-up" style="animation-delay:0.2s">
                {!! $content['hero_title'] ?? '
        Fresh Organic<br>
        <span class="text-amber-700 font-black italic">Mangoes</span><br>
        <span style="font-size:0.8em">Delivered Across</span><br>
        <span class="text-green-700" style="font-size:0.8em">Bangladesh</span>
    ' !!}
            </h1>
            <p class="hero-sub lp_text_editable text-stone-700 text-lg leading-relaxed mb-8 max-w-lg fade-up" data-key="hero_subtitle"  style="animation-delay:0.3s">
                {{ $content['hero_subtitle'] ?? 'Farm fresh, chemical-free, naturally sweet mangoes directly from our orchard in Rajshahi. Taste the difference — delivered to your doorstep.' }}
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-wrap gap-4 mb-10 fade-up" style="animation-delay:0.4s">
                <a href="#order" class="btn-primary text-base flex items-center gap-2">
                    <span>🛒</span> Order Now
                </a>
                <a href="https://wa.me/8801XXXXXXXXX?text=I%20want%20to%20order%20mangoes" target="_blank" class="btn-whatsapp text-base flex items-center gap-2">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp Order
                </a>
            </div>

            <!-- Trust Badges -->
            <div class="flex flex-wrap gap-3 fade-up" style="animation-delay:0.5s">
                <span class="trust-badge lp_text_editable" data-key="hero_trust_badge_one">{{ $content['hero_trust_badge_one'] ?? '✅ 100% Organic' }}</span>
                <span class="trust-badge lp_text_editable" data-key="hero_trust_badge_two">{{ $content['hero_trust_badge_two'] ?? '🚚 Cash On Delivery' }}</span>
                <span class="trust-badge lp_text_editable" data-key="hero_trust_badge_three">{{ $content['hero_trust_badge_three'] ?? '🌍 Nationwide Delivery' }}</span>
            </div>
        </div>

        <!-- Right — Hero Image -->
        <div class="order-1 order-lg-2 flex justify-center items-center relative">
            {{--<!-- Decorative ring -->
            <div class="absolute w-80 h-80 lg:w-[420px] lg:h-[420px] rounded-full border-4 border-white border-opacity-30 spin-slow"></div>
            <div class="absolute w-64 h-64 lg:w-[340px] lg:h-[340px] rounded-full" style="background: radial-gradient(circle, rgba(255,255,255,0.35) 0%, transparent 70%); filter: blur(20px);"></div>--}}

            <!-- Mango Illustration -->
            <div class="relative z-10 float lp_image_editable" data-image="hero_image"
                 data-title="hero_title">
                <img class="img-fluid" src="{{asset('landing-page/landing-page-3/mango_hero.png')}}" alt="">
            </div>

           {{-- <!-- Small floating badges -->
            <div class="absolute top-5 left-4 glass rounded-2xl p-3 shadow-lg fade-up" style="animation-delay:0.6s">
                <div class="text-xs font-semibold text-stone-700 lp_text_editable" data-key="hero_review_badge_one">{{ $content['hero_review_badge_one'] ?? '⭐ 4.9/5 Rating' }}</div>
                <div class="text-[10px] text-stone-500 lp_text_editable" data-key="hero_review_badge_two">{{ $content['hero_review_badge_two'] ?? '12,000+ Happy Orders' }}</div>
            </div>
            <div class="absolute bottom-5 right-0 glass rounded-2xl p-3 shadow-lg fade-up" style="animation-delay:0.7s">
                <div class="text-xs font-semibold text-stone-700 lp_text_editable" data-key="hero_delivery_badge_one">{{ $content['hero_delivery_badge_one'] ?? '🚚 Free Delivery' }}</div>
                <div class="text-[10px] text-stone-500 lp_text_editable" data-key="hero_delivery_badge_two">{{ $content['hero_delivery_badge_two'] ?? 'On orders above 10kg' }}</div>
            </div>
            <div class="absolute bottom-16 left-2 glass rounded-2xl p-3 shadow-lg fade-up" style="animation-delay:0.8s">
                <div class="text-xs font-semibold text-green-700 lp_text_editable">🌿 No Chemicals</div>
                <div class="text-[10px] text-stone-500 lp_text_editable">Pure farm organic</div>
            </div>--}}
        </div>
    </div>

    <!-- Bottom Wave -->
    <svg class="wave-divider absolute bottom-0 left-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 60" preserveAspectRatio="none">
        <path fill="#FFFBEB" d="M0,30 C480,60 960,0 1440,30 L1440,60 L0,60 Z"/>
    </svg>
</section>

<!-- ══════════════════════════════════════════════
     PRODUCT HIGHLIGHTS
════════════════════════════════════════════════ -->
<section class="highlights-bg py-20 relative overflow-hidden" {{empty($enableEdit) && $section_status['product_highlight_section'] !== 'section_on' ? 'd-none' : ''}}>
    <div class="section-off-on-buttons">
        <input type="checkbox" name="product_highlight_section" class="section_switch" hidden="hidden" data-section="product_highlight_section"
               id="product_highlight_section_switch" {{ $section_status['product_highlight_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="product_highlight_section_switch"></label><span>1</span>
    </div>
    <div class="absolute inset-0 opacity-5" style="background-image: url(\"data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-rule='evenodd'%3E%3Cpath d='M0 0h40v40H0V0zm40 40h40v40H40V40zm0-40h2l-2 2V0zm0 4l4-4h2l-6 6V4zm0 4l8-8h2L40 10V8zm0 4L52 0h2L40 14v-2zm0 4L56 0h2L40 18v-2zm0 4L60 0h2L40 22v-2zm0 4L64 0h2L40 26v-2zm0 4L68 0h2L40 30v-2zm0 4L72 0h2L40 34v-2zm0 4L76 0h2L40 38v-2zm0 4L80 0v2L42 40h-2zm4 0L80 4v2L46 40h-2zm4 0L80 8v2L50 40h-2zm4 0L80 12v2L54 40h-2zm4 0L80 16v2L58 40h-2zm4 0L80 20v2L62 40h-2zm4 0L80 24v2L66 40h-2zm4 0L80 28v2L70 40h-2zm4 0L80 32v2L74 40h-2zm4 0L80 36v2L78 40h-2zm4 0L80 40v0z'/%3E%3C/g%3E%3C/svg%3E\")"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center mb-14 reveal">
            <div class="section-label mx-auto lp_text_editable" data-key="highlight_section_badge" style="background: rgba(251,191,36,0.15); color: #FCD34D;">
                {{ $content['highlight_section_badge'] ?? '✨ Product Highlights' }}
            </div>
            <h2 class="font-display text-4xl lp_text_editable lg:text-5xl font-bold text-white mt-4 mb-4" data-key="highlight_section_title">
                {!! $content['highlight_section_title'] ?? 'Why Our Mangoes Are <span class="shimmer-text">Different</span>' !!}
            </h2>
            <p class="text-stone-400 text-lg max-w-2xl mx-auto lp_text_editable" data-key="highlight_section_subtitle">{{ $content['highlight_section_subtitle'] ?? 'Every mango carries the soul of our orchard.' }}</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            <!-- Cards -->
            <div class="glass-dark rounded-2xl p-6 text-center reveal" style="transition-delay:0.05s">
                <div class="text-4xl mb-4">🌱</div>
                <h3 class="font-semibold text-white mb-2 lp_text_editable" data-key="highlight_card_1_title">{{ $content['highlight_card_1_title'] ?? 'Fresh from Garden' }}</h3>
                <p class="text-stone-400 text-sm lp_text_editable" data-key="highlight_card_1_subtitle">{{ $content['highlight_card_1_subtitle'] ?? 'Harvested morning, shipped same day' }}</p>
            </div>
            <div class="glass-dark rounded-2xl p-6 text-center reveal" style="transition-delay:0.1s">
                <div class="text-4xl mb-4">🌞</div>
                <h3 class="font-semibold text-white mb-2 lp_text_editable" data-key="highlight_card_2_title">{{ $content['highlight_card_2_title'] ?? 'Naturally Ripened' }}</h3>
                <p class="text-stone-400 text-sm lp_text_editable" data-key="highlight_card_2_subtitle">{{ $content['highlight_card_2_subtitle'] ?? 'No carbide, purely sun-ripened sweetness' }}</p>
            </div>
            <div class="glass-dark rounded-2xl p-6 text-center reveal" style="transition-delay:0.15s">
                <div class="text-4xl mb-4">🏆</div>
                <h3 class="font-semibold text-white mb-2 lp_text_editable" data-key="highlight_card_3_title">{{ $content['highlight_card_3_title'] ?? 'Export Quality' }}</h3>
                <p class="text-stone-400 text-sm lp_text_editable" data-key="highlight_card_3_subtitle">{{ $content['highlight_card_3_subtitle'] ?? 'Grade-A, meeting international standards' }}</p>
            </div>
            <div class="glass-dark rounded-2xl p-6 text-center reveal" style="transition-delay:0.2s">
                <div class="text-4xl mb-4">🤲</div>
                <h3 class="font-semibold text-white mb-2 lp_text_editable" data-key="highlight_card_4_title">{{ $content['highlight_card_4_title'] ?? 'Handpicked' }}</h3>
                <p class="text-stone-400 text-sm lp_text_editable" data-key="highlight_card_4_subtitle">{{ $content['highlight_card_4_subtitle'] ?? 'Carefully selected, bruise-free guarantee' }}</p>
            </div>
            <div class="glass-dark rounded-2xl p-6 text-center reveal col-span-2 md:col-span-1" style="transition-delay:0.25s">
                <div class="text-4xl mb-4">⚡</div>
                <h3 class="font-semibold text-white mb-2 lp_text_editable" data-key="highlight_card_5_title">{{ $content['highlight_card_5_title'] ?? 'Same Day Dispatch' }}</h3>
                <p class="text-stone-400 text-sm lp_text_editable" data-key="highlight_card_5_subtitle">{{ $content['highlight_card_5_subtitle'] ?? 'Order before 12pm, ships within hours' }}</p>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     MANGO VARIETIES
════════════════════════════════════════════════ -->
<section class="py-24 bg-amber-50" id="varieties" {{empty($enableEdit) && $section_status['varieties_section'] !== 'section_on' ? 'd-none' : ''}}>
    <div class="section-off-on-buttons">
        <input type="checkbox" name="varieties_section" class="section_switch" hidden="hidden" data-section="varieties_section"
               id="varieties_section_switch" {{ $section_status['varieties_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="varieties_section_switch"></label><span>1</span>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <div class="section-label mx-auto lp_text_editable" data-key="variety_section_badge">{{ $content['variety_section_badge'] ?? '🥭 Our Varieties' }}</div>
            <h2 class="font-display text-4xl lg:text-5xl font-bold text-stone-900 mt-4 mb-4 lp_text_editable" data-key="variety_section_title">
                {!! $content['variety_section_title'] ?? 'Premium Mango <span class="text-amber-600 italic">Selection</span>' !!}
            </h2>
            <p class="text-stone-600 text-lg max-w-2xl mx-auto lp_text_editable" data-key="variety_section_subtitle">
                {{ $content['variety_section_subtitle'] ?? 'From the legendary Himsagar to the rich Fazli — each variety tells a story of Bangladeshi heritage.' }}
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($products as $key => $product)
                @php
                    $price = $product->sale_price > 0 ? $product->sale_price : $product->price;
                @endphp
            <!-- Himsagar -->
                    <div class="variety-card reveal flex flex-col h-full">

                        @if($product->is_combo == 1)
                            <span class="badge">COMBO</span>
                        @endif

                        @if($product->is_package == 1)
                            <span class="badge">PACKAGE</span>
                        @endif

                        {{-- IMAGE --}}
                        <div class="bg-gradient-to-br flex justify-center items-center">
                            <img src="{{ asset($product->get_thumb->file_url ?? '') }}" alt="">
                        </div>

                        {{-- CONTENT --}}
                        <div class="p-3 flex flex-col flex-1">

                            <div>
                                <h3 class="font-display text-xl font-bold text-stone-900 mb-2">
                                    {{ $product->name }}
                                </h3>
                                <span class="text-stone-500 text-sm">{!! $product->description !!}</span>
                                {{-- PACKAGE --}}
                                @if($product->is_package == 1 && $product->productPackages->count() > 0)
                                    <div class="space-y-2 my-2">
                                        @foreach($product->productPackages as $package)
                                            @php
                                                $packagePrice = $package->sale_price > 0
                                                    ? $package->sale_price
                                                    : $package->price;
                                            @endphp
                                            <label class="flex items-center justify-between border border-amber-100 rounded-xl px-3 py-2 cursor-pointer hover:bg-amber-50 transition">
                                                <div class="flex items-center gap-2">
                                                    <div>
                                                        <div class="text-sm font-bold text-stone-800">
                                                            {{ $package->name }}
                                                        </div>

                                                        <div class="text-[11px] text-stone-500">
                                                            {{ $package->out_qty }} {{$product->unit_name}} Pack
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="text-right">

                                                    <div class="text-sm font-black text-amber-600">
                                                        ৳{{ number_format($packagePrice) }}
                                                    </div>

                                                    @if($package->sale_price > 0)
                                                        <div class="text-[10px] text-stone-400 line-through">
                                                            ৳{{ number_format($package->price) }}
                                                        </div>
                                                    @endif

                                                </div>

                                            </label>

                                        @endforeach

                                    </div>
                                @else
                                    {{-- NORMAL PRICE --}}
                                    <div class="flex items-center justify-between mb-4 mt-3">

                                        <div>
                                            <div class="text-2xl font-black text-amber-600">
                                                ৳{{ number_format($price) }}
                                                @if($product->is_combo != 1)
                                                <span class="text-sm font-medium text-stone-400">/ {{$product->unit_name}}</span>
                                                @endif
                                            </div>

                                            @if($product->sale_price > 0)
                                                <div class="text-xs text-stone-400 line-through">
                                                    ৳{{ number_format($product->price) }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="text-xs font-semibold text-green-600 bg-green-50 px-3 py-1 rounded-full">
                                            🌿 Fresh
                                        </div>

                                    </div>

                                @endif
                            </div>

                            {{-- BUTTON ALWAYS BOTTOM --}}
                            <div class="mt-auto pt-3">
                                <a href="#order" class="btn-primary block text-center text-sm">
                                    Order Now
                                </a>
                            </div>

                        </div>

                    </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     OFFER BANNER
════════════════════════════════════════════════ -->
<section class="offer-banner relative py-16 {{empty($enableEdit) && $section_status['offer_banner_section'] !== 'section_on' ? 'd-none' : ''}}">
    <div class="section-off-on-buttons">
        <input type="checkbox" name="offer_banner_section" class="section_switch" hidden="hidden" data-section="offer_banner_section"
               id="offer_banner_section_switch" {{ $section_status['offer_banner_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="offer_banner_section_switch"></label><span>1</span>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-8 reveal">
            <div>
                <div class="text-green-300 text-sm font-bold tracking-widest uppercase mb-2 lp_text_editable" data-key="offer_badge">{{ $content['offer_badge'] ?? '⏳ Limited Time Offer' }}</div>
                <h2 class="font-display text-4xl lg:text-5xl font-black text-white mb-3  lp_text_editable" data-key="offer_title">
                    {!! $content['offer_title'] ?? 'Order 10KG & Get <br><span class="text-yellow-300">FREE Delivery!</span>' !!}
                </h2>
                <p class="text-green-200 text-lg  lp_text_editable" data-key="offer_subtitle">{{ $content['offer_subtitle'] ?? 'Plus a FREE mango pickle jar worth ৳ 150 with every 10kg+ order.' }}</p>
                <div class="flex gap-4 mt-6">
                    <div class="text-center glass-dark rounded-2xl px-6 py-3">
                        <div class="text-3xl font-black text-yellow-300" id="countdown-h">08</div>
                        <div class="text-xs text-green-300">Hours</div>
                    </div>
                    <div class="text-center glass-dark rounded-2xl px-6 py-3">
                        <div class="text-3xl font-black text-yellow-300" id="countdown-m">45</div>
                        <div class="text-xs text-green-300">Minutes</div>
                    </div>
                    <div class="text-center glass-dark rounded-2xl px-6 py-3">
                        <div class="text-3xl font-black text-yellow-300" id="countdown-s">00</div>
                        <div class="text-xs text-green-300">Seconds</div>
                    </div>
                </div>
            </div>
            <div class="text-center lg:text-right">
                <div class="text-8xl mb-4 float">🥭</div>
                <a href="#order" class="btn-primary text-lg px-12 py-3 inline-block">Claim This Offer</a>
                <div class="text-green-300 text-xs mt-3">* Offer valid for today only</div>
            </div>
        </div>
    </div>
</section>

{{--
<!-- ══════════════════════════════════════════════
     WHY CHOOSE US
════════════════════════════════════════════════ -->
<section class="py-24 bg-white" id="why">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <div class="section-label mx-auto">💚 Why Choose Us</div>
            <h2 class="font-display text-4xl lg:text-5xl font-bold text-stone-900 mt-4 mb-4">
                The <span class="text-amber-600 italic">আম বাগান</span> Promise
            </h2>
            <p class="text-stone-600 text-lg max-w-2xl mx-auto">We don't just sell mangoes — we deliver an experience rooted in trust, quality, and care.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="why-card p-8 rounded-3xl hover:bg-amber-50 transition-colors reveal" style="transition-delay:0.05s">
                <div class="why-icon">🛡️</div>
                <h3 class="font-display text-xl font-bold text-stone-900 mb-3">Fresh Guarantee</h3>
                <p class="text-stone-600">Not happy? 100% refund or replacement. We stand behind every mango we send.</p>
            </div>
            <div class="why-card p-8 rounded-3xl hover:bg-amber-50 transition-colors reveal" style="transition-delay:0.1s">
                <div class="why-icon">📦</div>
                <h3 class="font-display text-xl font-bold text-stone-900 mb-3">Secure Packaging</h3>
                <p class="text-stone-600">Triple-layer protective packaging ensures every mango arrives bruise-free and perfect.</p>
            </div>
            <div class="why-card p-8 rounded-3xl hover:bg-amber-50 transition-colors reveal" style="transition-delay:0.15s">
                <div class="why-icon">⚡</div>
                <h3 class="font-display text-xl font-bold text-stone-900 mb-3">Fast Delivery</h3>
                <p class="text-stone-600">Dhaka within 24 hours. Other districts within 48 hours. We move as fast as you crave.</p>
            </div>
            <div class="why-card p-8 rounded-3xl hover:bg-amber-50 transition-colors reveal" style="transition-delay:0.2s">
                <div class="why-icon">🧑‍🌾</div>
                <h3 class="font-display text-xl font-bold text-stone-900 mb-3">Direct from Farmers</h3>
                <p class="text-stone-600">No middlemen. Straight from our Rajshahi orchard to your table. Fresher and fairer.</p>
            </div>
            <div class="why-card p-8 rounded-3xl hover:bg-amber-50 transition-colors reveal" style="transition-delay:0.25s">
                <div class="why-icon">🚫</div>
                <h3 class="font-display text-xl font-bold text-stone-900 mb-3">Zero Chemicals</h3>
                <p class="text-stone-600">No carbide. No preservatives. No pesticides. Just nature's sweetness, pure and safe.</p>
            </div>
            <div class="why-card p-8 rounded-3xl hover:bg-amber-50 transition-colors reveal" style="transition-delay:0.3s">
                <div class="why-icon">💳</div>
                <h3 class="font-display text-xl font-bold text-stone-900 mb-3">Easy COD Payment</h3>
                <p class="text-stone-600">Pay when it arrives. No upfront payment needed. Order with total confidence.</p>
            </div>
        </div>
    </div>
</section>
--}}

<!-- ══════════════════════════════════════════════
     GALLERY / ORCHARD
════════════════════════════════════════════════ -->
<section class="py-14 md:py-24 bg-stone-900 relative overflow-hidden {{empty($enableEdit) && $section_status['gallery_section'] !== 'section_on' ? 'd-none' : ''}}"
         id="gallery">

    <div class="section-off-on-buttons">
        <input type="checkbox"
               name="gallery_section"
               class="section_switch"
               hidden="hidden"
               data-section="gallery_section"
               id="gallery_section_switch"
            {{ $section_status['gallery_section'] == 'section_on' ? 'checked' : '' }}>

        <label class="switch" for="gallery_section_switch"></label>
        <span>1</span>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- HEADER --}}
        <div class="text-center mb-10 md:mb-16 reveal">

            <div class="section-label"
                 style="background: rgba(251,191,36,0.15); color: #FCD34D; display: inline-flex;">

                <span>📸</span>
                Mango Gallery

            </div>

            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white mt-4 mb-3 md:mb-4 lp_text_editable"
                data-key="gallery_title">

                {!! $content['gallery_title'] ?? 'From Our <span class="shimmer-text">Garden</span> to Your Home' !!}

            </h2>

            <p class="text-stone-400 text-sm sm:text-base lg:text-lg max-w-2xl mx-auto leading-7 lp_text_editable"
               data-key="gallery_subtitle">

                {{ $content['gallery_subtitle'] ?? 'A glimpse into the lush orchards of Rajshahi where your mangoes grow with love.' }}

            </p>

        </div>

        {{-- GALLERY GRID --}}
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4">

            @for($i = 1; $i <= 6; $i++)

                <div class="gallery-item h-40 sm:h-52 md:h-72 rounded-2xl overflow-hidden reveal lp_image_editable cursor-pointer"
                     data-image="gallery_image_{{$i}}"
                     data-title="gallery_title_{{$i}}"
                     style="transition-delay:0.{{ $i * 5 }}s; cursor:pointer;">

                    <div class="w-full h-full relative flex items-center justify-center bg-gradient-to-br from-amber-900 to-orange-800">

                        {{-- IMAGE --}}
                        <img class="w-full h-full object-cover gallery_preview hover:scale-105 transition duration-500" onclick="{{ isset($enableEdit) ? '' : 'initGallery(this)' }}"
                             src="{{ asset($content['gallery_image_'.$i] ?? 'landing-page/landing-page-3/download (37).webp') }}"
                             alt="">

                        {{-- TITLE --}}
                        <div class="absolute bottom-2 left-2 right-2">
                            <div class="bg-black/40 backdrop-blur-sm rounded-xl px-3 py-2">
                                <div class="text-white text-xs sm:text-sm font-semibold text-center gallery_title_text">
                                    {{ $content['gallery_title_'.$i] ?? 'Fresh Harvest' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>

</section>
<!-- ══════════════════════════════════════════════
     REVIEWS
════════════════════════════════════════════════ -->
<section class="py-24 bg-amber-50 {{empty($enableEdit) && $section_status['customer_review_section'] !== 'section_on' ? 'd-none' : ''}}" id="reviews">
    <div class="section-off-on-buttons">
        <input type="checkbox" name="offer_banner_section" class="section_switch" hidden="hidden" data-section="customer_review_section"
               id="offer_banner_section_switch" {{ $section_status['offer_banner_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="offer_banner_section_switch"></label><span>1</span>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <div class="section-label mx-auto">⭐ Customer Reviews</div>
            <h2 class="font-display text-4xl lg:text-5xl font-bold text-stone-900 mt-4 mb-4 ">
                <span class="lp_text_editable" data-key="review_title"> {{ $content['review_title'] ?? '12,000+ Happy' }} </span><span class="text-amber-600 italic lp_text_editable" data-key="review_subtitle"> {{ $content['review_subtitle'] ?? 'Customers' }}</span>
            </h2>
            <div class="flex justify-center items-center gap-3">
                <div class="stars text-2xl">★★★★★</div>
                <span class="font-bold text-stone-700 text-lg">4.9 / 5.0</span>
                <span class="text-stone-500 lp_text_editable" data-key="review_rating_text"> {{ $content['review_rating_text'] ?? '• Based on 3,200 reviews' }}</span>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @for($i = 1; $i <= 6; $i++)
            <div class="review-card reveal lp_image_editable" style="transition-delay:0.05s"
                 data-image="review_image_{{$i}}"
                 data-title="review_title_{{$i}}"
            >
                <div class="w-full h-full flex items-center justify-center"
                     style="background: linear-gradient(135deg, #78350f, #92400e);">
                    <img class="img-fluid w-100 h-100 object-fit-cover review_preview"
                         src="{{ asset($content['review_image_'.$i] ?? 'landing-page/landing-page-3/review1.png') }}"
                         alt="">
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     ORDER FORM — MULTI MANGO
════════════════════════════════════════════════ -->
<style>
    /* ── ORDER FORM EXTRAS ── */
    .mango-picker-card {
        border: 2px solid #E7E5E4; border-radius: 16px;
        padding: 16px; cursor: pointer; transition: all 0.25s ease;
        background: #FAFAF9; position: relative; user-select: none;
    }
    .mango-picker-card:hover { border-color: #F59E0B; background: #FFFBEB; transform: translateY(-2px); }
    .mango-picker-card.selected { border-color: #D97706; background: #FEF3C7; box-shadow: 0 0 0 4px rgba(217,119,6,0.12); }
    .mango-picker-card .check-ring {
        width: 22px; height: 22px; border-radius: 50%;
        border: 2px solid #D6D3D1; display: flex; align-items: center; justify-content: center;
        transition: all 0.2s ease; flex-shrink: 0;
    }
    .mango-picker-card.selected .check-ring {
        border-color: #D97706; background: #D97706;
    }
    .mango-picker-card.selected .check-ring::after {
        content: '✓'; color: white; font-size: 12px; font-weight: 700; line-height: 1;
    }
    .qty-stepper {
        display: flex; align-items: center; gap: 0; border: 2px solid #E7E5E4;
        border-radius: 10px; overflow: hidden; transition: border-color 0.2s;
    }
    .qty-stepper:focus-within { border-color: #F59E0B; }
    .qty-btn {
        width: 36px; height: 36px; background: #F5F5F4; border: none;
        font-size: 18px; font-weight: 600; cursor: pointer; color: #44403C;
        transition: background 0.15s; display: flex; align-items: center; justify-content: center; line-height: 1;
    }
    .qty-btn:hover { background: #FDE68A; color: #92400E; }
    .qty-val {
        width: 48px; height: 36px; text-align: center; border: none;
        font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 700;
        background: white; color: #1C1917; outline: none;
        -moz-appearance: textfield;
    }
    .qty-val::-webkit-outer-spin-button,
    .qty-val::-webkit-inner-spin-button { -webkit-appearance: none; }

    /* Order Summary */
    .order-summary-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 0; border-bottom: 1px dashed #E7E5E4; font-size: 14px;
    }
    .order-summary-row:last-child { border-bottom: none; }

    /* Item row animation */
    @keyframes rowIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
    .row-anim { animation: rowIn 0.25s ease forwards; }

    /* Shake */
    @keyframes shake {
        0%,100%{transform:translateX(0)} 20%{transform:translateX(-6px)} 40%{transform:translateX(6px)} 60%{transform:translateX(-4px)} 80%{transform:translateX(4px)}
    }
    .shake { animation: shake 0.4s ease; }
</style>

{{-- ORDER SECTION START --}}
@php
    $theme = [
        'primary' => 'amber',
        'primary_light' => 'amber',
        'emoji' => '🥭',
        'product_title' => 'Select Mangoes',
        'customer_title' => 'Customer Information',
        'summary_title' => 'Order Summary',
        'heading' => 'Place Your',
        'highlight' => 'Mango Order',
        'type' => 'mango',
        'mainUnit' => 'KG',
        'subheading' => 'Select your favorite mangoes and order instantly.',
    ];
@endphp

@include('landing-pages.checkout-form.checkoutform', [
    'theme' => $theme
])
{{-- ORDER SECTION END--}}

<!-- ══════════════════════════════════════════════
     FOOTER
════════════════════════════════════════════════ -->
<footer class="highlights-bg text-white pt-16 pb-24 md:pb-16 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-12 mb-12">

            <!-- Brand -->
            <div>
                <div class="flex items-center gap-2 mb-6">
                    @if($web_settings->get_logo->file_url)
                        <img class="object-contain" style="height: 100px"
                             src="{{ asset($web_settings->get_logo->file_url) }}" alt="">
                    @else
                        <span class="text-4xl">🥭</span>
                        <div>
                            <div class="font-display text-xl font-bold text-amber-400">আম বাগান</div>
                            <div class="text-[10px] font-semibold tracking-widest text-amber-600 uppercase">Premium Organics</div>
                        </div>
                    @endif
                </div>
                <p class="text-stone-400 text-sm leading-relaxed mb-6 lp_text_editable" data-key="footer_description">
                    {!! $content['footer_description'] ?? 'Farm fresh, chemical-free mangoes from Rajshahi — delivered with love across Bangladesh since 2018.' !!}
                </p>
                <div class="flex gap-3">
                    <a href="{{$web_settings->website_facebook}}" class="w-10 h-10 rounded-full bg-stone-800 flex items-center justify-center hover:bg-blue-600 transition-colors text-sm font-bold">
                        <svg fill="#ffffff" height="20px" width="20px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="-337 273 123.5 256" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M-260.9,327.8c0-10.3,9.2-14,19.5-14c10.3,0,21.3,3.2,21.3,3.2l6.6-39.2c0,0-14-4.8-47.4-4.8c-20.5,0-32.4,7.8-41.1,19.3 c-8.2,10.9-8.5,28.4-8.5,39.7v25.7H-337V396h26.5v133h49.6V396h39.3l2.9-38.3h-42.2V327.8z"></path> </g></svg>
                    </a>
                    <a href="https://wa.me/{{$web_settings->website_whatsapp}}" target="_blank" class="w-10 h-10 rounded-full bg-stone-800 flex items-center justify-center hover:bg-green-600 transition-colors">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="font-semibold text-white mb-6 text-lg">Quick Links</h3>
                <ul class="space-y-3 text-stone-400 text-sm">
                    <li><a href="#home" class="hover:text-amber-400 transition-colors">Home</a></li>
                    <li><a href="#varieties" class="hover:text-amber-400 transition-colors">Mango Varieties</a></li>
                    <li><a href="#reviews" class="hover:text-amber-400 transition-colors">Customer Reviews</a></li>
                    <li><a href="#order" class="hover:text-amber-400 transition-colors">Place Order</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="font-semibold text-white mb-6 text-lg">Contact Us</h3>
                <ul class="space-y-3 text-stone-400 text-sm">
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5">📞</span>
                        <span>{{$web_settings->website_phone}}<br><span class="text-xs lp_text_editable" data-key="footer_time">{!! $content['footer_time'] ?? 'সকাল ৮টা – রাত ১০টা' !!}</span></span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5">💬</span>
                        <span>WhatsApp Order<br><span class="text-xs">Instant response</span></span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5">📍</span>
                        <span>{{$web_settings->website_address}}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5">✉️</span>
                        <span>{{$web_settings->website_email}}</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="border-t border-stone-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-stone-500 text-sm">
            <span>{!! $web_settings->website_copyright_text !!}</span>

        </div>
    </div>
</footer>

<!-- ══════════════════════════════════════════════
     FLOATING WHATSAPP
════════════════════════════════════════════════ -->
<a href="https://wa.me/{{$web_settings->website_whatsapp}}" target="_blank" class="float-whatsapp" title="Order via WhatsApp">
    <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>

<!-- ══════════════════════════════════════════════
     STICKY MOBILE ORDER BUTTON
════════════════════════════════════════════════ -->
{{--<div class="sticky-order">
    <div class="flex gap-3">
        <a href="#order" class="btn-primary flex-1 text-center text-sm py-3 flex items-center justify-center gap-2">🛒 Order Now</a>
--}}{{--        <a href="https://wa.me/8801XXXXXXXXX" target="_blank" class="btn-whatsapp flex-1 text-center text-sm py-3 flex items-center justify-center gap-2">--}}{{--
--}}{{--            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>--}}{{--
--}}{{--            WhatsApp--}}{{--
--}}{{--        </a>--}}{{--
    </div>
</div>--}}

<!-- Modal -->
<div class="modal fade" id="image_modal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Upload Image
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <form id="image_upload_form">

                    <div class="mb-3">

                        <label class="form-label">
                            Title
                        </label>

                        <input type="text"
                               class="form-control"
                               id="image_title"
                               name="image_title">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Select Image
                        </label>

                        <input type="file"
                               class="form-control"
                               id="image_file"
                               name="image"
                               accept="image/*">

                    </div>

                    <input type="hidden"
                           id="image_key">

                    <input type="hidden"
                           id="title_key">
                    <input type="hidden"
                           id="landing_page_id" value="{{ $landingPage->id }}">
                    <button type="submit"
                            class="btn btn-primary">
                        Upload
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->
<script src="{{ asset('landing-page/landing-page-3/assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('landing-page/landing-page-3/assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('landing-page/assets/js/toastr.min.js') }}"></script>
<script>
    toastr.options = {
        closeButton: false,
        progressBar: true,
        newestOnTop: true,
        positionClass: "toast-top-right",
        preventDuplicates: true,
        timeOut: 2000,
        extendedTimeOut: 1000,
        showDuration: 250,
        hideDuration: 250,
    };
</script>

@if (isset($enableEdit))
    <div class="modal fade" id="video_modal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Video</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">YouTube Video URL</label>
                        <input type="text" class="form-control" id="video_url" placeholder="https://www.youtube.com/embed/...">
                    </div>
                    <input type="hidden" id="video_modal_id">
                    <button type="button" class="btn btn-primary video-upload-button">Update Video</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action_buttons">
        <a href="{{ route('admin.landing.pages.index') }}" class="landing_page_preview_button" title="Back">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round"
                 class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-back-up">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M9 14l-4 -4l4 -4" />
                <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
            </svg>
        </a>
        <button class="landing_page_save_button" type="button" title="Save">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="icon icon-tabler icons-tabler-outline icon-tabler-device-floppy">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M14 4l0 4l-6 0l0 -4" />
            </svg>
        </button>
        <a href="{{ route('landing-theme.home', $landingPage->slug) }}" target="_blank"
           class="landing_page_preview_button" title="Preview">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
            </svg>
        </a>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('landing-page/landing-page-3/assets/js/spectrum.min.js') }}"></script>
    <script>
        // Editor Templates
        const TEXT_EDITOR = `
                    <span class="text_editor" contenteditable="false">
                        <ul>
                            <li class="fonts">
                                <span class="font_size">16</span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M18 9c.852 0 1.297 .986 .783 1.623l-.076 .084l-6 6a1 1 0 0 1 -1.32 .083l-.094 -.083l-6 -6l-.083 -.094l-.054 -.077l-.054 -.096l-.017 -.036l-.027 -.067l-.032 -.108l-.01 -.053l-.01 -.06l-.004 -.057v-.118l.005 -.058l.009 -.06l.01 -.052l.032 -.108l.027 -.067l.07 -.132l.065 -.09l.073 -.081l.094 -.083l.077 -.054l.096 -.054l.036 -.017l.067 -.027l.108 -.032l.053 -.01l.06 -.01l.057 -.004l12.059 -.002z" />
                                </svg>
                            </li>
                            <li class="font-bold" data-style="font-weight">B</li>
                            <li class="font-italic" data-style="font-style">I</li>
                            <li class="font-underline" data-style="text-decoration">U</li>
                            <li class="colors">
                                <span class="color_picker_label">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-palette">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 21a9 9 0 0 1 0 -18c4.97 0 9 3.582 9 8c0 1.06 -.474 2.078 -1.318 2.828c-.844 .75 -1.989 1.172 -3.182 1.172h-2.5a2 2 0 0 0 -1 3.75a1.3 1.3 0 0 1 -1 2.25" />
                                        <path d="M7.5 10.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M11.5 7.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M15.5 10.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    </svg>
                                </span>
                                <input type="text" class="color_picker" />
                            </li>
                            <li class="bg-color">
                                <span class="bg_color_picker_label">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"
                                    class="icon icon-tabler icons-tabler-filled icon-tabler-contrast-2"><path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M19 2a3 3 0 0 1 3 3v14a3 3 0 0 1 -3 3h-14a3 3 0 0 1 -3 -3v-14a3 3 0 0 1 3 -3zm0 2h-14a1 1 0 0 0 -1 1v14a1 1 0 0 0 .769 .973c3.499 -.347 7.082 -4.127 7.226 -7.747l.005 -.226c0 -3.687 3.66 -7.619 7.232 -7.974a1 1 0 0 0 -.232 -.026" />
                                    </svg>
                                </span>
                                <input type="text" class="bg_color_picker" />
                            </li>
                            <li>
                                <span class="close-button" title="Cancel">
                                    ✕
                                </span>
                            </li>
                        </ul>
                        <span class="editor_card">
                            <span class="font">
                                ${[12,14,16,18,20,22,24,26,28,30,32,34,36,38,40,42,44,48,52,56,60].map(size =>
            `<a href="javascript:void(0);" data-size="${size}" class="font-item">${size}</a>`
        ).join('')}
                            </span>
                        </span>
                    </span>`;

        // Close all editors
        function closeAllEditors() {
            $('.lp_text_editable').removeClass('editing-active')
                .css('border', '1px dashed #aaaaaab3')
                .prop('contenteditable', false)
                .find('.text_editor').remove();
            $('.editor_card').removeClass('show');
        }

        // Initialize color pickers dynamically
        function initColorPickers(element) {
            element.find('.color_picker').spectrum({
                preferredFormat: "hex",
                showInput: true,
                showAlpha: true,
                allowEmpty: false,
                color: element.css('color') || '#000000',
                change: function(color) {
                    $(this).closest('.lp_text_editable').css('color', color.toHexString());
                }
            });

            element.find('.bg_color_picker').spectrum({
                preferredFormat: "hex",
                showInput: true,
                showAlpha: true,
                allowEmpty: false,
                color: element.css('background-color') || '#ffffff',
                change: function(color) {
                    $(this).closest('.lp_text_editable').css('background-color', color
                        .toHexString());
                }
            });
        }
        // Text Editing
        $(document).on('dblclick', '.lp_text_editable', function(e) {
            e.stopPropagation();
            closeAllEditors();

            const element = $(this);
            element.addClass('editing-active')
                .css('border', '2px solid #3b97e3')
                .prop('contenteditable', true)
                .append(TEXT_EDITOR);

            // Get current styles
            const fontSize = parseInt(element.css('font-size')) || 16;
            const fontWeight = element.css('font-weight');
            const fontStyle = element.css('font-style');
            const textDecoration = element.css('text-decoration');

            // Update UI
            element.find('.font_size').text(fontSize);
            element.find('.font-bold').toggleClass('active', fontWeight === 'bold' || parseInt(
                fontWeight) >= 700);
            element.find('.font-italic').toggleClass('active', fontStyle === 'italic');
            element.find('.font-underline').toggleClass('active', textDecoration.includes('underline'));

            // Initialize color pickers
            setTimeout(() => initColorPickers(element), 50);

            // Focus
            setTimeout(() => element.focus(), 100);
        });

        // Close editor
        $(document).on('click', '.close-button', function(e) {
            e.stopPropagation();
            closeAllEditors();
        });

        // Font size toggle
        $(document).on('click', '.fonts', function(e) {
            e.stopPropagation();
            $(this).closest('.text_editor').find('.editor_card').toggleClass('show');
        });

        // Apply font size
        $(document).on('click', '.font-item', function(e) {
            e.stopPropagation();
            const size = $(this).data('size');
            const element = $(this).closest('.lp_text_editable');
            element.css('font-size', size + 'px');
            element.find('.font_size').text(size);
            $('.editor_card').removeClass('show');
        });

        // Toggle text styles
        $(document).on('click', '.font-bold, .font-italic, .font-underline', function(e) {
            e.stopPropagation();
            const style = $(this).data('style');
            const element = $(this).closest('.lp_text_editable');
            const currentValue = element.css(style);

            let newValue;
            switch (style) {
                case 'font-weight':
                    newValue = (currentValue === 'bold' || parseInt(currentValue) >= 700) ? 'normal' :
                        'bold';
                    break;
                case 'font-style':
                    newValue = currentValue === 'italic' ? 'normal' : 'italic';
                    break;
                case 'text-decoration':
                    newValue = currentValue.includes('underline') ? 'none' : 'underline';
                    break;
                default:
                    newValue = currentValue;
            }

            element.css(style, newValue);
            $(this).toggleClass('active', newValue !== 'normal' && newValue !== 'none');
        });

        // Open color pickers
        $(document).on('click', '.color_picker_label', function(e) {
            e.stopPropagation();
            $(this).closest('.colors').find('.color_picker').spectrum('show');
        });

        $(document).on('click', '.bg_color_picker_label', function(e) {
            e.stopPropagation();
            $(this).closest('.bg-color').find('.bg_color_picker').spectrum('show');
        });

        // Close on outside click
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.text_editor, .lp_text_editable.editing-active').length) {
                $('.editor_card').removeClass('show');
            }
        });

        // Close on Escape
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') closeAllEditors();
        });

        // ================ SAVE FUNCTION ================
        $(document).on('click', '.landing_page_save_button', function () {

            closeAllEditors();

            const button = $(this);

            const originalHtml = button.html();

            button.html(`
        <div class="spinner-border spinner-border-sm text-white"></div>
    `).prop('disabled', true);

            // ================= DATA =================
            let data = {
                content: {},
                style: {},
                section_status: {}
            };

            // ================= TEXT =================
            $('.lp_text_editable').each(function () {

                let key = $(this).data('key');

                if (!key) return;

                data.content[key] = $(this).html();

                let style = ($(this).attr('style') || '')
                    .replace(/border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/gi, '')
                    .trim();

                data.style[key] = style;

            });

            // ================= IMAGES =================
            $('.lp_image_editable').each(function () {

                let imageKey = $(this).data('image');

                let titleKey = $(this).data('title');

                let imageSrc = $(this).find('img').attr('src');

                let title = $(this).find('.gallery_title_text').text().trim();

                if (imageKey && imageSrc) {

                    data.content[imageKey] = imageSrc.split('?')[0];

                }

                if (titleKey) {

                    data.content[titleKey] = title;

                }

            });

            // ================= VIDEOS =================
            $('.lp_video_editable').each(function () {

                let videoId = $(this).data('video_id');

                let src = $(this).find('iframe').attr('src');

                if (videoId && src) {

                    data.content[videoId] = src;

                }

            });

            // ================= SECTION STATUS =================
            $('.section_switch').each(function () {

                let section = $(this).data('section');

                data.section_status[`${section}`] = $(this).is(':checked')
                    ? 'section_on'
                    : 'section_off';

            });

            // ================= AJAX SAVE =================
            $.ajax({

                url: "{{ route('admin.landing.page.save', $landingPage->id ?? 0) }}",

                type: "POST",

                data: {
                    _token: "{{ csrf_token() }}",
                    content: data.content,
                    style: data.style,
                    section_status: data.section_status
                },

                success: function (response) {

                    if (response.success) {

                        toastr.success('Saved Successfully');

                    } else {

                        toastr.error(response.message || 'Save Failed');

                    }

                },

                error: function (xhr) {

                    toastr.error(
                        xhr.responseJSON?.message || 'Something went wrong'
                    );

                },

                complete: function () {

                    button.html(originalHtml)
                        .prop('disabled', false);

                }

            });

        });

        // CSRF setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });

        // ================ IMAGE FUNCTIONS ================
        $(document).on('click', '.lp_image_editable', function () {

            const editMode = "{{ !empty($enableEdit) ? 'true' : 'false' }}";

            // EDIT MODE
            if (editMode === 'true') {

                let imageKey = $(this).data('image');

                let titleKey = $(this).data('title');

                let currentTitle = $(this)
                    .find('.gallery_title_text')
                    .text()
                    .trim();

                $('#image_key').val(imageKey);

                $('#title_key').val(titleKey);

                $('#image_title').val(currentTitle);

                const editModal = new bootstrap.Modal(
                    document.getElementById('image_modal')
                );

                editModal.show();

                return;
            }

            // PREVIEW MODE
            let imageSrc = $(this).find('img').attr('src');

            let title = $(this)
                .find('.gallery_title_text')
                .text()
                .trim();

            $('#gallery_preview_image').attr('src', imageSrc);

            $('#gallery_preview_title').text(title);

            const modalElement = document.getElementById('gallery_preview_modal');

            const modal = new bootstrap.Modal(modalElement);

            modal.show();

        });

        $('#image_upload_form').submit(function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            let imageKey = $('#image_key').val();
            let titleKey = $('#title_key').val();
            let title = $('#image_title').val();
            let landing_page_id = $('#landing_page_id').val();
            formData.append('image_key', imageKey);
            formData.append('title_key', titleKey);
            formData.append('landing_page_id', landing_page_id);
            $.ajax({
                url: '{{route('upload.gallery.image')}}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success: function (response) {
                    let box = $('[data-image="' + imageKey + '"]');
                    box.find('img').attr('src', response.image_url);
                    box.find('.gallery_title_text').text(title);
                    $('#image_modal').modal('hide');
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open');
                    toastr.success('Updated Successfully');

                }

            });

        });
    </script>
    <script>
        $(document).ready(function() {
            /* Video Management */
            $(document).on('click', '.lp_video_editable', function() {
                $('#video_modal_id').val($(this).data('video_id'));
                $('#video_url').val($(this).find('iframe').attr('src') || "");
                $('#video_modal').modal('show');
            });
            // Media
            $('.lp_video_editable').each(function() {
                const id = $(this).data('video_id');
                const src = $(this).find('iframe').attr('src');
                if (src) data.content.videos[id] = src;
                console.log(src);
            });
        });
    </script>
@endif
<!-- Scripts -->

@include('landing-pages.globalGalleryImage')
{{-- Global Image Gallery --}}




</body>
</html>
