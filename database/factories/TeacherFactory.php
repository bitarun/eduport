<?php

namespace Database\Factories;

use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition(): array
    {
        $prefixes = [
            '901', '902', '903', '904', '905',
            '910', '911', '912', '913', '914', '915', '916', '917', '918', '919',
            '920', '921', '922',
            '933', '934', '935', '936', '937', '938', '939',
            '990', '991', '992', '993', '994', '995', '996',
        ];
        $prefix = Arr::random($prefixes);

        $jobs = [
            'برنامه‌نویس',
            'مدرس',
            'طراح گرافیک',
            'حسابدار',
            'مدیر پروژه',
            'مهندس عمران',
            'مهندس برق',
            'کارشناس دیجیتال مارکتینگ',
            'پشتیبان فنی',
            'تحلیل‌گر داده',
            'مدرس دانشگاه',
            'کارشناس منابع انسانی',
        ];

        $createdAt = fake()->dateTimeBetween('-3 months', 'now');
        $updatedAt = fake()->randomElement([fake()->dateTimeBetween($createdAt, 'now'),
            $createdAt, $createdAt]);

        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'mobile' => '0' . $prefix . $this->faker->numberBetween(1000000, 9999999),
            'avatar' => rand(1, 60) . '.png',
            'degree' => fake()->randomElement($jobs),
            'description' => fake()->randomElement([fake()->realText(1000), null]),
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
            'deleted_at' => fake()->randomElement([fake()->dateTimeBetween($updatedAt, 'now'), null, null,
                null, null, null]),
        ];
    }
}
