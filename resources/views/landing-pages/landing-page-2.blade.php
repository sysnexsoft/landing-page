<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $landingPage->title ?? 'Landing Page' }}</title>
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/spectrum.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/landing-page-2/assets/css/style.css') }}">

    @if (isset($enableEdit))
        <link rel="stylesheet" href="{{ asset('landing-page/assets/css/text-editor.css') }}">
    @else
        <style>
            .section-off-on-buttons span,
            .card_list_append_button,
            .card_list_delete_button {
                display: none;
            }
        </style>
    @endif

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;600;700;800&family=Noto+Serif+Bengali:wght@300;400;600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
    @php
        $content = json_decode($landingPage->content ?? '[]', true);
        $style = json_decode($landingPage->style ?? '[]', true);

        $main_text = $content['main_text'] ?? [];

        $subtext_one = $content['subtext_one'] ?? [
            'সম্পূর্ণ ফরমালিন ও কেমিক্যাল মুক্ত।',
            'দিনাজপুর ও রাজশাহীর বাছাইকৃত সেরা লিচু।',
            'গাছপাকা ও প্রাকৃতিকভাবে তাজা।',
            'প্রচুর ভিটামিন ও পুষ্টিগুণে ভরপুর।',
            'রসালো, স্বাদ ও গন্ধে অতুলনীয়।',
            '১০০% ফ্রেশ ও স্বাস্থ্যকর গ্যারান্টি।',
        ];

        $subtext_two = $content['subtext_two'] ?? [
            'শতভাগ খাঁটি ও প্রিমিয়াম কোয়ালিটি নিশ্চিত।',
            'প্যাকেজে সঠিক পিস ও প্রমিত প্যাকেজিং।',
            'অর্ডার কনফার্মের পর দ্রুততম সময়ে ডেলিভারি।',
            'সারাদেশে ক্যাশ অন ডেলিভারি সুবিধা।',
            'সহজ অর্ডার ও সার্বক্ষণিক কাস্টমার সাপোর্ট।',
            'হাজারো গ্রাহকের বিশ্বাসের প্রতিষ্ঠান।',
        ];
        $subtext_three = $content['subtext_three'] ?? [];
        $subtext_four = $content['subtext_four'] ?? [];

        $videos = $content['videos'] ?? [
            1 => 'https://www.youtube.com/embed/2NJgpNLVugs',
        ];

        $images = $content['images'] ?? [
            1 => 'landing-page/landing-page-2/images/logo.webp',
            2 => 'landing-page/landing-page-2/images/bg.9f77cf81.png',
        ];

        $section_status = $content['section_status'] ?? [
            'section_1' => 'section_on',
            'section_2' => 'section_on',
            'section_3' => 'section_on',
            'section_4' => 'section_on',
            'section_5' => 'section_on',
            'section_6' => 'section_on',
            'section_7' => 'section_on',
            'section_8' => 'section_on',
            'section_9' => 'section_on',
        ];
    @endphp

    @php
        $pricingProducts = collect($products ?? [])->values();

        $pricingItems = $pricingProducts->map(function ($product) {
            $activePackages = $product->productPackages ? $product->productPackages->where('status', 1)->values() : collect();
            $type = ((int) $product->is_package === 1) ? 'package' : (((int) $product->is_combo === 1) ? 'combo' : 'single');

            if ($type === 'package' && $activePackages->isNotEmpty()) {
                $firstPackage = $activePackages->first();
                $packagePrice = ((float) $firstPackage->sale_price > 0) ? (float) $firstPackage->sale_price : (float) $firstPackage->price;

                return [
                    'product_id' => $product->id,
                    'package_id' => $firstPackage->id,
                    'name' => $product->name . ' - ' . $firstPackage->name,
                    'price' => $packagePrice,
                    'type' => 'package',
                ];
            }

            $normalPrice = ((float) $product->sale_price > 0) ? (float) $product->sale_price : (float) $product->price;

            return [
                'product_id' => $product->id,
                'package_id' => null,
                'name' => $product->name,
                'price' => $normalPrice,
                'type' => $type,
            ];
        })->values();

        if ($pricingItems->isEmpty()) {
            $pricingItems = collect([
                [
                    'product_id' => 0,
                    'package_id' => null,
                    'name' => 'পণ্য পাওয়া যায়নি',
                    'price' => 0,
                    'type' => 'single',
                ],
            ]);
        }
    @endphp

    <!-- TICKER -->
    <section class="ticker-wrap {{ empty($enableEdit) && data_get($section_status, 'section_1') !== 'section_on' ? 'd-none' : '' }}" aria-hidden="true">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_one" class="section_switch" hidden="hidden" data-section="1"
                    id="section_one_switch" {{ ($section_status['section_1'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_one_switch"></label>
                <div class="section-count">
                    <span>1</span>
                </div>
            </div>
        @endif
        <div class="ticker-track {{ $section_status['section_1'] ?? '' }}">
            <span class="ticker-item"><span class="lp_text_editable get_main_text_1" style="{{ $style['get_style_1'] ?? '' }}">{{ $main_text[1] ?? 'সরাসরি বাগান থেকে সংগৃহীত' }}</span> <span class="ticker-dot">✦</span></span>
            <span class="ticker-item"><span class="lp_text_editable get_main_text_2" style="{{ $style['get_style_2'] ?? '' }}">{{ $main_text[2] ?? '১০০% কেমিক্যাল মুক্ত' }}</span> <span class="ticker-dot">✦</span></span>
            <span class="ticker-item"><span class="lp_text_editable get_main_text_3" style="{{ $style['get_style_3'] ?? '' }}">{{ $main_text[3] ?? 'ক্যাশ অন ডেলিভারি সুবিধা' }}</span> <span class="ticker-dot">✦</span></span>
            <span class="ticker-item"><span class="lp_text_editable get_main_text_4" style="{{ $style['get_style_4'] ?? '' }}">{{ $main_text[4] ?? 'দিনাজপুর ও রাজশাহীর বিখ্যাত লিচু' }}</span> <span class="ticker-dot">✦</span></span>
            <span class="ticker-item"><span class="lp_text_editable get_main_text_5" style="{{ $style['get_style_5'] ?? '' }}">{{ $main_text[5] ?? 'বোম্বাই · বেদানা · চায়না-৩' }}</span> <span class="ticker-dot">✦</span></span>
            <span class="ticker-item"><span class="lp_text_editable get_main_text_6" style="{{ $style['get_style_6'] ?? '' }}">{{ $main_text[6] ?? 'আজরাই শপ' }}</span> <span class="ticker-dot">✦</span></span>
            <span class="ticker-item"><span class="lp_text_editable get_main_text_7" style="{{ $style['get_style_7'] ?? '' }}">{{ $main_text[7] ?? 'প্রিমিয়াম ফল ও কৃষিপণ্য' }}</span> <span class="ticker-dot">✦</span></span>
            <!-- Repeated for continuous effect -->
        </div>
    </section>

    <!-- NAV -->
    <section class="nav-section {{ empty($enableEdit) && data_get($section_status, 'section_2') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_two" class="section_switch" hidden="hidden" data-section="2"
                    id="section_two_switch" {{ ($section_status['section_2'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_two_switch"></label>
                <div class="section-count">
                    <span>2</span>
                </div>
            </div>
        @endif
        <div class="nav-inner {{ $section_status['section_2'] ?? '' }}">
            <a href="#" class="brand lp_image_editable" data-image_id="1">
                <img src="{{ asset($images[1] ?? 'landing-page/landing-page-2/images/logo.webp') }}" alt="logo" style="max-height:40px; margin-right:8px;">
            </a>
            <div class="nav-actions">
                <a href="tel:{{ preg_replace('/[^0-9]/', '', $main_text[8] ?? '01732764039') }}" class="btn-call">
                    <i class="fa-solid fa-phone"></i> <span class="lp_text_editable get_main_text_8" style="{{ $style['get_style_8'] ?? '' }}">{{ $main_text[8] ?? '01732764039' }}</span>
                </a>
            </div>
        </div>
    </section>

    <!-- HERO -->
    <section class="hero {{ empty($enableEdit) && data_get($section_status, 'section_3') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_three" class="section_switch" hidden="hidden" data-section="3"
                    id="section_three_switch" {{ ($section_status['section_3'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_three_switch"></label>
                <div class="section-count">
                    <span>3</span>
                </div>
            </div>
        @endif
        <!-- Background image and overlay -->
        <div class="hero-bg-container lp_image_editable" data-image_id="2" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; {{ isset($enableEdit) ? 'z-index: 0; cursor: pointer;' : 'z-index: -2;' }}">
            <img src="{{ asset($images[2] ?? 'landing-page/landing-page-2/images/bg.9f77cf81.png') }}"
                alt="দিনাজপুরের বিখ্যাত লিচু" class="hero-bg-img" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div class="hero-overlay" style="z-index: {{ isset($enableEdit) ? '1' : '-1' }}; pointer-events: none;"></div>

        <div class="hero-content {{ $section_status['section_3'] ?? '' }}" style="position: relative; z-index: 2;">
            <div class="tag-pill">
                <i class="fa-solid fa-circle-check" style="font-size:10px"></i>
                <span class="lp_text_editable get_main_text_9" style="{{ $style['get_style_9'] ?? '' }}">{{ $main_text[9] ?? '১০০% কেমিক্যাল মুক্ত · গ্যারান্টিড' }}</span>
            </div>
            <h1 class="hero-title bn">
                <span class="lp_text_editable get_main_text_10" style="{{ $style['get_style_10'] ?? '' }}">{{ $main_text[10] ?? 'দিনাজপুর ও রাজশাহীর' }}</span>
                <span class="accent lp_text_editable get_main_text_11" style="{{ $style['get_style_11'] ?? '' }}">{{ $main_text[11] ?? 'বিখ্যাত লিচু' }}</span>
                <span class="lp_text_editable get_main_text_12" style="{{ $style['get_style_12'] ?? '' }}">{{ $main_text[12] ?? 'সরাসরি বাগান থেকে' }}</span>
            </h1>
            <p class="hero-sub lp_text_editable get_main_text_13" style="{{ $style['get_style_13'] ?? '' }}">
                {{ $main_text[13] ?? 'বোম্বাই, বেদানা ও চায়না-৩ — প্রাকৃতিকভাবে পাকানো, রসালো ও মিষ্টি লিচুর আসল স্বাদ আপনার ঘরে।' }}
            </p>
            <div class="hero-ctas">
                <a href="{{ isset($enableEdit) ? 'javascript:void(0)' : '#order' }}" class="btn-hero">
                    <i class="fa-solid fa-cart-arrow-down"></i> <span class="lp_text_editable get_main_text_14" style="{{ $style['get_style_14'] ?? '' }}">{{ $main_text[14] ?? 'এখনই অর্ডার করুন' }}</span>
                </a>
                <a href="#pricing" class="btn-ghost">
                    <i class="fa-solid fa-tags"></i> <span class="lp_text_editable get_main_text_15" style="{{ $style['get_style_15'] ?? '' }}">{{ $main_text[15] ?? 'মূল্য তালিকা দেখুন' }}</span>
                </a>
            </div>
            <div class="trust-row">
                <div class="trust-item"><i class="fa-solid fa-seedling"></i> <span class="lp_text_editable get_main_text_16" style="{{ $style['get_style_16'] ?? '' }}">{{ $main_text[16] ?? 'তাজা লিচু' }}</span></div>
                <div class="trust-item"><i class="fa-solid fa-truck-fast"></i> <span class="lp_text_editable get_main_text_17" style="{{ $style['get_style_17'] ?? '' }}">{{ $main_text[17] ?? 'দ্রুত ডেলিভারি' }}</span></div>
                <div class="trust-item"><i class="fa-solid fa-shield-heart"></i> <span class="lp_text_editable get_main_text_18" style="{{ $style['get_style_18'] ?? '' }}">{{ $main_text[18] ?? 'ফ্রেশ গ্যারান্টি' }}</span></div>
                <div class="trust-item"><i class="fa-solid fa-scale-balanced"></i> <span class="lp_text_editable get_main_text_19" style="{{ $style['get_style_19'] ?? '' }}">{{ $main_text[19] ?? 'সঠিক গণনা' }}</span></div>
            </div>
        </div>
    </section>

    <!-- VIDEO -->
    <section class="video-section {{ empty($enableEdit) && data_get($section_status, 'section_4') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_four" class="section_switch" hidden="hidden" data-section="4"
                    id="section_four_switch" {{ ($section_status['section_4'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_four_switch"></label>
                <div class="section-count">
                    <span>4</span>
                </div>
            </div>
        @endif
        <div class="container {{ $section_status['section_4'] ?? '' }}">
            <div class="section-label">
                <i class="fa-solid fa-video"></i> <span class="lp_text_editable get_main_text_20" style="{{ $style['get_style_20'] ?? '' }}">{{ $main_text[20] ?? 'ভিডিও রিভিউ' }}</span>
            </div>
            <h2 class="section-title bn" style="color:var(--white)"><span class="lp_text_editable get_main_text_21" style="{{ $style['get_style_21'] ?? '' }}">{{ $main_text[21] ?? 'আমাদের লিচু বাগান দেখুন নিজে' }}</span></h2>
            <p class="section-desc lp_text_editable get_main_text_22" style="{{ $style['get_style_22'] ?? '' }}">{{ $main_text[22] ?? 'বিশ্বাস করার আগে নিজে দেখুন — আমাদের বাগান থেকে কীভাবে থোকা থোকা তাজা লিচু সংগ্রহ করা হয়।' }}</p>
            <div class="video-frame lp_video_editable" data-video_id="1">
                <iframe src="{{ $videos[1] ?? 'https://www.youtube.com/embed/2NJgpNLVugs' }}" title="আজরাই শপ লিচু বাগান ভিডিও"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
            <div style="text-align:center;margin-top:32px">
                <a href="{{ isset($enableEdit) ? 'javascript:void(0)' : '#order' }}" class="btn-primary" style="display:inline-flex">
                    <i class="fa-solid fa-cart-shopping"></i> <span class="lp_text_editable get_main_text_23" style="{{ $style['get_style_23'] ?? '' }}">{{ $main_text[23] ?? 'অর্ডার করুন' }}</span>
                </a>
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section class="pricing-section {{ empty($enableEdit) && data_get($section_status, 'section_5') !== 'section_on' ? 'd-none' : '' }}" id="pricing">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_five" class="section_switch" hidden="hidden" data-section="5"
                    id="section_five_switch" {{ ($section_status['section_5'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_five_switch"></label>
                <div class="section-count">
                    <span>5</span>
                </div>
            </div>
        @endif
        <div class="container {{ $section_status['section_5'] ?? '' }}">
            <div class="section-label">
                <i class="fa-solid fa-tags"></i> <span class="lp_text_editable get_main_text_24" style="{{ $style['get_style_24'] ?? '' }}">{{ $main_text[24] ?? 'মূল্য তালিকা' }}</span>
            </div>
            <h2 class="section-title bn"><span class="lp_text_editable get_main_text_25" style="{{ $style['get_style_25'] ?? '' }}">{{ $main_text[25] ?? 'সেরা ও সাশ্রয়ী প্যাকেজ' }}</span></h2>
            <p class="section-desc lp_text_editable get_main_text_26" style="{{ $style['get_style_26'] ?? '' }}">{{ $main_text[26] ?? 'আপনার পরিবারের চাহিদা অনুযায়ী প্যাকেজ বেছে নিন। সব প্যাকেজে দ্রুততম হোম ডেলিভারি।' }}</p>
            <div class="pricing-grid">
                @forelse ($pricingProducts as $index => $product)
                    @php
                        $isPackage = (int) $product->is_package === 1;
                        $isCombo = (int) $product->is_combo === 1;
                        $normalPrice = (float) ($product->sale_price > 0 ? $product->sale_price : $product->price);
                        $regularPrice = (float) $product->price;
                        $activePackages = $isPackage && $product->productPackages ? $product->productPackages->where('status', 1)->values() : collect();
                        $comboItems = $isCombo && $product->productCombos ? $product->productCombos->values() : collect();
                        $badgeText = $isPackage ? 'PACKAGE' : ($isCombo ? 'COMBO' : 'SINGLE');
                        $badgeClass = $isPackage ? 'bg-amber-500' : ($isCombo ? 'bg-purple-500' : 'bg-emerald-500');
                        $unitLabel = $isCombo && $comboItems->isNotEmpty()
                            ? $comboItems->sum('out_qty') . ' ' . ($product->unit_name ?? 'UNIT')
                            : ($product->unit_name ?? 'UNIT');
                    @endphp

                    <div class="price-card {{ $index === 1 ? 'hot' : '' }}">
                        <div class="card-eyebrow">
                            <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-[11px] font-bold text-white {{ $badgeClass }}">
                                {{ $badgeText }}
                            </span>
                        </div>

                        @if ($index === 1)
                            <div class="hot-ribbon">{{ $isPackage ? 'বেস্ট ডিল' : 'বেস্ট সেলার' }}</div>
                        @endif

                        <div class="card-name bn">{{ $product->name }}</div>

                        <div class="card-desc bn">
                            {{ \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 120) }}
                        </div>

                        @if ($isPackage && $activePackages->isNotEmpty())
                            <div class="space-y-2 mt-4">
                                @foreach ($activePackages as $package)
                                    @php
                                        $packagePrice = (float) ($package->sale_price > 0 ? $package->sale_price : $package->price);
                                    @endphp
                                    <div class="rounded-2xl border border-stone-200 bg-white/80 p-3 text-left shadow-sm">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <div class="font-semibold text-stone-900">{{ $package->name }}</div>
                                                <div class="text-xs text-stone-500">{{ $package->out_qty }} {{ $product->unit_name ?? 'UNIT' }}</div>
                                            </div>
                                            <div class="text-right">
                                                <div class="font-black text-amber-600">৳{{ number_format($packagePrice) }}</div>
                                                @if ($package->sale_price > 0)
                                                    <div class="text-[10px] line-through text-stone-400">৳{{ number_format($package->price) }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="price-area">
                                <div class="was">পূর্বে ছিল ৳<span>{{ number_format($regularPrice) }}</span></div>
                                <div class="now">
                                    <sup>৳</sup><span>{{ number_format($normalPrice) }}</span>
                                    <span class="text-sm font-normal text-stone-400">/ {{ $unitLabel }}</span>
                                </div>
                            </div>

                            @if ($isCombo && $comboItems->isNotEmpty())
                                <div class="mt-3 rounded-2xl bg-purple-50 p-3 text-left text-sm text-purple-900">
                                    <div class="font-semibold mb-2">Combo includes</div>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($comboItems->take(4) as $comboItem)
                                            <span class="rounded-full bg-white px-3 py-1 text-xs shadow-sm">
                                                {{ $comboItem->product->name ?? 'Item' }} × {{ $comboItem->out_qty }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif

                        <a href="{{ isset($enableEdit) ? 'javascript:void(0)' : '#order' }}" class="btn-order select-plan-btn bn" data-plan="{{ $index }}">
                            <i class="fa-solid fa-basket-shopping"></i> <span>{{ $isPackage ? 'এই প্যাকেজটি নিন' : ($isCombo ? 'এই কম্বোটি নিন' : 'এখনই অর্ডার করুন') }}</span>
                        </a>
                    </div>
                @empty
                    <div class="price-card">
                        <div class="card-eyebrow">
                            <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-[11px] font-bold text-white bg-stone-500">SINGLE</span>
                        </div>
                        <div class="card-name bn">পণ্য পাওয়া যায়নি</div>
                        <div class="card-desc bn">এই ল্যান্ডিং পেজের সাথে এখনো কোনো প্রোডাক্ট যুক্ত করা হয়নি।</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- WHY + TRUST -->
    <section class="split-section {{ empty($enableEdit) && data_get($section_status, 'section_6') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_six" class="section_switch" hidden="hidden" data-section="6"
                    id="section_six_switch" {{ ($section_status['section_6'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_six_switch"></label>
                <div class="section-count">
                    <span>6</span>
                </div>
            </div>
        @endif
        <div class="split-inner-wrapper d-md-flex w-100 {{ $section_status['section_6'] ?? '' }}">
            <div class="split-half card-list" style="flex: 1;">
                <div class="section-label">
                    <i class="fa-solid fa-seedling"></i> <span class="lp_text_editable get_main_text_52" style="{{ $style['get_style_52'] ?? '' }}">{{ $main_text[52] ?? 'উপকারিতা' }}</span>
                </div>
                <h3 class="section-title bn"><span class="lp_text_editable get_main_text_53" style="{{ $style['get_style_53'] ?? '' }}">{{ $main_text[53] ?? 'কেন আমাদের লিচু?' }}</span></h3>
                <div class="feature-list">
                    @foreach ($subtext_one as $key => $item)
                        <div class="feature-item d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center flex-grow-1">
                                <div class="fi-icon"><i class="fa-solid fa-circle-check" style="color:#ffffff"></i></div>
                                <span class="lp_text_editable subtext_one subtext_one_{{ $key }} fi-text bn flex-grow-1" style="{{ $style['subtext_one_' . $key] ?? '' }}">{{ $item }}</span>
                            </div>
                            @if (isset($enableEdit))
                                <button class="card_list_delete_button btn btn-link p-0 text-danger ms-2" data-type="1" data-key="{{ $key }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    @endforeach
                    @if (isset($enableEdit))
                        <button class="card_list_append_button btn btn-outline-success w-100 mt-3" data-type="1">
                            + Add New Item
                        </button>
                    @endif
                </div>
            </div>
            <div class="split-half card-list" style="flex: 1;">
                <div class="section-label">
                    <i class="fa-solid fa-handshake"></i> <span class="lp_text_editable get_main_text_54" style="{{ $style['get_style_54'] ?? '' }}">{{ $main_text[54] ?? 'আমাদের বিশ্বস্ততা' }}</span>
                </div>
                <h3 class="section-title bn"><span class="lp_text_editable get_main_text_55" style="{{ $style['get_style_55'] ?? '' }}">{{ $main_text[55] ?? 'আজরাই শপ কেন বিশ্বাসযোগ্য?' }}</span></h3>
                <div class="feature-list">
                    @foreach ($subtext_two as $key => $item)
                        <div class="feature-item d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center flex-grow-1">
                                <div class="fi-icon"><i class="fa-solid fa-star" style="color:#fbc02d"></i></div>
                                <span class="lp_text_editable subtext_two subtext_two_{{ $key }} fi-text bn flex-grow-1" style="{{ $style['subtext_two_' . $key] ?? '' }}">{{ $item }}</span>
                            </div>
                            @if (isset($enableEdit))
                                <button class="card_list_delete_button btn btn-link p-0 text-danger ms-2" data-type="2" data-key="{{ $key }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    @endforeach
                    @if (isset($enableEdit))
                        <button class="card_list_append_button btn btn-outline-warning w-100 mt-3" data-type="2">
                            + Add New Item
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- URGENCY -->
    <section class="urgency-strip {{ empty($enableEdit) && data_get($section_status, 'section_7') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_seven" class="section_switch" hidden="hidden" data-section="7"
                    id="section_seven_switch" {{ ($section_status['section_7'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_seven_switch"></label>
                <div class="section-count">
                    <span>7</span>
                </div>
            </div>
        @endif
        <div class="urgency-inner {{ $section_status['section_7'] ?? '' }}">
            <p class="bn">
                <i class="fa-solid fa-fire" style="color:var(--lychee-pale)"></i>
                <span class="lp_text_editable get_main_text_56" style="{{ $style['get_style_56'] ?? '' }}">{{ $main_text[56] ?? 'সীমিত স্টক! এখনই অর্ডার না করলে মিস হতে পারে —' }}</span>
                <span class="stock-pill lp_text_editable get_main_text_57" style="{{ $style['get_style_57'] ?? '' }}">{{ $main_text[57] ?? 'মাত্র ৯টি স্টক অবশিষ্ট' }}</span>
                <a href="tel:{{ preg_replace('/[^0-9]/', '', $main_text[58] ?? '01732764039') }}"
                    style="color:var(--lychee-pale);font-size:15px;margin-left:8px;text-decoration:none"><i
                        class="fa-solid fa-phone"></i> <span class="lp_text_editable get_main_text_58" style="{{ $style['get_style_58'] ?? '' }}">{{ $main_text[58] ?? '01732764039' }}</span></a>
            </p>
        </div>
    </section>

    <!-- GALLERY -->
    <section class="py-5 py-lg-6 bg-light {{ empty($enableEdit) && data_get($section_status, 'section_8') !== 'section_on' ? 'd-none' : '' }}" id="gallery">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_eight" class="section_switch" hidden="hidden" data-section="8"
                    id="section_eight_switch" {{ ($section_status['section_8'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_eight_switch"></label>
                <div class="section-count">
                    <span>8</span>
                </div>
            </div>
        @endif
        <div class="container {{ $section_status['section_8'] ?? '' }}">
            <div class="row g-4 align-items-center">
                <!-- Left column removed as per request -->

                <div class="col-lg-12">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <div class="lp_image_editable position-relative rounded-4 overflow-hidden shadow-lg h-100" data-image_id="3" style="min-height: 420px;">
                                <img src="{{ $images[3] ?? $images[1] ?? 'landing-page/landing-page-2/images/bg.9f77cf81.png' }}" alt="Gallery image 1" style="width:100%;height:100%;object-fit:cover;">
                                <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background:linear-gradient(180deg, transparent, rgba(0,0,0,.78));">
                                    <div class="text-white">
                                        <div class="small text-uppercase opacity-75 lp_text_editable get_main_text_67" style="{{ $style['get_style_67'] ?? '' }}">{{ $main_text[67] ?? 'Featured shot' }}</div>
                                        <h4 class="mb-0 mt-2 lp_text_editable get_main_text_68" style="{{ $style['get_style_68'] ?? '' }}">{{ $main_text[68] ?? 'ফ্রুট বাছাইয়ের মুহূর্ত' }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="d-grid gap-3 h-100">
                                <div class="lp_image_editable position-relative rounded-4 overflow-hidden shadow h-100" data-image_id="4" style="min-height: 200px;">
                                    <img src="{{ $images[4] ?? $images[2] ?? 'landing-page/landing-page-2/images/bg.9f77cf81.png' }}" alt="Gallery image 2" style="width:100%;height:100%;object-fit:cover;">
                                    <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background:linear-gradient(180deg, transparent, rgba(0,0,0,.8));">
                                        <span class="text-white fw-semibold lp_text_editable get_main_text_69" style="{{ $style['get_style_69'] ?? '' }}">{{ $main_text[69] ?? 'ফ্রেশ প্যাকেজিং' }}</span>
                                    </div>
                                </div>
                                <div class="lp_image_editable position-relative rounded-4 overflow-hidden shadow h-100" data-image_id="5" style="min-height: 200px;">
                                    <img src="{{ $images[5] ?? $images[2] ?? 'landing-page/landing-page-2/images/bg.9f77cf81.png' }}" alt="Gallery image 3" style="width:100%;height:100%;object-fit:cover;">
                                    <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background:linear-gradient(180deg, transparent, rgba(0,0,0,.8));">
                                        <span class="text-white fw-semibold lp_text_editable get_main_text_70" style="{{ $style['get_style_70'] ?? '' }}">{{ $main_text[70] ?? 'দ্রুত ডেলিভারির প্রস্তুতি' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="lp_image_editable position-relative rounded-4 overflow-hidden shadow" data-image_id="6" style="min-height: 220px;">
                                <img src="{{ $images[6] ?? $images[2] ?? 'landing-page/landing-page-2/images/bg.9f77cf81.png' }}" alt="Gallery image 4" style="width:100%;height:100%;object-fit:cover;">
                                <div class="position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill text-white fw-semibold" style="background:rgba(27, 94, 32, .9);">
                                    {{ $main_text[71] ?? 'Customer favorite' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ORDER FORM -->
    @php
        $theme = [
            'primary' => 'red',
            'emoji' => '🍒',
            'product_title' => 'Select Lichu',
            'customer_title' => 'Delivery Information',
            'summary_title' => 'Order Details',
            'heading' => 'Place Your',
            'highlight' => 'Lichu Order',
            'type' => 'lichu',
            'mainUnit' => 'PCS',
            'subheading' => 'Fresh lichu directly from garden.',
        ];
    @endphp
    @include('landing-pages.checkout-form.checkoutform', [
        'theme' => $theme
    ])

    <!-- FOOTER -->
    <footer>
        <strong class="bn">আজরাই শপ</strong>
        <span class="bn" style="display:block;margin-top:6px"> প্রিমিয়াম তাজা ফল ও কৃষিপণ্য সরবরাহকারী — রাজশাহী,
            বাংলাদেশ</span>
        <span style="display:block;margin-top:4px">Copyright &copy; 2026. All Rights Reserved.</span>
    </footer>

    <!-- JS Logic for the Redesigned Checkout -->
    <script>
        const pkgs = @json($pricingItems);
        let active = 0;
        const qtys = pkgs.map(() => 1);
        const cards = document.querySelectorAll('.r-card');
        const planBtns = document.querySelectorAll('.select-plan-btn');
        const invName = document.getElementById('inv-name');
        const invQty = document.getElementById('inv-qty');
        const invTotal = document.getElementById('inv-total');
        const btnTotal = document.getElementById('btn-total');

        function fmt(n) { return '৳' + n.toLocaleString('en-IN') }
        function numToBn(n) { const bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯']; return String(n).replace(/[0-9]/g, d => bn[d]) }

        function syncPkgs() {
            for (let i = 0; i < 4; i++) {
                const nameEl = document.querySelector('.get_main_text_' + (24 + i * 7));
                const priceEl = document.querySelector('.get_main_text_' + (26 + i * 7));
                if (nameEl) {
                    pkgs[i].name = nameEl.textContent.trim();
                }
                if (priceEl) {
                    const priceStr = priceEl.textContent.replace(/[^0-9]/g, '');
                    const priceVal = parseInt(priceStr);
                    if (!isNaN(priceVal)) {
                        pkgs[i].price = priceVal;
                    }
                }
                const card = document.querySelector(`.r-card[data-index="${i}"]`);
                if (card) {
                    const nameLabel = card.querySelector('.r-name');
                    const priceLabel = card.querySelector('.r-price');
                    if (nameLabel && nameEl) nameLabel.textContent = pkgs[i].name;
                    if (priceLabel && priceEl) priceLabel.textContent = '৳' + pkgs[i].price.toLocaleString('en-IN');
                }
            }
        }

        function update() {
            syncPkgs();
            const p = pkgs[active]; const q = qtys[active]; const t = p.price * q;
            invName.textContent = p.name;
            invQty.textContent = numToBn(q) + 'টি';
            invTotal.textContent = fmt(t);
            btnTotal.textContent = fmt(t);
        }

        function setActive(i) {
            active = i;
            cards.forEach((c, idx) => {
                c.classList.toggle('active', idx === i);
            });
            update();
        }

        cards.forEach((c, i) => {
            c.addEventListener('click', () => setActive(i));
        });

        planBtns.forEach(b => {
            b.addEventListener('click', () => {
                setActive(parseInt(b.dataset.plan));
                document.getElementById('checkout').scrollIntoView({ behavior: 'smooth' });
            });
        });

        document.querySelectorAll('.qty-minus').forEach((btn, i) => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                if (qtys[i] > 1) { qtys[i]--; btn.nextElementSibling.textContent = qtys[i]; if (i === active) update(); }
            });
        });

        document.querySelectorAll('.qty-plus').forEach((btn, i) => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                qtys[i]++; btn.previousElementSibling.textContent = qtys[i]; if (i === active) update();
            });
        });

        // Interactive Order Submission
        document.querySelector('.btn-confirm').addEventListener('click', function(e) {
            e.preventDefault();

            const nameInput = document.getElementById('cname');
            const addressInput = document.getElementById('caddress');
            const phoneInput = document.getElementById('cphone');

            const name = nameInput.value.trim();
            const address = addressInput.value.trim();
            const phone = phoneInput.value.trim();

            if (!name) {
                alert('আপনার সম্পূর্ণ নাম লিখুন।');
                nameInput.focus();
                return;
            }

            if (!address || address.length < 10) {
                alert('আপনার ঠিকানাটি কমপক্ষে ১০ অক্ষরের হতে হবে।');
                addressInput.focus();
                return;
            }

            const phoneRegex = /^01[3-9]\d{8}$/;
            if (!phoneRegex.test(phone)) {
                alert('সঠিক ১১ সংখ্যার মোবাইল নাম্বার লিখুন (যেমন: 017XXXXXXXX)।');
                phoneInput.focus();
                return;
            }

            const q = qtys[active];
            const productId = "{{ $products->first()->id ?? 0 }}";

            if (!productId || productId == "0") {
                alert('কোনো পণ্য পাওয়া যায়নি। অনুগ্রহ করে আবার চেষ্টা করুন।');
                return;
            }

            const btn = this;
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> প্রসেসিং হচ্ছে...';
            btn.disabled = true;

            $.ajax({
                url: "{{ route('landing.add-to-cart') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    id: productId,
                    qty: q
                },
                success: function(response) {
                    if (response.success) {
                        document.getElementById('orderForm').submit();
                    } else {
                        alert(response.message || 'কার্টে পণ্য যোগ করতে ব্যর্থ হয়েছে।');
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                    }
                },
                error: function(xhr) {
                    alert('একটি ত্রুটি ঘটেছে। অনুগ্রহ করে আবার চেষ্টা করুন।');
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }
            });
        });

        update();
    </script>

    <!-- Scripts -->
    <script src="{{ asset('landing-page/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('landing-page/assets/js/bootstrap.bundle.min.js') }}"></script>

    @if (isset($enableEdit))
        <!-- Modals -->
        {{-- image modal --}}
        <div class="modal fade" id="image_modal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Upload Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="image_upload_form">
                            <div class="mb-3">
                                <label class="form-label">Select Image</label>
                                <input type="file" class="form-control" id="image_file" name="image"
                                    accept="image/*">
                            </div>
                            <input type="hidden" name="image_id" id="image_id">
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- //video modal --}}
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
                            <input type="text" class="form-control" id="video_url"
                                placeholder="https://www.youtube.com/embed/...">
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
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-back-up">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M9 14l-4 -4l4 -4" />
                    <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                </svg>
            </a>
            <button class="landing_page_save_button" type="button" title="Save">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-device-floppy">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                    <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M14 4l0 4l-6 0l0 -4" />
                </svg>
            </button>
            <a href="{{ route('landing-theme.home', $landingPage->slug) }}" target="_blank"
                class="landing_page_preview_button" title="Preview">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                </svg>
            </a>
        </div>

        <!-- Scripts -->
        <script src="{{ asset('landing-page/assets/js/spectrum.min.js') }}"></script>
        <script src="{{ asset('landing-page/assets/js/toastr.min.js') }}"></script>

        <script>
            $(document).ready(function() {
                // Prevent image modal opening when clicking overlay text or its children
                // This ensures overlay text editing doesn't trigger the image modal.
                $(document).on('click', '.lp_image_editable .lp_text_editable, .lp_image_editable .lp_text_editable *', function(e){
                    e.stopPropagation();
                });
                // Toastr Configuration
                toastr.options = {
                    closeButton: true,
                    progressBar: true,
                    positionClass: "toast-bottom-right",
                    timeOut: 3000
                };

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
                    $('.text_editor').remove(); // Remove from body
                    $('.editor_card').removeClass('show');
                }

                // Initialize color pickers dynamically
                function initColorPickers(element) {
                    $('.text_editor').find('.color_picker').spectrum({
                        preferredFormat: "hex",
                        showInput: true,
                        showAlpha: true,
                        allowEmpty: false,
                        color: element.css('color') || '#000000',
                        change: function(color) {
                            $('.lp_text_editable.editing-active').css('color', color.toHexString());
                        }
                    });

                    $('.text_editor').find('.bg_color_picker').spectrum({
                        preferredFormat: "hex",
                        showInput: true,
                        showAlpha: true,
                        allowEmpty: false,
                        color: element.css('background-color') || '#ffffff',
                        change: function(color) {
                            $('.lp_text_editable.editing-active').css('background-color', color.toHexString());
                        }
                    });
                }

                // Prevent Anchor Default Action
                $(document).on('click dblclick', 'a:has(.lp_text_editable)', function(e) {
                    e.preventDefault();
                });

                // Text Editing
                $(document).on('dblclick', '.lp_text_editable', function(e) {
                    e.stopPropagation();
                    closeAllEditors();

                    const element = $(this);
                    element.addClass('editing-active')
                        .css('border', '2px solid #3b97e3')
                        .prop('contenteditable', true);

                    let editorObj = $(TEXT_EDITOR);
                    $('body').append(editorObj);

                    let offset = element.offset();
                    editorObj.css({
                        position: 'absolute',
                        top: (offset.top - 50) + 'px',
                        left: offset.left + 'px',
                        zIndex: 9999
                    });

                    // Get current styles
                    const fontSize = parseInt(element.css('font-size')) || 16;
                    const fontWeight = element.css('font-weight');
                    const fontStyle = element.css('font-style');
                    const textDecoration = element.css('text-decoration');

                    // Update UI
                    editorObj.find('.font_size').text(fontSize);
                    editorObj.find('.font-bold').toggleClass('active', fontWeight === 'bold' || parseInt(
                        fontWeight) >= 700);
                    editorObj.find('.font-italic').toggleClass('active', fontStyle === 'italic');
                    editorObj.find('.font-underline').toggleClass('active', textDecoration.includes('underline'));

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
                    const element = $('.lp_text_editable.editing-active');
                    element.css('font-size', size + 'px');
                    $('.text_editor').find('.font_size').text(size);
                    $('.editor_card').removeClass('show');
                });

                // Toggle text styles
                $(document).on('click', '.font-bold, .font-italic, .font-underline', function(e) {
                    e.stopPropagation();
                    const style = $(this).data('style');
                    const element = $('.lp_text_editable.editing-active');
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

                // ================ VIDEO FUNCTIONS ================
                function convertToEmbedUrl(url) {
                    const normal = url.match(/v=([^&]+)/);
                    const short = url.match(/youtu\.be\/([^?]+)/);
                    const id = normal ? normal[1] : short ? short[1] : "";
                    return id ? "https://www.youtube.com/embed/" + id : "";
                }

                $(document).on('click', '.lp_video_editable', function() {
                    $('#video_modal_id').val($(this).data('video_id'));
                    $('#video_url').val($(this).find('iframe').attr('src') || "");
                    $('#video_modal').modal('show');
                });

                $(document).on('click', '.video-upload-button', function() {
                    const videoId = $('#video_modal_id').val();
                    const embedUrl = convertToEmbedUrl($('#video_url').val().trim());

                    if (!embedUrl) return toastr.error('Invalid YouTube URL');

                    $('.lp_video_editable[data-video_id="' + videoId + '"] iframe').attr('src', embedUrl);
                    $('#video_modal').modal('hide');
                    // toastr.success('Video updated!');
                });

                // ================ IMAGE FUNCTIONS ================
                $(document).on('click', '.lp_image_editable', function() {
                    const imageId = $(this).data('image_id');
                    $('#image_id').val(imageId);
                    $('#image_modal').modal('show');
                });

                $('#image_upload_form').on('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    const button = $(this).find('button[type="submit"]');
                    const originalText = button.text();

                    button.html('<span class="spinner-border spinner-border-sm"></span> Uploading...')
                        .prop('disabled', true);

                    $.ajax({
                        url: "{{ route('admin.landing.page.upload.image') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.success) {
                                const imageId = $('#image_id').val();
                                $('.lp_image_editable[data-image_id="' + imageId + '"] img')
                                    .attr('src', response.path + '?t=' + Date.now());
                                $('#image_modal').modal('hide');
                                // toastr.success('Image uploaded!');
                            } else {
                                toastr.error(response.message || 'Upload failed');
                            }
                        },
                        error: function(xhr) {
                            toastr.error(xhr.responseJSON?.message || 'Upload error');
                        },
                        complete: function() {
                            button.text(originalText).prop('disabled', false);
                            $('#image_file').val('');
                        }
                    });
                });

                // ================ LIST MANAGEMENT ================
                $(document).on('click', '.card_list_append_button', function(e) {
                    e.preventDefault();
                    const type = $(this).data('type');
                    const list = $(this).closest('.card-list').find('.feature-list');
                    const itemCount = list.find('.feature-item').length;
                    const listType = type == 1 ? 'subtext_one' : 'subtext_two';

                    const newItem = `
                        <div class="feature-item d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center flex-grow-1">
                                <div class="fi-icon">
                                    <i class="${type == 1 ? 'fa-solid fa-circle-check' : 'fa-solid fa-star'}" style="color:${type == 1 ? '#ffffff' : '#fbc02d'}"></i>
                                </div>
                                <span class="lp_text_editable ${listType} ${listType}_${itemCount} fi-text bn flex-grow-1" style="">
                                    New item ${itemCount + 1}
                                </span>
                            </div>
                            <button class="card_list_delete_button btn btn-link p-0 text-danger ms-2" data-type="${type}" data-key="${itemCount}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 6l-12 12" />
                                    <path d="M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    `;

                    $(this).before(newItem);
                    // toastr.success('Item added!');
                });

                $(document).on('click', '.card_list_delete_button', function(e) {
                    e.stopPropagation();
                    if (confirm('Delete this item?')) {
                        $(this).closest('.feature-item').remove();
                        // toastr.success('Item deleted!');
                    }
                });

                // ================ SECTION TOGGLES ================
                $(document).on('change', '.section_switch', function() {
                    const section = $(this).data('section');
                    const isChecked = $(this).is(':checked');
                    const container = $(this).closest('section').find('.container');
                    container.toggleClass('section_off', !isChecked);
                    // toastr.success(`Section ${section} ${isChecked ? 'enabled' : 'disabled'}!`);
                });

                // ================ SAVE FUNCTION ================
                $(document).on('click', '.landing_page_save_button', function() {
                    closeAllEditors();

                    const button = $(this);
                    const originalHtml = button.html();
                    button.html('<div class="spinner-border spinner-border-sm text-white"></div>')
                        .prop('disabled', true);

                    // Collect data
                    const data = {
                        content: {
                            main_text: {},
                            subtext_one: {},
                            subtext_two: {},
                            subtext_three: {},
                            subtext_four: {},
                            videos: {},
                            images: {},
                            section_status: {}
                        },
                        style: {}
                    };

                    // Main text
                    for (let i = 0; i <= 100; i++) {
                        const el = $(`.get_main_text_${i}`);
                        if (!el.length) continue;

                        data.content.main_text[i] = el.text().trim();
                        let style = (el.attr('style') || '').replace(
                            /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '').trim();
                        data.style[`get_style_${i}`] = style;
                    }

                    // Subtexts
                    $('.subtext_one').each(function(i) {
                        data.content.subtext_one[i] = $(this).text().trim();
                        let style = ($(this).attr('style') || '').replace(
                            /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '').trim();
                        data.style[`subtext_one_${i}`] = style;
                    });

                    $('.subtext_two').each(function(i) {
                        data.content.subtext_two[i] = $(this).text().trim();
                        let style = ($(this).attr('style') || '').replace(
                            /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '').trim();
                        data.style[`subtext_two_${i}`] = style;
                    });
                    $('.subtext_three').each(function(i) {
                        data.content.subtext_three[i] = $(this).text().trim();
                        let style = ($(this).attr('style') || '').replace(
                            /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '').trim();
                        data.style[`subtext_three_${i}`] = style;
                    });
                    $('.subtext_four').each(function(i) {
                        data.content.subtext_four[i] = $(this).text().trim();
                        let style = ($(this).attr('style') || '').replace(
                            /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '').trim();
                        data.style[`subtext_four_${i}`] = style;
                    });

                    // Media
                    $('.lp_video_editable').each(function() {
                        const id = $(this).data('video_id');
                        const src = $(this).find('iframe').attr('src');
                        if (src) data.content.videos[id] = src;
                    });

                    $('.lp_image_editable').each(function() {
                        const id = $(this).data('image_id');
                        const src = $(this).find('img').attr('src');
                        if (src) data.content.images[id] = src.split('?')[0];
                    });

                    // Section status
                    $('.section_switch').each(function() {
                        const section = $(this).data('section');
                        data.content.section_status[`section_${section}`] = $(this).is(':checked') ?
                            'section_on' : 'section_off';
                    });

                    // Save
                    $.ajax({
                        url: "{{ route('admin.landing.page.save', $landingPage->id ?? 0) }}",
                        type: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            content: data.content,
                            style: data.style,
                            section_status: data.content.section_status
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success('Saved successfully!');
                            } else {
                                toastr.error(response.message || 'Save failed');
                            }
                        },
                        error: function(xhr) {
                            toastr.error(xhr.responseJSON?.message || 'Save error');
                        },
                        complete: function() {
                            button.html(originalHtml).prop('disabled', false);
                        }
                    });
                });

                // Prevent image modal opening when clicking overlay text during edit mode
                $(document).on('click', '.lp_image_editable .lp_text_editable', function(e){
                    e.stopPropagation();
                });

                // CSRF setup
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                });
            });
        </script>
    @endif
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
</body>

</html>
