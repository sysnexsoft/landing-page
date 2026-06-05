<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $landingPage->title ?? 'Landing Page' }}</title>
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/spectrum.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/landing-page-1/assets/css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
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

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
</head>
<body>
    @php
        $content = json_decode($landingPage->content ?? '[]', true);
        $style = json_decode($landingPage->style ?? '[]', true);

        $main_text = $content['main_text'] ?? [];

        $subtext_one = $content['subtext_one'] ?? [
            'সম্পূর্ণ ফরমালিন ও কেমিক্যাল মুক্ত।',
            'রাজশাহী ও চাঁপাইনবাবগঞ্জের বাছাইকৃত সেরা আম।',
            'গাছপাকা ও প্রাকৃতিকভাবে পাকানো।',
            'প্রচুর ভিটামিন ও পুষ্টিগুণে ভরপুর।',
            'স্বাদ ও গন্ধে অতুলনীয়।',
            '১০০% ফ্রেশ ও স্বাস্থ্যকর গ্যারান্টি।',
        ];

        $subtext_two = $content['subtext_two'] ?? [
            'আমরা শতভাগ খাঁটি ও প্রিমিয়াম কোয়ালিটি পণ্য সরবরাহ করি।',
            'প্যাকেজে সঠিক ওজন ও প্রমিত প্যাকেজিং নিশ্চিত করা হয়।',
            'অর্ডার কনফার্ম করার পর দ্রুততম সময়ে ডেলিভারি করা হয়।',
            'সারাদেশের যেকোনো প্রান্তে ক্যাশ অন ডেলিভারি সুবিধা।',
            'সহজ অর্ডার ও অর্ডার পরবর্তী সার্বক্ষণিক কাস্টমার সাপোর্ট।',
            'হিকারো গ্রাহকের আস্থার প্রতিচ্ছবি আমাদের আজরাই শপ।',
        ];

        $videos = $content['videos'] ?? [
            1 => 'https://www.youtube.com/embed/tWPePzWo7_E',
        ];

        $images = $content['images'] ?? [
            1 => 'https://media.istockphoto.com/id/1432601209/photo/ripe-mango-fruits-on-mango-tree-green-foliage-at-the-background.jpg?s=612x612&w=0&k=20&c=2qWTm1kwZsUUzBfPj7AZKpr1ysjzS9335Sa_nKE8caY=',
        ];

        $section_status = $content['section_status'] ?? [
            'section_1' => 'section_on',
            'section_2' => 'section_on',
            'section_3' => 'section_on',
            'section_4' => 'section_on',
            'section_5' => 'section_on',
            'section_6' => 'section_on',
            'section_7' => 'section_on',
        ];
    @endphp

    @php
        // Build pricingProducts and pricingItems for dynamic pricing-section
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
                    'name' => 'পণ্য পাওয়া যায়নি',
                    'price' => 0,
                    'type' => 'single',
                ],
            ]);
        }

        // Cart items used by checkout JS — align with pricing items
        $cartItems = $pricingItems->toArray();
    @endphp

    <!-- ── Glowing Top Notice Bar ── -->
    <div class="top-notice-bar text-center py-3 text-white {{ empty($enableEdit) && data_get($section_status, 'section_1') !== 'section_on' ? 'd-none' : '' }}">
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
        <div class="container d-flex flex-column align-items-center {{ $section_status['section_1'] ?? '' }}">
            <div class="notice-badge mb-2 font-baloo fw-bold">
                <i
                    class="fa-solid fa-circle-check me-1 animate__animated animate__flash animate__infinite animate__slower"></i>
                <span class="lp_text_editable get_main_text_8" style="{{ $style['get_style_8'] ?? '' }}">{{ $main_text[8] ?? '১০০% প্রাকৃতিক ও খাঁটি' }}</span>
            </div>
            <h1 class="notice-title font-baloo fw-bold m-0 text-white text-center lp_text_editable get_main_text_9" style="{{ $style['get_style_9'] ?? '' }}">
                {{ $main_text[9] ?? 'সরাসরি বাগান থেকে সংগৃহীত ১০০% কেমিক্যাল ও ফরমালিন মুক্ত রাজশাহীর বিখ্যাত আম!' }}
            </h1>
        </div>
    </div>

    <!-- ── Modern Hero Grid ── -->
    <section class="hero-section {{ empty($enableEdit) && data_get($section_status, 'section_2') !== 'section_on' ? 'd-none' : '' }}">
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
        <div class="container {{ $section_status['section_2'] ?? '' }}">
            <div class="hero-card">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7 col-12 text-center text-lg-start">
                        <div class="hero-badge mb-3">
                            <i class="fa-solid fa-seedling me-2"></i> <span class="lp_text_editable get_main_text_10" style="{{ $style['get_style_10'] ?? '' }}">{{ $main_text[10] ?? 'ফরমালিন মুক্ত ১০০% খাঁটি আম' }}</span>
                        </div>
                        <h2 class="hero-title font-baloo fw-bold my-3">
                            <span class="lp_text_editable get_main_text_11" style="{{ $style['get_style_11'] ?? '' }}">{{ $main_text[11] ?? 'রাজশাহীর সেরা মানের' }}</span>
                            <span class="hero-highlight lp_text_editable get_main_text_12" style="{{ $style['get_style_12'] ?? '' }}">{{ $main_text[12] ?? 'হিমসাগর ও আম্রপালি' }}</span>
                            <span class="lp_text_editable get_main_text_13" style="{{ $style['get_style_13'] ?? '' }}">{{ $main_text[13] ?? 'আম' }}</span>
                        </h2>
                        <p class="fs-5 leading-relaxed text-muted mb-4 font-baloo lp_text_editable get_main_text_14" style="{{ $style['get_style_14'] ?? '' }}">
                            {{ $main_text[14] ?? 'আমাদের নিজস্ব বাগান থেকে সরাসরি আপনার ঘরে। সম্পূর্ণ প্রাকৃতিকভাবে পাকানো, রসালো ও মিষ্টি আমের আসল স্বাদ উপভোগ করুন।' }}
                        </p>
                        <div
                            class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                            <a href="{{ isset($enableEdit) ? 'javascript:void(0)' : '#order' }}" class="btn-mango-primary shadow-lg px-5 py-3">
                                <i class="fa-solid fa-cart-shopping me-2"></i> <span class="lp_text_editable get_main_text_15" style="{{ $style['get_style_15'] ?? '' }}">{{ $main_text[15] ?? 'এখনই অর্ডার করুন' }}</span>
                            </a>
                            <a href="tel:{{ preg_replace('/[^0-9]/', '', $main_text[16] ?? '01732764039') }}" class="btn-mango-secondary px-5 py-3">
                                <i class="fa-solid fa-phone me-2"></i> <span class="lp_text_editable get_main_text_16" style="{{ $style['get_style_16'] ?? '' }}">{{ $main_text[16] ?? '01732764039' }}</span>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 col-12">
                        <div class="hero-img-container text-center lp_image_editable" data-image_id="1">
                            <div class="hero-img-bg"></div>
                            <img src="{{ asset($images[1] ?? 'https://media.istockphoto.com/id/1432601209/photo/ripe-mango-fruits-on-mango-tree-green-foliage-at-the-background.jpg?s=612x612&w=0&k=20&c=2qWTm1kwZsUUzBfPj7AZKpr1ysjzS9335Sa_nKE8caY=') }}"
                                alt="রাজশাহীর বিখ্যাত আম" class="img-fluid hero-img border border-5 border-white">
                            <div class="floating-badge">
                                <i class="fa-solid fa-award text-warning me-1"></i> <span class="lp_text_editable get_main_text_17" style="{{ $style['get_style_17'] ?? '' }}">{{ $main_text[17] ?? 'প্রিমিয়াম গ্রেড' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Media Section & Video Mockup ── -->
    <section class="py-5 px-0 {{ empty($enableEdit) && data_get($section_status, 'section_3') !== 'section_on' ? 'd-none' : '' }}">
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
        <div class="container {{ $section_status['section_3'] ?? '' }}">
            <div class="section-header text-center">
                <span class="section-tag"><i class="fa-solid fa-video me-1"></i> <span class="lp_text_editable get_main_text_18" style="{{ $style['get_style_18'] ?? '' }}">{{ $main_text[18] ?? 'ভিডিও রিভিউ' }}</span></span>
                <h3 class="section-title font-baloo lp_text_editable get_main_text_19" style="{{ $style['get_style_19'] ?? '' }}">{{ $main_text[19] ?? 'ভিডিওতে দেখুন আমাদের আমের বাগান' }}</h3>
            </div>

            <div class="row justify-content-center mt-5">
                <div class="col-lg-10 col-12">
                    <div class="video-mockup lp_video_editable" data-video_id="1">
                        <iframe src="{{ $videos[1] ?? 'https://www.youtube.com/embed/tWPePzWo7_E' }}" title="YouTube video player"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                    <div class="text-center mt-4">
                        <a id="order-btn-top" href="{{ isset($enableEdit) ? 'javascript:void(0)' : '#order' }}"
                            class="btn-mango-primary w-sm-auto px-5 py-3 order-btn shadow-lg">
                            <i class="fa-solid fa-cart-shopping me-2"></i> <span class="lp_text_editable get_main_text_20" style="{{ $style['get_style_20'] ?? '' }}">{{ $main_text[20] ?? 'অর্ডার করুন' }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Redesigned Interactive Price Bands (Pricing Section) ── -->
    <section class="pricing-section {{ empty($enableEdit) && data_get($section_status, 'section_4') !== 'section_on' ? 'd-none' : '' }}">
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
            <div class="section-header text-center mb-5">
                <span class="section-tag"><i class="fa-solid fa-tags me-1"></i> <span class="lp_text_editable get_main_text_21" style="{{ $style['get_style_21'] ?? '' }}">{{ $main_text[21] ?? 'মূল্য তালিকা' }}</span></span>
                <h3 class="section-title font-baloo lp_text_editable get_main_text_22" style="{{ $style['get_style_22'] ?? '' }}">{{ $main_text[22] ?? 'সেরা ও সাশ্রয়ী প্যাকেজ সমূহ' }}</h3>
            </div>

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
                    @endphp

                    <div class="price-card {{ $index === 1 ? 'featured' : '' }}">
                        <div>
                            <div class="pkg-badge {{ $badgeClass }} text-white px-3 py-1 rounded-full" style="display:inline-block;font-weight:700;">{{ $badgeText }}</div>
                            <h4 class="pkg-title">{{ $product->name }}</h4>
                            <p class="pkg-desc">{{ \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 120) }}</p>
                        </div>
                        <div>
                            @if ($isPackage && $activePackages->isNotEmpty())
                                @php $firstPackage = $activePackages->first(); $packagePrice = (float) ($firstPackage->sale_price > 0 ? $firstPackage->sale_price : $firstPackage->price); @endphp
                                <div class="price-wrapper">
                                    <div class="price-original-wrap">পূর্বের মূল্য: <span class="strike-price font-outfit">{{ number_format($firstPackage->price) }} ৳</span></div>
                                    <div class="pkg-price-offer font-outfit">{{ number_format($packagePrice) }} ৳</div>
                                </div>
                            @else
                                <div class="price-wrapper">
                                    <div class="price-original-wrap">পূর্বের মূল্য: <span class="strike-price font-outfit">{{ number_format($regularPrice) }} ৳</span></div>
                                    <div class="pkg-price-offer font-outfit">{{ number_format($normalPrice) }} ৳</div>
                                </div>
                            @endif

                            <a href="{{ isset($enableEdit) ? 'javascript:void(0)' : '#order' }}" class="btn-mango-primary select-plan-btn" data-plan="{{ $index }}">
                                <i class="fa-solid fa-basket-shopping me-2"></i> <span>{{ $isPackage ? 'এই প্যাকেজটি নিন' : ($isCombo ? 'এই কম্বোটি নিন' : 'এখনই অর্ডার করুন') }}</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="price-card">
                        <div class="pkg-badge bg-stone-500 text-white px-3 py-1 rounded-full">SINGLE</div>
                        <h4 class="pkg-title">পণ্য পাওয়া যায়নি</h4>
                        <p class="pkg-desc">এই ল্যান্ডিং পেজের সাথে এখনো কোনো প্রোডাক্ট যুক্ত করা হয়নি।</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ── Benefits & Trust Redesign (Modern Card Lists) ── -->
    <section class="card-list-section {{ empty($enableEdit) && data_get($section_status, 'section_5') !== 'section_on' ? 'd-none' : '' }}">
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
            <div class="row g-4">
                <!-- Column 1: Benefits -->
                <div class="col-lg-6 col-12">
                    <div class="section-header text-center text-lg-start mb-4">
                        <span class="section-tag"><i class="fa-solid fa-shield-heart me-1"></i> <span class="lp_text_editable get_main_text_47" style="{{ $style['get_style_47'] ?? '' }}">{{ $main_text[47] ?? 'উপকারিতা' }}</span></span>
                        <h3 class="section-title font-baloo lp_text_editable get_main_text_48" style="{{ $style['get_style_48'] ?? '' }}">{{ $main_text[48] ?? 'কেন আমাদের আম কিনবেন?' }}</h3>
                    </div>

                    <div class="card-list">
                        <ul class="list-unstyled d-flex flex-column gap-3">
                            @foreach ($subtext_one as $key => $item)
                                <li class="feature-card d-flex align-items-center justify-content-between p-3 bg-white rounded-3 shadow-sm border border-light">
                                    <div class="d-flex align-items-center flex-grow-1">
                                        <div class="icon-circle green me-3"><i class="fa-solid fa-circle-check"></i></div>
                                        <span class="lp_text_editable subtext_one subtext_one_{{ $key }} feature-text flex-grow-1" style="{{ $style['subtext_one_' . $key] ?? '' }}">
                                            {{ $item }}
                                        </span>
                                    </div>
                                    <button class="card_list_delete_button btn btn-link p-0 text-danger ms-2" data-type="1" data-key="{{ $key }}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    </button>
                                </li>
                            @endforeach
                            <button class="card_list_append_button btn btn-sm btn-success mt-2 align-self-start" data-type="1" style="display: {{ isset($enableEdit) ? 'inline-block' : 'none' }}">
                                <i class="fas fa-plus"></i> Add Item
                            </button>
                        </ul>
                    </div>
                </div>

                <!-- Column 2: Trust Points -->
                <div class="col-lg-6 col-12">
                    <div class="section-header text-center text-lg-start mb-4">
                        <span class="section-tag"><i class="fa-solid fa-handshake me-1"></i> <span class="lp_text_editable get_main_text_76" style="{{ $style['get_style_76'] ?? '' }}">{{ $main_text[76] ?? 'আমাদের বিশ্বস্ততা' }}</span></span>
                        <h3 class="section-title font-baloo lp_text_editable get_main_text_77" style="{{ $style['get_style_77'] ?? '' }}">{{ $main_text[77] ?? 'আজরাই শপ উপর কেন আস্থা রাখবেন?' }}</h3>
                    </div>

                    <div class="card-list">
                        <ul class="list-unstyled d-flex flex-column gap-3">
                            @foreach ($subtext_two as $key => $item)
                                <li class="feature-card d-flex align-items-center justify-content-between p-3 bg-white rounded-3 shadow-sm border border-light">
                                    <div class="d-flex align-items-center flex-grow-1">
                                        <div class="icon-circle gold me-3"><i class="fa-solid fa-star"></i></div>
                                        <span class="lp_text_editable subtext_two subtext_two_{{ $key }} feature-text flex-grow-1" style="{{ $style['subtext_two_' . $key] ?? '' }}">
                                            {{ $item }}
                                        </span>
                                    </div>
                                    <button class="card_list_delete_button btn btn-link p-0 text-danger ms-2" data-type="2" data-key="{{ $key }}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    </button>
                                </li>
                            @endforeach
                            <button class="card_list_append_button btn btn-sm btn-warning text-white mt-2 align-self-start" data-type="2" style="display: {{ isset($enableEdit) ? 'inline-block' : 'none' }}">
                                <i class="fas fa-plus"></i> Add Item
                            </button>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Call to Action Urgency Alert Bar ── -->
    <section class="py-4 px-0 {{ empty($enableEdit) && data_get($section_status, 'section_6') !== 'section_on' ? 'd-none' : '' }}">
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
        <div class="container text-center {{ $section_status['section_6'] ?? '' }}">
            <div class="urgency-alert">
                <h2 class="font-baloo fw-bold text-white mb-2 lp_text_editable get_main_text_49" style="{{ $style['get_style_49'] ?? '' }}">{{ $main_text[49] ?? '🎯 অফারটি সীমিত সময়ের জন্য!' }}</h2>
                <p class="fs-5 text-white-50 mb-4 lp_text_editable get_main_text_50" style="{{ $style['get_style_50'] ?? '' }}">{{ $main_text[50] ?? 'আমাদের স্টক দ্রুত ফুরিয়ে যাচ্ছে, এখনই নিচে আপনার পছন্দের প্যাকেজটি সিলেক্ট করে অর্ডার করুন!' }}</p>
                <div class="stock-countdown fw-bold font-outfit mb-4">
                    <i
                        class="fa-solid fa-fire me-2 text-warning animate__animated animate__pulse animate__infinite"></i>
                    <span class="lp_text_editable get_main_text_51" style="{{ $style['get_style_51'] ?? '' }}">{{ $main_text[51] ?? 'আর মাত্র ৯টি স্টক অবশিষ্ট আছে!' }}</span>
                </div>
                <div>
                    <a href="tel:{{ preg_replace('/[^0-9]/', '', $main_text[52] ?? '01732764039') }}" class="btn-mango-primary w-auto px-5 py-3 shadow-lg fs-5">
                        <i class="fa-solid fa-phone me-2"></i> <span class="lp_text_editable get_main_text_52" style="{{ $style['get_style_52'] ?? '' }}">{{ $main_text[52] ?? 'প্রয়োজনে কল করুন: 01732764039' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- GALLERY -->
    <section class="py-5 py-lg-6 bg-white position-relative overflow-hidden {{ empty($enableEdit) && data_get($section_status, 'section_7') !== 'section_on' ? 'd-none' : '' }}" id="gallery">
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
        <div class="container {{ $section_status['section_7'] ?? '' }}">
            <div class="text-center mb-4 mb-lg-5">
                <div class="lp_text_editable get_main_text_60" style="display:inline-block;padding:8px 16px;border-radius:999px;background:#fff3cd;color:#8a5a00;font-weight:700;">
                    {{ $main_text[60] ?? 'Gallery' }}
                </div>
                <h2 class="font-baloo fw-bold mt-3 lp_text_editable get_main_text_61" style="{{ $style['get_style_61'] ?? '' }}">
                    {{ $main_text[61] ?? 'বাগানের ছবিতে আমাদের গল্প' }}
                </h2>
                <p class="text-muted mx-auto lp_text_editable get_main_text_62" style="max-width:720px;{{ $style['get_style_62'] ?? '' }}">
                    {{ $main_text[62] ?? 'প্রতিটি ছবি সরাসরি বাগান, সংগ্রহ এবং প্যাকেজিংয়ের অভিজ্ঞতা দেখায়।' }}
                </p>
            </div>

            <div class="row g-3 g-lg-4 align-items-stretch">
                <div class="col-lg-6">
                    <div class="lp_image_editable position-relative rounded-4 overflow-hidden shadow-lg h-100" data-image_id="3" style="min-height: 520px;">
                        <img src="{{ $images[3] ?? $images[1] ?? 'landing-page/landing-page-1/images/hero.jpg' }}" alt="Gallery image 1" style="width:100%;height:100%;object-fit:cover;">
                        <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background:linear-gradient(180deg, transparent, rgba(0,0,0,.78));">
                            <div class="text-white">
                                <div class="small text-uppercase opacity-75 lp_text_editable get_main_text_63" style="{{ $style['get_style_63'] ?? '' }}">
                                    {{ $main_text[63] ?? 'Fresh harvest' }}
                                </div>
                                <h4 class="mb-0 mt-2 lp_text_editable get_main_text_64" style="{{ $style['get_style_64'] ?? '' }}">
                                    {{ $main_text[64] ?? 'সকালের তাজা সংগ্রহ' }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3 g-lg-4 h-100">
                        <div class="col-6">
                            <div class="lp_image_editable position-relative rounded-4 overflow-hidden shadow h-100" data-image_id="4" style="min-height: 250px;">
                                <img src="{{ $images[4] ?? $images[1] ?? 'landing-page/landing-page-1/images/hero.jpg' }}" alt="Gallery image 2" style="width:100%;height:100%;object-fit:cover;">
                                <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background:linear-gradient(180deg, transparent, rgba(0,0,0,.8));">
                                    <span class="text-white fw-semibold lp_text_editable get_main_text_65" style="{{ $style['get_style_65'] ?? '' }}">{{ $main_text[65] ?? 'বাছাইকৃত প্যাকিং' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="lp_image_editable position-relative rounded-4 overflow-hidden shadow h-100" data-image_id="5" style="min-height: 250px;">
                                <img src="{{ $images[5] ?? $images[1] ?? 'landing-page/landing-page-1/images/hero.jpg' }}" alt="Gallery image 3" style="width:100%;height:100%;object-fit:cover;">
                                <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background:linear-gradient(180deg, transparent, rgba(0,0,0,.8));">
                                    <span class="text-white fw-semibold lp_text_editable get_main_text_66" style="{{ $style['get_style_66'] ?? '' }}">{{ $main_text[66] ?? 'উৎপাদন থেকে শিপমেন্ট' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="lp_image_editable position-relative rounded-4 overflow-hidden shadow h-100" data-image_id="6" style="min-height: 240px;">
                                <img src="{{ $images[6] ?? $images[1] ?? 'landing-page/landing-page-1/images/hero.jpg' }}" alt="Gallery image 4" style="width:100%;height:100%;object-fit:cover;">
                                <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background:linear-gradient(180deg, transparent, rgba(0,0,0,.78));">
                                    <span class="text-white fw-semibold fs-5 lp_text_editable get_main_text_67" style="{{ $style['get_style_67'] ?? '' }}">{{ $main_text[67] ?? 'গ্রাহকের হাতে পৌঁছানোর আগে শেষ চেক' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ORDER SECTION START --}}
    @php
        $theme = [
            'primary' => 'amber',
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

    <!-- ── Modernized Footer ── -->
    <footer class="footer text-center">
        <div class="container">
            <p class="mb-2 font-baloo fw-semibold text-white">আজরাই শপ | প্রিমিয়াম প্রাকৃতিক পণ্য সরবরাহকারী</p>
            <p class="mb-0 text-white-50 fs-7">Copyright &copy; 2026. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('landing-page/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('landing-page/assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Checkout Logic -->
    <script>
        const lpCartItems = {!! json_encode(array_values($cartItems)) !!};
        let lpActive = 0;
        const lpQtys  = lpCartItems.map(() => 1);
        const lpCards = document.querySelectorAll('.product-radio-card');

        function lpFmt(n) { return n.toLocaleString('en-IN') + '৳'; }
        function lpNumToBn(n) {
            const bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
            return String(n).replace(/[0-9]/g, d => bn[d]);
        }

        function lpUpdate() {
            const item  = lpCartItems[lpActive];
            const q     = lpQtys[lpActive];
            const total = item.price * q;
            const nameEl = document.querySelector('.selected-product-name');
            const qtyEl  = document.querySelector('.selected-product-qty');
            const subEl  = document.querySelector('.selected-product-subtotal');
            const totEl  = document.querySelector('.selected-product-total');
            const btnEl  = document.querySelector('.selected-product-btn-total');
            if (nameEl) nameEl.textContent = item.name;
            if (qtyEl)  qtyEl.textContent  = lpNumToBn(q) + 'টি';
            if (subEl)  subEl.textContent  = lpFmt(total);
            if (totEl)  totEl.textContent  = lpFmt(total);
            if (btnEl)  btnEl.textContent  = lpFmt(total);
        }

        function lpSetActive(i) {
            lpActive = i;
            lpCards.forEach((c, idx) => c.classList.toggle('active', idx === i));
            lpUpdate();
        }

        lpCards.forEach((c, i) => c.addEventListener('click', () => lpSetActive(i)));

        document.querySelectorAll('.product-radio-list .qty-minus').forEach((btn, i) => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                if (lpQtys[i] > 1) {
                    lpQtys[i]--;
                    btn.nextElementSibling.textContent = lpQtys[i];
                    if (i === lpActive) lpUpdate();
                }
            });
        });

        document.querySelectorAll('.product-radio-list .qty-plus').forEach((btn, i) => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                lpQtys[i]++;
                btn.previousElementSibling.textContent = lpQtys[i];
                if (i === lpActive) lpUpdate();
            });
        });

        // Plan buttons from pricing/features sections
        document.querySelectorAll('.select-plan-btn').forEach(b => {
            b.addEventListener('click', () => {
                const idx = parseInt(b.dataset.plan);
                if (!isNaN(idx) && idx < lpCartItems.length) {
                    lpSetActive(idx);
                    const co = document.getElementById('checkout');
                    if (co) co.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        const lpConfirmBtn = document.querySelector('.btn-confirm-checkout');
        if (lpConfirmBtn) {
            lpConfirmBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const nameEl    = document.getElementById('cname');
                const addressEl = document.getElementById('caddress');
                const phoneEl   = document.getElementById('cphone');
                const name    = nameEl ? nameEl.value.trim() : '';
                const address = addressEl ? addressEl.value.trim() : '';
                const phone   = phoneEl ? phoneEl.value.trim() : '';

                if (!name)   { alert('আপনার সম্পূর্ণ নাম লিখুন।'); if (nameEl) nameEl.focus(); return; }
                if (!address || address.length < 10) { alert('আপনার ঠিকানা কমপক্ষে ১০ অক্ষরের হতে হবে।'); if (addressEl) addressEl.focus(); return; }
                const pReg = /^01[3-9]\d{8}$/;
                if (!pReg.test(phone)) { alert('সঠিক ১১ সংখ্যার মোবাইল নাম্বার লিখুন।'); if (phoneEl) phoneEl.focus(); return; }

                const item = lpCartItems[lpActive];
                const q    = lpQtys[lpActive];
                if (!item.product_id || item.product_id == 0) { alert('কোনো পণ্য পাওয়া যায়নি।'); return; }

                const btn      = this;
                const origHtml = btn.innerHTML;
                btn.innerHTML  = '<i class="fa-solid fa-spinner fa-spin"></i> প্রসেসিং হচ্ছে...';
                btn.disabled   = true;

                $.ajax({
                    url:  "{{ route('landing.add-to-cart') }}",
                    type: 'POST',
                    data: {
                        _token:     "{{ csrf_token() }}",
                        id:         item.product_id,
                        qty:        q,
                        package_id: item.package_id || ''
                    },
                    success: function(res) {
                        if (res.success) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = "{{ route('landing.place-order') }}";
                            form.innerHTML =
                                '<input name="_token" type="hidden" value="{{ csrf_token() }}">' +
                                '<input name="customer_name"    type="hidden" value="' + name    + '">' +
                                '<input name="customer_address" type="hidden" value="' + address + '">' +
                                '<input name="customer_phone"   type="hidden" value="' + phone   + '">' +
                                '<input name="shipping_method"  type="hidden" value="{{ $shippingCost->first()->id ?? '' }}">' +
                                '<input name="payment_method"   type="hidden" value="cod">';
                            document.body.appendChild(form);
                            form.submit();
                        } else {
                            alert(res.message || 'কার্টে পণ্য যোগ করতে ব্যর্থ।');
                            btn.innerHTML = origHtml;
                            btn.disabled  = false;
                        }
                    },
                    error: function() {
                        alert('একটি ত্রুটি ঘটেছে। আবার চেষ্টা করুন।');
                        btn.innerHTML = origHtml;
                        btn.disabled  = false;
                    }
                });
            });
        }

        lpUpdate();
    </script>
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

                let activeEditableElement = null;

                // Close all editors
                function closeAllEditors() {
                    $('.lp_text_editable').removeClass('editing-active')
                        .css('border', '1px dashed #aaaaaab3')
                        .prop('contenteditable', false)
                        .find('.text_editor').remove();
                    $('.text_editor').remove(); // Remove from body
                    $('.editor_card').removeClass('show');
                    activeEditableElement = null;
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
                            if (activeEditableElement && activeEditableElement.length) {
                                activeEditableElement.css('color', color.toHexString());
                            }
                        }
                    });

                    $('.text_editor').find('.bg_color_picker').spectrum({
                        preferredFormat: "hex",
                        showInput: true,
                        showAlpha: true,
                        allowEmpty: false,
                        color: element.css('background-color') || '#ffffff',
                        change: function(color) {
                            if (activeEditableElement && activeEditableElement.length) {
                                activeEditableElement.css('background-color', color.toHexString());
                            }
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
                    activeEditableElement = element;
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
                    const element = activeEditableElement && activeEditableElement.length
                        ? activeEditableElement
                        : $('.lp_text_editable.editing-active').first();

                    if (!element.length) return;

                    element.css('font-size', size + 'px');
                    $(this).closest('.text_editor').find('.font_size').text(size);
                    $('.editor_card').removeClass('show');
                });

                // Toggle text styles
                $(document).on('click', '.font-bold, .font-italic, .font-underline', function(e) {
                    e.stopPropagation();
                    const style = $(this).data('style');
                    const element = activeEditableElement && activeEditableElement.length
                        ? activeEditableElement
                        : $('.lp_text_editable.editing-active').first();

                    if (!element.length) return;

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
                    const list = $(this).closest('.card-list').find('ul');
                    const itemCount = list.find('li').length;
                    const listType = type == 1 ? 'subtext_one' : 'subtext_two';

                    const newItem = `
                        <li class="feature-card d-flex align-items-center justify-content-between p-3 bg-white rounded-3 shadow-sm border border-light">
                            <div class="d-flex align-items-center flex-grow-1">
                                <div class="icon-circle ${type == 1 ? 'green' : 'gold'} me-3">
                                    <i class="fa-solid ${type == 1 ? 'fa-circle-check' : 'fa-star'}"></i>
                                </div>
                                <span class="lp_text_editable ${listType} ${listType}_${itemCount} feature-text flex-grow-1" style="">
                                    New item ${itemCount + 1}
                                </span>
                            </div>
                            <button class="card_list_delete_button btn btn-link p-0 text-danger ms-2" data-type="${type}" data-key="${itemCount}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 6l-12 12" />
                                    <path d="M6 6l12 12" />
                                </svg>
                            </button>
                        </li>
                    `;

                    $(this).before(newItem);
                    // toastr.success('Item added!');
                });

                $(document).on('click', '.card_list_delete_button', function(e) {
                    e.stopPropagation();
                    if (confirm('Delete this item?')) {
                        $(this).closest('li').remove();
                        // toastr.success('Item deleted!');
                    }
                });

                // ================ SECTION TOGGLES ================
                $(document).on('change', '.section_switch', function() {
                    const section = $(this).data('section');
                    const isChecked = $(this).is(':checked');
                    const parent = $(this).closest('section, .top-notice-bar');
                    const container = parent.find('.container');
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

                    // Prevent image modal opening when clicking overlay text during edit mode
                    $(document).on('click', '.lp_image_editable .lp_text_editable', function(e){
                        e.stopPropagation();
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
