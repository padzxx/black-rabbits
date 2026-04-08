@extends('layouts.site')

@push('styles')
    <style>
        .corp-page-head {
            display: block;
            padding: 18px 0 8px;
            border-top: 1px solid rgba(255,255,255,0.08);
            text-align: center;
        }
        .corp-page-head-copy {
            text-align: center;
        }
        .corp-page-kicker {
            color: #d8b7b5;
            font-size: 0.74rem;
            letter-spacing: 0.28em;
            text-transform: uppercase;
        }
        .corp-page-title {
            margin-top: 10px;
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: clamp(3.2rem, 7vw, 5.8rem);
            line-height: 0.88;
            letter-spacing: 0.04em;
        }
        .corp-page-copy {
            margin-top: 14px;
            max-width: 52rem;
            margin-left: auto;
            margin-right: auto;
        }
        .corp-page-mark {
            width: 96px;
            opacity: 0.84;
            filter:
                drop-shadow(0 16px 30px rgba(0,0,0,0.38))
                drop-shadow(0 0 14px rgba(179,24,31,0.12));
        }
        .corp-page-head > div:last-child {
            margin-top: 14px;
            display: flex;
            justify-content: center;
        }
        .corp-command-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 30px;
        }
        .corp-command-card {
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,0.08);
            text-align: center;
        }
        .corp-command-visuals {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            margin-bottom: 18px;
        }
        .corp-logo-badge {
            width: 112px;
            height: 112px;
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.12);
            background: linear-gradient(180deg, rgba(16,17,20,0.92), rgba(8,8,10,0.98));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 18px 30px rgba(0,0,0,0.24);
            overflow: hidden;
        }
        .corp-logo-badge img {
            width: 88px;
            height: 88px;
            object-fit: contain;
            display: block;
        }
        .ceo-portrait-badge {
            width: 132px;
            height: 132px;
            border-radius: 50%;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.12);
            background: radial-gradient(circle at 50% 20%, rgba(179,24,31,0.16), rgba(8,8,10,0.96));
            box-shadow: 0 24px 38px rgba(0,0,0,0.32);
            flex: 0 0 auto;
        }
        .ceo-portrait-badge img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .corp-command-card h3 {
            margin-top: 0;
        }
        .corp-command-name {
            margin-top: 10px;
            color: #f3efe8;
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: 2rem;
            letter-spacing: 0.04em;
        }
        .corp-command-copy {
            margin-top: 12px;
            max-width: 42rem;
            margin-left: auto;
            margin-right: auto;
        }
        .corp-command-copy.rich-text {
            white-space: pre-line;
        }
        @media (max-width: 900px) {
            .corp-page-head {
                grid-template-columns: 1fr;
            }
            .corp-command-grid {
                grid-template-columns: 1fr;
            }
            .corp-command-visuals {
                flex-wrap: wrap;
            }
        }
    </style>
@endpush

@section('content')
    @php($page = $site['corporations_page'])
    <section class="section">
        <div class="corp-page-head">
            <div class="corp-page-head-copy">
                <div class="corp-page-kicker">Alliance Corporations</div>
                <h1 class="corp-page-title">Choose Your Corporation</h1>
            </div>
            <div>
                <img class="corp-page-mark" src="{{ asset($site['brand']['icon_logo']) }}" alt="{{ $site['brand']['name'] }}">
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-heading centered">
            <div class="eyebrow">Corporation Command</div>
            <h2>CEO Profiles</h2>
        </div>
        <div class="corp-command-grid">
            @foreach($site['corporations'] as $corporation)
                <article class="corp-command-card">
                    <div class="corp-command-visuals">
                        <div class="corp-logo-badge">
                            <img src="{{ $corporation['logo'] }}" alt="{{ $corporation['name'] }} logo">
                        </div>
                        <div class="ceo-portrait-badge">
                            <img src="{{ Str::startsWith($corporation['ceo']['portrait'], ['http://', 'https://']) ? $corporation['ceo']['portrait'] : asset($corporation['ceo']['portrait']) }}" alt="{{ $corporation['ceo']['name'] }}">
                        </div>
                    </div>
                    <div class="role-kicker">{{ $corporation['name'] }}</div>
                    <div class="corp-command-name">{{ $corporation['ceo']['name'] }}</div>
                    <div class="role">{{ $corporation['ceo']['title'] }}</div>
                    <div class="content-copy corp-command-copy rich-text">{{ $corporation['ceo']['bio'] }}</div>
                    <p class="content-copy corp-command-copy">{{ $corporation['brief'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="grid-2">
            <article class="content-tile">
                <div class="eyebrow">Which One Fits You?</div>
                <h3>Pick The Lane That Matches How You Fight</h3>
                <p class="content-copy">{{ $page['fit_copy'] }}</p>
            </article>
            <article class="content-tile list-panel">
                <div class="eyebrow">What We Expect</div>
                <h3>Standards Matter</h3>
                <ul>
                    @foreach($page['expectations'] as $expectation)
                        <li>{{ $expectation }}</li>
                    @endforeach
                </ul>
            </article>
        </div>
    </section>
@endsection
