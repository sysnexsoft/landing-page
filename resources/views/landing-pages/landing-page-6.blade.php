<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Landing Page</title>
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/spectrum.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Hind+Siliguri:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('landing-page/landing-page-6/assets/css/style.css') }}">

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
    <style>
        /* IMAGE WITH DESC */
        .image-with-desc {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, .28), transparent 34%),
                radial-gradient(circle at bottom right, rgba(47, 122, 69, .22), transparent 42%),
                linear-gradient(180deg, #FFF7DC 0%, #E8C97A 100%);
            padding: clamp(48px, 6vw, 88px) 0
        }

        .image-with-desc-container {
            position: relative;
            z-index: 1;
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .image-with-desc .row {
            align-items: center
        }

        .image-with-desc .row+.row {
            margin-top: clamp(24px, 4vw, 48px)
        }

        .image-with-desc .img-wrapper {
            position: relative;
            aspect-ratio: 4 / 3;
            border-radius: 24px;
            overflow: hidden;
            background: linear-gradient(180deg, #FFFDF7 0%, #FFF0BF 100%);
            border: 1px solid rgba(227, 154, 31, .14);
            box-shadow: 0 18px 50px rgba(91, 58, 30, .22)
        }

        .image-with-desc .img-wrapper::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .22);
            pointer-events: none;
            z-index: 1
        }

        .image-with-desc .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            display: block;
            padding: 14px;
            background: linear-gradient(180deg, rgba(255, 255, 255, .35), rgba(255, 248, 223, .7))
        }

        .image-with-desc .desc-wrapper {
            color: rgba(58, 37, 24, .86)
        }

        .image-with-desc .desc-wrapper .sec-h,
        .image-with-desc .desc-wrapper p {
            color: #3A2518
        }

        .image-with-desc .desc-wrapper p {
            font-size: .96rem;
            line-height: 1.8;
            color: rgba(58, 37, 24, .72);
            max-width: 540px
        }

        .image-with-desc .desc-wrapper .sec-h {
            margin-bottom: 12px
        }

        @media (max-width: 991.98px) {
            .image-with-desc .col-lg-6+.col-lg-6 {
                margin-top: 18px
            }
        }

        @media (max-width: 767.98px) {
            .image-with-desc {
                padding: 40px 0
            }

            .image-with-desc .img-wrapper {
                aspect-ratio: 1 / 1;
                border-radius: 18px;
                box-shadow: 0 12px 30px rgba(91, 58, 30, .18)
            }

            .image-with-desc .img-wrapper img {
                padding: 10px
            }

            .image-with-desc .desc-wrapper p {
                font-size: .93rem
            }
        }
    </style>

</head>

