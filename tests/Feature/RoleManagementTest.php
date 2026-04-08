<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_role_management_screen(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'eve_character_name' => 'Admin Capsuleer',
        ]);

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response
            ->assertOk()
            ->assertSeeText('Alliance access and visibility control')
            ->assertSeeText('Authenticated alliance users');
    }

    public function test_admin_can_update_another_users_role(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'eve_character_name' => 'Admin Capsuleer',
        ]);

        $target = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Target Capsuleer',
        ]);

        $response = $this->actingAs($admin)->patch(route('users.update', $target), [
            'role' => 'recruitment_manager',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertSame('recruitment_manager', $target->fresh()->role);
    }

    public function test_member_cannot_view_role_management_screen(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'eve_character_name' => 'Line Member',
        ]);

        $response = $this->actingAs($member)->get(route('users.index'));

        $response->assertRedirect(route('dashboard'));
    }
}
