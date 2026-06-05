<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Futuristic Landing Page Directory</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fonts (Plus Jakarta Sans & Hind Siliguri) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        :root {
            --bg-dark: #030712;
            --card-bg: #0b0f19;
            --neon-blue: #6366f1;
            --neon-purple: #a855f7;
            --neon-cyan: #06b6d4;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Hind Siliguri', sans-serif;
            background-color: var(--bg-dark);
            color: #f3f4f6;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* Engineering Grid Overlay & Cosmic Nebula Glow */
        .cyber-bg {
            position: relative;
            background-color: var(--bg-dark);
            background-size: 50px 50px;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.015) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
        }

        .nebula-glow-1 {
            position: absolute;
            top: -10%;
            left: 15%;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }

        .nebula-glow-2 {
            position: absolute;
            bottom: 20%;
            right: 10%;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.1) 0%, transparent 70%);
            filter: blur(90px);
            pointer-events: none;
            z-index: 0;
        }

        /* Cyber Glass Category Tabs */
        .nav-pills .nav-link {
            background: rgba(17, 24, 39, 0.7);
            color: #9ca3af;
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            padding: 12px 28px;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            border-radius: 12px !important;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nav-pills .nav-link:hover {
            color: #ffffff;
            border-color: rgba(99, 102, 241, 0.4);
            background: rgba(31, 41, 55, 0.5);
            transform: translateY(-2px);
        }

        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--neon-blue) 0%, var(--neon-purple) 100%) !important;
            color: #ffffff !important;
            border-color: transparent;
            box-shadow: 0 0 25px rgba(99, 102, 241, 0.35);
        }

        /* Futuristic Glass Cards */
        .cyber-card {
            background: linear-gradient(145deg, #0d1321 0%, #070a12 100%);
            border: 1px solid rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            height: 100%;
        }

        /* Card Glow on Hover */
        .cyber-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 1px;
            background: linear-gradient(to bottom right, rgba(255,255,255,0.05), transparent 50%, rgba(99,102,241,0.1));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            transition: all 0.5s ease;
        }

        .cyber-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(6, 182, 212, 0.3);
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.5),
                0 0 30px rgba(99, 102, 241, 0.15);
        }

        .cyber-card:hover::before {
            background: linear-gradient(to bottom right, var(--neon-cyan), var(--neon-blue), transparent 70%);
        }

        /* Image viewport frame */
        .cyber-img-wrap {
            position: relative;
            overflow: hidden;
            aspect-ratio: 16/10;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            background: #060911;
        }

        .cyber-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.85;
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .cyber-card:hover .cyber-img {
            transform: scale(1.06);
            opacity: 1;
        }

        /* Sleek Technical Indicator/Badge */
        .tech-badge {
            background: rgba(6, 182, 212, 0.1);
            color: var(--neon-cyan);
            border: 1px solid rgba(6, 182, 212, 0.2);
            font-size: 0.68rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Cyber Action Button Overlay */
        .cyber-overlay {
            position: absolute;
            inset: 0;
            background: rgba(3, 7, 18, 0.7);
            backdrop-filter: blur(4px);
            opacity: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 5;
        }

        .cyber-card:hover .cyber-overlay {
            opacity: 1;
        }

        .launch-btn {
            background: linear-gradient(135deg, var(--neon-blue) 0%, var(--neon-purple) 100%);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 12px 24px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
            transform: translateY(15px);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .cyber-card:hover .launch-btn {
            transform: translateY(0);
        }

        .launch-btn:hover {
            color: #ffffff;
            filter: brightness(1.1);
            box-shadow: 0 12px 25px rgba(99, 102, 241, 0.5);
        }

        /* Tech Line Deco */
        .tech-line {
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, var(--neon-cyan), transparent);
            margin: 12px 0;
        }

        /* Neon glow button for footer */
        .cyber-glow-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 8px 30px rgba(16, 185, 129, 0.3);
            transition: all 0.3s ease;
        }

        .cyber-glow-btn:hover {
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.5);
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="cyber-bg">
<!-- MAIN TEMPLATE SECTION -->
<section class="py-20 relative z-10">
    <div class="container">
        <!-- HEADER -->
        <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-flex items-center gap-2 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-4 py-2 rounded-full text-xs font-bold tracking-widest uppercase mb-4">
                    ⚡ Next-Gen Digital Prototypes
                </span>
            <h1 class="font-extrabold text-4xl md:text-6xl text-white tracking-tight leading-none mb-4">
                আমাদের বিশেষ <span class="bg-gradient-to-r from-cyan-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent">ল্যান্ডিং পেজ</span> গ্যালারি
            </h1>
            <p class="text-gray-400 text-sm md:text-base leading-relaxed max-w-xl mx-auto">
                ক্রেতাদের আকর্ষণ করতে ও রূপান্তর হার বহুগুণ বাড়িয়ে তুলতে ডিজাইনকৃত আমাদের ইউনিক সিস্টেম-ইঞ্জিনিয়ারড টেমপ্লেট কালেকশন।
            </p>
        </div>

        <!-- CATEGORY TABS (Laravel Logic Preserved) -->
        @php
            $allPages = collect();

            foreach ($categories as $category) {
                foreach ($category->themes as $theme) {
                    foreach ($theme->pages as $page) {
                        $key = $page->id ?? $page->slug ?? spl_object_id($page);

                        if (! $allPages->has($key)) {
                            $allPages->put($key, [
                                'page' => $page,
                                'theme' => $theme,
                            ]);
                        }
                    }
                }
            }
        @endphp

        <div class="flex justify-center mb-12">
            <ul class="nav nav-pills gap-2 flex-wrap justify-center" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab"
                            data-bs-target="#tab-all" type="button">
                        All Architectures
                    </button>
                </li>

                @foreach ($categories as $category)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link"
                                data-bs-toggle="tab" data-bs-target="#tab-{{ $category->id }}" type="button">
                            {{ $category->title }}
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- TAB CONTENT -->
        <div class="tab-content">
            <!-- ALL TAB -->
            <div class="tab-pane fade show active" id="tab-all">
                <div class="row g-4">
                    @foreach ($allPages as $item)
                        @php
                            $page = $item['page'];
                            $theme = $item['theme'];
                        @endphp

                        <div class="col-12 col-md-6 col-lg-4">
                            <!-- CARD -->
                            <a href="{{ route('landing-theme.home', $page->slug) }}" target="_blank"
                               class="text-decoration-none block h-full">
                                <div class="cyber-card">
                                    <!-- IMAGE WITH ACTION OVERLAY -->
                                    <div class="cyber-img-wrap">
                                        <div class="absolute top-4 left-4 z-10">
                                                <span class="tech-badge">
                                                    Interactive
                                                </span>
                                        </div>
                                        <!-- Action Overlay -->
                                        <div class="cyber-overlay">
                                                <span class="launch-btn">
                                                    Launch Preview <i class="fa-solid fa-arrow-right"></i>
                                                </span>
                                        </div>

                                        @if ($theme->imageFile)
                                            <img src="{{ asset($theme->imageFile->file_url) }}" alt="{{ $page->title }}"
                                                 class="cyber-img">
                                        @else
                                            <img src="{{ asset('frontEnd/images/no_image.png') }}" alt="Default"
                                                 class="cyber-img opacity-40">
                                        @endif
                                    </div>

                                    <!-- DETAILS BODY -->
                                    <div class="p-6">
                                        <div class="flex items-center justify-between gap-2 mb-2">
                                                <span class="text-[11px] font-bold text-gray-500 tracking-wider uppercase">
                                                    {{ $theme->title }}
                                                </span>
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        </div>
                                        <h4 class="font-bold text-lg text-white leading-snug">
                                            {{ $page->title }}
                                        </h4>
                                        <div class="tech-line"></div>
                                        <div class="flex items-center justify-between mt-3 text-gray-500 text-[11px] font-mono">
                                            <span>SYSTEM_V2.6</span>
                                            <span>STABLE BUILD</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- SPECIFIC CATEGORY TABS -->
            @foreach ($categories as $category)
                <div class="tab-pane fade" id="tab-{{ $category->id }}">
                    <div class="row g-4">
                        @foreach ($category->themes as $theme)
                            @foreach ($theme->pages as $page)
                                <div class="col-12 col-md-6 col-lg-4">
                                    <!-- CARD -->
                                    <a href="{{ route('landing-theme.home', $page->slug) }}" target="_blank"
                                       class="text-decoration-none block h-full">
                                        <div class="cyber-card">
                                            <!-- IMAGE WITH ACTION OVERLAY -->
                                            <div class="cyber-img-wrap">
                                                <div class="absolute top-4 left-4 z-10">
                                                        <span class="tech-badge">
                                                            Interactive
                                                        </span>
                                                </div>
                                                <div class="cyber-overlay">
                                                        <span class="launch-btn">
                                                            Launch Preview <i class="fa-solid fa-arrow-right"></i>
                                                        </span>
                                                </div>

                                                @if ($theme->imageFile)
                                                    <img src="{{ asset($theme->imageFile->file_url) }}"
                                                         alt="{{ $page->title }}" class="cyber-img">
                                                @else
                                                    <img src="{{ asset('frontEnd/images/no_image.png') }}"
                                                         alt="Default" class="cyber-img opacity-40">
                                                @endif
                                            </div>

                                            <!-- DETAILS BODY -->
                                            <div class="p-6">
                                                <div class="flex items-center justify-between gap-2 mb-2">
                                                        <span class="text-[11px] font-bold text-gray-500 tracking-wider uppercase">
                                                            {{ $theme->title }}
                                                        </span>
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                </div>
                                                <h4 class="font-bold text-lg text-white leading-snug">
                                                    {{ $page->title }}
                                                </h4>
                                                <div class="tech-line"></div>
                                                <div class="flex items-center justify-between mt-3 text-gray-500 text-[11px] font-mono">
                                                    <span>SYSTEM_V2.6</span>
                                                    <span>STABLE BUILD</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CORE METRICS & FEATURES -->
