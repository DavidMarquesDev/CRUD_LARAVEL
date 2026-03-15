<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;

use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;

it('realiza login e retorna token bearer', function (): void {
    $user = User::factory()->create([
        'password' => Hash::make('12345678'),
    ]);

    $response = postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => '12345678',
    ]);

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.email', $user->email)
        ->assertJsonStructure([
            'data' => [
                'token',
                'token_type',
                'abilities',
            ],
        ]);
});

it('retorna dados do usuário autenticado no endpoint me', function (): void {
    $user = User::factory()->create();
    Sanctum::actingAs($user, ['companies.read']);

    $response = getJson('/api/v1/auth/me');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.email', $user->email);
});

it('realiza logout e revoga o token atual', function (): void {
    $user = User::factory()->create([
        'password' => Hash::make('12345678'),
    ]);

    $loginResponse = postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => '12345678',
    ])->assertOk();

    expect(PersonalAccessToken::query()->count())->toBe(1);

    $token = (string) $loginResponse->json('data.token');

    postJson('/api/v1/auth/logout', [], [
        'Authorization' => "Bearer {$token}",
    ])
        ->assertOk()
        ->assertJsonPath('success', true);

    expect(PersonalAccessToken::query()->count())->toBe(0);
});
