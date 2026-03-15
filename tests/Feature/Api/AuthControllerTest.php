<?php

namespace Tests\Feature\Api;

use App\Models\ApiUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Passport;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('passport:client', [
            '--personal' => true,
            '--name' => 'Test Personal Access Client',
            '--provider' => 'api_users',
            '--no-interaction' => true,
        ]);
    }

    public function test_login_with_valid_credentials()
    {
        $password = 'password123';
        $user = ApiUser::create([
            'username' => 'testuser',
            'password' => Hash::make($password),
            'is_active' => true,
            'name' => 'Test User'
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'testuser',
            'password' => $password,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status_code',
                'message',
                'error',
                'data' => [
                    'token_type',
                    'expires_in',
                    'access_token',
                ]
            ])
            ->assertJsonPath('error', false)
            ->assertJsonPath('message', 'Login successful');
    }

    public function test_login_with_invalid_credentials()
    {
        ApiUser::create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
            'is_active' => true,
            'name' => 'Test User'
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'testuser',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'error' => true,
                'message' => 'Invalid credentials!',
            ]);
    }

    public function test_login_with_inactive_user()
    {
        $password = 'password123';
        ApiUser::create([
            'username' => 'inactiveuser',
            'password' => Hash::make($password),
            'is_active' => false,
            'name' => 'Inactive User'
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'inactiveuser',
            'password' => $password,
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'error' => true,
                'message' => 'API user is inactive',
            ]);
    }

    public function test_login_validation_errors()
    {
        $response = $this->postJson('/api/login', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['username', 'password']);
    }
}
