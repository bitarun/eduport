<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        $comment = fake()->randomElement([fake()->realText(300), null, null]);
        $isApproved = !$comment || fake()->boolean(60);

        return [
            'course_id' => Course::query()->inRandomOrder()->value('id'),
            'user_id' => User::query()->inRandomOrder()->value('id'),
            'rating' => fake()->randomElement([1,2,3,4,4,4,5,5,5]),
            'comment' => $comment,
            'is_approved' => $isApproved,
        ];
    }
}
