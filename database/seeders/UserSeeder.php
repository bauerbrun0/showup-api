<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'email' => 'alice@example.com',
            'password' => 'password',
            'first_name' => 'Alice',
            'last_name' => 'Smith',
        ]);
        User::factory()->create([
            'email' => 'bob@example.com',
            'password' => 'password',
            'first_name' => 'Bob',
            'last_name' => 'Smith',
        ]);
    }
}
