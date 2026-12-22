<?php

test('should get the correct health response', function () {
    $response = $this->getJson('/api/health');

    $response
        ->assertOk()
        ->assertExactJson(['health' => 'ok']);
});
