<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'برنامه‌نویسی وب',
                'slug' => 'web-development',
                'description' => 'آموزش طراحی و توسعه وب‌سایت‌های مدرن',
            ],
            [
                'name' => 'برنامه‌نویسی بک‌اند',
                'slug' => 'backend-development',
                'description' => 'آموزش منطق سرور و پایگاه داده',
            ],
            [
                'name' => 'برنامه‌نویسی فرانت‌اند',
                'slug' => 'frontend-development',
                'description' => 'آموزش رابط کاربری و تجربه کاربر',
            ],
            [
                'name' => 'فریم‌ورک Laravel',
                'slug' => 'laravel-framework',
                'description' => 'آموزش توسعه وب با لاراول',
            ],
            [
                'name' => 'برنامه‌نویسی موبایل',
                'slug' => 'mobile-development',
                'description' => 'آموزش ساخت اپلیکیشن‌های موبایل',
            ],
            [
                'name' => 'پایتون',
                'slug' => 'python-programming',
                'description' => 'آموزش برنامه‌نویسی با پایتون',
            ],
            [
                'name' => 'جاوااسکریپت',
                'slug' => 'javascript-programming',
                'description' => 'آموزش جاوااسکریپت از پایه تا پیشرفته',
            ],
            [
                'name' => 'دیتابیس',
                'slug' => 'database',
                'description' => 'آموزش طراحی و مدیریت پایگاه داده',
            ],
            [
                'name' => 'الگوریتم و ساختمان داده',
                'slug' => 'algorithms-data-structures',
                'description' => 'تقویت تفکر الگوریتمی',
            ],
            [
                'name' => 'دواپس (DevOps)',
                'slug' => 'devops',
                'description' => 'اتوماسیون و استقرار نرم‌افزار',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
