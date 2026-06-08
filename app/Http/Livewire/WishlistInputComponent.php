<?php

namespace App\Http\Livewire;
use Cart;
use App\Models\Product;
use Exception;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class WishlistInputComponent extends Component
{
    public $wishlist;
    public $rproducts;

    public function mount($rproducts)
    {
        $this->wishlist = Cart::instance('wishlist')->content()->pluck('id');
        $this->rproducts = $rproducts;
    }

    public function addToWishlist($product_id, $product_name, $product_price)
    {
        Cart::instance('wishlist')->add($product_id, $product_name, 1, $product_price)->associate('\App\Models\Product');
        $this->wishlist = Cart::instance('wishlist')->content()->pluck('id');
        $this->emitTo('wishlist-icon-component', 'refreshComponent');
    }

    public function removeFromWishlist($product_id)
    {
        foreach (Cart::instance('wishlist')->content() as $witem) {
            if ($witem->id == $product_id) {
                Cart::instance('wishlist')->remove($witem->rowId);
                $this->emitTo('wishlist-icon-component', 'refreshComponent');
                return;
            }
        }
    }

    public function render()
    {
        try{
            return view('livewire.wishlist-input-component');
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
