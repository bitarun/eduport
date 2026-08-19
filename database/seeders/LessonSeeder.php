<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Lesson;
use Illuminate\Database\Seeder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'laravel',
            'php',
            'mysql',
            'restful',
            'github',
            'javascript',
            'vuejs',
            'docker',
            'mvc',
        ];

        $category = fake()->randomElement($categories);

        $response = Http::withoutVerifying()->get(
            'https://www.aparat.com/etc/api/videoBySearch/text/' . $category
        );

        $videos = collect($response->json('videobysearch', []));

        Chapter::all()->each(function ($chapter) use ($videos) {

            $lessonsCount = fake()->numberBetween(0, 3);

            if ($lessonsCount === 0) {
                return;
            }

            for ($i = 1; $i <= $lessonsCount; $i++) {

                $videoUid = $videos->isNotEmpty()
                    ? $videos->random()['uid']
                    : null;

                Lesson::factory()->create([
                    'chapter_id' => $chapter->id,
                    'order' => $i,
                    'video' => $videoUid,
                ]);
            }
        });

        /*Chapter::all()->each(function ($chapter) {

            $lessonsCount = fake()->numberBetween(1, 6);

            $response = Http::withoutVerifying()->get(
                'https://www.aparat.com/etc/api/videoBySearch/text/' . $chapter->name
            );

            $videos = collect($response->json('videobysearch', []));

            for ($i = 1; $i <= $lessonsCount; $i++) {

                $video = $videos->isNotEmpty()
                    ? $videos->random()['uid']
                    : null;

                Lesson::factory()->create([
                    'chapter_id' => $chapter->id,
                    'order' => $i,
                    'video' => $video,
                ]);
            }
        });*/
    }
}
