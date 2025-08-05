<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['admin', 'manager'];
        User::factory()
            ->count(15)
            ->create()
            ->each(fn($user) => $user->assignRole(Arr::random($roles)));
    }
}
