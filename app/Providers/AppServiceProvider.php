<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(CartService $cartService): void
    {
        Schema::defaultStringLength(191);
        View::composer('*', function ($view) use ($cartService) {
            $view->with('cartCount', $cartService->count());
        });
    }
}
