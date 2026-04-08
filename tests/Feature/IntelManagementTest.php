<?php

namespace Tests\Feature;

use App\Models\Corporation;
use App\Models\IntegrationSetting;
use App\Models\IntelOperative;
use App\Models\Pilot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IntelManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_intel_screen(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('intel.index'))
            ->assertOk()
            ->assertSeeText('Intel Registry');
    }

    public function test_admin_can_view_intel_create_screen(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('intel.create'))
            ->assertOk()
            ->assertSeeText('Add Intel Operative');
    }

    public function test_admin_can_view_intel_edit_screen(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $operative = IntelOperative::query()->create([
            'codename' => 'Velvet Rabbit',
            'role' => 'agent',
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('intel.edit', $operative))
            ->assertOk()
            ->assertSeeText('Edit Intel Operative')
            ->assertSee('Velvet Rabbit', false);
    }

    public function test_corp_director_cannot_view_intel_screen(): void
    {
        $user = User::factory()->create(['role' => 'corp_director']);

        $this->actingAs($user)
            ->get(route('intel.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_create_intel_operative_with_linked_main_pilot_and_spy_alt(): void
    {
        Http::fake([
            'https://discord.example/intel-webhook' => Http::response([], 204),
        ]);

        IntegrationSetting::put('discord_intel_webhook', 'https://discord.example/intel-webhook');

        $user = User::factory()->create(['role' => 'admin']);

        $corporation = Corporation::query()->create([
            'name' => 'Black Rabbits',
            'ticker' => 'BCRS',
            'eve_corporation_id' => 1836808734,
        ]);

        $pilot = Pilot::query()->create([
            'corporation_id' => $corporation->id,
            'name' => 'Roman X',
            'eve_character_id' => 2117760320,
            'alliance_name' => 'The Guristaz Cartel',
        ]);

        $response = $this->actingAs($user)->post(route('intel.store'), [
            'codename' => 'Velvet Rabbit',
            'role' => 'agent',
            'status' => 'active',
            'pilot_id' => $pilot->id,
            'spy_alt_name' => 'Roman Shadow',
            'spy_alt_character_id' => 2122789024,
            'access_level' => 'Recruitment and structure access',
            'risk_level' => 'Medium',
            'start_date' => '2026-04-07',
            'end_date' => '2026-05-07',
            'mission_objective' => 'Embed within the target group and report weekly changes.',
            'handler_id' => null,
            'notes' => 'Handler-only compartment.',
        ]);

        $operative = IntelOperative::query()->where('codename', 'Velvet Rabbit')->firstOrFail();

        $response
            ->assertRedirect(route('intel.show', $operative))
            ->assertSessionHas('status', 'Intel operative Velvet Rabbit added.');

        $this->assertDatabaseHas('intel_operatives', [
            'codename' => 'Velvet Rabbit',
            'role' => 'agent',
            'pilot_id' => $pilot->id,
            'spy_alt_name' => 'Roman Shadow',
            'spy_alt_character_id' => 2122789024,
            'corporation_name' => 'Black Rabbits',
            'alliance_name' => 'The Guristaz Cartel',
        ]);

        $operative = $operative->fresh();
        $this->assertSame('Embed within the target group and report weekly changes.', $operative->mission_objective);
        $this->assertSame('2026-04-07', $operative->start_date?->toDateString());
        $this->assertSame('2026-05-07', $operative->end_date?->toDateString());

        Http::assertSent(function ($request) {
            $payload = $request->data();
            $fields = collect($payload['embeds'][0]['fields'] ?? []);

            return $request->url() === 'https://discord.example/intel-webhook'
                && ($payload['embeds'][0]['title'] ?? null) === 'Velvet Rabbit'
                && $fields->contains(fn ($field) => ($field['name'] ?? null) === 'Spy Alt' && ($field['value'] ?? null) === 'Roman Shadow (#2122789024)');
        });
    }

    public function test_admin_can_update_intel_operative(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $operative = IntelOperative::query()->create([
            'codename' => 'Velvet Rabbit',
            'role' => 'agent',
            'status' => 'active',
            'spy_alt_name' => 'Roman Shadow',
        ]);

        $response = $this->actingAs($user)->patch(route('intel.update', $operative), [
            'codename' => 'Velvet Rabbit',
            'role' => 'handler',
            'status' => 'dormant',
            'pilot_id' => null,
            'spy_alt_name' => 'Roman Shadow II',
            'spy_alt_character_id' => 2117760320,
            'corporation_name' => 'Black Rabbits',
            'alliance_name' => 'The Guristaz Cartel',
            'access_level' => 'HR',
            'risk_level' => 'High',
            'start_date' => '2026-04-07',
            'end_date' => '2026-06-07',
            'mission_objective' => 'Hold position and feed internal updates.',
            'handler_id' => null,
            'notes' => 'Updated notes.',
        ]);

        $response
            ->assertRedirect(route('intel.show', $operative))
            ->assertSessionHas('status', 'Intel operative Velvet Rabbit updated.');

        $this->assertDatabaseHas('intel_operatives', [
            'id' => $operative->id,
            'role' => 'handler',
            'status' => 'dormant',
            'spy_alt_name' => 'Roman Shadow II',
            'spy_alt_character_id' => 2117760320,
            'corporation_name' => 'Black Rabbits',
            'alliance_name' => 'The Guristaz Cartel',
        ]);
    }
}
