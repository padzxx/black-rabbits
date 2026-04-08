<?php

namespace Tests\Feature;

use App\Models\Corporation;
use App\Models\IntegrationSetting;
use App\Models\Structure;
use App\Models\StructureAccessSource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class StructureManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_role_can_view_structures_screen(): void
    {
        $director = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Director Capsuleer',
        ]);

        $response = $this->actingAs($director)->get(route('structures.index'));

        $response
            ->assertOk()
            ->assertSeeText('Fuel, timers, and readiness across alliance assets')
            ->assertSeeText('Authorize Another Pilot');
    }

    public function test_manual_structure_entry_is_retired(): void
    {
        $director = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Director Capsuleer',
        ]);

        $response = $this->actingAs($director)->post(route('structures.store'), [
            'name' => 'Manual Structure',
            'status' => 'online',
        ]);

        $response->assertRedirect(route('structures.index'));
        $response->assertSessionHas('status', 'Manual structure entry has been retired. Use native structure sync instead.');
        $this->assertDatabaseCount('structures', 0);
    }

    public function test_director_can_sync_structures_from_selected_source(): void
    {
        Http::fake([
            'https://esi.evetech.net/latest/corporations/990012611/structures/*' => Http::response([
                [
                    'structure_id' => 1029384756,
                    'system_id' => 30045339,
                    'type_id' => 35832,
                    'state' => 'shield_vulnerable',
                    'state_timer_end' => now()->addHours(8)->toIso8601String(),
                    'fuel_expires' => now()->addDays(4)->toIso8601String(),
                ],
            ], 200),
            'https://esi.evetech.net/latest/universe/names/*' => Http::response([
                ['id' => 30045339, 'name' => 'Nennamaila'],
                ['id' => 35832, 'name' => 'Fortizar'],
            ], 200),
            'https://esi.evetech.net/latest/universe/structures/1029384756/*' => Http::response([
                'name' => 'Rabbit Staging Fortizar',
            ], 200),
        ]);

        $user = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_id' => 2117760320,
            'eve_character_name' => 'Roman X',
        ]);

        $corporation = Corporation::query()->create([
            'name' => 'Alt Rabbits',
            'ticker' => 'ALTR',
            'eve_corporation_id' => 990012611,
            'is_member' => false,
        ]);

        $source = StructureAccessSource::query()->create([
            'user_id' => $user->id,
            'corporation_id' => $corporation->id,
            'eve_character_id' => 955500001,
            'eve_character_name' => 'Alt Director',
            'eve_corporation_id' => 990012611,
            'eve_corporation_name' => 'Alt Rabbits',
            'access_token' => 'alt-source-token',
            'permissions' => ['esi-corporations.read_structures.v1'],
            'authorized_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('structures.sync'), [
            'source_id' => $source->id,
        ]);

        $response->assertRedirect(route('structures.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('structures', [
            'eve_structure_id' => 1029384756,
            'corporation_id' => $corporation->id,
            'structure_access_source_id' => $source->id,
            'name' => 'Rabbit Staging Fortizar',
            'structure_type' => 'Fortizar',
            'system_name' => 'Nennamaila',
            'status' => 'shield_vulnerable',
        ]);
    }

    public function test_alert_scan_sends_structure_warnings_when_configured(): void
    {
        Http::fake([
            'https://discord.test/*' => Http::response([], 204),
        ]);

        $director = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Director Capsuleer',
        ]);

        $corporation = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
            'is_member' => true,
        ]);

        IntegrationSetting::put('discord_structure_webhook', 'https://discord.test/structures');
        IntegrationSetting::put('structure_fuel_warning_hours', 72);
        IntegrationSetting::put('structure_timer_warning_hours', 24);

        Structure::query()->create([
            'corporation_id' => $corporation->id,
            'name' => 'Rabbit Athanor',
            'structure_type' => 'Athanor',
            'system_name' => 'Nisuwa',
            'fuel_expires_at' => now()->addHours(12),
            'next_timer_at' => now()->addHours(8),
            'timer_type' => 'Hull',
            'status' => 'low_power',
        ]);

        $response = $this->actingAs($director)->post(route('structures.scan-alerts'));

        $response->assertRedirect(route('structures.index'));

        Http::assertSentCount(2);
        $this->assertDatabaseCount('structures', 1);
        $this->assertNotNull(Structure::query()->first()->fresh()->last_fuel_alert_at);
        $this->assertNotNull(Structure::query()->first()->fresh()->last_timer_alert_at);
    }
}
