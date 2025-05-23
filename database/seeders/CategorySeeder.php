<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['title' => 'Technology', 'active' => true],
            ['title' => 'Health', 'active' => true],
            ['title' => 'Travel', 'active' => true],
            ['title' => 'Education', 'active' => true],
            ['title' => 'Entertainment', 'active' => true],
        ];

        DB::table('categories')->insert($categories);
    }
}
