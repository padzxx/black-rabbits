@extends('layouts.site')

@push('styles')
    <style>
        .killboard-shell {
            display: grid;
            gap: 22px;
        }
        .killboard-topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
        }
        .killboard-title h1 {
            margin-top: 10px;
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: clamp(2.4rem, 4.5vw, 4rem);
            line-height: 0.9;
            letter-spacing: 0.04em;
        }
        .killboard-title p {
            margin-top: 12px;
            max-width: 44rem;
            color: var(--muted);
            line-height: 1.6;
        }
        .killboard-corner-logo {
            width: clamp(88px, 11vw, 140px);
            opacity: 0.9;
            filter:
                drop-shadow(0 20px 34px rgba(0,0,0,0.42))
                drop-shadow(0 0 18px rgba(179,24,31,0.14));
        }
        .killboard-corner-logo-wrap {
            flex: 0 0 auto;
        }
        .killboard-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .killboard-note {
            color: #d8b7b5;
            font-size: 0.75rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }
        .killboard-link {
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.03);
            padding: 10px 14px;
            color: #ddd5cb;
            font-size: 0.74rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .stats-band {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }
        .stat-card {
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.08);
            background:
                linear-gradient(180deg, rgba(11,12,15,0.96), rgba(4,5,7,0.98)),
                linear-gradient(135deg, rgba(179,24,31,0.08), rgba(186,132,32,0.02));
            padding: 22px 22px 20px;
            box-shadow: 0 18px 48px rgba(0,0,0,0.28);
        }
        .stat-label {
            color: #d8b7b5;
            font-size: 0.72rem;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }
        .stat-value {
            margin-top: 12px;
            color: #f3efe8;
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: clamp(2.3rem, 4vw, 3.4rem);
            line-height: 0.95;
            letter-spacing: 0.03em;
        }
        .stat-copy {
            margin-top: 10px;
            color: var(--muted);
            line-height: 1.65;
        }
        .killboard-table-wrap,
        .killboard-empty {
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.08);
            background: linear-gradient(180deg, rgba(9,10,12,0.88), rgba(4,4,5,0.96));
            box-shadow: var(--shadow);
        }
        .killboard-strip {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 18px;
        }
        .killboard-strip-card {
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.08);
            background:
                linear-gradient(180deg, rgba(248,244,238,0.035), rgba(248,244,238,0.01)),
                linear-gradient(180deg, rgba(14,15,18,0.98), rgba(6,6,8,1));
            padding: 14px 14px 12px;
            min-height: 320px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 18px 36px rgba(0,0,0,0.24);
        }
        .killboard-strip-rank {
            color: #d8b7b5;
            font-size: 0.7rem;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            text-align: center;
        }
        .killboard-strip-ship {
            margin-top: 6px;
            color: #f3efe8;
            font-weight: 700;
            font-size: 1.05rem;
            text-align: center;
            min-height: 2.4em;
        }
        .killboard-strip-location {
            margin-top: 8px;
            color: #f0e1d8;
            font-size: 0.78rem;
            line-height: 1.35;
            text-align: center;
        }
        .killboard-strip-location .kill-security {
            color: #ff8d88;
            font-weight: 700;
        }
        .killboard-strip-frame {
            margin-top: 10px;
            height: 144px;
            border: 1px solid rgba(255,255,255,0.12);
            background:
                radial-gradient(circle at 50% 30%, rgba(255,255,255,0.08), transparent 56%),
                linear-gradient(180deg, rgba(255,255,255,0.05), rgba(255,255,255,0.015));
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .killboard-strip-frame::after {
            content: "";
            position: absolute;
            inset: 0;
            border: 1px solid rgba(255,255,255,0.05);
            pointer-events: none;
        }
        .killboard-strip-image {
            width: 138px;
            height: 138px;
            object-fit: contain;
            opacity: 0.95;
            filter: drop-shadow(0 14px 18px rgba(0,0,0,0.45));
        }
        .killboard-strip-alliance {
            margin-top: 10px;
            color: #efe1d7;
            line-height: 1.35;
            text-align: center;
            min-height: 2.7em;
        }
        .killboard-strip-value {
            margin-top: auto;
            padding-top: 10px;
            color: #fff5ec;
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: 2.35rem;
            line-height: 0.95;
            text-align: center;
            text-shadow: 0 0 18px rgba(179,24,31,0.18);
        }
        .killboard-strip-action {
            margin-top: 8px;
            display: flex;
            justify-content: center;
        }
        .killboard-table-wrap {
            overflow: hidden;
        }
        .killboard-table-head {
            padding: 24px 24px 0;
        }
        .killboard-table-title {
            font-family: "Bebas Neue", Impact, sans-serif;
            letter-spacing: 0.05em;
            font-size: 2rem;
        }
        .killboard-table-sub {
            color: var(--muted);
            line-height: 1.7;
        }
        .killboard-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }
        .killboard-table th,
        .killboard-table td {
            padding: 16px 24px;
            text-align: left;
            border-top: 1px solid rgba(255,255,255,0.08);
            vertical-align: top;
        }
        .killboard-table th {
            color: #d8b7b5;
            font-size: 0.72rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            font-weight: 700;
        }
        .killboard-table td {
            color: #efe1d7;
            line-height: 1.55;
        }
        .killboard-table a {
            color: inherit;
        }
        .killboard-table tr:hover td {
            background: rgba(255,255,255,0.02);
        }
        .killboard-empty {
            padding: 28px;
            color: var(--muted);
        }
        .killboard-status {
            color: #d8b7b5;
            font-size: 0.72rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }
        .kill-cell-title {
            display: block;
            color: #f3efe8;
            font-weight: 700;
        }
        .kill-cell-sub {
            display: block;
            color: var(--muted);
            margin-top: 4px;
        }
        .kill-ship-cell,
        .kill-victim-cell,
        .kill-affiliation-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .kill-ship-thumb,
        .kill-victim-thumb {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.03);
            object-fit: cover;
            flex: 0 0 auto;
        }
        .kill-affiliation-logos {
            display: flex;
            gap: 6px;
            flex: 0 0 auto;
        }
        .kill-affiliation-logos img {
            width: 26px;
            height: 26px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.03);
        }
        .kill-security {
            color: #d8b7b5;
        }
        .kill-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .kill-chip {
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.04);
            padding: 6px 10px;
            color: #ddd5cb;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        .kill-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #f3efe8;
            font-size: 0.78rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }
        @media (max-width: 1200px) {
            .stats-band,
            .killboard-strip {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 900px) {
            .stats-band,
            .killboard-strip {
                grid-template-columns: 1fr;
            }
            .killboard-topbar {
                flex-direction: column;
            }
            .killboard-table,
            .killboard-table tbody,
            .killboard-table tr,
            .killboard-table td {
                display: block;
                width: 100%;
            }
            .killboard-table thead {
                display: none;
            }
            .killboard-table tr {
                border-top: 1px solid rgba(255,255,255,0.08);
                padding: 8px 0;
            }
            .killboard-table td {
                border-top: 0;
                padding: 10px 24px;
            }
            .killboard-table td::before {
                content: attr(data-label);
                display: block;
                color: #d8b7b5;
                font-size: 0.68rem;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                margin-bottom: 4px;
            }
        }
    </style>
@endpush

@section('content')
    @php($killboard = $site['killboard'])
    @php($initialPayload = $killboardPayload ?? null)
    <div class="killboard-shell" data-killboard-root
        data-feed-url="{{ route('site.killboard.feed') }}"
        data-zkill-url="{{ $killboard['zkill_url'] }}">
        <section class="killboard-topbar">
            <div class="killboard-title">
                <div class="eyebrow">Alliance Killboard</div>
                <h1>{{ $killboard['headline'] }}</h1>
                <p>{{ $killboard['copy'] }}</p>
            </div>
            <div class="killboard-corner-logo-wrap">
                <img class="killboard-corner-logo" src="{{ asset($site['brand']['primary_logo']) }}" alt="{{ $site['brand']['name'] }}">
            </div>
        </section>

        <section class="killboard-toolbar">
            <div class="killboard-note" data-killboard-status>Loading live alliance killmail feed...</div>
            <a class="killboard-link" href="{{ $killboard['zkill_url'] }}" target="_blank" rel="noreferrer">Open zKillboard</a>
        </section>

        <section class="stats-band" data-killboard-stats>
            <article class="stat-card">
                <div class="stat-label">{{ $killboard['featured_days'] }}-Day Kills</div>
                <div class="stat-value">...</div>
                <div class="stat-copy">Alliance-wide kills from the last {{ $killboard['featured_days'] }} days.</div>
            </article>
            <article class="stat-card">
                <div class="stat-label">Destroyed Value</div>
                <div class="stat-value">...</div>
                <div class="stat-copy">Combined ISK value from the last {{ $killboard['featured_days'] }} days.</div>
            </article>
            <article class="stat-card">
                <div class="stat-label">Average Kill</div>
                <div class="stat-value">...</div>
                <div class="stat-copy">Average value per alliance killmail in that {{ $killboard['featured_days'] }}-day window.</div>
            </article>
            <article class="stat-card">
                <div class="stat-label">Top Kill</div>
                <div class="stat-value">...</div>
                <div class="stat-copy">Highest-value kill from the last {{ $killboard['featured_days'] }} days.</div>
            </article>
        </section>

        <section class="section">
            <div class="section-heading">
                <div class="eyebrow">Most Expensive Kills Past {{ $killboard['featured_days'] }} Days</div>
            </div>
            <div class="killboard-strip" data-featured-kills></div>
        </section>

        <section class="section">
            <div class="killboard-table-wrap">
                <div class="killboard-table-head">
                    <div>
                        <div class="eyebrow">{{ $killboard['featured_days'] }}-Day Kill Feed</div>
                        <div class="killboard-table-title">Past {{ $killboard['featured_days'] }} Days</div>
                        <p class="killboard-table-sub">Alliance-wide kills from zKillboard and ESI across the last {{ $killboard['featured_days'] }} days.</p>
                    </div>
                </div>
                <table class="killboard-table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Ship</th>
                            <th>Victim</th>
                            <th>Affiliation</th>
                            <th>Location</th>
                            <th>#</th>
                            <th>Value</th>
                            <th>Kill</th>
                        </tr>
                    </thead>
                    <tbody data-recent-kills></tbody>
                </table>
            </div>
        </section>
    </div>
    <script id="killboard-initial-payload" type="application/json">@json($initialPayload)</script>
@endsection

@push('scripts')
    <script>
        (() => {
            const root = document.querySelector('[data-killboard-root]');

            if (!root) {
                return;
            }

            const statusNode = root.querySelector('[data-killboard-status]');
            const statsNode = root.querySelector('[data-killboard-stats]');
            const featuredNode = root.querySelector('[data-featured-kills]');
            const recentNode = root.querySelector('[data-recent-kills]');
            const feedUrl = root.dataset.feedUrl;
            const zkillUrl = root.dataset.zkillUrl;
            const initialPayloadNode = document.getElementById('killboard-initial-payload');

            const setStatus = (message) => {
                if (statusNode) {
                    statusNode.textContent = message;
                }
            };

            const formatIsk = (value) => {
                if (!Number.isFinite(value)) {
                    return 'Unknown value';
                }

                if (value >= 1_000_000_000) {
                    return `${(value / 1_000_000_000).toFixed(value >= 10_000_000_000 ? 1 : 2)} B ISK`;
                }

                if (value >= 1_000_000) {
                    return `${(value / 1_000_000).toFixed(value >= 100_000_000 ? 0 : 1)} M ISK`;
                }

                return `${Math.round(value).toLocaleString()} ISK`;
            };

            const formatTime = (value) => {
                if (!value) {
                    return 'Unknown';
                }

                const date = new Date(value);

                return new Intl.DateTimeFormat('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                    timeZone: 'Europe/London',
                }).format(date);
            };

            const securityClass = (value) => {
                if (!Number.isFinite(value)) {
                    return '';
                }

                if (value >= 0.5) {
                    return 'high';
                }

                if (value > 0.0) {
                    return 'low';
                }

                return 'null';
            };

            const escapeHtml = (value) => String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#39;');

            const fetchFeed = async () => {
                const response = await fetch(feedUrl, {
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Killboard feed request failed (${response.status})`);
                }

                return response.json();
            };

            const readInitialPayload = () => {
                if (!initialPayloadNode) {
                    return null;
                }

                try {
                    return JSON.parse(initialPayloadNode.textContent || 'null');
                } catch (error) {
                    console.error(error);

                    return null;
                }
            };

            const renderStats = (stats) => {
                if (!statsNode) {
                    return;
                }

                statsNode.innerHTML = `
                    <article class="stat-card">
                        <div class="stat-label">${escapeHtml(`${Number(stats.window_days ?? 30)}-Day Kills`)}</div>
                        <div class="stat-value">${escapeHtml(Number(stats.recent_kills ?? 0).toLocaleString())}</div>
                        <div class="stat-copy">Alliance-wide kills from the last ${escapeHtml(Number(stats.window_days ?? 30).toLocaleString())} days.</div>
                    </article>
                    <article class="stat-card">
                        <div class="stat-label">Destroyed Value</div>
                        <div class="stat-value">${escapeHtml(formatIsk(Number(stats.destroyed_value ?? 0)))}</div>
                        <div class="stat-copy">Combined ISK value from the last ${escapeHtml(Number(stats.window_days ?? 30).toLocaleString())} days.</div>
                    </article>
                    <article class="stat-card">
                        <div class="stat-label">Average Kill</div>
                        <div class="stat-value">${escapeHtml(formatIsk(Number(stats.average_kill ?? 0)))}</div>
                        <div class="stat-copy">Average value per alliance killmail in that ${escapeHtml(Number(stats.window_days ?? 30).toLocaleString())}-day window.</div>
                    </article>
                    <article class="stat-card">
                        <div class="stat-label">Top Kill</div>
                        <div class="stat-value">${escapeHtml(formatIsk(Number(stats.top_kill_value ?? 0)))}</div>
                        <div class="stat-copy">Highest-value kill from the last ${escapeHtml(Number(stats.window_days ?? 30).toLocaleString())} days.</div>
                    </article>
                `;
            };

            const renderFeatured = (kills) => {
                if (!kills.length) {
                    featuredNode.innerHTML = `<div class="killboard-empty">No high-value kills were available in the current feed.</div>`;

                    return;
                }

                featuredNode.innerHTML = kills.map((kill) => `
                    <article class="killboard-strip-card">
                        <div class="killboard-strip-rank">Top ${escapeHtml(kill.position ?? '')}</div>
                        <div class="killboard-strip-ship">${escapeHtml(kill.ship_name ?? 'Unknown hull')}</div>
                        <div class="killboard-strip-location">
                            ${escapeHtml(kill.system_name ?? 'Unknown system')}
                            ${kill.security_status !== null && kill.security_status !== undefined ? `<span class="kill-security">${escapeHtml(Number(kill.security_status).toFixed(1))}</span>` : ''}
                            ${kill.region_name ? `(${escapeHtml(kill.region_name)})` : ''}
                        </div>
                        <div class="killboard-strip-frame">
                            ${kill.ship_image ? `<img class="killboard-strip-image" src="${escapeHtml(kill.ship_image)}" alt="${escapeHtml(kill.ship_name ?? 'Ship')}">` : ''}
                        </div>
                        <div class="killboard-strip-alliance">${escapeHtml(kill.alliance_name ?? kill.corporation_name ?? 'Unknown affiliation')}</div>
                        <div class="killboard-strip-value">${escapeHtml(formatIsk(Number(kill.total_value ?? 0)))}</div>
                        <div class="killboard-strip-action">
                            <a class="kill-link" href="${escapeHtml(kill.kill_url ?? '#')}" target="_blank" rel="noreferrer">View Kill</a>
                        </div>
                    </article>
                `).join('');
            };

            const renderRecent = (kills) => {
                if (!kills.length) {
                    recentNode.innerHTML = `<tr><td colspan="8">No recent kills were available in the current feed.</td></tr>`;

                    return;
                }

                recentNode.innerHTML = kills.map((kill) => `
                    <tr>
                        <td data-label="Time">
                            <span class="kill-cell-title">${escapeHtml(formatTime(kill.killmail_time))}</span>
                            <span class="kill-cell-sub">${escapeHtml(formatIsk(Number(kill.total_value ?? 0)))}</span>
                        </td>
                        <td data-label="Ship">
                            <div class="kill-ship-cell">
                                ${kill.ship_image ? `<img class="kill-ship-thumb" src="${escapeHtml(kill.ship_image)}" alt="${escapeHtml(kill.ship_name ?? 'Ship')}">` : ''}
                                <div>
                                    <span class="kill-cell-title">${escapeHtml(kill.ship_name ?? 'Unknown hull')}</span>
                                    <span class="kill-cell-sub">Kill #${escapeHtml(kill.killmail_id ?? 'Unknown')}</span>
                                </div>
                            </div>
                        </td>
                        <td data-label="Victim">
                            <div class="kill-victim-cell">
                                ${kill.victim_portrait ? `<img class="kill-victim-thumb" src="${escapeHtml(kill.victim_portrait)}" alt="${escapeHtml(kill.victim_name ?? 'Victim')}">` : ''}
                                <div>
                                    <span class="kill-cell-title">${escapeHtml(kill.victim_name ?? 'Unknown victim')}</span>
                                    <span class="kill-cell-sub">${escapeHtml(kill.ship_name ?? 'Unknown hull')}</span>
                                </div>
                            </div>
                        </td>
                        <td data-label="Affiliation">
                            <div class="kill-affiliation-cell">
                                <div class="kill-affiliation-logos">
                                    ${kill.corporation_logo ? `<img src="${escapeHtml(kill.corporation_logo)}" alt="${escapeHtml(kill.corporation_name ?? 'Corporation')}">` : ''}
                                    ${kill.alliance_logo ? `<img src="${escapeHtml(kill.alliance_logo)}" alt="${escapeHtml(kill.alliance_name ?? 'Alliance')}">` : ''}
                                </div>
                                <div>
                                    <span class="kill-cell-title">${escapeHtml(kill.corporation_name ?? 'Unknown corporation')}</span>
                                    <span class="kill-cell-sub">${escapeHtml(kill.alliance_name ?? '')}</span>
                                </div>
                            </div>
                        </td>
                        <td data-label="Location">
                            <span class="kill-cell-title">
                                ${escapeHtml(kill.system_name ?? 'Unknown system')}
                                ${kill.security_status !== null && kill.security_status !== undefined ? `<span class="kill-security">${escapeHtml(Number(kill.security_status).toFixed(1))}</span>` : ''}
                            </span>
                            <span class="kill-cell-sub">${escapeHtml(kill.region_name ?? '')}</span>
                        </td>
                        <td data-label="#">
                            <span class="kill-cell-title">${escapeHtml(Number(kill.attackers ?? 0).toLocaleString())}</span>
                        </td>
                        <td data-label="Value">
                            <span class="kill-cell-title">${escapeHtml(formatIsk(Number(kill.total_value ?? 0)))}</span>
                            <div class="kill-chip-row">
                                ${(Array.isArray(kill.labels) && kill.labels.length ? kill.labels : []).map((label) => `
                                    <span class="kill-chip">${escapeHtml(label)}</span>
                                `).join('')}
                            </div>
                        </td>
                        <td data-label="Kill">
                            <a class="kill-link" href="${escapeHtml(kill.kill_url ?? '#')}" target="_blank" rel="noreferrer">View Kill</a>
                        </td>
                    </tr>
                `).join('');
            };

            const renderError = (message) => {
                if (statsNode) {
                    statsNode.innerHTML = `<article class="killboard-empty">${escapeHtml(message)}</article>`;
                }
                featuredNode.innerHTML = `<div class="killboard-empty">${escapeHtml(message)}</div>`;
                recentNode.innerHTML = `<tr><td colspan="8">${escapeHtml(message)}</td></tr>`;
            };

            const init = async () => {
                const initialPayload = readInitialPayload();

                if (initialPayload) {
                    renderStats(initialPayload.stats ?? {});
                    renderFeatured(initialPayload.featured ?? []);
                    renderRecent(initialPayload.recent ?? []);
                    setStatus(initialPayload.status ?? 'Live from zKillboard.');

                    return;
                }

                try {
                    const payload = await fetchFeed();

                    renderStats(payload.stats ?? {});
                    renderFeatured(payload.featured ?? []);
                    renderRecent(payload.recent ?? []);
                    setStatus(payload.status ?? 'Live from zKillboard.');
                } catch (error) {
                    renderError(`Killboard feed is unavailable right now. Try again shortly or open ${zkillUrl}.`);
                    setStatus('Killboard feed unavailable.');
                    console.error(error);
                }
            };

            init();
        })();
    </script>
@endpush
