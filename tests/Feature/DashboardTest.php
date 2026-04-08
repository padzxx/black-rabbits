<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_page_loads_for_authenticated_member(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Test Capsuleer',
        ]);

        $response = $this->actingAs($user)->get('/');

        $response
            ->assertOk()
            ->assertSeeText('Black Rabbits Command')
            ->assertSeeText('Operational Overview')
            ->assertSeeText('Connected Directors')
            ->assertSeeText('Control Map');
    }
}
