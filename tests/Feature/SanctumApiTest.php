<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SanctumApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_protected_cars_route(): void
    {
        $this->getJson('/api/cars')->assertUnauthorized();
    }

    public function test_cors_allows_external_frontend_origin(): void
    {
        config(['cors.allowed_origins' => ['http://127.0.0.1:5173']]);

        $this->withHeader('Origin', 'http://127.0.0.1:5173')
            ->getJson('/api/ping')
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'http://127.0.0.1:5173');
    }

    public function test_register_creates_user_and_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Vadim Petruchik',
            'email' => 'vadim@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'device_name' => 'exam-client',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.email', 'vadim@example.com')
            ->assertJsonStructure(['access_token']);

        $this->assertDatabaseHas('users', ['email' => 'vadim@example.com']);
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_login_returns_token_and_profile_uses_token(): void
    {
        User::factory()->create([
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'student@example.com',
            'password' => 'password',
            'device_name' => 'exam-client',
        ]);

        $token = $response
            ->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->json('access_token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('data.email', 'student@example.com');
    }

    public function test_authenticated_user_can_manage_cars(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $created = $this->postJson('/api/cars', [
            'brand' => 'Toyota',
            'model' => 'Camry',
            'manufacture_year' => 2021,
            'vin' => 'JTDBR32E520123456',
            'registration_number' => 'A123BC',
            'daily_price' => 4500,
            'status' => 'available',
        ]);

        $carId = $created
            ->assertCreated()
            ->assertJsonPath('data.brand', 'Toyota')
            ->json('data.id');

        $this->getJson('/api/cars/'.$carId)
            ->assertOk()
            ->assertJsonPath('data.model', 'Camry');

        $this->patchJson('/api/cars/'.$carId, [
            'status' => 'service',
            'daily_price' => 4700,
        ])
            ->assertOk()
            ->assertJsonPath('data.status', 'service')
            ->assertJsonPath('data.daily_price', 4700);

        $this->deleteJson('/api/cars/'.$carId)->assertNoContent();
        $this->assertDatabaseMissing('cars', ['id' => $carId]);
    }
}
