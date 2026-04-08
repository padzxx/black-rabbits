<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\EveSsoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CorporationAccessAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_corp_director_can_start_corporation_access_authorization(): void
    {
        $director = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_id' => 2117760320,
            'eve_character_name' => 'Roman X',
        ]);

        $this->mock(EveSsoService::class, function ($mock) {
            $mock->shouldReceive('isConfigured')->once()->andReturn(true);
            $mock->shouldReceive('corporationAuthorizationUrl')->once()->andReturn('https://login.eveonline.com/director-corp-access');
        });

        $response = $this->actingAs($director)->get(route('login.corp-redirect'));

        $response->assertRedirect('https://login.eveonline.com/director-corp-access');
        $response->assertSessionHas('eve_sso_intent', 'corporation_access');
        $response->assertSessionHas('eve_sso_target_user_id', $director->id);
    }

    public function test_member_cannot_start_corporation_access_authorization(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Line Member',
        ]);

        $response = $this->actingAs($member)->get(route('login.corp-redirect'));

        $response->assertRedirect(route('dashboard'));
    }

    public function test_director_callback_stores_corporation_access_token_separately(): void
    {
        $director = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_id' => 2117760320,
            'eve_character_name' => 'Roman X',
        ]);

        $this->mock(EveSsoService::class, function ($mock) {
            $mock->shouldReceive('exchangeAuthorizationCode')->once()->with('corp-code')->andReturn([
                'access_token' => 'corp-access-token',
                'refresh_token' => 'corp-refresh-token',
                'expires_in' => 1200,
            ]);
            $mock->shouldReceive('verifyAccessToken')->once()->with('corp-access-token')->andReturn([
                'CharacterID' => 2117760320,
                'CharacterName' => 'Roman X',
                'Scopes' => 'publicData esi-corporations.track_members.v1 esi-corporations.read_titles.v1',
            ]);
            $mock->shouldReceive('characterIdFromClaims')->once()->andReturn(2117760320);
            $mock->shouldReceive('characterNameFromClaims')->once()->andReturn('Roman X');
            $mock->shouldReceive('scopesFromClaims')->once()->andReturn([
                'publicData',
                'esi-corporations.track_members.v1',
                'esi-corporations.read_titles.v1',
            ]);
        });

        $response = $this->actingAs($director)
            ->withSession([
                'eve_sso_state' => 'corp-state',
                'eve_sso_intent' => 'corporation_access',
                'eve_sso_target_user_id' => $director->id,
            ])
            ->get(route('login.callback', [
                'state' => 'corp-state',
                'code' => 'corp-code',
            ]));

        $response->assertRedirect(route('corporations.index'));
        $response->assertSessionHas('status', 'Director corporation access authorized for Roman X.');

        $director->refresh();

        $this->assertSame('corp-access-token', $director->corporation_access_token);
        $this->assertSame('corp-refresh-token', $director->corporation_refresh_token);
        $this->assertSame([
            'publicData',
            'esi-corporations.track_members.v1',
            'esi-corporations.read_titles.v1',
        ], $director->corporation_permissions);
        $this->assertNotNull($director->corporation_authorized_at);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'corporation.access_authorized',
            'user_id' => $director->id,
            'subject_type' => User::class,
            'subject_id' => $director->id,
        ]);
    }
}
