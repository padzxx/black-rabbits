<?php

namespace Tests\Feature;

use App\Models\IntegrationSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IntegrationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_integrations_screen(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'eve_character_name' => 'Admin Capsuleer',
        ]);

        $response = $this->actingAs($admin)->get(route('integrations.index'));

        $response
            ->assertOk()
            ->assertSeeText('Alliance services and external command links')
            ->assertSeeText('Recruitment webhook');
    }

    public function test_admin_can_update_integration_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'eve_character_name' => 'Admin Capsuleer',
        ]);

        $response = $this->actingAs($admin)->patch(route('integrations.update'), [
            'discord_recruitment_webhook' => 'https://discord.test/webhook',
            'eve_sso_client_id' => 'client-id',
            'eve_sso_client_secret' => 'client-secret',
            'eve_sso_callback_url' => 'http://127.0.0.1:8000/auth/eve/callback',
            'eve_sso_scopes' => 'publicData',
            'alliance_auth_url' => 'https://auth.example.com',
            'alliance_auth_token' => 'auth-token',
            'seat_url' => 'https://seat.example.com',
            'seat_token' => 'seat-token',
        ]);

        $response->assertRedirect(route('integrations.index'));
        $this->assertSame('https://discord.test/webhook', IntegrationSetting::valueFor('discord_recruitment_webhook'));
        $this->assertSame('client-id', IntegrationSetting::valueFor('eve_sso_client_id'));
        $this->assertSame('https://seat.example.com', IntegrationSetting::valueFor('seat_url'));
    }

    public function test_member_cannot_view_integrations_screen(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Line Member',
        ]);

        $response = $this->actingAs($member)->get(route('integrations.index'));

        $response->assertRedirect(route('dashboard'));
    }
}
