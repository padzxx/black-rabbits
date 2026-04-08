<?php

namespace Tests\Feature;

use App\Models\Corporation;
use App\Models\Pilot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllianceHeatTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_role_can_view_alliance_heat_tracker_with_rollups(): void
    {
        $viewer = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Roman X',
        ]);

        $blackRabbits = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
            'eve_alliance_id' => 99012611,
            'description' => 'Primary command corporation.',
            'is_member' => true,
        ]);

        $scumRats = Corporation::query()->create([
            'name' => 'ScumRats',
            'ticker' => 'SRTCH',
            'eve_corporation_id' => 98829512,
            'eve_alliance_id' => 99012611,
            'description' => 'Frontline support corporation.',
            'is_member' => true,
        ]);

        Pilot::query()->create([
            'corporation_id' => $blackRabbits->id,
            'name' => 'Roman X',
            'eve_character_id' => 2117760320,
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
            'zkill_last_activity_type' => 'kill',
            'zkill_hourly_kills' => array_merge(array_fill(0, 18, 0), [4, 12, 3, 0, 0, 0]),
            'zkill_activity_synced_at' => Carbon::now()->subHours(4),
        ]);

        Pilot::query()->create([
            'corporation_id' => $blackRabbits->id,
            'name' => 'Pilot Two',
            'eve_character_id' => 91111111,
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
            'zkill_last_activity_type' => 'kill',
            'zkill_hourly_kills' => array_merge(array_fill(0, 19, 0), [5, 1, 0, 0, 0]),
            'zkill_activity_synced_at' => Carbon::now()->subHours(8),
        ]);

        Pilot::query()->create([
            'corporation_id' => $scumRats->id,
            'name' => 'Pilot Three',
            'eve_character_id' => 92222222,
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
            'zkill_hourly_kills' => array_merge(array_fill(0, 13, 0), [22], array_fill(0, 10, 0)),
            'zkill_activity_synced_at' => Carbon::now()->subDays(2),
        ]);

        Pilot::query()->create([
            'corporation_id' => $scumRats->id,
            'name' => 'Pilot Four',
            'eve_character_id' => 93333333,
            'character_type' => 'member',
            'alliance_name' => 'Black Rabbits',
            'zkill_hourly_kills' => array_fill(0, 24, 0),
        ]);

        $response = $this->actingAs($viewer)->get(route('alliance.index'));

        $response
            ->assertOk()
            ->assertSeeText('Alliance heat tracker')
            ->assertSeeText('Typical active hours')
            ->assertSeeText('Most active hour 13:00')
            ->assertSeeText('Black Rabbits')
            ->assertSeeText('ScumRats')
            ->assertSeeText('Coverage')
            ->assertSeeText('Resolved Coverage')
            ->assertSeeText('Active Synced')
            ->assertSeeText('No Activity Found')
            ->assertSeeText('Needs Resync')
            ->assertSeeText('50%')
            ->assertSeeText('FRESH')
            ->assertSeeText('AGING')
            ->assertSee(route('pilots.index', ['corporation' => $scumRats->id, 'activity_state' => 'needs_resync']))
            ->assertSee(route('pilots.index', ['corporation' => $scumRats->id, 'activity_state' => 'no_activity']));
    }
}
