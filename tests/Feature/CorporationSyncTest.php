<?php

namespace Tests\Feature;

use App\Models\Corporation;
use App\Models\CorporationSyncRun;
use App\Models\Pilot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CorporationSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_corp_director_can_run_native_corporation_sync_and_pull_full_roster(): void
    {
        Http::fake([
            'https://esi.evetech.net/latest/corporations/1836808734/membertracking/*' => Http::response([
                ['character_id' => 2117760320],
                ['character_id' => 91111111],
                ['character_id' => 92222222],
            ], 200),
            'https://esi.evetech.net/latest/universe/names/*' => Http::response([
                ['id' => 2117760320, 'name' => 'Roman X', 'category' => 'character'],
                ['id' => 91111111, 'name' => 'Pilot Two', 'category' => 'character'],
                ['id' => 92222222, 'name' => 'Pilot Three', 'category' => 'character'],
            ], 200),
            'https://esi.evetech.net/latest/corporations/1836808734/*' => Http::response([
                'name' => 'Black Rabbits',
                'ticker' => 'BCRS',
                'alliance_id' => 99012611,
                'description' => 'Primary command corporation.',
            ], 200),
        ]);

        $corporation = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
            'eve_alliance_id' => 99012611,
            'description' => 'Primary command corporation.',
            'is_member' => true,
        ]);

        $director = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_id' => 2117760320,
            'eve_character_name' => 'Roman X',
            'corporation_id' => $corporation->id,
            'corporation_access_token' => 'director-corp-token',
            'corporation_authorized_at' => now(),
        ]);

        $response = $this->actingAs($director)->post(route('corporations.sync'));

        $response->assertRedirect(route('corporations.index'));

        $this->assertSame(3, Pilot::query()->count());
        $this->assertDatabaseHas('pilots', ['eve_character_id' => 2117760320, 'name' => 'Roman X']);
        $this->assertDatabaseHas('pilots', ['eve_character_id' => 91111111, 'name' => 'Pilot Two']);
        $this->assertDatabaseHas('pilots', ['eve_character_id' => 92222222, 'name' => 'Pilot Three']);
        $this->assertSame(3, Corporation::query()->findOrFail($corporation->id)->pilots()->count());
        $this->assertSame(3, (int) CorporationSyncRun::query()->latest()->value('characters_scanned'));
        $this->assertSame(3, (int) CorporationSyncRun::query()->latest()->value('pilots_linked'));
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'corporation.sync_run_completed',
            'user_id' => $director->id,
        ]);

        Http::assertSentCount(3);
    }

    public function test_recruitment_manager_can_view_corporation_dossier(): void
    {
        $viewer = User::factory()->create([
            'role' => 'recruitment_manager',
            'eve_character_name' => 'Viewer Capsuleer',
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
            'zkill_last_activity_type' => 'kill',
            'zkill_last_activity_at' => now()->subHour(),
            'zkill_activity_synced_at' => now()->subMinutes(5),
            'zkill_hourly_kills' => array_replace(array_fill(0, 24, 0), [13 => 7]),
        ]);

        $response = $this->actingAs($viewer)->get(route('corporations.show', $corporation));

        $response
            ->assertOk()
            ->assertSeeText('Corporation command dossier')
            ->assertSeeText('Black Rabbits')
            ->assertSeeText('Roman X')
            ->assertSeeText('Active Synced')
            ->assertSeeText('Eligible Coverage')
            ->assertSeeText('Coverage 100%')
            ->assertSee(route('pilots.show', $pilot));
    }

    public function test_corp_director_can_update_corporation_command_notes(): void
    {
        $director = User::factory()->create([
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

        $response = $this->actingAs($director)->patch(route('corporations.notes.update', $corporation), [
            'command_notes' => 'Recruitment is open. Prioritize insurgency-active mains and trusted alt networks.',
        ]);

        $response->assertRedirect(route('corporations.show', $corporation));
        $this->assertSame(
            'Recruitment is open. Prioritize insurgency-active mains and trusted alt networks.',
            $corporation->fresh()->command_notes
        );
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'corporation.notes_updated',
            'user_id' => $director->id,
            'subject_type' => Corporation::class,
            'subject_id' => $corporation->id,
        ]);
    }

    public function test_member_cannot_run_native_corporation_sync(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Line Member',
        ]);

        $response = $this->actingAs($member)->post(route('corporations.sync'));

        $response->assertRedirect(route('dashboard'));
        $this->assertSame(0, CorporationSyncRun::query()->count());
    }
}


