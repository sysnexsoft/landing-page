<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>{{ env('APP_NAME') }} - Premium Tap Water Filter</title>

    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/spectrum.min.css') }}">
    <meta name="description" content="নিরাপদ ও বিশুদ্ধ পানির জন্য ৭-স্তর বিশিষ্ট প্রিমিয়াম ট্যাপ ওয়াটার ফিল্টার। সরাসরি ট্যাপে সেট করুন। Cash on Delivery।" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Fraunces:ital,wght@0,700;0,800;1,700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --r: #0284C7; /* Premium Ocean Blue */
            --r-l: #0EA5E9; /* Sky Blue Accent */
            --r-bg: #F0F9FF; /* Soft Blue BG */
            --r-bd: #BAE6FD; /* Light Blue Border */
            --rose: #38BDF8; /* Fresh Water Light Blue */
            --dark: #0F172A; /* Slate 900 for premium dark typography */
            --mid: #334155; /* Slate 700 */
            --muted: #64748B; /* Slate 500 */
            --line: #E2E8F0; /* Clean Slate Line */
            --white: #fff;
            --sh: 0 10px 28px rgba(14, 165, 233, .06);
            --sh-md: 0 18px 48px rgba(14, 165, 233, .12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        html {
            scroll-behavior: smooth
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            color: var(--dark);
            background:
                radial-gradient(circle at top, rgba(14, 165, 233, .08), transparent 28%),
                linear-gradient(180deg, #fafbfc 0%, #f0f9ff 56%, #e0f2fe 100%);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden
        }

        .container {
            max-width: 1080px !important;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* TOPBAR */
        .topbar {
            background: var(--r);
            color: rgba(255, 255, 255, .94);
            font-size: .78rem;
            padding: 8px 0;
            text-align: center;
            letter-spacing: .2px
        }

        .topbar span {
            margin: 0 12px
        }

        .topbar i {
            opacity: .75;
            margin-right: 4px
        }

        /* NAV */
        .nav-wrap {
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(186, 230, 253, .8);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 999
        }

        .brand {
            font-family: 'Fraunces', serif;
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--r);
            text-decoration: none;
            letter-spacing: -.4px
        }

        .brand em {
            color: var(--rose);
            font-style: normal
        }

        .btn-nav {
            background: var(--r);
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
            padding: 9px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: .2s
        }

        .btn-nav:hover {
            background: var(--r-l);
            color: #fff
        }

        /* HERO */
        .hero {
            background:
                radial-gradient(circle at top right, rgba(14, 165, 233, .1), transparent 26%),
                linear-gradient(180deg, #f8fafc 0%, #f0f9ff 100%);
            padding: 56px 0 0;
            overflow: hidden
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1px solid rgba(2, 132, 199, .14);
            border-radius: 40px;
            padding: 5px 14px;
            font-size: .77rem;
            font-weight: 700;
            color: var(--r);
            background: #fff;
            margin-bottom: 18px
        }

        .eyebrow b {
            background: var(--r);
            color: #fff;
            border-radius: 20px;
            padding: 1px 8px;
            font-size: .7rem;
            font-weight: 700
        }

        h1.hero-title {
            font-family: 'Fraunces', serif;
            font-size: clamp(2rem, 5.5vw, 3.6rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -.5px;
            margin-bottom: 14px
        }

        h1.hero-title .hl {
            color: var(--r)
        }

        .hero-sub {
            font-size: 1rem;
            color: var(--mid);
            line-height: 1.75;
            max-width: 440px;
            margin-bottom: 24px
        }

        .price-wrap {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            margin-bottom: 26px
        }

        .price-new {
            font-family: 'Fraunces', serif;
            font-size: 2.6rem;
            font-weight: 800;
            color: var(--r);
            line-height: 1
        }

        .price-old {
            font-size: .9rem;
            color: #bbb;
            text-decoration: line-through;
            margin-bottom: 4px
        }

        .price-per {
            font-size: .82rem;
            color: var(--muted);
            margin-top: 3px
        }

        .save-tag {
            background: linear-gradient(135deg, #0284C7 0%, #38BDF8 100%);
            color: #fff;
            font-size: .7rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 5px;
            letter-spacing: .3px;
            margin-bottom: 6px;
            display: inline-block
        }

        .btn-main {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: linear-gradient(135deg, #0284C7 0%, #0EA5E9 100%);
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            padding: 14px 30px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: .22s;
            font-family: 'Hind Siliguri', sans-serif;
            box-shadow: 0 12px 24px rgba(2, 132, 199, .22)
        }

        .btn-main:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 16px 30px rgba(2, 132, 199, .28)
        }

        .btn-wa {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #0F7A43 0%, #19A15A 100%);
            color: #fff;
            font-weight: 700;
            font-size: .95rem;
            padding: 14px 22px;
            border-radius: 9px;
            text-decoration: none;
            transition: .2s
        }

        .btn-wa:hover {
            background: #166534;
            color: #fff
        }

        .trust-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 20px
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .78rem;
            font-weight: 600;
            color: var(--mid);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 30px;
            padding: 4px 12px
        }

        .chip i {
            color: var(--r);
            font-size: .8rem
        }

        .hero-photo {
            width: 100%;
            max-width: 580px;
            height: 100%;
            object-fit: cover;
            border-radius: 18px 18px 0 0;
            display: block
        }

        @media(max-width:767px) {
            .hero-photo {
                height: 260px;
                max-width: 100%
            }
        }

        /* STOCK */
        .stock-row {
            background: linear-gradient(90deg, #075985 0%, #0369A1 55%, #075985 100%);
            color: #fff;
            padding: 11px 0;
            font-size: .83rem;
            font-weight: 600;
            text-align: center
        }

        .stock-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px
        }

        .s-bar {
            width: 130px;
            height: 5px;
            background: rgba(255, 255, 255, .18);
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0
        }

        .s-fill {
            height: 100%;
            width: 82%;
            background: linear-gradient(90deg, #38BDF8 0%, #0284C7 100%)
        }

        .blink {
            animation: bl 1.3s ease-in-out infinite
        }

        @keyframes bl {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .35
            }
        }

        /* SECTION */
        .sec-lbl {
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: var(--r);
            margin-bottom: 6px
        }

        .sec-h {
            font-family: 'Fraunces', serif;
            font-size: clamp(1.55rem, 3vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.3px;
            line-height: 1.25
        }

        .sec-p {
            color: var(--muted);
            font-size: .93rem;
            max-width: 460px
        }

        hr.div {
            border: none;
            border-top: 1px solid var(--line)
        }

        /* SEASON BANNER */
        .season-alert {
            background: rgba(255, 255, 255, .86);
            border: 1.5px solid var(--r-bd);
            border-radius: 10px;
            padding: 13px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 18px
        }

        .season-alert i {
            color: var(--r);
            font-size: 1.2rem;
            flex-shrink: 0
        }

        .season-alert strong {
            color: var(--dark);
            font-size: .9rem
        }

        .season-alert span {
            font-size: .82rem;
            color: var(--muted)
        }

        /* PRODUCTS */
        .products {
            padding: 68px 0;
            background: linear-gradient(180deg, #fff 0%, #f0f9ff 100%)
        }

        .p-card {
            border: 2px solid var(--line);
            border-radius: 14px;
            cursor: pointer;
            transition: .22s;
            overflow: hidden;
            height: 100%;
            position: relative;
            background: #fff;
        }

        .p-card:hover {
            border-color: var(--r-bd);
            box-shadow: var(--sh-md)
        }

        .p-card.sel {
            border-color: var(--r);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, .1)
        }

        .p-card.sel .sel-pill {
            background: var(--r);
            color: #fff;
            border-color: var(--r)
        }

        .chk {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 26px;
            height: 26px;
            background: var(--r);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .7rem;
            opacity: 0;
            transform: scale(.5);
            transition: .22s;
            z-index: 2
        }

        .p-card.sel .chk {
            opacity: 1;
            transform: scale(1)
        }

        .p-img {
            width: 100%;
            height: 186px;
            object-fit: cover
        }

        .p-body {
            padding: 16px
        }

        .p-badge {
            font-size: .7rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 4px;
            margin-bottom: 9px;
            display: inline-block
        }

        .hot {
            background: #E0F2FE;
            color: #0369A1
        }

        .pop {
            background: #FEF3C7;
            color: #D97706
        }

        .p-name {
            font-weight: 700;
            font-size: .97rem;
            color: var(--dark);
            margin-bottom: 3px
        }

        .p-desc {
            font-size: .82rem;
            color: var(--muted);
            line-height: 1.55;
            margin-bottom: 13px
        }

        .p-price {
            font-family: 'Fraunces', serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--r)
        }

        .p-old {
            font-size: .78rem;
            color: #bbb;
            text-decoration: line-through
        }

        .p-qty {
            font-size: .76rem;
            color: var(--muted)
        }

        .sel-pill {
            display: inline-block;
            margin-top: 12px;
            border: 1.5px solid var(--r);
            color: var(--r);
            font-size: .76rem;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 20px;
            transition: .2s
        }

        /* VIDEO */
        .video-sec {
            background:
                radial-gradient(circle at top center, rgba(14, 165, 233, .14), transparent 38%),
                linear-gradient(180deg, #0F172A 0%, #1E293B 100%);
            padding: 68px 0
        }

        .vid-wrap {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .35);
            aspect-ratio: 16/9;
            position: relative;
            background: #000;
            cursor: pointer
        }

        .vid-poster {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0284C7, #0F172A);
            transition: .3s
        }

        .vid-poster:hover {
            background: linear-gradient(135deg, #0EA5E9, #0284C7)
        }

        .play-c {
            width: 68px;
            height: 68px;
            background: rgba(255, 255, 255, .95);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--r);
            margin-bottom: 14px;
            transition: .3s
        }

        .vid-poster:hover .play-c {
            transform: scale(1.1)
        }

        .vid-poster p {
            color: rgba(255, 255, 255, .85);
            font-weight: 600
        }

        /* IMAGE WITH DESC */
        .image-with-desc {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, .06), transparent 34%),
                radial-gradient(circle at bottom right, rgba(14, 165, 233, .18), transparent 42%),
                linear-gradient(180deg, #0F172A 0%, #1E293B 100%);
            padding: clamp(48px, 6vw, 88px) 0
        }

        .image-with-desc .container {
            position: relative;
            z-index: 1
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
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, .08);
            box-shadow: 0 18px 50px rgba(0, 0, 0, .45)
        }

        .image-with-desc .img-wrapper::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .08);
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
            background: linear-gradient(180deg, rgba(255, 255, 255, .02), rgba(255, 255, 255, .01))
        }

        .image-with-desc .desc-wrapper {
            color: rgba(255, 255, 255, .84)
        }

        .image-with-desc .desc-wrapper .sec-h,
        .image-with-desc .desc-wrapper p {
            color: #fff
        }

        .image-with-desc .desc-wrapper p {
            font-size: .96rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, .72);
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
                box-shadow: 0 12px 30px rgba(0, 0, 0, .38)
            }

            .image-with-desc .img-wrapper img {
                padding: 10px
            }

            .image-with-desc .desc-wrapper p {
                font-size: .93rem
            }
        }

        /* GALLERY */
        .gallery-sec {
            padding: 68px 0;
            background: linear-gradient(180deg, #fff 0%, #f0f9ff 100%)
        }

        .g-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            /*grid-template-rows: 200px 200px;*/
            gap: 10px;
        }

        .g-main {
            grid-row: 1 / 3;
        }

        .g-item {
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
        }

        .g-item img {
            width: 100%;
            height: 100%;
            object-fit: fill;
            display: block;
        }

        /* Mobile */
        @media (max-width: 767px) {

            .g-grid {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }

            .g-main,
            .g-item {
                width: 100%;
                height: auto;
            }

            .g-main img {
                height: 280px;
                object-fit: fill;
            }

            .g-item img {
                height: 220px;
                object-fit: fill;
            }
        }

        /* BENEFITS */
        .benefits {
            padding: 68px 0;
            background: linear-gradient(180deg, #f0f9ff 0%, #e0f2fe 100%)
        }

        .b-item {
            display: flex;
            gap: 16px;
            align-items: flex-start;
            padding: 18px 0;
            border-bottom: 1px solid var(--r-bd)
        }

        .b-item:last-child {
            border: none
        }

        .b-num {
            font-family: 'Fraunces', serif;
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--r-bd);
            min-width: 36px;
            line-height: 1
        }

        .b-title {
            font-weight: 700;
            font-size: .97rem;
            color: var(--dark);
            margin-bottom: 3px
        }

        .b-desc {
            font-size: .86rem;
            color: var(--muted);
            line-height: 1.65
        }

        /* ORDER */
        .order-sec {
            padding: 68px 0;
            background: linear-gradient(180deg, #fff 0%, #f0f9ff 100%)
        }

        .f-wrap {
            background: var(--r-bg);
            border: 1.5px solid var(--r-bd);
            border-radius: 18px;
            padding: 36px;
            box-shadow: var(--sh)
        }

        .sel-sum {
            background: #fff;
            border: 2px solid var(--r);
            border-radius: 9px;
            padding: 14px 18px;
            margin-bottom: 22px;
            display: none;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px
        }

        .sel-sum.show {
            display: flex
        }

        .sum-name {
            font-weight: 700;
            font-size: .92rem;
            color: var(--dark)
        }

        .sum-p {
            font-family: 'Fraunces', serif;
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--r)
        }

        .sum-lbl {
            font-size: .75rem;
            color: var(--muted);
            margin-bottom: 2px
        }

        label.lbl {
            font-weight: 600;
            font-size: .85rem;
            color: var(--mid);
            display: block;
            margin-bottom: 5px
        }

        .form-control,
        .form-select {
            border: 1.5px solid #ddd;
            border-radius: 8px;
            padding: 11px 13px;
            font-size: .93rem;
            font-family: 'Hind Siliguri', sans-serif;
            transition: .2s;
            background: #fff
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--r);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, .09);
            outline: none
        }

        .btn-submit {
            width: 100%;
            background: var(--r);
            color: #fff;
            font-weight: 700;
            font-size: 1.03rem;
            padding: 16px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            transition: .22s;
            font-family: 'Hind Siliguri', sans-serif
        }

        .btn-submit:hover {
            background: var(--r-l);
            transform: translateY(-1px)
        }

        .f-note {
            font-size: .78rem;
            color: var(--muted);
            text-align: center;
            margin-top: 10px
        }

        .f-note i {
            color: var(--r);
            margin-right: 3px
        }

        /* REVIEWS */
        .reviews {
            padding: 68px 0;
            background: linear-gradient(180deg, #f0f9ff 0%, #e0f2fe 100%)
        }

        .r-card {
            background: #fff;
            border-radius: 13px;
            padding: 22px;
            box-shadow: var(--sh-md);
            height: 100%
        }

        .stars {
            color: var(--r);
            font-size: .88rem;
            margin-bottom: 10px;
            letter-spacing: 1px
        }

        .r-text {
            font-size: .9rem;
            color: var(--mid);
            line-height: 1.7;
            margin-bottom: 14px;
            font-style: italic
        }

        .r-user {
            display: flex;
            align-items: center;
            gap: 10px
        }

        .avi {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--r);
            color: #fff;
            font-weight: 700;
            font-size: .85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0
        }

        .r-name {
            font-weight: 700;
            font-size: .85rem;
            color: var(--dark)
        }

        .r-loc {
            font-size: .76rem;
            color: #bbb
        }

        /* FAQ */
        .faq {
            padding: 68px 0;
            background: linear-gradient(180deg, #fff 0%, #f0f9ff 100%)
        }

        .accordion-item {
            border: 1.5px solid var(--line) !important;
            border-radius: 10px !important;
            margin-bottom: 9px;
            overflow: hidden
        }

        .accordion-button {
            font-family: 'Hind Siliguri', sans-serif;
            font-weight: 600;
            font-size: .93rem;
            padding: 16px 18px;
            background: #fff;
            color: var(--dark)
        }

        .accordion-button:not(.collapsed) {
            background: var(--r-bg);
            color: var(--r);
            font-weight: 700;
            box-shadow: none
        }

        .accordion-button:focus {
            box-shadow: none
        }

        .accordion-body {
            font-size: .88rem;
            color: var(--mid);
            line-height: 1.7;
            padding: 2px 18px 16px
        }

        /* FINAL CTA */
        .final {
            background:
                radial-gradient(circle at top right, rgba(14, 165, 233, .2), transparent 32%),
                linear-gradient(135deg, #0369A1 0%, #0F172A 100%);
            padding: 72px 0;
            text-align: center;
            position: relative;
            overflow: hidden
        }

        .final::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, .04);
            border-radius: 50%;
            top: -150px;
            right: -80px;
            pointer-events: none
        }

        .final-h {
            font-family: 'Fraunces', serif;
            font-size: clamp(1.75rem, 4vw, 2.7rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 12px;
            letter-spacing: -.3px
        }

        .final-p {
            color: rgba(255, 255, 255, .72);
            font-size: .97rem;
            margin-bottom: 30px;
            max-width: 460px;
            margin-left: auto;
            margin-right: auto
        }

        .btn-white {
            background: #fff;
            color: var(--r);
            font-weight: 800;
            font-size: 1rem;
            padding: 15px 38px;
            border-radius: 9px;
            text-decoration: none;
            display: inline-block;
            transition: .2s;
            font-family: 'Hind Siliguri', sans-serif
        }

        .btn-white:hover {
            background: var(--r-bg);
            color: var(--r)
        }

        /* FOOTER */
        footer {
            background: #0F172A;
            color: rgba(255, 255, 255, .45);
            padding: 24px 0 80px;
            font-size: .8rem;
            text-align: center
        }

        footer a {
            color: rgba(255, 255, 255, .65);
            text-decoration: none
        }

        @media(min-width:992px) {
            footer {
                padding-bottom: 24px
            }
        }

        /* MOBILE STICKY */
        .mob-bar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(248, 250, 252, .98);
            border-top: 1px solid var(--line);
            padding: 10px 14px;
            z-index: 1999;
            gap: 9px;
            align-items: center;
            box-shadow: 0 -10px 22px rgba(0, 0, 0, .12)
        }

        @media(max-width:991px) {
            .mob-bar {
                display: flex
            }
        }

        .mob-order {
            flex: 1;
            background: var(--r);
            color: #fff;
            font-weight: 700;
            font-size: .93rem;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: 'Hind Siliguri', sans-serif
        }

        .mob-wa {
            width: 46px;
            height: 46px;
            background: #1F9D55;
            color: #fff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            text-decoration: none;
            flex-shrink: 0
        }

        @media(max-width:767px) {
            .f-wrap {
                padding: 22px 16px
            }

            .hero {
                padding: 40px 0 0
            }

            footer {
                padding-bottom: 76px
            }
        }

        /* Global Responsive Images */
        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* Hero Image */
        .hero-photo {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        /* Product Images */
        .p-img {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
        }

        /* Gallery Images */
        .g-item img,
        .g-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Image With Description Section */
        .image-with-desc .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Video Responsive */
        .vid-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 16/9;
            overflow: hidden;
            border-radius: 18px;
        }

        .vid-wrap iframe,
        .vid-wrap video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Mobile Optimization */
        @media (max-width: 767px) {

            .hero-photo {
                width: 100%;
                height: auto;
                border-radius: 12px;
            }

            .p-img {
                aspect-ratio: 1/1;
            }

            .g-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .g-main {
                grid-column: auto;
                grid-row: auto;
            }

            /*.g-item {
                height: 250px;
            }
*/
            .g-item img {
                height: 100%;
            }

            .vid-wrap {
                border-radius: 12px;
            }
        }
    </style>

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

