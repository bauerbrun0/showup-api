<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRoleId = Role::where('name', 'admin')->value('id');
        $userRoleId = Role::where('name', 'user')->value('id');

        User::create([
            'email' => 'alice@example.com',
            'password' => 'password',
            'first_name' => 'Alice',
            'last_name' => 'Smith',
        ])->roles()->attach($adminRoleId);

        User::create([
            'email' => 'robert@example.com',
            'password' => 'password',
            'first_name' => 'Robert',
            'last_name' => 'Smith',
        ])->roles()->attach($adminRoleId);

        User::create([
            'email' => 'bob@example.com',
            'password' => 'password',
            'first_name' => 'Bob',
            'last_name' => 'Smith',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'charlie@example.com',
            'password' => 'password',
            'first_name' => 'Charlie',
            'last_name' => 'Brown',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'david@example.com',
            'password' => 'password',
            'first_name' => 'David',
            'last_name' => 'Wilson',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'emma@example.com',
            'password' => 'password',
            'first_name' => 'Emma',
            'last_name' => 'Taylor',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'frank@example.com',
            'password' => 'password',
            'first_name' => 'Frank',
            'last_name' => 'Miller',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'grace@example.com',
            'password' => 'password',
            'first_name' => 'Grace',
            'last_name' => 'Walker',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'henry@example.com',
            'password' => 'password',
            'first_name' => 'Henry',
            'last_name' => 'Clark',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'isabella@example.com',
            'password' => 'password',
            'first_name' => 'Isabella',
            'last_name' => 'Martin',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'jack@example.com',
            'password' => 'password',
            'first_name' => 'Jack',
            'last_name' => 'Lewis',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'katherine@example.com',
            'password' => 'password',
            'first_name' => 'Katherine',
            'last_name' => 'Hall',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'liam@example.com',
            'password' => 'password',
            'first_name' => 'Liam',
            'last_name' => 'Young',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'mia@example.com',
            'password' => 'password',
            'first_name' => 'Mia',
            'last_name' => 'Allen',
        ])->roles()->attach($userRoleId);

        User::create([
            'email' => 'noah@example.com',
            'password' => 'password',
            'first_name' => 'Noah',
            'last_name' => 'King',
        ])->roles()->attach($userRoleId);
    }
}
