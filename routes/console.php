<?php

use App\Models\Pilot;
use App\Services\EveWarzoneMapService;
use App\Services\PilotActivityService;
use App\Services\StructureAlertService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule as ScheduleFacade;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('structures:scan-alerts', function (StructureAlertService $alerts) {
    $result = $alerts->scan();

    $this->info(sprintf(
        'Structure alert scan completed: %d fuel warning(s), %d timer warning(s), %d structure(s) reviewed.',
        $result['fuel_warnings'],
        $result['timer_warnings'],
        $result['structures'],
    ));
})->purpose('Scan structure fuel and timer alerts and dispatch Discord notifications');

Artisan::command('pilots:refresh-activity {--limit=25}', function (PilotActivityService $activityService) {
    $staleBefore = now()->subHours(12);
    $emptyRetryBefore = now()->subMinutes(20);
    $limit = max(1, (int) $this->option('limit'));

    $pilots = Pilot::query()
        ->whereNotNull('eve_character_id')
        ->where('eve_character_id', '>', 0)
        ->where(function (Builder $query) use ($staleBefore, $emptyRetryBefore) {
            $query
                ->whereNull('zkill_activity_synced_at')
                ->orWhere('zkill_activity_synced_at', '<', $staleBefore)
                ->orWhere(function (Builder $retryQuery) use ($emptyRetryBefore) {
                    $retryQuery
                        ->whereNull('zkill_last_activity_type')
                        ->where('zkill_activity_synced_at', '<', $emptyRetryBefore);
                });
        })
        ->orderByRaw('CASE WHEN zkill_activity_synced_at IS NULL THEN 0 WHEN zkill_last_activity_type IS NULL THEN 1 ELSE 2 END')
        ->orderBy('zkill_activity_synced_at')
        ->orderBy('name')
        ->limit($limit)
        ->get();

    if ($pilots->isEmpty()) {
        $this->info('Pilot activity refresh found no stale pilots.');

        return;
    }

    $synced = $activityService->syncPilots($pilots);

    $this->info(sprintf(
        'Pilot activity refresh synced %d pilot(s) this pass.',
        $synced,
    ));
})->purpose('Refresh stale zKill activity and heat maps for pilots');

Artisan::command('map:refresh-warzone', function (EveWarzoneMapService $warzoneMapService) {
    $payload = $warzoneMapService->build();
    $systemCount = (int) ($payload['mapMeta']['system_count'] ?? 0);
    $routeCount = (int) ($payload['mapMeta']['route_count'] ?? 0);

    $this->info(sprintf(
        'Warzone map refresh completed: %d systems and %d routes cached.',
        $systemCount,
        $routeCount,
    ));
})->purpose('Warm live warzone and insurgency map data');

ScheduleFacade::command('structures:scan-alerts')
    ->everyFiveMinutes()
    ->withoutOverlapping();

ScheduleFacade::command('pilots:refresh-activity --limit=25')
    ->everyFifteenMinutes()
    ->withoutOverlapping();

ScheduleFacade::command('map:refresh-warzone')
    ->everyFiveMinutes()
    ->withoutOverlapping();
