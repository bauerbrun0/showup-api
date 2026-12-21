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
            'email_verified_at' => null,
            'remember_token' => null,
        ])->roles()->attach($adminRoleId);

        User::create([
            'email' => 'bob@example.com',
            'password' => 'password',
            'first_name' => 'Bob',
            'last_name' => 'Smith',
            'email_verified_at' => null,
            'remember_token' => null,
        ])->roles()->attach($userRoleId);
    }
}
