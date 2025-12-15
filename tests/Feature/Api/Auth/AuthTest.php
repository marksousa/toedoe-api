<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);

test('user can login and receive token', function () {
    $user = \App\Models\User::factory()->create();

    $response = $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertOk();
    $response->assertJsonStructure([
        'token', 'user'
    ]);
});

test('user cannot login with incorrect credentials', function () {
    $user = \App\Models\User::factory()->create();

    $response = $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors('email');
});

test('user can register and receive token', function () {
    $payload = [
        'name' => 'Test User',
        'email' => $email = 'newuser@email.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ];

    $response = $this->postJson('/api/auth/register', $payload);

    $response->assertCreated();
    $response->assertJsonStructure(['token', 'user']);
    $this->assertDatabaseHas('users', ['email' => $email]);
});

test('user cannot register with invalid data', function () {
    $payload = [
        'name' => '',
        'email' => $email = 'wrongemailformat',
        'password' => 'shortp',
        'password_confirmation' => 'password123',
    ];

    $response = $this->postJson('/api/auth/register', $payload);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['name', 'email', 'password']);
});

test('authenticated user can logout', function () {
    $user = \App\Models\User::factory()->create();
    $token = $user->createToken('laravel_api_token')->plainTextToken;

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->postJson('/api/auth/logout');

    $response->assertNoContent();

    $this->app['auth']->forgetGuards();

    $this->assertDatabaseMissing('personal_access_tokens', [
        'tokenable_id' => $user->id,
        'name' => 'laravel_api_token',
    ]);

    $protected = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/user');
    $protected->assertUnauthorized();
});

test('unauthenticated user cannot access protected routes', function () {
    $response = $this->getJson('/api/user');
    $response->assertUnauthorized();
});

test('authenticated user can access protected routes', function () {
    $user = \App\Models\User::factory()->create();

    $this->actingAs($user);

    $response = $this->getJson('/api/user');
    $response->assertOk();
    $response->assertJson([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
    ]);
});
