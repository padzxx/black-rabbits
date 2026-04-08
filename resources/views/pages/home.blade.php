@extends('layouts.site')

@section('content')
    @php($home = $site['home'])
    @php($reasonLabels = ['Purpose', 'Principle', 'People'])
    <div class="minimal-home">
        <section class="hero-shell">
            <div class="hero-copy">
                <div class="hero-copy-main">
                    <h1>{{ $home['hero']['headline'] }}</h1>
                    <p class="hero-subheadline">{{ $home['hero']['subheadline'] }}</p>
                    <div class="hero-actions">
                        @foreach($home['hero']['actions'] as $action)
                            @php($href = isset($action['route']) ? route($action['route']) : ($action['url'] ?? '#'))
                            <a class="hero-link" href="{{ $href }}" @if(isset($action['url'])) target="_blank" rel="noreferrer" @endif>{{ $action['label'] }}</a>
                        @endforeach
                    </div>
                </div>
                <div class="hero-tail">{{ $home['hero']['eyebrow'] }}</div>
            </div>
            <div class="hero-stage">
                <img class="graffiti-rabbit" src="{{ asset('images/brand/guri.png') }}" alt="">
                <div class="hero-graffiti" aria-hidden="true">
                    <div class="graffiti-tag left">GILA goes brr!</div>
                    <div class="graffiti-tag right">
                        F#!K
                        <br>Caldari
                        <br>Navy
                    </div>
                </div>
                <div class="hero-scribbles" aria-hidden="true">
                    <div class="scribble-tag">Daint666</div>
                    <div class="scribble-tag">HarmlessOne</div>
                    <div class="scribble-tag">Guffor</div>
                    <div class="scribble-tag">Dxella</div>
                </div>
                <img class="hero-faction" src="{{ asset($site['brand']['secondary_mark']) }}" alt="Guristas mark">
            </div>
        </section>

        <section class="section">
            <div class="section-heading centered">
                <h2>Alliance Leadership</h2>
            </div>
            <div class="leadership-stage">
                <div class="leadership-columns">
                    @foreach($site['leadership']['members'] as $member)
                        <article class="leader-chip">
                            <div class="leader-portrait">
                                <img src="{{ $member['portrait'] }}" alt="{{ $member['name'] }}">
                            </div>
                            <h3>{{ $member['name'] }}</h3>
                            <div class="role">{{ $member['title'] }}</div>
                            <p class="content-copy">{{ $member['bio'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section">
            <div class="home-triad">
                @foreach($home['reasons'] as $reason)
                    <article class="home-note">
                        <div class="eyebrow">{{ $reasonLabels[$loop->index] ?? 'Reason' }}</div>
                        <h3>{{ $reason['title'] }}</h3>
                        <p class="content-copy">{{ $reason['copy'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

    </div>
@endsection
