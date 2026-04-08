<?php

namespace Tests\Feature;

use App\Models\Excommunicado;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExcommunicadoManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_recruitment_manager_can_view_excommunicado_screen(): void
    {
        $user = User::factory()->create([
            'role' => 'recruitment_manager',
            'eve_character_name' => 'Roman X',
        ]);

        $response = $this->actingAs($user)->get(route('excommunicados.index'));

        $response
            ->assertOk()
            ->assertSeeText('Excommunicado list')
            ->assertSeeText('Recruiter screening database');
    }

    public function test_lookup_reports_when_pilot_is_already_banned(): void
    {
        $user = User::factory()->create([
            'role' => 'recruitment_manager',
            'eve_character_name' => 'Roman X',
        ]);

        Excommunicado::query()->create([
            'character_id' => 2117760320,
            'character_name' => 'Roman X',
            'banned_by' => 'Command',
            'banned_at' => now()->toDateString(),
        ]);

        Http::fake([
            'https://esi.evetech.net/latest/universe/ids/' => Http::response([
                'characters' => [
                    ['id' => 2117760320, 'name' => 'Roman X'],
                ],
            ]),
        ]);

        $this->actingAs($user)
            ->postJson(route('excommunicados.lookup-character'), [
                'character_name' => 'Roman X',
            ])
            ->assertOk()
            ->assertJson([
                'character_id' => 2117760320,
                'character_name' => 'Roman X',
                'already_banned' => true,
            ]);
    }

    public function test_recruitment_manager_can_add_and_remove_excommunicado_entry(): void
    {
        $user = User::factory()->create([
            'role' => 'recruitment_manager',
            'eve_character_name' => 'Roman X',
        ]);

        $this->actingAs($user)
            ->post(route('excommunicados.store'), [
                'character_id' => 2122789024,
                'character_name' => 'Overheated CPU',
                'banned_by' => 'Roman X',
                'banned_at' => now()->toDateString(),
                'notes' => 'Awoxing suspicion and recruitment denial.',
            ])
            ->assertRedirect(route('excommunicados.index'));

        $entry = Excommunicado::query()->first();

        $this->assertNotNull($entry);
        $this->assertSame('Overheated CPU', $entry->character_name);

        $this->actingAs($user)
            ->delete(route('excommunicados.destroy', $entry))
            ->assertRedirect(route('excommunicados.index'));

        $this->assertDatabaseCount('excommunicados', 0);
    }
}
