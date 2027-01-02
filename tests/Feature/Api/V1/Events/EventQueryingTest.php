<?php

use Database\Seeders\BookingSeeder;
use Database\Seeders\EventSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Carbon;

describe('query events', function () {
    beforeEach(function () {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(EventSeeder::class);
        $this->seed(BookingSeeder::class);
    });

    test('should get the specific event if it exists', function () {
        $response = $this->getJson('/api/v1/events/1')
            ->assertOk()
            ->assertJson(['data' => [
                'title' => 'Zsolnay Cultural Quarter Art Walk',
                'description' => 'A guided afternoon exploring contemporary exhibitions, ceramic art, and the historic architecture of the Zsolnay Cultural Quarter.',
                'location' => 'Pécs',
                'start' => '2027-03-12T14:00:00.000000Z',
                'end' => '2027-03-12T17:00:00.000000Z',
                'capacity' => 10,
                'user' => [
                    'id' => 1,
                    'email' => 'alice@example.com',
                    'email_verified_at' => null,
                    'first_name' => 'Alice',
                    'last_name' => 'Smith',
                    'roles' => ['admin'],
                ],
                'attending' => 10,
            ]])
            ->assertJsonStructure(['data' => [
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
    });

    test('should include user booking if the logged in user has booked this event', function () {
        loginAsAdmin();
        $response = $this->getJson('/api/v1/events/1')
            ->assertOk()
            ->assertJson(['data' => [
                'title' => 'Zsolnay Cultural Quarter Art Walk',
                'user' => [
                    'id' => 1,
                    'email' => 'alice@example.com',
                    'email_verified_at' => null,
                    'first_name' => 'Alice',
                    'last_name' => 'Smith',
                    'roles' => ['admin'],
                ],
                'user_booking' => [
                    'id' => 1,
                    'spots' => 2,
                ],
            ]])
            ->assertJsonStructure(['data' => [
                'user_booking' => [
                    'updated_at',
                    'created_at',
                ],
            ]]);

        expect($response->json('data.user_booking.created_at'))->toBeDateString();
        expect($response->json('data.user_booking.updated_at'))->toBeDateString();
    });

    test('should have null as user booking if the logged in user has not booked this event', function () {
        loginAsAdmin();
        $this->getJson('/api/v1/events/2')
            ->assertOk()
            ->assertJson(['data' => [
                'user_booking' => null,
            ]]);
    });

    test('should get error if the event does not exist', function () {
        $this->getJson('/api/v1/events/9999')
            ->assertNotFound()
            ->assertJson(['message' => 'Not found.']);

    });

    test('should be able to query events', function () {
        $response = $this->queryJson('/api/v1/events')
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 15,
                    'total' => 16,
                ],
            ])
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'location',
                        'start',
                        'end',
                        'capacity',
                        'created_at',
                        'updated_at',
                        'user' => [
                            'id',
                            'email',
                            'email_verified_at',
                            'first_name',
                            'last_name',
                            'created_at',
                            'updated_at',
                            'roles',
                        ],
                        'attending',
                    ],
                ],
            ]);

        expect($response->json('data'))->toBeArray()->toHaveLength(15);
        expect($response->json('data.*.id'))->each->toBeInt();
        expect($response->json('data.*.title'))->each->toBeString();
        expect($response->json('data.*.description'))->each->toBeString();
        expect($response->json('data.*.location'))->each->toBeString();
        expect($response->json('data.*.start'))->each->toBeDateString();
        expect($response->json('data.*.end'))->each->toBeDateString();
        expect($response->json('data.*.capacity'))->each(
            fn ($capacity) => expect(
                $capacity->value === null || is_int($capacity->value)
            )->toBeTrue()
        );
        expect($response->json('data.*.created_at'))->each->toBeDateString();
        expect($response->json('data.*.updated_at'))->each->toBeDateString();

        expect($response->json('data.*.user.id'))->each->toBeInt();
        expect($response->json('data.*.user.email'))->each->toBeEmail();
        expect($response->json('data.*.user.email_verified_at'))->each->toBeDateStringOrNull();
        expect($response->json('data.*.user.first_name'))->each->toBeString();
        expect($response->json('data.*.user.last_name'))->each->toBeString();
        expect($response->json('data.*.user.created_at'))->each->toBeDateString();
        expect($response->json('data.*.user.updated_at'))->each->toBeDateString();
        expect($response->json('data.*.user.roles'))->each->toBeArray();
        expect($response->json('data.*.user.roles'))->each->not->toBeEmpty();
        expect($response->json('data.*.user.roles'))->each(
            fn ($roles) => $roles->each->toBeIn(['user', 'admin'])
        );
        expect($response->json('data.*.attending'))->each->toBeInt();
    });

    test('should have user booking fields when a logged in user is querying events', function () {
        loginAsAdmin();
        $this->queryJson('/api/v1/events')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'user_booking',
                    ],
                ],
            ]);
    });

    test('should be able to get a specific page', function () {
        $response = $this->queryJson('/api/v1/events', [
            'page' => 2,
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 2,
                    'from' => 16,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 16,
                    'total' => 16,
                ],
            ]);

        expect($response->json('data'))->toBeArray()->toHaveLength(1);
    });

    test('should get an empty data array for non existent page', function () {
        $response = $this->queryJson('/api/v1/events', [
            'page' => 999,
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 999,
                    'from' => null,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => null,
                    'total' => 16,
                ],
            ]);

        expect($response->json('data'))->toBeArray()->toBeEmpty();
    });

    test('should get error on invalid page numbers', function () {
        $this->queryJson('/api/v1/events', [
            'page' => 0,
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'page' => ['page_min_1'],
            ]]);

        $this->queryJson('/api/v1/events', [
            'page' => 'string',
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'page' => ['page_integer'],
            ]]);
    });

    test('should be able to modify the page size', function () {
        $response = $this->queryJson('/api/v1/events', [
            'per_page' => 4,
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 4,
                    'per_page' => 4,
                    'to' => 4,
                    'total' => 16,
                ],
            ]);

        expect($response->json('data'))->toBeArray()->toHaveLength(4);
    });

    test('should get error on invalid page size', function () {
        $this->queryJson('/api/v1/events', [
            'per_page' => 0,
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'per_page' => ['per_page_min_1'],
            ]]);

        $this->queryJson('/api/v1/events', [
            'per_page' => 'string',
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'per_page' => ['per_page_integer'],
            ]]);

        $this->queryJson('/api/v1/events', [
            'per_page' => 101,
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'per_page' => ['per_page_max_50'],
            ]]);
    });

    test('should be able to search for events', function () {
        $response = $this->queryJson('/api/v1/events', [
            'search_value' => 'zsolnay',
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 1,
                    'per_page' => 15,
                    'to' => 2,
                    'total' => 2,
                ],
            ]);

        expect($response->json('data'))->toHaveLength(2);
        expect($response->json('data'))->each(
            fn ($event) => expect(
                str_contains(mb_strtolower($event->value['title']), 'zsolnay')
                || str_contains(mb_strtolower($event->value['description']), 'zsolnay')
                || str_contains(mb_strtolower($event->value['location']), 'zsolnay')
            )->toBeTrue()
        );
    });

    test('should get an empty data array when no events match the search', function () {
        $response = $this->queryJson('/api/v1/events', [
            'search_value' => 'nonexistent',
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => null,
                    'last_page' => 1,
                    'per_page' => 15,
                    'to' => null,
                    'total' => 0,
                ],
            ]);

        expect($response->json('data'))->toBeEmpty();
    });

    test('should get error on invalid search value', function () {
        $this->queryJson('/api/v1/events', [
            'search_value' => 1,
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'search_value' => ['search_value_string'],
            ]]);

        $this->queryJson('/api/v1/events', [
            'search_value' => 'a',
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'search_value' => ['search_value_min_2'],
            ]]);

        $this->queryJson('/api/v1/events', [
            'search_value' => str_repeat('a', 101),
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'search_value' => ['search_value_max_100'],
            ]]);
    });

    test('should sort by start field by default', function () {
        $response = $this->queryJson('/api/v1/events')
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 15,
                    'total' => 16,
                ],
            ]);

        $createdAtValues = array_column($response->json('data'), 'start');
        $sortedCreatedAtValues = $createdAtValues;

        sort($sortedCreatedAtValues);

        expect($createdAtValues)->toBe($sortedCreatedAtValues);
    });

    test('should be able to sort by start field', function () {
        $response = $this->queryJson('/api/v1/events', [
            'sort_by' => 'start',
            'sort_direction' => 'asc',
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 15,
                    'total' => 16,
                ],
            ]);

        $createdAtValues = array_column($response->json('data'), 'start');
        $sortedCreatedAtValues = $createdAtValues;

        sort($sortedCreatedAtValues);

        expect($createdAtValues)->toBe($sortedCreatedAtValues);
    });

    test('should be able to sort by start field in descending order', function () {
        $response = $this->queryJson('/api/v1/events', [
            'sort_by' => 'start',
            'sort_direction' => 'desc',
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 15,
                    'total' => 16,
                ],
            ]);

        $createdAtValues = array_column($response->json('data'), 'start');
        $sortedCreatedAtValues = $createdAtValues;

        rsort($sortedCreatedAtValues);

        expect($createdAtValues)->toBe($sortedCreatedAtValues);
    });

    test('should be able to sort by created_at field', function () {
        $response = $this->queryJson('/api/v1/events', [
            'sort_by' => 'created_at',
            'sort_direction' => 'asc',
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 15,
                    'total' => 16,
                ],
            ]);

        $createdAtValues = array_column($response->json('data'), 'created_at');
        $sortedCreatedAtValues = $createdAtValues;

        sort($sortedCreatedAtValues);

        expect($createdAtValues)->toBe($sortedCreatedAtValues);
    });

    test('should be able to sort by created_at field in descending order', function () {
        $response = $this->queryJson('/api/v1/events', [
            'sort_by' => 'created_at',
            'sort_direction' => 'desc',
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 15,
                    'total' => 16,
                ],
            ]);

        $createdAtValues = array_column($response->json('data'), 'created_at');
        $sortedCreatedAtValues = $createdAtValues;

        rsort($sortedCreatedAtValues);

        expect($createdAtValues)->toBe($sortedCreatedAtValues);
    });

    test('should be able to sort by title field', function () {
        $response = $this->queryJson('/api/v1/events', [
            'sort_by' => 'title',
            'sort_direction' => 'asc',
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 15,
                    'total' => 16,
                ],
            ]);

        $createdAtValues = array_column($response->json('data'), 'title');
        $sortedCreatedAtValues = $createdAtValues;

        sort($sortedCreatedAtValues);

        expect($createdAtValues)->toBe($sortedCreatedAtValues);
    });

    test('should be able to sort by title field in descending order', function () {
        $response = $this->queryJson('/api/v1/events', [
            'sort_by' => 'title',
            'sort_direction' => 'desc',
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 15,
                    'total' => 16,
                ],
            ]);

        $titleValues = array_column($response->json('data'), 'title');
        $sortedTitleValues = $titleValues;

        rsort($sortedTitleValues);

        expect($titleValues)->toBe($sortedTitleValues);
    });

    test('should get error on invalid sort_by and sort_direction fields', function () {
        $this->queryJson('/api/v1/events', [
            'sort_by' => 'invalid',
            'sort_direction' => 'invalid',
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'sort_by' => ['sort_by_in'],
                'sort_direction' => ['sort_direction_in'],
            ]]);

        $this->queryJson('/api/v1/events', [
            'sort_by' => 1,
            'sort_direction' => 1,
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'sort_by' => ['sort_by_in'],
                'sort_direction' => ['sort_direction_in'],
            ]]);

    });

    test('should be able to include past events', function () {
        $response = $this->queryJson('/api/v1/events', [
            'past_events' => true,
        ])
            ->assertOk()
            ->assertJson([
                'meta' => [
                    'current_page' => 1,
                    'from' => 1,
                    'last_page' => 2,
                    'per_page' => 15,
                    'to' => 15,
                    'total' => 17,
                ],
            ]);

        expect(Carbon::parse($response->json('data.0.start')))
            ->toBeLessThanOrEqual(now());
    });

    test('should exclude past events by default', function () {
        $response = $this->queryJson('/api/v1/events')
            ->assertOk();

        expect(Carbon::parse($response->json('data.0.start')))
            ->toBeGreaterThan(now());
    });

    test('should get error on invalid past events fields', function () {
        $this->queryJson('/api/v1/events', [
            'past_events' => 10,
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'past_events' => ['past_events_boolean'],
            ]]);

        $this->queryJson('/api/v1/events', [
            'past_events' => 'invalid',
        ])
            ->assertUnprocessable()
            ->assertJson(['errors' => [
                'past_events' => ['past_events_boolean'],
            ]]);
    });
});
