<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWT;
use Tests\TestCase;

class JwtAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => str_repeat('t', 64), 'jwt.blacklist_enabled' => true, 'jwt.blacklist_grace_period' => 0]);
    }

    private function resetAuthState(): void
    {
        Auth::forgetGuards();
        Auth::shouldUse('web');
        app(JWT::class)->unsetToken();
    }

    public function test_registration_returns_jwt_and_duplicates_are_rejected(): void
    {
        $data = [
            'name' => 'API Writer',
            'email' => 'apiwriter@example.test',
            'password' => 'LocalPass2027!',
            'password_confirmation' => 'LocalPass2027!',
        ];
        $this->postJson('/api/v1/auth/register', $data)->assertCreated()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'user'])
            ->assertJsonPath('user.email', $data['email']);
        $this->resetAuthState();
        $this->postJson('/api/v1/auth/register', $data)->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_login_me_refresh_and_logout_use_real_bearer_tokens(): void
    {
        $user = User::factory()->create(['password' => Hash::make('LocalPass2027!')]);

        $token = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email, 'password' => 'LocalPass2027!',
        ])->assertOk()->json('access_token');
        $this->assertIsString($token);

        $this->resetAuthState();
        $this->getJson('/api/v1/auth/me', ['Authorization' => 'Bearer '.$token])
            ->assertOk()->assertJsonPath('data.id', $user->id);
        $this->resetAuthState();
        $newToken = $this->postJson('/api/v1/auth/refresh', [], ['Authorization' => 'Bearer '.$token])
            ->assertOk()->json('access_token');
        $this->assertIsString($newToken);
        $this->assertNotSame($token, $newToken);

        $this->resetAuthState();
        $this->getJson('/api/v1/auth/me', ['Authorization' => 'Bearer '.$token])->assertUnauthorized();
        $this->resetAuthState();
        $this->postJson('/api/v1/auth/logout', [], ['Authorization' => 'Bearer '.$newToken])->assertOk();
        $this->resetAuthState();
        $this->getJson('/api/v1/auth/me', ['Authorization' => 'Bearer '.$newToken])->assertUnauthorized();
    }

    public function test_missing_or_invalid_credentials_return_401(): void
    {
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
        $this->postJson('/api/v1/auth/login', ['email' => 'unknown@example.test', 'password' => 'bad-password'])
            ->assertUnauthorized();
    }
}
