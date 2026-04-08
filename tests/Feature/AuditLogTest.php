<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\IntegrationSetting;
use App\Models\RecruitmentApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_audit_screen(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'eve_character_name' => 'Admin Capsuleer',
        ]);

        $target = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Target Capsuleer',
        ]);

        AuditLog::query()->create([
            'user_id' => $admin->id,
            'action' => 'user.role_updated',
            'subject_type' => User::class,
            'subject_id' => $target->id,
            'meta' => ['old_role' => 'member', 'new_role' => 'admin'],
        ]);

        $response = $this->actingAs($admin)->get(route('audit.index'));

        $response
            ->assertOk()
            ->assertSeeText('Recent command actions')
            ->assertSeeText('Target Capsuleer role changed from member to admin.')
            ->assertSeeText('Open related record');
    }

    public function test_audit_screen_can_be_filtered_by_category(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'eve_character_name' => 'Admin Capsuleer',
        ]);

        AuditLog::query()->create([
            'user_id' => $admin->id,
            'action' => 'user.role_updated',
            'subject_type' => User::class,
            'subject_id' => $admin->id,
            'meta' => ['old_role' => 'member', 'new_role' => 'admin'],
        ]);

        AuditLog::query()->create([
            'user_id' => $admin->id,
            'action' => 'integration.settings_updated',
            'meta' => ['changes' => ['discord_recruitment_webhook' => ['changed' => true]]],
        ]);

        $response = $this->actingAs($admin)->get(route('audit.index', ['category' => 'integrations']));

        $response
            ->assertOk()
            ->assertSeeText('Integration settings updated across 1 configuration item.')
            ->assertDontSeeText('role changed from');
    }

    public function test_member_cannot_view_audit_screen(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Line Member',
        ]);

        $response = $this->actingAs($member)->get(route('audit.index'));

        $response->assertRedirect(route('dashboard'));
    }

    public function test_role_update_writes_audit_log(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'eve_character_name' => 'Admin Capsuleer',
        ]);

        $target = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Target Capsuleer',
        ]);

        $this->actingAs($admin)->patch(route('users.update', $target), [
            'role' => 'recruitment_manager',
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.role_updated',
            'user_id' => $admin->id,
            'subject_type' => User::class,
            'subject_id' => $target->id,
        ]);
    }

    public function test_integration_update_writes_audit_log(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'eve_character_name' => 'Admin Capsuleer',
        ]);

        $this->actingAs($admin)->patch(route('integrations.update'), [
            'discord_recruitment_webhook' => 'https://discord.test/webhook',
            'eve_sso_client_id' => 'client-id',
            'eve_sso_client_secret' => 'client-secret',
            'eve_sso_callback_url' => 'http://127.0.0.1:8000/auth/eve/callback',
            'eve_sso_scopes' => 'publicData',
            'alliance_auth_url' => 'https://auth.example.com',
            'alliance_auth_token' => 'auth-token',
            'seat_url' => 'https://seat.example.com',
            'seat_token' => 'seat-token',
        ])->assertRedirect(route('integrations.index'));

        $log = AuditLog::query()->where('action', 'integration.settings_updated')->latest()->first();

        $this->assertNotNull($log);
        $this->assertSame($admin->id, $log->user_id);
        $this->assertTrue($log->meta['changes']['discord_recruitment_webhook']['changed']);
        $this->assertSame('https://discord.test/webhook', IntegrationSetting::valueFor('discord_recruitment_webhook'));
    }

    public function test_recruitment_conversion_writes_audit_log(): void
    {
        $manager = User::factory()->create([
            'role' => 'recruitment_manager',
            'eve_character_name' => 'Recruitment Lead',
        ]);

        $application = RecruitmentApplication::query()->create([
            'pilot_name' => 'Roman Recruit',
            'main_pilot_name' => 'Roman Recruit',
            'character_name' => 'Roman Recruit',
            'eve_character_id' => 900000123456,
            'discord_name' => 'romanx',
            'status' => 'pending',
            'alts' => [],
            'alt_character_ids' => [],
        ]);

        $this->actingAs($manager)->post(route('recruitment.convert', $application))
            ->assertRedirect();

        $application->refresh();

        $this->assertNotNull($application->converted_pilot_id);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'recruitment.application_converted',
            'user_id' => $manager->id,
            'subject_type' => RecruitmentApplication::class,
            'subject_id' => $application->id,
        ]);
    }
}