<body>
    @php
        $content = json_decode($landingPage->content ?? '[]', true);
        $style = json_decode($landingPage->style ?? '[]', true);

        $main_text = $content['main_text'] ?? [];

        // If no main_text provided, populate with Bengali demo/example strings for the editor preview
        if (empty($main_text)) {
            $main_text = [];
            $defaults = [
                0 => 'FreshBD',
                1 => '🚚 সারাদেশে ডেলিভারি',
                2 => '💰 Cash on Delivery',
                3 => '🌿 কেমিক্যাল মুক্ত · প্রাকৃতিকভাবে পাকানো',
                4 => 'আজরাই শপ',
                9 => 'বিশেষ অফার',
                10 => 'আপনার পছন্দের পণ্য',
                21 => 'মূল্য তালিকা',
                22 => 'সেরা প্যাকেজ সমূহ',
                26 => 'অবিশ্বাস্য ছাড় চলছে',
                27 => 'আমাদের সংগ্রহ',
                28 => 'দেখুন এবং বিশ্বাস করুন',
                39 => 'অর্ডার করুন এখন',
                40 => 'দ্রুত ডেলিভারি',
                49 => 'অফার সীমিত সময়ের জন্য',
                50 => 'স্টক দ্রুত ফুরিয়ে যাচ্ছে',
                51 => 'মাত্র কিছু স্টক অবশিষ্ট',
                60 => 'গ্যালারি',
                61 => 'পণ্যের ঝলক',
                62 => 'প্রতিটি ছবি আমাদের সংগ্রহ ও প্যাকেজিং প্রদর্শন করে।',
                78 => 'কপিরাইট © 2026 FreshBD',
                80 => '01732764039',
                81 => 'অর্ডার করুন — Cash on Delivery',
            ];
            foreach ($defaults as $k => $v) {
                $main_text[$k] = $v;
            }
        }

        $subtext_one = $content['subtext_one'] ?? [];

        $subtext_two = $content['subtext_two'] ?? [];
        $subtext_three = $content['subtext_three'] ?? [
            'ডেনিম ফেব্রিক ১০০% কটন টুইল বা স্টেচ টুইল দিয়ে তৈরি হয়।',
            'সহজে ভাঁজ পড়ে না। ফলে আয়রনের ঝামেলা ছাড়াই পরা যায়।',
            'ডেনিম ফেব্রিক দিয়ে তৈরি পোশাক অনেকদিন ব্যবহার করা যায়।',
        ];
        $subtext_four = $content['subtext_four'] ?? [
            'Spandax- 2%',
            'জিন্স বারবার ধোয়ার প্রয়োজন হয় না।',
            'ডেনিম ফেব্রিক ১০০% কটন টুইল বা স্টেচ টুইল দিয়ে তৈরি হয়।',
        ];

        $videos = $content['videos'] ?? [
            1 => 'https://www.youtube.com/watch?v=Ak6BNwpM_q4',
            2 => 'https://www.youtube.com/embed/4w2PmVFegC8',
        ];

        $images = $content['images'] ?? [
            1 => 'landing-page/landing-page-6/assets/images/bg.png',
            2 => 'landing-page/landing-page-6/assets/images/p1.webp',
            3 => 'landing-page/landing-page-6/assets/images/p2.webp',
            4 => 'landing-page/landing-page-6/assets/images/p3.webp',
            5 => 'landing-page/landing-page-6/assets/images/p4.webp',
            6 => 'landing-page/landing-page-6/assets/images/p5.webp',
            7 => 'landing-page/landing-page-6/assets/images/p6.webp',
            8 => 'landing-page/landing-page-6/assets/images/p1.webp',
            9 => 'landing-page/landing-page-6/assets/images/p2.webp',
            10 => 'landing-page/landing-page-6/assets/images/p3.webp',
            11 => 'landing-page/landing-page-6/assets/images/p4.webp',
            12 => 'landing-page/landing-page-6/assets/images/p5.webp',
            13 => 'landing-page/landing-page-6/assets/images/p6.webp',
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
            'section_10' => 'section_on',
            'section_11' => 'section_on',
            'section_12' => 'section_on',
            'section_13' => 'section_on',
        ];

        // Build dynamic selectable cart items from assigned products and packages
        $cartItems = [
            [
                'product_id' => 1,
                'package_id' => null,
                'name' => 'হিমসাগর আম - ১ মণ',
                'price' => 2400,
                'image' => 'https://images.pexels.com/photos/30893290/pexels-photo-30893290.jpeg',
                'type' => 'single',
            ],
            [
                'product_id' => 1,
                'package_id' => 1,
                'name' => 'হিমসাগর আম - ১ মণ (২০% ছাড়)',
                'price' => 2000,
                'image' => 'https://images.pexels.com/photos/16038612/pexels-photo-16038612.jpeg',
                'type' => 'package',
            ],
            [
                'product_id' => 1,
                'package_id' => 2,
                'name' => 'হিমসাগর আম - ২ মণ (২৫% ছাড়)',
                'price' => 3600,
                'image' => 'https://images.pexels.com/photos/30895400/pexels-photo-30895400.jpeg',
                'type' => 'package',
            ],
            [
                'product_id' => 1,
                'package_id' => 3,
                'name' => 'হিমসাগর আম - ৩ মণ (৩০% ছাড়)',
                'price' => 4800,
                'image' => 'https://images.pexels.com/photos/33079558/pexels-photo-33079558.jpeg',
                'type' => 'package',
            ],
        ];
        // foreach ($products ?? collect([]) as $product) {
        //     $activePackages = $product->productPackages ? $product->productPackages->where('status', 1) : collect([]);
        //     if ($activePackages->count() > 0) {
        //         foreach ($activePackages as $pkg) {
        //             $pkgPrice = $pkg->sale_price > 0 ? (float) $pkg->sale_price : (float) $pkg->price;
        //             $cartItems[] = [
        //                 'product_id' => $product->id,
        //                 'package_id' => $pkg->id,
        //                 'name' => $pkg->name,
        //                 'price' => $pkgPrice,
        //                 'image' => $pkg->image ?? ($product->get_thumb->image ?? ''),
        //                 'type' => 'package',
        //             ];
        //         }
        //     } else {
        //         $basePrice =
        //             $product->sale_price > 0
        //                 ? (float) $product->sale_price
        //                 : (float) ($product->regular_price ?? ($product->price ?? 0));
        //         $cartItems[] = [
        //             'product_id' => $product->id,
        //             'package_id' => null,
        //             'name' => $product->name,
        //             'price' => $basePrice,
        //             'image' => $product->get_thumb->image ?? '',
        //             'type' => 'single',
        //         ];
        //     }
        // }
        // if (empty($cartItems)) {
        //     $cartItems[] = [
        //         'product_id' => 0,
        //         'package_id' => null,
        //         'name' => 'পণ্য পাওয়া যায়নি',
        //         'price' => 0,
        //         'image' => '',
        //         'type' => 'single',
        //     ];
        // }
    @endphp


    {{-- <section
        class="section-one {{ empty($enableEdit) && data_get($section_status, 'section_1') !== 'section_on' ? 'd-none' : '' }}">
        <div class="section-off-on-buttons">
            <input type="checkbox" name="section_one" class="section_switch" hidden="hidden" data-section="1"
                id="section_one_switch" {{ ($section_status['section_1'] ?? '') == 'section_on' ? 'checked' : '' }}>
            <label class="switch" for="section_one_switch"></label>
            <div class="section-count">
                <span>1</span>
            </div>
        </div>
        <div class="section-wrapper {{ $section_status['section_1'] ?? '' }}">
            <div class="image lp_image_editable" data-image_id="1">
                <img src="{{ asset($images[1] ?? '') }}" alt="">
            </div>
        </div>
    </section>

    <section
        class=" {{ empty($enableEdit) && data_get($section_status, 'section_2') !== 'section_on' ? 'd-none' : '' }}">
        <div class="section-off-on-buttons">
            <input type="checkbox" name="section_two" class="section_switch" hidden="hidden" data-section="2"
                id="section_two_switch" {{ ($section_status['section_2'] ?? '') == 'section_on' ? 'checked' : '' }}>
            <label class="switch" for="section_two_switch"></label>
            <div class="section-count">
                <span>2</span>
            </div>
        </div>
        <div class="container {{ $section_status['section_2'] ?? '' }} mt-5">
            <div class="row ">
                <div class="col-md-6 col-12 mx-auto lp_video_editable" data-video_id="1">
                    <iframe src="{{ str_replace('watch?v=', 'embed/', $videos[1]) }}" class="section_one_video"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section> --}}

    <div
        class="top-notice-bar {{ empty($enableEdit) && data_get($section_status, 'section_1') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_one" class="section_switch" hidden="hidden" data-section="1"
                    id="section_one_switch"
                    {{ ($section_status['section_1'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_one_switch"></label>
                <div class="section-count">
                    <span>1</span>
                </div>
            </div>
        @endif
        <div class="topbar {{ $section_status['section_1'] ?? '' }}">
            <span class="lp_text_editable get_main_text_1"
                style="{{ $style['get_style_1'] ?? '' }}">{{ $main_text[1] ?? '🚚 সারাদেশে ডেলিভারি' }}</span>
            <span class="lp_text_editable get_main_text_2"
                style="{{ $style['get_style_2'] ?? '' }}">{{ $main_text[2] ?? '💰 Cash on Delivery' }}</span>
            <span class="lp_text_editable get_main_text_3"
                style="{{ $style['get_style_3'] ?? '' }}">{{ $main_text[3] ?? '🌿 কেমিক্যাল মুক্ত · প্রাকৃতিকভাবে পাকানো' }}</span>
        </div>
    </div>

    <section
        class="site-nav-sec {{ empty($enableEdit) && data_get($section_status, 'section_2') !== 'section_on' ? 'd-none' : '' }}"
        style="outline: none; padding: 0;">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_two" class="section_switch" hidden="hidden" data-section="2"
                    id="section_two_switch"
                    {{ ($section_status['section_2'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_two_switch"></label>
                <div class="section-count">
                    <span>2</span>
                </div>
            </div>
        @endif
        <header class="site-nav {{ $section_status['section_2'] ?? '' }}">
            <div class="nav-inner">
                <a href="#" class="brand"><span class="lp_text_editable get_main_text_0"
                        style="{{ $style['get_style_0'] ?? '' }}">{{ $main_text[0] ?? 'FreshBD' }}</span></a>
                <div class="nav-right">
                    <a href="tel:{{ $main_text[4] ?? '01700000000' }}" class="nav-phone d-none d-md-flex"><i
                            class="fas fa-phone-alt"></i> <span class="lp_text_editable get_main_text_4"
                            style="{{ $style['get_style_4'] ?? '' }}">{{ $main_text[4] ?? '01700-000000' }}</span></a>
                    <a href="#order-sec" class="btn-nav"><span class="lp_text_editable get_main_text_5"
                            style="{{ $style['get_style_5'] ?? '' }}">{{ $main_text[5] ?? 'অর্ডার করুন' }}</span></a>
                </div>
            </div>
        </header>
    </section>

    <!-- HERO -->
    <section
        class="hero {{ empty($enableEdit) && data_get($section_status, 'section_3') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_three" class="section_switch" hidden="hidden" data-section="3"
                    id="section_three_switch"
                    {{ ($section_status['section_3'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_three_switch"></label>
                <div class="section-count">
                    <span>3</span>
                </div>
            </div>
        @endif
        <div class="hero-grid {{ $section_status['section_3'] ?? '' }}">
            <div class="hero-content">
                <div class="hero-label"><i class="fas fa-circle" style="font-size:.4rem;color:#5cb85c;"></i> <span
                        class="lp_text_editable get_main_text_6"
                        style="{{ $style['get_style_6'] ?? '' }}">{{ $main_text[6] ?? 'সিজনাল স্পেশাল · সীমিত স্টক' }}</span>
                </div>
                <h1 class="hero-title">
                    <span class="lp_text_editable get_main_text_7"
                        style="{{ $style['get_style_7'] ?? '' }}">{{ $main_text[7] ?? 'রাজশাহীর সেরা' }}</span><br />
                    <span class="lp_text_editable get_main_text_8"
                        style="{{ $style['get_style_8'] ?? '' }}">{{ $main_text[8] ?? 'হিমসাগর আম' }}</span><br />
                    <span class="lp_text_editable get_main_text_9"
                        style="{{ $style['get_style_9'] ?? '' }}">{{ $main_text[9] ?? 'এখন আপনার দরজায়' }}</span>
                </h1>
                <p class="hero-sub"><span class="lp_text_editable get_main_text_10"
                        style="{{ $style['get_style_10'] ?? '' }}">{{ $main_text[10] ?? 'গাছে পাকানো, রাসায়নিক মুক্ত আম। সরাসরি রাজশাহীর বাগান থেকে। আজ অর্ডার করুন, কাল পাবেন।' }}</span>
                </p>
                <div class="hero-price">
                    <div>
                        <div class="price-old"><span class="lp_text_editable get_main_text_11"
                                style="{{ $style['get_style_11'] ?? '' }}">{{ $main_text[11] ?? '৳ ৩,০০০/মণ' }}</span>
                        </div>
                        <div class="price-now"><span class="lp_text_editable get_main_text_12"
                                style="{{ $style['get_style_12'] ?? '' }}">{{ $main_text[12] ?? '৳ ২,৪০০' }}</span>
                        </div>
                    </div>
                    <div class="badge-save"><span class="lp_text_editable get_main_text_13"
                            style="{{ $style['get_style_13'] ?? '' }}">{{ $main_text[13] ?? '২০% ছাড়' }}</span>
                    </div>
                </div>
                <div class="hero-ctas">
                    <a href="#products" class="btn-p"><i class="fas fa-box-open"></i> <span
                            class="lp_text_editable get_main_text_14"
                            style="{{ $style['get_style_14'] ?? '' }}">{{ $main_text[14] ?? 'প্যাকেজ দেখুন' }}</span></a>
                    <a href="https://wa.me/{{ $main_text[15] ?? '8801700000000' }}" target="_blank"
                        class="btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                </div>
                <div class="hero-trust">
                    <div class="ht-item"><i class="fas fa-shield-alt"></i> <span
                            class="lp_text_editable get_main_text_16"
                            style="{{ $style['get_style_16'] ?? '' }}">{{ $main_text[16] ?? 'Cash on Delivery' }}</span>
                    </div>
                    <div class="ht-item"><i class="fas fa-undo"></i> <span class="lp_text_editable get_main_text_17"
                            style="{{ $style['get_style_17'] ?? '' }}">{{ $main_text[17] ?? 'রিটার্ন গ্যারান্টি' }}</span>
                    </div>
                    <div class="ht-item"><i class="fas fa-leaf"></i> <span class="lp_text_editable get_main_text_18"
                            style="{{ $style['get_style_18'] ?? '' }}">{{ $main_text[18] ?? 'কেমিক্যাল মুক্ত' }}</span>
                    </div>
                </div>
            </div>
            <div class="hero-img-side lp_image_editable" data-image_id="1">
                <img src="{{ asset($images[1] ?? 'landing-page/landing-page-6/assets/images/bg.png') }}"
                    alt="hero" />
                <div class="hero-badge-float">
                    <div class="hbf-icon"><i class="fas fa-star"></i></div>
                    <div class="hbf-icon-text"><strong><span class="lp_text_editable get_main_text_19"
                                style="{{ $style['get_style_19'] ?? '' }}">{{ $main_text[19] ?? '৪.৮ / ৫ রেটিং' }}</span></strong><span
                            class="lp_text_editable get_main_text_20"
                            style="{{ $style['get_style_20'] ?? '' }}">{{ $main_text[20] ?? '৫০০০+ সন্তুষ্ট গ্রাহক' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        class="urgency-sec {{ empty($enableEdit) && data_get($section_status, 'section_4') !== 'section_on' ? 'd-none' : '' }}"
        style="outline: none; padding: 0;">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_four" class="section_switch" hidden="hidden" data-section="4"
                    id="section_four_switch"
                    {{ ($section_status['section_4'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_four_switch"></label>
                <div class="section-count">
                    <span>4</span>
                </div>
            </div>
        @endif
        <div class="urgency {{ $section_status['section_4'] ?? '' }}">
            <i class="fas fa-fire-alt"></i> <span class="lp_text_editable get_main_text_26"
                style="{{ $style['get_style_26'] ?? '' }}">{{ $main_text[26] ?? 'মাত্র ১৮৪ মণ স্টক বাকি! ৬৮% বিক্রি হয়ে গেছে — আজই অর্ডার দিন!' }}</span>
            <span class="u-bar"><span class="u-fill"></span></span>
        </div>
    </section>

    <!-- GALLERY -->
    <section
        class="sec sec-alt {{ empty($enableEdit) && data_get($section_status, 'section_5') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_five" class="section_switch" hidden="hidden" data-section="5"
                    id="section_five_switch"
                    {{ ($section_status['section_5'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_five_switch"></label>
                <div class="section-count">
                    <span>5</span>
                </div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_5'] ?? '' }}">
            <div class="eyebrow"><span class="lp_text_editable get_main_text_27"
                    style="{{ $style['get_style_27'] ?? '' }}">{{ $main_text[27] ?? 'আমাদের বাগান থেকে' }}</span>
            </div>
            <h2 class="stitle"><span class="lp_text_editable get_main_text_28"
                    style="{{ $style['get_style_28'] ?? '' }}">{{ $main_text[28] ?? 'সরাসরি দেখুন, তারপর কিনুন' }}</span>
            </h2>
            <div class="gallery">
                <div class="lp_image_editable" data-image_id="2"><img
                        src="{{ asset($images[2] ?? 'landing-page/landing-page-6/assets/images/p1.webp') }}"
                        alt="gallery 1" /></div>
                <div class="lp_image_editable" data-image_id="3"><img
                        src="{{ asset($images[3] ?? 'landing-page/landing-page-6/assets/images/p2.webp') }}"
                        alt="gallery 2" /></div>
                <div class="lp_image_editable" data-image_id="4"><img
                        src="{{ asset($images[4] ?? 'landing-page/landing-page-6/assets/images/p3.webp') }}"
                        alt="gallery 3" /></div>
                <div class="lp_image_editable" data-image_id="5"><img
                        src="{{ asset($images[5] ?? 'landing-page/landing-page-6/assets/images/p4.webp') }}"
                        alt="gallery 4" /></div>
                <div class="lp_image_editable" data-image_id="6"><img
                        src="{{ asset($images[6] ?? 'landing-page/landing-page-6/assets/images/p5.webp') }}"
                        alt="gallery 5" /></div>
            </div>
        </div>
    </section>

    <!-- PRODUCT CARDS -->
    <section
        class="sec {{ empty($enableEdit) && data_get($section_status, 'section_6') !== 'section_on' ? 'd-none' : '' }}"
        id="products">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_six" class="section_switch" hidden="hidden" data-section="6"
                    id="section_six_switch"
                    {{ ($section_status['section_6'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_six_switch"></label>
                <div class="section-count">
                    <span>6</span>
                </div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_6'] ?? '' }}">
            <div class="eyebrow"><span class="lp_text_editable get_main_text_21"
                    style="{{ $style['get_style_21'] ?? '' }}">{{ $main_text[21] ?? 'প্যাকেজ বেছে নিন' }}</span>
            </div>
            <h2 class="stitle"><span class="lp_text_editable get_main_text_22"
                    style="{{ $style['get_style_22'] ?? '' }}">{{ $main_text[22] ?? 'আপনার পছন্দ অনুযায়ী প্যাকেজ সিলেক্ট করুন' }}</span>
            </h2>
            <p class="sdesc">কার্ডে ক্লিক করুন — স্বয়ংক্রিয়ভাবে নিচের অর্ডার ফর্মে চলে যাবে।</p>
            <div class="prod-grid">
                @forelse ($cartItems as $idx => $item)
                    <div class="prod-card {{ $idx === 0 ? 'active' : '' }}" data-idx="{{ $idx }}"
                        data-name="{{ $item['name'] ?? '' }}" data-price="{{ $item['price'] ?? 0 }}"
                        data-product_id="{{ $item['product_id'] ?? 0 }}"
                        data-package_id="{{ $item['package_id'] ?? '' }}"
                        data-img="{{ asset($item['image'] ?? '') }}">
                        <img src="{{ asset($item['image'] ?? '') }}" alt="{{ $item['name'] ?? '' }}" />
                        @if ($idx === 1)
                            <div class="pop-badge">সবচেয়ে জনপ্রিয়</div>
                        @endif
                        <div class="chk"><i class="fas fa-check"></i></div>
                        <div class="pc-body">
                            <div class="pc-name">{{ $item['name'] ?? '' }}</div>
                            <div class="pc-price"><span class="pnew">৳
                                    {{ number_format($item['price'] ?? 0) }}</span></div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">কোনো পণ্য পাওয়া যায়নি।</p>
                @endforelse
            </div>
            <p class="sel-hint"><i class="fas fa-hand-pointer"></i> কার্ডে ক্লিক করুন → নিচের ফর্মে প্যাকেজ সেট হায়়ে
                যাবে</p>
        </div>
    </section>



    <!-- VIDEO -->
    <section
        class="vid-sec {{ empty($enableEdit) && data_get($section_status, 'section_7') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_seven" class="section_switch" hidden="hidden" data-section="7"
                    id="section_seven_switch"
                    {{ ($section_status['section_7'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_seven_switch"></label>
                <div class="section-count">
                    <span>7</span>
                </div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_7'] ?? '' }}">
            <div style="text-align:center;margin-bottom:30px;">
                <div class="eyebrow" style="color:rgba(255,255,255,.5)"><span
                        class="lp_text_editable get_main_text_23"
                        style="{{ $style['get_style_23'] ?? '' }}">{{ $main_text[23] ?? 'আমাদের বাগান' }}</span>
                </div>
                <h2 class="stitle" style="color:#fff"><span class="lp_text_editable get_main_text_24"
                        style="{{ $style['get_style_24'] ?? '' }}">{{ $main_text[24] ?? 'দেখুন কীভাবে আম সংগ্রহ করা হয়' }}</span>
                </h2>
            </div>
            <div class="vid-wrap lp_video_editable" data-video_id="1">
                <iframe src="{{ $videos[1] ?? 'https://www.youtube.com/embed/hLQl3WQQoQ0?rel=0' }}" title="video"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
        </div>
    </section>

    <!-- BENEFITS -->
    <section
        class="sec sec-alt {{ empty($enableEdit) && data_get($section_status, 'section_8') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_eight" class="section_switch" hidden="hidden" data-section="8"
                    id="section_eight_switch"
                    {{ ($section_status['section_8'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_eight_switch"></label>
                <div class="section-count">
                    <span>8</span>
                </div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_8'] ?? '' }}">
            <div class="eyebrow"><span class="lp_text_editable get_main_text_29"
                    style="{{ $style['get_style_29'] ?? '' }}">{{ $main_text[29] ?? 'কেন FreshBD?' }}</span></div>
            <h2 class="stitle"><span class="lp_text_editable get_main_text_30"
                    style="{{ $style['get_style_30'] ?? '' }}">{{ $main_text[30] ?? 'আমাদের আম কেন আলাদা' }}</span>
            </h2>
            <div class="ben-grid">
                <div class="ben-card">
                    <div class="ben-icon">🌿</div>
                    <div class="ben-title"><span class="lp_text_editable get_main_text_31"
                            style="{{ $style['get_style_31'] ?? '' }}">{{ $main_text[31] ?? 'কেমিক্যাল মুক্ত' }}</span>
                    </div>
                    <div class="ben-desc"><span class="lp_text_editable get_main_text_32"
                            style="{{ $style['get_style_32'] ?? '' }}">{{ $main_text[32] ?? 'ক্যালসিয়াম কার্বাইড বা কৃত্রিম রং নেই। সম্পূর্ণ গাছেই পাকানো।' }}</span>
                    </div>
                </div>
                <div class="ben-card">
                    <div class="ben-icon">🚜</div>
                    <div class="ben-title"><span class="lp_text_editable get_main_text_33"
                            style="{{ $style['get_style_33'] ?? '' }}">{{ $main_text[33] ?? 'সরাসরি বাগান থেকে' }}</span>
                    </div>
                    <div class="ben-desc"><span class="lp_text_editable get_main_text_34"
                            style="{{ $style['get_style_34'] ?? '' }}">{{ $main_text[34] ?? 'রাজশাহী ও চাঁপাইনবাবগঞ্জের নির্বাচিত বাগানিদের সাথে সরাসরি চুক্তি।' }}</span>
                    </div>
                </div>
                <div class="ben-card">
                    <div class="ben-icon">📦</div>
                    <div class="ben-title"><span class="lp_text_editable get_main_text_35"
                            style="{{ $style['get_style_35'] ?? '' }}">{{ $main_text[35] ?? 'নিরাপদ প্যাকেজিং' }}</span>
                    </div>
                    <div class="ben-desc"><span class="lp_text_editable get_main_text_36"
                            style="{{ $style['get_style_36'] ?? '' }}">{{ $main_text[36] ?? 'প্রতিটি আম ফোম নেটে মোড়ানো। ডেলিভারিতে কোনো আম ক্ষতিগ্রস্ত হবে না।' }}</span>
                    </div>
                </div>
                <div class="ben-card">
                    <div class="ben-icon">🚚</div>
                    <div class="ben-title"><span class="lp_text_editable get_main_text_37"
                            style="{{ $style['get_style_37'] ?? '' }}">{{ $main_text[37] ?? 'দ্রুত ডেলিভারি' }}</span>
                    </div>
                    <div class="ben-desc"><span class="lp_text_editable get_main_text_38"
                            style="{{ $style['get_style_38'] ?? '' }}">{{ $main_text[38] ?? 'ঢাকায় ২৪ ঘণ্টায়, সারাদেশে ৭২ ঘণ্টার মধ্যে পৌঁছে যাবে।' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- image with desc section  --}}
    <section
        class="image-with-desc {{ empty($enableEdit) && data_get($section_status, 'section_9') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_nine" class="section_switch" hidden="hidden" data-section="9"
                    id="section_nine_switch"
                    {{ ($section_status['section_9'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_nine_switch"></label>
                <div class="section-count">
                    <span>9</span>
                </div>
            </div>
        @endif
        <div class="image-with-desc-container {{ $section_status['section_9'] ?? '' }}">
            {{-- image left with desc right --}}
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="img-wrapper lp_image_editable" data-image_id="7">
                        <img src="{{ asset($images[7] ?? 'https://images.unsplash.com/photo-1615484477778-ca3b77940c25?w=900&q=85&auto=format&fit=crop') }}"
                            alt="Image" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="desc-wrapper">
                        <h3 class="sec-h lp_text_editable get_main_text_82"
                            style="{{ $style['get_style_82'] ?? '' }}">
                            {{ $main_text[82] ?? 'Our Services' }}
                        </h3>
                        <p class="lp_text_editable get_main_text_83" style="{{ $style['get_style_83'] ?? '' }}">
                            {{ $main_text[83] ?? 'We provide the best services to our customers with a focus on quality and satisfaction.' }}
                        </p>
                    </div>
                </div>
            </div>
            {{-- image  right with desc left --}}
            <div class="row align-items-center flex-row-reverse mt-5">
                <div class="col-lg-6">
                    <div class="img-wrapper lp_image_editable" data-image_id="8">
                        <img src="{{ asset($images[8] ?? 'https://images.unsplash.com/photo-1615484477778-ca3b77940c25?w=900&q=85&auto=format&fit=crop') }}"
                            alt="Image" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="desc-wrapper">
                        <h3 class="sec-h lp_text_editable get_main_text_84"
                            style="{{ $style['get_style_84'] ?? '' }}">
                            {{ $main_text[84] ?? 'Customer Support' }}
                        </h3>
                        <p class="lp_text_editable get_main_text_85" style="{{ $style['get_style_85'] ?? '' }}">
                            {{ $main_text[85] ?? 'Our customer support team is available 24/7 to assist you with any inquiries or issues you may have.' }}
                        </p>
                    </div>
                </div>
            </div>
            {{-- image left with desc right --}}
            <div class="row align-items-center mt-5">
                <div class="col-lg-6">
                    <div class="img-wrapper lp_image_editable" data-image_id="9">
                        <img src="{{ asset($images[9] ?? 'https://images.unsplash.com/photo-1615484477778-ca3b77940c25?w=900&q=85&auto=format&fit=crop') }}"
                            alt="Image" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="desc-wrapper">
                        <h3 class="sec-h lp_text_editable get_main_text_86"
                            style="{{ $style['get_style_86'] ?? '' }}">
                            {{ $main_text[86] ?? 'Quality Assurance' }}
                        </h3>
                        <p class="lp_text_editable get_main_text_87" style="{{ $style['get_style_87'] ?? '' }}">
                            {{ $main_text[87] ?? 'We have a strict quality assurance process to ensure that our products meet the highest standards before reaching our customers.' }}
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- REVIEWS -->
    <section
        class="sec sec-alt {{ empty($enableEdit) && data_get($section_status, 'section_10') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_ten" class="section_switch" hidden="hidden" data-section="10"
                    id="section_ten_switch"
                    {{ ($section_status['section_10'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_ten_switch"></label>
                <div class="section-count">
                    <span>10</span>
                </div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_10'] ?? '' }}">
            <div class="eyebrow"><span class="lp_text_editable get_main_text_44"
                    style="{{ $style['get_style_44'] ?? '' }}">{{ $main_text[44] ?? 'গ্রাহক রিভিউ' }}</span></div>
            <h2 class="stitle"><span class="lp_text_editable get_main_text_45"
                    style="{{ $style['get_style_45'] ?? '' }}">{{ $main_text[45] ?? 'তারা বলেছেন' }}</span></h2>
            <div class="rev-top">
                <div class="rev-big"><span class="lp_text_editable get_main_text_46"
                        style="{{ $style['get_style_46'] ?? '' }}">{{ $main_text[46] ?? '৪.৮' }}</span></div>
                <div>
                    <div class="rev-stars"><span class="lp_text_editable get_main_text_47"
                            style="{{ $style['get_style_47'] ?? '' }}">{{ $main_text[47] ?? '★★★★★' }}</span></div>
                    <div style="font-size:.88rem;color:var(--cd);font-weight:600;"><span
                            class="lp_text_editable get_main_text_48"
                            style="{{ $style['get_style_48'] ?? '' }}">{{ $main_text[48] ?? '৫,০০০+ যাচাইকৃত অর্ডার' }}</span>
                    </div>
                    <div class="rev-ct"><span class="lp_text_editable get_main_text_49"
                            style="{{ $style['get_style_49'] ?? '' }}">{{ $main_text[49] ?? 'রাজশাহী আম ডেলিভারি সার্ভিস' }}</span>
                    </div>
                </div>
            </div>
            <div class="rev-grid">
                <div class="rev-card">
                    <div class="stars">★★★★★</div>
                    <p class="rev-text"><span class="lp_text_editable get_main_text_50"
                            style="{{ $style['get_style_50'] ?? '' }}">{{ $main_text[50] ?? 'সত্যিই অসাধারণ আম! বাজারের আমের সাথে রাত-দিন পার্থক্য। মিষ্টি, রসালো, একদম তাজা।' }}</span>
                    </p>
                    <div class="reviewer">
                        <div class="rav">ক</div>
                        <div>
                            <div class="rname"><span class="lp_text_editable get_main_text_51"
                                    style="{{ $style['get_style_51'] ?? '' }}">{{ $main_text[51] ?? 'করিম সাহেব' }}</span>
                            </div>
                            <div class="rloc"><span class="lp_text_editable get_main_text_52"
                                    style="{{ $style['get_style_52'] ?? '' }}">{{ $main_text[52] ?? 'মিরপুর, ঢাকা' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rev-card">
                    <div class="stars">★★★★★</div>
                    <p class="rev-text"><span class="lp_text_editable get_main_text_53"
                            style="{{ $style['get_style_53'] ?? '' }}">{{ $main_text[53] ?? 'অর্ডারের পরদিনই পেয়ে গেলাম। প্যাকেজিং দারুণ, একটাও দাগ ছিল না। COD বলে নিশ্চিন্তে অর্ডার দিয়েছিলাম।' }}</span>
                    </p>
                    <div class="reviewer">
                        <div class="rav" style="background:#e85d75;">ন</div>
                        <div>
                            <div class="rname"><span class="lp_text_editable get_main_text_54"
                                    style="{{ $style['get_style_54'] ?? '' }}">{{ $main_text[54] ?? 'নাসরিন আক্তার' }}</span>
                            </div>
                            <div class="rloc"><span class="lp_text_editable get_main_text_55"
                                    style="{{ $style['get_style_55'] ?? '' }}">{{ $main_text[55] ?? 'মতিঝিল, ঢাকা' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rev-card">
                    <div class="stars">★★★★☆</div>
                    <p class="rev-text"><span class="lp_text_editable get_main_text_56"
                            style="{{ $style['get_style_56'] ?? '' }}">{{ $main_text[56] ?? 'রাজশাহীর আসল হিমসাগরের স্বাদ পাচ্ছিলাম না ঢাকায়। এবার সত্যিকারের স্বাদ পেলাম।' }}</span>
                    </p>
                    <div class="reviewer">
                        <div class="rav" style="background:#2a8a50;">র</div>
                        <div>
                            <div class="rname"><span class="lp_text_editable get_main_text_57"
                                    style="{{ $style['get_style_57'] ?? '' }}">{{ $main_text[57] ?? 'রহিম ভাই' }}</span>
                            </div>
                            <div class="rloc"><span class="lp_text_editable get_main_text_58"
                                    style="{{ $style['get_style_58'] ?? '' }}">{{ $main_text[58] ?? 'চট্টগ্রাম' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section
        class="sec {{ empty($enableEdit) && data_get($section_status, 'section_11') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_eleven" class="section_switch" hidden="hidden"
                    data-section="11" id="section_eleven_switch"
                    {{ ($section_status['section_11'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_eleven_switch"></label>
                <div class="section-count">
                    <span>11</span>
                </div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_11'] ?? '' }}">
            <div class="eyebrow"><span class="lp_text_editable get_main_text_59"
                    style="{{ $style['get_style_59'] ?? '' }}">{{ $main_text[59] ?? 'সাধারণ প্রশ্ন' }}</span></div>
            <h2 class="stitle"><span class="lp_text_editable get_main_text_60"
                    style="{{ $style['get_style_60'] ?? '' }}">{{ $main_text[60] ?? 'জিজ্ঞাসা' }}</span></h2>
            <div class="faq-list" style="max-width:700px">
                <div class="faq-item"><button class="faq-q" onclick="tFaq(this)"><span
                            class="lp_text_editable get_main_text_61"
                            style="{{ $style['get_style_61'] ?? '' }}">{{ $main_text[61] ?? 'ডেলিভারি কতদিনে পাব?' }}</span>
                        <i class="fas fa-plus ico"></i></button>
                    <div class="faq-a"><span class="lp_text_editable get_main_text_62"
                            style="{{ $style['get_style_62'] ?? '' }}">{{ $main_text[62] ?? 'ঢাকায় ২৪ ঘণ্টার মধ্যে, চট্টগ্রাম ও সিলেটে ৪৮ ঘণ্টায়, বাকি সব জেলায় ৪৮–৭২ ঘণ্টার মধ্যে ডেলিভারি দেওয়া হয়।' }}</span>
                    </div>
                </div>
                <div class="faq-item"><button class="faq-q" onclick="tFaq(this)"><span
                            class="lp_text_editable get_main_text_63"
                            style="{{ $style['get_style_63'] ?? '' }}">{{ $main_text[63] ?? 'পেমেন্ট কীভাবে করব?' }}</span>
                        <i class="fas fa-plus ico"></i></button>
                    <div class="faq-a"><span class="lp_text_editable get_main_text_64"
                            style="{{ $style['get_style_64'] ?? '' }}">{{ $main_text[64] ?? 'সম্পূর্ণ Cash on Delivery (COD)। আম পেয়ে নিজে দেখে সন্তুষ্ট হলে তারপর ডেলিভারিম্যানকে টাকা দিন। কোনো অ্যাডভান্স পেমেন্ট নেই।' }}</span>
                    </div>
                </div>
                <div class="faq-item"><button class="faq-q" onclick="tFaq(this)"><span
                            class="lp_text_editable get_main_text_65"
                            style="{{ $style['get_style_65'] ?? '' }}">{{ $main_text[65] ?? 'আম কি আসলেই কেমিক্যাল মুক্ত?' }}</span>
                        <i class="fas fa-plus ico"></i></button>
                    <div class="faq-a"><span class="lp_text_editable get_main_text_66"
                            style="{{ $style['get_style_66'] ?? '' }}">{{ $main_text[66] ?? 'হ্যাঁ, আমাদের সব আম গাছেই স্বাভাবিকভাবে পাকানো। কোনো ক্যালসিয়াম কার্বাইড বা কৃত্রিম রং ব্যবহার করা হয় না।' }}</span>
                    </div>
                </div>
                <div class="faq-item"><button class="faq-q" onclick="tFaq(this)"><span
                            class="lp_text_editable get_main_text_67"
                            style="{{ $style['get_style_67'] ?? '' }}">{{ $main_text[67] ?? 'আম নষ্ট হলে কী করব?' }}</span>
                        <i class="fas fa-plus ico"></i></button>
                    <div class="faq-a"><span class="lp_text_editable get_main_text_68"
                            style="{{ $style['get_style_68'] ?? '' }}">{{ $main_text[68] ?? 'ডেলিভারির সময়ই আম চেক করুন। নষ্ট বা মানহীন হলে সাথে সাথে জানান — সম্পূর্ণ রিপ্লেস অথবা ফুল রিফান্ড পাবেন।' }}</span>
                    </div>
                </div>
                <div class="faq-item"><button class="faq-q" onclick="tFaq(this)"><span
                            class="lp_text_editable get_main_text_69"
                            style="{{ $style['get_style_69'] ?? '' }}">{{ $main_text[69] ?? 'কোন কোন জেলায় ডেলিভারি হয়?' }}</span>
                        <i class="fas fa-plus ico"></i></button>
                    <div class="faq-a"><span class="lp_text_editable get_main_text_70"
                            style="{{ $style['get_style_70'] ?? '' }}">{{ $main_text[70] ?? 'বাংলাদেশের সব জেলায় ডেলিভারি দেওয়া হয়। ঢাকা সিটিতে ফ্রি ডেলিভারি, অন্য জেলায় ন্যূনতম ডেলিভারি চার্জ প্রযোজ্য।' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section
        class="fcta {{ empty($enableEdit) && data_get($section_status, 'section_12') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_twelve" class="section_switch" hidden="hidden"
                    data-section="12" id="section_twelve_switch"
                    {{ ($section_status['section_12'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_twelve_switch"></label>
                <div class="section-count">
                    <span>12</span>
                </div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_12'] ?? '' }}">
            <h2><span class="lp_text_editable get_main_text_39"
                    style="{{ $style['get_style_39'] ?? '' }}">{{ $main_text[39] ?? 'স্টক শেষ হওয়ার আগেই অর্ডার দিন' }}</span>
            </h2>
            <p><span class="lp_text_editable get_main_text_40"
                    style="{{ $style['get_style_40'] ?? '' }}">{{ $main_text[40] ?? 'এই মৌসুমের সেরা হিমসাগর আম। সিজন শেষে আর পাওয়া যাবে না।' }}</span>
            </p>
            <div class="fcta-btns">
                <a href="#order-sec" class="btn-p" style="font-size:1.02rem;padding:14px 34px;"><i
                        class="fas fa-shopping-cart"></i> <span class="lp_text_editable get_main_text_41"
                        style="{{ $style['get_style_41'] ?? '' }}">{{ $main_text[41] ?? 'এখনই অর্ডার করুন' }}</span></a>
                <a href="https://wa.me/{{ $main_text[15] ?? '8801700000000' }}" target="_blank" class="btn-wa"
                    style="font-size:1.02rem;padding:14px 26px;"><i class="fab fa-whatsapp"></i> WhatsApp অর্ডার</a>
            </div>
            <p style="color:rgba(255,255,255,.6);font-size:.84rem;margin-top:18px;">📞 <span
                    class="lp_text_editable get_main_text_42"
                    style="{{ $style['get_style_42'] ?? '' }}">{{ $main_text[42] ?? '01700-000000 · সকাল ৮টা – রাত ১০টা' }}</span>
            </p>
        </div>
    </section>


    <!-- ORDER FORM -->
    @php
        $theme = [
            'primary' => 'amber',
            'primary_light' => '',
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
        'theme' => $theme,
    ])



    <footer
        class="footer {{ empty($enableEdit) && data_get($section_status, 'section_14') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_fourteen" class="section_switch" hidden="hidden"
                    data-section="14" id="section_fourteen_switch"
                    {{ ($section_status['section_14'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_fourteen_switch"></label>
                <div class="section-count">
                    <span>14</span>
                </div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_14'] ?? '' }}">
            <p><span class="lp_text_editable get_main_text_78"
                    style="{{ $style['get_style_78'] ?? '' }}">{{ $main_text[78] ?? '© ২০২৫ FreshBD — তাজা ফল, সরাসরি বাগান থেকে আপনার দরজায়' }}</span>
            </p>
            <p style="margin-top:7px"><a href="#">Privacy Policy</a> &nbsp;·&nbsp; <a href="#">Refund
                    Policy</a>
                &nbsp;·&nbsp;
                <a class="lp_text_editable get_main_text_79"
                    href="tel:{{ $main_text[79] ?? '01700000000' }}">{{ $main_text[79] ?? '01700-000000' }}</a>
            </p>
        </div>
    </footer>

    <div class="sticky-b">
        <a href="https://wa.me/{{ $main_text[80] ?? '8801700000000' }}" target="_blank" class="sbw"><i
                class="fab fa-whatsapp"></i></a>
        <a href="#order-sec" class="sbo">🛒 <span class="lp_text_editable get_main_text_81"
                style="{{ $style['get_style_81'] ?? '' }}">{{ $main_text[81] ?? 'অর্ডার করুন — Cash on Delivery' }}</span></a>
    </div>


    <script src="{{ asset('landing-page/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('landing-page/assets/js/bootstrap.bundle.min.js') }}"></script>
    {{-- <script src="{{ asset('landing-page/assets/js/landing-page-edit.js') }}"></script> --}}

    <!-- Checkout Logic -->
    <script>
        const lpCartItems = {!! json_encode(array_values($cartItems)) !!};
        let lpActive = 0;
        const lpQty = 1;
        let currentQty = 1;
        const allCards = document.querySelectorAll('.prod-card');

        function setActiveCard(idx, scroll = true) {
            lpActive = idx;
            currentQty = 1;
            allCards.forEach((c, i) => c.classList.toggle('active', i === idx));
            const item = lpCartItems[idx];
            if (!item) return;
            // Update order panel
            const eImg = document.getElementById('selImg');
            const eName = document.getElementById('selName');
            const ePrice = document.getElementById('selPrice');
            const ePkg = document.getElementById('pkgDisp');
            const eQty = document.getElementById('qtyNum');
            const eEmpty = document.getElementById('emptyState');
            const eSel = document.getElementById('selCard');
            if (eImg) eImg.src = item.image ? '{{ asset('') }}' + item.image : '';
            if (eName) eName.textContent = item.name;
            if (ePrice) ePrice.textContent = '৳ ' + Number(item.price).toLocaleString('en-IN');
            if (ePkg) ePkg.textContent = item.name + ' — ৳ ' + Number(item.price).toLocaleString('en-IN');
            if (eQty) eQty.textContent = '১';
            if (eEmpty) eEmpty.style.display = 'none';
            if (eSel) eSel.style.display = 'flex';
            if (scroll) {
                document.getElementById('order-sec').scrollIntoView({
                    behavior: 'smooth'
                });
            }
        }

        allCards.forEach((c, i) => c.addEventListener('click', () => setActiveCard(i, true)));

        if (lpCartItems.length > 0) {
            setActiveCard(0, false);
        }

        function chQty(d) {
            currentQty = Math.max(1, currentQty + d);
            const eQty = document.getElementById('qtyNum');
            if (eQty) eQty.textContent = currentQty;
        }

        function submitOrder() {
            const name = (document.getElementById('fname')?.value || '').trim();
            const phone = (document.getElementById('fphone')?.value || '').trim();
            const address = (document.getElementById('faddr')?.value || '').trim();
            if (!name) {
                alert('আপনার নাম লিখুন।');
                return;
            }
            const pReg = /^01[3-9]\d{8}$/;
            if (!pReg.test(phone)) {
                alert('সঠিক ১১ সংখ্যার মোবাইল নাম্বার লিখুন।');
                return;
            }
            if (!address || address.length < 10) {
                alert('সম্পূর্ণ ঠিকানা লিখুন।');
                return;
            }
            const item = lpCartItems[lpActive];
            if (!item || !item.product_id) {
                alert('প্রথমে একটি প্যাকেজ সিলেক্ট করুন।');
                return;
            }
            const btn = document.querySelector('.btn-sub');
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> প্রসেসিং...';
            btn.disabled = true;
            $.ajax({
                url: "{{ route('landing.add-to-cart') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    id: item.product_id,
                    qty: currentQty,
                    package_id: item.package_id || ''
                },
                success: function(res) {
                    if (res.success) {
                        const f = document.createElement('form');
                        f.method = 'POST';
                        f.action = "{{ route('landing.place-order') }}";
                        f.innerHTML = '<input name="_token" type="hidden" value="{{ csrf_token() }}">' +
                            '<input name="customer_name" type="hidden" value="' + name + '">' +
                            '<input name="customer_address" type="hidden" value="' + address + '">' +
                            '<input name="customer_phone" type="hidden" value="' + phone + '">' +
                            '<input name="shipping_method" type="hidden" value="{{ $shippingCost->first()->id ?? '' }}">' +
                            '<input name="payment_method" type="hidden" value="cod">';
                        document.body.appendChild(f);
                        f.submit();
                    } else {
                        alert(res.message || 'ত্রুটি হয়েছে।');
                        btn.innerHTML = orig;
                        btn.disabled = false;
                    }
                },
                error: function() {
                    alert('একটি ত্রুটি ঘটেছে।');
                    btn.innerHTML = orig;
                    btn.disabled = false;
                }
            });
        }

        // Init FAQ
        function tFaq(btn) {
            const a = btn.nextElementSibling;
            const ico = btn.querySelector('.ico');
            a.classList.toggle('open');
            if (ico) ico.className = a.classList.contains('open') ? 'fas fa-minus ico' : 'fas fa-plus ico';
        }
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
                    editorObj.find('.font-underline').toggleClass('active', textDecoration.includes(
                        'underline'));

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
                    const element = activeEditableElement && activeEditableElement.length ?
                        activeEditableElement :
                        $('.lp_text_editable.editing-active').first();

                    if (!element.length) return;

                    element.css('font-size', size + 'px');
                    $(this).closest('.text_editor').find('.font_size').text(size);
                    $('.editor_card').removeClass('show');
                });

                // Toggle text styles
                $(document).on('click', '.font-bold, .font-italic, .font-underline', function(e) {
                    e.stopPropagation();
                    const style = $(this).data('style');
                    const element = activeEditableElement && activeEditableElement.length ?
                        activeEditableElement :
                        $('.lp_text_editable.editing-active').first();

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
                    const parent = $(this).closest('section, .top-notice-bar, footer');
                    const container = parent.find('.container, .ctr, .topbar, .site-nav, .hero-grid, .urgency');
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
                                /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '')
                            .trim();
                        data.style[`subtext_one_${i}`] = style;
                    });

                    $('.subtext_two').each(function(i) {
                        data.content.subtext_two[i] = $(this).text().trim();
                        let style = ($(this).attr('style') || '').replace(
                                /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '')
                            .trim();
                        data.style[`subtext_two_${i}`] = style;
                    });
                    $('.subtext_three').each(function(i) {
                        data.content.subtext_three[i] = $(this).text().trim();
                        let style = ($(this).attr('style') || '').replace(
                                /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '')
                            .trim();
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


</body>

</html>
