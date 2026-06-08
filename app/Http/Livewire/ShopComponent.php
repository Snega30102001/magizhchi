<?php

namespace App\Http\Livewire; // Namespace declaration for the Livewire component

use Livewire\Component; // Importing Livewire's Component class
use Livewire\WithPagination; // Importing the WithPagination trait for paginated data
use App\Models\Category; // Importing the Category model
use App\Models\Product; // Importing the Product model
use App\Models\Subcategory; // Importing the Subcategory model
use App\Models\Wishlist; // Importing the Wishlist model
use App\Models\MostRecentProduct; // Importing the MostRecentProduct model
use App\Models\Cart; // Importing the Cart model
use Illuminate\Support\Facades\Auth; // Importing Auth facade for authentication
use Illuminate\Support\Facades\Log; // Importing Log facade for logging errors
use Exception; // Importing Exception class for handling exceptions
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;

class ShopComponent extends Component
{
    use WithPagination; // Using WithPagination trait for pagination functionality

    public $slug; // Public property to hold the category slug
    public $selectedPriceRange; // Public property to hold the selected price range for filtering

    public function mount($slug)
    {
        $this->slug = $slug; // Initialize the slug property with the provided slug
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
            $wishlist = Wishlist::where('user_id', Auth::user()->id)->where('product_id', $id)->first();
            if ($wishlist) {
                $wishlist->delete(); // Delete the wishlist entry if it exists
                $this->emitTo('wishlist-icon-component', 'refreshComponent'); // Emit an event to refresh the wishlist icon component
                session()->flash('message', 'Item removed from your Wishlist successfully.'); // Set a success message in the session
            } else {
                session()->flash('error', 'Item not found in your Wishlist.'); // Set an error message if the item is not found
            }
        } catch (Exception $e) {
            Log::error('Error removing from wishlist: ' . $e->getMessage()); // Log any error that occurs
            session()->flash('error', 'An error occurred while removing the item from the Wishlist.'); // Set an error message in the session
        }
    }

    public function store($product_id, $product_name, $product_price)
    {
        try {
            ShoppingCart::instance('cart')->add($product_id, $product_name, 1, $product_price)
                ->associate('\App\Models\Product'); // Add the product to the shopping cart

            session()->flash('success', 'Item added to cart'); // Set a success message in the session
            $this->emitTo('cart-icon-component', 'refreshComponent'); // Emit an event to refresh the cart icon component
            return redirect()->route('shop.cart'); // Redirect to the cart page
        } catch (Exception $e) {
            Log::error('Error adding to cart: ' . $e->getMessage()); // Log any error that occurs
            session()->flash('error', 'An error occurred while adding the item to the cart.'); // Set an error message in the session
        }
    }

    public function render()
    {
        try {
            $categories = Category::where('slug', $this->slug)->firstOrFail(); // Get the category based on the slug

            $query = Product::where('category_id', $categories->id); // Query products based on category ID

           // $products = $query->latest()->paginate(24); // Paginate the products-->Edited by uma 
           $products = $query
                      ->orderByRaw("CASE WHEN stock_status = 'instock' THEN 0 ELSE 1 END")
                      ->orderByRaw("CAST(SUBSTRING_INDEX(regular_price, ',', 1) AS DECIMAL(10,2)) ASC")
                      ->orderByRaw("CAST(quantity AS UNSIGNED) DESC")
                      ->orderBy('id')   // tie-breaker for stable pagination
                      ->paginate(24);

    
            $homeDecor = Subcategory::where('category_id', 2)->get(); // Get home decor subcategories
            $categoryBaby = Subcategory::where('category_id', 1)->get(); // Get baby store subcategories
            $categoryMom = Subcategory::where('category_id', 3)->get(); // Get mom store subcategories

            return view('livewire.shop-component', [
                'products' => $products,
                'categories' => $categories,
                'homeDecor' => $homeDecor,
                'categoryBaby' => $categoryBaby,
                'categoryMom' => $categoryMom,
            ]); // Render the view with the data
        } catch (Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage()); // Log any error that occurs
            return view('livewire.error-page-component'); // Render an error page component
        }
    }
}
