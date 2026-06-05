<!doctype html>
<html lang="bn">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $landingPage->title ?? 'Landing Page' }}</title>
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/spectrum.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('landing-page/landing-page-1/assets/css/style.css') }}"> --}}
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
    <link
        href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;600;700;800&family=Noto+Serif+Bengali:wght@300;400;600&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --cp: #D4860A;
            --cd: #1C1C1C;
            --cg: #2A6B35;
            --cbg: #FAFAF8;
            --cs: #FFFFFF;
            --cb: #E8E3D8;
            --ct: #3A3A3A;
            --cm: #7A7A72;
            --ca: #FDF6E8;
            --cu: #C0392B;
            --r: 14px;
            --ssm: 0 2px 12px rgba(0, 0, 0, .06);
            --smd: 0 6px 28px rgba(0, 0, 0, .10);
            --slg: 0 16px 48px rgba(0, 0, 0, .13);
            --tr: all .22s ease;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'Hind Siliguri', sans-serif;
            background: var(--cbg);
            color: var(--ct);
            font-size: 15px;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        .topbar {
            background: var(--cg);
            color: rgba(255, 255, 255, .92);
            text-align: center;
            font-size: .8rem;
            font-weight: 600;
            padding: 8px 12px;
        }

        .topbar span {
            margin: 0 12px;
        }

        .site-nav {
            position: sticky;
            top: 0;
            z-index: 999;
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--cb);
        }

        .nav-inner,
        .ctr {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .brand {
            font-family: 'DM Serif Display', serif;
            font-size: 1.55rem;
            color: var(--cd);
            text-decoration: none;
        }

        .brand em {
            color: var(--cp);
            font-style: normal;
        }

        .btn-nav,
        .btn-p,
        .btn-wa,
        .btn-sub,
        .sticky-b .sbo {
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: var(--tr);
        }

        .btn-nav {
            background: var(--cp);
            color: #fff;
            font-weight: 700;
            font-size: .9rem;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 4px 16px rgba(212, 134, 10, .35);
        }

        .btn-nav:hover,
        .btn-p:hover,
        .btn-wa:hover,
        .btn-sub:hover,
        .sticky-b .sbo:hover {
            transform: translateY(-1px);
        }

        .btn-p,
        .btn-sub,
        .sticky-b .sbo {
            background: var(--cp);
            color: #fff;
            font-weight: 700;
            border-radius: 50px;
            box-shadow: 0 6px 20px rgba(212, 134, 10, .4);
        }

        .btn-p {
            padding: 13px 30px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-wa {
            background: #25D366;
            color: #fff;
            font-weight: 700;
            padding: 13px 22px;
            border-radius: 50px;
            box-shadow: 0 6px 18px rgba(37, 211, 102, .35);
        }

        .section-wrap {
            padding: 72px 0;
        }

        .section-alt {
            background: var(--cs);
        }

        .eyebrow {
            font-size: .77rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--cp);
            margin-bottom: 8px;
        }

        .stitle {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(1.7rem, 3vw, 2.3rem);
            color: var(--cd);
            line-height: 1.2;
            margin-bottom: 10px;
        }

        .sdesc {
            color: var(--cm);
            font-size: .95rem;
            max-width: 560px;
        }

        .hero-grid {
            max-width: 1140px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: stretch;
            min-height: 560px;
            background: var(--cs);
            overflow: hidden;
        }

        .hero-content {
            padding: 60px 48px 60px 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--ca);
            border: 1px solid #e8d9b0;
            color: var(--cp);
            font-size: .78rem;
            font-weight: 700;
            padding: 5px 13px;
            border-radius: 50px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .hero-title {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(2rem, 3.5vw, 3rem);
            color: var(--cd);
            line-height: 1.18;
            margin-bottom: 14px;
        }

        .hero-title span {
            color: var(--cp);
        }

        .hero-sub {
            color: var(--cm);
            font-size: .98rem;
            margin-bottom: 28px;
            max-width: 430px;
        }

        .hero-price {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 30px;
        }

        .price-old {
            font-size: .9rem;
            text-decoration: line-through;
            color: #bbb;
        }

        .price-now {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--cd);
            line-height: 1;
        }

        .price-now sub {
            font-size: .9rem;
            font-weight: 500;
            color: var(--cm);
        }

        .badge-save {
            background: var(--cu);
            color: #fff;
            font-size: .73rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .hero-ctas {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .hero-trust {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        .ht-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: .82rem;
            color: var(--cm);
        }

        .ht-item i {
            color: var(--cg);
        }

        .hero-img-side {
            position: relative;
            overflow: hidden;
        }

        .hero-img-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            min-height: 460px;
            display: block;
        }

        .hero-badge-float {
            position: absolute;
            bottom: 24px;
            left: 24px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            padding: 12px 16px;
            box-shadow: var(--smd);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hbf-icon {
            width: 38px;
            height: 38px;
            background: var(--cg);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .hbf-icon-text strong {
            display: block;
            font-size: .88rem;
            color: var(--cd);
        }

        .hbf-icon-text span {
            font-size: .75rem;
            color: var(--cm);
        }

        .urgency {
            background: var(--cu);
            color: #fff;
            text-align: center;
            padding: 11px 16px;
            font-size: .88rem;
            font-weight: 600;
        }

        .u-bar {
            display: inline-block;
            width: 110px;
            height: 7px;
            background: rgba(255, 255, 255, .28);
            border-radius: 10px;
            overflow: hidden;
            vertical-align: middle;
            margin: 0 6px;
        }

        .u-fill {
            background: #fff;
            height: 100%;
            width: 68%;
            border-radius: 10px;
            display: block;
        }

        .gallery {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            grid-template-rows: auto auto;
            gap: 10px;
            margin-top: 32px;
        }

        .gallery img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            border-radius: 12px;
            transition: transform .3s;
        }

        .gallery img:first-child {
            grid-row: span 2;
            height: 100%;
            min-height: 300px;
        }

        .gallery img:hover {
            transform: scale(1.025);
        }

        .prod-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
            margin-top: 32px;
        }

        .prod-card {
            background: var(--cs);
            border: 2px solid var(--cb);
            border-radius: var(--r);
            overflow: hidden;
            cursor: pointer;
            transition: var(--tr);
            position: relative;
        }

        .prod-card:hover {
            border-color: var(--cp);
            box-shadow: var(--smd);
            transform: translateY(-3px);
        }

        .prod-card.selected {
            border-color: var(--cp);
            box-shadow: 0 0 0 4px rgba(212, 134, 10, .14), var(--smd);
        }

        .prod-card.selected .chk {
            opacity: 1;
            transform: scale(1);
        }

        .chk {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 28px;
            height: 28px;
            background: var(--cp);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .8rem;
            opacity: 0;
            transform: scale(.5);
            transition: var(--tr);
        }

        .prod-card img {
            width: 100%;
            height: 178px;
            object-fit: cover;
            display: block;
        }

        .pop-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--cu);
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 6px;
            text-transform: uppercase;
        }

        .pc-body {
            padding: 16px;
        }

        .pc-var {
            font-size: .73rem;
            font-weight: 700;
            color: var(--cp);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 3px;
        }

        .pc-name {
            font-weight: 700;
            font-size: 1.03rem;
            color: var(--cd);
            margin-bottom: 3px;
        }

        .pc-qty {
            font-size: .81rem;
            color: var(--cm);
            margin-bottom: 12px;
        }

        .pc-price {
            display: flex;
            align-items: baseline;
            gap: 8px;
        }

        .pc-price .pnew {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--cd);
        }

        .pc-price .pold {
            font-size: .82rem;
            text-decoration: line-through;
            color: #bbb;
        }

        .pc-price .psave {
            margin-left: auto;
            background: #e8f5e9;
            color: var(--cg);
            font-size: .71rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 5px;
        }

        .sel-hint {
            text-align: center;
            margin-top: 14px;
            font-size: .83rem;
            color: var(--cm);
        }

        .sel-hint i {
            color: var(--cp);
        }

        .order-sec {
            background: var(--ca);
            border-top: 1px solid #e8d9b0;
            border-bottom: 1px solid #e8d9b0;
        }

        .order-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: start;
        }

        .order-sel {
            background: var(--cs);
            border: 2px solid var(--cp);
            border-radius: var(--r);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 22px;
        }

        .order-sel .oimg {
            width: 68px;
            height: 68px;
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .order-sel .oimg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .oname {
            font-weight: 700;
            color: var(--cd);
            font-size: .97rem;
        }

        .oqty {
            font-size: .81rem;
            color: var(--cm);
        }

        .oprice {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--cp);
            white-space: nowrap;
        }

        .order-empty {
            background: var(--cs);
            border: 2px dashed var(--cb);
            border-radius: var(--r);
            padding: 28px;
            text-align: center;
            color: var(--cm);
            font-size: .88rem;
            margin-top: 22px;
        }

        .order-empty i {
            font-size: 1.8rem;
            margin-bottom: 8px;
            opacity: .32;
            display: block;
        }

        .trust-list {
            margin-top: 26px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .tl-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .87rem;
            color: var(--cm);
        }

        .tl-icon {
            width: 32px;
            height: 32px;
            background: var(--cs);
            border: 1px solid var(--cb);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: .95rem;
        }

        .form-box {
            background: var(--cs);
            border: 1px solid var(--cb);
            border-radius: var(--r);
            padding: 28px;
            box-shadow: var(--ssm);
        }

        .ftitle {
            font-family: 'DM Serif Display', serif;
            font-size: 1.4rem;
            color: var(--cd);
            margin-bottom: 20px;
        }

        .fg {
            margin-bottom: 14px;
        }

        .fl {
            display: block;
            font-size: .81rem;
            font-weight: 600;
            color: var(--cd);
            margin-bottom: 5px;
        }

        .fc {
            width: 100%;
            padding: 10px 13px;
            border: 1.5px solid var(--cb);
            border-radius: 10px;
            font-size: .9rem;
            font-family: 'Hind Siliguri', sans-serif;
            color: var(--cd);
            background: #fff;
            transition: border-color .18s;
        }

        .fc:focus {
            outline: none;
            border-color: var(--cp);
            box-shadow: 0 0 0 3px rgba(212, 134, 10, .12);
        }

        textarea.fc {
            resize: vertical;
            min-height: 80px;
        }

        .fr {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .qty-wrap {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--cb);
            border-radius: 10px;
            overflow: hidden;
        }

        .qty-btn {
            width: 40px;
            height: 41px;
            background: #f5f3ee;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            color: var(--cd);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-num {
            flex: 1;
            text-align: center;
            font-weight: 700;
            font-size: .95rem;
            color: var(--cd);
        }

        .pkg-disp {
            background: var(--ca);
            border: 1.5px solid #e0d0a8;
            border-radius: 10px;
            padding: 10px 13px;
            font-size: .88rem;
            color: var(--cm);
            font-style: italic;
        }

        .pkg-disp.set {
            color: var(--cd);
            font-style: normal;
            font-weight: 600;
            background: #fff;
            border-color: var(--cp);
        }

        .btn-sub {
            width: 100%;
            background: var(--cp);
            color: #fff;
            font-weight: 700;
            font-size: 1.05rem;
            padding: 14px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            margin-top: 6px;
            box-shadow: 0 6px 20px rgba(212, 134, 10, .38);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .fnote {
            text-align: center;
            font-size: .77rem;
            color: var(--cm);
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .fnote i {
            color: var(--cg);
        }

        .vid-sec {
            background: var(--cd);
            padding: 72px 0;
        }

        .vid-wrap {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--slg);
            aspect-ratio: 16/9;
            background: #111;
        }

        .vid-wrap iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        .ben-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-top: 32px;
        }

        .ben-card {
            background: var(--cs);
            border: 1px solid var(--cb);
            border-radius: var(--r);
            padding: 22px;
            transition: var(--tr);
        }

        .ben-card:hover {
            border-color: var(--cp);
            box-shadow: var(--ssm);
        }

        .ben-icon {
            width: 44px;
            height: 44px;
            background: var(--ca);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 13px;
        }

        .ben-title {
            font-weight: 700;
            font-size: .97rem;
            color: var(--cd);
            margin-bottom: 5px;
        }

        .ben-desc {
            font-size: .84rem;
            color: var(--cm);
            line-height: 1.55;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 32px;
            position: relative;
        }

        .steps::before {
            content: '';
            position: absolute;
            top: 27px;
            left: calc(16.67% + 12px);
            right: calc(16.67% + 12px);
            height: 2px;
            background: var(--cb);
            z-index: 0;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .s-num {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: var(--cs);
            border: 2px solid var(--cp);
            color: var(--cp);
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 13px;
            box-shadow: 0 0 0 6px var(--cbg);
        }

        .s-title {
            font-weight: 700;
            font-size: .97rem;
            color: var(--cd);
            margin-bottom: 5px;
        }

        .s-desc {
            font-size: .83rem;
            color: var(--cm);
        }

        .rev-top {
            display: flex;
            align-items: center;
            gap: 20px;
            background: var(--ca);
            border: 1px solid #e8d9b0;
            border-radius: var(--r);
            padding: 20px 24px;
            margin-top: 32px;
        }

        .rev-big {
            font-family: 'DM Serif Display', serif;
            font-size: 3.4rem;
            color: var(--cd);
            line-height: 1;
        }

        .rev-stars {
            font-size: 1.1rem;
            color: #f0ad1e;
        }

        .rev-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 16px;
            margin-top: 18px;
        }

        .rev-card {
            background: var(--cs);
            border: 1px solid var(--cb);
            border-radius: var(--r);
            padding: 20px;
        }

        .rev-card .stars {
            color: #f0ad1e;
            font-size: .88rem;
            margin-bottom: 10px;
        }

        .rev-text {
            font-size: .88rem;
            color: var(--ct);
            line-height: 1.65;
            margin-bottom: 14px;
        }

        .reviewer {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rav {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--cp);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: .9rem;
            flex-shrink: 0;
        }

        .rname {
            font-weight: 700;
            font-size: .87rem;
            color: var(--cd);
        }

        .rloc {
            font-size: .77rem;
            color: var(--cm);
        }

        .faq-list {
            margin-top: 30px;
            max-width: 760px;
        }

        .faq-item {
            border: 1px solid var(--cb);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 9px;
        }

        .faq-q {
            width: 100%;
            background: var(--cs);
            padding: 15px 18px;
            text-align: left;
            border: none;
            cursor: pointer;
            font-family: 'Hind Siliguri', sans-serif;
            font-weight: 600;
            font-size: .92rem;
            color: var(--cd);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .faq-q.open {
            background: var(--ca);
            color: var(--cp);
        }

        .faq-a {
            max-height: 0;
            overflow: hidden;
            padding: 0 18px;
            font-size: .87rem;
            color: var(--cm);
            line-height: 1.65;
            transition: max-height .3s ease, padding .3s;
            background: var(--ca);
        }

        .faq-a.open {
            max-height: 220px;
            padding: 13px 18px;
        }

        .fcta {
            background: var(--cg);
            padding: 72px 0;
            text-align: center;
        }

        .fcta h2 {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(1.8rem, 3vw, 2.8rem);
            color: #fff;
            margin-bottom: 10px;
        }

        .fcta p {
            color: rgba(255, 255, 255, .8);
            font-size: .97rem;
            margin-bottom: 30px;
        }

        .fcta-btns {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .footer {
            background: var(--cd);
            color: #888;
            text-align: center;
            padding: 26px 16px 80px;
            font-size: .81rem;
        }

        .footer a {
            color: #aaa;
            text-decoration: none;
        }

        .sticky-b {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            border-top: 1px solid var(--cb);
            padding: 10px 16px;
            display: flex;
            gap: 10px;
            z-index: 9999;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, .1);
        }

        .sticky-b .sbo {
            flex: 1;
            padding: 12px;
            text-align: center;
            border-radius: 10px;
        }

        .sticky-b .sbw {
            background: #25D366;
            color: #fff;
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }



        @media (max-width: 900px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }

            .hero-content {
                padding: 36px 20px 28px;
            }

            .hero-img-side img {
                min-height: 260px;
            }

            .order-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .gallery {
                grid-template-columns: 1fr 1fr;
            }

            .gallery img:first-child {
                grid-row: span 1;
                height: 200px;
            }

            .steps {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .steps::before {
                display: none;
            }

            .step {
                display: flex;
                align-items: flex-start;
                gap: 14px;
                text-align: left;
            }

            .s-num {
                margin: 0;
                flex-shrink: 0;
            }
        }

        @media (max-width: 576px) {
            .fr {
                grid-template-columns: 1fr;
            }

            .gallery {
                grid-template-columns: 1fr;
            }

            .hero-ctas {
                flex-direction: column;
            }

            .nav-inner,
            .ctr {
                padding-left: 16px;
                padding-right: 16px;
            }

            .topbar span {
                display: inline-block;
                margin: 0 6px;
            }
        }

        @media (min-width: 992px) {
            .sticky-b {
                display: none;
            }
        }
    </style>
</head>

<body>
    @php
        $content = json_decode($landingPage->content ?? '[]', true);
        $style = json_decode($landingPage->style ?? '[]', true);

        $main_text = $content['main_text'] ?? [];
        $videos = $content['videos'] ?? [1 => 'https://www.youtube.com/embed/hLQl3WQQoQ0'];
        $images = $content['images'] ?? [
            1 => 'landing-page/landing-page-1/images/logo.webp',
            2 => 'landing-page/landing-page-1/images/sddefault-1.jpg',
            3 => 'landing-page/landing-page-1/images/img11.png',
            4 => 'landing-page/landing-page-1/images/img14.png',
            5 => 'landing-page/landing-page-1/images/img15.png',
            6 => 'landing-page/landing-page-1/images/6.jpg',
            7 => 'landing-page/landing-page-1/images/7.jpg',
            8 => 'landing-page/landing-page-1/images/8.jpg',
            9 => 'landing-page/landing-page-1/images/9.jpg',
            10 => 'landing-page/landing-page-1/images/10.jpg',
            11 => 'landing-page/landing-page-1/images/11.jpg',
            12 => 'landing-page/landing-page-1/images/12.jpg',
            13 => 'landing-page/landing-page-1/images/13.jpg',
        ];

        $packages = $content['packages'] ?? [
            [
                'badge' => 'স্টার্টার প্যাক',
                'name' => 'হিমসাগর ৫ কেজি',
                'qty' => '৫ কেজি প্যাক · প্রায় ৩০–৩৫টি আম',
                'price' => '৳ ৪৫০',
                'old_price' => '৳ ৫৫০',
                'save' => '১৮% ছাড়',
                'image' => $images[11] ?? '',
            ],
            [
                'badge' => 'সবচেয়ে জনপ্রিয়',
                'name' => 'হিমসাগর + ল্যাংড়া ১০ কেজি',
                'qty' => '১০ কেজি (৫+৫) · পরিবারের জন্য সেরা',
                'price' => '৳ ৮৫০',
                'old_price' => '৳ ১,১০০',
                'save' => '২৩% ছাড়',
                'image' => $images[12] ?? '',
            ],
            [
                'badge' => 'ফ্যামিলি প্যাক',
                'name' => 'মিক্সড আম ২০ কেজি',
                'qty' => 'দীর্ঘমেয়াদী মজুদের জন্য সেরা',
                'price' => '৳ ১,৫৫০',
                'old_price' => '৳ ২,০০০',
                'save' => '২২% ছাড়',
                'image' => $images[13] ?? '',
            ],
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

        $phone = preg_replace('/[^0-9]/', '', $main_text[8] ?? '01700000000');
        $waPhone = $phone ?: '8801700000000';
    @endphp

    <div
        class="topbar {{ empty($enableEdit) && data_get($section_status, 'section_1') !== 'section_on' ? 'd-none' : '' }}">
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
        <div class="container {{ $section_status['section_1'] ?? '' }}">
            <span class="lp_text_editable get_main_text_1"
                style="{{ $style['get_style_1'] ?? '' }}">{{ $main_text[1] ?? 'সরাসরি বাগান থেকে সংগৃহীত' }}</span>
            <span>✦</span>
            <span class="lp_text_editable get_main_text_2"
                style="{{ $style['get_style_2'] ?? '' }}">{{ $main_text[2] ?? '১০০% কেমিক্যাল মুক্ত' }}</span>
            <span>✦</span>
            <span class="lp_text_editable get_main_text_3"
                style="{{ $style['get_style_3'] ?? '' }}">{{ $main_text[3] ?? 'Cash on Delivery' }}</span>
        </div>
    </div>

    <header
        class="site-nav {{ empty($enableEdit) && data_get($section_status, 'section_2') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_two" class="section_switch" hidden="hidden" data-section="2"
                    id="section_two_switch"
                    {{ ($section_status['section_2'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_two_switch"></label>
                <div class="section-count"><span>2</span></div>
            </div>
        @endif
        <div class="nav-inner {{ $section_status['section_2'] ?? '' }}">
            <a href="#" class="brand lp_text_editable get_main_text_0"
                style="{{ $style['get_style_0'] ?? '' }}">Fresh<em>BD</em></a>
            <a href="#order-sec" class="btn-nav"><i class="fa-solid fa-cart-shopping me-1"></i> অর্ডার করুন</a>
        </div>
    </header>

    <section
        class="{{ empty($enableEdit) && data_get($section_status, 'section_3') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_three" class="section_switch" hidden="hidden" data-section="3"
                    id="section_three_switch"
                    {{ ($section_status['section_3'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_three_switch"></label>
                <div class="section-count"><span>3</span></div>
            </div>
        @endif
        <div class="hero-grid {{ $section_status['section_3'] ?? '' }}">
            <div class="hero-content">
                <div class="hero-label"><i class="fa-solid fa-circle" style="font-size:.4rem;color:#5cb85c;"></i> <span
                        class="lp_text_editable get_main_text_4"
                        style="{{ $style['get_style_4'] ?? '' }}">{{ $main_text[4] ?? 'সিজনাল স্পেশাল · সীমিত স্টক' }}</span>
                </div>
                <h1 class="hero-title">
                    <span class="lp_text_editable get_main_text_5"
                        style="{{ $style['get_style_5'] ?? '' }}">{{ $main_text[5] ?? 'রাজশাহীর সেরা' }}</span><br>
                    <span class="lp_text_editable get_main_text_6"
                        style="{{ $style['get_style_6'] ?? '' }}">{{ $main_text[6] ?? 'হিমসাগর আম' }}</span><br>
                    <span class="lp_text_editable get_main_text_7"
                        style="{{ $style['get_style_7'] ?? '' }}">{{ $main_text[7] ?? 'এখন আপনার দরজায়' }}</span>
                </h1>
                <p class="hero-sub lp_text_editable get_main_text_9" style="{{ $style['get_style_9'] ?? '' }}">
                    {{ $main_text[9] ?? 'গাছে পাকানো, রাসায়নিক মুক্ত আম। সরাসরি রাজশাহীর বাগান থেকে। আজ অর্ডার করুন, কাল পাবেন।' }}
                </p>
                <div class="hero-price">
                    <div>
                        <div class="price-old lp_text_editable get_main_text_10"
                            style="{{ $style['get_style_10'] ?? '' }}">{{ $main_text[10] ?? '৳ ৩,০০০/মণ' }}</div>
                        <div class="price-now lp_text_editable get_main_text_11"
                            style="{{ $style['get_style_11'] ?? '' }}">{{ $main_text[11] ?? '৳ ২,৪০০' }}
                            <sub>{{ $main_text[12] ?? '/মণ' }}</sub>
                        </div>
                    </div>
                    <div class="badge-save lp_text_editable get_main_text_13"
                        style="{{ $style['get_style_13'] ?? '' }}">{{ $main_text[13] ?? '২০% ছাড়' }}</div>
                </div>
                <div class="hero-ctas">
                    <a href="#pricing" class="btn-p"><i class="fa-solid fa-box-open"></i> <span
                            class="lp_text_editable get_main_text_14"
                            style="{{ $style['get_style_14'] ?? '' }}">{{ $main_text[14] ?? 'প্যাকেজ দেখুন' }}</span></a>
                    <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($main_text[15] ?? 'আম অর্ডার করতে চাই') }}"
                        target="_blank" class="btn-wa"><i class="fab fa-whatsapp"></i> <span
                            class="lp_text_editable get_main_text_15"
                            style="{{ $style['get_style_15'] ?? '' }}">{{ $main_text[15] ?? 'WhatsApp' }}</span></a>
                </div>
                <div class="hero-trust">
                    <div class="ht-item"><i class="fa-solid fa-shield-heart"></i> <span
                            class="lp_text_editable get_main_text_16"
                            style="{{ $style['get_style_16'] ?? '' }}">{{ $main_text[16] ?? 'Cash on Delivery' }}</span>
                    </div>
                    <div class="ht-item"><i class="fa-solid fa-truck-fast"></i> <span
                            class="lp_text_editable get_main_text_17"
                            style="{{ $style['get_style_17'] ?? '' }}">{{ $main_text[17] ?? 'দ্রুত ডেলিভারি' }}</span>
                    </div>
                    <div class="ht-item"><i class="fa-solid fa-leaf"></i> <span
                            class="lp_text_editable get_main_text_18"
                            style="{{ $style['get_style_18'] ?? '' }}">{{ $main_text[18] ?? 'কেমিক্যাল মুক্ত' }}</span>
                    </div>
                </div>
            </div>
            <div class="hero-img-side lp_image_editable" data-image_id="1">
                <img src="{{ asset($images[1] ?? 'https://images.unsplash.com/photo-1601493700631-2b16ec4b4716?w=1200&auto=format&fit=crop&q=80') }}"
                    alt="mango hero">
                {{-- <div class="hero-badge-float">
                    <div class="hbf-icon"><i class="fa-solid fa-star"></i></div>
                    <div class="hbf-icon-text">
                        <strong class="lp_text_editable get_main_text_19"
                            style="{{ $style['get_style_19'] ?? '' }}">{{ $main_text[19] ?? '৪.৮ / ৫ রেটিং' }}</strong>
                        <span class="lp_text_editable get_main_text_20"
                            style="{{ $style['get_style_20'] ?? '' }}">{{ $main_text[20] ?? '৫০০০+ সন্তুষ্ট গ্রাহক' }}</span>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

    <div
        class="urgency {{ empty($enableEdit) && data_get($section_status, 'section_4') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_four" class="section_switch" hidden="hidden" data-section="4"
                    id="section_four_switch"
                    {{ ($section_status['section_4'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_four_switch"></label>
                <div class="section-count"><span>4</span></div>
            </div>
        @endif
        <div class="container {{ $section_status['section_4'] ?? '' }}">
            <i class="fa-solid fa-fire-flame-curved me-1"></i>
            <span class="lp_text_editable get_main_text_21"
                style="{{ $style['get_style_21'] ?? '' }}">{{ $main_text[21] ?? 'মাত্র ১৮৪ মণ স্টক বাকি! ৬৮% বিক্রি হয়ে গেছে — আজই অর্ডার দিন!' }}</span>
            <span class="u-bar"><span class="u-fill"></span></span>
        </div>
    </div>

    <section
        class="section-wrap section-alt {{ empty($enableEdit) && data_get($section_status, 'section_5') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_five" class="section_switch" hidden="hidden" data-section="5"
                    id="section_five_switch"
                    {{ ($section_status['section_5'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_five_switch"></label>
                <div class="section-count"><span>5</span></div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_5'] ?? '' }}">
            <div class="eyebrow"><span class="lp_text_editable get_main_text_22"
                    style="{{ $style['get_style_22'] ?? '' }}">{{ $main_text[22] ?? 'আমাদের বাগান থেকে' }}</span>
            </div>
            <h2 class="stitle lp_text_editable get_main_text_23" style="{{ $style['get_style_23'] ?? '' }}">
                {{ $main_text[23] ?? 'সরাসরি দেখুন, তারপর কিনুন' }}</h2>
            <div class="gallery">
                <div class="lp_image_editable" data-image_id="2">
                    <img src="{{ asset($images[2] ?? '') }}" alt="g1">
                </div>
                <div class="lp_image_editable" data-image_id="3">
                    <img src="{{ asset($images[3] ?? '') }}" alt="g2">
                </div>
                <div class="lp_image_editable" data-image_id="4">
                    <img src="{{ asset($images[4] ?? '') }}" alt="g3">
                </div>
                <div class="lp_image_editable" data-image_id="5">
                    <img src="{{ asset($images[5] ?? '') }}" alt="g4">
                </div>
                <div class="lp_image_editable" data-image_id="6">
                    <img src="{{ asset($images[6] ?? '') }}" alt="g5">
                </div>
                <div class="lp_image_editable" data-image_id="7">
                    <img src="{{ asset($images[7] ?? '') }}" alt="g6">
                </div>
            </div>
        </div>
    </section>

    <section
        class="section-wrap {{ empty($enableEdit) && data_get($section_status, 'section_6') !== 'section_on' ? 'd-none' : '' }}"
        id="pricing">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_six" class="section_switch" hidden="hidden" data-section="6"
                    id="section_six_switch"
                    {{ ($section_status['section_6'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_six_switch"></label>
                <div class="section-count"><span>6</span></div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_6'] ?? '' }}">
            <div class="eyebrow"><span class="lp_text_editable get_main_text_24"
                    style="{{ $style['get_style_24'] ?? '' }}">{{ $main_text[24] ?? 'প্যাকেজ বেছে নিন' }}</span>
            </div>
            <h2 class="stitle lp_text_editable get_main_text_25" style="{{ $style['get_style_25'] ?? '' }}">
                {{ $main_text[25] ?? 'আপনার পছন্দ অনুযায়ী প্যাকেজ সিলেক্ট করুন' }}</h2>
            <p class="sdesc lp_text_editable get_main_text_26" style="{{ $style['get_style_26'] ?? '' }}">
                {{ $main_text[26] ?? 'কার্ডে ক্লিক করুন — স্বয়ংক্রিয়ভাবে নিচের অর্ডার ফর্মে চলে যাবে।' }}</p>
            <div class="prod-grid" id="productsGrid">
                @foreach ($packages as $index => $package)
                    <div class="prod-card" role="button" tabindex="0" data-index="{{ $index }}"
                        data-name="{{ $package['name'] ?? '' }}" data-price="{{ $package['price'] ?? '' }}"
                        data-img="{{ $package['image'] ?? '' }}" data-qty="1">
                        <img src="{{ asset($package['image'] ?? ($images[1] ?? '')) }}"
                            alt="product {{ $index + 1 }}">
                        @if (!empty($package['badge']))
                            <div class="pop-badge">{{ $package['badge'] }}</div>
                        @endif
                        <div class="chk"><i class="fa-solid fa-check"></i></div>
                        <div class="pc-body">
                            <div class="pc-var">{{ $package['badge'] ?? 'প্যাকেজ' }}</div>
                            <div class="pc-name">{{ $package['name'] ?? 'প্যাকেজ' }}</div>
                            <div class="pc-qty">{{ $package['qty'] ?? '' }}</div>
                            <div class="pc-price">
                                <span class="pnew">{{ $package['price'] ?? '' }}</span>
                                <span class="pold">{{ $package['old_price'] ?? '' }}</span>
                                @if (!empty($package['save']))
                                    <span class="psave">{{ $package['save'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="sel-hint"><i class="fa-solid fa-hand-pointer"></i> কার্ডে ক্লিক করুন → নিচের ফর্মে প্যাকেজ সেট
                হবে</p>
        </div>
    </section>

    <section
        class="vid-sec {{ empty($enableEdit) && data_get($section_status, 'section_7') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_seven" class="section_switch" hidden="hidden" data-section="7"
                    id="section_seven_switch"
                    {{ ($section_status['section_7'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_seven_switch"></label>
                <div class="section-count"><span>7</span></div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_7'] ?? '' }}">
            <div class="text-center mb-4">
                <div class="eyebrow text-white-50"><span class="lp_text_editable get_main_text_27"
                        style="{{ $style['get_style_27'] ?? '' }}">{{ $main_text[27] ?? 'ভিডিও রিভিউ' }}</span></div>
                <h2 class="stitle text-white lp_text_editable get_main_text_28"
                    style="{{ $style['get_style_28'] ?? '' }}">
                    {{ $main_text[28] ?? 'দেখুন কীভাবে আম সংগ্রহ করা হয়' }}</h2>
                <p class="sdesc text-white-50 mx-auto lp_text_editable get_main_text_29"
                    style="{{ $style['get_style_29'] ?? '' }}">
                    {{ $main_text[29] ?? 'রাজশাহীর বাগান থেকে আপনার দরজা পর্যন্ত পুরো যাত্রাটা দেখুন।' }}</p>
            </div>
            <div class="vid-wrap lp_video_editable" data-video_id="1">
                <iframe src="{{ $videos[1] ?? 'https://www.youtube.com/embed/hLQl3WQQoQ0' }}" title="mango video"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
        </div>
    </section>

    <section
        class="section-wrap order-sec {{ empty($enableEdit) && data_get($section_status, 'section_8') !== 'section_on' ? 'd-none' : '' }}"
        id="order-sec">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_eight" class="section_switch" hidden="hidden" data-section="8"
                    id="section_eight_switch"
                    {{ ($section_status['section_8'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_eight_switch"></label>
                <div class="section-count"><span>8</span></div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_8'] ?? '' }}">
            <div class="order-grid">
                <div>
                    <div class="eyebrow"><span class="lp_text_editable get_main_text_30"
                            style="{{ $style['get_style_30'] ?? '' }}">{{ $main_text[30] ?? 'অর্ডার তথ্য' }}</span>
                    </div>
                    <h2 class="stitle lp_text_editable get_main_text_31" style="{{ $style['get_style_31'] ?? '' }}">
                        {{ $main_text[31] ?? 'আপনার অর্ডার' }}</h2>
                    <p class="sdesc lp_text_editable get_main_text_32" style="{{ $style['get_style_32'] ?? '' }}">
                        {{ $main_text[32] ?? 'উপর থেকে একটি প্যাকেজ সিলেক্ট করুন। তারপর আপনার তথ্য দিন।' }}</p>

                    <div class="order-empty" id="emptyState">
                        <i class="fa-solid fa-box-open"></i>
                        <span class="lp_text_editable get_main_text_33"
                            style="{{ $style['get_style_33'] ?? '' }}">{{ $main_text[33] ?? 'কোনো প্যাকেজ সিলেক্ট হয়নি। উপরের কার্ড থেকে বেছে নিন।' }}</span>
                    </div>

                    <div class="order-sel" id="selCard" style="display:none;">
                        <div class="oimg"><img id="selImg" src="" alt="selected"></div>
                        <div style="flex:1; min-width:0;">
                            <div class="oname" id="selName">—</div>
                            <div class="oqty" id="selQty">—</div>
                        </div>
                        <div class="oprice" id="selPrice">—</div>
                    </div>

                    <div class="trust-list">
                        <div class="tl-item">
                            <div class="tl-icon">💰</div> <span class="lp_text_editable get_main_text_34"
                                style="{{ $style['get_style_34'] ?? '' }}">{{ $main_text[34] ?? 'ক্যাশ অন ডেলিভারি — আম পেয়ে টাকা দিন' }}</span>
                        </div>
                        <div class="tl-item">
                            <div class="tl-icon">🚚</div> <span class="lp_text_editable get_main_text_35"
                                style="{{ $style['get_style_35'] ?? '' }}">{{ $main_text[35] ?? 'ঢাকায় ২৪ ঘণ্টায়, সারাদেশে ৭২ ঘণ্টায়' }}</span>
                        </div>
                        <div class="tl-item">
                            <div class="tl-icon">🔄</div> <span class="lp_text_editable get_main_text_36"
                                style="{{ $style['get_style_36'] ?? '' }}">{{ $main_text[36] ?? 'মান সমস্যায় সম্পূর্ণ রিফান্ড বা রিপ্লেস' }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="form-box">
                        <h3 class="ftitle lp_text_editable get_main_text_37"
                            style="{{ $style['get_style_37'] ?? '' }}">{{ $main_text[37] ?? 'অর্ডার ফর্ম' }}</h3>
                        <div class="fr">
                            <div class="fg">
                                <label class="fl">{{ $main_text[38] ?? 'আপনার নাম *' }}</label>
                                <input type="text" class="fc" id="fname" placeholder="পূর্ণ নাম">
                            </div>
                            <div class="fg">
                                <label class="fl">{{ $main_text[39] ?? 'মোবাইল নম্বর *' }}</label>
                                <input type="tel" class="fc" id="fphone" placeholder="01XXXXXXXXX">
                            </div>
                        </div>
                        <div class="fg">
                            <label class="fl">{{ $main_text[40] ?? 'ডেলিভারি ঠিকানা *' }}</label>
                            <textarea class="fc" id="faddr" placeholder="বাড়ি নং, রাস্তা, এলাকা, উপজেলা, জেলা..."></textarea>
                        </div>
                        <div class="fg">
                            <label class="fl">{{ $main_text[41] ?? 'নির্বাচিত প্যাকেজ' }}</label>
                            <div class="pkg-disp" id="pkgDisp">
                                {{ $main_text[42] ?? 'উপরের কার্ড থেকে প্যাকেজ সিলেক্ট করুন...' }}</div>
                        </div>
                        <div class="fg">
                            <label class="fl">{{ $main_text[43] ?? 'পরিমাণ' }}</label>
                            <div class="qty-wrap">
                                <button type="button" class="qty-btn" onclick="chQty(-1)">−</button>
                                <div class="qty-num" id="qtyNum">১</div>
                                <button type="button" class="qty-btn" onclick="chQty(1)">+</button>
                            </div>
                        </div>
                        <div class="fg">
                            <label class="fl">{{ $main_text[44] ?? 'বিশেষ নির্দেশনা (ঐচ্ছিক)' }}</label>
                            <input type="text" class="fc" id="fnote"
                                placeholder="যেমন: পাকা আম চাই, জলদি দরকার...">
                        </div>
                        <button type="button" class="btn-sub" onclick="submitOrder()"><i
                                class="fa-solid fa-check-circle"></i>
                            {{ $main_text[45] ?? 'অর্ডার কনফার্ম করুন' }}</button>
                        <p class="fnote"><i class="fa-solid fa-lock"></i>
                            {{ $main_text[46] ?? 'আপনার তথ্য সম্পূর্ণ নিরাপদ · কোনো অ্যাডভান্স পেমেন্ট নেই' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        class="section-wrap section-alt {{ empty($enableEdit) && data_get($section_status, 'section_9') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_nine" class="section_switch" hidden="hidden" data-section="9"
                    id="section_nine_switch"
                    {{ ($section_status['section_9'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_nine_switch"></label>
                <div class="section-count"><span>9</span></div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_9'] ?? '' }}">
            <div class="eyebrow"><span class="lp_text_editable get_main_text_47"
                    style="{{ $style['get_style_47'] ?? '' }}">{{ $main_text[47] ?? 'গ্রাহক রিভিউ' }}</span></div>
            <h2 class="stitle lp_text_editable get_main_text_48" style="{{ $style['get_style_48'] ?? '' }}">
                {{ $main_text[48] ?? 'তারা বলেছেন' }}</h2>
            <div class="rev-top">
                <div class="rev-big lp_text_editable get_main_text_49" style="{{ $style['get_style_49'] ?? '' }}">
                    {{ $main_text[49] ?? '৪.৮' }}</div>
                <div>
                    <div class="rev-stars">★★★★★</div>
                    <div style="font-size:.88rem;color:var(--cd);font-weight:600;">
                        {{ $main_text[50] ?? '৫,০০০+ যাচাইকৃত অর্ডার' }}</div>
                    <div style="font-size:.82rem;color:var(--cm);">
                        {{ $main_text[51] ?? 'রাজশাহী আম ডেলিভারি সার্ভিস' }}</div>
                </div>
            </div>
            <div class="rev-grid mt-3">
                <div class="rev-card">
                    <div class="stars">★★★★★</div>
                    <p class="rev-text">
                        {{ $main_text[52] ?? 'সত্যিই অসাধারণ আম! বাজারের আমের সাথে রাত-দিন পার্থক্য। মিষ্টি, রসালো, একদম তাজা।' }}
                    </p>
                    <div class="reviewer">
                        <div class="rav">ক</div>
                        <div>
                            <div class="rname">{{ $main_text[53] ?? 'করিম সাহেব' }}</div>
                            <div class="rloc">{{ $main_text[54] ?? 'মিরপুর, ঢাকা' }}</div>
                        </div>
                    </div>
                </div>
                <div class="rev-card">
                    <div class="stars">★★★★★</div>
                    <p class="rev-text">
                        {{ $main_text[55] ?? 'অর্ডারের পরদিনই পেয়ে গেলাম। প্যাকেজিং দারুণ, একটাও দাগ ছিল না। COD বলে নিশ্চিন্তে অর্ডার দিয়েছিলাম।' }}
                    </p>
                    <div class="reviewer">
                        <div class="rav" style="background:#e85d75;">ন</div>
                        <div>
                            <div class="rname">{{ $main_text[56] ?? 'নাসরিন আক্তার' }}</div>
                            <div class="rloc">{{ $main_text[57] ?? 'মতিঝিল, ঢাকা' }}</div>
                        </div>
                    </div>
                </div>
                <div class="rev-card">
                    <div class="stars">★★★★☆</div>
                    <p class="rev-text">
                        {{ $main_text[58] ?? 'রাজশাহীর আসল হিমসাগরের স্বাদ পাচ্ছিলাম না ঢাকায়। এবার সত্যিকারের স্বাদ পেলাম।' }}
                    </p>
                    <div class="reviewer">
                        <div class="rav" style="background:#2a8a50;">র</div>
                        <div>
                            <div class="rname">{{ $main_text[59] ?? 'রহিম ভাই' }}</div>
                            <div class="rloc">{{ $main_text[60] ?? 'চট্টগ্রাম' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="faq-list">
                <div class="faq-item"><button class="faq-q" type="button"
                        onclick="tFaq(this)">{{ $main_text[61] ?? 'ডেলিভারি কতদিনে পাব?' }} <i
                            class="fa-solid fa-plus ico"></i></button>
                    <div class="faq-a">
                        {{ $main_text[62] ?? 'ঢাকায় ২৪ ঘণ্টার মধ্যে, বাকি জেলাগুলোতে ৪৮–৭২ ঘণ্টার মধ্যে ডেলিভারি দেওয়া হয়।' }}
                    </div>
                </div>
                <div class="faq-item"><button class="faq-q" type="button"
                        onclick="tFaq(this)">{{ $main_text[63] ?? 'পেমেন্ট কীভাবে করব?' }} <i
                            class="fa-solid fa-plus ico"></i></button>
                    <div class="faq-a">
                        {{ $main_text[64] ?? 'সম্পূর্ণ Cash on Delivery (COD)। আম পেয়ে সন্তুষ্ট হলে তারপর টাকা দিন।' }}
                    </div>
                </div>
                <div class="faq-item"><button class="faq-q" type="button"
                        onclick="tFaq(this)">{{ $main_text[65] ?? 'আম কি আসলেই কেমিক্যাল মুক্ত?' }} <i
                            class="fa-solid fa-plus ico"></i></button>
                    <div class="faq-a">
                        {{ $main_text[66] ?? 'হ্যাঁ, আমাদের আম গাছে স্বাভাবিকভাবে পাকানো। কোনো কৃত্রিম কেমিক্যাল ব্যবহার করা হয় না।' }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        class="fcta {{ empty($enableEdit) && data_get($section_status, 'section_10') !== 'section_on' ? 'd-none' : '' }}">
        @if (isset($enableEdit))
            <div class="section-off-on-buttons">
                <input type="checkbox" name="section_ten" class="section_switch" hidden="hidden" data-section="10"
                    id="section_ten_switch"
                    {{ ($section_status['section_10'] ?? 'section_on') == 'section_on' ? 'checked' : '' }}>
                <label class="switch" for="section_ten_switch"></label>
                <div class="section-count"><span>10</span></div>
            </div>
        @endif
        <div class="ctr {{ $section_status['section_10'] ?? '' }}">
            <h2 class="lp_text_editable get_main_text_67" style="{{ $style['get_style_67'] ?? '' }}">
                {{ $main_text[67] ?? 'স্টক শেষ হওয়ার আগেই অর্ডার দিন' }}</h2>
            <p class="lp_text_editable get_main_text_68" style="{{ $style['get_style_68'] ?? '' }}">
                {{ $main_text[68] ?? 'এই মৌসুমের সেরা হিমসাগর আম। সিজন শেষে আর পাওয়া যাবে না।' }}</p>
            <div class="fcta-btns">
                <a href="#order-sec" class="btn-p"><i class="fa-solid fa-shopping-cart"></i>
                    {{ $main_text[69] ?? 'এখনই অর্ডার করুন' }}</a>
                <a href="https://wa.me/{{ $waPhone }}" target="_blank" class="btn-wa"><i
                        class="fab fa-whatsapp"></i> WhatsApp</a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>{{ $main_text[70] ?? '© ২০২৬ FreshBD — তাজা ফল, সরাসরি বাগান থেকে আপনার দরজায়' }}</p>
        <p style="margin-top:7px"><a href="#">Privacy Policy</a> &nbsp;·&nbsp; <a href="#">Refund
                Policy</a> &nbsp;·&nbsp; <a href="tel:{{ $phone }}">{{ $phone ?: '01700000000' }}</a></p>
    </footer>

    <div class="sticky-b">
        <a href="https://wa.me/{{ $waPhone }}" target="_blank" class="sbw"><i
                class="fab fa-whatsapp"></i></a>
        <a href="#order-sec" class="sbo">🛒 {{ $main_text[69] ?? 'অর্ডার করুন — Cash on Delivery' }}</a>
    </div>

    <!-- Scripts -->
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
                        <button type="button" class="btn btn-primary video-upload-button">Update
                            Video</button>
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
                            $('.lp_text_editable.editing-active').css('background-color', color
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
                        <li class="${type == 1 ? 'rule-item' : 'why-use-item'}">
                            <span>
                                ${type == 1 ?
                                    '<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>' :
                                    '<svg aria-hidden="true" class="e-font-icon-svg e-far-hand-point-right" viewBox="0 0 512 512"><path d="M428.8 137.6h-86.177a115.52 115.52 0 0 0 2.176-22.4c0-47.914-35.072-83.2-92-83.2-45.314 0-57.002 48.537-75.707 78.784-7.735 12.413-16.994 23.317-25.851 33.253l-.131.146-.129.148C135.662 161.807 127.764 168 120.8 168h-2.679c-5.747-4.952-13.536-8-22.12-8H32c-17.673 0-32 12.894-32 28.8v230.4C0 435.106 14.327 448 32 448h64c8.584 0 16.373-3.048 22.12-8h2.679c28.688 0 67.137 40 127.2 40h21.299c62.542 0 98.8-38.658 99.94-91.145 12.482-17.813 18.491-40.785 15.985-62.791A93.148 93.148 0 0 0 393.152 304H428.8c45.435 0 83.2-37.584 83.2-83.2 0-45.099-38.101-83.2-83.2-83.2zm0 118.4h-91.026c12.837 14.669 14.415 42.825-4.95 61.05 11.227 19.646 1.687 45.624-12.925 53.625 6.524 39.128-10.076 61.325-50.6 61.325H248c-45.491 0-77.21-35.913-120-39.676V215.571c25.239-2.964 42.966-21.222 59.075-39.596 11.275-12.65 21.725-25.3 30.799-39.875C232.355 112.712 244.006 80 252.8 80c23.375 0 44 8.8 44 35.2 0 35.2-26.4 53.075-26.4 70.4h158.4c18.425 0 35.2 16.5 35.2 35.2 0 18.975-16.225 35.2-35.2 35.2zM88 384c0 13.255-10.745 24-24 24s-24-10.745-24-24 10.745-24 24-24 24 10.745 24 24z"></path></svg>'
                                }
                            </span>
                            <span class="lp_text_editable ${listType} ${listType}_${itemCount}" style="">
                                New item ${itemCount + 1}
                            </span>
                            <button class="card_list_delete_button" data-type="${type}" data-key="${itemCount}">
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
                            main_text: [],
                            subtext_one: [],
                            subtext_two: [],
                            subtext_three: [],
                            subtext_four: [],
                            videos: {},
                            images: {},
                            section_status: {}
                        },
                        style: {}
                    };

                    // Main text
                    for (let i = 0; i <= 50; i++) {
                        const el = $(`.get_main_text_${i}`);
                        if (!el.length) continue;

                        data.content.main_text[i] = el.text().trim();
                        let style = (el.attr('style') || '').replace(
                            /border:\s*1px\s*dashed\s*rgba\(170,\s*170,\s*170,\s*0\.7\);?/i, '').trim();
                        data.style[`get_style_${i}`] = style;
                    }

                    // Subtexts
                    $('.subtext_one').each(function(i) {
                        data.content.subtext_one[i] = $(this).clone().find('.card_list_delete_button')
                            .remove().end().text().trim();
                    });

                    $('.subtext_two').each(function(i) {
                        data.content.subtext_two[i] = $(this).clone().find(
                                '.card_list_delete_button')
                            .remove().end().text().trim();
                    });
                    $('.subtext_three').each(function(i) {
                        data.content.subtext_three[i] = $(this).clone().find(
                                '.card_list_delete_button')
                            .remove().end().text().trim();
                    });
                    $('.subtext_four').each(function(i) {
                        data.content.subtext_four[i] = $(this).clone().find(
                                '.card_list_delete_button')
                            .remove().end().text().trim();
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
