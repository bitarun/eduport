# 🎓 EduPort — Online Course Platform

[English](#english) | [فارسی](#فارسی)

A full-featured online course marketplace (Udemy-style) built with Laravel 12 — covering course creation, a shopping cart that survives login, real payment gateway integration (Zibal), and a database-driven settings system, all built around a clean **Service + DTO** architecture.

یک پلتفرم کامل فروش دوره‌ی آموزشی آنلاین (مشابه یودمی)، ساخته‌شده با لاراول ۱۲ — شامل ساخت دوره، سبد خریدی که بعد از ورود کاربر از بین نمی‌رود، اتصال واقعی به درگاه پرداخت (زیبال)، و یک سیستم تنظیمات مبتنی بر دیتابیس، همه بر پایه‌ی یک معماری تمیز **Service + DTO**.

---

## English

### Overview
EduPort is an e-learning marketplace where teachers publish multi-chapter video courses and students browse, purchase, and review them. What sets it apart from a typical CRUD app is how deliberately the checkout/payment flow, cart persistence, and site configuration are engineered.

### ✨ Key Strengths

#### 💳 Real Payment Gateway Integration, Done Defensively
- A dedicated `ZibalService` wraps the **Zibal payment gateway** API (request + verify), translating the gateway's numeric result codes into clear Persian error messages via a `match` expression — rather than leaking raw API codes to the user.
- The entire checkout flow (`PaymentController::checkout`) wraps order + payment creation in a **database transaction**, only calling the external payment API *after* the transaction commits — so a failed HTTP call to the gateway can never leave a half-created order behind.
- The payment callback correctly guards against **double-processing**: it checks whether a payment is already `success` before touching the database again, and only creates enrollments, marks the order paid, and clears the cart inside one atomic transaction — a proper safeguard against a payment gateway calling the callback more than once.

#### 🧱 Real DTOs, Not Just Arrays
- `CreateOrderDTO` and `PaymentRequestDTO` are **immutable (`readonly`) value objects** that validate their own invariants in the constructor (e.g. rejecting a negative amount or an empty cart) — invalid states become literally unrepresentable, rather than being checked ad-hoc in a controller.
- `CreateOrderDTO::fromCartItems()` also computes a **cart hash** (`sha256` of sorted course IDs + prices) used to detect and reuse an existing *pending* order for the same cart — a subtle but effective way to prevent duplicate pending orders piling up when a user retries checkout.

#### 🛒 Cart That Survives Login
- Guests can add courses to a **session-based cart**; once they log in, `MergeCartAfterLogin` (a queued listener on Laravel's built-in `Login` event) automatically merges the session cart into their persistent database cart — a detail that's easy to skip but meaningfully improves the buying experience.

#### ⚙️ Database-Driven, Cached Site Settings
- Site configuration (mail credentials, payment gateway keys, social links, etc.) lives in the database via a simple `Setting` key-value model, rather than requiring a redeploy to change.
- `Setting::get()` transparently **caches each key forever** and busts the cache on write (`Setting::set()`), so reading settings is as fast as reading from array config — with the added flexibility of an admin-editable database.
- `SettingServiceProvider` pushes these settings into Laravel's runtime config on boot (mail, payment gateway) — meaning existing Laravel facades (`Mail`, the gateway service) just work without code changes when an admin updates settings.

#### 🔐 Business-Rule-Aware Authorization
- `ReviewPolicy::create()` doesn't just check for a logged-in user — it verifies the user actually has an **active enrollment** in the course before allowing a review, correctly modeling "only people who bought the course can review it."

#### 🧩 Rich, Well-Modeled Course Domain
- Clean accessor-driven pricing logic on the `Course` model (`discountAmount`, `finalPrice`, `hasDiscountAmount`) keeps discount math in one place instead of scattered across views and controllers.
- A dedicated `CourseFileUploaderService` handles temporary file uploads for the multi-step course-creation wizard, cleanly separating file-handling concerns from the controller.

### 🛠️ Tech Stack
- **Backend:** PHP 8.2, Laravel 12
- **Payments:** Zibal gateway (custom HTTP client service)
- **Content:** `mews/purifier` (safe HTML for course descriptions), TinyMCE
- **Persian Support:** `hekmatinasser/verta` (Jalali calendar), Vazir/Yekan fonts
- **Frontend:** Vite, Blade

### 🚀 Getting Started
```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate --seed

npm run dev
php artisan serve
```

Configure the Zibal merchant ID, callback URL, and mail credentials from the **admin settings panel** after your first login — no `.env` editing required for these.

---

## فارسی

### معرفی
EduPort یک بازارچه‌ی آموزش آنلاین است که در آن مدرس‌ها دوره‌های ویدیویی چندفصلی منتشر می‌کنند و دانشجویان آن‌ها را مرور، خریداری و نقد می‌کنند. چیزی که این پروژه را از یک اپلیکیشن CRUD معمولی متمایز می‌کند، طراحی آگاهانه‌ی فرآیند پرداخت، پایداری سبد خرید، و پیکربندی سایت است.

### ✨ نقاط قوت اصلی

#### 💳 اتصال واقعی به درگاه پرداخت، با رویکردی دفاعی
- یک `ZibalService` اختصاصی، API **درگاه پرداخت زیبال** (درخواست + تأیید) را کپسوله می‌کند و کدهای عددی نتیجه‌ی درگاه را با یک عبارت `match` به پیام‌های خطای فارسیِ واضح ترجمه می‌کند — به‌جای نشت کدهای خام API به کاربر.
- کل فرآیند تسویه‌حساب (`PaymentController::checkout`) ایجاد سفارش و پرداخت را داخل یک **تراکنش دیتابیس** قرار می‌دهد و فقط *پس از* commit شدن تراکنش، API خارجی پرداخت را فراخوانی می‌کند — به این ترتیب شکست خوردن یک درخواست HTTP به درگاه هرگز یک سفارش نیمه‌ساخته باقی نمی‌گذارد.
- callback پرداخت به‌درستی در برابر **پردازش دوباره** محافظت می‌کند: پیش از دست‌زدن دوباره به دیتابیس، بررسی می‌کند آیا پرداخت از قبل `success` بوده یا نه، و ایجاد ثبت‌نام دوره، علامت‌گذاری سفارش به‌عنوان پرداخت‌شده، و پاک‌کردن سبد خرید را همگی داخل یک تراکنش اتمی انجام می‌دهد — محافظتی درست در برابر فراخوانی چندباره‌ی callback توسط درگاه پرداخت.

#### 🧱 DTOهای واقعی، نه فقط آرایه
- `CreateOrderDTO` و `PaymentRequestDTO` **آبجکت‌های مقدار غیرقابل‌تغییر (`readonly`)** هستند که ثابت‌های خودشان را در سازنده (Constructor) اعتبارسنجی می‌کنند (مثلاً رد کردن مبلغ منفی یا سبد خرید خالی) — یعنی حالت‌های نامعتبر عملاً غیرقابل‌بازنمایی می‌شوند، به‌جای بررسی موردی در کنترلر.
- `CreateOrderDTO::fromCartItems()` همچنین یک **هش سبد خرید** (`sha256` از شناسه و قیمت دوره‌های مرتب‌شده) محاسبه می‌کند که برای شناسایی و استفاده‌ی مجدد از یک سفارش *در انتظار (pending)* موجود برای همان سبد خرید به کار می‌رود — راهکاری ظریف اما مؤثر برای جلوگیری از انباشته‌شدن سفارش‌های تکراری در انتظار، هنگامی که کاربر چندبار تسویه‌حساب را امتحان می‌کند.

#### 🛒 سبد خریدی که بعد از ورود کاربر از بین نمی‌رود
- کاربران مهمان می‌توانند دوره‌ها را به یک **سبد خرید مبتنی بر سشن** اضافه کنند؛ به‌محض ورود، `MergeCartAfterLogin` (یک Listener صف‌شده روی رویداد داخلی `Login` لاراول) سبد خرید سشن را به‌طور خودکار با سبد خرید دائمی کاربر در دیتابیس ادغام می‌کند — جزئیاتی که به‌راحتی نادیده گرفته می‌شود ولی تجربه‌ی خرید را واقعاً بهتر می‌کند.

#### ⚙️ تنظیمات سایت مبتنی بر دیتابیس و کش‌شده
- پیکربندی سایت (اطلاعات ایمیل، کلیدهای درگاه پرداخت، لینک‌های شبکه‌ی اجتماعی و غیره) در دیتابیس از طریق یک مدل ساده‌ی کلید-مقدار به نام `Setting` نگهداری می‌شود، به‌جای نیاز به دیپلوی مجدد برای تغییر آن‌ها.
- `Setting::get()` هر کلید را به‌طور شفاف **برای همیشه کش می‌کند** و در زمان نوشتن (`Setting::set()`) کش را باطل می‌کند، بنابراین خواندن تنظیمات به سرعت خواندن از یک فایل config است — با انعطاف اضافه‌ی قابل‌ویرایش‌بودن از طریق پنل ادمین.
- `SettingServiceProvider` این تنظیمات را در زمان بوت به config زمان اجرای لاراول تزریق می‌کند (ایمیل، درگاه پرداخت) — یعنی facadeهای موجود لاراول (`Mail`، سرویس درگاه) بدون نیاز به تغییر کد، به‌محض تغییر تنظیمات توسط ادمین، درست کار می‌کنند.

#### 🔐 احراز دسترسی آگاه از قوانین کسب‌وکار
- `ReviewPolicy::create()` فقط بررسی نمی‌کند که کاربر لاگین کرده یا نه — بلکه واقعاً تأیید می‌کند کاربر یک **ثبت‌نام فعال** در آن دوره دارد پیش از اجازه‌ی ثبت نظر — مدل‌سازی درست این قانون که «فقط کسانی که دوره را خریده‌اند می‌توانند نظر بدهند».

#### 🧩 دامنه‌ی دوره‌ی آموزشی غنی و مدل‌سازی‌شده
- منطق قیمت‌گذاری مبتنی بر Accessor روی مدل `Course` (`discountAmount`, `finalPrice`, `hasDiscountAmount`) محاسبات تخفیف را در یک‌جا نگه می‌دارد، به‌جای پخش‌شدن در ویوها و کنترلرهای مختلف.
- یک `CourseFileUploaderService` اختصاصی، آپلود فایل‌های موقت برای ویزارد چندمرحله‌ای ساخت دوره را مدیریت می‌کند و منطق مدیریت فایل را از کنترلر جدا نگه می‌دارد.

### 🛠️ تکنولوژی‌های استفاده‌شده
- **بک‌اند:** PHP 8.2، Laravel 12
- **پرداخت:** درگاه زیبال (سرویس اختصاصی HTTP)
- **محتوا:** `mews/purifier` (پاک‌سازی امن HTML برای توضیحات دوره)، TinyMCE
- **پشتیبانی فارسی:** `hekmatinasser/verta` (تقویم جلالی)، فونت‌های وزیر/یکان
- **فرانت‌اند:** Vite، Blade

### 🚀 راه‌اندازی پروژه
```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate --seed

npm run dev
php artisan serve
```

شناسه‌ی پذیرنده‌ی زیبال، آدرس callback، و اطلاعات ایمیل را می‌توانید پس از اولین ورود، از **پنل تنظیمات ادمین** پیکربندی کنید — بدون نیاز به ویرایش دستی فایل `.env`.

---

## 📄 License
This project is open-sourced software.
این پروژه به‌صورت متن‌باز منتشر شده است.
