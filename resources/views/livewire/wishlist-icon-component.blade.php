<?php

use App\Models\Wishlist;

$wishlistCount = Auth::check() ? Wishlist::where('user_id', auth()->user()->id)->sum('qty') : 0;

?>
<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
    <div class="nv-icon me-3">
        <div class="icon-div me-2">
            <a href="{{route('product.wishlist')}}" class="position-relative nav-icon-div">
                <img src="{{asset('image/heart.png')}}" alt="">
                @if(Auth::check() && $wishlistCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-white" style="color:var(--c2) !important;background-color:white !important">
                        {{ $wishlistCount }}
                        <span class="visually-hidden">unread messages</span>
                    </span>
                @endif
            </a>
        </div>
    </div>
</div>
