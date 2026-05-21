<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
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
    public function boot(): void
    {
        // Share cart count with all views - only on actual page views, not during auth
        View::composer([
            'layouts.*',
            'dashboard',
            'home',
            'about',
            'contact'
        ], function ($view) {
            $cartItemCount = 0;
            if (Auth::check()) {
                $cart = \App\Models\Cart::where('user_id', Auth::id())->first();
                if ($cart) {
                    $cartItemCount = $cart->items()->sum('quantity');
                }
            }
            $view->with('globalCartItemCount', $cartItemCount);
        });
    }
}