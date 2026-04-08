<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle ?? (($pageTitle ?? 'Black Rabbits').' | Black Rabbits') }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Black Rabbits public site.' }}">
    @stack('styles')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700;800&family=Rock+Salt&display=swap');
        :root {
            --bg: #050506;
            --bg-soft: #0c0d10;
            --panel: rgba(9, 10, 12, 0.82);
            --panel-soft: rgba(18, 19, 23, 0.72);
            --line: rgba(255, 255, 255, 0.1);
            --line-strong: rgba(179, 24, 31, 0.32);
            --text: #f3efe8;
            --muted: #b7afa4;
            --red: #b3181f;
            --red-bright: #db2f36;
            --gold: #ba8420;
            --gold-soft: #dfb055;
            --shadow: 0 24px 80px rgba(0, 0, 0, 0.5);
            --radius-xl: 36px;
            --radius-lg: 24px;
            --radius-md: 16px;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 15% 0%, rgba(179, 24, 31, 0.18), transparent 28%),
                radial-gradient(circle at 85% 12%, rgba(186, 132, 32, 0.08), transparent 18%),
                radial-gradient(circle at 50% 100%, rgba(179, 24, 31, 0.12), transparent 28%),
                linear-gradient(180deg, #030304 0%, #0a0b0e 44%, #050506 100%);
            min-height: 100vh;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 42px 42px;
            mask-image: linear-gradient(180deg, rgba(0,0,0,0.2), rgba(0,0,0,0.7));
            pointer-events: none;
            opacity: 0.18;
        }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }
        h1, h2, h3, h4, p { margin: 0; }
        .site-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 58px minmax(0, 1fr);
        }
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 0;
            background:
                linear-gradient(180deg, rgba(62, 9, 10, 0.95), rgba(12, 12, 15, 0.98)),
                linear-gradient(90deg, rgba(255,255,255,0.04), transparent);
            border-right: 1px solid rgba(255,255,255,0.08);
            z-index: 20;
        }
        .sidebar-top,
        .sidebar-bottom {
            display: grid;
            gap: 0;
            justify-items: stretch;
        }
        .sidebar-icon,
        .rail-link {
            width: 58px;
            min-height: 58px;
            border-radius: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            background: rgba(0,0,0,0.14);
            color: #f1dfcc;
            transition: .2s ease;
        }
        .sidebar-icon {
            background: linear-gradient(180deg, #c44525, #a52d17);
        }
        .sidebar-icon.active,
        .sidebar-icon:hover,
        .rail-link.active,
        .rail-link:hover {
            background: linear-gradient(180deg, rgba(219,47,54,0.22), rgba(77,10,13,0.56));
        }
        .sidebar-brand img {
            width: 34px;
            height: 34px;
            object-fit: contain;
        }
        .rail-icon {
            width: 22px;
            height: 22px;
            color: rgba(255,255,255,0.9);
        }
        .rail-icon svg {
            width: 100%;
            height: 100%;
            display: block;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .sidebar-label {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: rgba(239,225,215,0.68);
            font-size: 0.68rem;
            padding: 14px 0;
            text-align: center;
        }
        .page-pane {
            min-width: 0;
            padding: 14px 18px 42px;
        }
        .container { width: min(1540px, calc(100% - 24px)); margin: 0 auto; }
        .topbar {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 24px;
            padding: 10px 0 18px;
        }
        .topbar-inner {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 280px;
        }
        .brand-mark {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.14);
            background: linear-gradient(180deg, rgba(179,24,31,0.18), rgba(13,13,15,0.98));
            box-shadow: 0 0 30px rgba(179,24,31,0.16);
            overflow: hidden;
        }
        .brand-copy strong {
            display: block;
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: 2rem;
            letter-spacing: 0.04em;
        }
        .brand-copy span,
        .eyebrow,
        .role-kicker,
        .subnav a,
        .tile-label {
            color: #d8b7b5;
            font-size: 0.72rem;
            letter-spacing: 0.34em;
            text-transform: uppercase;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .nav { display: none; }
        .nav a,
        .button {
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.1);
            padding: 11px 18px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            transition: .2s ease;
        }
        .nav a.active,
        .nav a:hover {
            border-color: rgba(179,24,31,0.45);
            background: rgba(179,24,31,0.12);
        }
        .button.primary {
            background: linear-gradient(180deg, var(--red-bright) 0%, var(--red) 100%);
            box-shadow: 0 8px 22px rgba(179,24,31,0.22);
        }
        .button.secondary { background: rgba(255,255,255,0.03); }
        .button.gold {
            background: linear-gradient(180deg, #d1a038 0%, #8a6218 100%);
            color: #170f07;
        }
        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 28px;
            align-items: center;
        }
        .hero-link {
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #f2e7da;
            padding-bottom: 6px;
            border-bottom: 1px solid rgba(255,255,255,0.18);
            transition: .2s ease;
        }
        .hero-link:hover {
            color: #ffffff;
            border-color: rgba(219,47,54,0.5);
        }
        .main { padding: 0 0 96px; }
        .hero-shell,
        .cta-band,
        .content-hero {
            position: relative;
            overflow: hidden;
            border-radius: var(--radius-xl);
            border: 1px solid rgba(255,255,255,0.08);
            background: linear-gradient(180deg, rgba(13,14,17,0.92), rgba(5,5,7,0.98));
            box-shadow: var(--shadow);
        }
        .hero-shell::before,
        .cta-band::before,
        .content-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(125deg, rgba(179,24,31,0.18), transparent 34%, rgba(186,132,32,0.08)),
                radial-gradient(circle at 70% 18%, rgba(255,255,255,0.04), transparent 16%);
            pointer-events: none;
        }
        .hero-shell {
            min-height: calc(100vh - 120px);
            display: grid;
            grid-template-columns: minmax(420px, 0.9fr) minmax(520px, 1.1fr);
            gap: 0;
            align-items: stretch;
            padding: 0;
            background:
                linear-gradient(90deg, rgba(4,4,5,0.98) 0%, rgba(4,4,5,0.92) 34%, rgba(4,4,5,0.28) 58%, rgba(4,4,5,0.12) 100%),
                linear-gradient(180deg, rgba(179,24,31,0.1), transparent 42%),
                url('{{ asset($site['brand']['banner']) }}') center right/cover no-repeat;
        }
        .hero-copy {
            position: relative;
            z-index: 2;
            padding: 64px 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100%;
        }
        .hero-copy-main {
            display: grid;
            gap: 20px;
            align-content: start;
        }
        .hero-tail {
            color: #f0d5d1;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.42em;
            text-transform: uppercase;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 24px;
            text-shadow: 0 0 18px rgba(179,24,31,0.18);
        }
        .hero-copy h1,
        .content-hero h1,
        .section-heading h2 {
            margin-top: 14px;
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: clamp(3.9rem, 7vw, 7.1rem);
            line-height: 0.88;
            letter-spacing: 0.03em;
            max-width: 8ch;
        }
        .section-heading h2 {
            font-size: clamp(2.8rem, 5vw, 4.8rem);
            max-width: 16ch;
        }
        .hero-subheadline {
            margin-top: 22px;
            font-size: 1.2rem;
            line-height: 1.65;
            max-width: 24rem;
            color: #efe1d7;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .body, .section-copy, .content-copy {
            margin-top: 18px;
            color: var(--muted);
            line-height: 1.78;
            max-width: 48rem;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .action-row, .button-row, .chip-row, .highlight-row, .subnav {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }
        .chip,
        .highlight-pill {
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.04);
            padding: 10px 14px;
            color: #ddd5cb;
            font-size: 0.74rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-stage {
            position: relative;
            min-height: 100%;
        }
        .hero-graffiti {
            position: absolute;
            right: 6.5%;
            top: 12%;
            z-index: 2;
            display: grid;
            gap: 18px;
            justify-items: end;
            pointer-events: none;
            mix-blend-mode: screen;
        }
        .hero-scribbles {
            position: absolute;
            right: 5.5%;
            bottom: 10%;
            z-index: 2;
            display: grid;
            gap: 10px;
            justify-items: end;
            pointer-events: none;
            mix-blend-mode: screen;
        }
        .graffiti-rabbit {
            position: absolute;
            right: 32%;
            top: 10%;
            width: clamp(94px, 9vw, 138px);
            opacity: 0.88;
            filter:
                brightness(0)
                saturate(100%)
                invert(88%)
                sepia(22%)
                saturate(1262%)
                hue-rotate(96deg)
                brightness(108%)
                contrast(101%)
                drop-shadow(0 0 6px rgba(121, 255, 226, 0.75))
                drop-shadow(0 0 18px rgba(69, 255, 191, 0.35));
            pointer-events: none;
            mix-blend-mode: screen;
        }
        .graffiti-tag {
            font-family: "Rock Salt", cursive;
            text-transform: none;
            letter-spacing: 0.02em;
            line-height: 1.02;
            color: #79ffe2;
            text-shadow:
                0 0 4px rgba(121, 255, 226, 0.95),
                0 0 14px rgba(121, 255, 226, 0.55),
                0 0 28px rgba(69, 255, 191, 0.24);
            opacity: 0.9;
            filter: contrast(1.15) saturate(1.08);
        }
        .graffiti-tag.left {
            justify-self: start;
            transform: rotate(-4deg);
            font-size: clamp(1.05rem, 1.35vw, 1.45rem);
            text-align: left;
        }
        .graffiti-tag.right {
            transform: rotate(8deg);
            font-size: clamp(1.15rem, 1.6vw, 1.9rem);
            text-align: right;
        }
        .graffiti-sub {
            display: block;
            margin-top: 6px;
            font-size: 0.54em;
            letter-spacing: 0.04em;
            opacity: 0.78;
        }
        .scribble-tag {
            position: relative;
            font-family: "Rock Salt", cursive;
            color: #c61d23;
            font-size: clamp(0.82rem, 1vw, 1.04rem);
            letter-spacing: 0.01em;
            line-height: 1;
            text-shadow:
                0 0 4px rgba(198, 29, 35, 0.34),
                0 0 12px rgba(122, 0, 0, 0.12);
            transform-origin: center;
            opacity: 0.9;
        }
        .scribble-tag:nth-child(1) { transform: rotate(-9deg) translateX(-46px); }
        .scribble-tag:nth-child(2) { transform: rotate(7deg) translateX(-6px); }
        .scribble-tag:nth-child(3) { transform: rotate(-4deg) translateX(-22px); }
        .scribble-tag:nth-child(4) { transform: rotate(6deg) translateX(0); }
        .scribble-tag::after {
            content: "";
            position: absolute;
            left: 26%;
            top: calc(100% - 3px);
            width: 2px;
            height: 16px;
            background: linear-gradient(180deg, rgba(198,29,35,0.95), rgba(110,0,0,0));
            border-radius: 999px;
            filter: blur(0.2px);
            opacity: 0.88;
        }
        .scribble-tag::before {
            content: "";
            position: absolute;
            right: 18%;
            top: calc(100% - 1px);
            width: 3px;
            height: 10px;
            background: linear-gradient(180deg, rgba(198,29,35,0.92), rgba(110,0,0,0));
            border-radius: 999px;
            opacity: 0.76;
        }
        .scribble-tag:nth-child(2)::after {
            left: 40%;
            height: 22px;
        }
        .scribble-tag:nth-child(3)::before {
            right: 34%;
            height: 18px;
        }
        .scribble-tag:nth-child(4)::after {
            left: 58%;
            height: 14px;
        }
        .hero-faction {
            position: absolute;
            bottom: 28px;
            right: 34px;
            width: clamp(180px, 20vw, 280px);
            opacity: 0.08;
            z-index: 1;
            filter: grayscale(1);
        }
        .minimal-home {
            display: grid;
            gap: 56px;
        }
        .section {
            margin-top: 22px;
        }
        .section-heading { margin-bottom: 22px; }
        .section-heading.centered {
            text-align: center;
            margin-bottom: 34px;
        }
        .section-heading.centered h2,
        .section-heading.centered .section-copy {
            max-width: none;
            margin-left: auto;
            margin-right: auto;
        }
        .subnav a {
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.03);
        }
        .subnav a.active,
        .subnav a:hover {
            border-color: rgba(179,24,31,0.4);
            background: rgba(179,24,31,0.1);
        }
        .grid-2, .grid-3, .content-grid, .profiles, .ship-backdrop, .content-meta, .leadership-columns {
            display: grid;
            gap: 20px;
        }
        .grid-2, .content-grid, .content-meta { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid-3, .profiles, .ship-backdrop, .leadership-columns { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .profile-card,
        .corp-card,
        .content-tile {
            padding: 10px 0;
        }
        .profile-card h3,
        .corp-card h3,
        .content-tile h3 {
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: 2rem;
            letter-spacing: 0.04em;
        }
        .leadership-stage {
            position: relative;
            overflow: hidden;
            padding: 12px 0 0;
            border-radius: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
        }
        .leadership-columns {
            align-items: end;
            gap: 28px;
        }
        .profile-card,
        .corp-card,
        .content-tile {
            box-shadow: none;
            border-radius: 0;
            border: 0;
            background: transparent;
        }
        .role,
        .corp-card .tagline {
            margin-top: 10px;
            color: #efc3bf;
            font-size: 0.78rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .profile-visual,
        .ceo-visual {
            height: 260px;
            margin-bottom: 20px;
            border-radius: 0;
            background:
                radial-gradient(circle at 50% 20%, rgba(179,24,31,0.16), transparent 24%),
                linear-gradient(180deg, rgba(10,10,12,0.18), rgba(7,7,9,0.96)),
                url('{{ asset($site['brand']['secondary_mix']) }}') center/contain no-repeat;
            background-blend-mode: screen, normal, normal;
        }
        .leader-chip {
            padding-top: 0;
            text-align: center;
        }
        .leader-portrait {
            width: 170px;
            height: 170px;
            margin: 0 auto 20px;
            border-radius: 50%;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow:
                0 28px 48px rgba(0,0,0,0.38),
                0 0 0 10px rgba(255,255,255,0.02);
            background: radial-gradient(circle at 50% 20%, rgba(179,24,31,0.18), rgba(8,8,10,0.96));
        }
        .leader-portrait img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .leader-chip h3 {
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: 2rem;
            letter-spacing: 0.04em;
        }
        .leader-chip .role {
            margin-top: 8px;
            display: block;
        }
        .leader-chip p {
            max-width: 22rem;
            margin-left: auto;
            margin-right: auto;
        }
        .ceo-visual {
            background:
                radial-gradient(circle at 50% 20%, rgba(186,132,32,0.14), transparent 22%),
                linear-gradient(180deg, rgba(10,10,12,0.18), rgba(7,7,9,0.96));
        }
        .best-for {
            margin-top: 20px;
            padding: 15px 16px;
            border-left: 3px solid rgba(186,132,32,0.5);
            background: linear-gradient(90deg, rgba(186,132,32,0.08), rgba(255,255,255,0.02));
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: #ddd5cb;
        }
        .content-hero {
            padding: 42px;
        }
        .content-meta {
            align-items: start;
        }
        .content-intro {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(320px, 0.95fr);
            gap: 32px;
            align-items: end;
        }
        .content-logo-stage {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100%;
            padding: 18px;
        }
        .content-logo-stage img {
            width: min(100%, 520px);
            max-height: 460px;
            object-fit: contain;
            filter:
                drop-shadow(0 24px 54px rgba(0, 0, 0, 0.48))
                drop-shadow(0 0 28px rgba(179, 24, 31, 0.12));
            opacity: 0.92;
        }
        .support-panel {
            padding: 8px 0 8px 24px;
            border-left: 1px solid rgba(179,24,31,0.35);
            background: transparent;
        }
        .support-panel h3 {
            margin-top: 12px;
            font-size: 1.45rem;
            letter-spacing: -0.04em;
        }
        .list-panel ul {
            margin: 18px 0 0;
            padding-left: 18px;
            color: var(--muted);
            line-height: 1.9;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .content-tile {
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .corp-card {
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .profile-card {
            padding-top: 10px;
        }
        .cta-band {
            padding: 32px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 20px;
            align-items: center;
        }
        .home-triad {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }
        .home-note {
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,0.08);
            text-align: center;
        }
        .home-note h3 {
            margin-top: 14px;
            font-size: 1.35rem;
            letter-spacing: -0.04em;
        }
        footer {
            padding: 0 0 38px;
            color: rgba(255,255,255,0.58);
        }
        .footer-shell {
            padding: 24px 28px;
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.08);
            background: linear-gradient(180deg, rgba(9,10,12,0.88), rgba(4,4,5,0.96));
        }
        @media (max-width: 1100px) {
            .site-shell {
                grid-template-columns: 1fr;
            }
            .sidebar {
                position: static;
                height: auto;
                display: none;
            }
            .page-pane {
                padding: 12px 10px 36px;
            }
            .topbar-inner,
            .hero-shell,
            .grid-3,
            .grid-2,
            .profiles,
            .ship-backdrop,
            .content-intro,
            .content-grid,
            .content-meta,
            .cta-band,
            .leadership-columns {
                grid-template-columns: 1fr;
            }
            .nav { justify-content: flex-start; }
            .hero-shell { min-height: auto; }
            .topbar { padding-top: 8px; }
            .hero-copy { padding: 40px 28px 28px; }
            .hero-stage { min-height: 260px; }
            .hero-graffiti {
                right: 4%;
                top: 8%;
                gap: 12px;
            }
            .hero-scribbles {
                right: 4%;
                bottom: 7%;
            }
            .graffiti-rabbit {
                right: 31%;
                top: 11%;
                width: 84px;
            }
            .home-triad { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="site-shell">
        @php
            $sidebarIcons = [
                'home' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.5 10.5 12 4l8.5 6.5"/><path d="M6.5 9.5V20h11V9.5"/><path d="M10 20v-5h4v5"/></svg>',
                'story' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5.5h9.5a2.5 2.5 0 0 1 2.5 2.5v10.5H8.5A2.5 2.5 0 0 0 6 21z"/><path d="M6 5.5v15.5"/><path d="M8.5 18.5H18"/><path d="M9 9h6"/><path d="M9 12h5"/><path d="M9 15h4"/></svg>',
                'corporations' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5h16"/><path d="M5.5 19.5V6.5l4-2v15"/><path d="M10 19.5V10l4-2.5v12"/><path d="M14.5 19.5V5.5l4-1.5v15.5"/><path d="M7.5 8.8h.01"/><path d="M16.5 8h.01"/></svg>',
                'killboard' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 18.5h16"/><path d="M7 18.5V13"/><path d="M12 18.5V6"/><path d="M17 18.5V9"/><path d="M5 6.5h3"/><path d="M10.5 3.5h3"/><path d="M16 5.5h3"/></svg>',
                'doctrines' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 6.5h15"/><path d="M4.5 12h15"/><path d="M4.5 17.5h15"/><path d="M7 6.5v11"/><path d="M12 12v5.5"/><path d="M17 6.5V12"/></svg>',
                'propaganda' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 15.5V8.2l10.8-2.2v11.7"/><path d="M15.3 8c2-.9 3.6-.8 4 0 .6 1.2-1 2.8-4 3.7"/><path d="M8.2 19.5a2.2 2.2 0 1 0 0-4.4 2.2 2.2 0 0 0 0 4.4"/></svg>',
            ];
        @endphp
        <aside class="sidebar" aria-label="Primary">
            <div class="sidebar-top">
                <a class="sidebar-icon sidebar-brand active" href="{{ route('site.home') }}">
                    <img src="{{ asset($site['brand']['icon_logo']) }}" alt="{{ $site['brand']['name'] }}">
                </a>
                @foreach($site['navigation'] as $item)
                    @continue($item['key'] === 'home')
                    <a href="{{ route($item['route']) }}"
                       class="rail-link {{ ($pageKey ?? null) === $item['key'] ? 'active' : '' }}"
                       title="{{ $item['label'] }}"
                       aria-label="{{ $item['label'] }}">
                        <span class="rail-icon">{!! $sidebarIcons[$item['key']] ?? '' !!}</span>
                    </a>
                @endforeach
            </div>
            <div class="sidebar-bottom">
                <div class="sidebar-label">Black Rabbits</div>
            </div>
        </aside>

        <div class="page-pane">
            <header class="topbar">
                <div class="topbar-inner">
                    <a class="brand" href="{{ route('site.home') }}">
                        <div class="brand-mark"><img src="{{ asset($site['brand']['icon_logo']) }}" alt="{{ $site['brand']['name'] }}"></div>
                        <div class="brand-copy">
                            <strong>{{ $site['brand']['name'] }}</strong>
                            <span>{{ $site['brand']['tagline'] }}</span>
                        </div>
                    </a>
                </div>
            </header>

            <main class="main">
                <div class="container">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
