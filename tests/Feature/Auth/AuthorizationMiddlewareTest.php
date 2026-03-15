<?php

declare(strict_types=1);

use App\Models\User;
use Laravel\Sanctum\Sanctum;

use function Pest\Laravel\getJson;

it('bloqueia acesso sem habilidade products.read', function (): void {
    $user = User::factory()->create();
    Sanctum::actingAs($user, ['companies.read']);

    getJson('/api/v1/products')
        ->assertForbidden()
        ->assertJsonPath('success', false);
});

it('permite acesso com habilidade products.read', function (): void {
    $user = User::factory()->create();
    Sanctum::actingAs($user, ['products.read']);

    getJson('/api/v1/products')
        ->assertOk()
        ->assertJsonPath('success', true);
});
