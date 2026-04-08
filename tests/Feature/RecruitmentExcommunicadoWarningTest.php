<?php

namespace Tests\Feature;

use App\Models\Excommunicado;
use App\Models\RecruitmentApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecruitmentExcommunicadoWarningTest extends TestCase
{
    use RefreshDatabase;

    public function test_recruitment_lookup_flags_excommunicado_pilot(): void
    {
        Excommunicado::query()->create([
            'character_id' => 2117760320,
            'character_name' => 'Roman X',
            'banned_by' => 'Command',
            'banned_at' => now()->toDateString(),
            'notes' => 'Do not admit to corporation.',
        ]);

        Http::fake([
            'https://esi.evetech.net/latest/universe/ids/' => Http::response([
                'characters' => [
                    ['id' => 2117760320, 'name' => 'Roman X'],
                ],
            ]),
        ]);

        $this->postJson(route('recruitment.lookup-character'), [
            'character_name' => 'Roman X',
        ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'character_id' => 2117760320,
                'is_excommunicado' => true,
            ])
            ->assertJsonPath('excommunicado.character_name', 'Roman X');
    }

    public function test_recruiter_dossier_shows_excommunicado_warning_for_main_and_alt(): void
    {
        $manager = User::factory()->create([
            'role' => 'recruitment_manager',
            'eve_character_name' => 'Recruiter Capsuleer',
        ]);

        Excommunicado::query()->create([
            'character_id' => 2117760320,
            'character_name' => 'Roman X',
            'banned_by' => 'Command',
            'banned_at' => now()->toDateString(),
            'notes' => 'Main denial note.',
        ]);

        Excommunicado::query()->create([
            'character_id' => 2117760321,
            'character_name' => 'Roman Alt',
            'banned_by' => 'Command',
            'banned_at' => now()->toDateString(),
            'notes' => 'Alt denial note.',
        ]);

        $application = RecruitmentApplication::query()->create([
            'pilot_name' => 'Roman X',
            'character_name' => 'Roman X',
            'main_pilot_name' => 'Roman X',
            'eve_character_id' => 2117760320,
            'status' => 'pending',
            'alts' => ['Roman Alt'],
            'alt_character_ids' => ['2117760321'],
        ]);

        $response = $this->actingAs($manager)->get(route('recruitment.show', $application));

        $response
            ->assertOk()
            ->assertSeeText('Excommunicado Match')
            ->assertSeeText('Roman X is on the denial list.')
            ->assertSeeText('Alt denial note.')
            ->assertSeeText('Denied');
    }

    public function test_submission_is_blocked_when_main_pilot_is_excommunicado(): void
    {
        Excommunicado::query()->create([
            'character_id' => 2117760320,
            'character_name' => 'Roman X',
            'banned_by' => 'Command',
            'banned_at' => now()->toDateString(),
            'notes' => 'Main denial note.',
        ]);

        $response = $this->from(route('recruitment.form'))->post(route('recruitment.store'), [
            'discord_name' => 'Roman X',
            'character_name' => 'Roman X',
            'character_id' => '2117760320',
            'main_pilot_name' => 'Roman X',
        ]);

        $response
            ->assertRedirect(route('recruitment.form'))
            ->assertSessionHasErrors('character_name');

        $this->assertDatabaseCount('recruitment_applications', 0);
    }

    public function test_submission_is_blocked_when_declared_alt_is_excommunicado(): void
    {
        Excommunicado::query()->create([
            'character_id' => 2117760321,
            'character_name' => 'Roman Alt',
            'banned_by' => 'Command',
            'banned_at' => now()->toDateString(),
            'notes' => 'Alt denial note.',
        ]);

        $response = $this->from(route('recruitment.form'))->post(route('recruitment.store'), [
            'discord_name' => 'Roman X',
            'character_name' => 'Roman X',
            'character_id' => '2117760320',
            'main_pilot_name' => 'Roman X',
            'alts' => ['Roman Alt'],
            'alt_character_ids' => ['2117760321'],
        ]);

        $response
            ->assertRedirect(route('recruitment.form'))
            ->assertSessionHasErrors('character_name');

        $this->assertDatabaseCount('recruitment_applications', 0);
    }
}
