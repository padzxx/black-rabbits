@extends('layouts.site')

@push('styles')
    <style>
        .propaganda-shell {
            display: grid;
            gap: 24px;
        }
        .propaganda-hero {
            position: relative;
            overflow: hidden;
            border-radius: 30px;
            border: 1px solid rgba(255,255,255,0.08);
            background:
                radial-gradient(circle at 12% 10%, rgba(255,255,255,0.07), transparent 16%),
                radial-gradient(circle at 78% 8%, rgba(179,24,31,0.28), transparent 20%),
                linear-gradient(180deg, rgba(33,8,9,0.96), rgba(6,6,8,0.98));
            box-shadow: var(--shadow);
            padding: 28px 28px 24px;
        }
        .propaganda-hero-inner {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 150px;
            gap: 18px;
            align-items: start;
        }
        .propaganda-hero h1 {
            margin-top: 10px;
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: clamp(2.6rem, 4.8vw, 4.8rem);
            line-height: 0.9;
            letter-spacing: 0.04em;
        }
        .propaganda-hero-copy {
            margin-top: 12px;
            max-width: 54rem;
            color: #e4d0c0;
            font-size: 1.05rem;
            line-height: 1.7;
        }
        .propaganda-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
        }
        .propaganda-meta-pill {
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.04);
            padding: 10px 14px;
            color: #efe1d7;
            font-size: 0.74rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }
        .propaganda-mark {
            width: min(100%, 130px);
            justify-self: end;
            opacity: 0.9;
            filter:
                drop-shadow(0 22px 40px rgba(0,0,0,0.46))
                drop-shadow(0 0 18px rgba(179,24,31,0.16));
        }
        .propaganda-series {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.08);
            background:
                radial-gradient(circle at 82% 8%, rgba(179,24,31,0.22), transparent 19%),
                linear-gradient(180deg, rgba(28,7,8,0.94), rgba(5,5,7,0.98));
            box-shadow: var(--shadow);
            padding: 22px 0 20px 22px;
        }
        .propaganda-series::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 100%;
            background: linear-gradient(90deg, rgba(6,6,8,0), rgba(6,6,8,0.92));
            pointer-events: none;
        }
        .propaganda-series-head {
            position: relative;
            z-index: 1;
            padding-right: 22px;
        }
        .propaganda-series-toolbar {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 18px;
        }
        .propaganda-series-title {
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: clamp(2rem, 4vw, 3.4rem);
            line-height: 0.92;
            letter-spacing: 0.04em;
        }
        .propaganda-series-copy {
            margin-top: 10px;
            max-width: 46rem;
            color: #e0c9b8;
            font-size: 1rem;
            line-height: 1.65;
        }
        .propaganda-series-controls {
            display: flex;
            gap: 10px;
            flex: 0 0 auto;
        }
        .propaganda-arrow {
            width: 48px;
            height: 48px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.04);
            color: #f4ede6;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 160ms ease, border-color 160ms ease, transform 160ms ease;
        }
        .propaganda-arrow:hover {
            background: rgba(179,24,31,0.16);
            border-color: rgba(179,24,31,0.36);
            transform: translateY(-1px);
        }
        .propaganda-arrow svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
        }
        .propaganda-carousel {
            position: relative;
            z-index: 1;
            margin-top: 20px;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 0 22px 8px 0;
            scroll-snap-type: x proximity;
            scrollbar-width: none;
        }
        .propaganda-carousel::-webkit-scrollbar {
            display: none;
        }
        .propaganda-track {
            display: flex;
            gap: 10px;
            min-width: max-content;
        }
        .propaganda-card {
            width: 246px;
            scroll-snap-align: start;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.08);
            background: #120f10;
            box-shadow: 0 18px 32px rgba(0,0,0,0.28);
        }
        .propaganda-card-media {
            position: relative;
            height: 356px;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0)),
                linear-gradient(180deg, rgba(31,25,23,0.18), rgba(10,10,10,0.9));
        }
        .propaganda-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .propaganda-card-overlay {
            position: absolute;
            inset: auto 0 0 0;
            padding: 10px 12px 12px;
            background: linear-gradient(180deg, rgba(0,0,0,0), rgba(0,0,0,0.88) 40%, rgba(0,0,0,0.97));
        }
        .propaganda-card-date {
            color: #ecd7c4;
            font-size: 0.72rem;
            line-height: 1.35;
        }
        .propaganda-card-title {
            margin-top: 6px;
            color: #fff5ec;
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: 1.45rem;
            line-height: 0.96;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }
        .propaganda-card-body {
            display: grid;
            gap: 10px;
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,0.05);
            background: linear-gradient(180deg, rgba(20,18,19,0.96), rgba(8,8,10,1));
        }
        .propaganda-card-tag {
            color: #d8b7b5;
            font-size: 0.66rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }
        .propaganda-card-copy {
            color: #d9c6bb;
            line-height: 1.55;
        }
        .propaganda-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
            padding-right: 22px;
        }
        .propaganda-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: rgba(255,255,255,0.28);
        }
        .propaganda-dot.is-active {
            background: #e8c76c;
        }
        @media (max-width: 900px) {
            .propaganda-hero-inner {
                grid-template-columns: 1fr;
            }
            .propaganda-mark {
                justify-self: start;
            }
            .propaganda-series-toolbar {
                align-items: start;
                flex-direction: column;
            }
            .propaganda-series {
                padding-left: 16px;
            }
            .propaganda-card {
                width: 218px;
            }
            .propaganda-card-media {
                height: 320px;
            }
        }
    </style>
