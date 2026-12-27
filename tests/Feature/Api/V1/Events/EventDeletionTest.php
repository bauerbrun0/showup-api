<?php

use Database\Seeders\EventSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;

describe('delete event', function () {
    beforeEach(function () {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(EventSeeder::class);
    });

    test('should be able to delete an event with an admin user', function () {
        loginAsAdmin();

        $this->deleteJson('/api/v1/events/1')
            ->assertNoContent();

        $this->getJson('/api/v1/events/1')
            ->assertNotFound()
            ->assertJson(['message' => 'Not found.']);

        $this->deleteJson('/api/v1/events/1')
            ->assertNotFound()
            ->assertJson(['message' => 'Not found.']);
    });

    test('should be able to delete an event when the creator is someone else', function () {
        loginAsAdmin();

        $this->deleteJson('/api/v1/events/2')
            ->assertNoContent();

        $this->getJson('/api/v1/events/2')
            ->assertNotFound()
            ->assertJson(['message' => 'Not found.']);

        $this->deleteJson('/api/v1/events/2')
            ->assertNotFound()
            ->assertJson(['message' => 'Not found.']);
    });

    test('should get an error if the user is not logged in', function () {
        $this->deleteJson('/api/v1/events/1')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    });

    test('should get an error if the user is not an admin', function () {
        loginAsUser();

        $this->deleteJson('/api/v1/events/1')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthorized!']);
    });
});
