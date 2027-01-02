<?php

use Database\Seeders\EventSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;

describe('create events', function () {
    beforeEach(function () {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(EventSeeder::class);
    });

    test('should be able to create an event with an admin user', function () {
        loginAsAdmin();

        $response = $this->postJson('/api/v1/events', [
            'title' => 'New event',
            'description' => 'This is the description of the new event',
            'location' => 'Pécs',
            'start' => '2027-04-05T09:00:00.000Z',
            'end' => '2027-04-05T10:00:00.000Z',
            'capacity' => 30,
        ])->assertCreated()
            ->assertJson(['data' => [
                'id' => 18,
                'title' => 'New event',
                'description' => 'This is the description of the new event',
                'location' => 'Pécs',
                'start' => '2027-04-05T09:00:00.000000Z',
                'end' => '2027-04-05T10:00:00.000000Z',
                'capacity' => 30,
                'user' => [
                    'id' => 1,
                    'email' => 'alice@example.com',
                    'email_verified_at' => null,
                    'first_name' => 'Alice',
                    'last_name' => 'Smith',
                    'roles' => ['admin'],
                ],
                'attending' => 0,
                'user_booking' => null,
            ]])->assertJsonStructure(['data' => [
                'updated_at',
                'created_at',
                'user' => [
                    'updated_at',
                    'created_at',
                ],
            ]]);

        expect($response->json('data.created_at'))->toBeDateString();
        expect($response->json('data.updated_at'))->toBeDateString();
        expect($response->json('data.user.updated_at'))->toBeDateString();
        expect($response->json('data.user.created_at'))->toBeDateString();

        $this->getJson('/api/v1/events/18')
            ->assertOk()
            ->assertJson(['data' => [
                'id' => 18,
                'title' => 'New event',
                'description' => 'This is the description of the new event',
                'location' => 'Pécs',
                'start' => '2027-04-05T09:00:00.000000Z',
                'end' => '2027-04-05T10:00:00.000000Z',
                'capacity' => 30,
                'user' => [
                    'id' => 1,
                    'email' => 'alice@example.com',
                    'email_verified_at' => null,
                    'first_name' => 'Alice',
                    'last_name' => 'Smith',
                    'roles' => ['admin'],
                ],
                'attending' => 0,
                'user_booking' => null,
            ]])->assertJsonStructure(['data' => [
                'updated_at',
                'created_at',
                'user' => [
                    'updated_at',
                    'created_at',
                ],
            ]]);
    });

    test('should be able to create an event with unlimited capacity', function () {
        loginAsAdmin();

        $this->postJson('/api/v1/events', [
            'title' => 'New event',
            'description' => 'This is the description of the new event',
            'location' => 'Pécs',
            'start' => '2027-04-05T09:00:00.000Z',
            'end' => '2027-04-05T10:00:00.000Z',
            'capacity' => null,
        ])->assertCreated();
    });

    test('should get an error if the user is not logged in', function () {
        $this->postJson('/api/v1/events', [
            'title' => 'New event',
            'description' => 'This is the description of the new event',
            'location' => 'Pécs',
            'start' => '2027-04-05T09:00:00.000Z',
            'end' => '2027-04-05T10:00:00.000Z',
            'capacity' => 30,
        ])->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    });

    test('should get an error if user is not an admin', function () {
        loginAsUser();

        $this->postJson('/api/v1/events', [
            'title' => 'New event',
            'description' => 'This is the description of the new event',
            'location' => 'Pécs',
            'start' => '2027-04-05T09:00:00.000Z',
            'end' => '2027-04-05T10:00:00.000Z',
            'capacity' => 30,
        ])->assertUnauthorized()
            ->assertJson(['message' => 'Unauthorized!']);
    });

    test('should get error for invalid title field', function () {
        loginAsAdmin();

        $this->postJson('/api/v1/events')
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'title' => ['title_required'],
            ]]);

        $this->postJson('/api/v1/events', [
            'title' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'title' => ['title_string'],
            ]]);

        $this->postJson('/api/v1/events', [
            'title' => 'a',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'title' => ['title_min_3'],
            ]]);

        $this->postJson('/api/v1/events', [
            'title' => str_repeat('a', 101),
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'title' => ['title_max_100'],
            ]]);
    });

    test('should get error for invalid description field', function () {
        loginAsAdmin();

        $this->postJson('/api/v1/events')
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'description' => ['description_required'],
            ]]);

        $this->postJson('/api/v1/events', [
            'description' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'description' => ['description_string'],
            ]]);

        $this->postJson('/api/v1/events', [
            'description' => 'a',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'description' => ['description_min_10'],
            ]]);

        $this->postJson('/api/v1/events', [
            'description' => str_repeat('a', 5001),
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'description' => ['description_max_5000'],
            ]]);
    });

    test('should get error for invalid location field', function () {
        loginAsAdmin();

        $this->postJson('/api/v1/events')
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'location' => ['location_required'],
            ]]);

        $this->postJson('/api/v1/events', [
            'location' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'location' => ['location_string'],
            ]]);

        $this->postJson('/api/v1/events', [
            'location' => 'a',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'location' => ['location_min_2'],
            ]]);

        $this->postJson('/api/v1/events', [
            'location' => str_repeat('a', 256),
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'location' => ['location_max_255'],
            ]]);
    });

    test('should get error for invalid capacity field', function () {
        loginAsAdmin();

        $this->postJson('/api/v1/events')
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'capacity' => ['capacity_required'],
            ]]);

        $this->postJson('/api/v1/events', [
            'capacity' => 'string',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'capacity' => ['capacity_integer'],
            ]]);

        $this->postJson('/api/v1/events', [
            'capacity' => 0,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'capacity' => ['capacity_min_1'],
            ]]);
    });

    test('should get error for invalid start field', function () {
        loginAsAdmin();

        $this->postJson('/api/v1/events')
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'start' => ['start_required'],
            ]]);

        $this->postJson('/api/v1/events', [
            'start' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'start' => ['start_date'],
            ]]);

        $this->postJson('/api/v1/events', [
            'start' => 'string',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'start' => ['start_date'],
            ]]);
    });

    test('should get error for invalid end field', function () {
        loginAsAdmin();

        $this->postJson('/api/v1/events')
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_required'],
            ]]);

        $this->postJson('/api/v1/events', [
            'end' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_date'],
            ]]);

        $this->postJson('/api/v1/events', [
            'end' => 'string',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_date'],
            ]]);

        $this->postJson('/api/v1/events', [
            'start' => '2027-04-05T10:00:00.000Z',
            'end' => '2027-04-05T09:00:00.000Z',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_after_or_equal'],
            ]]);
    });
});
