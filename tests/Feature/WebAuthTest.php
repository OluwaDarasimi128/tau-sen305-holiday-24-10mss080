<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_password_is_hashed(): void
    {
        $this->get('/register')->assertOk();
        $this->post('/register', [
            'name' => 'Test Writer',
            'email' => 'writer@example.test',
            'password' => 'StrongPassword2027!',
            'password_confirmation' => 'StrongPassword2027!',
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'writer@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('StrongPassword2027!', $user->password));
    }

    public function test_user_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create(['password' => Hash::make('SecretPass2027!')]);
        $this->get('/login')->assertOk();
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'SecretPass2027!',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'missing@example.test',
            'password' => 'WrongPassword',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
