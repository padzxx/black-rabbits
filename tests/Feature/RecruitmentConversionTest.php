<?php

namespace Tests\Feature;

use App\Models\RecruitmentApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecruitmentConversionTest extends TestCase
{
    use RefreshDatabase;

    public function test_recruitment_manager_can_convert_applicant_to_pilot(): void
    {
        $manager = User::factory()->create([
            'role' => 'recruitment_manager',
            'eve_character_name' => 'Recruiter Capsuleer',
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

        $response = $this->actingAs($manager)->post(route('recruitment.convert', $application));

        $application->refresh();

        $response->assertRedirect(route('pilots.show', $application->converted_pilot_id));
        $this->assertNotNull($application->converted_pilot_id);
        $this->assertNotNull($application->converted_at);
        $this->assertSame('accepted', $application->status);
        $this->assertDatabaseHas('pilots', [
            'id' => $application->converted_pilot_id,
            'name' => 'Roman X',
            'eve_character_id' => 2117760320,
        ]);
        $this->assertDatabaseHas('pilots', [
            'name' => 'Roman Alt',
            'eve_character_id' => 2117760321,
            'main_pilot_id' => $application->converted_pilot_id,
        ]);
    }
}
