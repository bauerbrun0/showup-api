<?php

function login(string $email, string $password)
{
    test()->postJson('/login', [
        'email' => $email,
        'password' => $password,
    ])->assertOk();
}
function loginAsAdmin()
{
    login('alice@example.com', 'password');
}

function loginAsUser()
{
    login('bob@example.com', 'password');
}

function register(string $email, string $password)
{
    test()->postJson('/api/v1/register', [
        'email' => $email,
        'first_name' => 'Test',
        'last_name' => 'User',
        'password' => $password,
        'password_confirmation' => $password,
    ])->assertCreated();
}
