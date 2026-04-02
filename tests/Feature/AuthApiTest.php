<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_get_profile(): void
    {
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Invoker',
            'email' => 'invoker@example.com',
            'password' => 'secret123',
        ]);

        $registerResponse
            ->assertCreated()
            ->assertJsonPath('user.name', 'Invoker')
            ->assertJsonPath('user.best_score', 0);

        $meResponse = $this->getJson('/api/me');

        $meResponse
            ->assertOk()
            ->assertJsonPath('user.email', 'invoker@example.com');
    }

    public function test_user_can_login_update_profile_and_logout(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Juggernaut',
            'email' => 'jugg@example.com',
            'password' => 'secret123',
        ]);

        $this->postJson('/api/logout')->assertOk();

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'jugg@example.com',
            'password' => 'secret123',
        ]);

        $loginResponse->assertOk();

        $updateResponse = $this->putJson('/api/me', [
            'name' => 'Juggernaut Main',
            'email' => 'jugg@example.com',
            'password' => 'newsecret123',
        ]);

        $updateResponse
            ->assertOk()
            ->assertJsonPath('user.name', 'Juggernaut Main');

        $this->postJson('/api/logout')->assertOk();
        $this->getJson('/api/me')->assertUnauthorized();
    }
}