</head>

<body>
@php
    $content = json_decode($landingPage->content ?? '[]', true);
    $style = json_decode($landingPage->style ?? '[]', true);

    $main_text = $content['main_text'] ?? [];

    // Dynamic Bengali content defaults for Tap Water Filter
    if (empty($main_text)) {
        $main_text = [];
        $defaults = [
            0 => 'PureFlow BD',
            1 => '🚚 সারাদেশে দ্রুত ডেলিভারি',
            2 => '💰 ক্যাশ অন ডেলিভারি',
            3 => '💧 ক্ষতিকর ক্লোরিন, মরিচা ও জীবাণুমুক্ত পানি',
            4 => 'PureFlow BD',
            5 => '01700-000000',
            8 => '৭-স্তর ফিল্টারিং',
            9 => 'ইনস্ট্যান্ট ওয়াটার পিউরিফায়ার',
            10 => 'ট্যাপের পানি সরাসরি করুন',
            11 => '১০০% নিরাপদ ও বিশুদ্ধ',
            12 => 'আমাদের আধুনিক ৭-স্তর ফিল্টারিং প্রযুক্তির গ্যাজেটটি পানি থেকে ক্ষতিকর ভারী ধাতু, ক্লোরিন, মরিচা, বালু ও দুর্গন্ধ দূর করে মুহূর্তেই পানিকে করে তোলে সম্পূর্ণ নিরাপদ ও পানের যোগ্য।',
            21 => 'প্যাকেজ সমূহ',
            22 => 'সেরা বাজেট অফার',
            26 => 'সীমিত সময়ের জন্য অফার',
            27 => 'আমাদের প্রডাক্ট গ্যালারি',
            28 => 'নিরাপদ পানি, সুস্থ পরিবার',
            39 => 'আজই অর্ডার করুন',
            40 => 'দ্রুত ডেলিভারি সুবিধা',
            49 => 'মহা ছাড় অফার চলছে',
            50 => 'স্টক দ্রুত শেষ হয়ে যাচ্ছে',
            51 => 'মাত্র ১৫টি প্রোডাক্ট স্টকে আছে',
            60 => 'গ্যালারি',
            61 => 'অরিজিনাল গ্যাজেট রিভিউ',
            62 => 'আজই সংগ্রহ করুন আপনারটি',
            78 => 'কপিরাইট © 2026 PureFlow BD',
            80 => '01700-000000',
            81 => 'অর্ডার করুন — Cash on Delivery',
        ];
        foreach ($defaults as $k => $v) {
            $main_text[$k] = $v;
        }
    }

    $subtext_one = $content['subtext_one'] ?? [];

    $subtext_two = $content['subtext_two'] ?? [];
    $subtext_three = $content['subtext_three'] ?? [
        '১০০% ফুড গ্রেড ABS ম্যাটেরিয়াল দিয়ে তৈরি হয়, যা অত্যন্ত টেকসই।',
        'সহজে ইনস্টল করা যায়, কোনো আলাদা প্লাম্বার বা জটিল ফিটিং লাগে না।',
        'একমাত্র ওয়াটার ফিল্টার যা ধুয়ে পুনরায় ব্যবহার করা যায়।',
    ];
    $subtext_four = $content['subtext_four'] ?? [
        'অ্যাক্টিভেটেড কার্বন ফিল্টার',
        'ট্যাপের সাইজ অ্যাডজাস্টেবল নকশা',
        'সহজে পরিষ্কারযোগ্য ফিল্টার কার্টিজ',
    ];

    $videos = $content['videos'] ?? [
        1 => 'https://www.youtube.com/embed/Ak6BNwpM_q4',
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

    // Custom Product Cart Items for Tap Water Filter
    $cartItems = [];
    foreach ($products ?? collect([]) as $product) {
        $activePackages = $product->productPackages ? $product->productPackages->where('status', 1) : collect([]);
        if ($activePackages->count() > 0) {
            foreach ($activePackages as $pkg) {
                $pkgPrice = $pkg->sale_price > 0 ? (float) $pkg->sale_price : (float) $pkg->price;
                $cartItems[] = [
                    'product_id' => $product->id,
                    'package_id' => $pkg->id,
                    'name' => $pkg->name,
                    'price' => $pkgPrice,
                    'image' => $pkg->image ?? ($product->get_thumb->image ?? ''),
                    'type' => 'package',
                ];
            }
        } else {
            $basePrice =
                $product->sale_price > 0
                    ? (float) $product->sale_price
                    : (float) ($product->regular_price ?? ($product->price ?? 0));
            $cartItems[] = [
                'product_id' => $product->id,
                'package_id' => null,
                'name' => $product->name,
                'price' => $basePrice,
                'image' => $product->get_thumb->image ?? '',
                'type' => 'single',
            ];
        }
    }
    if (empty($cartItems)) {
        $cartItems = [
            [
                'product_id' => 1,
                'package_id' => null,
                'name' => '১টি প্রিমিয়াম ট্যাপ ফিল্টার (Standard)',
                'price' => 490,
                'image' => asset('landing-page/landing-page-5/assets/images/filter1.jpg'),
                'type' => 'single',
            ],
            [
                'product_id' => 1,
                'package_id' => 1,
                'name' => '২টি ফিল্টার - ফ্যামিলি প্যাক (সেভ ২০০ টাকা)',
                'price' => 780,
                'image' => asset('landing-page/landing-page-5/assets/images/filter2.jpg'),
                'type' => 'package',
            ],
            [
                'product_id' => 2,
                'package_id' => null,
                'name' => '১টি ফিল্টার + অতিরিক্ত ১টি কার্টিজ',
                'price' => 640,
                'image' => asset('landing-page/landing-page-5/assets/images/filter3.jpg'),
                'type' => 'single',
            ],
        ];
    }
@endphp

<section
    class="{{ empty($enableEdit) && data_get($section_status, 'section_1') !== 'section_on' ? 'd-none' : '' }}">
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
                  style="{{ $style['get_style_1'] ?? '' }}">{{ $main_text[1] ?? '🚚 সারাদেশে দ্রুত ডেলিভারি' }}</span>
        <span class="lp_text_editable get_main_text_2"
              style="{{ $style['get_style_2'] ?? '' }}">{{ $main_text[2] ?? '💰 ক্যাশ অন ডেলিভারি' }}</span>
        <span class="lp_text_editable get_main_text_3"
              style="{{ $style['get_style_3'] ?? '' }}">{{ $main_text[3] ?? '💧 ক্ষতিকর ক্লোরিন, মরিচা ও জীবাণুমুক্ত পানি' }}</span>
    </div>
</section>

<section class="{{ empty($enableEdit) && data_get($section_status, 'section_2') !== 'section_on' ? 'd-none' : '' }}">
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
    <nav class="nav-wrap {{ $section_status['section_2'] ?? '' }}">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="brand lp_text_editable get_main_text_4" style="{{ $style['get_style_4'] ?? '' }}"
               href="#">
                {{ $main_text[4] ?? 'TAJA BD' }}
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="tel:01700000000" class="d-none d-md-flex align-items-center gap-2 text-decoration-none"
                   style="color:var(--mid);font-size:.88rem;font-weight:600">
                    <i class="fas fa-phone-alt" style="color:var(--r)"></i>
                    <span class="lp_text_editable get_main_text_5" style="{{ $style['get_style_5'] ?? '' }}">
                            {{ $main_text[5] ?? '০১৭০০০০০০০০' }}
                        </span>
                </a>
                <a href="#order" class="btn-nav">অর্ডার করুন</a>
            </div>
        </div>
    </nav>
</section>

<section class="{{ empty($enableEdit) && data_get($section_status, 'section_3') !== 'section_on' ? 'd-none' : '' }}">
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
    <div class="stock-row {{ $section_status['section_3'] ?? '' }}">
        <div class="stock-inner">
            <i class="fas fa-bolt blink" style="color:#38BDF8"></i>
            <span class="lp_text_editable get_main_text_6" style="{{ $style['get_style_6'] ?? '' }}">
                    {!! $main_text[6] ?? ' স্পেশাল ডিসকাউন্ট — মাত্র <strong style="color:#38BDF8">৪৫টি ফিল্টার</strong> স্টক বাকি আছে!' !!}
                </span>
            <div class="s-bar">
                <div class="s-fill"></div>
            </div>
{{--            <span class="lp_text_editable get_main_text_7" style="{{ $style['get_style_7'] ?? '' }}">{{ $main_text[7] ?? '৮২% অর্ডার সম্পন্ন' }}</span>--}}
        </div>
    </div>
</section>

<!-- HERO 4-->
<section class="hero {{ empty($enableEdit) && data_get($section_status, 'section_4') !== 'section_on' ? 'd-none' : '' }}">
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
    <div class="container {{ $section_status['section_4'] ?? '' }}">
        <div class="row align-items-center g-0">
            <div class="col-lg-6 py-5 order-2 order-lg-1 pe-lg-5">
                <div class="eyebrow">
                    <b class="lp_text_editable get_main_text_8" style="{{ $style['get_style_8'] ?? '' }}">
                        {{ $main_text[8] ?? '৭-স্তর ফিল্টারিং' }}
                    </b>
                    <span class="lp_text_editable get_main_text_9" style="{{ $style['get_style_9'] ?? '' }}">
                            {{ $main_text[9] ?? ' প্রিমিয়াম গ্যাজেট · নতুন সংস্করণ' }}
                        </span>
                </div>
                <h1 class="hero-title">
                        <span class="lp_text_editable get_main_text_10" style="{{ $style['get_style_10'] ?? '' }}">
                            {{ $main_text[10] ?? 'ট্যাপের সাধারণ পানি' }}
                        </span>,<br />
                    <span class="lp_text_editable get_main_text_11" style="{{ $style['get_style_11'] ?? '' }}">
                            {{ $main_text[11] ?? 'এখন হবে ১০০% বিশুদ্ধ!' }}
                        </span>
                </h1>
                <p class="hero-sub lp_text_editable get_main_text_12" style="{{ $style['get_style_12'] ?? '' }}">
                    {{ $main_text[12] ?? 'আমাদের ৭-স্তর বিশিষ্ট অ্যাক্টিভেটেড কার্বন ট্যাপ ওয়াটার ফিল্টার মুহূর্তেই পানি থেকে ক্ষতিকর ক্লোরিন, আয়রন, বালু, ময়লা ও দুর্গন্ধ দূর করে পানিকে করে তোলে নিরাপদ।' }}
                </p>
                <div class="price-wrap">
                    <div>
                        <div class="price-old lp_text_editable get_main_text_13"
                             style="{{ $style['get_style_13'] ?? '' }}">
                            {{ $main_text[13] ?? '৳ ৯৯০' }}
                        </div>
                        <div class="price-new lp_text_editable get_main_text_14"
                             style="{{ $style['get_style_14'] ?? '' }}">
                            {{ $main_text[14] ?? '৳ ৪৯০' }}
                        </div>
                        <div class="price-per lp_text_editable get_main_text_15"
                             style="{{ $style['get_style_15'] ?? '' }}">
                            {{ $main_text[15] ?? '১টি ফিল্টার · ক্যাশ অন ডেলিভারি' }}
                        </div>
                    </div>
                    <div>
                        <div class="save-tag lp_text_editable get_main_text_16"
                             style="{{ $style['get_style_16'] ?? '' }}">
                            {{ $main_text[16] ?? '৫০% ছাড়' }}
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#order" class="btn-main"><i class="fas fa-shopping-cart"></i>এখনই অর্ডার করুন</a>
                    <a href="https://wa.me/8801700000000" target="_blank" class="btn-wa"><i
                            class="fab fa-whatsapp"></i>WhatsApp</a>
                </div>
                <div class="trust-row">
                        <span class="chip"><i class="fas fa-money-bill-wave"></i>
                            <span class="lp_text_editable get_main_text_17"
                                  style="{{ $style['get_style_17'] ?? '' }}">
                                {{ $main_text[17] ?? 'ক্যাশ অন ডেলিভারি' }}
                            </span>
                        </span>
                    <span class="chip"><i class="fas fa-undo"></i>
                            <span class="lp_text_editable get_main_text_18"
                                  style="{{ $style['get_style_18'] ?? '' }}">
                                {{ $main_text[18] ?? 'রিপ্লেসমেন্ট গ্যারান্টি' }}
                            </span>
                        </span>
                    <span class="chip"><i class="fas fa-star"></i>
                            <span class="lp_text_editable get_main_text_19"
                                  style="{{ $style['get_style_19'] ?? '' }}">
                                {{ $main_text[19] ?? '৪.৮ রেটিং · ৫০০০+ সুখী পরিবার' }}
                            </span>
                        </span>
                </div>
                <div class="season-alert">
                    <i class="fas fa-shield-halved"></i>
                    <div>
                        <strong class="lp_text_editable get_main_text_20" style="{{ $style['get_style_20'] ?? '' }}">
                            {{ $main_text[20] ?? 'পরিবারের সুস্থতায় আজই সিদ্ধান্ত নিন!' }}
                        </strong>
                        <br />
                        <span class="lp_text_editable get_main_text_21" style="{{ $style['get_style_21'] ?? '' }}">
                                {{ $main_text[21] ?? 'দূষিত পানি পান করার ঝুঁকি এড়াতে আজই ইনস্টল করুন ওয়াটার ফিল্টার।' }}
                            </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-flex order-1 order-lg-2 justify-content-end align-items-end lp_image_editable" data-image_id="1">
                <img src="{{ asset($images[1] ?? 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?w=900&q=85&auto=format&fit=crop') }}"
                     alt="Premium Tap Water Filter" class="hero-photo" loading="eager" />
            </div>
        </div>
    </div>
</section>

<hr class="div" />

<!-- PRODUCTS -->
<section class="products " id="products">
    {{-- SECTION TOGGLE --}}
    @if (isset($enableEdit))
        <div class="section-off-on-buttons">
            <input type="checkbox"
                   name="section_5"
                   class="section_switch"
                   hidden
                   data-section="section_5"
                   id="section_five_switch"
                {{ ($section_status['section_5'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>

            <label class="switch" for="section_five_switch"></label>

            <div class="section-count">
                <span>5</span>
            </div>
        </div>
    @endif

    <div class="container">

        {{-- HEADER --}}
        <div class="row mb-5">
            <div class="col-lg-6">

                <div class="sec-lbl lp_text_editable get_main_text_22">
                    {{ $main_text[22] ?? 'আমাদের প্যাকেজ সমূহ' }}
                </div>

                <h2 class="sec-h lp_text_editable get_main_text_23">
                    {{ $main_text[23] ?? 'আপনার কাঙ্খিত প্যাকেজটি বেছে নিন' }}
                </h2>

                <p class="sec-p mt-2 lp_text_editable get_main_text_24">
                    {{ $main_text[24] ?? 'প্যাকেজ সিলেক্ট করলে অর্ডার ফর্মে দাম আপডেট হবে।' }}
                </p>

            </div>
        </div>

        {{-- PRODUCTS GRID --}}
        <div class="row g-4" id="pGrid">

            @foreach($products as $key => $product)

                @php
                    $price = $product->sale_price > 0 ? $product->sale_price : $product->price;

                    $oldPrice = $product->sale_price > 0 ? $product->price : null;

                    $badge = $product->is_combo
                        ? 'COMBO'
                        : ($product->is_package ? 'PACKAGE' : 'HOT DEAL');

                    $badgeClass = $product->is_combo
                        ? 'hot'
                        : ($product->is_package ? 'pop' : 'hot');
                @endphp

                <div class="col-md-4">

                    <div class="p-card {{ $loop->first ? 'sel' : '' }}"
                         data-name="{{ $product->name }}"
                         data-price="৳ {{ number_format($price) }}"
                         data-pkg="{{ $product->name }} – ৳{{ number_format($price) }}"
                         onclick="selectPkg(this)">

                        {{-- CHECK ICON --}}
                        <div class="chk">
                            <i class="fas fa-check"></i>
                        </div>

                        {{-- IMAGE --}}
                        <img src="{{ asset($product->get_thumb->file_url ?? 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7') }}"
                             class="p-img">

                        {{-- BODY --}}
                        <div class="p-body">

                            {{-- BADGE --}}
                            <span class="p-badge {{ $badgeClass }}">
                                {{ $badge }}
                            </span>

                            {{-- NAME --}}
                            <div class="p-name">
                                {{ $product->name }}
                            </div>

                            {{-- DESCRIPTION --}}
                            <div class="p-desc">
                                {!! Str::limit(strip_tags($product->description), 80) !!}
                            </div>

                            {{-- PRICE --}}
                            <div class="p-price">
                                ৳ {{ number_format($price) }}

                                <span style="font-size:.7rem;font-weight:400;color:var(--muted)">
                                    / {{ $product->unit_name ?? 'set' }}
                                </span>
                            </div>

                            {{-- OLD PRICE --}}
                            @if($oldPrice)
                                <div class="p-old">
                                    ৳ {{ number_format($oldPrice) }}
                                </div>
                            @endif

                        </div>
                    </div>

                </div>

            @endforeach

        </div>

        {{-- CTA --}}
        <div class="text-center mt-4">
            <a href="#order" class="btn-main">
                <i class="fas fa-arrow-down me-2"></i> অর্ডার ফর্মে যান
            </a>
        </div>

    </div>
</section>

<hr class="div" />

<!-- VIDEO -->
<section class="video-sec {{ empty($enableEdit) && data_get($section_status, 'section_6') !== 'section_on' ? 'd-none' : '' }}">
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
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="sec-lbl lp_text_editable get_main_text_25"
                     style="{{ $style['get_style_25'] ?? '' }}">
                    {{ $main_text[25] ?? 'কার্যকারিতা প্রমাণ' }}
                </div>
                <h2 class="sec-h text-white lp_text_editable get_main_text_26" style="{{ $style['get_style_26'] ?? '' }}">
                    {{ $main_text[26] ?? 'ভিডিওতে ফিল্টারিংয়ের লাইভ ডেমো দেখুন' }}
                </h2>
                <p class="mt-3 mb-4 text-slate-300 lp_text_editable get_main_text_27"
                   style="{{ $style['get_style_27'] ?? '' }}">
                    {{ $main_text[27] ?? 'এটি পানি থেকে কিভাবে ময়লা ও আয়রন ছেঁকে বের করে, তা নিজেই দেখে নিশ্চিত হোন।' }}
                </p>
                <ul class="list-unstyled text-slate-300" style="font-size:.9rem">
                    <li class="mb-3 d-flex gap-2"><i class="fas fa-check-circle mt-1"
                                                     style="color:var(--rose);flex-shrink:0"></i><span
                            class="lp_text_editable get_main_text_28" style="{{ $style['get_style_28'] ?? '' }}">
                                {{ $main_text[28] ?? 'সহজ ৩ মিনিটে সেটআপ, কোনো প্লাম্বারের প্রয়োজন নেই' }}
                            </span></li>
                    <li class="mb-3 d-flex gap-2"><i class="fas fa-check-circle mt-1"
                                                     style="color:var(--rose);flex-shrink:0"></i><span
                            class="lp_text_editable get_main_text_29" style="{{ $style['get_style_29'] ?? '' }}">
                                {{ $main_text[29] ?? 'সিরামিক কোর ফিল্টার বার বার ধুয়ে ব্যবহার করা যায়' }}
                            </span></li>
                    <li class="d-flex gap-2">
                        <i class="fas fa-check-circle mt-1" style="color:var(--rose);flex-shrink:0"></i>
                        <span class="lp_text_editable get_main_text_30" style="{{ $style['get_style_30'] ?? '' }}">
                            {{ $main_text[30] ?? 'সুইচ ঘুরিয়ে সরাসরি এবং ফিল্টার পানি ব্যবহারের চমৎকার মেকানিজম' }}
                        </span>
                    </li>
                </ul>
            </div>
            <div class="col-lg-7">
                <section class="vid-sec">

                    <div class="vid-wrap position-relative overflow-hidden rounded-4 lp_video_editable"
                         data-video_id="1">

                        <iframe width="100%" height="420"
                                src="{{ $videos[1] ?? 'https://www.youtube.com/embed/tWPePzWo7_E' }}"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen class="rounded-4">
                        </iframe>

                    </div>
                </section>

            </div>
        </div>
    </div>
</section>

<hr class="div" />

<!-- BENEFITS -->
<section
    class="benefits {{ empty($enableEdit) && data_get($section_status, 'section_7') !== 'section_on' ? 'd-none' : '' }}">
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
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4">
                <div class="sec-lbl lp_text_editable get_main_text_33"
                     style="{{ $style['get_style_33'] ?? '' }}">
                    {{ $main_text[33] ?? 'কেন আমাদের গ্যাজেটটি সেরা?' }}
                </div>
                <h2 class="sec-h lp_text_editable get_main_text_34" style="{{ $style['get_style_34'] ?? '' }}">
                    {{ $main_text[34] ?? 'আমাদের ফিল্টারটি ব্যবহারের ৪টি বড় সুবিধা' }}
                </h2>
                <p class="sec-p mt-2 lp_text_editable get_main_text_35"
                   style="{{ $style['get_style_35'] ?? '' }}">
                    {{ $main_text[35] ?? 'বাজারে থাকা সাধারণ ফিল্টারের তুলনায় এটি অনেক বেশি উন্নত, টেকসই ও সাশ্রয়ী।' }}
                </p>
                <a href="#order" class="btn-main mt-4 d-inline-flex"><i class="fas fa-shopping-cart"></i>এখনই অর্ডার করুন</a>
            </div>
            <div class="col-lg-8">
                <div class="b-item">
                    <div class="b-num">01</div>
                    <div>
                        <div class="b-title lp_text_editable get_main_text_36"
                             style="{{ $style['get_style_36'] ?? '' }}">
                            {{ $main_text[36] ?? '৭-স্তর বিশিষ্ট রিইনফোর্সড ফিল্টারিং' }}
                        </div>
                        <div class="b-desc lp_text_editable get_main_text_37"
                             style="{{ $style['get_style_37'] ?? '' }}">
                            {{ $main_text[37] ?? 'সিরামিক ডায়াটম মেমব্রেন, কোকোনাট সেল অ্যাক্টিভেটেড কার্বন এবং মেটাল মেশসহ ৭ স্তরের সুরক্ষায় পানিকে ধুলোবালি ও জীবাণুমুক্ত করে।' }}
                        </div>
                    </div>
                </div>
                <div class="b-item">
                    <div class="b-num">02</div>
                    <div>
                        <div class="b-title lp_text_editable get_main_text_38"
                             style="{{ $style['get_style_38'] ?? '' }}">
                            {{ $main_text[38] ?? 'দুটি আউটলেট মোড (Water Mode Switching)' }}
                        </div>
                        <div class="b-desc lp_text_editable get_main_text_39"
                             style="{{ $style['get_style_39'] ?? '' }}">
                            {{ $main_text[39] ?? 'এক ক্লিকে মোড সুইচ করে ফিল্টারড পানি এবং সাধারণ ট্যাপ পানি ব্যবহার করতে পারবেন। এতে ফিল্টারের অপচয় রোধ হয়।' }}
                        </div>
                    </div>
                </div>
                <div class="b-item">
                    <div class="b-num">03</div>
                    <div>
                        <div class="b-title lp_text_editable get_main_text_40"
                             style="{{ $style['get_style_40'] ?? '' }}">
                            {{ $main_text[40] ?? '১০০% রি-ইউজেবল কার্টিজ ডিজাইন' }}
                        </div>
                        <div class="b-desc lp_text_editable get_main_text_41"
                             style="{{ $style['get_style_41'] ?? '' }}">
                            {{ $main_text[41] ?? 'ভেতরের কার্টিজ ময়লা হয়ে গেলে স্যান্ডপেপার দিয়ে হালকা ঘষে ধুয়ে নিয়ে আবার নতুনের মতো ব্যবহার করা যায়।' }}
                        </div>
                    </div>
                </div>
                <div class="b-item">
                    <div class="b-num">04</div>
                    <div>
                        <div class="b-title lp_text_editable get_main_text_42"
                             style="{{ $style['get_style_42'] ?? '' }}">
                            {{ $main_text[42] ?? 'ফুড গ্রেড ও হেভি-ডিউটি বডি ম্যাটেরিয়াল' }}
                        </div>
                        <div class="b-desc lp_text_editable get_main_text_43"
                             style="{{ $style['get_style_43'] ?? '' }}">
                            {{ $main_text[43] ?? '১০০% লিক-প্রুফ ফুড গ্রেড ABS ম্যাটেরিয়ালে তৈরি, যা মরিচারোধক এবং অনেক দিন ব্যবহারে ক্ষয় হয় না।' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<hr class="div" />

<!-- GALLERY -->
<section
    class="gallery-sec {{ empty($enableEdit) && data_get($section_status, 'section_8') !== 'section_on' ? 'd-none' : '' }}">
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
    <div class="container">
        <div class="d-flex align-items-end justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <div class="sec-lbl lp_text_editable get_main_text_31"
                     style="{{ $style['get_style_31'] ?? '' }}">
                    {{ $main_text[31] ?? 'পণ্য গ্যালারি' }}
                </div>
                <h2 class="sec-h mb-0 lp_text_editable get_main_text_32"
                    style="{{ $style['get_style_32'] ?? '' }}">
                    {{ $main_text[32] ?? 'বাস্তব ছবিতে প্রডাক্টের ডিজাইন ও কোয়ালিটি' }}
                </h2>
            </div>
        </div>
        <div class="g-grid">
            <div class="g-item g-main lp_image_editable" data-image_id="2">
                <img src="{{ asset($images[2] ?? 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?w=800&q=80') }}"
                     alt="Water Filter Setup" />
            </div>
            <div class="g-item lp_image_editable" data-image_id="3"><img
                    src="{{ asset($images[3] ?? 'https://images.unsplash.com/photo-1609766918498-bc4234034002?w=500&q=80') }}"
                    alt="Cartridge View" /></div>
            <div class="g-item lp_image_editable" data-image_id="4"><img
                    src="{{ asset($images[4] ?? 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=500&q=80') }}"
                    alt="Premium Fitting" /></div>
            <div class="g-item lp_image_editable" data-image_id="5"><img
                    src="{{ asset($images[5] ?? 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?w=500&q=80') }}"
                    alt="Flow Switch" /></div>
            <div class="g-item lp_image_editable" data-image_id="6"><img
                    src="{{ asset($images[6] ?? 'https://images.unsplash.com/photo-1609766918498-bc4234034002?w=500&q=80') }}"
                    alt="Clear Stream Water" /></div>
        </div>
    </div>
</section>

<hr class="div" />
<!-- REVIEWS -->
<section
    class="reviews {{ empty($enableEdit) && data_get($section_status, 'section_9') !== 'section_on' ? 'd-none' : '' }}">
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
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
            <div>
                <div class="sec-lbl lp_text_editable get_main_text_47"
                     style="{{ $style['get_style_47'] ?? '' }}">
                    {{ $main_text[47] ?? 'গ্রাহক প্রতিক্রিয়া' }}
                </div>
                <h2 class="sec-h mb-0 lp_text_editable get_main_text_48"
                    style="{{ $style['get_style_48'] ?? '' }}">
                    {{ $main_text[48] ?? 'আমাদের ওয়াটার ফিল্টার সম্পর্কে গ্রাহকদের মতামত' }}
                </h2>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span style="font-family:'Fraunces',serif;font-size:1.9rem;font-weight:800">৪.৮</span>
                <div>
                    <div class="stars">★★★★★</div>
                    <div style="font-size:.75rem;color:#94A3B8">৫০০০+ রিভিউ</div>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="r-card">
                    <div class="stars">★★★★★</div>
                    <p class="r-text lp_text_editable get_main_text_49"
                       style="{{ $style['get_style_49'] ?? '' }}">
                        {{ $main_text[49] ??
                            '"আগে ট্যাপের পানি খুবই লাল ও দুর্গন্ধযুক্ত ছিল। এই ফিল্টারটা লাগানোর পর থেকে পানি একদম ক্রিস্টাল ক্লিয়ার আর কোনো গন্ধ নেই। অসাধারণ প্রডাক্ট!"' }}
                    </p>
                    <div class="r-user">
                        <div class="avi">স</div>
                        <div>
                            <div class="r-name">সোহেল রানা</div>
                            <div class="r-loc">মিরপুর, ঢাকা</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="r-card">
                    <div class="stars">★★★★★</div>
                    <p class="r-text lp_text_editable get_main_text_50"
                       style="{{ $style['get_style_50'] ?? '' }}">
                        {{ $main_text[50] ??
                            '"খুবই সহজে নিজে নিজেই সেটআপ করতে পেরেছি। সুইচ দিয়ে পানির লাইন পরিবর্তন করার মেকানিজমটা খুবই কাজের। ২ হাজার টাকার ফিল্টারের কাজ করে দিল!"' }}
                    </p>
                    <div class="r-user">
                        <div class="avi" style="background:#0284C7">ম</div>
                        <div>
                            <div class="r-name">মাহমুদুল হাসান</div>
                            <div class="r-loc">উত্তরা, ঢাকা</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="r-card">
                    <div class="stars">★★★★★</div>
                    <p class="r-text lp_text_editable get_main_text_51"
                       style="{{ $style['get_style_51'] ?? '' }}">
                        {{ $main_text[51] ??
                            '"ডেলিভারির সময় জিনিস চেক করে ক্যাশ অন ডেলিভারি দিতে পেরেছি। কার্টিজটা খুলে ব্রাশ দিয়ে ধুয়ে আবার সেট করা যায় দেখে খুবই ভালো লেগেছে। ধন্যবাদ!"' }}
                    </p>
                    <div class="r-user">
                        <div class="avi" style="background:#0369A1">ফ</div>
                        <div>
                            <div class="r-name">ফারহানা আক্তার</div>
                            <div class="r-loc">চট্টগ্রাম</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<hr class="div" />

{{-- image with desc section  --}}
<section
    class="image-with-desc {{ empty($enableEdit) && data_get($section_status, 'section_10') !== 'section_on' ? 'd-none' : '' }}">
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
    <div class="container {{ $section_status['section_10'] ?? '' }}">
        {{-- image left with desc right --}}
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="img-wrapper lp_image_editable" data-image_id="7">
                    <img src="{{ asset($images[7] ?? 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?w=900&q=85&auto=format&fit=crop') }}"
                         alt="Advanced filtration" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="desc-wrapper">
                    <h3 class="sec-h lp_text_editable get_main_text_64"
                        style="{{ $style['get_style_64'] ?? '' }}">
                        {{ $main_text[64] ?? '৭-স্তর মাল্টি-স্টেপ পিউরিফিকেশন' }}
                    </h3>
                    <p class="lp_text_editable get_main_text_65" style="{{ $style['get_style_65'] ?? '' }}">
                        {{ $main_text[65] ?? 'ভেতরের সিরামিক ও কোকোনাট কার্বন কম্পোজিট স্তরের মাধ্যমে পানি থেকে ক্ষতিকর ভারী ধাতু, বালু, ময়লা ও দুর্গন্ধ সম্পূর্ণ দূর হয়।' }}
                    </p>
                </div>
            </div>
        </div>
        {{-- image  right with desc left --}}
        <div class="row align-items-center flex-row-reverse mt-5">
            <div class="col-lg-6">
                <div class="img-wrapper lp_image_editable" data-image_id="8">
                    <img src="{{ asset($images[8] ?? 'https://images.unsplash.com/photo-1609766918498-bc4234034002?w=900&q=85&auto=format&fit=crop') }}"
                         alt="Easy installation" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="desc-wrapper">
                    <h3 class="sec-h lp_text_editable get_main_text_66"
                        style="{{ $style['get_style_66'] ?? '' }}">
                        {{ $main_text[66] ?? '১০০% টুল-ফ্রি সহজ ইনস্টলেশন' }}
                    </h3>
                    <p class="lp_text_editable get_main_text_67" style="{{ $style['get_style_67'] ?? '' }}">
                        {{ $main_text[67] ?? 'যেকোনো স্ট্যান্ডার্ড ট্যাপে কোনো স্ক্রু-ড্রাইভার ছাড়াই হাত দিয়ে প্যাঁচিয়ে এই ফিল্টারটি ২ মিনিটে সেট করে ফেলা যায়।' }}
                    </p>
                </div>
            </div>
        </div>
        {{-- image left with desc right --}}
        <div class="row align-items-center mt-5">
            <div class="col-lg-6">
                <div class="img-wrapper lp_image_editable" data-image_id="9">
                    <img src="{{ asset($images[9] ?? 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=900&q=85&auto=format&fit=crop') }}"
                         alt="Durable build quality" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="desc-wrapper">
                    <h3 class="sec-h lp_text_editable get_main_text_68"
                        style="{{ $style['get_style_68'] ?? '' }}">
                        {{ $main_text[68] ?? 'ফুড গ্রেড ABS টেকসই ফ্রেম' }}
                    </h3>
                    <p class="lp_text_editable get_main_text_69" style="{{ $style['get_style_69'] ?? '' }}">
                        {{ $main_text[69] ?? 'আমরা নিশ্চিত করি শতভাগ প্রিমিয়াম ফুড গ্রেড ফিনিশ, যা দীর্ঘ মেয়াদে পানিকে আর্দ্র ও পিউরিফাইড রাখতে সহায়তা করে।' }}
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- FAQ -->
<section
    class="faq {{ empty($enableEdit) && data_get($section_status, 'section_11') !== 'section_on' ? 'd-none' : '' }}">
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
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="text-center mb-5">
                    <div class="sec-lbl lp_text_editable get_main_text_52"
                         style="{{ $style['get_style_52'] ?? '' }}">
                        {{ $main_text[52] ?? 'FAQ' }}
                    </div>
                    <h2 class="sec-h lp_text_editable get_main_text_53"
                        style="{{ $style['get_style_53'] ?? '' }}">
                        {{ $main_text[53] ?? 'সচরাচর জিজ্ঞাসিত প্রশ্নাবলী' }}
                    </h2>
                </div>
                <div class="accordion" id="facc">
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button
                                class="accordion-button lp_text_editable get_main_text_54" type="button"
                                data-bs-toggle="collapse" data-bs-target="#f1">
                                {{ $main_text[54] ?? 'এই ফিল্টারটি কি সব ধরণের কল বা ট্যাপে ফিট হবে?' }}
                            </button></h2>
                        <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#facc">
                            <div class="accordion-body lp_text_editable get_main_text_55"
                                 style="{{ $style['get_style_55'] ?? '' }}">
                                {{ $main_text[55] ?? 'হ্যাঁ, প্যাকেজের সাথে কয়েক ধরণের সিলিকন প্যাড এবং ইউনিভার্সাল কানেক্টর মাল্টিপল থ্রেড দেওয়া থাকে, যার ফলে যেকোনো ট্যাপেই খুব সহজে ফিট করা যায়।' }}
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button
                                class="accordion-button lp_text_editable get_main_text_56" type="button"
                                data-bs-toggle="collapse" data-bs-target="#f2">
                                {{ $main_text[56] ?? '১টি ফিল্টার কার্টিজ কতদিন ব্যবহার করা যাবে?' }}
                            </button></h2>
                        <div id="f2" class="accordion-collapse collapse" data-bs-parent="#facc">
                            <div class="accordion-body lp_text_editable get_main_text_57"
                                 style="{{ $style['get_style_57'] ?? '' }}">
                                {{ $main_text[57] ?? 'পানির মানের উপর নির্ভর করে সাধারণত ৩ থেকে ৬ মাস ব্যবহার করা যায়। ময়লা বেশি জমলে কার্টিজ খুলে ধুয়ে নিলে আবার ব্যবহার উপযোগী হয়।' }}
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button
                                class="accordion-button lp_text_editable get_main_text_58" type="button"
                                data-bs-toggle="collapse" data-bs-target="#f3">
                                {{ $main_text[58] ?? 'পণ্য পছন্দ না হলে কি রিটার্ন করা যাবে?' }}
                            </button></h2>
                        <div id="f3" class="accordion-collapse collapse" data-bs-parent="#facc">
                            <div class="accordion-body lp_text_editable get_main_text_59"
                                 style="{{ $style['get_style_59'] ?? '' }}">
                                {{ $main_text[59] ?? 'অবশ্যই। ডেলিভারিম্যান সামনে থাকা অবস্থায় পণ্য চেক করবেন। কোনো ক্রুটি থাকলে তাৎক্ষণিকভাবে রিটার্ন করে দিতে পারবেন।' }}
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button
                                class="accordion-button lp_text_editable get_main_text_60" type="button"
                                data-bs-toggle="collapse" data-bs-target="#f4">
                                {{ $main_text[60] ?? 'ডেলিভারি চার্জ কত এবং কতদিনে পাব?' }}
                            </button></h2>
                        <div id="f4" class="accordion-collapse collapse" data-bs-parent="#facc">
                            <div class="accordion-body lp_text_editable get_main_text_61"
                                 style="{{ $style['get_style_61'] ?? '' }}">
                                {{ $main_text[61] ?? 'সারাদেশে ক্যাশ অন ডেলিভারি দেওয়া হয়। ঢাকায় ২৪ থেকে ৪৮ ঘণ্টা এবং ঢাকার বাইরে ৩ দিনের মধ্যে হোম ডেলিভারি পৌঁছে যাবে।' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<hr class="div" />

<!-- ORDER FORM -->
@php
    $theme = [
        'primary' => 'sky',
        'primary_light' => 'sky',
        'emoji' => '💧',
        'product_title' => 'প্যাকেজটি সিলেক্ট করুন',
        'customer_title' => 'ডেলিভারি তথ্য দিন',
        'summary_title' => 'অর্ডারের বিবরণ',
        'heading' => 'বিশুদ্ধ পানির জন্য',
        'highlight' => 'আজই অর্ডার করুন',
        'type' => 'gadget',
        'mainUnit' => 'PCS',
        'subheading' => 'সহজ ও ইনস্ট্যান্ট ফিল্টারিং গ্যাজেট।',
    ];
@endphp

@include('landing-pages.checkout-form.checkoutform', [
    'theme' => $theme,
])

<hr class="div" />

<!-- FINAL CTA -->
<section
    class="final  {{ empty($enableEdit) && data_get($section_status, 'section_13') !== 'section_on' ? 'd-none' : '' }}">
    @if (isset($enableEdit))
        <div class="section-off-on-buttons">
            <input type="checkbox" name="section_thirteen" class="section_switch" hidden="hidden"
                   data-section="13" id="section_thirteen_switch"
                {{ ($section_status['section_13'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
            <label class="switch" for="section_thirteen_switch"></label>
            <div class="section-count">
                <span>13</span>
            </div>
        </div>
    @endif
    <div class="container position-relative">
        <h2 class="final-h lp_text_editable get_main_text_62" style="{{ $style['get_style_62'] ?? '' }}">
            {{ $main_text[62] ?? 'সুস্থ ও নিরাপদ জীবন নিশ্চিত করুন!' }}
        </h2>
        <p class="final-p lp_text_editable get_main_text_63" style="{{ $style['get_style_63'] ?? '' }}">
            {{ $main_text[63] ?? 'আজই কম দামে প্রিমিয়াম ট্যাপ ফিল্টার সংগ্রহ করে পরিবারের জন্য ক্ষতিকর পানি দূর করুন।' }}
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="#order" class="btn-white"><i class="fas fa-shopping-cart me-2"></i>অর্ডার করুন</a>
            <a href="https://wa.me/8801700000000" target="_blank"
               style="background:#22C55E;color:#fff;font-weight:700;font-size:.97rem;padding:14px 26px;border-radius:9px;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
                <i class="fab fa-whatsapp fa-lg"></i>WhatsApp করুন
            </a>
        </div>
        <p style="color:rgba(255,255,255,.4);font-size:.78rem;margin-top:22px">সকাল ৯টা – রাত ১০টা &nbsp;·&nbsp;
            01700-000000</p>
    </div>
</section>
{{--<!-- Floating Action Buttons -->
<div class="floating-actions">

    <a href="#order" class="floating-order">
        <i class="fas fa-shopping-cart"></i>
        <span>অর্ডার করুন</span>
    </a>

    <a href="https://wa.me/8801310993183"
       target="_blank"
       class="floating-whatsapp">
        <i class="fab fa-whatsapp"></i>
    </a>

</div>--}}
<style>
    /* Order Button - Left Side */
    .floating-order{
        position: fixed;
        left: 20px;
        bottom: 20px;
        z-index: 9999;

        display: flex;
        align-items: center;
        gap: 10px;

        background: linear-gradient(135deg,#0284C7,#0EA5E9);
        color: #fff !important;

        padding: 14px 22px;
        border-radius: 50px;

        text-decoration: none;
        font-weight: 700;

        box-shadow: 0 10px 25px rgba(2,132,199,.35);
    }

    /* WhatsApp Button - Right Side */
    .floating-whatsapp{
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 9999;

        width: 60px;
        height: 60px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #25D366;
        color: #fff !important;

        border-radius: 50%;
        font-size: 28px;
        text-decoration: none;

        box-shadow: 0 10px 25px rgba(37,211,102,.35);

        animation: whatsappPulse 2s infinite;
    }

    @keyframes whatsappPulse{
        0%{
            box-shadow:0 0 0 0 rgba(37,211,102,.6);
        }
        70%{
            box-shadow:0 0 0 15px rgba(37,211,102,0);
        }
        100%{
            box-shadow:0 0 0 0 rgba(37,211,102,0);
        }
    }

    /* Mobile */
    @media(max-width:767px){

        .floating-order{
            left: 10px;
            bottom: 85px; /* mob-bar এর উপরে */
            padding: 12px 16px;
            font-size: 14px;
        }

        .floating-whatsapp{
            right: 10px;
            bottom: 85px; /* mob-bar এর উপরে */
            width: 55px;
            height: 55px;
            font-size: 24px;
        }
    }
</style>
<footer>
    <div class="container">
        <p>© ২০২৬ PureFlow BD &nbsp;·&nbsp; <a href="#">Privacy Policy</a> &nbsp;·&nbsp; <a
                href="#">Refund Policy</a> &nbsp;·&nbsp; <a href="tel:01700000000">01700-000000</a></p>
    </div>
</footer>

<div class="mob-bar">
    <a href="https://wa.me/8801700000000" target="_blank" class="mob-wa"><i class="fab fa-whatsapp"></i></a>
    <a href="#order" class="mob-order">🛒 এখনই অর্ডার করুন — COD</a>
</div>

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
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-bottom-right",
                timeOut: 3000
            };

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

            function closeAllEditors() {
                $('.lp_text_editable').removeClass('editing-active')
                    .css('border', '1px dashed #aaaaaab3')
                    .prop('contenteditable', false)
                    .find('.text_editor').remove();
                $('.text_editor').remove();
                $('.editor_card').removeClass('show');
                activeEditableElement = null;
            }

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

            $(document).on('click dblclick', 'a:has(.lp_text_editable)', function(e) {
                e.preventDefault();
            });

            $(document).on('dblclick', '.lp_text_editable', function(e) {
                e.stopPropagation();
                closeAllEditors();

                const element = $(this);
                activeEditableElement = element;
                element.addClass('editing-active')
                    .css('border', '2px solid #0284C7')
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

                const fontSize = parseInt(element.css('font-size')) || 16;
                const fontWeight = element.css('font-weight');
                const fontStyle = element.css('font-style');
                const textDecoration = element.css('text-decoration');

                editorObj.find('.font_size').text(fontSize);
                editorObj.find('.font-bold').toggleClass('active', fontWeight === 'bold' || parseInt(
                    fontWeight) >= 700);
                editorObj.find('.font-italic').toggleClass('active', fontStyle === 'italic');
                editorObj.find('.font-underline').toggleClass('active', textDecoration.includes(
                    'underline'));

                setTimeout(() => initColorPickers(element), 50);
                setTimeout(() => element.focus(), 100);
            });

            $(document).on('click', '.close-button', function(e) {
                e.stopPropagation();
                closeAllEditors();
            });

            $(document).on('click', '.fonts', function(e) {
                e.stopPropagation();
                $(this).closest('.text_editor').find('.editor_card').toggleClass('show');
            });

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

            $(document).on('click', '.color_picker_label', function(e) {
                e.stopPropagation();
                $(this).closest('.colors').find('.color_picker').spectrum('show');
            });

            $(document).on('click', '.bg_color_picker_label', function(e) {
                e.stopPropagation();
                $(this).closest('.bg-color').find('.bg_color_picker').spectrum('show');
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('.text_editor, .lp_text_editable.editing-active').length) {
                    $('.editor_card').removeClass('show');
                }
            });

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
            function convertToEmbedUrl(url) {

                if (!url) return null;

                let videoId = null;

                // https://www.youtube.com/watch?v=xxxx
                if (url.includes("youtube.com/watch")) {
                    try {
                        videoId = new URL(url).searchParams.get("v");
                    } catch (e) {}
                }

                // https://youtu.be/xxxx
                else if (url.includes("youtu.be/")) {
                    videoId = url.split("youtu.be/")[1];
                    if (videoId && videoId.includes("?")) {
                        videoId = videoId.split("?")[0];
                    }
                }

                // already embed
                else if (url.includes("youtube.com/embed/")) {
                    videoId = url.split("embed/")[1];
                }

                if (!videoId) return null;

                return "https://www.youtube.com/embed/" + videoId;
            }
            $(document).on('click', '.video-upload-button', function() {

                const videoId = $('#video_modal_id').val();
                const embedUrl = convertToEmbedUrl($('#video_url').val().trim());

                console.log("FINAL EMBED:", embedUrl);

                if (!embedUrl) {
                    return toastr.error('Invalid YouTube URL');
                }

                $('.lp_video_editable[data-video_id="' + videoId + '"] iframe')
                    .attr('src', embedUrl);

                $('#video_modal').modal('hide');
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
            });

            $(document).on('click', '.card_list_delete_button', function(e) {
                e.stopPropagation();
                if (confirm('Delete this item?')) {
                    $(this).closest('li').remove();
                }
            });

            // ================ SECTION TOGGLES ================
            $(document).on('change', '.section_switch', function() {
                const section = $(this).data('section');
                const isChecked = $(this).is(':checked');
                const parent = $(this).closest('section, .top-notice-bar, footer');
                const container = parent.find('.container, .ctr, .topbar, .site-nav, .hero-grid, .urgency');
                container.toggleClass('section_off', !isChecked);
            });

            // ================ SAVE FUNCTION ================
            $(document).on('click', '.landing_page_save_button', function() {
                closeAllEditors();

                const button = $(this);
                const originalHtml = button.html();
                button.html('<div class="spinner-border spinner-border-sm text-white"></div>')
                    .prop('disabled', true);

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

                for (let i = 0; i <= 100; i++) {
                    const el = $(`.get_main_text_${i}`);
                    if (!el.length) continue;

                    data.content.main_text[i] = el.text().trim();
                    let style = (el.attr('style') || '').replace(
                        /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '').trim();
                    data.style[`get_style_${i}`] = style;
                }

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

                $('.section_switch').each(function() {
                    const section = $(this).data('section');
                    data.content.section_status[`section_${section}`] = $(this).is(':checked') ?
                        'section_on' : 'section_off';
                });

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

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            });
        });
    </script>
@endif

<script>
    function selectPkg(card) {
        document.querySelectorAll('.p-card').forEach(c => {
            c.classList.remove('sel');
            c.querySelector('.sel-pill').textContent = 'সিলেক্ট করুন';
        });
        card.classList.add('sel');
        card.querySelector('.sel-pill').textContent = 'সিলেক্ট করা হয়েছে';

        const name = card.dataset.name,
            price = card.dataset.price,
            pkg = card.dataset.pkg;
        document.getElementById('sumName').textContent = name;
        document.getElementById('sumPrice').textContent = price;
        document.getElementById('selSum').classList.add('show');

        const sel = document.getElementById('fpkg');
        for (let i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value === pkg) {
                sel.selectedIndex = i;
                break;
            }
        }
        if (window.innerWidth < 768) {
            setTimeout(() => document.getElementById('order').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            }), 280);
        }
    }

    function playVid() {
        document.getElementById('vPoster').style.display = 'none';
        const f = document.createElement('iframe');
        f.src = 'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0';
        f.allow = 'autoplay;encrypted-media';
        f.allowFullscreen = true;
        f.style.cssText = 'width:100%;height:100%;border:none;position:absolute;top:0;left:0';
        document.getElementById('vWrap').appendChild(f);
    }

    function doOrder() {
        const n = document.getElementById('fn').value.trim();
        const p = document.getElementById('fp').value.trim();
        const a = document.getElementById('fa').value.trim();
        if (!n || !p || !a) {
            alert('অনুগ্রহ করে নাম, ফোন ও ঠিকানা পূরণ করুন।');
            return;
        }
        const pkg = document.getElementById('fpkg').value;
        const qty = document.getElementById('fq').value;
        const msg = `💧 নতুন ফিল্টার অর্ডার!\nনাম: ${n}\nফোন: ${p}\nঠিকানা: ${a}\nপ্যাকেজ: ${pkg} × ${qty}`;
        window.open(`https://wa.me/8801700000000?text=${encodeURIComponent(msg)}`, '_blank');
    }
</script>
</body>

</html>
