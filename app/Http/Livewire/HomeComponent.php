<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\MostRecentProduct;
use App\Models\Wishlist;
use Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Events\DispatchesEvents;
use Exception;
use Illuminate\Support\Facades\Log;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;

class HomeComponent extends Component
{
    public $recentlyViewedProducts = [];

    public function mount()
    {
        // Retrieve recently viewed product IDs from the session
        $recentlyViewedProductIds = session('recently_viewed_products', []);
        
        // Fetch products based on the recently viewed product IDs
        $this->recentlyViewedProducts = Product::whereIn('id', $recentlyViewedProductIds)->get();
    }

    public function render()
    {
        try {
            // Fetch products based on categories and other conditions
            $products = Product::where('category_id', 1)->latest()->take(12)->get();
            $products_home_decor = Product::where('category_id', 2)->latest()->take(12)->get();
            $products_mom = Product::where('category_id', 3)->latest()->take(12)->get();
            $latest_products = Product::where('top_trend', 'yes')->latest()->take(8)->get();

            // Return the main view with the fetched products
            return view('livewire.home-component', [
                'latest_products' => $latest_products,
                'products' => $products,
                'products_home_decor' => $products_home_decor,
                'products_mom' => $products_mom
            ]);
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());

            // Return an error view component
            return view('livewire.error-page-component');
        }
    }

    public function store($product_id, $product_name, $product_price)
    {
        // Add product to the shopping cart instance
        ShoppingCart::instance('cart')->add($product_id, $product_name, 1, $product_price)->associate(Product::class);

        // Emit event to refresh the cart icon component
        $this->emitTo('cart-icon-component', 'refreshComponent');

        // Redirect to the cart page
        return redirect()->route('shop.cart');
    }

    public function addCart($id, $price)
    {
        try {
            // Check if the product is already in the cart
            $cart = Cart::where('user_id', Auth::id())->where('products_id', $id)->first();
            if ($cart) {
                // Increment the quantity if the product is already in the cart
                $cart->qty += 1;
                $cart->save();
            } else {
                // Add a new product to the cart
                $cart = new Cart;
                $cart->user_id = Auth::id();
                $cart->products_id = $id;
                $cart->price = $price;
                $cart->qty = 1;
                $cart->save();
            }

            // Add to the most recent products list
            $recent = MostRecentProduct::where('user_id', Auth::id())->where('product_id', $id)->first();
            if ($recent) {
                $recent->qty += 1;
                $recent->save();
            } else {
                $recent = new MostRecentProduct;
                $recent->user_id = Auth::id();
                $recent->product_id = $id;
                $recent->qty = 1;
                $recent->save();
            }

            // Emit event to refresh the cart icon component
            $this->emitTo('cart-icon-component', 'refreshComponent');

            // Redirect to the cart page with a success message
            return redirect()->route('shop.cart')->with('message', 'Product Info Added to your Cart');
        } catch (Exception $e) {
            // Redirect back with an error message
            return redirect()->back()->with('error', 'An error occurred while adding the item to the cart.');
        }
    }

    public function addToWishlist($id)
    {
        try {
            // Add product to the wishlist
            $wishlist = new Wishlist;
            $wishlist->user_id = Auth::id();
            $wishlist->product_id = $id;
            $wishlist->save();

            // Emit event to refresh the wishlist icon component
            $this->emitTo('wishlist-icon-component', 'refreshComponent');
        } catch (Exception $e) {
            // Redirect back with an error message
            return redirect()->back()->with('error', 'An error occurred while adding the item to the Wishlist.');
        }
    }

    public function removeFromWishlist($id)
    {
        try {
            // Find the product in the wishlist
            $wishlist = Wishlist::where('user_id', Auth::id())->where('product_id', $id)->first();
            if ($wishlist) {
                // Remove the product from the wishlist
                $wishlist->delete();
                $this->emitTo('wishlist-icon-component', 'refreshComponent');

                // Redirect back with a success message
                return redirect()->back()->with('message', 'Item removed from the Wishlist successfully.');
            } else {
                // Redirect back with an error message if the product was not found in the wishlist
                return redirect()->back()->with('error', 'Item not found in the Wishlist.');
            }
        } catch (Exception $e) {
            // Redirect back with an error message
            return redirect()->back()->with('error', 'An error occurred while removing the item from the Wishlist.');
        }
    }
}
