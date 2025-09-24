<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_view_login_form()
    {
        $response = $this->get(route('auth.login.page'));

        $response->assertStatus(200);
        $response->assertSee('Sign In');
    }

    /** @test */
    public function user_can_login_with_valid_data()
    {
        $user = User::factory()->create([
            'email' => 'testuser@gmail.com',
            'password' => Hash::make('password123')
        ]);
        $payload = [
            'email' => 'testuser@gmail.com',
            'password' => 'password123',
        ];

        $response = $this->post(route('auth.login'), $payload);
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('admin.index'));
    }

    /** @test */
    public function user_cannot_login_with_invalid_data()
    {
        $user = User::factory()->create([
            'email' => 'testuser@gmail.com',
            'password' => Hash::make('password123')
        ]);

        $payload = [
            'email' => 'testuser@gmail.com',
            'password' => 'wrongpassword',
        ];

        $this->get(route('auth.login.page'));
        $response = $this->post(route('auth.login'), $payload);
        $this->assertGuest();
        $response->assertRedirect(route('auth.login.page'));
    }
}