<section class="py-20 bg-black/40 border-y border-white/[0.03]" id="features">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-4">
                <div class="bg-[#090d16] border border-white/[0.04] rounded-2xl p-8 text-center h-100 transition-transform hover:-translate-y-1">
                    <div class="text-3xl mb-4 bg-indigo-500/10 w-14 h-14 rounded-xl flex items-center justify-content-center mx-auto text-indigo-400">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <h3 class="font-bold text-lg text-white mb-2">
                        Engineered for Speed
                    </h3>
                    <p class="text-gray-400 leading-relaxed text-xs">
                        প্রতিটি ল্যান্ডিং পেজ হাইলি অপ্টিমাইজড ক্লিন কোডিং স্ট্রাকচারে তৈরি, যা দ্রুত লোডিং নিশ্চিত করে।
                    </p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="bg-[#090d16] border border-white/[0.04] rounded-2xl p-8 text-center h-100 transition-transform hover:-translate-y-1">
                    <div class="text-3xl mb-4 bg-indigo-500/10 w-14 h-14 rounded-xl flex items-center justify-content-center mx-auto text-indigo-400">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <h3 class="font-bold text-lg text-white mb-2">
                        Perfect Adaptability
                    </h3>
                    <p class="text-gray-400 leading-relaxed text-xs">
                        মোবাইল ডিভাইসকে সর্বোচ্চ অগ্রাধিকার দিয়ে ডিজাইন করা, যা সব ধরনের স্ক্রিনে চমৎকার খাপ খেয়ে যায়।
                    </p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="bg-[#090d16] border border-white/[0.04] rounded-2xl p-8 text-center h-100 transition-transform hover:-translate-y-1">
                    <div class="text-3xl mb-4 bg-indigo-500/10 w-14 h-14 rounded-xl flex items-center justify-content-center mx-auto text-indigo-400">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <h3 class="font-bold text-lg text-white mb-2">
                        Seamless Integration
                    </h3>
                    <p class="text-gray-400 leading-relaxed text-xs">
                        কাস্টমারদের জন্য দ্রুত এক-পৃষ্ঠার সিম্পল চেকআউট প্রসেস, যা কোনো বাধা ছাড়াই অর্ডার সম্পূর্ণ করে।
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER WITH DYNAMIC NEON CALL TO ACTION -->
<footer class="bg-[#05070c] text-white py-20 relative overflow-hidden" id="contact">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="text-5xl mb-6 inline-flex items-center justify-content-center bg-white/5 w-16 h-16 rounded-2xl">
            🔮
        </div>
        <h2 class="font-bold text-3xl md:text-4xl tracking-tight mb-3">Custom System Development?</h2>
        <p class="text-gray-400 text-xs md:text-sm max-w-xl mx-auto leading-relaxed mb-8">
            আপনার ব্যবসার জন্য কাস্টমাইজড কোডবেস এবং ইউনিক ডিজাইন ফরম্যাটে স্পেশাল ল্যান্ডিং পেজ তৈরি করতে এখনই আমাদের কারিগরি টিমের সাথে যুক্ত হোন।
        </p>
        <a href="https://wa.me/8801310993183"
           class="inline-flex items-center gap-3 text-white px-8 py-4 rounded-xl font-bold text-decoration-none cyber-glow-btn">
            <i class="fa-brands fa-whatsapp text-lg"></i> Technical WhatsApp Live
        </a>
        <div class="border-top border-white/[0.05] mt-16 pt-6 text-gray-600 text-xs font-mono flex flex-wrap justify-between items-center gap-3">
            <span>© 2026 SYSNEX SOFTWARE SOLUTIONS ALL RIGHTS RESERVED.</span>
        </div>
    </div>
</footer>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Automatic activation of tab state on rendering
    document.addEventListener("DOMContentLoaded", function () {
        const defaultTab = document.querySelector('.nav-pills .nav-link');
        if (defaultTab) {
            defaultTab.classList.add('active');
        }
    });
</script>
</body>

</html>
