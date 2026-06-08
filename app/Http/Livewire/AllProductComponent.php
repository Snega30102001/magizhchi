<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\MostRecentProduct;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;
use Illuminate\Support\Facades\Log;
use Auth;
use Exception;

class AllProductComponent extends Component
{
    use WithPagination;

    public function store($product_id, $product_name, $product_price)
    {
        ShoppingCart::instance('cart')
            ->add($product_id, $product_name, 1, $product_price)
            ->associate('\App\Models\Product');

        session()->flash('success', 'Item added in cart');
        $this->emitTo('cart-icon-component', 'refreshComponent');

        return redirect()->route('shop.cart');
    }

    public function addCart($id, $price)
    {
        try {
            $userId = Auth::id();

            $cart = Cart::where('user_id', $userId)
                ->where('products_id', $id)
                ->first();

            if ($cart) {
                $cart->qty += 1;
            } else {
                $cart = new Cart;
                $cart->user_id     = $userId;
                $cart->products_id = $id;
                $cart->price       = $price;
                $cart->qty         = 1;
            }
            $cart->save();

            $recent = MostRecentProduct::where('user_id', $userId)
                ->where('product_id', $id)
                ->first();

            if ($recent) {
                $recent->qty += 1;
            } else {
                $recent = new MostRecentProduct;
                $recent->user_id    = $userId;
                $recent->product_id = $id;
                $recent->qty        = 1;
            }
            $recent->save();

            $this->emitTo('cart-icon-component', 'refreshComponent');

            return redirect()->route('shop.cart')->with('message', 'Product Info Added in your Cart');
        } catch (Exception $e) {
            Log::error('Error adding product to cart: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while adding the item to the cart.');
        }
    }

    public function addToWishlist($id)
    {
        try {
            // Prevent duplicate wishlist rows for the same user/product.
            Wishlist::firstOrCreate([
                'user_id'    => Auth::id(),
                'product_id' => $id,
            ]);

            $this->emitTo('wishlist-icon-component', 'refreshComponent');
        } catch (Exception $e) {
            Log::error('Error adding product to wishlist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while adding the item to the Wishlist.');
        }
    }

    public function removeFromWishlist($id)
    {
        try {
            $wishlist = Wishlist::where('user_id', Auth::id())
                ->where('product_id', $id)
                ->first();

            if ($wishlist) {
                $wishlist->delete();
                $this->emitTo('wishlist-icon-component', 'refreshComponent');
                return redirect()->back()->with('message', 'Item removed from the Wishlist successfully.');
            } else {
                return redirect()->back()->with('error', 'Item not found in the Wishlist.');
            }
        } catch (Exception $e) {
            Log::error('Error removing product from wishlist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while removing the item from the Wishlist.');
        }
    }

    public function render()
    {
        try {
            // Eager-load sizes to avoid N+1; only select columns used by the blade.
            $products = Product::with(['sizes:id,product_id,sizes,size_quantity'])
                ->select('id','name','slug','image','full_price','regular_price','discount','stock_status','created_at')

                // ✅ SAME SORT AS SEARCH (sizes total stock based)
                ->orderByRaw("
                    (
                        SELECT 
                            CASE 
                                WHEN COALESCE(SUM(s.size_quantity), 0) = 0 
                                THEN 1 
                                ELSE 0 
                            END
                        FROM sizes s
                        WHERE s.product_id = products.id
                    ) ASC
                ")

                // ✅ Lowest price first (regular_price is VARCHAR)
                ->orderByRaw("CAST(regular_price AS DECIMAL(10,2)) ASC")

                // Optional tie-breaker for same price
                ->orderBy('created_at', 'desc')

                ->paginate(24);

            // Cache subcategories (1 hour). Adjust TTL if you update them often.
            $home_decor = cache()->remember('sub_home_decor', 3600, fn () =>
                Subcategory::where('category_id', 2)->get()
            );
            $category_baby = cache()->remember('sub_category_baby', 3600, fn () =>
                Subcategory::where('category_id', 1)->get()
            );
            $category_mom = cache()->remember('sub_category_mom', 3600, fn () =>
                Subcategory::where('category_id', 3)->get()
            );

            // Compute wishlist product IDs once; blade should use this array and avoid per-item queries.
            $wishlistIds = Auth::check()
                ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->all()
                : [];

            return view('livewire.all-product-component', [
                'products'      => $products,
                'home_decor'    => $home_decor,
                'category_baby' => $category_baby,
                'category_mom'  => $category_mom,
                'wishlistIds'   => $wishlistIds,
            ]);
        } catch (Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage());
            return view('livewire.error-page-component');
        }
    }
}
