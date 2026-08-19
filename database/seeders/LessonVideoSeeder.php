<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class LessonVideoSeeder extends Seeder
{
    /**
     * @throws ConnectionException
     */
    public function run(): void
    {
        $lesson = Lesson::find(1);

        $response = Http::withoutVerifying()->get(
            'https://www.aparat.com/etc/api/videoBySearch/text/laravel'
        );


        if (!isset($response['videobysearch'])) {
            return;
        }

        $videos = collect($response['videobysearch']);


            $video = $videos->random();

            $lesson->update([
                'video' => $video['uid'],
            ]);

    }
}
