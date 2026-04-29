<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'year' => 2008,
                'description' => 'Software engineering best practice'
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'Andrew Hunt',
                'year' => 1999,
                'description' => 'Programming principles'
            ]
        ]);

        // Generate 20 dummy books
        $faker = \Faker\Factory::create('id_ID');
        for ($i = 0; $i < 20; $i++) {
            DB::table('books')->insert([
                'title' => rtrim($faker->sentence(rand(3, 5)), '.'),
                'author' => $faker->name(),
                'year' => $faker->year(),
                'description' => $faker->paragraph(2)
            ]);
        }
    }
}
