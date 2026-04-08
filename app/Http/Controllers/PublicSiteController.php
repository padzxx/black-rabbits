<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Throwable;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', $this->baseData([
            'pageTitle' => 'Black Rabbits',
            'metaTitle' => 'Black Rabbits | Guristas Special Forces',
            'metaDescription' => 'Black Rabbits is a Guristas-aligned combat community built around piracy, insurgency, and disciplined chaos.',
            'pageKey' => 'home',
        ]));
    }

    public function story(): View
    {
        return $this->contentPage('story');
    }

    public function corporations(): View
    {
        return view('pages.corporations', $this->baseData([
            'pageTitle' => 'Corporations',
            'metaTitle' => 'Corporations | Black Rabbits',
            'pageKey' => 'corporations',
        ]));
    }

    public function killboard(): View
    {
        $killboardPayload = null;

        try {
            $killboardPayload = $this->buildKillboardPayload();
        } catch (Throwable) {
            $killboardPayload = null;
        }

        return view('pages.killboard', $this->baseData([
            'pageTitle' => 'Killboard',
            'metaTitle' => 'Killboard | Black Rabbits',
            'metaDescription' => 'Recent Black Rabbits kills and featured high-value destruction from zKillboard.',
            'pageKey' => 'killboard',
            'killboardPayload' => $killboardPayload,
        ]));
    }

    public function killboardFeed(): JsonResponse
    {
        return response()->json($this->buildKillboardPayload());
    }

    private function buildKillboardPayload(): array
    {
        $killboard = config('public_site.killboard');

        abort_unless(is_array($killboard), 404);

        $cacheMinutes = max(1, (int) ($killboard['cache_minutes'] ?? 10));
        $cachedPayload = $this->getCachedKillboardPayload($cacheMinutes);

        if (is_array($cachedPayload)) {
            return $cachedPayload;
        }

        $allianceId = (int) ($killboard['alliance_id'] ?? 0);
        $windowDays = max(1, (int) ($killboard['featured_days'] ?? 30));
        $featuredLimit = max(1, (int) ($killboard['featured_limit'] ?? 8));
        $recentLimit = (int) ($killboard['recent_limit'] ?? 24);
        $pagesToFetch = max(1, (int) ($killboard['pages_to_fetch'] ?? 12));
        $client = $this->externalHttp();
        $cutoff = now()->subDays($windowDays);

        $kills = collect();

        for ($page = 1; $page <= $pagesToFetch; $page++) {
            $response = $client->get("https://zkillboard.com/api/kills/allianceID/{$allianceId}/page/{$page}/");

            if (! $response->successful()) {
                throw new \RuntimeException("zKillboard request failed with status {$response->status()}.");
            }

            $pageKills = collect($response->json());

            if ($pageKills->isEmpty()) {
                break;
            }

            $oldestKill = $pageKills->last();
            $oldestDetail = $this->fetchKillmailDetails([$oldestKill])->get((int) ($oldestKill['killmail_id'] ?? 0))['detail'] ?? null;
            $oldestKillTime = data_get($oldestDetail, 'killmail_time');

            if ($oldestKillTime && strtotime((string) $oldestKillTime) < $cutoff->getTimestamp()) {
                $pageDetails = $this->fetchKillmailDetails($pageKills);

                $kills = $kills->concat(
                    $pageKills->filter(function (array $kill) use ($pageDetails, $cutoff) {
                        $detail = $pageDetails->get((int) ($kill['killmail_id'] ?? 0))['detail'] ?? null;
                        $killTime = data_get($detail, 'killmail_time');

                        return $killTime && strtotime((string) $killTime) >= $cutoff->getTimestamp();
                    })->values()
                );

                break;
            }

            $kills = $kills->concat($pageKills);
        }

        $kills = $kills
            ->unique('killmail_id')
            ->sortByDesc(fn (array $kill) => (int) ($kill['killmail_id'] ?? 0))
            ->values();

        $recentRaw = $kills
            ->take($recentLimit)
            ->values();

        $featured = $kills
            ->sortByDesc(fn (array $kill) => (float) data_get($kill, 'zkb.totalValue', 0))
            ->take($featuredLimit)
            ->all();

        $detailKills = collect($featured)->concat($recentRaw)->unique('killmail_id')->values();
        $details = $this->fetchKillmailDetails($detailKills);
        $killmailDetails = $details->pluck('detail')->filter()->values();
        $nameMap = $this->resolveUniverseNames($killmailDetails);
        $systemMetadata = $this->resolveSystemMetadata($killmailDetails, $nameMap);

        $featured = collect($featured)
            ->values()
            ->map(fn (array $kill, int $index) => $this->transformKillmail(
                $kill,
                $details->get($kill['killmail_id'])['detail'] ?? null,
                $nameMap,
                $systemMetadata,
                $index + 1
            ))
            ->all();

        $recent = $recentRaw
            ->values()
            ->map(fn (array $kill, int $index) => $this->transformKillmail(
                $kill,
                $details->get($kill['killmail_id'])['detail'] ?? null,
                $nameMap,
                $systemMetadata,
                $index + 1
            ))
            ->all();

        $totalValue = $kills->sum(fn (array $kill) => (float) data_get($kill, 'zkb.totalValue', 0));
        $topKillValue = $kills->max(fn (array $kill) => (float) data_get($kill, 'zkb.totalValue', 0));

        $payload = [
            'status' => "Live from zKillboard for alliance {$allianceId}, filtered to the last {$windowDays} days.",
            'stats' => [
                'window_days' => $windowDays,
                'recent_kills' => $kills->count(),
                'destroyed_value' => $totalValue,
                'average_kill' => $kills->count() > 0 ? $totalValue / $kills->count() : 0,
                'top_kill_value' => $topKillValue,
            ],
            'window_days' => $windowDays,
            'featured' => $featured,
            'recent' => $recent,
        ];

        $this->putCachedKillboardPayload($payload);

        return $payload;
    }

    public function propaganda(): View
    {
        return view('pages.propaganda', $this->baseData([
            'pageTitle' => 'Propaganda',
            'metaTitle' => 'Propaganda | Black Rabbits',
            'metaDescription' => 'Black Rabbits propaganda archive, war bulletins, recruitment drops, and myth-building media.',
            'pageKey' => 'propaganda',
        ]));
    }

    public function cells(): View
    {
        return $this->contentPage('cells');
    }

    private function contentPage(string $key): View
    {
        $page = config("public_site.pages.{$key}");

        abort_unless(is_array($page), 404);

        return view('pages.content', $this->baseData([
            'pageTitle' => $page['title'],
            'metaTitle' => $page['meta_title'] ?? ($page['title'].' | Black Rabbits'),
            'pageKey' => $page['nav_key'] ?? null,
            'contentPage' => $page,
        ]));
    }

    private function baseData(array $overrides = []): array
    {
        return array_merge([
            'site' => config('public_site'),
        ], $overrides);
    }

    private function fetchKillmailDetails($kills)
    {
        return collect($kills)
            ->filter(fn (array $kill) => isset($kill['killmail_id']))
            ->mapWithKeys(function (array $kill) {
                $killmailId = (int) $kill['killmail_id'];
                $hash = data_get($kill, 'zkb.hash') ?? data_get($kill, 'hash');

                if (! is_string($hash) || $hash === '') {
                    return [$killmailId => ['detail' => null]];
                }

                $response = $this->externalHttp()
                    ->get("https://esi.evetech.net/latest/killmails/{$killmailId}/{$hash}/");

                $detail = $response->successful() ? $response->json() : null;

                return [$killmailId => ['detail' => $detail]];
            });
    }

    private function resolveUniverseNames($killmailDetails): array
    {
        $ids = collect($killmailDetails)
            ->flatMap(function (array $kill) {
                return [
                    $kill['solar_system_id'] ?? null,
                    data_get($kill, 'victim.ship_type_id'),
                    data_get($kill, 'victim.character_id'),
                    data_get($kill, 'victim.corporation_id'),
                    data_get($kill, 'victim.alliance_id'),
                ];
            })
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return [];
        }

        $response = $this->externalHttp()->post('https://esi.evetech.net/latest/universe/names/', $ids->all());

        if (! $response->successful()) {
            return [];
        }

        return collect($response->json())
            ->filter(fn ($entry) => isset($entry['id'], $entry['name']))
            ->mapWithKeys(fn ($entry) => [(int) $entry['id'] => $entry['name']])
            ->all();
    }

    private function resolveSystemMetadata($killmailDetails, array $nameMap): array
    {
        $systemIds = collect($killmailDetails)
            ->pluck('solar_system_id')
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($systemIds->isEmpty()) {
            return [];
        }

        $systems = $systemIds->mapWithKeys(function (int $systemId) {
            $response = $this->externalHttp()->get("https://esi.evetech.net/latest/universe/systems/{$systemId}/");

            $system = $response->successful() ? $response->json() : null;

            return [$systemId => $system];
        });

        $constellationIds = $systems
            ->pluck('constellation_id')
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $constellations = $constellationIds->mapWithKeys(function (int $constellationId) {
            $response = $this->externalHttp()->get("https://esi.evetech.net/latest/universe/constellations/{$constellationId}/");

            $constellation = $response->successful() ? $response->json() : null;

            return [$constellationId => $constellation];
        });

        $regionIds = $constellations
            ->pluck('region_id')
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $regionNames = $regionIds->isEmpty()
            ? []
            : collect($this->externalHttp()->post('https://esi.evetech.net/latest/universe/names/', $regionIds->all())->json())
                ->filter(fn ($entry) => isset($entry['id'], $entry['name']))
                ->mapWithKeys(fn ($entry) => [(int) $entry['id'] => $entry['name']])
                ->all();

        return $systemIds
            ->mapWithKeys(function (int $systemId) use ($systems, $constellations, $regionNames, $nameMap) {
                $system = $systems->get($systemId);
                $constellation = $constellations->get((int) ($system['constellation_id'] ?? 0));
                $regionId = (int) ($constellation['region_id'] ?? 0);

                return [$systemId => [
                    'name' => $nameMap[$systemId] ?? 'Unknown system',
                    'security_status' => isset($system['security_status']) ? round((float) $system['security_status'], 1) : null,
                    'region_name' => $regionNames[$regionId] ?? null,
                ]];
            })
            ->all();
    }

    private function transformKillmail(array $kill, ?array $detail, array $nameMap, array $systemMetadata, int $position): array
    {
        $shipTypeId = data_get($detail, 'victim.ship_type_id');
        $characterId = data_get($detail, 'victim.character_id');
        $corporationId = data_get($detail, 'victim.corporation_id');
        $allianceId = data_get($detail, 'victim.alliance_id');
        $systemId = (int) data_get($detail, 'solar_system_id', 0);
        $system = $systemMetadata[$systemId] ?? null;

        return [
            'position' => $position,
            'killmail_id' => $kill['killmail_id'] ?? null,
            'killmail_time' => data_get($detail, 'killmail_time'),
            'total_value' => (float) data_get($kill, 'zkb.totalValue', 0),
            'points' => (int) data_get($kill, 'zkb.points', 0),
            'attackers' => count(data_get($detail, 'attackers', [])),
            'ship_name' => $shipTypeId ? ($nameMap[$shipTypeId] ?? 'Unknown hull') : 'Unknown hull',
            'victim_name' => $characterId ? ($nameMap[$characterId] ?? 'Unknown victim') : 'Unknown victim',
            'corporation_name' => $corporationId ? ($nameMap[$corporationId] ?? 'Unknown corporation') : 'Unknown corporation',
            'alliance_name' => $allianceId ? ($nameMap[$allianceId] ?? null) : null,
            'system_name' => $system['name'] ?? 'Unknown system',
            'region_name' => $system['region_name'] ?? null,
            'security_status' => $system['security_status'],
            'labels' => collect([
                data_get($kill, 'zkb.awox') ? 'Awox' : null,
                data_get($kill, 'zkb.npc') ? 'NPC' : null,
                data_get($kill, 'zkb.solo') ? 'Solo' : null,
                data_get($kill, 'zkb.w-space') ? 'W-Space' : null,
            ])->filter()->values()->all(),
            'kill_url' => isset($kill['killmail_id']) ? "https://zkillboard.com/kill/{$kill['killmail_id']}/" : null,
            'ship_image' => $shipTypeId ? "https://images.evetech.net/types/{$shipTypeId}/render?size=128" : null,
            'victim_portrait' => $characterId ? "https://images.evetech.net/characters/{$characterId}/portrait?size=64" : null,
            'corporation_logo' => $corporationId ? "https://images.evetech.net/corporations/{$corporationId}/logo?size=32" : null,
            'alliance_logo' => $allianceId ? "https://images.evetech.net/alliances/{$allianceId}/logo?size=32" : null,
        ];
    }

    private function externalHttp()
    {
        return Http::acceptJson()
            ->withOptions(['proxy' => ''])
            ->withHeaders([
                'User-Agent' => 'Black Rabbits Public Killboard',
            ]);
    }

    private function getCachedKillboardPayload(int $cacheMinutes): ?array
    {
        $path = $this->killboardCachePath();

        if (! File::exists($path)) {
            return null;
        }

        $lastModified = File::lastModified($path);

        if (($lastModified + ($cacheMinutes * 60)) < time()) {
            return null;
        }

        $decoded = json_decode(File::get($path), true);

        return is_array($decoded) ? $decoded : null;
    }

    private function putCachedKillboardPayload(array $payload): void
    {
        $path = $this->killboardCachePath();
        $directory = dirname($path);

        if (! File::isDirectory($directory)) {
            File::ensureDirectoryExists($directory);
        }

        File::put($path, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    private function killboardCachePath(): string
    {
        return storage_path('app/killboard/feed.json');
    }
}
