<?php

namespace Tests\Feature;

use App\Models\Corporation;
use App\Models\Pilot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PilotActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_pilot_activity_sync_updates_cached_fields(): void
    {
        Http::fake([
            'https://zkillboard.com/api/kills/characterID/2117760320/' => Http::response([
                [
                    'killmail_id' => 101,
                    'zkb' => ['hash' => 'kill-hash'],
                ],
            ], 200),
            'https://zkillboard.com/api/losses/characterID/2117760320/' => Http::response([
                [
                    'killmail_id' => 88,
                    'zkb' => ['hash' => 'loss-hash'],
                ],
            ], 200),
            'https://esi.evetech.net/latest/killmails/101/kill-hash/*' => Http::response([
                'killmail_time' => '2026-04-06T18:15:00Z',
            ], 200),
            'https://esi.evetech.net/latest/killmails/88/loss-hash/*' => Http::response([
                'killmail_time' => '2026-04-05T09:05:00Z',
            ], 200),
            'https://zkillboard.com/character/2117760320/' => Http::response($this->fakeHeatmapHtml(), 200),
        ]);

        $user = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Roman X',
        ]);

        $corporation = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
            'eve_alliance_id' => 99012611,
            'description' => 'Primary command corporation.',
            'is_member' => true,
        ]);

        $pilot = Pilot::query()->create([
            'corporation_id' => $corporation->id,
            'name' => 'Roman X',
            'eve_character_id' => 2117760320,
            'portrait_url' => 'https://images.evetech.net/characters/2117760320/portrait?size=256',
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
            'is_director' => true,
        ]);

        $response = $this->actingAs($user)->post(route('pilots.activity.sync'), []);

        $response->assertRedirect(route('pilots.index'));

        $pilot->refresh();

        $this->assertSame('kill', $pilot->zkill_last_activity_type);
        $this->assertSame('2026-04-06 18:15:00', $pilot->zkill_last_activity_at?->utc()->format('Y-m-d H:i:s'));
        $this->assertSame('2026-04-06 18:15:00', $pilot->zkill_last_kill_at?->utc()->format('Y-m-d H:i:s'));
        $this->assertSame('2026-04-05 09:05:00', $pilot->zkill_last_loss_at?->utc()->format('Y-m-d H:i:s'));
        $this->assertSame(101, $pilot->zkill_last_activity_killmail_id);
        $this->assertSame('kill-hash', $pilot->zkill_last_activity_hash);
        $this->assertNotNull($pilot->zkill_activity_synced_at);
        $this->assertSame(range(1, 24), $pilot->zkill_hourly_kills);
    }

    public function test_pilot_activity_sync_handles_missing_zkill_character_page_gracefully(): void
    {
        Http::fake([
            'https://zkillboard.com/api/kills/characterID/2117760320/' => Http::response([], 200),
            'https://zkillboard.com/api/losses/characterID/2117760320/' => Http::response([], 200),
            'https://zkillboard.com/character/2117760320/' => Http::response('<html><body>Not found</body></html>', 404),
        ]);

        $user = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Roman X',
        ]);

        $corporation = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
            'eve_alliance_id' => 99012611,
            'description' => 'Primary command corporation.',
            'is_member' => true,
        ]);

        $pilot = Pilot::query()->create([
            'corporation_id' => $corporation->id,
            'name' => 'Roman X',
            'eve_character_id' => 2117760320,
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
        ]);

        $response = $this->actingAs($user)->post(route('pilots.activity.sync'), []);

        $response->assertRedirect(route('pilots.index'));

        $pilot->refresh();

        $this->assertNull($pilot->zkill_last_activity_type);
        $this->assertSame(array_fill(0, 24, 0), $pilot->zkill_hourly_kills);
        $this->assertNotNull($pilot->zkill_activity_synced_at);
    }

    public function test_pilot_show_renders_heatmap_and_links(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Roman X',
        ]);

        $corporation = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
            'eve_alliance_id' => 99012611,
            'description' => 'Primary command corporation.',
            'is_member' => true,
        ]);

        $pilot = Pilot::query()->create([
            'corporation_id' => $corporation->id,
            'name' => 'Roman X',
            'eve_character_id' => 2117760320,
            'portrait_url' => 'https://images.evetech.net/characters/2117760320/portrait?size=256',
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
            'zkill_last_activity_type' => 'kill',
            'zkill_last_activity_at' => Carbon::parse('2026-04-06 18:15:00', 'UTC'),
            'zkill_last_kill_at' => Carbon::parse('2026-04-06 18:15:00', 'UTC'),
            'zkill_last_loss_at' => Carbon::parse('2026-04-05 09:05:00', 'UTC'),
            'zkill_hourly_kills' => range(0, 23),
            'zkill_activity_synced_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('pilots.show', $pilot));

        $response
            ->assertOk()
            ->assertSeeText('00:00')
            ->assertSeeText('23:00')
            ->assertSeeText('zKill')
            ->assertSeeText('EveWho')
            ->assertSeeText('EVE411')
            ->assertSeeText('Hourly Kill Heat Map');
    }


    public function test_pilot_activity_sync_only_processes_one_timeout_safe_batch_per_pass(): void
    {
        Http::fake([
            'https://zkillboard.com/api/kills/characterID/*/' => Http::response([], 200),
            'https://zkillboard.com/api/losses/characterID/*/' => Http::response([], 200),
            'https://zkillboard.com/character/*' => Http::response('<html><body>Activity Heatmap</body></html>', 200),
        ]);

        $user = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Roman X',
        ]);

        $corporation = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
            'eve_alliance_id' => 99012611,
            'description' => 'Primary command corporation.',
            'is_member' => true,
        ]);

        foreach (range(1, 7) as $index) {
            Pilot::query()->create([
                'corporation_id' => $corporation->id,
                'name' => 'Pilot '.$index,
                'eve_character_id' => 2117760300 + $index,
                'character_type' => 'member',
                'alliance_name' => 'Black Rabbits',
            ]);
        }

        $response = $this->actingAs($user)->post(route('pilots.activity.sync'), []);

        $response
            ->assertRedirect(route('pilots.index'))
            ->assertSessionHas('status', fn (string $status) => str_contains($status, 'Synced zKill activity for 5 pilot(s) this pass.') && str_contains($status, '2 pilot(s) still queued.'));

        $this->assertSame(5, Pilot::query()->whereNotNull('zkill_activity_synced_at')->count());
    }
    public function test_pilot_activity_queue_retries_recent_blank_results_quickly(): void
    {
        Http::fake([
            'https://zkillboard.com/api/kills/characterID/*/' => Http::response([], 200),
            'https://zkillboard.com/api/losses/characterID/*/' => Http::response([], 200),
            'https://zkillboard.com/character/*' => Http::response('<html><body>Activity Heatmap</body></html>', 200),
        ]);

        $user = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Roman X',
        ]);

        $corporation = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
            'eve_alliance_id' => 99012611,
            'description' => 'Primary command corporation.',
            'is_member' => true,
        ]);

        $pilot = Pilot::query()->create([
            'corporation_id' => $corporation->id,
            'name' => 'Retry Pilot',
            'eve_character_id' => 2117760999,
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
            'zkill_activity_synced_at' => now()->subMinutes(21),
            'zkill_last_activity_type' => null,
        ]);

        $response = $this->actingAs($user)->post(route('pilots.activity.sync'), []);

        $response->assertRedirect(route('pilots.index'));
        $pilot->refresh();

        $this->assertNotNull($pilot->zkill_activity_synced_at);
        $this->assertTrue($pilot->zkill_activity_synced_at->gt(now()->subMinutes(5)));
    }
    public function test_reset_blank_activity_cache_for_current_filter(): void
    {
        $user = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Roman X',
        ]);

        $corporation = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
            'eve_alliance_id' => 99012611,
            'description' => 'Primary command corporation.',
            'is_member' => true,
        ]);

        $blankPilot = Pilot::query()->create([
            'corporation_id' => $corporation->id,
            'name' => 'Blank Pilot',
            'eve_character_id' => 2117760555,
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
            'zkill_hourly_kills' => range(1, 24),
            'zkill_activity_synced_at' => now(),
            'zkill_last_activity_type' => null,
        ]);

        $activePilot = Pilot::query()->create([
            'corporation_id' => $corporation->id,
            'name' => 'Active Pilot',
            'eve_character_id' => 2117760666,
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
            'zkill_hourly_kills' => range(1, 24),
            'zkill_activity_synced_at' => now(),
            'zkill_last_activity_type' => 'kill',
            'zkill_last_activity_at' => now(),
        ]);

        $response = $this->actingAs($user)->post(route('pilots.activity.reset-blanks'), []);

        $response->assertRedirect(route('pilots.index'));

        $blankPilot->refresh();
        $activePilot->refresh();

        $this->assertNull($blankPilot->zkill_activity_synced_at);
        $this->assertSame(array_fill(0, 24, 0), $blankPilot->zkill_hourly_kills);
        $this->assertNotNull($activePilot->zkill_activity_synced_at);
        $this->assertSame('kill', $activePilot->zkill_last_activity_type);
    }    private function fakeHeatmapHtml(): string
    {
        $cells = collect(range(1, 24))
            ->map(fn ($count) => '<span class="heatmap-square" style="--level: 2;">'.$count.'</span>')
            ->implode('');

        return '<html><body>Activity Heatmap'.$cells.'Each block represents an hour of the day for each day of the week.</body></html>';
    }
}





