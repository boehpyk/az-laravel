<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;
use Illuminate\Support\Facades\Auth;

class LoginTest extends TestCase
{
    use RefreshDatabase;
    /**
     * Test if user can view login page
     *
     * @return void
     */
    public function testUserCanViewLoginForm()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSuccessful();
        $response->assertViewIs('auth.login');
    }

    /**
     * Test if logined user cannot view login form
     * @return void
     */
    public function testLoginedUserCannotViewLoginForm()
    {
        $user = User::factory()->make();
        $response = $this->actingAs($user)->get('/login');
        $response->assertRedirect('/home');
    }

    /**
     * Test if user can login with correct
     * @return void
     */
    public function testUserCanLoginWithCorrectCredentials()
    {
        $user = User::factory()->create([
            'password'  => bcrypt($password = 'i-love-laravel'),
            'type'      => 'TestUser',
        ]);
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => $password,
        ]);
        $response->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test User cannot login with wrong credentials
     * @return void
     */
    public function testUserCannotLoginWithWrongCredentials()
    {
        $user = User::factory()->create([
            'password' => bcrypt('i-love-laravel'),
            'type'      => 'TestUser',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'invalid-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertTrue(session()->hasOldInput('email'));
        $this->assertFalse(session()->hasOldInput('password'));
        $this->assertGuest();
    }

    public function testRememberMeFunctionality()
    {
        $user = User::factory()->create([
            'id' => random_int(1, 100),
            'password' => bcrypt($password = 'i-love-laravel'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => $password,
            'remember' => 'on',
        ]);

        $response->assertRedirect('/home');
        $response->assertCookie(Auth::guard()->getRecallerName(), vsprintf('%s|%s|%s', [
            $user->id,
            $user->getRememberToken(),
            Auth::guard()->hashPasswordForCookie($user->password),
        ]));
        $this->assertAuthenticatedAs($user);
    }
}
