@php
    use App\Models\Wishlist;
@endphp
<div>
    @php
        $wishlist = Wishlist::where('product_id',$rproducts->id)->first();
    @endphp
    @if(!Auth::user())
        <button class="btn pro-like" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            <i class="fa-regular fa-heart"></i>
        </button>
    @else
        @if($wishlist)
            <button class="btn pro-like" wire:click="removeFromWishlist({{$rproducts->id}})">
            <i class="fa-solid fa-heart"></i>
            </button>
        @else
            <button class="btn pro-like"  wire:click="addToWishlist({{$rproducts->id}})">
            <i class="fa-regular fa-heart"></i>
            </button>
        @endif
    @endif
</div>