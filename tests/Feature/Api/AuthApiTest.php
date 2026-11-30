<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_customer_and_returns_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'API Customer',
            'email' => 'apicustomer@cargotrace.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['message', 'user' => ['id', 'name', 'email', 'role'], 'token']);

        $this->assertDatabaseHas('users', [
            'email' => 'apicustomer@cargotrace.test',
            'role' => 'customer',
        ]);
    }

    public function test_login_returns_sanctum_token(): void
    {
        User::factory()->create([
            'email' => 'operator@cargotrace.test',
            'password' => Hash::make('secret123'),
            'role' => 'logistics_operator',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'operator@cargotrace.test',
            'password' => 'secret123',
        ]);

        $response->assertOk()
            ->assertJsonPath('user.role', 'logistics_operator')
            ->assertJsonStructure(['token']);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'user@cargotrace.test',
            'password' => Hash::make('correct-pass'),
        ]);

        $this->postJson('/api/login', [
            'email' => 'user@cargotrace.test',
            'password' => 'wrong-pass',
        ])->assertStatus(422);
    }

    public function test_authenticated_user_can_fetch_profile_and_logout(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $token = $user->createToken('test-token')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('user.email', $user->email);

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_unauthenticated_api_request_returns_401(): void
    {
        $this->getJson('/api/shipments')->assertUnauthorized();
        $this->getJson('/api/user')->assertUnauthorized();
    }
}
