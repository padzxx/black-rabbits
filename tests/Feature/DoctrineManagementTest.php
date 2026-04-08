<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctrineManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_role_can_view_doctrines_screen(): void
    {
        $user = User::factory()->create(['role' => 'corp_director']);

        $this->actingAs($user)
            ->get(route('doctrines.index'))
            ->assertOk()
            ->assertSee('Doctrine Library');
    }
}
