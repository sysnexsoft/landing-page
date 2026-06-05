<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="রাজশাহীর বাগান থেকে সরাসরি টাটকা লিচু - ১০০% ফ্রেশ, কেমিক্যালমুক্ত, সারা বাংলাদেশে হোম ডেলিভারি">
    <title>রাজশাহী লিচু - টাটকা বাগানের লিচু সরাসরি আপনার দরজায়</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('landing-page/landing-page-4/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/landing-page-4/assets/css/spectrum.min.css') }}">
    <link rel="stylesheet" href="{{asset('landing-page/landing-page-4/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{ asset('landing-page/assets/css/toastr.min.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    @if (isset($enableEdit))
        <link rel="stylesheet" href="{{asset('landing-page/landing-page-4/editor.css')}}">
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
            --red: #C0392B;
            --red-light: #E74C3C;
            --red-deep: #96281B;
            --green: #27AE60;
            --green-light: #2ECC71;
            --green-deep: #1E8449;
            --cream: #FDF6EC;
            --cream-dark: #F5E6D3;
            --white: #FFFFFF;
            --text-dark: #1A1A1A;
            --text-mid: #4A4A4A;
            --text-light: #7A7A7A;
            --gold: #D4AF37;
            --shadow-soft: 0 4px 24px rgba(0,0,0,0.08);
            --shadow-card: 0 8px 40px rgba(0,0,0,0.12);
            --shadow-strong: 0 16px 60px rgba(0,0,0,0.18);
            --radius: 20px;
            --radius-lg: 32px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: var(--cream);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        nav {
            position: fixed; top: 0; width: 100%; z-index: 1000;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(192,57,43,0.1);
            padding: 14px 24px;
            display: flex; align-items: center; justify-content: space-between;
            transition: box-shadow .3s;
        }
        nav.scrolled { box-shadow: 0 4px 30px rgba(0,0,0,0.1); }
        .nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav-logo {
            width: 42px; height: 42px; border-radius: 50%;
            background: linear-gradient(135deg, var(--red), var(--red-deep));
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }
        .nav-title { font-size: 18px; font-weight: 700; color: var(--red-deep); line-height: 1.1; }
        .nav-sub { font-size: 11px; color: var(--green); font-weight: 500; }
        .nav-cta {
            background: linear-gradient(135deg, var(--red), var(--red-light));
            color: white; border: none; padding: 10px 20px;
            border-radius: 50px; font-family: 'Hind Siliguri', sans-serif;
            font-size: 14px; font-weight: 600; cursor: pointer;
            box-shadow: 0 4px 16px rgba(192,57,43,0.35);
            transition: transform .2s, box-shadow .2s;
            text-decoration: none; display: inline-block;
        }
        .nav-cta:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(192,57,43,0.4); }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            background: linear-gradient(145deg, #1A0A00 0%, #3D0E0E 30%, #1E4A2A 70%, #0D2B18 100%);
            position: relative; overflow: hidden;
            display: flex; align-items: center;
            padding: 100px 24px 60px;
        }
        .hero-bg-orbs {
            position: absolute; inset: 0; pointer-events: none;
        }
        .orb {
            position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.35;
            animation: floatOrb 8s ease-in-out infinite;
        }
        .orb-1 { width: 500px; height: 500px; background: #C0392B; top: -100px; right: -100px; animation-delay: 0s; }
        .orb-2 { width: 400px; height: 400px; background: #27AE60; bottom: -100px; left: -80px; animation-delay: -3s; }
        .orb-3 { width: 300px; height: 300px; background: #D4AF37; top: 30%; left: 20%; animation-delay: -5s; }
        @keyframes floatOrb {
            0%,100% { transform: translate(0,0) scale(1); }
            50% { transform: translate(20px,-20px) scale(1.05); }
        }
        .hero-grid {
            max-width: 1100px; margin: 0 auto; width: 100%;
            display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;
            position: relative; z-index: 2;
        }
        .delivery-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(39,174,96,0.2); border: 1px solid rgba(39,174,96,0.4);
            color: #5DEFA6; padding: 8px 16px; border-radius: 50px;
            font-size: 13px; font-weight: 600; margin-bottom: 24px;
            animation: pulse-badge 2.5s ease-in-out infinite;
        }
        @keyframes pulse-badge {
            0%,100% { box-shadow: 0 0 0 0 rgba(39,174,96,0.3); }
            50% { box-shadow: 0 0 0 8px rgba(39,174,96,0); }
        }
        .badge-dot { width: 8px; height: 8px; background: #2ECC71; border-radius: 50%; }
        .hero-headline {
            font-family: 'Hind Siliguri', sans-serif;
            font-size: clamp(28px, 4vw, 48px);
            font-weight: 700; color: white; line-height: 1.3;
            margin-bottom: 16px;
        }
        .hero-headline span { color: #FFD700; }
        .hero-sub {
            color: rgba(255,255,255,0.75); font-size: 15px; font-weight: 400;
            line-height: 1.7; margin-bottom: 36px;
        }
        .hero-sub strong { color: #5DEFA6; font-weight: 600; }
        .hero-btns { display: flex; gap: 14px; flex-wrap: wrap; }
        .btn-primary {
            background: linear-gradient(135deg, #C0392B, #E74C3C);
            color: white; padding: 16px 32px; border-radius: 50px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 16px; font-weight: 700; text-decoration: none;
            box-shadow: 0 8px 30px rgba(192,57,43,0.5);
            transition: transform .2s, box-shadow .2s; display: inline-block;
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(192,57,43,0.6); }
        .btn-outline {
            background: rgba(255,255,255,0.1); border: 2px solid rgba(255,255,255,0.4);
            color: white; padding: 14px 28px; border-radius: 50px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 16px; font-weight: 600; text-decoration: none;
            backdrop-filter: blur(8px);
            transition: background .2s, border-color .2s; display: inline-block;
        }
        .btn-outline:hover { background: rgba(255,255,255,0.2); border-color: rgba(255,255,255,0.7); }
        .hero-visual {
            display: flex; justify-content: center; align-items: center;
            position: relative;
        }
        .hero-img-wrap {
            width: 380px; height: 380px; border-radius: 50%;
            background: radial-gradient(circle, rgba(192,57,43,0.3), transparent 70%);
            display: flex; align-items: center; justify-content: center;
            position: relative;
            animation: float 5s ease-in-out infinite;
        }
        @keyframes float {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-18px); }
        }
        .hero-emoji { font-size: 180px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.5)); }
        .hero-img-ring {
            position: absolute; inset: -20px; border-radius: 50%;
            border: 2px dashed rgba(255,215,0,0.3);
            animation: spin 20s linear infinite;
        }
        .hero-img-ring2 {
            position: absolute; inset: -45px; border-radius: 50%;
            border: 1px dashed rgba(255,255,255,0.15);
            animation: spin 30s linear infinite reverse;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .floating-pill {
            position: absolute; background: white; border-radius: 50px;
            padding: 10px 18px; font-size: 13px; font-weight: 600;
            box-shadow: 0 8px 30px rgba(0,0,0,0.2); white-space: nowrap;
        }
        .pill-1 { top: 10%; right: -10%; color: var(--green-deep); animation: floatPill 4s ease-in-out infinite; }
        .pill-2 { bottom: 15%; left: -15%; color: var(--red); animation: floatPill 4s ease-in-out infinite .8s; }
        .pill-3 { top: 55%; right: -20%; color: var(--gold); animation: floatPill 4s ease-in-out infinite 1.6s; }
        @keyframes floatPill {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        /* ── SECTION COMMON ── */
        section { padding: 80px 24px; }
        .section-label {
            display: inline-block; font-size: 13px; font-weight: 600; letter-spacing: 2px;
            color: var(--green); text-transform: uppercase; margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Hind Siliguri', sans-serif;
            font-size: clamp(26px, 3.5vw, 40px); font-weight: 700;
            color: var(--text-dark); line-height: 1.3; margin-bottom: 16px;
        }
        .section-sub { font-size: 15px; color: var(--text-mid); line-height: 1.7; max-width: 560px; }
        .container { max-width: 1100px; margin: 0 auto; }

        /* ── FEATURES ── */
        .features { background: white; }
        .features-header { text-align: center; margin-bottom: 56px; }
        .features-header .section-sub { margin: 0 auto; }
        .features-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 24px;
        }
        .feat-card {
            background: var(--cream); border-radius: var(--radius);
            padding: 32px 24px; text-align: center;
            transition: transform .3s, box-shadow .3s;
            border: 1px solid rgba(192,57,43,0.08);
            opacity: 0; transform: translateY(30px);
            transition: opacity .5s, transform .5s, box-shadow .3s;
        }
        .feat-card.visible { opacity: 1; transform: translateY(0); }
        .feat-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-card); }
        .feat-icon {
            width: 70px; height: 70px; border-radius: 20px;
            background: linear-gradient(135deg, var(--red), var(--red-light));
            display: flex; align-items: center; justify-content: center;
            font-size: 30px; margin: 0 auto 20px; box-shadow: 0 8px 24px rgba(192,57,43,0.3);
        }
        .feat-icon.green { background: linear-gradient(135deg, var(--green-deep), var(--green)); box-shadow: 0 8px 24px rgba(39,174,96,0.3); }
        .feat-icon.gold { background: linear-gradient(135deg, #B8860B, var(--gold)); box-shadow: 0 8px 24px rgba(212,175,55,0.3); }
        .feat-title { font-size: 17px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark); }
        .feat-desc { font-size: 13px; color: var(--text-mid); line-height: 1.6; }

        /* ── VARIETIES ── */
        .varieties { background: var(--cream); }
        .varieties-header { text-align: center; margin-bottom: 48px; }
        .varieties-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 28px; }
        .variety-card {
            background: white; border-radius: var(--radius-lg); overflow: hidden;
            box-shadow: var(--shadow-soft); transition: transform .3s, box-shadow .3s;
            opacity: 0; transform: translateY(40px);
        }
        .variety-card.visible { opacity: 1; transform: translateY(0); }
        .variety-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-strong); }
        .variety-img {
            height: 200px;
            display: flex; align-items: center; justify-content: center;
            font-size: 90px; position: relative; overflow: hidden;
        }
        .variety-img.bombaai { background: linear-gradient(135deg, #FF6B6B, #C0392B, #8B0000); }
        .variety-img.china3 { background: linear-gradient(135deg, #FF8E8E, #E74C3C, #922B21); }
        .variety-img.madraji { background: linear-gradient(135deg, #FFAAA5, #D35400, #784212); }
        .variety-badge {
            position: absolute; top: 14px; right: 14px;
            background: rgba(255,255,255,0.9); color: var(--green-deep);
            font-size: 11px; font-weight: 700; padding: 5px 12px; border-radius: 50px;
        }
        .variety-body { padding: 24px; }
        .variety-name { font-size: 22px; font-weight: 700; margin-bottom: 8px; }
        .variety-desc { font-size: 13px; color: var(--text-mid); line-height: 1.6; margin-bottom: 16px; }
        .variety-footer { display: flex; align-items: center; justify-content: space-between; }
        .variety-price { }
        .variety-price .label { font-size: 11px; color: var(--text-light); }
        .variety-price .amount { font-size: 26px; font-weight: 700; color: var(--red); }
        .variety-price .per { font-size: 11px; color: var(--text-light); }
        .variety-price .old { font-size: 13px; color: var(--text-light); text-decoration: line-through; }
        .btn-order {
            background: linear-gradient(135deg, var(--green-deep), var(--green));
            color: white; padding: 12px 22px; border-radius: 50px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 14px; font-weight: 700; cursor: pointer; border: none;
            box-shadow: 0 6px 20px rgba(39,174,96,0.35);
            transition: transform .2s, box-shadow .2s; text-decoration: none; display: inline-block;
        }
        .btn-order:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(39,174,96,0.45); }

        /* ── OFFER BANNER ── */
        .offer {
            background: linear-gradient(135deg, #8B0000 0%, #C0392B 40%, #27AE60 100%);
            padding: 80px 24px; position: relative; overflow: hidden;
        }
        .offer-decor {
            position: absolute; inset: 0; pointer-events: none;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='20'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .offer-inner {
            max-width: 900px; margin: 0 auto; text-align: center; position: relative; z-index: 2;
        }
        .offer-tag {
            display: inline-block; background: var(--gold); color: #1A0A00;
            font-size: 13px; font-weight: 800; padding: 6px 20px; border-radius: 50px;
            letter-spacing: 1px; margin-bottom: 24px;
            animation: shake 3s ease-in-out infinite;
        }
        @keyframes shake {
            0%,100% { transform: rotate(0); }
            10%,30%,50%,70% { transform: rotate(-1deg); }
            20%,40%,60% { transform: rotate(1deg); }
            80% { transform: rotate(0); }
        }
        .offer-title { font-size: clamp(28px, 5vw, 52px); font-weight: 700; color: white; margin-bottom: 32px; }
        .offer-cards { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-bottom: 40px; }
        .offer-card {
            background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.25);
            border-radius: var(--radius); padding: 24px 28px; backdrop-filter: blur(10px);
            color: white; text-align: left; min-width: 220px;
        }
        .offer-card-icon { font-size: 32px; margin-bottom: 10px; }
        .offer-card-title { font-size: 18px; font-weight: 700; margin-bottom: 6px; }
        .offer-card-desc { font-size: 13px; opacity: 0.8; }
        .countdown { display: flex; gap: 16px; justify-content: center; align-items: center; }
        .count-unit { text-align: center; }
        .count-num {
            background: rgba(0,0,0,0.3); color: white; font-size: 36px; font-weight: 800;
            padding: 14px 20px; border-radius: 12px; display: block; min-width: 72px;
            font-variant-numeric: tabular-nums;
        }
        .count-label { font-size: 11px; color: rgba(255,255,255,0.7); margin-top: 6px; }
        .count-sep { color: white; font-size: 36px; font-weight: 700; margin-top: -10px; }

        /* ── GALLERY ── */
        .gallery-item {
            overflow: hidden; border-radius: 20px;
            transition: all 0.4s ease;
        }
        .gallery-item:hover img { transform: scale(1.08); }
        .gallery-item img { transition: transform 0.6s cubic-bezier(0.16,1,0.3,1); width: 100%; height: 100%; object-fit: cover; }

        .g1 { background: linear-gradient(135deg, #FF6B6B, #8B0000); }
        .g2 { background: linear-gradient(135deg, #2ECC71, #1A5C32); }
        .g3 { background: linear-gradient(135deg, #D4AF37, #8B6914); }
        .g4 { background: linear-gradient(135deg, #E74C3C, #C0392B, #27AE60); }
        .g5 { background: linear-gradient(135deg, #27AE60, #1E8449); }
        .gallery-overlay {
            position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
            opacity: 0; transition: opacity .3s; display: flex; align-items: flex-end; padding: 16px;
        }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
        .gallery-caption { color: white; font-size: 14px; font-weight: 600; }

        /* ── REVIEWS ── */
        .reviews { background: var(--cream); }
        .reviews-header { text-align: center; margin-bottom: 48px; }
        .reviews-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
        .review-card {
            background: white; border-radius: var(--radius); padding: 28px;
            box-shadow: var(--shadow-soft); position: relative;
            opacity: 0; transform: translateY(30px);
            transition: opacity .5s, transform .5s, box-shadow .3s;
        }
        .review-card.visible { opacity: 1; transform: translateY(0); }
        .review-card:hover { box-shadow: var(--shadow-card); }
        .review-quote { font-size: 48px; color: var(--red-light); line-height: .8; margin-bottom: 12px; font-family: serif; }
        .review-text { font-size: 15px; color: var(--text-mid); line-height: 1.7; margin-bottom: 20px; font-style: italic; }
        .review-footer { display: flex; align-items: center; gap: 14px; }
        .review-avatar {
            width: 48px; height: 48px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; font-weight: 700; color: white; flex-shrink: 0;
        }
        .av1 { background: linear-gradient(135deg, #C0392B, #8B0000); }
        .av2 { background: linear-gradient(135deg, #27AE60, #1E8449); }
        .av3 { background: linear-gradient(135deg, #D4AF37, #B8860B); }
        .av4 { background: linear-gradient(135deg, #E74C3C, #C0392B); }
        .review-name { font-size: 15px; font-weight: 700; margin-bottom: 2px; }
        .review-loc { font-size: 12px; color: var(--text-light); }
        .stars { color: #FFB800; font-size: 14px; margin-bottom: 2px; }

        /* ── ORDER ── */
        .order-section { background: white; }
        .order-inner {
            max-width: 700px; margin: 0 auto; text-align: center;
        }
        .order-form-wrap {
            background: var(--cream); border-radius: var(--radius-lg);
            padding: 40px; box-shadow: var(--shadow-card);
            border: 1px solid rgba(192,57,43,0.1);
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; text-align: left; }
        .form-group label { font-size: 14px; font-weight: 600; color: var(--text-dark); }
        .form-group input, .form-group select, .form-group textarea {
            padding: 14px 18px; border-radius: 12px;
            border: 1.5px solid rgba(0,0,0,0.1); background: white;
            font-family: 'Hind Siliguri', sans-serif; font-size: 15px;
            color: var(--text-dark); outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--red-light); box-shadow: 0 0 0 3px rgba(192,57,43,0.1);
        }
        .form-full { grid-column: span 2; }
        .btn-whatsapp {
            display: flex; align-items: center; justify-content: center; gap: 12px;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white; padding: 18px 36px; border-radius: 50px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 18px; font-weight: 700; cursor: pointer; border: none; width: 100%;
            box-shadow: 0 8px 30px rgba(37,211,102,0.4);
            transition: transform .2s, box-shadow .2s; text-decoration: none;
            margin-top: 10px;
        }
        .btn-whatsapp:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(37,211,102,0.5); }
        .trust-badges { display: flex; gap: 12px; justify-content: center; margin-top: 28px; flex-wrap: wrap; }
        .trust-badge {
            display: flex; align-items: center; gap: 8px;
            background: var(--cream); border: 1px solid rgba(0,0,0,0.1);
            border-radius: 50px; padding: 8px 16px; font-size: 13px; font-weight: 600;
            color: var(--text-mid);
        }

        /* ── FOOTER ── */
        footer {
            background: linear-gradient(135deg, #0D1F0F, #1A0A00);
            color: rgba(255,255,255,0.8); padding: 60px 24px 30px;
        }
        .footer-grid {
            max-width: 1100px; margin: 0 auto;
            display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 48px;
            margin-bottom: 40px;
        }
        .footer-brand-name { font-size: 22px; font-weight: 700; color: white; margin-bottom: 10px; }
        .footer-brand-desc { font-size: 14px; line-height: 1.7; opacity: .7; margin-bottom: 20px; }
        .footer-social { display: flex; gap: 12px; }
        .social-btn {
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; text-decoration: none;
            transition: transform .2s;
        }
        .social-btn:hover { transform: translateY(-3px); }
        .social-fb { background: #1877F2; }
        .social-wa { background: #25D366; }
        .footer-heading { font-size: 15px; font-weight: 700; color: white; margin-bottom: 16px; }
        .footer-links { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .footer-links a { color: rgba(255,255,255,0.65); font-size: 14px; text-decoration: none; transition: color .2s; }
        .footer-links a:hover { color: #5DEFA6; }
        .footer-contact-item { display: flex; align-items: center; gap: 10px; font-size: 14px; margin-bottom: 10px; }
        .footer-bottom {
            max-width: 1100px; margin: 0 auto;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px; display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
        }
        .footer-bottom p { font-size: 13px; opacity: .5; }

        /* ── STICKY MOBILE BTN ── */
        .sticky-order {
            position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
            z-index: 999;
            background: linear-gradient(135deg, #C0392B, #E74C3C);
            color: white; padding: 16px 36px; border-radius: 50px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 17px; font-weight: 700;
            box-shadow: 0 8px 32px rgba(192,57,43,0.5);
            text-decoration: none; display: flex; align-items: center; gap: 10px;
            animation: sticky-pulse 2s ease-in-out infinite;
            transition: opacity .3s;
        }
        @keyframes sticky-pulse {
            0%,100% { box-shadow: 0 8px 32px rgba(192,57,43,0.5); }
            50% { box-shadow: 0 8px 48px rgba(192,57,43,0.7); }
        }
        .sticky-order.hide { opacity: 0; pointer-events: none; }

        /* ── SCROLL REVEAL ── */
        .reveal { opacity: 0; transform: translateY(40px); transition: opacity .6s ease, transform .6s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .hero-grid { grid-template-columns: 1fr; text-align: center; gap: 40px; }
            .hero-visual { order: -1; }
            .hero-img-wrap { width: 260px; height: 260px; }
            .hero-emoji { font-size: 120px; }
            .pill-1, .pill-2, .pill-3 { display: none; }
            .delivery-badge { margin: 0 auto 24px; }
            .hero-btns { justify-content: center; }
            .form-row { grid-template-columns: 1fr; }
            .form-full { grid-column: span 1; }
            .footer-grid { grid-template-columns: 1fr; gap: 32px; }
            .gallery-grid { grid-template-columns: 1fr 1fr; }
            .gallery-item:nth-child(1) { grid-column: span 2; }
            .gallery-item:nth-child(4) { grid-column: span 2; }
            .footer-bottom { justify-content: center; text-align: center; }
        }

        @media (max-width: 480px) {
            .gallery-grid { grid-template-columns: 1fr; }
            .gallery-item:nth-child(1), .gallery-item:nth-child(4) { grid-column: span 1; }
            .offer-cards { flex-direction: column; align-items: center; }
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

<header class="fixed top-0 left-0 w-full z-50 px-3 sm:px-4 py-3 sm:py-4">

    <div class="mx-auto w-full max-w-[80rem]">

        <div class="bg-white/90 backdrop-blur-xl border border-amber-100 shadow-xl rounded-2xl sm:rounded-3xl px-4 sm:px-5 sm:py-2 flex items-center justify-between gap-3">

            <!-- LOGO SIDE -->
            <a href="#" class="flex items-center gap-2 sm:gap-3 min-w-0">
                <div class="min-w-0">
                    @if($web_settings->get_logo->file_url)
                    <img src="{{ asset($web_settings->get_logo->file_url) }}"
                         class="object-contain" style="height: 75px"
                         alt="">
                    @else
                        <h1 class="text-sm sm:text-lg md:text-xl font-black text-stone-900 leading-tight truncate">
                            রাজশাহী লিচু
                        </h1>
                        <p class="text-[10px] sm:text-xs text-stone-500 truncate">
                            Fresh from the Garden
                        </p>
                    @endif
                </div>

            </a>

            <!-- ORDER BUTTON -->
            <a href="#order"
               class="btn-primary hover:bg-amber-600 text-white px-4 sm:px-5 md:px-6 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl text-sm sm:text-base font-bold shadow-lg hover:scale-105 transition-all duration-300 whitespace-nowrap flex-shrink-0">
                অর্ডার করুন
            </a>

        </div>

    </div>

</header>


{{-- HERO --}}
<section class="hero  {{ empty($enableEdit) && $section_status['hero_section'] !== 'section_on' ? 'd-none' : '' }}"
         id="home">

    <div class="section-off-on-buttons">
        <input type="checkbox"
               name="hero_section"
               class="section_switch"
               hidden="hidden"
               data-section="hero_section"
               id="section_one_switch"
            {{ $section_status['hero_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="section_one_switch"></label><span>1</span>
    </div>

    <div class="hero-bg-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <div class="hero-grid">

        <div class="hero-content">

            <div class="delivery-badge lp_text_editable"
                 data-key="hero_delivery_badge">
                {!! $content['hero_delivery_badge'] ?? '🚚 Cash on Delivery Available' !!}
            </div>

            <h1 class="hero-headline lp_text_editable"
                data-key="hero_headline">
                {!! $content['hero_headline'] ?? '
                    রাজশাহীর বাগান থেকে<br>
                    সরাসরি <span>টাটকা লিচু</span>
                ' !!}
            </h1>

            <p class="hero-sub lp_text_editable"
               data-key="hero_subtitle">
                {!! $content['hero_subtitle'] ?? '
                    <strong>১০০% ফ্রেশ</strong> •
                    <strong>কেমিক্যালমুক্ত</strong> •
                    <strong>হোম ডেলিভারি সারা বাংলাদেশে</strong><br>
                    প্রতিদিন ভোরে বাগান থেকে সংগ্রহ করা তাজা লিচু সরাসরি আপনার দরজায় পৌঁছে দেওয়া হয়।
                ' !!}
            </p>

            <div class="hero-btns">

                <a href="{{ $content['hero_button_one_link'] ?? '#order' }}" class="btn-primary">
                    🛒 অর্ডার করুন
                </a>

                <a href="{{ $content['hero_button_two_link'] ?? '#offer' }}" class="btn-outline">
                    🔥 আজকের অফার দেখুন
                </a>

            </div>

        </div>

        <div class="hero-visual">

            <div class="hero-img-wrap">
                <div class="hero-img-ring"></div>
                <div class="hero-img-ring2"></div>

                <div class="hero-emoji lp_image_editable" data-image="hero_image"
                     data-title="hero_title">
                    <img class="img-fluid" src="{{asset('landing-page/landing-page-4/lychee.png')}}" alt="">
                </div>
            </div>

            <div class="floating-pill pill-1 lp_text_editable"
                 data-key="hero_pill_one">
                {!! $content['hero_pill_one'] ?? '🌿 কেমিক্যালমুক্ত' !!}
            </div>

            <div class="floating-pill pill-2 lp_text_editable"
                 data-key="hero_pill_two">
                {!! $content['hero_pill_two'] ?? '⭐ সেরা মান' !!}
            </div>

            <div class="floating-pill pill-3 lp_text_editable"
                 data-key="hero_pill_three">
                {!! $content['hero_pill_three'] ?? '💛 ১০০% ফ্রেশ' !!}
            </div>

        </div>

    </div>

</section>
{{-- FEATURES --}}
<section class="features {{ empty($enableEdit) && $section_status['product_highlight_section'] !== 'section_on' ? 'd-none' : '' }}"
         id="features">

    <div class="section-off-on-buttons">
        <input type="checkbox"
               name="product_highlight_section"
               class="section_switch"
               hidden="hidden"
               data-section="product_highlight_section"
               id="section_two_switch"
            {{ $section_status['product_highlight_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="section_two_switch"></label><span>2</span>
    </div>

    <div class="mx-auto w-full max-w-[80rem]">
        <div class="features-header reveal">
            <span class="section-label lp_text_editable"
                  data-key="features_label">
                {!! $content['features_label'] ?? 'কেন আমাদের লিচু?' !!}
            </span>
            <h2 class="section-title lp_text_editable"
                data-key="features_title">
                {!! $content['features_title'] ?? 'আমাদের লিচু কেন সেরা' !!}
            </h2>

            <p class="section-sub lp_text_editable"
               data-key="features_subtitle">
                {!! $content['features_subtitle'] ?? 'রাজশাহীর উর্বর মাটিতে প্রাকৃতিকভাবে পাকা, রাসায়নিকমুক্ত মিষ্টি লিচু — স্বাদে ও মানে অতুলনীয়।' !!}
            </p>

        </div>

        <div class="features-grid">

            @php
                $features = $content['features_items'] ?? [
                    [
                        'icon' => '🌿',
                        'title' => 'কেমিক্যালমুক্ত',
                        'description' => 'কোনো কীটনাশক বা কৃত্রিম রঙ ব্যবহার করা হয় না — সম্পূর্ণ প্রাকৃতিক।',
                        'class' => 'green',
                    ],
                    [
                        'icon' => '🍯',
                        'title' => 'টাটকা ও মিষ্টি',
                        'description' => 'প্রতিটি লিচু প্রাকৃতিকভাবে পাকা এবং অতিরিক্ত মিষ্টি স্বাদে ভরপুর।',
                        'class' => '',
                    ],
                    [
                        'icon' => '🌳',
                        'title' => 'সরাসরি বাগান থেকে',
                        'description' => 'রাজশাহীর নিজস্ব বাগান থেকে প্রতিদিন সকালে সংগ্রহ করা হয়।',
                        'class' => 'green',
                    ],
                    [
                        'icon' => '📦',
                        'title' => 'নিরাপদ প্যাকেজিং',
                        'description' => 'বিশেষ কোল্ড-প্যাক প্যাকেজিংয়ে লিচু তাজা ও অক্ষত রাখা হয়।',
                        'class' => '',
                    ],
                    [
                        'icon' => '⚡',
                        'title' => 'দ্রুত ডেলিভারি',
                        'description' => 'ঢাকায় ২৪ ঘণ্টা, সারা বাংলাদেশে ৪৮ ঘণ্টায় ডেলিভারি নিশ্চিত।',
                        'class' => 'gold',
                    ],

                ];
            @endphp

            @foreach($features as $index => $feature)
                <div class="feat-card reveal">
                    <div class="feat-icon {{ $feature['class'] ?? '' }}">
                        {!! $feature['icon'] !!}
                    </div>
                    <div class="feat-title lp_text_editable"
                         data-key="feature_title_{{ $index }}">
                        {!! $feature['title'] !!}
                    </div>
                    <div class="feat-desc lp_text_editable"
                         data-key="feature_description_{{ $index }}">
                        {!! $feature['description'] !!}
                    </div>

                </div>
            @endforeach

        </div>

    </div>

</section>

{{-- VARIETIES --}}
<section class="varieties {{ empty($enableEdit) && $section_status['varieties_section'] !== 'section_on' ? 'd-none' : '' }}"
         id="varieties">

    <div class="section-off-on-buttons">
        <input type="checkbox"
               name="varieties_section"
               class="section_switch"
               hidden="hidden"
               data-section="varieties_section"
               id="section_three_switch"
            {{ $section_status['varieties_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="section_three_switch"></label><span>3</span>
    </div>

    <div class="mx-auto w-full max-w-[80rem] px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="text-center mb-16 reveal">

            <span class="section-label mx-auto lp_text_editable"
                  data-key="varieties_label">
                {!! $content['varieties_label'] ?? 'আমাদের লিচুর ধরন' !!}
            </span>

            <h2 class="font-display text-4xl lg:text-5xl font-bold text-stone-900 mt-4 mb-4 lp_text_editable"
                data-key="varieties_title">
                {!! $content['varieties_title'] ?? 'প্রিমিয়াম লিচু কালেকশন' !!}
            </h2>

            <p class="text-stone-600 text-lg max-w-2xl mx-auto lp_text_editable"
               data-key="varieties_subtitle">
                {!! $content['varieties_subtitle'] ?? 'সরাসরি বাগান থেকে সংগ্রহ করা ফ্রেশ ও রসালো লিচু এখন আপনার দোরগোড়ায়।' !!}
            </p>

        </div>

        {{-- PRODUCTS GRID --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">

            @foreach($products as $key => $product)

                @php
                    $price = $product->sale_price > 0
                        ? $product->sale_price
                        : $product->price;
                @endphp

                <div class="variety-card reveal flex flex-col h-full bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300">

                    {{-- BADGES --}}
                    <div class="relative">

                        @if($product->is_combo == 1)
                            <span class="absolute top-2 left-2 z-10 bg-amber-500 text-white text-[10px] font-bold px-2 py-1 rounded-full">
                        COMBO
                    </span>
                        @endif

                        @if($product->is_package == 1)
                            <span class="absolute top-2 right-2 z-10 bg-stone-900 text-white text-[10px] font-bold px-2 py-1 rounded-full">
                        PACKAGE
                    </span>
                        @endif

                        {{-- IMAGE --}}
                        <div class="bg-gradient-to-br from-amber-100 to-orange-50 h-[180px] flex items-center justify-center overflow-hidden">
                            <img src="{{ asset($product->get_thumb->file_url ?? '') }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        </div>

                    </div>

                    {{-- BODY --}}
                    <div class="p-3 flex flex-col flex-1">

                        <div>

                            {{-- NAME --}}
                            <h3 class="font-display text-lg font-bold text-stone-900 mb-1">
                                {{ $product->name }}
                            </h3>

                            {{-- DESCRIPTION --}}
                            <div class="text-stone-500 text-xs leading-5 mb-2 line-clamp-2">
                                {!! $product->description !!}
                            </div>

                            {{-- STARS --}}
                            <div class="text-amber-400 text-xs mb-2">
                                ★★★★★
                            </div>

                            {{-- PACKAGE OPTIONS --}}
                            @if($product->is_package == 1 && $product->productPackages->count() > 0)

                                <div class="space-y-2 mb-3">

                                    @foreach($product->productPackages as $package)

                                        @php
                                            $packagePrice = $package->sale_price > 0
                                                ? $package->sale_price
                                                : $package->price;
                                        @endphp

                                        <div class="border border-amber-100 rounded-xl px-3 py-2 hover:bg-amber-50 transition">

                                            <div class="flex items-center justify-between gap-2">

                                                <div>

                                                    <div class="font-bold text-stone-800 text-xs">
                                                        {{ $package->name }}
                                                    </div>

                                                    <div class="text-[10px] text-stone-500 mt-0.5">
                                                        {{ $package->out_qty }} {{ $product->unit_name }} Pack
                                                    </div>

                                                </div>

                                                <div class="text-right">

                                                    <div class="font-black text-amber-600 text-xs">
                                                        ৳{{ number_format($packagePrice) }}
                                                    </div>

                                                    @if($package->sale_price > 0)
                                                        <div class="text-[10px] text-stone-400 line-through">
                                                            ৳{{ number_format($package->price) }}
                                                        </div>
                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @else

                                {{-- PRICE --}}
                                <div class="flex items-center justify-between mb-3">

                                    <div>

                                        <div class="text-xl font-black text-amber-600 leading-none">

                                            ৳{{ number_format($price) }}

                                            @if($product->is_combo != 1)
                                                <span class="text-xs font-medium text-stone-400">
                                            / {{ $product->unit_name }}
                                        </span>
                                            @endif

                                        </div>

                                        @if($product->sale_price > 0)
                                            <div class="text-[10px] text-stone-400 line-through mt-1">
                                                ৳{{ number_format($product->price) }}
                                            </div>
                                        @endif

                                    </div>

                                    <div class="text-[10px] font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">
                                        🌿 Fresh
                                    </div>

                                </div>

                            @endif

                        </div>

                        {{-- BUTTON --}}
                        <div class="mt-auto pt-2">

                            <a href="#order"
                               class="block w-full text-center bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold py-2.5 rounded-xl transition duration-300">
                                {!! $content['variety_button_text'] ?? 'অর্ডার করুন' !!}
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>
{{-- OFFER --}}
<section class="offer {{ empty($enableEdit) && $section_status['offer_banner_section'] !== 'section_on' ? 'd-none' : '' }}"
         id="offer">

    <div class="section-off-on-buttons">
        <input type="checkbox"
               name="offer_banner_section"
               class="section_switch"
               hidden="hidden"
               data-section="offer_banner_section"
               id="section_four_switch"
            {{ $section_status['offer_banner_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="section_four_switch"></label><span>4</span>
    </div>

    <div class="offer-decor"></div>

    <div class="offer-inner mx-auto w-full max-w-[80rem]">

        <div class="offer-tag reveal lp_text_editable"
             data-key="offer_tag">
            {!! $content['offer_tag'] ?? '🔥 সীমিত সময়ের অফার!' !!}
        </div>

        <h2 class="offer-title reveal lp_text_editable"
            data-key="offer_title">
            {!! $content['offer_title'] ?? 'আজকের বিশেষ অফার!' !!}
        </h2>

        @php
            $offer_items = $content['offer_items'] ?? [
                [
                    'icon' => '🚚',
                    'title' => 'ফ্রি ডেলিভারি',
                    'description' => '২ কেজি বা তার বেশি অর্ডারে সম্পূর্ণ বিনামূল্যে ডেলিভারি',
                ],
                [
                    'icon' => '🎁',
                    'title' => 'বিশেষ ডিসকাউন্ট',
                    'description' => '৫০০+ লিচু অর্ডারে অতিরিক্ত ১৫% ছাড় পাবেন',
                ],
                [
                    'icon' => '🎀',
                    'title' => 'গিফট প্যাকেজিং',
                    'description' => 'উপহারের জন্য বিশেষ প্যাকেজিং সম্পূর্ণ বিনামূল্যে',
                ],
            ];
        @endphp

        <div class="row reveal gap-2">
            @foreach($offer_items as $index => $offer)
                <div class="col offer-card">
                    <div class="offer-card-icon lp_text_editable"
                         data-key="offer_icon_{{ $index }}">
                        {!! $offer['icon'] !!}
                    </div>

                    <div class="offer-card-title lp_text_editable"
                         data-key="offer_title_{{ $index }}">
                        {!! $offer['title'] !!}
                    </div>

                    <div class="offer-card-desc lp_text_editable"
                         data-key="offer_description_{{ $index }}">
                        {!! $offer['description'] !!}
                    </div>

                </div>
            @endforeach
        </div>

        {{--<div class="countdown reveal mt-4" id="countdown">

            <div class="count-unit">
                <span class="count-num"
                      id="cd-h">
                    08
                </span>

                <div class="count-label lp_text_editable"
                     data-key="offer_hour_label">
                    ঘণ্টা
                </div>
            </div>

            <span class="count-sep">:</span>

            <div class="count-unit">
                <span class="count-num"
                      id="cd-m">
                    34
                </span>

                <div class="count-label lp_text_editable"
                     data-key="offer_minute_label">
                    মিনিট
                </div>
            </div>

            <span class="count-sep">:</span>

            <div class="count-unit">
                <span class="count-num"
                      id="cd-s">
                    52
                </span>

                <div class="count-label lp_text_editable"
                     data-key="offer_second_label">
                    সেকেন্ড
                </div>
            </div>

        </div>--}}

    </div>

</section>

{{-- GALLERY --}}
<section class="gallery py-14 md:py-24 {{ empty($enableEdit) && $section_status['gallery_section'] !== 'section_on' ? 'd-none' : '' }}"
         id="gallery">

    <div class="section-off-on-buttons">
        <input type="checkbox"
               name="gallery_section"
               class="section_switch"
               hidden="hidden"
               data-section="gallery_section"
               id="section_five_switch"
            {{ $section_status['gallery_section'] == 'section_on' ? 'checked' : '' }}>

        <label class="switch" for="section_five_switch"></label>
        <span>5</span>
    </div>

    <div class="mx-auto w-full max-w-[80rem] px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="gallery-header text-center reveal mb-10 md:mb-16">

            <span class="section-label lp_text_editable"
                  data-key="gallery_label">
                {!! $content['gallery_label'] ?? 'আমাদের বাগান ও পণ্য' !!}
            </span>

            <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl lp_text_editable mt-4"
                data-key="gallery_title">
                {!! $content['gallery_title'] ?? 'তাজা লিচুর গ্যালারি' !!}
            </h2>

        </div>

        {{-- GALLERY GRID --}}
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-5">

            @for($i = 1; $i <= 6; $i++)

                <div class="gallery-item h-40 sm:h-56 md:h-72 rounded-2xl overflow-hidden reveal lp_image_editable"
                     data-image="gallery_image_{{$i}}"
                     data-title="gallery_title_{{$i}}"
                     style="transition-delay:0.{{ $i * 5 }}s; cursor:pointer;">

                    <div class="w-full h-full relative flex items-center justify-center bg-gradient-to-br from-amber-900 to-orange-800">

                        {{-- IMAGE --}}
                        <img class="w-full h-full object-cover gallery_preview hover:scale-105 transition duration-500" onclick="{{ isset($enableEdit) ? '' : 'initGallery(this)' }}"
                             src="{{ asset($content['gallery_image_'.$i] ?? 'landing-page/landing-page-4/lychee.png') }}"
                             alt="">

                        {{-- TITLE --}}
                        @if(!empty($content['gallery_title_'.$i]))
                            <div class="absolute bottom-2 left-2 right-2">

                                <div class="bg-black/40 backdrop-blur-sm rounded-xl px-3 py-2">

                                    <div class="text-white text-xs sm:text-sm font-semibold text-center gallery_title_text">
                                        {{ $content['gallery_title_'.$i] ?? '' }}
                                    </div>

                                </div>

                            </div>
                        @endif

                    </div>

                </div>

            @endfor

        </div>

    </div>

</section>

{{-- REVIEWS --}}
<section class="reviews {{ empty($enableEdit) && $section_status['customer_review_section'] !== 'section_on' ? 'd-none' : '' }}"
         id="reviews">

    <div class="section-off-on-buttons">
        <input type="checkbox"
               name="customer_review_section"
               class="section_switch"
               hidden="hidden"
               data-section="customer_review_section"
               id="section_six_switch"
            {{ $section_status['customer_review_section'] == 'section_on' ? 'checked' : '' }}>
        <label class="switch" for="section_six_switch"></label><span>6</span>
    </div>

    <div class="mx-auto w-full max-w-[80rem]">

        <div class="reviews-header reveal text-center">

            <span class="section-label lp_text_editable"
                  data-key="reviews_label">
                {!! $content['reviews_label'] ?? 'গ্রাহকের মতামত' !!}
            </span>

            <h2 class="section-title lp_text_editable"
                data-key="reviews_title">
                {!! $content['reviews_title'] ?? 'আমাদের সন্তুষ্ট গ্রাহকরা' !!}
            </h2>

            <p class=" lp_text_editable"
               data-key="reviews_subtitle">
                {!! $content['reviews_subtitle'] ?? 'সারা বাংলাদেশ থেকে হাজারো গ্রাহক আমাদের লিচু পেয়ে সন্তুষ্ট।' !!}
            </p>

        </div>

        <div class="grid md:grid-cols-3 grid-cols-1 gap-2">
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
<!-- ORDER FORM -->
@php
    $theme = [
        'primary' => 'red',
        'primary_light' => '',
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
    <div class="footer-grid">
        <div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                @if($web_settings->get_logo->file_url)
                    <img class="object-contain" style="height: 100px"
                         src="{{ asset($web_settings->get_logo->file_url) }}"
                         alt="">
                @else
                    <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#C0392B,#8B0000);display:flex;align-items:center;justify-content:center;font-size:22px;">🍈</div>
                    <div>
                        <div class="footer-brand-name">রাজশাহী লিচু</div>
                    </div>
                @endif

            </div>
            <p class="footer-brand-desc lp_text_editable" data-key="footer_description">
                {!! $content['footer_description'] ?? 'রাজশাহীর সেরা বাগান থেকে সরাসরি আপনার দরজায় টাটকা কেমিক্যালমুক্ত লিচু পৌঁছে দেওয়াই আমাদের লক্ষ্য।' !!}
            </p>
            <div class="footer-social">
                <a href="{{$web_settings->website_facebook}}" class="social-btn social-fb">
                    <svg fill="#ffffff" height="20px" width="20px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="-337 273 123.5 256" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M-260.9,327.8c0-10.3,9.2-14,19.5-14c10.3,0,21.3,3.2,21.3,3.2l6.6-39.2c0,0-14-4.8-47.4-4.8c-20.5,0-32.4,7.8-41.1,19.3 c-8.2,10.9-8.5,28.4-8.5,39.7v25.7H-337V396h26.5v133h49.6V396h39.3l2.9-38.3h-42.2V327.8z"></path> </g></svg>
                </a>
                <a href="https://wa.me/{{$web_settings->website_whatsapp}}" class="social-btn social-wa">
                    <svg class="w-7 h-7 text-white" height="20px" width="20px" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </a>
            </div>
        </div>
        <div>
            <div class="footer-heading">দ্রুত লিংক</div>
            <ul class="footer-links">
                <li><a href="#home">হোম</a></li>
                <li><a href="#varieties">লিচুর ধরন</a></li>
                <li><a href="#offer">বিশেষ অফার</a></li>
                <li><a href="#reviews">গ্রাহক রিভিউ</a></li>
                <li><a href="#order">অর্ডার করুন</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-heading">যোগাযোগ করুন</div>
            <div class="footer-contact-item">📱 <span>{{$web_settings->website_phone}}</span></div>
            <div class="footer-contact-item">📱 <span>{{$web_settings->website_phone}}</span></div>
            <div class="footer-contact-item">📍 <span>{{$web_settings->website_address}}</span></div>
            <div class="footer-contact-item">⏰ <span class="lp_text_editable" data-key="footer_time">{!! $content['footer_time'] ?? 'সকাল ৮টা – রাত ১০টা' !!}</span></div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>{!! $web_settings->website_copyright_text !!}</p>
    </div>
</footer>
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

<a href="https://wa.me/{{$web_settings->website_whatsapp}}" target="_blank" class="float-whatsapp" title="Order via WhatsApp">
    <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>

<style>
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
</style>
<!-- Scripts -->
<script src="{{ asset('landing-page/landing-page-4/assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('landing-page/landing-page-4/assets/js/bootstrap.bundle.min.js') }}"></script>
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
    <!-- Modals -->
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
                            <input type="file" class="form-control" id="image_file" name="image" accept="image/*">
                        </div>
                        <input type="hidden" name="image_id" id="image_id">
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
    <script src="{{ asset('landing-page/landing-page-4/assets/js/spectrum.min.js') }}"></script>
    <script src="{{ asset('landing-page/landing-page-4/assets/js/toastr.min.js') }}"></script>
    <script>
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

<script>
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Scroll reveal
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.dataset.delay || 0;
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, parseInt(delay));
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal, .feat-card, .variety-card, .review-card, .gallery-item').forEach(el => {
        observer.observe(el);
    });

    // Countdown timer
    let totalSeconds = 8 * 3600 + 34 * 60 + 52;
    function updateCountdown() {
        const h = Math.floor(totalSeconds / 3600);
        const m = Math.floor((totalSeconds % 3600) / 60);
        const s = totalSeconds % 60;
        document.getElementById('cd-h').textContent = String(h).padStart(2,'0');
        document.getElementById('cd-m').textContent = String(m).padStart(2,'0');
        document.getElementById('cd-s').textContent = String(s).padStart(2,'0');
        if (totalSeconds > 0) totalSeconds--;
        else totalSeconds = 8 * 3600; // reset
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);

    // Sticky button hide on order section
    const orderSection = document.getElementById('order');
    const stickyBtn = document.getElementById('stickyBtn');
    const stickyObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            stickyBtn.classList.toggle('hide', entry.isIntersecting);
        });
    }, { threshold: 0.3 });
    stickyObserver.observe(orderSection);
</script>

{{-- Global Image Gallery --}}
@include('landing-pages.globalGalleryImage')
</body>
</html>
