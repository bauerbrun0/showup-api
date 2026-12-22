<?php

use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;

describe('login', function () {
    beforeEach(function () {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
    });

    test('should log in with correct credentials', function () {
        $this->postJson('/login', [
            'email' => 'alice@example.com',
            'password' => 'password',
        ])->assertOk();

        $this->getJson('/api/v1/users/me')
            ->assertOk()
            ->assertJson(['data' => ['email' => 'alice@example.com']]);
    });

    test('should get error with wrong credentials', function () {
        $this->postJson('/login', [
            'email' => 'alice@example.com',
            'password' => 'wrong_password',
        ])->assertUnauthorized()
            ->assertJson(['message' => 'Wrong credentials!']);
    });

    test('should require email and password', function () {
        $this->postJson('/login', [
            'email' => '',
            'password' => '',
        ])->assertUnprocessable()
            ->assertJson([
                'errors' => [
                    'email' => ['email_required'],
                    'password' => ['password_required'],
                ],
            ]);
    });

    test('should validate email format', function () {
        $this->postJson('/login', [
            'email' => 'invalid',
            'password' => 'password',
        ])->assertUnprocessable()
            ->assertJson([
                'errors' => [
                    'email' => ['email_invalid'],
                ],
            ]);
    });
});
