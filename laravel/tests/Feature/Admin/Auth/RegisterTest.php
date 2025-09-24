<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_view_registration_form()
    {
        $response = $this->get(route('auth.register.page'));

        $response->assertStatus(200);
        $response->assertSee('Sign Up');
    }

    /** @test */
    public function user_can_register_with_valid_data()
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'testuser@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post(route('auth.register'), $payload);
        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'testuser@gmail.com',
            'name' => 'Test User',
        ]);
    }

    /** @test */
    public function user_cannot_register_with_invalid_data()
    {
        $payload = [
            'name' => '',
            'email' => 'testuser.com',
            'password' => 'passwor123',
            'password_confirmation' => 'pass123',
        ];
        $response = $this->post(route('auth.register'), $payload);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }
}
