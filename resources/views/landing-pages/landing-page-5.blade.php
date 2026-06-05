<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>{{ env('APP_NAME') }} - Landing Page</title>

    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/spectrum.min.css') }}">
    <meta name="description" content="দিনাজপুরের সেরা তাজা চায়না-৩ লিচু। সরাসরি বাগান থেকে। Cash on Delivery।" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Fraunces:ital,wght@0,700;0,800;1,700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --r: #B61E41;
            --r-l: #E04B62;
            --r-bg: #FFF2ED;
            --r-bd: #F4C9D0;
            --rose: #FF7B8C;
            --dark: #2A1320;
            --mid: #594453;
            --muted: #7D6B75;
            --line: #E9D7D8;
            --white: #fff;
            --sh: 0 10px 28px rgba(92, 23, 40, .08);
            --sh-md: 0 18px 48px rgba(92, 23, 40, .18);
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
                radial-gradient(circle at top, rgba(255, 123, 140, .11), transparent 28%),
                linear-gradient(180deg, #fffdfc 0%, #fff5f0 56%, #fff1ec 100%);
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
            border-bottom: 1px solid rgba(233, 215, 216, .8);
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
                radial-gradient(circle at top right, rgba(255, 123, 140, .14), transparent 26%),
                linear-gradient(180deg, #fffaf8 0%, #fff1ea 100%);
            padding: 56px 0 0;
            overflow: hidden
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1px solid rgba(182, 30, 65, .14);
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
            background: linear-gradient(135deg, #B31A3E 0%, #E35C72 100%);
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
            background: linear-gradient(135deg, #B61E41 0%, #E04B62 100%);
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
            box-shadow: 0 12px 24px rgba(139, 30, 45, .22)
        }

        .btn-main:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 16px 30px rgba(139, 30, 45, .28)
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
            color: var(--rose);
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
            background: linear-gradient(90deg, #5A1627 0%, #7B1F36 55%, #5A1627 100%);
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
            width: 75%;
            background: linear-gradient(90deg, #E96B7A 0%, #A8183A 100%)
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
            background: linear-gradient(180deg, #fff 0%, #fdf4f1 100%)
        }

        .p-card {
            border: 2px solid var(--line);
            border-radius: 14px;
            cursor: pointer;
            transition: .22s;
            overflow: hidden;
            height: 100%;
            position: relative
        }

        .p-card:hover {
            border-color: var(--r-bd);
            box-shadow: var(--sh-md)
        }

        .p-card.sel {
            border-color: var(--r);
            box-shadow: 0 0 0 3px rgba(168, 24, 58, .1)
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
            background: #FBE1E5;
            color: #A8183A
        }

        .pop {
            background: #FDEBD8;
            color: #9B4B17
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
                radial-gradient(circle at top center, rgba(255, 123, 140, .14), transparent 38%),
                linear-gradient(180deg, #2A1320 0%, #431625 100%);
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
            background: linear-gradient(135deg, #B61E41, #5B1528);
            transition: .3s
        }

        .vid-poster:hover {
            background: linear-gradient(135deg, #E04B62, #B61E41)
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
                radial-gradient(circle at bottom right, rgba(255, 123, 140, .18), transparent 42%),
                linear-gradient(180deg, #1f1018 0%, #2d1621 100%);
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
            background: #000;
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
            background: linear-gradient(180deg, #fff 0%, #fff4ef 100%)
        }

        .g-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            grid-template-rows: 200px 200px;
            gap: 10px
        }

        .g-main {
            grid-row: 1/3
        }

        .g-item {
            border-radius: 10px;
            overflow: hidden
        }

        .g-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: .4s
        }

        .g-item:hover img {
            transform: scale(1.05)
        }

        @media(max-width:767px) {
            .g-grid {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: 180px 140px 140px
            }

            .g-main {
                grid-row: auto;
                grid-column: 1/3
            }
        }

        /* BENEFITS */
        .benefits {
            padding: 68px 0;
            background: linear-gradient(180deg, #fff6f4 0%, #fde8e4 100%)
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
            background: linear-gradient(180deg, #fff 0%, #fff4ef 100%)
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
            box-shadow: 0 0 0 3px rgba(185, 28, 28, .09);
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
            background: linear-gradient(180deg, #fff6f4 0%, #fde8e4 100%)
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
            background: linear-gradient(180deg, #fff 0%, #fff4ef 100%)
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
                radial-gradient(circle at top right, rgba(255, 123, 140, .2), transparent 32%),
                linear-gradient(135deg, #6E162B 0%, #2A1320 100%);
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
            background: #1B1017;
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
            background: rgba(255, 250, 248, .98);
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

        // If no main_text provided, populate with Bengali demo/example strings for the editor preview
        if (empty($main_text)) {
            $main_text = [];
            $defaults = [
                0 => 'FreshBD',
                1 => '🚚 সারাদেশে ডেলিভারি',
                2 => '💰 Cash on Delivery',
                3 => '🌿 কেমিক্যাল মুক্ত · প্রাকৃতিকভাবে পাকানো',
                4 => 'আজরাই শপ',
                8 => '১০০% প্রাকৃতিক ও খাঁটি',
                9 => 'বিশেষ অফার',
                10 => 'আপনার পছন্দের আম',
                21 => 'মূল্য তালিকা',
                22 => 'সেরা প্যাকেজ সমূহ',
                26 => 'অবিশ্বাস্য ছাড় চলছে',
                27 => 'আমাদের বাগান থেকে',
                28 => 'সরাসরি দেখুন, তারপর কিনুন',
                39 => 'অর্ডার করুন এখন',
                40 => 'দ্রুত ডেলিভারি',
                49 => 'অফার সীমিত সময়ের জন্য',
                50 => 'স্টক দ্রুত ফুরিয়ে যাচ্ছে',
                51 => 'মাত্র ৯টি স্টক অবশিষ্ট',
                60 => 'গ্যালারি',
                61 => 'বাগানের ঝলক',
                62 => 'প্রতিটি ছবি সরাসরি বাগান, সংগ্রহ ও প্যাকেজিং দেখায়।',
                78 => 'কপিরাইট © 2026 আজরাই শপ',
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
            // Provide Bengali demo cart items for the page preview
            $cartItems = [
                [
                    'product_id' => 1,
                    'package_id' => null,
                    'name' => 'হিমসাগর আম - ১ কেজি',
                    'price' => 240,
                    'image' => asset('landing-page/landing-page-5/assets/images/mango1.jpg'),
                    'type' => 'single',
                ],
                [
                    'product_id' => 1,
                    'package_id' => 1,
                    'name' => 'হিমসাগর আম - ৩ কেজি (সেভ ১০%)',
                    'price' => 680,
                    'image' => asset('landing-page/landing-page-5/assets/images/mango2.jpg'),
                    'type' => 'package',
                ],
                [
                    'product_id' => 2,
                    'package_id' => null,
                    'name' => 'সোনাভরি আম - ১ কেজি',
                    'price' => 199,
                    'image' => asset('landing-page/landing-page-5/assets/images/mango3.jpg'),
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
                style="{{ $style['get_style_1'] ?? '' }}">{{ $main_text[1] ?? '🚚 সারাদেশে ডেলিভারি' }}</span>
            <span class="lp_text_editable get_main_text_2"
                style="{{ $style['get_style_2'] ?? '' }}">{{ $main_text[2] ?? '💰 Cash on Delivery' }}</span>
            <span class="lp_text_editable get_main_text_3"
                style="{{ $style['get_style_3'] ?? '' }}">{{ $main_text[3] ?? '🌿 কেমিক্যাল মুক্ত · প্রাকৃতিকভাবে পাকানো' }}</span>
        </div>
    </section>

    <section
        class="{{ empty($enableEdit) && data_get($section_status, 'section_2') !== 'section_on' ? 'd-none' : '' }}">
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
                    {{ $main_text[4] ?? 'FreshBD' }}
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

    <section
        class="{{ empty($enableEdit) && data_get($section_status, 'section_3') !== 'section_on' ? 'd-none' : '' }}">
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
                <i class="fas fa-hourglass-half blink" style="color:#F87171"></i>
                <span class="lp_text_editable get_main_text_6" style="{{ $style['get_style_6'] ?? '' }}">
                    {{ $main_text[6] ?? ' সিজন শেষ হচ্ছে — মাত্র <strong style="color:#F87171">১২০ কেজি</strong> বাকি' }}
                </span>
                <div class="s-bar">
                    <div class="s-fill"></div>
                </div>
                <span class="lp_text_editable get_main_text_7" style="{{ $style['get_style_7'] ?? '' }}">
                    {{ $main_text[7] ?? '৭৫% বিক্রি হয়েছে' }}
                </span>
            </div>
        </div>
    </section>

    <!-- HERO -->
    <section
        class="hero {{ empty($enableEdit) && data_get($section_status, 'section_4') !== 'section_on' ? 'd-none' : '' }}">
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
            <div class="row align-items-end g-0">
                <div class="col-lg-6 py-5 pe-lg-5">
                    <div class="eyebrow">
                        <b class="lp_text_editable get_main_text_8" style="{{ $style['get_style_8'] ?? '' }}">
                            {{ $main_text[8] ?? 'সিজন' }}
                        </b>
                        <span class="lp_text_editable get_main_text_9" style="{{ $style['get_style_9'] ?? '' }}">
                            {{ $main_text[9] ?? ' মে–জুন ২০২৫ · শেষ সুযোগ' }}
                        </span>
                    </div>
                    <h1 class="hero-title">
                        <span class="lp_text_editable get_main_text_10" style="{{ $style['get_style_10'] ?? '' }}">
                            {{ $main_text[10] ?? 'তাজা দিনাজপুর লিচু' }}
                        </span>,<br />
                        <span class="lp_text_editable get_main_text_11" style="{{ $style['get_style_11'] ?? '' }}">
                            {{ $main_text[11] ?? 'সরাসরি বাগান থেকে' }}
                        </span>
                    </h1>
                    <p class="hero-sub lp_text_editable get_main_text_12" style="{{ $style['get_style_12'] ?? '' }}">
                        {{ $main_text[12] ?? 'আমাদের লিচু সরাসরি দিনাজপুরের বাগান থেকে সংগ্রহ করা হয়, যা তার মিষ্টতা এবং রসালো স্বাদের জন্য বিখ্যাত।' }}
                    </p>
                    <div class="price-wrap">
                        <div>
                            <div class="price-old lp_text_editable get_main_text_13"
                                style="{{ $style['get_style_13'] ?? '' }}">
                                {{ $main_text[13] ?? '৳ ৩৫০' }}
                            </div>
                            <div class="price-new lp_text_editable get_main_text_14"
                                style="{{ $style['get_style_14'] ?? '' }}">
                                {{ $main_text[14] ?? '৳ ২৮০' }}
                            </div>
                            <div class="price-per lp_text_editable get_main_text_15"
                                style="{{ $style['get_style_15'] ?? '' }}">
                                {{ $main_text[15] ?? 'প্রতি কেজি · ঢাকায় ফ্রি ডেলিভারি' }}
                            </div>
                        </div>
                        <div>
                            <div class="save-tag lp_text_editable get_main_text_16"
                                style="{{ $style['get_style_16'] ?? '' }}">
                                {{ $main_text[16] ?? '২০% ছাড়' }}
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
                                {{ $main_text[17] ?? 'Cash on Delivery' }}
                            </span>
                        </span>
                        <span class="chip"><i class="fas fa-undo"></i>
                            <span class="lp_text_editable get_main_text_18"
                                style="{{ $style['get_style_18'] ?? '' }}">
                                {{ $main_text[18] ?? 'রিটার্ন গ্যারান্টি' }}
                            </span>
                        </span>
                        <span class="chip"><i class="fas fa-star"></i>
                            <span class="lp_text_editable get_main_text_19"
                                style="{{ $style['get_style_19'] ?? '' }}">
                                {{ $main_text[19] ?? '৪.৯ রেটিং · ৩০০০+ গ্রাহক' }}
                            </span>
                        </span>
                    </div>
                    <div class="season-alert">
                        <i class="fas fa-calendar-xmark"></i>
                        <div>
                            <strong class="lp_text_editable get_main_text_20"
                                style="{{ $style['get_style_20'] ?? '' }}">
                                {{ $main_text[20] ?? 'সতর্কতা: লিচুর সিজন প্রায় শেষ!' }}
                            </strong><br />
                            <span class="lp_text_editable get_main_text_21"
                                style="{{ $style['get_style_21'] ?? '' }}">
                                {{ $main_text[21] ?? 'জুনের পর আর পাওয়া যাবে না। এখনই অর্ডার করুন।' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-flex justify-content-end align-items-end lp_image_editable" data-image_id="1">
                    <img src="{{ asset($images[1] ?? 'https://images.unsplash.com/photo-1615484477778-ca3b77940c25?w=900&q=85&auto=format&fit=crop') }}"
                        alt="তাজা দিনাজপুর লিচু" class="hero-photo" loading="eager" />
                </div>
            </div>
        </div>
    </section>

    <hr class="div" />

    <!-- PRODUCTS -->
    <section
        class="products {{ empty($enableEdit) && data_get($section_status, 'section_5') !== 'section_on' ? 'd-none' : '' }}"
        id="products">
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

        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6">
                    <div class="sec-lbl lp_text_editable get_main_text_22"
                        style="{{ $style['get_style_22'] ?? '' }}">
                        {{ $main_text[22] ?? 'আমাদের পণ্য' }}
                    </div>
                    <h2 class="sec-h lp_text_editable get_main_text_23" style="{{ $style['get_style_23'] ?? '' }}">
                        {{ $main_text[23] ?? 'আপনার প্যাকেজ বেছে নিন' }}
                    </h2>
                    <p class="sec-p mt-2 lp_text_editable get_main_text_24"
                        style="{{ $style['get_style_24'] ?? '' }}">
                        {{ $main_text[24] ?? 'কার্ড সিলেক্ট করলে নিচের অর্ডার ফর্মে স্বয়ংক্রিয়ভাবে যোগ হবে।' }}
                    </p>
                </div>
            </div>
            <div class="row g-4" id="pGrid">

                <div class="col-md-4">
                    <div class="p-card" data-name="চায়না-৩ লিচু – ৩ কেজি" data-price="৳ ৮৪০"
                        data-pkg="চায়না-৩ লিচু ৩ কেজি – ৳৮৪০" onclick="selectPkg(this)">
                        <div class="chk"><i class="fas fa-check"></i></div>
                        <img src="https://images.pexels.com/photos/17201892/pexels-photo-17201892.jpeg"
                            alt="চায়না লিচু" class="p-img" />
                        <div class="p-body">
                            <span class="p-badge hot">সিজন স্পেশাল</span>
                            <div class="p-name">চায়না-৩ লিচু</div>
                            <div class="p-desc">দিনাজপুরের বিখ্যাত চায়না-৩ — বড়, মিষ্টি ও রসালো।</div>
                            <div class="p-price">৳ ৮৪০ <span
                                    style="font-size:.7rem;font-weight:400;color:var(--muted);font-family:'Hind Siliguri',sans-serif">/
                                    ৩ কেজি</span></div>
                            <div class="p-old">৳ ১,০৫০</div>
                            <div class="sel-pill">সিলেক্ট করুন</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-card sel" data-name="চায়না-৩ + বেদানা মিক্স – ৫ কেজি" data-price="৳ ১,৪০০"
                        data-pkg="মিক্স ৫ কেজি – ৳১,৪০০" onclick="selectPkg(this)">
                        <div class="chk"><i class="fas fa-check"></i></div>
                        <img src="https://m.media-amazon.com/images/I/71TC+sjgRFL._SL1024_.jpg" alt="মিক্স লিচু"
                            class="p-img" />
                        <div class="p-body">
                            <span class="p-badge pop">সবচেয়ে জনপ্রিয়</span>
                            <div class="p-name">চায়না-৩ + বেদানা মিক্স</div>
                            <div class="p-desc">দুই জাতের লিচু — স্বাদ ভিন্ন, মান একই সেরা।</div>
                            <div class="p-price">৳ ১,৪০০ <span
                                    style="font-size:.7rem;font-weight:400;color:var(--muted);font-family:'Hind Siliguri',sans-serif">/
                                    ৫ কেজি</span></div>
                            <div class="p-old">৳ ১,৭৫০</div>
                            <div class="sel-pill">সিলেক্ট করা হয়েছে</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-card" data-name="ফ্যামিলি বক্স – ১০ কেজি" data-price="৳ ২,৮০০"
                        data-pkg="ফ্যামিলি ১০ কেজি – ৳২,৮০০" onclick="selectPkg(this)">
                        <div class="chk"><i class="fas fa-check"></i></div>
                        <img src="https://m.media-amazon.com/images/I/61n4I6GDauL._SL1024_.jpg" alt="ফ্যামিলি বক্স"
                            class="p-img" />
                        <div class="p-body">
                            <span class="p-badge hot">বেস্ট ভ্যালু</span>
                            <div class="p-name">ফ্যামিলি বক্স</div>
                            <div class="p-desc">পুরো পরিবার বা অফিস গিফটের জন্য আদর্শ।</div>
                            <div class="p-price">৳ ২,৮০০ <span
                                    style="font-size:.7rem;font-weight:400;color:var(--muted);font-family:'Hind Siliguri',sans-serif">/
                                    ১০ কেজি</span></div>
                            <div class="p-old">৳ ৩,৫০০</div>
                            <div class="sel-pill">সিলেক্ট করুন</div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="text-center mt-4">
                <a href="#order" class="btn-main"><i class="fas fa-arrow-down me-2"></i>অর্ডার ফর্মে যান</a>
            </div>
        </div>
    </section>

    <hr class="div" />

    <!-- VIDEO -->
    <section
        class="video-sec {{ empty($enableEdit) && data_get($section_status, 'section_6') !== 'section_on' ? 'd-none' : '' }}">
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
                        {{ $main_text[25] ?? 'আমাদের বাগান' }}
                    </div>
                    <h2 class="sec-h lp_text_editable get_main_text_26" style="{{ $style['get_style_26'] ?? '' }}">
                        {{ $main_text[26] ?? 'বাগান থেকে সরাসরি আপনার কাছে' }}
                    </h2>
                    <p class="mt-3 mb-4 lp_text_editable get_main_text_27"
                        style="{{ $style['get_style_27'] ?? '' }}">
                        {{ $main_text[27] ?? 'দিনাজপুরের সবুজ লিচু বাগান থেকে সকালে সংগ্রহ করে সেদিনই প্যাক করা হয়।' }}
                    </p>
                    <ul class="list-unstyled" style="font-size:.9rem;color:var(--mid)">
                        <li class="mb-3 d-flex gap-2"><i class="fas fa-check-circle mt-1"
                                style="color:var(--r);flex-shrink:0"></i><span
                                class="lp_text_editable get_main_text_28" style="{{ $style['get_style_28'] ?? '' }}">
                                {{ $main_text[28] ?? 'সকালে বাগান থেকে সংগ্রহ, বিকেলে ডিসপ্যাচ' }}
                            </span></li>
                        <li class="mb-3 d-flex gap-2"><i class="fas fa-check-circle mt-1"
                                style="color:var(--r);flex-shrink:0"></i><span
                                class="lp_text_editable get_main_text_29" style="{{ $style['get_style_29'] ?? '' }}">
                                {{ $main_text[29] ?? 'ঠান্ডা ও আর্দ্র প্যাকেজিং, তাজা থাকে বেশি' }}
                            </span></li>
                        <li class="d-flex gap-2"><i class="fas fa-check-circle mt-1"
                                style="color:var(--r);flex-shrink:0"></i><span
                                class="lp_text_editable get_main_text_30" style="{{ $style['get_style_30'] ?? '' }}">
                                {{ $main_text[30] ?? 'ঢাকায় পরদিন সকালেই ডেলিভারি' }}
                            </span></li>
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
                        {{ $main_text[33] ?? 'আমাদের সুবিধা' }}
                    </div>
                    <h2 class="sec-h lp_text_editable get_main_text_34" style="{{ $style['get_style_34'] ?? '' }}">
                        {{ $main_text[34] ?? 'বাজারের লিচুর থেকে আমাদের লিচু কেন আলাদা?' }}
                    </h2>
                    <p class="sec-p mt-2 lp_text_editable get_main_text_35"
                        style="{{ $style['get_style_35'] ?? '' }}">
                        {{ $main_text[35] ?? 'আমাদের লিচু কেন সবচেয়ে ভালো? কারণ আমরা গুণমানের কোনো আপস করি না।' }}
                    </p>
                    <a href="#order" class="btn-main mt-4 d-inline-flex"><i class="fas fa-shopping-cart"></i>অর্ডার
                        করুন</a>
                </div>
                <div class="col-lg-8">
                    <div class="b-item">
                        <div class="b-num">01</div>
                        <div>
                            <div class="b-title lp_text_editable get_main_text_36"
                                style="{{ $style['get_style_36'] ?? '' }}">
                                {{ $main_text[36] ?? 'কেমিক্যাল মুক্ত, সম্পূর্ণ প্রাকৃতিক' }}
                            </div>
                            <div class="b-desc lp_text_editable get_main_text_37"
                                style="{{ $style['get_style_37'] ?? '' }}">
                                {{ $main_text[37] ?? 'আমাদের লিচু কোনো কেমিক্যাল ছাড়াই প্রাকৃতিকভাবে পাকানো হয়।' }}
                            </div>
                        </div>
                    </div>
                    <div class="b-item">
                        <div class="b-num">02</div>
                        <div>
                            <div class="b-title lp_text_editable get_main_text_38"
                                style="{{ $style['get_style_38'] ?? '' }}">
                                {{ $main_text[38] ?? 'দিনাজপুরের সেরা বাগান থেকে' }}
                            </div>
                            <div class="b-desc lp_text_editable get_main_text_39"
                                style="{{ $style['get_style_39'] ?? '' }}">
                                {{ $main_text[39] ??
                                    'মিডলম্যান নেই। দিনাজপুর ও ঠাকুরগাঁওয়ের বিশ্বস্ত বাগানিদের সাথে সরাসরি
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    চুক্তি।' }}
                            </div>
                        </div>
                    </div>
                    <div class="b-item">
                        <div class="b-num">03</div>
                        <div>
                            <div class="b-title lp_text_editable get_main_text_40"
                                style="{{ $style['get_style_40'] ?? '' }}">
                                {{ $main_text[40] ?? 'আর্দ্র প্যাকেজিং, দ্রুত ডেলিভারি' }}
                            </div>
                            <div class="b-desc lp_text_editable get_main_text_41"
                                style="{{ $style['get_style_41'] ?? '' }}">
                                {{ $main_text[41] ?? 'লিচু তাজা রাখতে বিশেষ প্যাকিং। ঢাকায় ২৪ ঘণ্টায়, সারাদেশে ৭২ ঘণ্টায়।' }}
                            </div>
                        </div>
                    </div>
                    <div class="b-item">
                        <div class="b-num">04</div>
                        <div>
                            <div class="b-title lp_text_editable get_main_text_42"
                                style="{{ $style['get_style_42'] ?? '' }}">
                                {{ $main_text[42] ?? 'COD + সম্পূর্ণ রিটার্ন গ্যারান্টি' }}
                            </div>
                            <div class="b-desc lp_text_editable get_main_text_43"
                                style="{{ $style['get_style_43'] ?? '' }}">
                                {{ $main_text[43] ?? 'লিচু পেয়ে দেখুন, পছন্দ হলে টাকা দিন। মান খারাপ হলে ফুল রিফান্ড।' }}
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
                        {{ $main_text[31] ?? 'আমাদের লিচুর ছবি' }}
                    </div>
                    <h2 class="sec-h mb-0 lp_text_editable get_main_text_32"
                        style="{{ $style['get_style_32'] ?? '' }}">
                        {{ $main_text[32] ?? 'তাজা, রসালো ও মিষ্টি' }}
                    </h2>
                </div>
            </div>
            <div class="g-grid">
                <div class="g-item g-main lp_image_editable" data-image_id="2" style="height:410px">
                    <img src="{{ asset($images[2] ?? 'landing-page/landing-page-5/assets/images/p1.webp') }}"
                        alt="তাজা লিচু" />
                </div>
                <div class="g-item lp_image_editable" data-image_id="3"><img
                        src="{{ asset($images[3] ?? 'landing-page/landing-page-5/assets/images/p2.webp') }}"
                        alt="চায়না-৩ লিচু" /></div>
                <div class="g-item lp_image_editable" data-image_id="4"><img
                        src="{{ asset($images[4] ?? 'landing-page/landing-page-5/assets/images/p3.webp') }}"
                        alt="লিচুর থোকা" /></div>
                <div class="g-item lp_image_editable" data-image_id="5"><img
                        src="{{ asset($images[5] ?? 'landing-page/landing-page-5/assets/images/p4.webp') }}"
                        alt="লাল লিচু" /></div>
                <div class="g-item lp_image_editable" data-image_id="6"><img
                        src="{{ asset($images[6] ?? 'landing-page/landing-page-5/assets/images/p5.webp') }}"
                        alt="কাটা লিচু" /></div>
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
                        {{ $main_text[47] ?? 'গ্রাহক রিভিউ' }}
                    </div>
                    <h2 class="sec-h mb-0 lp_text_editable get_main_text_48"
                        style="{{ $style['get_style_48'] ?? '' }}">
                        {{ $main_text[48] ?? 'আমাদের গ্রাহকরা আমাদের লিচু সম্পর্কে কী বলছেন?' }}
                    </h2>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span style="font-family:'Fraunces',serif;font-size:1.9rem;font-weight:800">৪.৯</span>
                    <div>
                        <div class="stars">★★★★★</div>
                        <div style="font-size:.75rem;color:#bbb">৩০০০+ রিভিউ</div>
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
                                '"এত মিষ্টি লিচু ঢাকায় বাজারে পাওয়া যায় না। একদম দিনাজপুরের আসল স্বাদ।
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                বাচ্চারা খুব খুশি!"' }}
                        </p>
                        <div class="r-user">
                            <div class="avi">স</div>
                            <div>
                                <div class="r-name">সাজেদা বেগম</div>
                                <div class="r-loc">ধানমন্ডি, ঢাকা</div>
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
                                '"অর্ডার দিয়েছিলাম রাতে, পরদিন সকালেই লিচু পেলাম। COD সুবিধায় নিরাপদে অর্ডার
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                করেছিলাম।"' }}
                        </p>
                        <div class="r-user">
                            <div class="avi" style="background:#D97706">ম</div>
                            <div>
                                <div class="r-name">মাহমুদ ভাই</div>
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
                                '"প্রতি বছর দিনাজপুর থেকে আনাতাম, এবার FreshBD থেকে নিলাম। একই স্বাদ, বরং আরও
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                তাজা!"' }}
                        </p>
                        <div class="r-user">
                            <div class="avi" style="background:#0369A1">ফ</div>
                            <div>
                                <div class="r-name">ফারহান আহমেদ</div>
                                <div class="r-loc">সিলেট</div>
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
                        <img src="{{ asset($images[7] ?? 'https://images.unsplash.com/photo-1615484477778-ca3b77940c25?w=900&q=85&auto=format&fit=crop') }}"
                            alt="Image" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="desc-wrapper">
                        <h3 class="sec-h lp_text_editable get_main_text_64"
                            style="{{ $style['get_style_64'] ?? '' }}">
                            {{ $main_text[64] ?? 'Our Services' }}
                        </h3>
                        <p class="lp_text_editable get_main_text_65" style="{{ $style['get_style_65'] ?? '' }}">
                            {{ $main_text[65] ?? 'We provide the best services to our customers with a focus on quality and satisfaction.' }}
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
                        <h3 class="sec-h lp_text_editable get_main_text_66"
                            style="{{ $style['get_style_66'] ?? '' }}">
                            {{ $main_text[66] ?? 'Customer Support' }}
                        </h3>
                        <p class="lp_text_editable get_main_text_67" style="{{ $style['get_style_67'] ?? '' }}">
                            {{ $main_text[67] ?? 'Our customer support team is available 24/7 to assist you with any inquiries or issues you may have.' }}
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
                        <h3 class="sec-h lp_text_editable get_main_text_68"
                            style="{{ $style['get_style_68'] ?? '' }}">
                            {{ $main_text[68] ?? 'Quality Assurance' }}
                        </h3>
                        <p class="lp_text_editable get_main_text_69" style="{{ $style['get_style_69'] ?? '' }}">
                            {{ $main_text[69] ?? 'We have a strict quality assurance process to ensure that our products meet the highest standards before reaching our customers.' }}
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
                            {{ $main_text[53] ?? 'সচরাচর জিজ্ঞাসা' }}
                        </h2>
                    </div>
                    <div class="accordion" id="facc">
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button
                                    class="accordion-button lp_text_editable get_main_text_54" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#f1">
                                    {{ $main_text[54] ?? 'ডেলিভারি কতদিনে পাব?' }}
                                </button></h2>
                            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#facc">
                                <div class="accordion-body lp_text_editable get_main_text_55"
                                    style="{{ $style['get_style_55'] ?? '' }}">
                                    {{ $main_text[55] ?? 'ঢাকায় ২৪ ঘণ্টা, সারাদেশে ৭২ ঘণ্টার মধ্যে ডেলিভারি।' }}
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button
                                    class="accordion-button lp_text_editable get_main_text_56" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#f2">
                                    {{ $main_text[56] ?? 'লিচু কতদিন তাজা থাকবে?' }}
                                </button></h2>
                            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#facc">
                                <div class="accordion-body lp_text_editable get_main_text_57"
                                    style="{{ $style['get_style_57'] ?? '' }}">
                                    {{ $main_text[57] ?? 'সাধারণ তাপমাত্রায় ২-৩ দিন, ফ্রিজে রাখলে ৫-৭ দিন পর্যন্ত' }}
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button
                                    class="accordion-button lp_text_editable get_main_text_58" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#f3">
                                    {{ $main_text[58] ?? 'লিচু নষ্ট হলে কি রিফান্ড পাব?' }}
                                </button></h2>
                            <div id="f3" class="accordion-collapse collapse" data-bs-parent="#facc">
                                <div class="accordion-body lp_text_editable get_main_text_59"
                                    style="{{ $style['get_style_59'] ?? '' }}">
                                    {{ $main_text[59] ?? 'অবশ্যই। ডেলিভারির সময় চেক করুন। মান খারাপ হলে রিপ্লেস বা ফুল রিফান্ড।' }}
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button
                                    class="accordion-button lp_text_editable get_main_text_60" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#f4">
                                    {{ $main_text[60] ?? 'আর কতদিন লিচু পাওয়া যাবে?' }}
                                </button></h2>
                            <div id="f4" class="accordion-collapse collapse" data-bs-parent="#facc">
                                <div class="accordion-body lp_text_editable get_main_text_61"
                                    style="{{ $style['get_style_61'] ?? '' }}">
                                    {{ $main_text[61] ?? 'সাধারণত জুন মাসের শেষ পর্যন্ত লিচুর মৌসুম। স্টক শেষ হলে' }}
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
            'primary' => 'red',
            'primary_light' => 'red',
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
                {{ $main_text[62] ?? 'এবারের মৌসুমে মিস করবেন না!' }}
            </h2>
            <p class="final-p lp_text_editable get_main_text_63" style="{{ $style['get_style_63'] ?? '' }}">
                {{ $main_text[63] ?? 'বছরে একবারই পাওয়া যায় এই মিষ্টি লিচু। দেরি করলে আর নাও পেতে পারেন।' }}
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="#order" class="btn-white"><i class="fas fa-shopping-cart me-2"></i>অর্ডার করুন</a>
                <a href="https://wa.me/8801700000000" target="_blank"
                    style="background:#22C55E;color:#fff;font-weight:700;font-size:.97rem;padding:14px 26px;border-radius:9px;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
                    <i class="fab fa-whatsapp fa-lg"></i>WhatsApp করুন
                </a>
            </div>
            <p style="color:rgba(255,255,255,.4);font-size:.78rem;margin-top:22px">সকাল ৮টা – রাত ১০টা &nbsp;·&nbsp;
                01700-000000</p>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>© ২০২৫ FreshBD &nbsp;·&nbsp; <a href="#">Privacy Policy</a> &nbsp;·&nbsp; <a
                    href="#">Refund Policy</a> &nbsp;·&nbsp; <a href="tel:01700000000">01700-000000</a></p>
        </div>
    </footer>

    <div class="mob-bar">
        <a href="https://wa.me/8801700000000" target="_blank" class="mob-wa"><i class="fab fa-whatsapp"></i></a>
        <a href="#order" class="mob-order">🛒 এখনই অর্ডার করুন — COD</a>
    </div>

    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script src="{{ asset('landing-page/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('landing-page/assets/js/bootstrap.bundle.min.js') }}"></script>
    {{-- <script src="{{ asset('landing-page/assets/js/landing-page-edit.js') }}"></script> --}}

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


    <script>
        function selectPkg(card) {
            document.querySelectorAll('.p-card').forEach(c => {
                c.classList.remove('sel');
                c.querySelector('.sel-pill').textContent = 'সিলেক্ট করুন';
            });
            card.classList.add('sel');
            card.querySelector('.sel-pill').textContent = 'সিলেক্ট করা হয়েছে';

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
            f.src = 'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0'; // replace with real video ID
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
            const msg = `🍒 নতুন লিচু অর্ডার!\nনাম: ${n}\nফোন: ${p}\nঠিকানা: ${a}\nপ্যাকেজ: ${pkg} × ${qty}`;
            window.open(`https://wa.me/8801700000000?text=${encodeURIComponent(msg)}`, '_blank');
        }
    </script>
</body>

</html>
