<?php

namespace Tests\Feature\Admin\Auth;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;

class AdminEventCreateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test if unlogined user cannot access admin area
     *
     * @return void
     */
    public function testUnloginedUserCannotAccessAdminArea()
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    /**
     * Test if simple user cannot access admin area
     *
     * @return void
     */
    public function testSimpleUserCannotAccessAdminArea()
    {
        $user = User::factory()->make();
        $response = $this->actingAs($user)->get('/admin');
        $response->assertStatus(403);
    }

    /**
     * Test if super admin user can access admin area
     *
     * @return void
     */
    public function testSuperAdminUserCannotAccessAdminArea()
    {
        $user = User::factory()->create([
            'type'      => 'supaBoss',
        ]);

        $response = $this->actingAs($user)->get('/admin/');
        $response->assertSuccessful();
    }

}
