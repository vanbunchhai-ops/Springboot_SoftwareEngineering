<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cambodia Tourism Platform') | Cambodia Tourism</title>
    
    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <script>
        (function () {
            const theme = localStorage.getItem('adminTheme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <style>
        :root {
            --primary: #0d6efd;
            --gold: #d4af37;
            --gold-light: #f0d78c;
            --gold-dark: #b38c1f;
            --dark: #0f1c2e;
            --dark-mid: #1a2f4a;
            --green: #0d5c3d;
            --red: #c8102e;
            --blue: #032ea1;
            --teal: #0f766e;
            --sky: #38bdf8;
            --angkor-hero: url('/images/angkor-wat-hero.jpg');
        }
        html {
            scroll-behavior: smooth;
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: var(--site-bg, #f8fafc);
            color: var(--site-text, var(--dark));
        }

        /* Navbar styles in public/css/navbar.css */

        .site-logo-wrap {
            overflow: hidden;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .site-logo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .btn-gold {
            background: linear-gradient(135deg, #d4af37, #b38c1f);
            color: #0f1c2e;
            font-weight: 600;
            border: none;
            box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3);
        }

        .btn-gold:hover {
            background: linear-gradient(135deg, #e8c060, #d4af37);
            color: #0f1c2e;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.4);
        }

        .destination-filter .form-select {
            border-radius: 10px;
            border-color: rgba(212, 175, 55, 0.35);
            font-size: 0.9rem;
        }

        .destination-filter .form-label {
            color: inherit;
        }

        /* Hero */
        .hero {
            position: relative;
            background:
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23d4af37' fill-opacity='0.06'%3E%3Cpath d='M30 0l15 8.66v17.32L30 34.64 15 25.98V8.66L30 0z'/%3E%3C/g%3E%3C/svg%3E"),
                linear-gradient(135deg, rgba(15,28,46,0.82) 0%, rgba(3,46,161,0.5) 45%, rgba(13,92,61,0.55) 100%),
                var(--angkor-hero) center/cover no-repeat;
            min-height: 620px;
            color: white;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 320px;
            height: 320px;
            border: 2px solid rgba(212, 175, 55, 0.15);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: linear-gradient(to top, #f8fafc, transparent);
            pointer-events: none;
        }

        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.4rem);
            font-weight: 800;
            text-shadow: 0 2px 16px rgba(0,0,0,0.35);
            line-height: 1.08;
            letter-spacing: -0.5px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(212, 175, 55, 0.18);
            color: var(--gold-light);
            border: 1px solid rgba(212, 175, 55, 0.45);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0.45rem 1rem;
            border-radius: 999px;
        }

        .hero-stat-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.18);
            padding: 0.4rem 0.85rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .hero-stat-pill i { color: var(--gold-light); }

        .hero-float-card {
            background: rgba(255,255,255,0.97);
            border-radius: 16px;
            padding: 1rem 1.1rem;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            border: 1px solid rgba(255,255,255,0.8);
            transition: transform 0.3s ease;
        }

        .hero-float-card:hover { transform: translateY(-4px); }

        .hero-float-card--top {
            animation: heroFloat 5s ease-in-out infinite;
        }

        .hero-float-card--bottom {
            animation: heroFloat 5s ease-in-out infinite 1.5s;
        }

        @keyframes heroFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .hero-icon-ring {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .hero-icon-ring--green { background: linear-gradient(135deg, rgba(13,92,61,0.12), rgba(34,197,94,0.08)); color: var(--green); }
        .hero-icon-ring--blue  { background: linear-gradient(135deg, rgba(3,46,161,0.12), rgba(56,189,248,0.08)); color: var(--blue); }

        /* Homepage sections */
        .home-section {
            padding: 4rem 0;
        }

        .home-section--alt {
            background: linear-gradient(180deg, #fff 0%, #f4f8fb 100%);
            border-top: 1px solid #e8eef4;
            border-bottom: 1px solid #e8eef4;
        }

        .section-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--gold-dark);
            margin-bottom: 0.5rem;
        }

        .section-eyebrow i { color: var(--gold); }

        .section-heading {
            font-weight: 800;
            font-size: clamp(1.5rem, 3vw, 2rem);
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .section-sub {
            color: #5c6b7a;
            max-width: 560px;
        }

        .section-heading-center .section-title:after {
            left: 50%;
            transform: translateX(-50%);
        }

        /* Region strip */
        .home-regions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            padding: 1.25rem 1.5rem;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(15,28,46,0.06);
            margin-top: -2.5rem;
            position: relative;
            z-index: 2;
        }

        .home-region-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 1rem;
            border-radius: 12px;
            font-size: 0.82rem;
            font-weight: 600;
            border: 1px solid transparent;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .home-region-chip:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        }

        .home-region-chip .chip-dot {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            color: #fff;
        }

        .home-region-chip--siem  { background: linear-gradient(135deg, rgba(3,46,161,0.06), rgba(212,175,55,0.08)); border-color: rgba(212,175,55,0.2); color: var(--blue); }
        .home-region-chip--siem .chip-dot { background: linear-gradient(135deg, var(--gold-dark), var(--gold)); color: var(--dark); }
        .home-region-chip--phnom { background: linear-gradient(135deg, rgba(200,16,46,0.06), rgba(3,46,161,0.04)); border-color: rgba(200,16,46,0.15); color: var(--red); }
        .home-region-chip--phnom .chip-dot { background: linear-gradient(135deg, var(--red), #ef4444); }
        .home-region-chip--coast { background: linear-gradient(135deg, rgba(56,189,248,0.08), rgba(15,118,110,0.06)); border-color: rgba(56,189,248,0.2); color: var(--teal); }
        .home-region-chip--coast .chip-dot { background: linear-gradient(135deg, var(--sky), var(--teal)); }
        .home-region-chip--east  { background: linear-gradient(135deg, rgba(13,92,61,0.08), rgba(234,88,12,0.04)); border-color: rgba(13,92,61,0.15); color: var(--green); }
        .home-region-chip--east .chip-dot { background: linear-gradient(135deg, var(--green), #22c55e); }

        /* About block */
        .about-frame {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(15,28,46,0.12);
        }

        .about-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            min-height: 320px;
            transition: transform 0.5s ease;
        }

        .about-frame:hover img { transform: scale(1.03); }

        .about-frame::before {
            content: '';
            position: absolute;
            inset: 0;
            border: 3px solid rgba(212,175,55,0.35);
            border-radius: 20px;
            z-index: 1;
            pointer-events: none;
        }

        .about-feature {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            padding: 0.85rem 0;
        }

        .about-feature-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .about-feature-icon--gold  { background: rgba(212,175,55,0.15); color: var(--gold-dark); }
        .about-feature-icon--green { background: rgba(13,92,61,0.12); color: var(--green); }
        .about-feature-icon--blue  { background: rgba(3,46,161,0.1); color: var(--blue); }

        /* Destination cards */
        .dest-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 6px 24px rgba(15,28,46,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
        }

        .dest-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(15,28,46,0.14);
        }

        .dest-card-img-wrap {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .dest-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .dest-card:hover .dest-card-img-wrap img { transform: scale(1.08); }

        .dest-card-img-wrap::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15,28,46,0.5) 0%, transparent 50%);
        }

        .dest-card-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 1;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            background: rgba(255,255,255,0.92);
            color: var(--green);
        }

        .dest-card-featured {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 1;
        }

        /* Tour cards */
        .tour-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 6px 24px rgba(15,28,46,0.07);
            transition: all 0.3s ease;
            border-top: 3px solid var(--gold);
        }

        .tour-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(15,28,46,0.12);
        }

        .tour-card-price {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--green);
        }

        .tour-card-duration {
            background: linear-gradient(135deg, rgba(3,46,161,0.08), rgba(56,189,248,0.06));
            color: var(--blue);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
        }

        /* Event cards */
        .event-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(15,28,46,0.07);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 32px rgba(15,28,46,0.11);
        }

        .event-date-badge {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            background: linear-gradient(135deg, var(--red), #ef4444);
            color: #fff;
            border-radius: 12px;
            padding: 0.4rem 0.65rem;
            font-size: 0.65rem;
            font-weight: 700;
            line-height: 1.2;
            min-width: 52px;
        }

        .event-date-badge .day { font-size: 1.1rem; font-weight: 800; }

        /* CTA banner */
        .home-cta {
            background:
                url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23d4af37' fill-opacity='0.08'%3E%3Cpath d='M20 0l10 5v10l-10 5-10-5V5z'/%3E%3C/g%3E%3C/svg%3E"),
                linear-gradient(135deg, var(--dark) 0%, var(--dark-mid) 50%, rgba(13,92,61,0.9) 100%);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            color: #fff;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(212,175,55,0.2);
        }

        .home-cta::before {
            content: '';
            position: absolute;
            right: 2rem;
            top: 50%;
            transform: translateY(-50%);
            width: 100px;
            height: 100px;
            background: url('/images/angkor-wat-logo.svg') center/contain no-repeat;
            opacity: 0.15;
        }

        .home-cta h3 {
            font-weight: 800;
            font-size: clamp(1.4rem, 3vw, 1.85rem);
            margin-bottom: 0.75rem;
        }

        /* Stats */
        .home-stat {
            background: #fff;
            border: 1px solid #e8eef4;
            border-radius: 18px;
            padding: 1.5rem 1rem;
            text-align: center;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border-top: 3px solid var(--gold);
        }

        .home-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(15,28,46,0.08);
        }

        .home-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin: 0 auto 0.75rem;
        }

        .home-stat .number {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.1;
        }

        .home-stat .label {
            font-size: 0.78rem;
            color: #5c6b7a;
            font-weight: 500;
            margin-top: 0.25rem;
        }

        /* Experience cards */
        .exp-card {
            border: none;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 6px 22px rgba(15,28,46,0.07);
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }

        .exp-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .exp-card--gold::before  { background: linear-gradient(90deg, var(--gold), var(--gold-dark)); }
        .exp-card--blue::before  { background: linear-gradient(90deg, var(--sky), var(--blue)); }
        .exp-card--green::before { background: linear-gradient(90deg, #22c55e, var(--green)); }

        .exp-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(15,28,46,0.11);
        }

        .exp-card-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        /* Review cards */
        .review-card {
            background: #fff;
            border: 1px solid #e8eef4;
            border-radius: 18px;
            padding: 1.5rem;
            position: relative;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
            height: 100%;
        }

        .review-card:hover {
            box-shadow: 0 12px 32px rgba(15,28,46,0.08);
            transform: translateY(-3px);
        }

        .review-card::before {
            content: '\201C';
            position: absolute;
            top: 12px;
            right: 20px;
            font-size: 3.5rem;
            line-height: 1;
            color: rgba(212,175,55,0.2);
            font-family: Georgia, serif;
        }

        .review-stars { color: var(--gold); letter-spacing: 2px; }

        .view-all-link {
            font-weight: 600;
            color: var(--blue);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s ease;
        }

        .view-all-link:hover { color: var(--gold-dark); }

        .animate-up {
            animation: slideUp 0.5s ease backwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Scroll reveal transitions */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(32px);
            transition:
                opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .scroll-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-reveal-left {
            transform: translateX(-40px);
        }

        .scroll-reveal-left.is-visible {
            transform: translateX(0);
        }

        .scroll-reveal-right {
            transform: translateX(40px);
        }

        .scroll-reveal-right.is-visible {
            transform: translateX(0);
        }

        .scroll-reveal-scale {
            transform: scale(0.92);
        }

        .scroll-reveal-scale.is-visible {
            transform: scale(1);
        }

        .scroll-reveal-fade {
            transform: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .scroll-reveal,
            .scroll-reveal-left,
            .scroll-reveal-right,
            .scroll-reveal-scale,
            .scroll-reveal-fade {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }

        .section-title { position: relative; }
        .section-title:after {
            content: ''; position: absolute; bottom: -8px; left: 0; width: 60px; height: 3px;
            background: var(--gold);
        }

        .card-tourism { transition: transform .3s ease, box-shadow .3s; border-radius: 18px; }
        .card-tourism:hover { transform: translateY(-8px); box-shadow: 0 16px 36px rgba(0,0,0,.12); }

        .footer { background: #0f1c2e; color: #ddd; }
        .star { color: #ffc107; }
        .destination-badge { font-size: .75rem; }

        /* === BEAUTIFUL PAGE COMPONENTS === */
        .page-header {
            background: linear-gradient(135deg, #0f1c2e 0%, #1a2f4a 100%);
            color: white;
            padding: 2.25rem 0 1.75rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid rgba(212,175,55,0.2);
        }
        .page-header h1 { font-weight: 700; margin-bottom: .25rem; }
        .page-header p { opacity: 0.85; max-width: 620px; }

        .info-card {
            background: white;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 1.25rem;
            transition: all 0.2s;
        }
        .info-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.06); }

        .stat-card {
            background: #fff;
            border: 1px solid #e8eef4;
            border-radius: 18px;
            padding: 1.25rem;
            text-align: center;
            border-top: 3px solid var(--gold);
        }
        .stat-card .number { font-size: 1.65rem; font-weight: 800; color: #0f1c2e; }
        .stat-card .label { font-size: .8rem; color: #5c6b7a; }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 8px;
        }
        .photo-grid img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 10px;
            transition: transform .3s;
        }
        .photo-grid img:hover { transform: scale(1.03); }

        /* review-card styles extended in homepage section above */

        .booking-widget {
            background: white;
            border: 1px solid #e8e8e8;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: sticky;
            top: 100px;
        }
        .booking-widget .price { font-size: 1.85rem; font-weight: 700; color: #0f1c2e; }
        .booking-widget .price small { font-size: .85rem; color: #777; font-weight: 400; }

        .detail-section {
            padding: 1.75rem 0;
            border-top: 1px solid #f1f1f1;
        }
        .detail-section:first-of-type { border-top: none; padding-top: 0; }

        .amenity-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: .35rem 1rem;
        }
        .amenity-list li {
            display: flex; align-items: center; gap: .5rem;
            font-size: .95rem; padding: .15rem 0;
        }

        .highlight-box {
            background: linear-gradient(135deg, #f8f1e3, #fff);
            border-left: 5px solid #d4af37;
            padding: 1rem 1.25rem;
            border-radius: 8px;
        }

        .section-title {
            font-weight: 600;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 42px;
            height: 3px;
            background: #d4af37;
            border-radius: 3px;
        }

        .beautiful-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
            transition: all .25s ease;
        }
        .beautiful-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0,0,0,.1);
        }
    </style>
    
    @yield('head')
</head>
<body>
    <!-- Beautiful Premium Header -->
    <div class="top-accent"></div>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-cool sticky-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <div class="d-flex align-items-center">
                    <div class="site-logo-wrap">
                        <img src="{{ asset('images/angkor-wat-logo.svg') }}" alt="Angkor Wat" class="site-logo-img">
                    </div>
                    <div>
                        <span class="brand-text" style="font-size:1.32rem">Cambodia Tourism</span>
                        <div style="font-size:9px;letter-spacing:1.5px;color:#d4af37;opacity:0.85;margin-top:-3px">KINGDOM OF WONDER</div>
                    </div>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <div class="navbar-toolbar">
                <!-- Main Navigation -->
                <ul class="navbar-nav navbar-main-nav me-auto mb-0">
                    <li class="nav-item">
                        <a class="nav-link nav-pill {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <span class="nav-pill-icon nav-pill-icon--home"><i class="bi bi-house-door-fill"></i></span>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-pill dropdown-toggle {{ request()->routeIs('destinations.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="nav-pill-icon nav-pill-icon--dest"><i class="bi bi-geo-alt-fill"></i></span>
                            <span>Destinations</span>
                        </a>
                        <ul class="dropdown-menu tourism-mega-menu">
                            @include('partials.nav-destinations-menu')
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-pill dropdown-toggle {{ request()->routeIs('tours.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="nav-pill-icon nav-pill-icon--tours"><i class="bi bi-compass-fill"></i></span>
                            <span>Tours</span>
                        </a>
                        <ul class="dropdown-menu tourism-mega-menu">
                            @include('partials.nav-destination-menu', ['route' => 'tours.index', 'section' => 'tours', 'icon' => 'bi-compass'])
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-pill dropdown-toggle {{ request()->routeIs('hotels.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="nav-pill-icon nav-pill-icon--stay"><i class="bi bi-building-fill"></i></span>
                            <span>Stay</span>
                        </a>
                        <ul class="dropdown-menu tourism-mega-menu">
                            @include('partials.nav-destination-menu', ['route' => 'hotels.index', 'section' => 'stay', 'icon' => 'bi-house-heart'])
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-pill dropdown-toggle {{ request()->routeIs('restaurants.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="nav-pill-icon nav-pill-icon--dining"><i class="bi bi-cup-hot-fill"></i></span>
                            <span>Dining</span>
                        </a>
                        <ul class="dropdown-menu tourism-mega-menu">
                            @include('partials.nav-destination-menu', ['route' => 'restaurants.index', 'section' => 'dining', 'icon' => 'bi-cup-straw'])
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-pill {{ request()->routeIs('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}">
                            <span class="nav-pill-icon nav-pill-icon--events"><i class="bi bi-calendar-event-fill"></i></span>
                            <span>Events</span>
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav navbar-actions mb-0">
                    <li class="nav-item d-none d-sm-flex">
                        <div class="site-theme-toggle" role="group" aria-label="Theme mode">
                            <button type="button" class="site-theme-toggle-btn" id="siteThemeLight" title="Light mode" aria-label="Light mode">
                                <i class="bi bi-sun-fill"></i>
                            </button>
                            <button type="button" class="site-theme-toggle-btn" id="siteThemeDark" title="Dark mode" aria-label="Dark mode">
                                <i class="bi bi-moon-stars-fill"></i>
                            </button>
                        </div>
                    </li>

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-pill dropdown-toggle navbar-user-pill" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="d-none d-lg-inline navbar-user-name">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('user.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('user.profile') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('user.bookings') }}"><i class="bi bi-journal-check me-2"></i>My Bookings</a></li>
                                <li><a class="dropdown-item" href="{{ route('user.favorites') }}"><i class="bi bi-heart me-2"></i>Favorites</a></li>
                                @if(auth()->user()->isAdmin())
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-warning fw-semibold" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-lock me-2"></i>Admin Panel</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link nav-pill navbar-btn-login" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Login</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="navbar-btn navbar-btn-join" href="{{ route('register') }}">
                                <i class="bi bi-person-plus-fill"></i>
                                <span>Join Free</span>
                            </a>
                        </li>
                    @endauth
                </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container" style="margin-top: 1.1rem; margin-bottom: -0.4rem">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 12px">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">{{ session('error') }}</div>
        @endif
    </div>

    @yield('content')

    <!-- Footer -->
    <footer class="footer py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="text-white d-flex align-items-center">
                        <img src="{{ asset('images/angkor-wat-logo.svg') }}" alt="Angkor Wat" style="width:28px;height:28px;border-radius:6px;margin-right:8px">
                        Cambodia Tourism
                    </h5>
                    <p class="small text-muted">Promoting the Kingdom's rich heritage, temples, beaches and culture. A final-year thesis project demonstration.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="text-white">Explore</h6>
                    <ul class="list-unstyled small">
                        <li><a href="{{ route('destinations.index') }}" class="text-muted text-decoration-none">Destinations</a></li>
                        <li><a href="{{ route('tours.index') }}" class="text-muted text-decoration-none">Tours</a></li>
                        <li><a href="{{ route('hotels.index') }}" class="text-muted text-decoration-none">Stay</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="text-white">Support</h6>
                    <ul class="list-unstyled small">
                        <li><a href="{{ route('travel.guide') }}" class="text-muted text-decoration-none">Travel Guide</a></li>
                        <li><a href="{{ url('/contact') }}" class="text-muted text-decoration-none">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4 small text-muted">
                    <p class="mb-1">&copy; {{ date('Y') }}</p>
                    <p class="mb-0">Thesis Platform</p>
                    <p class="mb-0">Laravel + Spring Boot + MySQL</p>
                    <p class="mb-1 mt-2">
                        @if($apiConnected ?? false)
                            <span class="badge bg-success"><i class="bi bi-link-45deg"></i> API Live</span>
                        @else
                            <span class="badge bg-secondary">API Offline</span>
                        @endif
                    </p>
                    <a href="{{ route('developer.api') }}" class="text-muted text-decoration-none small">API Bridge</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const THEME_KEY = 'adminTheme';
            const themeLight = document.getElementById('siteThemeLight');
            const themeDark = document.getElementById('siteThemeDark');

            function setTheme(theme) {
                document.documentElement.setAttribute('data-theme', theme);
                localStorage.setItem(THEME_KEY, theme);
                if (themeLight) themeLight.classList.toggle('active', theme === 'light');
                if (themeDark) themeDark.classList.toggle('active', theme === 'dark');
            }

            setTheme(localStorage.getItem(THEME_KEY) || 'light');
            if (themeLight) themeLight.addEventListener('click', function () { setTheme('light'); });
            if (themeDark) themeDark.addEventListener('click', function () { setTheme('dark'); });
        })();
    </script>
    <script>
        (function () {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            const reveals = document.querySelectorAll('.scroll-reveal');
            if (!reveals.length) return;

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            });

            reveals.forEach(function (el) {
                if (el.dataset.delay) {
                    el.style.transitionDelay = el.dataset.delay + 'ms';
                }
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight - 60 && rect.bottom > 0) {
                    el.classList.add('is-visible');
                }
                observer.observe(el);
            });
        })();
    </script>
    @yield('scripts')
</body>
</html>
