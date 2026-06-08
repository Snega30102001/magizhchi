<?php

namespace App\Http\Livewire;
use Cart;
use App\Models\Product;
use App\Models\Wishlist;
use Auth;
use Exception;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class WishlistDetailComponent extends Component
{
    public $wishlist;
    public $rproducts;

    public function mount($rproducts)
    {
        $this->wishlist = Cart::instance('wishlist')->content()->pluck('id');
        $this->rproducts = $rproducts;
    }

    public function addToWishlist($id){
        try {
            $wishlist = new Wishlist;
            $wishlist->user_id = Auth::user()->id;  
            $wishlist->product_id = $id;
            $wishlist->save();

            $this->emitTo('wishlist-icon-component', 'refreshComponent');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the item to the Wishlist.'); 
        }
    }

    public function removeFromWishlist($id){
        try {
            $wishlist = Wishlist::where('user_id', Auth()->user()->id)->where('product_id', $id)->first();
            if ($wishlist) {
                $wishlist->delete();
                $this->emitTo('wishlist-icon-component', 'refreshComponent');
                return redirect()->back()->with('message', 'Item removed from the Wishlist successfully.');
            } else {
                return redirect()->back()->with('error', 'Item not found in the Wishlist.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while removing the item from the Wishlist.'); 
        }
    }

    public function render()
    {
        try{
            return view('livewire.wishlist-detail-component');
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
