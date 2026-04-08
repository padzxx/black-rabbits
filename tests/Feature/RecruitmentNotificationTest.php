<?php

namespace Tests\Feature;

use App\Models\RecruitmentApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecruitmentNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_submission_posts_to_discord_when_webhook_is_configured(): void
    {
        config()->set('services.discord.recruitment_webhook', 'https://discord.test/webhook');
        Http::fake([
            'https://discord.test/webhook' => Http::response([], 204),
        ]);

        $response = $this->post(route('recruitment.store'), [
            'discord_name' => 'Roman X',
            'character_name' => 'Roman X',
            'character_id' => '2117760320',
            'main_pilot_name' => 'Roman X',
            'timezone_region' => 'EU',
            'skill_points' => '170m',
            'joining_with_main' => 'Main',
            'omega_account' => 'Yes',
            'guristas_standing' => '5.0',
            'referred_by' => 'Internal',
            'motivation' => 'Ready to join command operations.',
            'about_you' => 'Frontline pilot.',
            'alts' => ['Alt One'],
            'alt_character_ids' => ['2117760321'],
        ]);

        $response->assertRedirect(route('recruitment.form'));

        Http::assertSentCount(1);

        $application = RecruitmentApplication::query()->first();

        $this->assertNotNull($application);
        $this->assertNotNull($application->discord_notified_at);
    }

    public function test_application_submission_skips_discord_when_webhook_is_not_configured(): void
    {
        config()->set('services.discord.recruitment_webhook', null);
        Http::fake();

        $this->post(route('recruitment.store'), [
            'discord_name' => 'Roman X',
            'character_name' => 'Roman X',
        ])->assertRedirect(route('recruitment.form'));

        Http::assertNothingSent();

        $application = RecruitmentApplication::query()->first();

        $this->assertNotNull($application);
        $this->assertNull($application->discord_notified_at);
    }
}
