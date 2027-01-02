<?php

use Database\Seeders\EventSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;

describe('update events', function () {
    beforeEach(function () {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(EventSeeder::class);
    });

    test('should be able to update an event as an admin user', function () {
        loginAsAdmin();

        $response = $this->patchJson('/api/v1/events/1', [
            'title' => 'New title',
            'description' => 'This is the new description of the event',
            'location' => 'New Location',
            'start' => '2027-04-06T09:00:00.000Z',
            'end' => '2027-04-06T10:00:00.000Z',
            'capacity' => 40,
        ])->assertOk()
            ->assertJson(['data' => [
                'id' => 1,
                'title' => 'New title',
                'description' => 'This is the new description of the event',
                'location' => 'New Location',
                'start' => '2027-04-06T09:00:00.000000Z',
                'end' => '2027-04-06T10:00:00.000000Z',
                'capacity' => 40,
                'user' => [
                    'id' => 1,
                    'email' => 'alice@example.com',
                    'email_verified_at' => null,
                    'first_name' => 'Alice',
                    'last_name' => 'Smith',
                    'roles' => ['admin'],
                ],
            ]])->assertJsonStructure(['data' => [
                'updated_at',
                'created_at',
                'user' => [
                    'updated_at',
                    'created_at',
                ],
                'attending',
                'user_booking',
            ]]);

        expect($response->json('data.created_at'))->toBeDateString();
        expect($response->json('data.updated_at'))->toBeDateString();
        expect($response->json('data.user.updated_at'))->toBeDateString();
        expect($response->json('data.user.created_at'))->toBeDateString();

        $this->getJson('/api/v1/events/1')
            ->assertOk()
            ->assertJson(['data' => [
                'id' => 1,
                'title' => 'New title',
                'description' => 'This is the new description of the event',
                'location' => 'New Location',
                'start' => '2027-04-06T09:00:00.000000Z',
                'end' => '2027-04-06T10:00:00.000000Z',
                'capacity' => 40,
                'user' => [
                    'id' => 1,
                    'email' => 'alice@example.com',
                    'email_verified_at' => null,
                    'first_name' => 'Alice',
                    'last_name' => 'Smith',
                    'roles' => ['admin'],
                ],
            ]])->assertJsonStructure(['data' => [
                'updated_at',
                'created_at',
                'user' => [
                    'updated_at',
                    'created_at',
                ],
                'attending',
                'user_booking',
            ]]);
    });

    test('should be able to update an event when the creator is someone else', function () {
        loginAsAdmin();

        $response = $this->patchJson('/api/v1/events/2', [
            'title' => 'New title',
            'description' => 'This is the new description of the event',
            'location' => 'New Location',
            'start' => '2027-04-06T09:00:00.000Z',
            'end' => '2027-04-06T10:00:00.000Z',
            'capacity' => 40,
        ])->assertOk()
            ->assertJson(['data' => [
                'id' => 2,
                'title' => 'New title',
                'description' => 'This is the new description of the event',
                'location' => 'New Location',
                'start' => '2027-04-06T09:00:00.000000Z',
                'end' => '2027-04-06T10:00:00.000000Z',
                'capacity' => 40,
                'user' => [
                    'id' => 2,
                    'email' => 'robert@example.com',
                    'email_verified_at' => null,
                    'first_name' => 'Robert',
                    'last_name' => 'Smith',
                    'roles' => ['admin'],
                ],
            ]])->assertJsonStructure(['data' => [
                'updated_at',
                'created_at',
                'user' => [
                    'updated_at',
                    'created_at',
                ],
                'attending',
                'user_booking',
            ]]);

        expect($response->json('data.created_at'))->toBeDateString();
        expect($response->json('data.updated_at'))->toBeDateString();
        expect($response->json('data.user.updated_at'))->toBeDateString();
        expect($response->json('data.user.created_at'))->toBeDateString();

        $this->getJson('/api/v1/events/2')
            ->assertOk()
            ->assertJson(['data' => [
                'id' => 2,
                'title' => 'New title',
                'description' => 'This is the new description of the event',
                'location' => 'New Location',
                'start' => '2027-04-06T09:00:00.000000Z',
                'end' => '2027-04-06T10:00:00.000000Z',
                'capacity' => 40,
                'user' => [
                    'id' => 2,
                    'email' => 'robert@example.com',
                    'email_verified_at' => null,
                    'first_name' => 'Robert',
                    'last_name' => 'Smith',
                    'roles' => ['admin'],
                ],
            ]])->assertJsonStructure(['data' => [
                'updated_at',
                'created_at',
                'user' => [
                    'updated_at',
                    'created_at',
                ],
                'attending',
                'user_booking',
            ]]);
    });

    test('should be able to update individual fields', function () {
        loginAsAdmin();

        $this->patchJson('/api/v1/events/1', [
            'title' => 'New title',
        ])->assertOk()->assertJson(['data' => [
            'title' => 'New title',
        ]]);

        $this->patchJson('/api/v1/events/1', [
            'description' => 'This is the new description of the event',
        ])->assertOk()->assertJson(['data' => [
            'description' => 'This is the new description of the event',
        ]]);

        $this->patchJson('/api/v1/events/1', [
            'location' => 'New Location',
        ])->assertOk()->assertJson(['data' => [
            'location' => 'New Location',
        ]]);

        $this->patchJson('/api/v1/events/1', [
            'start' => '2027-03-01T09:00:00.000000Z',
        ])->assertOk()->assertJson(['data' => [
            'start' => '2027-03-01T09:00:00.000000Z',
        ]]);

        $this->patchJson('/api/v1/events/1', [
            'end' => '2027-04-10T09:00:00.000000Z',
        ])->assertOk()->assertJson(['data' => [
            'end' => '2027-04-10T09:00:00.000000Z',
        ]]);

        $this->patchJson('/api/v1/events/1', [
            'capacity' => 200,
        ])->assertOk()->assertJson(['data' => [
            'capacity' => 200,
        ]]);
    });

    test('should not be able to update the owner', function () {
        loginAsAdmin();

        $this->patchJson('/api/v1/events/1', [
            'user_id' => 2,
            'title' => 'New title',
        ])->assertOk()->assertJson(['data' => [
            'title' => 'New title',
            'user' => [
                'id' => 1,
            ],
        ]]);
    });

    test('should get an error if the user is not logged in', function () {
        $this->patchJson('/api/v1/events/1', [
            'title' => 'New title',
            'description' => 'This is the new description of the event',
            'location' => 'New Location',
            'start' => '2027-04-06T09:00:00.000Z',
            'end' => '2027-04-06T10:00:00.000Z',
            'capacity' => 40,
        ])->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    });

    test('should get an error if user is not an admin', function () {
        loginAsUser();

        $this->patchJson('/api/v1/events/1', [
            'title' => 'New title',
            'description' => 'This is the new description of the event',
            'location' => 'New Location',
            'start' => '2027-04-06T09:00:00.000Z',
            'end' => '2027-04-06T10:00:00.000Z',
            'capacity' => 40,
        ])->assertUnauthorized()
            ->assertJson(['message' => 'Unauthorized!']);
    });

    test('should get error for invalid title field', function () {
        loginAsAdmin();

        $this->patchJson('/api/v1/events/1', [
            'title' => '',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'title' => ['title_required'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'title' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'title' => ['title_string'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'title' => 'a',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'title' => ['title_min_3'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'title' => str_repeat('a', 101),
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'title' => ['title_max_100'],
            ]]);
    });

    test('should get error for invalid description field', function () {
        loginAsAdmin();

        $this->patchJson('/api/v1/events/1', [
            'description' => '',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'description' => ['description_required'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'description' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'description' => ['description_string'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'description' => 'a',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'description' => ['description_min_10'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'description' => str_repeat('a', 5001),
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'description' => ['description_max_5000'],
            ]]);
    });

    test('should get error for invalid location field', function () {
        loginAsAdmin();

        $this->patchJson('/api/v1/events/1', [
            'location' => '',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'location' => ['location_required'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'location' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'location' => ['location_string'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'location' => 'a',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'location' => ['location_min_2'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'location' => str_repeat('a', 256),
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'location' => ['location_max_255'],
            ]]);
    });

    test('should get error for invalid capacity field', function () {
        loginAsAdmin();

        $this->patchJson('/api/v1/events/1', [
            'capacity' => 'string',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'capacity' => ['capacity_integer'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'capacity' => 0,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'capacity' => ['capacity_min_1'],
            ]]);
    });

    test('should get error for invalid start field', function () {
        loginAsAdmin();

        $this->patchJson('/api/v1/events/1', [
            'start' => null,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'start' => ['start_required'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'start' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'start' => ['start_date'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'start' => 'string',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'start' => ['start_date'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'start' => '2027-04-05T10:00:00.000Z',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_after_or_equal'],
            ]]);
    });

    test('should get error for invalid end field', function () {
        loginAsAdmin();

        $this->patchJson('/api/v1/events/1', [
            'end' => null,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_required'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'end' => 1,
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_date'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'end' => 'string',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_date'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'start' => '2027-04-05T10:00:00.000Z',
            'end' => '2027-04-05T09:00:00.000Z',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_after_or_equal'],
            ]]);

        $this->patchJson('/api/v1/events/1', [
            'end' => '2025-04-05T10:00:00.000Z',
        ])->assertUnprocessable()
            ->assertJson(['errors' => [
                'end' => ['end_after_or_equal'],
            ]]);
    });

    test('should get error on empty body', function () {
        loginAsAdmin();

        $this->patchJson('/api/v1/events/1')
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'body' => ['body_at_least_one_field'],
            ]]);
    });
});
