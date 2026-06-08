<?php

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;

$cartsCount = Auth::check() ? Cart::where('user_id', auth()->user()->id)->sum('qty') : 0;

?>

<div>
    {{-- Nothing in the world is as soft and yielding as water. --}}
    <div class="nv-icon">
        <div class="icon-div me-2">
            <a href="{{ route('shop.cart') }}" class="position-relative nav-icon-div">
                <img src="{{ asset('image/cart.png') }}" alt="Cart Icon">
                @if(Auth::check() && $cartsCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-white"
                          style="color:var(--c2) !important; background-color:white !important;">
                        {{ $cartsCount }}
                        <span class="visually-hidden">Items in Cart</span>
                    </span>
                @elseif(!Auth::check() && ShoppingCart::instance('cart')->count() > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-white"
                          style="color:var(--c2) !important; background-color:white !important;">
                        {{ ShoppingCart::instance('cart')->count() }}
                        <span class="visually-hidden">Items in Cart</span>
                    </span>
                @endif
            </a>
        </div>
    </div>
</div>
