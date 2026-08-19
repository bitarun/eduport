<?php

namespace Database\Factories;

use App\Models\Chapter;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        return [
            'title' => fake()->realText(80),
            'order' => 1,
            'video' => null,
            'duration' => fake()->numberBetween(1, 200),
            'attachment' => fake()->boolean(30)
                ? 'attachments/' . fake()->word() . '.pdf'
                : null,
            'is_free' => fake()->boolean(20),
        ];

        /*return [
            'chapter_id' => Chapter::query()->inRandomOrder()->value('id'),
            'title' => fake()->realText(80),
            'order' => 1, // اینجا بعداً در Seeder ست می‌کنیم
            'video' => 'videos/' . fake()->uuid() . '.mp4',
            'duration' => fake()->numberBetween(1, 200),
            'attachment' => fake()->boolean(30) ? 'attachments/' . fake()->word() . '.pdf' : null,
            'is_free' => fake()->boolean(20),
        ];*/
    }
}
