<div>
    {{-- The whole world belongs to you. --}}
    @php
        $witems=Cart::instance('wishlist')->content()->pluck('id');
    @endphp

    @if($witems->contains($rproducts->id))
        <button class="btn pro-like" wire:click="removeFromWishlist({{$rproducts->id}})">
        <!-- <i class="fa-solid fa-heart"></i> -->
        <img src="{{asset('images/like-2.png')}}" alt="">
        </button>
    @else
        <button class="btn pro-like"  wire:click="addToWishlist({{$rproducts->id}},'{{$rproducts->name}}',{{$rproducts->regular_price}})">
        <!-- <i class="fa-regular fa-heart"></i> -->
        <img src="{{asset('images/like-1.png')}}" alt="">
        </button>
    @endif
</div>