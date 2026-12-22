<?php

use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;

describe('logout', function () {
    beforeEach(function () {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
    });

    test('should be able to log out after log in', function () {
        loginAsAdmin();

        $this->postJson('/logout')
            ->assertOk()
            ->assertJson(['message' => 'Successful logout!']);

        Auth::forgetGuards();

        $this->getJson('/api/v1/users/me')
            ->assertUnauthorized();

    });

    test('should get error without login', function () {
        $this->postJson('/logout')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    });
});
