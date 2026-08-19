<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Order;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Teacher;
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
        //Teacher::factory(50)->create();
        //Course::factory(30)->create();
        //Review::factory(500)->create();
        //Order::factory(100)->create();

        //User::factory(100)->create();

        /*User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);*/
    }
}
