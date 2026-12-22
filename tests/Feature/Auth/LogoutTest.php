<?php

use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;

describe('logout', function () {
    beforeEach(function () {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
    });

    test('should be able to log out after log in', function () {
        login();

        $this->postJson('/logout')
            ->assertOk()
            ->assertJson(['message' => 'Successful logout!']);
    });

    test('should get error without login', function () {
        $this->postJson('/logout')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    });
});
