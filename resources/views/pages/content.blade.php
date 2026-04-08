@extends('layouts.site')

@push('styles')
    <style>
        .story-flow {
            display: flex;
            justify-content: center;
        }
        .story-hero {
            padding: 28px 32px;
        }
        .content-hero.story-hero h1 {
            margin-top: 8px;
            font-size: clamp(2rem, 3.1vw, 3rem) !important;
            line-height: 0.92;
            letter-spacing: 0.02em;
            max-width: 6ch !important;
        }
        .story-hero .content-logo-stage {
            align-items: flex-start;
            justify-content: flex-end;
            padding: 0 8px 0 18px;
        }
        .story-hero .content-logo-stage img {
            width: min(100%, 360px);
            max-height: 320px;
            opacity: 0.82;
        }
        .story-card {
            width: min(100%, 860px);
            text-align: center;
        }
        .story-card .content-copy {
            white-space: pre-line;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
@endpush

@section('content')
    @php($subnav = $site['sub_navigation'][$contentPage['nav_key']] ?? [])
    @php($isStoryPage = ($contentPage['title'] ?? null) === 'Story')
    <section class="content-hero {{ $isStoryPage ? 'story-hero' : '' }}">
        <div class="content-intro">
            <div>
                @if($isStoryPage)
                    <div class="eyebrow">Story</div>
                    <h1>Where It Started</h1>
                    <p class="content-copy">Black Rabbits was founded in YC125 by Roman X, known as The Rabbit, alongside Vicious D, known as Fatal.</p>
                @else
                    <div class="eyebrow">{{ $contentPage['eyebrow'] ?? $contentPage['title'] }}</div>
                    <h1>{{ $contentPage['headline'] }}</h1>
                    <p class="content-copy">{{ $contentPage['intro'] }}</p>
                @endif
                @if(!empty($subnav))
                    <div class="subnav">
                        @foreach($subnav as $item)
                            <a href="{{ route($item['route']) }}" class="{{ url()->current() === route($item['route']) ? 'active' : '' }}">{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="content-logo-stage">
                <img src="{{ asset($site['brand']['primary_logo']) }}" alt="{{ $site['brand']['name'] }}">
            </div>
        </div>
        <div class="content-meta">
            <div>
                @if($isStoryPage)
                    <div class="highlight-row">
                        <span class="highlight-pill">YC125</span>
                        <span class="highlight-pill">Guristas Identity</span>
                    </div>
                @elseif(!empty($contentPage['highlights']))
                    <div class="highlight-row">
                        @foreach($contentPage['highlights'] as $highlight)
                            <span class="highlight-pill">{{ $highlight }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
            <aside class="support-panel">
                @if($isStoryPage)
                    <div class="eyebrow">Initial Expansion</div>
                    <h3>Venal</h3>
                    <p class="content-copy">Following formation, Black Rabbits established forward positions in Venal - 6NJ8-V and Y-4CFK.</p>
                @else
                    <div class="eyebrow">{{ $contentPage['title'] }}</div>
                    <h3>{{ $contentPage['support_title'] ?? 'Direction' }}</h3>
                    <p class="content-copy">{{ $contentPage['support_copy'] ?? 'This page is part of the wider Black Rabbits public identity build.' }}</p>
                @endif
            </aside>
        </div>
    </section>

    <section class="section">
        @if($isStoryPage)
            <div class="story-flow">
                <article class="content-tile story-card">
                    <div class="tile-label">Story</div>
                    <h3 style="margin-top:10px;">Where It Started</h3>
                    <div class="content-copy">Black Rabbits was founded in YC125 by Roman X, known as The Rabbit, alongside Vicious D, known as Fatal.

Fatal lost control. He was removed from the organisation.

It formed in the lawless space between Caldari and Gallente territory with one objective:
become the #1 Guristas Special Forces.

Like the Guristas Pirates, Black Rabbits adopted the same identity - "naughty people", "troublemakers".
Not as a joke, but as intent.


INITIAL EXPANSION

Following formation, Black Rabbits established forward positions in Venal - 6NJ8-V and Y-4CFK.

In Y-4CFK, contact was made with a Guristas Captain during a violent trade engagement.
The encounter ended at the table, not in retreat.

Impressed by his combat performance, the Captain was brought into the organisation.

He is now known as Johny Quango - CEO of Black Rabbits.


RECRUITMENT &amp; CONTROL

During this phase, Roman X identified and secured high-value Caldari pilots operating in the region.

Selection was deliberate.
Only capability mattered.

Among them was Ronat - a recognised top-tier Caldari pilot.
He was brought in and now serves as Alliance Executor.

Black Rabbits did not recruit broadly.
It absorbed strength and removed weakness.</div>
                </article>
            </div>
        @else
            <div class="content-grid">
                @foreach($contentPage['sections'] as $section)
                    <article class="content-tile">
                        <div class="tile-label">{{ $contentPage['title'] }}</div>
                        <h3 style="margin-top:10px;">{{ $section['title'] }}</h3>
                        <p class="content-copy">{{ $section['copy'] }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
