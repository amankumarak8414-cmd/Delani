<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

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
    public function boot()
    {
        // Agar console (migrate, db:seed, artisan commands) run ho rahi ho to skip kar do
        if ($this->app->runningInConsole()) {
            return;
        }

        View::composer('layouts.header', function ($view) {
            $cartItems = Cart::with('product')
                ->where('user_id', auth()->id())
                ->get();

            $cartTotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

            $view->with(compact('cartItems', 'cartTotal'));
        });
    }
}
