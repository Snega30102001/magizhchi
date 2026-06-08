<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Cart;
use App\Models\MostRecentProduct;
use Auth;
use Exception;
use Illuminate\Support\Facades\Log;

class WishlistComponent extends Component
{
    public $quantity = 1;
    
    public function render()
    {
        try{
            if(Auth()->user()){
                $wishlists = Product::leftJoin('wishlists', 'wishlists.product_id', '=', 'products.id')
                        ->select('products.*', 'wishlists.id', 'wishlists.user_id','wishlists.product_id') // Select specific columns
                        ->where('wishlists.user_id', Auth::user()->id)
                        ->latest()
                        ->get();
              
                return view('livewire.wishlist-component',['wishlists'=>$wishlists]);
            }else{
                $wishlists = [];
                return view('livewire.wishlist-component',['wishlists'=>$wishlists]);
            }
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }

    public function removeFromWishlist($id){
        try {
            $wishlist = Wishlist::find($id);
            if ($wishlist) {
                $wishlist->delete();
                $this->emitTo('wishlist-icon-component', 'refreshComponent');
                return redirect()->back()->with('message', 'Item removed from the Wishlist.');
            } else {
                return redirect()->back()->with('error', 'Item not found in the Wishlist.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while removing the item from the Wishlist.'); 
        }
    }    

    public function store($product_id,$product_name,$product_price){
        try{
            Cart::instance('cart')->add([
                'id' => $product_id,
                'name' => $product_name,
                'qty' => $this->quantity,
                'price' => $product_price,
            ])->associate('\App\Models\Product');        
            session()->flash('success', 'Item added in cart');
            $this->emitTo('cart-icon-component', 'refreshComponent');
            return redirect()->route('shop.cart');
        }catch (\Exception $e) {
            return redirect()->back()->with('error','An error occurred while add the item to the cart.'); 
        }
    }

}
