<?php

namespace Tests\Feature;

use App\Models\Pilot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PilotLinkManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_corp_director_can_link_a_pilot_under_a_main(): void
    {
        $director = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Roman X',
        ]);

        $main = Pilot::query()->create([
            'name' => 'Main Pilot',
            'eve_character_id' => 111,
            'character_type' => 'member',
        ]);

        $alt = Pilot::query()->create([
            'name' => 'Alt Pilot',
            'eve_character_id' => 222,
            'character_type' => 'member',
        ]);

        $response = $this->actingAs($director)->patch(route('pilots.link.update', $alt), [
            'main_pilot_id' => $main->id,
        ]);

        $response->assertRedirect(route('pilots.show', $alt));
        $this->assertSame($main->id, $alt->fresh()->main_pilot_id);
        $this->assertSame('alt', $alt->fresh()->character_type);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'pilot.link_updated',
            'user_id' => $director->id,
            'subject_type' => Pilot::class,
            'subject_id' => $alt->id,
        ]);
    }

    public function test_corp_director_can_detach_an_alt_back_to_self(): void
    {
        $director = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Roman X',
        ]);

        $main = Pilot::query()->create([
            'name' => 'Main Pilot',
            'eve_character_id' => 111,
            'character_type' => 'member',
        ]);

        $alt = Pilot::query()->create([
            'name' => 'Alt Pilot',
            'eve_character_id' => 222,
            'character_type' => 'alt',
            'main_pilot_id' => $main->id,
        ]);

        $response = $this->actingAs($director)->patch(route('pilots.link.update', $alt), [
            'main_pilot_id' => '',
        ]);

        $response->assertRedirect(route('pilots.show', $alt));
        $this->assertNull($alt->fresh()->main_pilot_id);
        $this->assertSame('member', $alt->fresh()->character_type);
    }

    public function test_link_update_blocks_main_alt_loops(): void
    {
        $director = User::factory()->create([
            'role' => 'corp_director',
            'eve_character_name' => 'Roman X',
        ]);

        $main = Pilot::query()->create([
            'name' => 'Main Pilot',
            'eve_character_id' => 111,
            'character_type' => 'member',
        ]);

        $alt = Pilot::query()->create([
            'name' => 'Alt Pilot',
            'eve_character_id' => 222,
            'character_type' => 'alt',
            'main_pilot_id' => $main->id,
        ]);

        $response = $this->from(route('pilots.show', $main))
            ->actingAs($director)
            ->patch(route('pilots.link.update', $main), [
                'main_pilot_id' => $alt->id,
            ]);

        $response->assertRedirect(route('pilots.show', $main));
        $response->assertSessionHasErrors('main_pilot_id');
        $this->assertNull($main->fresh()->main_pilot_id);
    }
}
