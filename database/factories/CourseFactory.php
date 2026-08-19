<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        //$title = fake()->realText(30);
        $discount = fake()->randomElement([$this->faker->numberBetween(1, 100), null]);
        //$hasDiscount = $this->faker->boolean(30); // 30% احتمال تخفیف

        $createdAt = $this->faker->dateTimeBetween('-6 months', 'now');

        return [

            //'title' => $title,
            //'slug' => Str::slug($title) . '-' . uniqid(),

            //'brief' => fake()->realText(150),

            'teacher_id' => Teacher::query()->inRandomOrder()->value('id'),
            'category_id' => Category::query()->inRandomOrder()->value('id'),
            'status' => $this->faker->boolean(65),

            'level' => $this->faker->randomElement([
                'beginner',
                'intermediate',
                'advanced'
            ]),

            'is_special' => $this->faker->boolean(30),

            'duration' => $this->faker->numberBetween(30, 2000),

            'total_videos' => $this->faker->numberBetween(3, 500),

            'price' => $this->faker->numberBetween(10, 10000) * 1000,
            //'price' => $this->faker->randomFloat(2, 0, 50000000),

            /*'has_discount' => $hasDiscount,
            'discount' => $hasDiscount
                ? $this->faker->numberBetween(1, 100)
                : null,*/

            'discount' => $discount,
            'has_discount' => $discount && fake()->boolean(60),
            // Equals with : $discount ? fake()->boolean(60) : false

            //'description' => fake()->realText(1000),

            'thumbnail' => rand(1, 44) . '.jpg',
            'video_link' => $this->faker->url(),
            'demo' => null, // چون فایل واقعی نمی‌سازیم

            'created_at' => $createdAt,
            'updated_at' => $this->faker->dateTimeBetween($createdAt, 'now'),
        ];
    }
}