@endpush

@section('content')
    @php($archive = $site['propaganda_archive'])
    @php($series = $archive['series'] ?? [])
    @php($itemCount = collect($series)->sum(fn ($group) => count($group['items'] ?? [])))

    <div class="propaganda-shell">
        <section class="propaganda-hero">
            <div class="propaganda-hero-inner">
                <div>
                    <div class="eyebrow">Alliance Propaganda</div>
                    <h1>{{ $archive['headline'] ?? 'Propaganda' }}</h1>
                    <p class="propaganda-hero-copy">{{ $archive['copy'] ?? '' }}</p>
                    <div class="propaganda-meta">
                        <span class="propaganda-meta-pill">{{ number_format($itemCount) }} pieces</span>
                        <span class="propaganda-meta-pill">{{ count($series) }} series</span>
                        <span class="propaganda-meta-pill">Bulletins + posters</span>
                    </div>
                </div>
                <img class="propaganda-mark" src="{{ asset($site['brand']['primary_logo']) }}" alt="{{ $site['brand']['name'] }}">
            </div>
        </section>

        @foreach($series as $group)
            <section class="propaganda-series">
                <div class="propaganda-series-head">
                    <div class="propaganda-series-toolbar">
                        <div>
                            <div class="propaganda-series-title">{{ $group['name'] }}</div>
                            <div class="propaganda-series-copy">{{ $group['copy'] }}</div>
                        </div>
                        <div class="propaganda-series-controls">
                            <button class="propaganda-arrow" type="button" data-prop-left aria-label="Scroll left">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 5 8 12l6.5 7"/></svg>
                            </button>
                            <button class="propaganda-arrow" type="button" data-prop-right aria-label="Scroll right">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9.5 5 6.5 7-6.5 7"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="propaganda-carousel" data-prop-carousel>
                    <div class="propaganda-track">
                        @foreach(($group['items'] ?? []) as $item)
                            <article class="propaganda-card">
                                <div class="propaganda-card-media">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
                                    <div class="propaganda-card-overlay">
                                        <div class="propaganda-card-date">{{ $item['date'] }}</div>
                                        <div class="propaganda-card-title">{{ $item['title'] }}</div>
                                    </div>
                                </div>
                                <div class="propaganda-card-body">
                                    <div class="propaganda-card-tag">{{ $item['tag'] }}</div>
                                    <div class="propaganda-card-copy">{{ $item['blurb'] }}</div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="propaganda-dots" aria-hidden="true">
                    <span class="propaganda-dot is-active"></span>
                    <span class="propaganda-dot"></span>
                    <span class="propaganda-dot"></span>
                </div>
            </section>
        @endforeach
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            document.querySelectorAll('.propaganda-series').forEach((series) => {
                const carousel = series.querySelector('[data-prop-carousel]');
                const leftButton = series.querySelector('[data-prop-left]');
                const rightButton = series.querySelector('[data-prop-right]');

                if (!carousel || !leftButton || !rightButton) {
                    return;
                }

                const step = () => Math.max(260, Math.round(carousel.clientWidth * 0.72));

                leftButton.addEventListener('click', () => {
                    carousel.scrollBy({ left: -step(), behavior: 'smooth' });
                });

                rightButton.addEventListener('click', () => {
                    carousel.scrollBy({ left: step(), behavior: 'smooth' });
                });
            });
        })();
    </script>
@endpush
