<?php

function login()
{
    test()->postJson('/login', [
        'email' => 'alice@example.com',
        'password' => 'password',
    ])->assertOk();
}
