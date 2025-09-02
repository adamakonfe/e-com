<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class CartCount extends Component
{
    public function render()
    {
        if (!Auth::check()) {
            return '';
        }

        $count = Cache::remember('cart_count_' . Auth::id(), 300, function () {
            return Auth::user()->cartItems()->sum('quantity');
        });

        return $count > 0 ? view('components.cart-count', compact('count')) : '';
    }
}