<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>{{ env('APP_NAME') }} - Premium Ghee & Honey</title>

    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/spectrum.min.css') }}">
    <meta name="description" content="শতভাগ প্রাকৃতিক খাঁটি মধু ও প্রিমিয়াম দানাদার গাওয়া ঘি। সরাসরি খামার ও সুন্দরবন থেকে সংগৃহীত। Cash on Delivery।" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Fraunces:ital,wght@0,700;0,800;1,700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --r: #B45309; /* Premium Honey Amber/Gold */
            --r-l: #D97706; /* Deep Orange Amber Accent */
            --r-bg: #FFFDF9; /* Warm Milky Cream */
            --r-bd: #FEF3C7; /* Soft Honey Gold Border */
            --rose: #F59E0B; /* Golden Honey Amber */
            --forest: #15803D; /* Organic Green Accent */
            --forest-light: #F0FDF4; /* Leafy Green Background Soft */
            --dark: #291405; /* Rich Clay/Brown Typography */
            --mid: #5F370E; /* Medium Organic Earthy Brown */
            --muted: #8F5E24; /* Muted Clay Gold */
            --line: #FEF3C7; /* Clean warm line */
            --white: #fff;
            --sh: 0 12px 30px rgba(180, 83, 9, .05);
            --sh-md: 0 20px 40px rgba(180, 83, 9, .09);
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
                radial-gradient(circle at top, rgba(21, 128, 61, .05), transparent 30%),
                radial-gradient(circle at 80% 20%, rgba(217, 119, 6, .06), transparent 25%),
                linear-gradient(180deg, #fffdfa 0%, #fffbeb 60%, #fef3c7 100%);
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
            background: var(--r-l);
            color: rgba(255, 255, 255, .96);
            font-size: .82rem;
            padding: 10px 0;
            text-align: center;
            letter-spacing: .2px;
            font-weight: 500;
            border-bottom: 2px solid var(--r);
        }

        .topbar span {
            margin: 0 15px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .topbar i {
            color: #FEF3C7;
        }

        /* NAV */
        .nav-wrap {
            background: rgba(255, 253, 249, .92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(253, 230, 138, .5);
            padding: 16px 0;
            position: sticky;
            top: 0;
            z-index: 999
        }

        .brand {
            font-family: 'Fraunces', serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--r);
            text-decoration: none;
            letter-spacing: -.4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .brand i {
            color: var(--forest);
        }

        .btn-nav {
            background: var(--forest);
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
            padding: 10px 24px;
            border-radius: 50px;
            text-decoration: none;
            transition: .2s;
            box-shadow: 0 4px 12px rgba(21, 128, 61, 0.2);
        }

        .btn-nav:hover {
            background: var(--r-l);
            color: #fff
        }

        /* HERO - FULLY REDESIGNED */
        .hero {
            position: relative;
            background: linear-gradient(180deg, #fffdfa 0%, #fffbeb 100%);
            padding: 70px 0 0;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100px;
            bottom: 0;
            left: 0;
            background: linear-gradient(180deg, transparent, #fff);
            pointer-events: none;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1px solid rgba(21, 128, 61, .2);
            border-radius: 40px;
            padding: 6px 16px;
            font-size: .8rem;
            font-weight: 700;
            color: var(--forest);
            background: var(--forest-light);
            margin-bottom: 22px
        }

        .eyebrow b {
            background: var(--forest);
            color: #fff;
            border-radius: 20px;
            padding: 1px 10px;
            font-size: .75rem;
            font-weight: 700
        }

        h1.hero-title {
            font-family: 'Fraunces', serif;
            font-size: clamp(2.2rem, 5.8vw, 3.8rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -.6px;
            margin-bottom: 18px;
            color: var(--dark);
        }

        h1.hero-title .hl {
            color: var(--r-l);
            position: relative;
            display: inline-block;
        }

        .hero-sub {
            font-size: 1.05rem;
            color: var(--mid);
            line-height: 1.8;
            max-width: 480px;
            margin-bottom: 30px
        }

        .price-wrap {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            background: rgba(254, 243, 199, 0.4);
            border: 1px solid var(--r-bd);
            padding: 12px 20px;
            border-radius: 16px;
            margin-bottom: 30px
        }

        .price-new {
            font-family: 'Fraunces', serif;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--r);
            line-height: 1
        }

        .price-old {
            font-size: 1rem;
            color: #b5835c;
            text-decoration: line-through;
            margin-bottom: 4px
        }

        .price-per {
            font-size: .82rem;
            color: var(--muted);
            margin-top: 4px
        }

        .save-tag {
            background: var(--forest);
            color: #fff;
            font-size: .75rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 30px;
            letter-spacing: .3px;
            display: inline-block
        }

        .btn-main {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #15803D 0%, #166534 100%);
            color: #fff;
            font-weight: 700;
            font-size: 1.05rem;
            padding: 16px 36px;
            border-radius: 50px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: .25s;
            font-family: 'Hind Siliguri', sans-serif;
            box-shadow: 0 10px 25px rgba(21, 128, 61, .25)
        }

        .btn-main:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(21, 128, 61, .35)
        }

        .btn-wa {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #15803D;
            border: 1.5px solid rgba(21, 128, 61, .3);
            font-weight: 700;
            font-size: 1rem;
            padding: 15px 28px;
            border-radius: 50px;
            text-decoration: none;
            transition: .2s
        }

        .btn-wa:hover {
            background: var(--forest-light);
            color: var(--forest);
        }

        .trust-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--mid);
            background: #fff;
            border: 1px solid var(--r-bd);
            border-radius: 30px;
            padding: 6px 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .chip i {
            color: var(--forest);
            font-size: .85rem
        }

        .hero-photo-wrapper {
            position: relative;
            display: flex;
            justify-content: flex-end;
            align-items: flex-end;
        }

        .hero-photo-wrapper::before {
            content: '';
            position: absolute;
            inset: 10% 0 0 10%;
            background: radial-gradient(circle, rgba(217, 119, 6, .1) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
        }

        .hero-photo {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 540px;
            height: auto;
            object-fit: cover;
            border-radius: 30px 30px 0 0;
            display: block;
            border: 4px solid #fff;
            box-shadow: var(--sh-md);
        }

        @media(max-width:767px) {
            .hero-photo {
                height: 320px;
                border-radius: 20px;
                margin-top: 20px;
            }
        }

        /* STOCK STATUS */
        .stock-row {
            background: linear-gradient(90deg, #5F370E 0%, #B45309 50%, #5F370E 100%);
            color: #fff;
            padding: 13px 0;
            font-size: .85rem;
            font-weight: 600;
            text-align: center;
            box-shadow: var(--sh);
        }

        .stock-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px
        }

        .s-bar {
            width: 150px;
            height: 6px;
            background: rgba(255, 255, 255, .2);
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0
        }

        .s-fill {
            height: 100%;
            width: 85%;
            background: linear-gradient(90deg, #F59E0B 0%, #15803D 100%)
        }

        .blink {
            animation: bl 1.3s ease-in-out infinite
        }

        @keyframes bl {
            0%, 100% { opacity: 1 }
            50% { opacity: .4 }
        }

        /* SECTION HEADERS */
        .sec-lbl {
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--forest);
            margin-bottom: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .sec-h {
            font-family: 'Fraunces', serif;
            font-size: clamp(1.65rem, 3.2vw, 2.3rem);
            font-weight: 800;
            letter-spacing: -.4px;
            line-height: 1.3;
            color: var(--dark);
        }

        .sec-p {
            color: var(--muted);
            font-size: .95rem;
            max-width: 480px
        }

        hr.div {
            border: none;
            border-top: 1px solid var(--r-bd)
        }

        /* ORG SECT ALERT */
        .season-alert {
            background: #FFFDF9;
            border: 1.5px solid var(--r-bd);
            border-radius: 14px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 24px;
            box-shadow: var(--sh);
        }

        .season-alert i {
            color: var(--forest);
            font-size: 1.4rem;
            flex-shrink: 0
        }

        .season-alert strong {
            color: var(--dark);
            font-size: .95rem
        }

        .season-alert span {
            font-size: .85rem;
            color: var(--muted)
        }

        /* PRODUCTS - BOUTIQUE DESIGN */
        .products {
            padding: 75px 0;
            background: linear-gradient(180deg, #fff 0%, #fffbf2 100%)
        }

        .p-card {
            border: 2px solid var(--r-bd);
            border-radius: 20px;
            cursor: pointer;
            transition: .24s;
            overflow: hidden;
            height: 100%;
            position: relative;
            background: #fff;
            box-shadow: var(--sh);
        }

        .p-card:hover {
            border-color: var(--r);
            box-shadow: var(--sh-md);
            transform: translateY(-4px);
        }

        .p-card.sel {
            border-color: var(--forest);
            box-shadow: 0 0 0 4px rgba(21, 128, 61, .12);
            background: var(--r-bg);
        }

        .p-card.sel .sel-pill {
            background: var(--forest);
            color: #fff;
            border-color: var(--forest)
        }

        .chk {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 28px;
            height: 28px;
            background: var(--forest);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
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
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid var(--r-bd);
        }

        .p-body {
            padding: 20px
        }

        .p-badge {
            font-size: .7rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 30px;
            margin-bottom: 12px;
            display: inline-block;
            text-transform: uppercase;
        }

        .hot {
            background: var(--forest-light);
            color: var(--forest);
        }

        .pop {
            background: #FEF3C7;
            color: #B45309;
        }

        .p-name {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--dark);
            margin-bottom: 6px;
            line-height: 1.4;
        }

        .p-desc {
            font-size: .85rem;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 16px
        }

        .p-price {
            font-family: 'Fraunces', serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--r)
        }

        .p-old {
            font-size: .82rem;
            color: #bbb;
            text-decoration: line-through
        }

        .sel-pill {
            display: inline-block;
            margin-top: 14px;
            border: 1.5px solid var(--forest);
            color: var(--forest);
            font-size: .8rem;
            font-weight: 700;
            padding: 5px 18px;
            border-radius: 30px;
            transition: .2s
        }

        /* VIDEO SECTION */
        .video-sec {
            background:
                radial-gradient(circle at top center, rgba(21, 128, 61, .14), transparent 40%),
                linear-gradient(180deg, #291405 0%, #150901 100%);
            padding: 75px 0
        }

        .vid-wrap {
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .4);
            aspect-ratio: 16/9;
            position: relative;
            background: #000;
            border: 4px solid rgba(255, 255, 255, 0.05);
        }

        /* IMAGE WITH DESC */
        .image-with-desc {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, .04), transparent 34%),
                radial-gradient(circle at bottom right, rgba(217, 119, 6, .1), transparent 42%),
                linear-gradient(180deg, #291405 0%, #150901 100%);
            padding: clamp(60px, 8vw, 100px) 0
        }

        .image-with-desc .img-wrapper {
            position: relative;
            aspect-ratio: 4 / 3;
            border-radius: 24px;
            overflow: hidden;
            background: #3B1F0A;
            border: 1.5px solid rgba(254, 243, 199, .15);
            box-shadow: 0 20px 50px rgba(0, 0, 0, .45)
        }

        .image-with-desc .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            padding: 0;
            transition: transform .5s ease;
        }

        .image-with-desc .img-wrapper:hover img {
            transform: scale(1.05);
        }

        .image-with-desc .desc-wrapper {
            color: rgba(255, 255, 255, .88)
        }

        .image-with-desc .desc-wrapper .sec-h,
        .image-with-desc .desc-wrapper p {
            color: #fff
        }

        .image-with-desc .desc-wrapper p {
            font-size: .98rem;
            line-height: 1.85;
            color: #ECE0D1;
            max-width: 540px
        }

        .image-with-desc .desc-wrapper .sec-h {
            margin-bottom: 14px
        }

        /* GALLERY */
        .gallery-sec {
            padding: 75px 0;
            background: linear-gradient(180deg, #fff 0%, #fffdf5 100%)
        }

        .g-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 12px;
        }

        .g-main {
            grid-row: 1 / 3;
        }

        .g-item {
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            box-shadow: var(--sh);
            border: 2px solid #fff;
        }

        .g-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .3s ease;
        }

        .g-item:hover img {
            transform: scale(1.04);
        }

        /* BENEFITS */
        .benefits {
            padding: 75px 0;
            background: linear-gradient(180deg, #fffbf2 0%, #fef3c7 100%)
        }

        .b-item {
            display: flex;
            gap: 18px;
            align-items: flex-start;
            padding: 22px 0;
            border-bottom: 1px solid rgba(180, 83, 9, 0.15)
        }

        .b-item:last-child {
            border: none
        }

        .b-num {
            font-family: 'Fraunces', serif;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--forest);
            min-width: 44px;
            line-height: 1;
            opacity: 0.8;
        }

        .b-title {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--dark);
            margin-bottom: 5px
        }

        .b-desc {
            font-size: .88rem;
            color: var(--mid);
            line-height: 1.7
        }

        /* ORDER SECTION */
        .order-sec {
            padding: 75px 0;
            background: linear-gradient(180deg, #fff 0%, #fffcf5 100%)
        }

        .f-wrap {
            background: var(--r-bg);
            border: 2px solid var(--r-bd);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--sh-md)
        }

        .sel-sum {
            background: #fff;
            border: 2px solid var(--forest);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: none;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            box-shadow: var(--sh);
        }

        .sel-sum.show {
            display: flex
        }

        .sum-name {
            font-weight: 700;
            font-size: .95rem;
            color: var(--dark)
        }

        .sum-p {
            font-family: 'Fraunces', serif;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--forest)
        }

        .sum-lbl {
            font-size: .78rem;
            color: var(--muted);
            margin-bottom: 3px
        }

        label.lbl {
            font-weight: 600;
            font-size: .88rem;
            color: var(--mid);
            display: block;
            margin-bottom: 6px
        }

        .form-control,
        .form-select {
            border: 1.5px solid #E4D5C6;
            border-radius: 10px;
            padding: 13px 15px;
            font-size: .95rem;
            font-family: 'Hind Siliguri', sans-serif;
            transition: .2s;
            background: #fff
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--forest);
            box-shadow: 0 0 0 4px rgba(21, 128, 61, .08);
            outline: none
        }

        .btn-submit {
            width: 100%;
            background: var(--forest);
            color: #fff;
            font-weight: 700;
            font-size: 1.05rem;
            padding: 18px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: .25s;
            font-family: 'Hind Siliguri', sans-serif;
            box-shadow: 0 6px 16px rgba(21, 128, 61, 0.25);
        }

        .btn-submit:hover {
            background: #166534;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(21, 128, 61, 0.35);
        }

        .f-note {
            font-size: .8rem;
            color: var(--muted);
            text-align: center;
            margin-top: 12px
        }

        .f-note i {
            color: var(--forest);
            margin-right: 4px
        }

        /* REVIEWS */
        .reviews {
            padding: 75px 0;
            background: linear-gradient(180deg, #fffbf2 0%, #fef3c7 100%)
        }

        .r-card {
            background: #fff;
            border-radius: 18px;
            padding: 26px;
            box-shadow: var(--sh);
            height: 100%;
            border: 1px solid var(--r-bd);
        }

        .stars {
            color: var(--rose);
            font-size: .95rem;
            margin-bottom: 12px;
            letter-spacing: 1px
        }

        .r-text {
            font-size: .92rem;
            color: var(--mid);
            line-height: 1.75;
            margin-bottom: 18px;
            font-style: italic
        }

        .r-user {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .avi {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--forest);
            color: #fff;
            font-weight: 700;
            font-size: .9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0
        }

        .r-name {
            font-weight: 700;
            font-size: .9rem;
            color: var(--dark)
        }

        .r-loc {
            font-size: .78rem;
            color: var(--muted);
        }

        /* FAQ */
        .faq {
            padding: 75px 0;
            background: linear-gradient(180deg, #fff 0%, #fffbeb 100%)
        }

        .accordion-item {
            border: 1.5px solid var(--r-bd) !important;
            border-radius: 12px !important;
            margin-bottom: 10px;
            overflow: hidden;
            box-shadow: var(--sh);
        }

        .accordion-button {
            font-family: 'Hind Siliguri', sans-serif;
            font-weight: 600;
            font-size: .95rem;
            padding: 18px 20px;
            background: #fff;
            color: var(--dark)
        }

        .accordion-button:not(.collapsed) {
            background: var(--forest-light);
            color: var(--forest);
            font-weight: 700;
            box-shadow: none
        }

        .accordion-button:focus {
            box-shadow: none
        }

        .accordion-body {
            font-size: .9rem;
            color: var(--mid);
            line-height: 1.75;
            padding: 4px 20px 18px
        }

        /* FINAL CTA */
        .final {
            background:
                radial-gradient(circle at top right, rgba(21, 128, 61, .25), transparent 32%),
                linear-gradient(135deg, #291405 0%, #150901 100%);
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden
        }

        .final-h {
            font-family: 'Fraunces', serif;
            font-size: clamp(1.85rem, 4.2vw, 2.9rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 14px;
            letter-spacing: -.4px
        }

        .final-p {
            color: #ECE0D1;
            font-size: 1rem;
            margin-bottom: 35px;
            max-width: 480px;
            margin-left: auto;
            margin-right: auto
        }

        .btn-white {
            background: #fff;
            color: var(--forest);
            font-weight: 800;
            font-size: 1rem;
            padding: 16px 42px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            transition: .2s;
            font-family: 'Hind Siliguri', sans-serif;
            box-shadow: 0 4px 15px rgba(255,255,255,0.1);
        }

        .btn-white:hover {
            background: var(--forest-light);
            color: var(--forest);
        }

        /* FOOTER */
        footer {
            background: #150901;
            color: #A38C7A;
            padding: 24px 0 85px;
            font-size: .82rem;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        footer a {
            color: #D97706;
            text-decoration: none
        }

        @media(min-width:992px) {
            footer {
                padding-bottom: 24px
            }
        }

        /* MOBILE STICKY BAR */
        .mob-bar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 253, 249, .98);
            border-top: 1px solid var(--r-bd);
            padding: 11px 16px;
            z-index: 1999;
            gap: 10px;
            align-items: center;
            box-shadow: 0 -10px 25px rgba(0, 0, 0, .08)
        }

        @media(max-width:991px) {
            .mob-bar {
                display: flex
            }
        }

        .mob-order {
            flex: 1;
            background: var(--forest);
            color: #fff;
            font-weight: 700;
            font-size: .95rem;
            padding: 13px;
            border-radius: 50px;
            text-align: center;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: 'Hind Siliguri', sans-serif
        }

        .mob-wa {
            width: 48px;
            height: 48px;
            background: #25D366;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            text-decoration: none;
            flex-shrink: 0
        }

        @media(max-width:767px) {
            .f-wrap {
                padding: 24px 20px
            }

            .hero {
                padding: 40px 0 0
            }

            footer {
                padding-bottom: 78px
            }
        }

        /* Global Responsive Images */
        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* Responsive Video */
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
                border-radius: 20px;
            }

            .p-img {
                aspect-ratio: 1/1;
                height: 200px;
            }

            .g-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .g-main {
                grid-column: auto;
                grid-row: auto;
            }

            .g-item img {
                height: 220px;
            }

            .vid-wrap {
                border-radius: 16px;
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

    // Organic Default Bengali Content for Honey & Ghee
    if (empty($main_text)) {
        $main_text = [];
        $defaults = [
            0 => 'PureOrganics BD',
            1 => '🚚 সারাদেশে দ্রুত ক্যাশ অন ডেলিভারি',
            2 => '🍯 ১০০% ভেজালমুক্ত খাঁটি প্রিমিয়াম কোয়ালিটি',
            3 => '🐝 সরাসরি সুন্দরবন ও বিশ্বস্ত খামার থেকে সংগৃহীত',
            4 => 'PureOrganics BD',
            5 => '01700-000000',
            8 => '১০০% প্রাকৃতিক ও বিশুদ্ধ',
            9 => 'অর্গানিক ও ভেজালমুক্ত স্বাস্থ্যকর পণ্য',
            10 => 'শতভাগ খাঁটি র-মধু ও',
            11 => 'দানাদার গাওয়া ঘি এর মেগা কম্বো',
            12 => 'আমাদের নিজস্ব তত্ত্বাবধানে সরাসরি চাক ভাঙ্গা সুন্দরবনের খলিশা ফুলের মধু এবং দেশি গরুর দুধের জ্বাল দেওয়া সুগন্ধি গাওয়া ঘি। কোনো কেমিক্যাল বা প্রিজারভেটিভ নেই!',
            21 => 'প্যাকেজ সমূহ',
            22 => 'সেরা হেলথ অফার',
            26 => 'সীমিত সময়ের জন্য অফার',
            27 => 'আমাদের প্রডাক্ট গ্যালারি',
            28 => 'নিরাপদ খাদ্য, সুস্থ পরিবার',
            39 => 'আজই অর্ডার করুন',
            40 => 'দ্রুত ডেলিভারি সুবিধা',
            49 => 'মহা ছাড় অফার চলছে',
            50 => 'স্টক দ্রুত শেষ হয়ে যাচ্ছে',
            51 => 'মাত্র ১৫টি কম্বো প্যাক স্টকে আছে',
            60 => 'গ্যালারি',
            61 => 'অরিজিনাল প্রোডাক্ট রিভিউ',
            62 => 'আজই সংগ্রহ করুন আপনারটি',
            78 => 'কপিরাইট © 2026 PureOrganics BD',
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
        'শতভাগ প্রাকৃতিক ও র-হানি (অপ্রক্রিয়াজাত কাঁচা মধু)।',
        'ঐতিহ্যবাহী মৃদু আঁচে প্রস্তুতকৃত দানাদার আসল গাওয়া ঘি।',
        'ল্যাব টেস্টেড এবং সম্পূর্ণ প্রাকৃতিক উপায়ে বোতলজাত।',
    ];
    $subtext_four = $content['subtext_four'] ?? [
        'সুন্দরবনের আদিম বনের আসল খলিশা র-মধু',
        'শতভাগ খাঁটি দেশী গরুর মাখনের সুগন্ধি ঘি',
        'কোনো ডালডা বা কৃত্রিম সুগন্ধিমুক্ত খাবার',
    ];

    $videos = $content['videos'] ?? [
        1 => 'https://www.youtube.com/embed/Ak6BNwpM_q4',
        2 => 'https://www.youtube.com/embed/4w2PmVFegC8',
    ];

    $images = $content['images'] ?? [
        1 => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=900&q=85', // Hero Ghee & Honey Honeycomb Style
        2 => 'https://images.unsplash.com/photo-1471193945509-9ad0617afabf?w=900&q=85', // Pouring Honey
        3 => 'https://images.unsplash.com/photo-1622484211148-717af014d025?w=500&q=80', // Premium Ghee Texture
        4 => 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=500&q=80', // Honeycomb Detail
        5 => 'https://images.unsplash.com/photo-1590779033100-9f60a05a013d?w=500&q=80', // Farming/Country milk jars
        6 => 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?w=500&q=80', // Honey jar spoon
        7 => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=900&q=85',
        8 => 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=900&q=85',
        9 => 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?w=900&q=85',
        10 => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=900&q=85',
        11 => 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=900&q=85',
        12 => 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?w=900&q=85',
        13 => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=900&q=85',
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

    // Dynamic Product Cart Items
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
                'name' => '১ কেজি সুন্দরবনের র-মধু + ৫০০ গ্রাম ঘি (মেগা সেভার কম্বো)',
                'price' => 1850,
                'image' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=200&q=80',
                'type' => 'single',
            ],
            [
                'product_id' => 1,
                'package_id' => 1,
                'name' => '১ কেজি সুন্দরবনের খাঁটি র-মধু (Raw Honey)',
                'price' => 850,
                'image' => 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?w=200&q=80',
                'type' => 'package',
            ],
            [
                'product_id' => 2,
                'package_id' => null,
                'name' => '৫০০ গ্রাম প্রিমিয়াম দানাদার গাওয়া ঘি',
                'price' => 1100,
                'image' => 'https://images.unsplash.com/photo-1622484211148-717af014d025?w=200&q=80',
                'type' => 'single',
            ],
        ];
    }
@endphp

{{--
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
        <span><i class="fas fa-truck"></i> <strong class="lp_text_editable get_main_text_1" style="{{ $style['get_style_1'] ?? '' }}">{{ $main_text[1] ?? '🚚 সারাদেশে দ্রুত ক্যাশ অন ডেলিভারি' }}</strong></span>
        <span><i class="fas fa-certificate"></i> <strong class="lp_text_editable get_main_text_2" style="{{ $style['get_style_2'] ?? '' }}">{{ $main_text[2] ?? '🍯 ১০০% ভেজালমুক্ত খাঁটি প্রিমিয়াম কোয়ালিটি' }}</strong></span>
        <span><i class="fas fa-leaf"></i> <strong class="lp_text_editable get_main_text_3" style="{{ $style['get_style_3'] ?? '' }}">{{ $main_text[3] ?? '🐝 সরাসরি সুন্দরবন ও বিশ্বস্ত খামার থেকে সংগৃহীত' }}</strong></span>
    </div>
</section>
--}}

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
            <a class="brand lp_text_editable get_main_text_4" style="{{ $style['get_style_4'] ?? '' }}" href="#">
                <i class="fas fa-leaf"></i> {{ $main_text[4] ?? 'PURE ORGANIC' }}
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="tel:01700000000" class="d-none d-md-flex align-items-center gap-2 text-decoration-none"
                   style="color:var(--mid);font-size:.88rem;font-weight:600">
                    <i class="fas fa-phone-alt" style="color:var(--forest)"></i>
                    <span class="lp_text_editable get_main_text_5" style="{{ $style['get_style_5'] ?? '' }}">
                        {{ $main_text[5] ?? '০১৭০০০০০০০০' }}
                    </span>
                </a>
                <a href="#order" class="btn-nav">অর্ডার করুন</a>
            </div>
        </div>
    </nav>
</section>

{{--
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
            <i class="fas fa-seedling blink" style="color:#FEF3C7"></i>
            <span class="lp_text_editable get_main_text_6" style="{{ $style['get_style_6'] ?? '' }}">
                {!! $main_text[6] ?? ' লিমিটেড কম্বো অফার — মাত্র <strong style="color:#FEF3C7">৩৫টি মেগা প্যাক</strong> স্টকে বাকি আছে!' !!}
            </span>
            <div class="s-bar">
                <div class="s-fill"></div>
            </div>
        </div>
    </div>
</section>
--}}

<!-- REDESIGNED ORGANIC HERO -->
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
        <div class="row align-items-center g-0 pb-5">
            <div class="col-lg-6 py-4 order-2 order-lg-1 pe-lg-5">
                <div class="eyebrow">
                    <b class="lp_text_editable get_main_text_8" style="{{ $style['get_style_8'] ?? '' }}">
                        {{ $main_text[8] ?? '১০০% প্রাকৃতিক ও বিশুদ্ধ' }}
                    </b>
                    <span class="lp_text_editable get_main_text_9" style="{{ $style['get_style_9'] ?? '' }}">
                        {{ $main_text[9] ?? ' অর্গানিক ও ভেজালমুক্ত স্বাস্থ্যকর পণ্য' }}
                    </span>
                </div>
                <h1 class="hero-title">
                    <span class="lp_text_editable get_main_text_10" style="{{ $style['get_style_10'] ?? '' }}">
                        {{ $main_text[10] ?? 'শতভাগ খাঁটি র-মধু ও' }}
                    </span><br />
                    <span class="hl">
                        <span class="lp_text_editable get_main_text_11" style="{{ $style['get_style_11'] ?? '' }}">
                            {{ $main_text[11] ?? 'দানাদার গাওয়া ঘি!' }}
                        </span>
                    </span>
                </h1>
                <p class="hero-sub lp_text_editable get_main_text_12" style="{{ $style['get_style_12'] ?? '' }}">
                    {{ $main_text[12] ?? 'আমাদের নিজস্ব তত্ত্বাবধানে সরাসরি মৌয়ালদের থেকে সংগৃহীত সুন্দরবনের প্রাকৃতিক চাকের মধু এবং শতভাগ ঐতিহ্যবাহী দেশি গরুর দুধের জ্বাল দেওয়া সুগন্ধি গাওয়া ঘি।' }}
                </p>

                <div class="d-block">
                    <div class="price-wrap">
                        <div>
                            <div class="price-old lp_text_editable get_main_text_13" style="{{ $style['get_style_13'] ?? '' }}">
                                {{ $main_text[13] ?? '৳ ২৪৫০' }}
                            </div>
                            <div class="price-new lp_text_editable get_main_text_14" style="{{ $style['get_style_14'] ?? '' }}">
                                {{ $main_text[14] ?? '৳ ১৮৫০' }}
                            </div>
                            <div class="price-per lp_text_editable get_main_text_15" style="{{ $style['get_style_15'] ?? '' }}">
                                {{ $main_text[15] ?? '১ কেজি মধু + ৫০০ গ্রাম ঘি কম্বো' }}
                            </div>
                        </div>
                        <div>
                            <div class="save-tag lp_text_editable get_main_text_16" style="{{ $style['get_style_16'] ?? '' }}">
                                {{ $main_text[16] ?? '৳ ৬০০ ছাড়' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#order" class="btn-main"><i class="fas fa-shopping-basket"></i> এখনই অর্ডার করুন</a>
                    <a href="https://wa.me/8801700000000" target="_blank" class="btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp করুন</a>
                </div>
                <div class="trust-row">
                    <span class="chip"><i class="fas fa-shield-halved"></i>
                        <span class="lp_text_editable get_main_text_17" style="{{ $style['get_style_17'] ?? '' }}">
                            {{ $main_text[17] ?? 'পণ্য দেখে টাকা পরিশোধ' }}
                        </span>
                    </span>
                    <span class="chip"><i class="fas fa-certificate"></i>
                        <span class="lp_text_editable get_main_text_18" style="{{ $style['get_style_18'] ?? '' }}">
                            {{ $main_text[18] ?? '১০০% মান গ্যারান্টি' }}
                        </span>
                    </span>
                    <span class="chip"><i class="fas fa-star"></i>
                        <span class="lp_text_editable get_main_text_19" style="{{ $style['get_style_19'] ?? '' }}">
                            {{ $main_text[19] ?? '৪.৯ রেটিং · ৮০০০+ সুখী পরিবার' }}
                        </span>
                    </span>
                </div>
                <div class="season-alert">
                    <i class="fas fa-heart-pulse"></i>
                    <div>
                        <strong class="lp_text_editable get_main_text_20" style="{{ $style['get_style_20'] ?? '' }}">
                            {{ $main_text[20] ?? 'পরিবারের সুস্বাস্থ্য নিশ্চিত করুন!' }}
                        </strong>
                        <br />
                        <span class="lp_text_editable get_main_text_21" style="{{ $style['get_style_21'] ?? '' }}">
                            {{ $main_text[21] ?? 'নকল ও ভেজাল এড়াতে বেছে নিন আমাদের সরাসরি খামার থেকে আনা বিশুদ্ধ পণ্য।' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-1 order-lg-2 hero-photo-wrapper lp_image_editable" data-image_id="1">
                <img src="{{ asset($images[1] ?? 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=900&q=85') }}"
                     alt="Premium Ghee and Honey" class="hero-photo" loading="eager" />
            </div>
        </div>
    </div>
</section>

<hr class="div" />

<!-- PRODUCTS -->
<section class="products " id="products">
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
                    {{ $main_text[22] ?? 'আমাদের ডাইরেক্ট ফার্ম প্যাকেজ' }}
                </div>
                <h2 class="sec-h lp_text_editable get_main_text_23">
                    {{ $main_text[23] ?? 'আপনার প্রয়োজনীয় অফারটি সিলেক্ট করুন' }}
                </h2>
                <p class="sec-p mt-2 lp_text_editable get_main_text_24">
                    {{ $main_text[24] ?? 'প্যাকেজটি সিলেক্ট করলেই নিচে অর্ডার ফর্মে দাম আপডেট হবে।' }}
                </p>
            </div>
        </div>

        {{-- PRODUCTS GRID --}}
        <div class="row g-4" id="pGrid">
            @foreach($products as $key => $product)
                @php
                    $price = $product->sale_price > 0 ? $product->sale_price : $product->price;
                    $oldPrice = $product->sale_price > 0 ? $product->price : null;
                    $badge = $product->is_combo ? 'COMBO' : ($product->is_package ? 'PACKAGE' : 'NATURAL PURE');
                    $badgeClass = $product->is_combo ? 'hot' : ($product->is_package ? 'pop' : 'hot');
                @endphp
                <div class="col-md-4">
                    <div class="p-card {{ $loop->first ? 'sel' : '' }}"
                         data-name="{{ $product->name }}"
                         data-price="৳ {{ number_format($price) }}"
                         data-pkg="{{ $product->name }} – ৳{{ number_format($price) }}"
                         onclick="selectPkg(this)">

                        <div class="chk">
                            <i class="fas fa-check"></i>
                        </div>

                        <img src="{{ asset($product->get_thumb->file_url ?? 'https://images.unsplash.com/photo-1587049352846-4a222e784d38') }}"
                             class="p-img">

                        <div class="p-body">
                            <span class="p-badge {{ $badgeClass }}">
                                {{ $badge }}
                            </span>
                            <div class="p-name">
                                {{ $product->name }}
                            </div>
                            <div class="p-desc">
                                {!! Str::limit(strip_tags($product->description), 80) !!}
                            </div>
                            <div class="p-price">
                                ৳ {{ number_format($price) }}
                                <span style="font-size:.75rem;font-weight:400;color:var(--muted)">
                                    / {{ $product->unit_name ?? 'প্যাক' }}
                                </span>
                            </div>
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

        <div class="text-center mt-5">
            <a href="#order" class="btn-main">
                <i class="fas fa-arrow-down me-2"></i> নিচে অর্ডার ফর্মে যান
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
                <div class="sec-lbl lp_text_editable get_main_text_25" style="{{ $style['get_style_25'] ?? '' }}">
                    {{ $main_text[25] ?? 'খাঁটি মানের সরাসরি প্রমাণ' }}
                </div>
                <h2 class="sec-h text-white lp_text_editable get_main_text_26" style="{{ $style['get_style_26'] ?? '' }}">
                    {{ $main_text[26] ?? 'ভিডিওতে সরাসরি সুন্দরবনে মধু সংগ্রহের দৃশ্য দেখুন' }}
                </h2>
                <p class="mt-3 mb-4 text-amber-100/70 lp_text_editable get_main_text_27" style="{{ $style['get_style_27'] ?? '' }}">
                    {{ $main_text[27] ?? 'আমরা কোন প্রকার হিট বা কৃত্রিম উপাদান ছাড়া শতভাগ প্রাকৃতিকভাবে চাক ভাঙ্গা র-মধু মৌয়ালদের থেকে সংগ্রহ করি এবং হাইজিন মেনে বোতলজাত করি।' }}
                </p>
                <ul class="list-unstyled text-amber-50/80" style="font-size:.9rem">
                    <li class="mb-3 d-flex gap-2"><i class="fas fa-leaf mt-1" style="color:var(--rose);flex-shrink:0"></i><span
                            class="lp_text_editable get_main_text_28" style="{{ $style['get_style_28'] ?? '' }}">
                                {{ $main_text[28] ?? 'জঙ্গল থেকে সরাসরি সংগৃহীত ১০০% অপ্রক্রিয়াজাত মধু' }}
                            </span></li>
                    <li class="mb-3 d-flex gap-2"><i class="fas fa-leaf mt-1" style="color:var(--rose);flex-shrink:0"></i><span
                            class="lp_text_editable get_main_text_29" style="{{ $style['get_style_29'] ?? '' }}">
                                {{ $main_text[29] ?? 'দেশী গরুর দুধের আসল মাখন থেকে তৈরি দানাদার সুগন্ধি ঘি' }}
                            </span></li>
                    <li class="d-flex gap-2">
                        <i class="fas fa-leaf mt-1" style="color:var(--rose);flex-shrink:0"></i>
                        <span class="lp_text_editable get_main_text_30" style="{{ $style['get_style_30'] ?? '' }}">
                            {{ $main_text[30] ?? 'শতভাগ ল্যাব টেস্টেড ও ক্ষতিকর কেমিক্যাল বা প্রিজারভেটিভ মুক্ত' }}
                        </span>
                    </li>
                </ul>
            </div>
            <div class="col-lg-7">
                <section class="vid-sec">
                    <div class="vid-wrap position-relative overflow-hidden rounded-4 lp_video_editable" data-video_id="1">
                        <iframe width="100%" height="420"
                                src="{{ $videos[1] ?? 'https://www.youtube.com/embed/Ak6BNwpM_q4' }}"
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

<!-- BENEFITS (ORGANIC 4 HEALTH ADVANTAGES) -->
<section class="benefits {{ empty($enableEdit) && data_get($section_status, 'section_7') !== 'section_on' ? 'd-none' : '' }}">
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
                <div class="sec-lbl lp_text_editable get_main_text_33" style="{{ $style['get_style_33'] ?? '' }}">
                    {{ $main_text[33] ?? 'কেন আমাদের পণ্য সেরা?' }}
                </div>
                <h2 class="sec-h lp_text_editable get_main_text_34" style="{{ $style['get_style_34'] ?? '' }}">
                    {{ $main_text[34] ?? 'আমাদের ঘি ও মধুর ৪টি অনন্য বৈশিষ্ট্য' }}
                </h2>
                <p class="sec-p mt-2 lp_text_editable get_main_text_35" style="{{ $style['get_style_35'] ?? '' }}">
                    {{ $main_text[35] ?? 'বাজারে সস্তা ও কেমিক্যালযুক্ত ঘি-মধুর তুলনায় আমাদের পণ্য সম্পূর্ণ ন্যাচারাল, প্রিজারভেটিভমুক্ত এবং স্বাস্থ্যসম্মত।' }}
                </p>
                <a href="#order" class="btn-main mt-4 d-inline-flex"><i class="fas fa-shopping-basket"></i> এখনই অর্ডার করুন</a>
            </div>
            <div class="col-lg-8">
                <div class="b-item">
                    <div class="b-num">01</div>
                    <div>
                        <div class="b-title lp_text_editable get_main_text_36" style="{{ $style['get_style_36'] ?? '' }}">
                            {{ $main_text[36] ?? '১০০% র-হানি বা অপ্রক্রিয়াজাত কাঁচা মধু' }}
                        </div>
                        <div class="b-desc lp_text_editable get_main_text_37" style="{{ $style['get_style_37'] ?? '' }}">
                            {{ $main_text[37] ?? 'আমাদের মধু প্রসেসিং বা হিট করা হয় না, যার ফলে মধুর পুষ্টি উপাদান, রোগ প্রতিরোধকারী এনজাইম ও আসল সুবাস থাকে অক্ষুণ্ণ।' }}
                        </div>
                    </div>
                </div>
                <div class="b-item">
                    <div class="b-num">02</div>
                    <div>
                        <div class="b-title lp_text_editable get_main_text_38" style="{{ $style['get_style_38'] ?? '' }}">
                            {{ $main_text[38] ?? 'সনাতন পদ্ধতিতে তৈরি দানাদার ঘি' }}
                        </div>
                        <div class="b-desc lp_text_editable get_main_text_39" style="{{ $style['get_style_39'] ?? '' }}">
                            {{ $main_text[39] ?? 'দেশি গরুর আসল মাখন থেকে অত্যন্ত সুনির্দিষ্ট তাপে মৃদু আঁচে প্রস্তুত করার কারণে ঘির সুবাস হয় তীব্র এবং টেক্সচার হয় চমৎকার দানাদার।' }}
                        </div>
                    </div>
                </div>
                <div class="b-item">
                    <div class="b-num">03</div>
                    <div>
                        <div class="b-title lp_text_editable get_main_text_40" style="{{ $style['get_style_40'] ?? '' }}">
                            {{ $main_text[40] ?? 'কোনো কৃত্রিম সুগন্ধি বা ডালডামুক্ত' }}
                        </div>
                        <div class="b-desc lp_text_editable get_main_text_41" style="{{ $style['get_style_41'] ?? '' }}">
                            {{ $main_text[41] ?? 'আমাদের ঘি তৈরিতে কোনো প্রকার ডালডা, পাম অয়েল বা কেমিক্যাল ব্যবহার করা হয় না। সম্পূর্ণ প্রাকৃতিকভাবেই এর স্বাদ এবং মান থাকে স্থায়ী।' }}
                        </div>
                    </div>
                </div>
                <div class="b-item">
                    <div class="b-num">04</div>
                    <div>
                        <div class="b-title lp_text_editable get_main_text_42" style="{{ $style['get_style_42'] ?? '' }}">
                            {{ $main_text[42] ?? 'রোগ প্রতিরোধ ক্ষমতা ও এনার্জি বুস্টার' }}
                        </div>
                        <div class="b-desc lp_text_editable get_main_text_43" style="{{ $style['get_style_43'] ?? '' }}">
                            {{ $main_text[43] ?? 'নিয়মিত খাঁটি মধু এবং দানাদার ঘি খেলে শরীরের দুর্বলতা দূর হয়, হজমশক্তি বাড়ে এবং শরীরের ইমিউনিটি প্রাকৃতিকভাবে বৃদ্ধি পায়।' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<hr class="div" />

<!-- GALLERY -->
<section class="gallery-sec {{ empty($enableEdit) && data_get($section_status, 'section_8') !== 'section_on' ? 'd-none' : '' }}">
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
                <div class="sec-lbl lp_text_editable get_main_text_31" style="{{ $style['get_style_31'] ?? '' }}">
                    {{ $main_text[31] ?? 'পণ্য গ্যালারি' }}
                </div>
                <h2 class="sec-h mb-0 lp_text_editable get_main_text_32" style="{{ $style['get_style_32'] ?? '' }}">
                    {{ $main_text[32] ?? 'বাস্তব ছবিতে ঘি ও মধুর প্রাকৃতিক রূপ' }}
                </h2>
            </div>
        </div>
        <div class="g-grid">
            <div class="g-item g-main lp_image_editable" data-image_id="2">
                <img src="{{ asset($images[2] ?? 'https://images.unsplash.com/photo-1471193945509-9ad0617afabf?w=800&q=80') }}"
                     alt="Pouring Honey" />
            </div>
            <div class="g-item lp_image_editable" data-image_id="3"><img
                    src="{{ asset($images[3] ?? 'https://images.unsplash.com/photo-1622484211148-717af014d025?w=500&q=80') }}"
                    alt="Boutique Ghee Spoon" /></div>
            <div class="g-item lp_image_editable" data-image_id="4"><img
                    src="{{ asset($images[4] ?? 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=500&q=80') }}"
                    alt=" honeycomb close" /></div>
            <div class="g-item lp_image_editable" data-image_id="5"><img
                    src="{{ asset($images[5] ?? 'https://images.unsplash.com/photo-1590779033100-9f60a05a013d?w=500&q=80') }}"
                    alt="Country natural style" /></div>
            <div class="g-item lp_image_editable" data-image_id="6"><img
                    src="{{ asset($images[6] ?? 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?w=500&q=80') }}"
                    alt="Honey Spoon setup" /></div>
        </div>
    </div>
</section>

<hr class="div" />

<!-- REVIEWS -->
<section class="reviews {{ empty($enableEdit) && data_get($section_status, 'section_9') !== 'section_on' ? 'd-none' : '' }}">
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
                <div class="sec-lbl lp_text_editable get_main_text_47" style="{{ $style['get_style_47'] ?? '' }}">
                    {{ $main_text[47] ?? 'গ্রাহক প্রতিক্রিয়া' }}
                </div>
                <h2 class="sec-h mb-0 lp_text_editable get_main_text_48" style="{{ $style['get_style_48'] ?? '' }}">
                    {{ $main_text[48] ?? 'আমাদের ঘি ও মধুর স্বাদ নিয়ে কাস্টমারদের মতামত' }}
                </h2>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span style="font-family:'Fraunces',serif;font-size:1.9rem;font-weight:800;color:var(--r)">৪.৯</span>
                <div>
                    <div class="stars">★★★★★</div>
                    <div style="font-size:.75rem;color:var(--muted)">৮০০০+ রিভিউ</div>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="r-card">
                    <div class="stars">★★★★★</div>
                    <p class="r-text lp_text_editable get_main_text_49" style="{{ $style['get_style_49'] ?? '' }}">
                        {{ $main_text[49] ??
                            '"আমি এই পেজ থেকে ১ কেজি মধু আর ৫০০ গ্রাম ঘি অর্ডার করেছিলাম। ঘি এর দানাদার টেক্সচার আর ঘ্রাণ একদম খাঁটি গরুর দুধের ঘি এর মত ছিল। আর মধুটাও অসাধারণ ছিল।"' }}
                    </p>
                    <div class="r-user">
                        <div class="avi">স</div>
                        <div>
                            <div class="r-name">সাদিয়া রহমান</div>
                            <div class="r-loc">মিরপুর, ঢাকা</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="r-card">
                    <div class="stars">★★★★★</div>
                    <p class="r-text lp_text_editable get_main_text_50" style="{{ $style['get_style_50'] ?? '' }}">
                        {{ $main_text[50] ??
                            '"অরিজিনাল প্রাকৃতিক মধু খুঁজে পাওয়া খুব কঠিন ছিল। এই ফার্স্ট টাইম একদম অরিজিনাল মধু টেস্ট করতে পারলাম। দানাদার ঘিটাও অনেক ভালো ছিল। সেলারের চমৎকার বিহেভিয়ারে আমি মুগ্ধ!"' }}
                    </p>
                    <div class="r-user">
                        <div class="avi" style="background:var(--forest)">ম</div>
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
                    <p class="r-text lp_text_editable get_main_text_51" style="{{ $style['get_style_51'] ?? '' }}">
                        {{ $main_text[51] ??
                            '"পার্সেল হাতে পাওয়ার পর খুলে টেস্ট করে ডেলিভারিম্যানকে টাকা দিয়েছি। খাঁটি জিনিসের জন্য তাদের এই ব্যবস্থা সত্যিই অসাধারণ। রেগুলার কাস্টমার হয়ে গেলাম!"' }}
                    </p>
                    <div class="r-user">
                        <div class="avi" style="background:var(--r)">ফ</div>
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

<!-- IMAGE WITH DESCRIPTION SECTION (NATURAL THEME) -->
<section class="image-with-desc {{ empty($enableEdit) && data_get($section_status, 'section_10') !== 'section_on' ? 'd-none' : '' }}">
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
        {{-- Row 1 --}}
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="img-wrapper lp_image_editable" data-image_id="7">
                    <img src="{{ asset($images[7] ?? 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=900&q=85') }}"
                         alt="Advanced Honeycombs" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="desc-wrapper">
                    <h3 class="sec-h lp_text_editable get_main_text_64" style="{{ $style['get_style_64'] ?? '' }}">
                        {{ $main_text[64] ?? '১০০% আসল সুন্দরবনের খলিশা মধু' }}
                    </h3>
                    <p class="lp_text_editable get_main_text_65" style="{{ $style['get_style_65'] ?? '' }}">
                        {{ $main_text[65] ?? 'মৌমাছির প্রাকৃতিক বাসা থেকে প্রথাগত পদ্ধতিতে সংগৃহীত র-হানি বা অপ্রক্রিয়াজাত মধু। কোনো কৃত্রিম উপায়ে প্রক্রিয়াজাত বা অতিরিক্ত হিট ছাড়াই বোতলজাত করা হয়।' }}
                    </p>
                </div>
            </div>
        </div>
        {{-- Row 2 --}}
        <div class="row align-items-center flex-row-reverse mt-5">
            <div class="col-lg-6">
                <div class="img-wrapper lp_image_editable" data-image_id="8">
                    <img src="{{ asset($images[8] ?? 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=900&q=85') }}"
                         alt="Pure Ghee Production" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="desc-wrapper">
                    <h3 class="sec-h lp_text_editable get_main_text_66" style="{{ $style['get_style_66'] ?? '' }}">
                        {{ $main_text[66] ?? 'দানাদার সুগন্ধি গাওয়া ঘি' }}
                    </h3>
                    <p class="lp_text_editable get_main_text_67" style="{{ $style['get_style_67'] ?? '' }}">
                        {{ $main_text[67] ?? 'শতভাগ দেশি গরুর দুধের আসল মাখন মৃদু আঁচে জ্বাল দিয়ে তৈরি সুস্বাদু ও পুষ্টিকর দানাদার ঘি। যার অতুলনীয় স্বাদ আর রাজকীয় সুবাস আপনার খাবারের স্বাদ বাড়িয়ে দেবে বহুগুণ।' }}
                    </p>
                </div>
            </div>
        </div>
        {{-- Row 3 --}}
        <div class="row align-items-center mt-5">
            <div class="col-lg-6">
                <div class="img-wrapper lp_image_editable" data-image_id="9">
                    <img src="{{ asset($images[9] ?? 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?w=900&q=85') }}"
                         alt="Secure package jars" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="desc-wrapper">
                    <h3 class="sec-h lp_text_editable get_main_text_68" style="{{ $style['get_style_68'] ?? '' }}">
                        {{ $main_text[68] ?? 'সম্পূর্ণ নিরাপদ এয়ারটাইট গ্লাস জার' }}
                    </h3>
                    <p class="lp_text_editable get_main_text_69" style="{{ $style['get_style_69'] ?? '' }}">
                        {{ $main_text[69] ?? 'আমরা নিশ্চিত করি শতভাগ ফুড গ্রেড এয়ারটাইট গ্লাস প্যাকেজিং। যা মধু বা ঘি-এর গুণাগুণ নষ্ট হওয়া থেকে দীর্ঘমেয়াদে সুরক্ষিত রাখে।' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq {{ empty($enableEdit) && data_get($section_status, 'section_11') !== 'section_on' ? 'd-none' : '' }}">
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
                    <div class="sec-lbl lp_text_editable get_main_text_52" style="{{ $style['get_style_52'] ?? '' }}">
                        {{ $main_text[52] ?? 'FAQ' }}
                    </div>
                    <h2 class="sec-h lp_text_editable get_main_text_53" style="{{ $style['get_style_53'] ?? '' }}">
                        {{ $main_text[53] ?? 'সচরাচর জিজ্ঞাসিত প্রশ্নাবলী' }}
                    </h2>
                </div>
                <div class="accordion" id="facc">
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button
                                class="accordion-button lp_text_editable get_main_text_54" type="button"
                                data-bs-toggle="collapse" data-bs-target="#f1">
                                {{ $main_text[54] ?? 'আপনাদের মধু কি শীতে জমে যায়? জমে গেলে কি সেটি ভেজাল?' }}
                            </button></h2>
                        <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#facc">
                            <div class="accordion-body lp_text_editable get_main_text_55" style="{{ $style['get_style_55'] ?? '' }}">
                                {{ $main_text[55] ?? 'প্রাকৃতিক কাঁচা মধু (বিশেষ করে সরিষা ও লিচু ফুলের মধু) শীতকালে হালকা দানাদার আকারে জমতে পারে, যাকে ক্রিস্টালাইজেশন বলা হয়। বিজ্ঞানসম্মতভাবে এটি খাঁটি মধুর একটি স্বাভাবিক বৈশিষ্ট্য, ভেজালের লক্ষণ নয়।' }}
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button
                                class="accordion-button lp_text_editable get_main_text_56" type="button"
                                data-bs-toggle="collapse" data-bs-target="#f2">
                                {{ $main_text[56] ?? 'ঘি তৈরিতে কি কোনো ভেজাল ফ্যাট ব্যবহার করা হয়?' }}
                            </button></h2>
                        <div id="f2" class="accordion-collapse collapse" data-bs-parent="#facc">
                            <div class="accordion-body lp_text_editable get_main_text_57" style="{{ $style['get_style_57'] ?? '' }}">
                                {{ $main_text[57] ?? 'না, আমাদের ঘি শতভাগ গরুর দুধের আসল মাখন বা ক্রিম থেকে ধীর আঁচে ঐতিহ্যবাহী পদ্ধতিতে প্রস্তুত করা হয়। এতে কোনো ডালডা, ভেজিটেবল ফ্যাট বা কৃত্রিম সুগন্ধি মেশানো হয় না।' }}
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button
                                class="accordion-button lp_text_editable get_main_text_58" type="button"
                                data-bs-toggle="collapse" data-bs-target="#f3">
                                {{ $main_text[58] ?? 'অর্ডার করার পর পণ্য চেক করে নেওয়া যাবে কি?' }}
                            </button></h2>
                        <div id="f3" class="accordion-collapse collapse" data-bs-parent="#facc">
                            <div class="accordion-body lp_text_editable get_main_text_59" style="{{ $style['get_style_59'] ?? '' }}">
                                {{ $main_text[59] ?? 'অবশ্যই। ডেলিভারিম্যান সামনে থাকা অবস্থায় আপনি পার্সেলটি খুলে স্বাদ ও সুবাস পরীক্ষা করতে পারবেন। কোনো অসন্তুষ্টি থাকলে তাৎক্ষণিকভাবে কোনো চার্জ ছাড়াই রিটার্ন করে দিতে পারবেন।' }}
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button
                                class="accordion-button lp_text_editable get_main_text_60" type="button"
                                data-bs-toggle="collapse" data-bs-target="#f4">
                                {{ $main_text[60] ?? 'ডেলিভারি পেতে কতদিন সময় লাগবে?' }}
                            </button></h2>
                        <div id="f4" class="accordion-collapse collapse" data-bs-parent="#facc">
                            <div class="accordion-body lp_text_editable get_main_text_61" style="{{ $style['get_style_61'] ?? '' }}">
                                {{ $main_text[61] ?? 'সারাদেশে ক্যাশ অন ডেলিভারি দেওয়া হয়। ঢাকায় ২৪ থেকে ৪৮ ঘণ্টার মধ্যে এবং ঢাকার বাইরে ৩ থেকে ৪ দিনের মধ্যে হোম ডেলিভারি পেয়ে যাবেন।' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<hr class="div" />

<!-- ORDER FORM (CHECKOUT INCLUSION) -->
@php
    $theme = [
        'primary' => 'green',
        'primary_light' => 'green',
        'emoji' => '🍯',
        'product_title' => 'প্যাকেজটি সিলেক্ট করুন',
        'customer_title' => 'ডেলিভারি তথ্য দিন',
        'summary_title' => 'অর্ডারের বিবরণ',
        'heading' => 'বিশুদ্ধ প্রাকৃতিক সুরক্ষায়',
        'highlight' => 'আজই অর্ডার করুন',
        'type' => 'organic_food',
        'mainUnit' => 'প্যাক',
        'subheading' => 'রসায়নিক ও ভেজালমুক্ত সম্পূর্ণ খাঁটি ও সুস্বাদু অর্গানিক খাদ্য।',
    ];
@endphp

@include('landing-pages.checkout-form.checkoutform', [
    'theme' => $theme,
])

<hr class="div" />

<!-- FINAL CTA -->
<section class="final {{ empty($enableEdit) && data_get($section_status, 'section_13') !== 'section_on' ? 'd-none' : '' }}">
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
            {{ $main_text[62] ?? 'সুস্থ ও নিরাপদ পরিবার নিশ্চিত করুন!' }}
        </h2>
        <p class="final-p lp_text_editable get_main_text_63" style="{{ $style['get_style_63'] ?? '' }}">
            {{ $main_text[63] ?? 'আজই কম দামে খাঁটি ও সুস্বাদু র-মধু ও দানাদার গাওয়া ঘি সংগ্রহ করে পরিবারের সুস্থতা নিশ্চিত করুন।' }}
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="#order" class="btn-white"><i class="fas fa-shopping-basket me-2"></i> অর্ডার করুন</a>
            <a href="https://wa.me/8801700000000" target="_blank"
               style="background:#22C55E;color:#fff;font-weight:700;font-size:.97rem;padding:14px 26px;border-radius:50px;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
                <i class="fab fa-whatsapp fa-lg"></i> WhatsApp করুন
            </a>
        </div>
        <p style="color:rgba(255,255,255,.4);font-size:.78rem;margin-top:22px">সকাল ৯টা – রাত ১০টা &nbsp;·&nbsp;
            01700-000000</p>
    </div>
</section>

<!-- Floating Action Buttons -->
<style>
    /* Order Button - Left Side (Organic Amber Theme) */
    .floating-order {
        position: fixed;
        left: 20px;
        bottom: 20px;
        z-index: 9999;

        display: flex;
        align-items: center;
        gap: 10px;

        background: linear-gradient(135deg, #15803D, #166534);
        color: #fff !important;

        padding: 14px 22px;
        border-radius: 50px;

        text-decoration: none;
        font-weight: 700;

        box-shadow: 0 10px 25px rgba(21, 128, 61, 0.3);
    }

    /* WhatsApp Button - Right Side */
    .floating-whatsapp {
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

        box-shadow: 0 10px 25px rgba(37, 211, 102, .35);
        animation: whatsappPulse 2s infinite;
    }

    @keyframes whatsappPulse {
        0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, .6); }
        70% { box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
    }

    /* Mobile view */
    @media(max-width:767px) {
        .floating-order {
            left: 10px;
            bottom: 85px; /* Above mobile sticky bar */
            padding: 12px 16px;
            font-size: 14px;
        }

        .floating-whatsapp {
            right: 10px;
            bottom: 85px; /* Above mobile sticky bar */
            width: 55px;
            height: 55px;
            font-size: 24px;
        }
    }
</style>

<a href="#order" class="floating-order">
    <i class="fas fa-shopping-basket"></i>
    <span>অর্ডার করুন</span>
</a>

<a href="https://wa.me/8801700000000" target="_blank" class="floating-whatsapp">
    <i class="fab fa-whatsapp"></i>
</a>

<footer>
    <div class="container">
        <p>© ২০২৬ PureOrganics BD &nbsp;·&nbsp; <a href="#">Privacy Policy</a> &nbsp;·&nbsp; <a
                href="#">Refund Policy</a> &nbsp;·&nbsp; <a href="tel:01700000000">01700-000000</a></p>
    </div>
</footer>

<div class="mob-bar">
    <a href="https://wa.me/8801700000000" target="_blank" class="mob-wa"><i class="fab fa-whatsapp"></i></a>
    <a href="#order" class="mob-order">🍯 এখনই অর্ডার করুন — COD</a>
</div>

<script src="{{ asset('landing-page/assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('landing-page/assets/js/bootstrap.bundle.min.js') }}"></script>

@if (isset($enableEdit))
    <!-- Admin Edit Modals -->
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

    {{-- video modal --}}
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

    <!-- Admin Action Buttons -->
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
                    .css('border', '2px solid #15803D')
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

                if (url.includes("youtube.com/watch")) {
                    try {
                        videoId = new URL(url).searchParams.get("v");
                    } catch (e) {}
                }
                else if (url.includes("youtu.be/")) {
                    videoId = url.split("youtu.be/")[1];
                    if (videoId && videoId.includes("?")) {
                        videoId = videoId.split("?")[0];
                    }
                }
                else if (url.includes("youtube.com/embed/")) {
                    videoId = url.split("embed/")[1];
                }

                if (!videoId) return null;
                return "https://www.youtube.com/embed/" + videoId;
            }
            $(document).on('click', '.video-upload-button', function() {
                const videoId = $('#video_modal_id').val();
                const embedUrl = convertToEmbedUrl($('#video_url').val().trim());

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
        const msg = `🍯 নতুন কম্বো অর্ডার!\nনাম: ${n}\nফোন: ${p}\nঠিকানা: ${a}\nপ্যাকেজ: ${pkg} × ${qty}`;
        window.open(`https://wa.me/8801700000000?text=${encodeURIComponent(msg)}`, '_blank');
    }
</script>
</body>

</html>
