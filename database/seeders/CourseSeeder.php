<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all()->values();

        if ($users->isEmpty()) {
            $users = collect([
                User::factory()->admin()->create([
                    'name' => 'Admin',
                    'email' => 'admin@example.com',
                ]),
                User::factory()->create([
                    'name' => 'Staff User',
                    'email' => 'user@example.com',
                ]),
            ]);
        }

        foreach (range(0, 44) as $index) {
            Course::factory()
                ->for($users->get($index % $users->count()))
                ->create();
        }
    }
}
