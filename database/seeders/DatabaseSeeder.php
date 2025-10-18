<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo 5 category, mỗi category có 10 product
        Category::factory()
            ->count(5)
            ->hasProducts(10)
            ->create();

        // Tạo 1 user mặc định
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(StudentCourseSeeder::class);

        // Tạo 5 user, mỗi user có 1 profile
        User::factory()
            ->count(5)
            ->has(\App\Models\Profile::factory())
            ->create();
    }
}
