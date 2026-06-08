<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\MostRecentProduct;
use Auth;
use Exception;
use Illuminate\Support\Facades\Log;

class SimilarComponent extends Component
{
    public $slug;
    public $quantity=1;
    
    public function mount($slug){
        $this->slug=$slug;
    }

    public function render()
    {
        try{
            $product=Product::where('slug',$this->slug)->first();
            $products=Product::where('category_id',$product->category_id)->latest()->get();
            $similar_category = Subcategory::where('id',$product->subcategory_id)->first();
            return view('livewire.similar-component',['products'=>$products,'similar_category'=>$similar_category]);
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }

    public function addCart($id, $price)
    {
        try {
            $carts = Cart::where('user_id', Auth()->user()->id)->where('products_id', $id)->first();
            if ($carts) { 
                $carts->qty = $carts->qty + 1;
                $carts->save();
            } else {
                $cart = new Cart;
                $cart->user_id = Auth::user()->id;  
                $cart->products_id = $id;
                $cart->price = $price;
                $cart->qty = 1; 
                $cart->save();
            }
            $recent = MostRecentProduct::where('user_id', Auth()->user()->id)->where('product_id', $id)->first();
            if ($recent) { 
                $recent->qty = $recent->qty + 1; 
                $recent->save();
            } else {
                $recent = new MostRecentProduct;
                $recent->user_id = Auth::user()->id;  
                $recent->product_id = $id;
                $recent->qty = 1;
                $recent->save();
            }
            $this->emitTo('cart-icon-component', 'refreshComponent');
            return redirect()->route('shop.cart')->with('message', 'Product Info Added in your Cart');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the item to the cart.'); 
        }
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

    public function store($product_id,$product_name,$product_price){
        Cart::instance('cart')->add($product_id,$product_name,1,$product_price)->associate('\App\Models\Product');
        $this->emitTo('cart-icon-component','refreshComponent');
        return redirect()->route('shop.cart');
    }
}
