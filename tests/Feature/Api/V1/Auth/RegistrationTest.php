<?php

use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;

describe('registration', function () {
    beforeEach(function () {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
    });

    test('should create a user with valid data', function () {
        $response = $this->postJson('/api/v1/register', [
            'email' => 'john@example.com',
            'first_name' => 'John',
            'last_name' => 'Smith',
            'password' => 'password1234',
            'password_confirmation' => 'password1234',
        ])->assertCreated()
            ->assertJson(['data' => [
                'email' => 'john@example.com',
                'email_verified_at' => null,
                'first_name' => 'John',
                'last_name' => 'Smith',
                'roles' => ['user'],
            ]])
            ->assertJsonStructure(['data' => [
                'id',
                'updated_at',
                'created_at',
            ]]);

        expect($response->json('data.id'))->toBeInt();
        expect($response->json('data.created_at'))->toBeDateString();
        expect($response->json('data.updated_at'))->toBeDateString();
    });

    test('should be able to log in with the new user', function () {
        register('john@example.com', 'password1234');
        login('john@example.com', 'password1234');
    });

    test('should return error if email is already taken', function () {
        register('john@example.com', 'password1234');
        $this->postJson('/api/v1/register', [
            'email' => 'john@example.com',
            'first_name' => 'John',
            'last_name' => 'Smith',
            'password' => 'password1234',
            'password_confirmation' => 'password1234',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'email' => ['email_unique'],
            ]]);
    });

    test('should validate email field', function () {
        $this->postJson('/api/v1/register', [
            'email' => '',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'email' => ['email_required'],
            ]]);

        $this->postJson('/api/v1/register', [
            'email' => 'john@invalid!',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'email' => ['email_invalid'],
            ]]);

        $this->postJson('/api/v1/register', [
            'email' => str_repeat('a', 255).'@example.com',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'email' => ['email_invalid', 'email_max_255'],
            ]]);
    });

    test('should validate first name field', function () {
        $this->postJson('/api/v1/register', [
            'first_name' => '',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'first_name' => ['first_name_required'],
            ]]);

        $this->postJson('/api/v1/register', [
            'first_name' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'first_name' => ['first_name_string'],
            ]]);

        $this->postJson('/api/v1/register', [
            'first_name' => str_repeat('a', 101),
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'first_name' => ['first_name_max_100'],
            ]]);
    });

    test('should validate last name field', function () {
        $this->postJson('/api/v1/register', [
            'last_name' => '',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'last_name' => ['last_name_required'],
            ]]);

        $this->postJson('/api/v1/register', [
            'last_name' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'last_name' => ['last_name_string'],
            ]]);

        $this->postJson('/api/v1/register', [
            'last_name' => str_repeat('a', 101),
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'last_name' => ['last_name_max_100'],
            ]]);
    });

    test('should validate password fields', function () {
        $this->postJson('/api/v1/register', [
            'password' => '',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'password' => ['password_required'],
            ]]);

        $this->postJson('/api/v1/register', [
            'password' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'password' => ['password_string'],
            ]]);

        $this->postJson('/api/v1/register', [
            'password' => 'password',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'password' => ['password_min_12'],
            ]]);

        $this->postJson('/api/v1/register', [
            'password' => str_repeat('a', 129),
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'password' => ['password_max_128'],
            ]]);

        $this->postJson('/api/v1/register', [
            'password' => 'password1234',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'password' => ['password_confirmed'],
            ]]);

        $this->postJson('/api/v1/register', [
            'password' => 'password1234',
            'password_confirmation' => 'password12345',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'password' => ['password_confirmed'],
            ]]);
    });
});
