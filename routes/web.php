<?php

use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CourseController;
use App\Http\Controllers\Front\IndexController;
use App\Http\Controllers\Front\InvoiceController;
use App\Http\Controllers\Front\PaymentController;
use App\Http\Controllers\Shared\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('home');

Route::get('/out', function () {
    auth()->logout();
});

Route::get('course/{course:slug}', [CourseController::class, 'show'])->name('course.show');
Route::post('cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('cart', [CartController::class, 'index'])->name('cart.index');

Route::middleware('auth')->group(function () {
    Route::post('course/{course:slug}/review', [ReviewController::class, 'store'])
        ->name('course-review.store');

    Route::post('payment/checkout', [PaymentController::class, 'checkout'])
        ->name('payment.checkout');
    Route::get('payment/callback', [PaymentController::class, 'callback'])
        ->name('payment.callback');
    Route::get('order/invoice/{tracking_code}', [InvoiceController::class, 'show'])
        ->name('order.invoice');
});

/*Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});*/

require __DIR__ . '/auth.php';
require __DIR__ . '/dashboard.php';
require __DIR__ . '/admin.php';


/*Route::get('/email', function () {

    $token = 'test-reset-token-123';

    $notification = new SendResetPasswordEmailNotification($token);

    // render خروجی HTML ایمیل
    return $notification->toMail(new class {
        public function getEmailForPasswordReset()
        {
        }
    })->render();
});*/
