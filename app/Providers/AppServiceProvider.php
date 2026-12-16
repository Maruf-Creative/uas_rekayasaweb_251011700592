<?php

namespace App\Providers;

use App\Models\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer(['layouts.storefront', 'layouts.app'], function ($view) {
            $cartItemCount = 0;
            $user = Auth::user();

            if ($user && $user->isCustomer()) {
                $cart = Cart::withSum([
                    'items as total_qty' => fn ($query) => $query->whereHas(
                        'product',
                        fn ($productQuery) => $productQuery->where('status', \App\Models\Product::STATUS_ACTIVE)
                    ),
                ], 'quantity')
                    ->where('user_id', $user->id)
                    ->first();
                $cartItemCount = (int) ($cart?->total_qty ?? 0);
            }

            $view->with('cartItemCount', $cartItemCount);
        });
    }
}
