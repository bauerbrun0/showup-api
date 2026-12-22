<?php

use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;

describe('user profile', function () {
    beforeEach(function () {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
    });

    test('should get an error without authentication', function () {
        $this->getJson('/api/v1/users/me')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    });

    test('should return correct user info with authentication', function () {
        $this->postJson('/login', [
            'email' => 'alice@example.com',
            'password' => 'password',
        ])->assertOk();

        $response = $this->getJson('/api/v1/users/me')
            ->assertOk()
            ->assertJson(['data' => [
                'id' => 1,
                'email' => 'alice@example.com',
                'email_verified_at' => null,
                'first_name' => 'Alice',
                'last_name' => 'Smith',
                'roles' => ['admin'],
            ]])
            ->assertJsonStructure(['data' => [
                'updated_at',
                'created_at',
            ]]);

        expect($response->json('data.created_at'))->toBeString()
            ->and(strtotime($response->json('data.created_at')))->toBeInt();

        expect($response->json('data.updated_at'))->toBeString()
            ->and(strtotime($response->json('data.updated_at')))->toBeInt();
    });
});
