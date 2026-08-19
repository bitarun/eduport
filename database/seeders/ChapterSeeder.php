<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Course;
use Illuminate\Database\Seeder;

class ChapterSeeder extends Seeder
{
    public function run(): void
    {
        $chaptersByCourse = [

            1 => [
                [
                    'title' => 'آشنایی با PHP و راه‌اندازی محیط توسعه',
                    'description' => 'در این فصل با زبان PHP، کاربردهای آن در توسعه وب و نحوه اجرای آن در سمت سرور آشنا می‌شویم. همچنین محیط توسعه مورد نیاز شامل نصب PHP، وب سرور و ابزارهای لازم برای شروع برنامه‌نویسی را راه‌اندازی خواهیم کرد.',
                    'order' => 1,
                ],
                [
                    'title' => 'مبانی زبان PHP',
                    'description' => 'در این فصل مفاهیم پایه زبان PHP شامل متغیرها، انواع داده‌ها، عملگرها و نحوه چاپ خروجی بررسی می‌شود. این بخش پایه‌ای‌ترین مفاهیمی است که برای ادامه یادگیری PHP به آن‌ها نیاز خواهید داشت.',
                    'order' => 2,
                ],
                [
                    'title' => 'ساختارهای کنترلی و شرط‌ها',
                    'description' => 'در این فصل نحوه کنترل جریان اجرای برنامه با استفاده از شرط‌ها بررسی می‌شود. مباحثی مانند if، else، switch و استفاده از عملگرهای منطقی برای تصمیم‌گیری در برنامه آموزش داده می‌شود.',
                    'order' => 3,
                ],
                [
                    'title' => 'حلقه‌ها و تکرار در PHP',
                    'description' => 'در این فصل با ساختارهای تکرار در PHP آشنا می‌شوید. حلقه‌های for، while و foreach بررسی می‌شوند و یاد می‌گیرید چگونه عملیات تکراری را به شکل بهینه در برنامه پیاده‌سازی کنید.',
                    'order' => 4,
                ],
                [
                    'title' => 'توابع در PHP',
                    'description' => 'در این فصل نحوه تعریف و استفاده از توابع در PHP آموزش داده می‌شود. همچنین با مفهوم پارامترها، مقدار بازگشتی و نحوه سازمان‌دهی بهتر کدها با استفاده از توابع آشنا خواهید شد.',
                    'order' => 5,
                ],
                [
                    'title' => 'کار با آرایه‌ها',
                    'description' => 'در این فصل با آرایه‌ها در PHP آشنا می‌شوید و یاد می‌گیرید چگونه مجموعه‌ای از داده‌ها را مدیریت کنید. همچنین با آرایه‌های چندبعدی و توابع کاربردی کار با آرایه‌ها آشنا خواهید شد.',
                    'order' => 6,
                ],
                [
                    'title' => 'کار با فرم‌ها در PHP',
                    'description' => 'در این فصل یاد می‌گیرید چگونه داده‌های ارسال شده از فرم‌های HTML را در PHP دریافت و پردازش کنید. همچنین مفاهیمی مانند متدهای GET و POST و اعتبارسنجی داده‌ها بررسی می‌شود.',
                    'order' => 7,
                ],
                [
                    'title' => 'کار با فایل‌ها و آپلود فایل',
                    'description' => 'در این فصل نحوه خواندن و نوشتن فایل‌ها در PHP بررسی می‌شود. همچنین با روش‌های امن برای آپلود فایل توسط کاربران آشنا خواهید شد.',
                    'order' => 8,
                ],
                [
                    'title' => 'کار با پایگاه داده MySQL در PHP',
                    'description' => 'در این فصل نحوه اتصال PHP به پایگاه داده MySQL آموزش داده می‌شود. همچنین اجرای کوئری‌ها، دریافت داده‌ها و ذخیره اطلاعات در دیتابیس بررسی خواهد شد.',
                    'order' => 9,
                ],
                [
                    'title' => 'مدیریت سشن و کوکی',
                    'description' => 'در این فصل با مفاهیم Session و Cookie آشنا می‌شوید و یاد می‌گیرید چگونه اطلاعات کاربران را در طول استفاده از سایت مدیریت کنید.',
                    'order' => 10,
                ],
                [
                    'title' => 'مبانی برنامه‌نویسی شی‌گرا در PHP',
                    'description' => 'در این فصل با مفاهیم شی‌گرایی در PHP شامل کلاس‌ها، اشیا، ارث‌بری و متدها آشنا می‌شوید. این مفاهیم پایه‌ای برای کار با فریمورک‌های مدرن PHP بسیار مهم هستند.',
                    'order' => 11,
                ],
                [
                    'title' => 'ساخت یک پروژه عملی با PHP',
                    'description' => 'در این فصل یک پروژه عملی با استفاده از مفاهیمی که در طول دوره یاد گرفته‌اید پیاده‌سازی می‌شود. هدف این بخش این است که بتوانید دانش خود را در یک پروژه واقعی به کار بگیرید.',
                    'order' => 12,
                ],
            ],
            2 => [
        [
            'title' => 'آشنایی با Laravel و نصب',
            'description' => 'در این فصل با فریمورک Laravel، مزایا و کاربردهای آن آشنا می‌شویم و مراحل نصب و راه‌اندازی پروژه Laravel را انجام می‌دهیم.',
            'order' => 1,
        ],
        [
            'title' => 'ساختار پروژه و Routing',
            'description' => 'در این فصل ساختار پوشه‌های Laravel و نحوه تعریف Routeها برای مدیریت درخواست‌ها بررسی می‌شود.',
            'order' => 2,
        ],
        [
            'title' => 'Controller و View',
            'description' => 'در این فصل با Controllerها و Viewها آشنا می‌شوید و یاد می‌گیرید چگونه منطق برنامه و رابط کاربری را از هم جدا کنید.',
            'order' => 3,
        ],
        [
            'title' => 'Blade Template Engine',
            'description' => 'در این فصل موتور قالب Blade و نحوه ساخت قالب‌های پویا و قابل استفاده مجدد بررسی می‌شود.',
            'order' => 4,
        ],
        [
            'title' => 'Migration و Eloquent ORM',
            'description' => 'در این فصل ساخت جداول دیتابیس با Migration و کار با مدل‌ها و روابط در Eloquent آموزش داده می‌شود.',
            'order' => 5,
        ],
        [
            'title' => 'اعتبارسنجی و Requestها',
            'description' => 'در این فصل اعتبارسنجی داده‌های ورودی کاربران و استفاده از Form Requestها بررسی می‌شود.',
            'order' => 6,
        ],
        [
            'title' => 'Authentication و Authorization',
            'description' => 'در این فصل پیاده‌سازی ورود، ثبت‌نام و سطح دسترسی کاربران در Laravel آموزش داده می‌شود.',
            'order' => 7,
        ],
        [
            'title' => 'آپلود فایل و مدیریت Storage',
            'description' => 'در این فصل نحوه آپلود فایل‌ها و مدیریت فضای ذخیره‌سازی در Laravel بررسی می‌شود.',
            'order' => 8,
        ],
        [
            'title' => 'API و RESTful Services',
            'description' => 'در این فصل ساخت API با Laravel و مدیریت درخواست‌های JSON آموزش داده می‌شود.',
            'order' => 9,
        ],
        [
            'title' => 'بهینه‌سازی و امنیت',
            'description' => 'در این فصل مباحث امنیتی و بهینه‌سازی عملکرد پروژه‌های Laravel بررسی می‌شود.',
            'order' => 10,
        ],
    ],
            3 => [
        [
            'title' => 'آشنایی با JavaScript و مفاهیم پایه',
            'description' => 'در این فصل با زبان JavaScript، کاربردها و نحوه اجرای آن در مرورگر آشنا می‌شوید.',
            'order' => 1,
        ],
        [
            'title' => 'متغیرها و انواع داده',
            'description' => 'در این فصل انواع داده‌ها، متغیرها و تفاوت var، let و const بررسی می‌شود.',
            'order' => 2,
        ],
        [
            'title' => 'شرط‌ها و حلقه‌ها',
            'description' => 'در این فصل ساختارهای کنترلی و حلقه‌ها در JavaScript آموزش داده می‌شود.',
            'order' => 3,
        ],
        [
            'title' => 'توابع و Arrow Function',
            'description' => 'در این فصل تعریف توابع، scope و arrow functionها بررسی می‌شود.',
            'order' => 4,
        ],
        [
            'title' => 'آرایه‌ها و اشیا',
            'description' => 'در این فصل مدیریت داده‌ها با Array و Object و متدهای پرکاربرد آن‌ها بررسی می‌شود.',
            'order' => 5,
        ],
        [
            'title' => 'DOM و Eventها',
            'description' => 'در این فصل تعامل با DOM و مدیریت رویدادهای کاربر آموزش داده می‌شود.',
            'order' => 6,
        ],
        [
            'title' => 'Async JavaScript',
            'description' => 'در این فصل مفاهیم Promise، async/await و مدیریت عملیات ناهمزمان بررسی می‌شود.',
            'order' => 7,
        ],
        [
            'title' => 'کار با API و Fetch',
            'description' => 'در این فصل دریافت و ارسال داده به APIها با fetch آموزش داده می‌شود.',
            'order' => 8,
        ],
        [
            'title' => 'مفاهیم پیشرفته JavaScript',
            'description' => 'در این فصل closure، hoisting و prototype بررسی می‌شود.',
            'order' => 9,
        ],
        [
            'title' => 'پروژه عملی JavaScript',
            'description' => 'در این فصل یک پروژه عملی برای تثبیت مفاهیم پیاده‌سازی می‌شود.',
            'order' => 10,
        ],
    ],
            4 => [
        [
            'title' => 'مبانی HTML',
            'description' => 'در این فصل ساختار صفحات وب و تگ‌های پایه HTML بررسی می‌شود.',
            'order' => 1,
        ],
        [
            'title' => 'فرم‌ها و عناصر تعاملی',
            'description' => 'در این فصل ساخت فرم‌ها و دریافت اطلاعات کاربران آموزش داده می‌شود.',
            'order' => 2,
        ],
        [
            'title' => 'مبانی CSS',
            'description' => 'در این فصل استایل‌دهی صفحات وب با CSS آموزش داده می‌شود.',
            'order' => 3,
        ],
        [
            'title' => 'Flexbox و Grid',
            'description' => 'در این فصل چیدمان صفحات با Flexbox و Grid بررسی می‌شود.',
            'order' => 4,
        ],
        [
            'title' => 'طراحی Responsive',
            'description' => 'در این فصل طراحی واکنش‌گرا برای موبایل و دسکتاپ آموزش داده می‌شود.',
            'order' => 5,
        ],
        [
            'title' => 'انیمیشن‌ها و Transition',
            'description' => 'در این فصل افکت‌ها و انیمیشن‌های CSS بررسی می‌شود.',
            'order' => 6,
        ],
        [
            'title' => 'پروژه عملی HTML و CSS',
            'description' => 'در این فصل یک وب‌سایت کامل با HTML و CSS پیاده‌سازی می‌شود.',
            'order' => 7,
        ],
    ],
            5 => [
        [
            'title' => 'آشنایی با Vue.js',
            'description' => 'در این فصل مفاهیم پایه و ساختار Vue.js بررسی می‌شود.',
            'order' => 1,
        ],
        [
            'title' => 'Componentها',
            'description' => 'در این فصل ساخت و مدیریت کامپوننت‌ها آموزش داده می‌شود.',
            'order' => 2,
        ],
        [
            'title' => 'Data Binding و Directiveها',
            'description' => 'در این فصل v-bind، v-model و سایر directiveها بررسی می‌شود.',
            'order' => 3,
        ],
        [
            'title' => 'Vue Router',
            'description' => 'در این فصل مسیریابی در اپلیکیشن‌های Vue بررسی می‌شود.',
            'order' => 4,
        ],
        [
            'title' => 'State Management',
            'description' => 'در این فصل مدیریت وضعیت برنامه با Pinia یا Vuex آموزش داده می‌شود.',
            'order' => 5,
        ],
        [
            'title' => 'ارتباط با API',
            'description' => 'در این فصل دریافت و ارسال داده به APIها در Vue بررسی می‌شود.',
            'order' => 6,
        ],
        [
            'title' => 'پروژه عملی Vue.js',
            'description' => 'در این فصل یک پروژه SPA با Vue.js پیاده‌سازی می‌شود.',
            'order' => 7,
        ],
    ],
            6 => [
        [
            'title' => 'مبانی Git',
            'description' => 'در این فصل با Git و مفاهیم پایه کنترل نسخه آشنا می‌شوید.',
            'order' => 1,
        ],
        [
            'title' => 'Repository و Commit',
            'description' => 'در این فصل ساخت مخزن و ثبت تغییرات بررسی می‌شود.',
            'order' => 2,
        ],
        [
            'title' => 'Branch و Merge',
            'description' => 'در این فصل مدیریت شاخه‌ها و ادغام آن‌ها آموزش داده می‌شود.',
            'order' => 3,
        ],
        [
            'title' => 'GitHub و Remote Repository',
            'description' => 'در این فصل کار با GitHub و مخازن راه‌دور بررسی می‌شود.',
            'order' => 4,
        ],
        [
            'title' => 'Pull Request و Collaboration',
            'description' => 'در این فصل کار تیمی و مدیریت Pull Requestها آموزش داده می‌شود.',
            'order' => 5,
        ],
        [
            'title' => 'Workflow حرفه‌ای',
            'description' => 'در این فصل workflowهای حرفه‌ای Git بررسی می‌شود.',
            'order' => 6,
        ],
    ],
            7 => [
        [
            'title' => 'مفاهیم پایه پایگاه داده',
            'description' => 'در این فصل مفاهیم اولیه پایگاه داده و انواع آن بررسی می‌شود.',
            'order' => 1,
        ],
        [
            'title' => 'طراحی جداول و روابط',
            'description' => 'در این فصل طراحی جداول و ارتباط بین آن‌ها آموزش داده می‌شود.',
            'order' => 2,
        ],
        [
            'title' => 'نرمال‌سازی داده‌ها',
            'description' => 'در این فصل اصول نرمال‌سازی برای بهینه‌سازی دیتابیس بررسی می‌شود.',
            'order' => 3,
        ],
        [
            'title' => 'کلیدهای اصلی و خارجی',
            'description' => 'در این فصل Primary Key و Foreign Key و کاربرد آن‌ها بررسی می‌شود.',
            'order' => 4,
        ],
        [
            'title' => 'ایندکس‌ها و بهینه‌سازی',
            'description' => 'در این فصل استفاده از Indexها برای افزایش کارایی دیتابیس آموزش داده می‌شود.',
            'order' => 5,
        ],
        [
            'title' => 'طراحی دیتابیس پروژه واقعی',
            'description' => 'در این فصل طراحی دیتابیس یک پروژه واقعی به‌صورت عملی انجام می‌شود.',
            'order' => 6,
        ],
    ],
            8 => [
        [
            'title' => 'آشنایی با پایگاه داده و MySQL',
            'description' => 'مفاهیم پایه دیتابیس، RDBMS و معرفی MySQL.',
            'order' => 1,
        ],
        [
            'title' => 'نصب و پیکربندی MySQL',
            'description' => 'نصب MySQL و تنظیمات اولیه روی سیستم‌عامل‌های مختلف.',
            'order' => 2,
        ],
        [
            'title' => 'ساخت دیتابیس و جدول‌ها',
            'description' => 'CREATE DATABASE، CREATE TABLE و انواع داده‌ها.',
            'order' => 3,
        ],
        [
            'title' => 'کوئری‌های SELECT پیشرفته',
            'description' => 'WHERE، ORDER BY، GROUP BY و HAVING.',
            'order' => 4,
        ],
        [
            'title' => 'روابط بین جدول‌ها و JOIN',
            'description' => 'One-to-One، One-to-Many و انواع JOIN.',
            'order' => 5,
        ],
        [
            'title' => 'ایندکس‌ها و بهینه‌سازی کوئری',
            'description' => 'Index، Explain و افزایش performance دیتابیس.',
            'order' => 6,
        ],
    ],
            9 => [
        [
            'title' => 'مفاهیم پایه API و REST',
            'description' => 'آشنایی با API، REST، Resource، HTTP و ساختار کلی سرویس‌های RESTful.',
            'order' => 1,
        ],
        [
            'title' => 'HTTP Methods و Status Code ها',
            'description' => 'بررسی GET، POST، PUT، PATCH، DELETE و کدهای وضعیت استاندارد.',
            'order' => 2,
        ],
        [
            'title' => 'طراحی RESTful API استاندارد',
            'description' => 'نام‌گذاری مسیرها، versioning، pagination و filtering.',
            'order' => 3,
        ],
        [
            'title' => 'Authentication و Authorization',
            'description' => 'JWT، Token-based Auth و OAuth در API ها.',
            'order' => 4,
        ],
        [
            'title' => 'اعتبارسنجی و مدیریت خطاها',
            'description' => 'Validation ورودی‌ها و طراحی پاسخ‌های خطای استاندارد.',
            'order' => 5,
        ],
        [
            'title' => 'مستندسازی API',
            'description' => 'معرفی Swagger / OpenAPI و بهترین روش‌های مستندسازی.',
            'order' => 6,
        ],
    ],
            10 => [
        [
            'title' => 'Docker چیست و چرا استفاده می‌شود؟',
            'description' => 'مفاهیم Container، Image و تفاوت Docker با Virtual Machine.',
            'order' => 1,
        ],
        [
            'title' => 'نصب و راه‌اندازی Docker',
            'description' => 'نصب Docker روی سیستم‌عامل‌های مختلف و بررسی CLI.',
            'order' => 2,
        ],
        [
            'title' => 'Dockerfile و ساخت Image',
            'description' => 'نوشتن Dockerfile و build کردن image سفارشی.',
            'order' => 3,
        ],
        [
            'title' => 'Docker Compose',
            'description' => 'مدیریت چند سرویس با docker-compose و فایل YAML.',
            'order' => 4,
        ],
        [
            'title' => 'کار با Volume و Network',
            'description' => 'مدیریت داده‌ها و ارتباط بین containerها.',
            'order' => 5,
        ],
        [
            'title' => 'Docker در پروژه‌های واقعی',
            'description' => 'Dockerize کردن پروژه‌های Laravel و Node.js.',
            'order' => 6,
        ],
    ],
            11 => [
        [
            'title' => 'مفاهیم تست نرم‌افزار',
            'description' => 'آشنایی با Unit Test، Feature Test و TDD.',
            'order' => 1,
        ],
        [
            'title' => 'راه‌اندازی محیط تست در Laravel',
            'description' => 'پیکربندی PHPUnit و دیتابیس تست.',
            'order' => 2,
        ],
        [
            'title' => 'نوشتن Unit Test',
            'description' => 'تست متدها، Service ها و Helper ها.',
            'order' => 3,
        ],
        [
            'title' => 'نوشتن Feature Test',
            'description' => 'تست Route ها، Controller ها و API ها.',
            'order' => 4,
        ],
        [
            'title' => 'Mock و Fake در تست‌ها',
            'description' => 'استفاده از Mockery، Fake Notification و Queue.',
            'order' => 5,
        ],
        [
            'title' => 'بهینه‌سازی و Best Practice تست',
            'description' => 'افزایش پوشش تست و تست‌نویسی حرفه‌ای.',
            'order' => 6,
        ],
    ],
            12 => [
        [
            'title' => 'مبانی امنیت وب',
            'description' => 'آشنایی با مفاهیم پایه امنیت و تهدیدهای رایج.',
            'order' => 1,
        ],
        [
            'title' => 'حملات XSS و CSRF',
            'description' => 'شناخت و جلوگیری از Cross-Site Scripting و CSRF.',
            'order' => 2,
        ],
        [
            'title' => 'SQL Injection و امنیت دیتابیس',
            'description' => 'جلوگیری از تزریق SQL و استفاده امن از ORM.',
            'order' => 3,
        ],
        [
            'title' => 'Authentication و Password Security',
            'description' => 'هش رمز عبور، Rate Limiting و محافظت از حساب‌ها.',
            'order' => 4,
        ],
        [
            'title' => 'مدیریت دسترسی و Authorization',
            'description' => 'Role، Permission و Policy در اپلیکیشن‌های وب.',
            'order' => 5,
        ],
        [
            'title' => 'امن‌سازی API و Deployment',
            'description' => 'HTTPS، CORS، Security Header ها و نکات انتشار.',
            'order' => 6,
        ],
    ],
            13 => [
        [
            'title' => 'MVC چیست و چرا استفاده می‌شود؟',
            'description' => 'بررسی مفهوم Model، View و Controller.',
            'order' => 1,
        ],
        [
            'title' => 'نقش Model در MVC',
            'description' => 'مدیریت داده و منطق تجاری در Model.',
            'order' => 2,
        ],
        [
            'title' => 'نقش View در MVC',
            'description' => 'نمایش داده و ارتباط با کاربر.',
            'order' => 3,
        ],
        [
            'title' => 'نقش Controller در MVC',
            'description' => 'مدیریت درخواست‌ها و هماهنگی بین Model و View.',
            'order' => 4,
        ],
        [
            'title' => 'پیاده‌سازی MVC در فریم‌ورک‌ها',
            'description' => 'بررسی MVC در Laravel و سایر فریم‌ورک‌ها.',
            'order' => 5,
        ],
        [
            'title' => 'اشتباهات رایج در معماری MVC',
            'description' => 'چگونه از Fat Controller و Bad Design جلوگیری کنیم.',
            'order' => 6,
        ],
    ],
            14 => [
        [
            'title' => 'Clean Code چیست؟',
            'description' => 'تعریف کد تمیز و اهمیت آن در پروژه‌های واقعی.',
            'order' => 1,
        ],
        [
            'title' => 'نام‌گذاری صحیح متغیرها و متدها',
            'description' => 'انتخاب نام‌های خوانا و معنادار.',
            'order' => 2,
        ],
        [
            'title' => 'توابع تمیز و کوتاه',
            'description' => 'Single Responsibility و کاهش پیچیدگی.',
            'order' => 3,
        ],
        [
            'title' => 'مدیریت وابستگی‌ها',
            'description' => 'Dependency Injection و کاهش Coupling.',
            'order' => 4,
        ],
        [
            'title' => 'Refactoring کد',
            'description' => 'بهبود کدهای موجود بدون تغییر رفتار.',
            'order' => 5,
        ],
        [
            'title' => 'Code Smell ها و Anti-pattern ها',
            'description' => 'شناسایی و رفع مشکلات رایج در کدنویسی.',
            'order' => 6,
        ],
    ],
            15 => [
        [
            'title' => 'تحلیل و طراحی پروژه فروشگاه',
            'description' => 'بررسی نیازمندی‌ها و طراحی ساختار پروژه.',
            'order' => 1,
        ],
        [
            'title' => 'پیاده‌سازی سیستم کاربران',
            'description' => 'ثبت‌نام، ورود و مدیریت پروفایل کاربران.',
            'order' => 2,
        ],
        [
            'title' => 'مدیریت محصولات و دسته‌بندی‌ها',
            'description' => 'CRUD محصولات، دسته‌بندی و تصاویر.',
            'order' => 3,
        ],
        [
            'title' => 'سبد خرید و فرآیند سفارش',
            'description' => 'افزودن به سبد خرید و ثبت سفارش.',
            'order' => 4,
        ],
        [
            'title' => 'پرداخت آنلاین و فاکتور',
            'description' => 'اتصال به درگاه پرداخت و مدیریت تراکنش‌ها.',
            'order' => 5,
        ],
        [
            'title' => 'پنل مدیریت فروشگاه',
            'description' => 'مدیریت سفارش‌ها، کاربران و گزارش‌ها.',
            'order' => 6,
        ],
    ],
        ];

        foreach ($chaptersByCourse as $courseId => $chapters) {
            foreach ($chapters as $chapter) {

                Chapter::create([
                    'course_id' => $courseId,
                    'title' => $chapter['title'],
                    'description' => $chapter['description'],
                    'order' => $chapter['order'],
                    'is_published' => fake()->boolean(),
                ]);

            }
        }
    }
}
