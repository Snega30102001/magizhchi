<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Wishlist;
use App\Models\MostRecentProduct;
use App\Models\AnotherSubCategory;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductComponent extends Component
{
    use WithPagination;

    public $slug;
    public $selectedPriceRange;

    public function mount($slug)
    {
        $this->slug = $slug;
    }

    public function filterByPrice($priceRange)
    {
        $this->selectedPriceRange = $priceRange;
    }

    public function addCart($id, $price)
    {
        try {
            $cart = Cart::where('user_id', Auth::id())->where('products_id', $id)->first();
            if ($cart) {
                $cart->qty += 1;
                $cart->save();
            } else {
                $cart = new Cart;
                $cart->user_id = Auth::id();
                $cart->products_id = $id;
                $cart->price = $price;
                $cart->qty = 1;
                $cart->save();
            }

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

            $this->emitTo('cart-icon-component', 'refreshComponent');
            return redirect()->route('shop.cart')->with('message', 'Product added to your cart.');
        } catch (\Exception $e) {
            Log::error('Error adding product to cart: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while adding the item to the cart.');
        }
    }

    public function addToWishlist($id)
    {
        try {
            $wishlist = new Wishlist;
            $wishlist->user_id = Auth::id();
            $wishlist->product_id = $id;
            $wishlist->save();

            $this->emitTo('wishlist-icon-component', 'refreshComponent');
        } catch (\Exception $e) {
            Log::error('Error adding product to wishlist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while adding the item to the wishlist.');
        }
    }

    public function removeFromWishlist($id)
    {
        try {
            $wishlist = Wishlist::where('user_id', Auth::id())->where('product_id', $id)->first();
            if ($wishlist) {
                $wishlist->delete();
                $this->emitTo('wishlist-icon-component', 'refreshComponent');
                return redirect()->back()->with('message', 'Item removed from the wishlist successfully.');
            } else {
                return redirect()->back()->with('error', 'Item not found in the wishlist.');
            }
        } catch (\Exception $e) {
            Log::error('Error removing product to wishlist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while removing the item from the wishlist.');
        }
    }

    public function store($product_id, $product_name, $product_price)
    {
        try {
            ShoppingCart::instance('cart')->add($product_id, $product_name, 1, $product_price)->associate(Product::class);
            session()->flash('success', 'Item added to cart.');
            $this->emitTo('cart-icon-component', 'refreshComponent');
            return redirect()->route('shop.cart');
        } catch (\Exception $e) {
            Log::error('Error adding product to shopping cart: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while adding the item to the cart.');
        }
    }

    public function render()
    {
        try {
            $categories_info = Subcategory::where('slug', $this->slug)->first();

            // price sort expression: use first value before comma from regular_price, cast to number
            $priceSortExpr = "
                CAST(
                    NULLIF(
                        REPLACE(
                            REPLACE(
                                SUBSTRING_INDEX(regular_price, ',', 1),
                            '₹',''),
                        ' ',''),
                    '')
                AS DECIMAL(10,2))
            ";

            if (!$categories_info) {
                $categories_sub = AnotherSubCategory::where('slug', $this->slug)->firstOrFail();
                $categories_name = Subcategory::where('id', $categories_sub->subcategory_id)->firstOrFail();
                $query = Product::where('another_subcategory', $categories_sub->id);

               $products = $query
    ->with('sizes')
    ->get()

    ->sort(function ($a, $b) use ($priceSortExpr) {

        // PRICE
        $priceA = (float) str_replace([',', '₹', ' '], '', $a->regular_price);
        $priceB = (float) str_replace([',', '₹', ' '], '', $b->regular_price);

        // TOTAL STOCK
        $stockA = $a->sizes->count() > 0
            ? $a->sizes->sum('size_quantity')
            : (int) $a->quantity;

        $stockB = $b->sizes->count() > 0
            ? $b->sizes->sum('size_quantity')
            : (int) $b->quantity;

// CHECK IF ALL SIZES AVAILABLE
$allSizesAvailableA = true;
$allSizesAvailableB = true;

if ($a->sizes->count() > 0) {
    $allSizesAvailableA = $a->sizes->every(function ($size) {
        return $size->size_quantity > 0;
    });
}

if ($b->sizes->count() > 0) {
    $allSizesAvailableB = $b->sizes->every(function ($size) {
        return $size->size_quantity > 0;
    });
}
// ALL SIZES AVAILABLE CHECK
$allSizesAvailableA = true;
$allSizesAvailableB = true;

// ONLY check variation products
if ($a->sizes->count() > 0) {
    $allSizesAvailableA = $a->sizes->every(function ($size) {
        return $size->size_quantity > 0;
    });
}

if ($b->sizes->count() > 0) {
    $allSizesAvailableB = $b->sizes->every(function ($size) {
        return $size->size_quantity > 0;
    });
}
        // OUT OF STOCK LAST
        if ($a->stock_status == 'outofstock' && $b->stock_status != 'outofstock') {
            return 1;
        }

        if ($b->stock_status == 'outofstock' && $a->stock_status != 'outofstock') {
            return -1;
        }

        // LOWEST PRICE FIRST
        if ($priceA != $priceB) {
            return $priceA <=> $priceB;
        }
        
        
        
        // ALL SIZES AVAILABLE FIRST
if ($allSizesAvailableA && !$allSizesAvailableB) {
    return -1;
}

if ($allSizesAvailableB && !$allSizesAvailableA) {
    return 1;
}

        // HIGHER STOCK FIRST INSIDE SAME PRICE
        return $stockB <=> $stockA;
    });
    $products = $products->values();

$products = new \Illuminate\Pagination\LengthAwarePaginator(
    $products->forPage($this->page, 24),
    $products->count(),
    24,
    $this->page,
    ['path' => request()->url()]
);

                $subcategory = AnotherSubCategory::where('subcategory_id', $categories_name->id)->get();
                $subcategorys = AnotherSubCategory::where('subcategory_id', $categories_name->id)->get();
            } else {
                $categories_main = Subcategory::where('slug', $this->slug)->firstOrFail();
                $categories_name = Category::where('id', $categories_main->category_id)->firstOrFail();
                
                $query = Product::where('subcategory_id', $categories_main->id);

               $products = $query
    ->with('sizes')
    ->get()

    ->sort(function ($a, $b) use ($priceSortExpr) {

        // PRICE
        $priceA = (float) str_replace([',', '₹', ' '], '', $a->regular_price);
        $priceB = (float) str_replace([',', '₹', ' '], '', $b->regular_price);

        // TOTAL STOCK
        $stockA = $a->sizes->count() > 0
            ? $a->sizes->sum('size_quantity')
            : (int) $a->quantity;

        $stockB = $b->sizes->count() > 0
            ? $b->sizes->sum('size_quantity')
            : (int) $b->quantity;

if ($a->sizes->count() > 0) {
    $allSizesAvailableA = $a->sizes->every(function ($size) {
        return $size->size_quantity > 0;
    });
}

if ($b->sizes->count() > 0) {
    $allSizesAvailableB = $b->sizes->every(function ($size) {
        return $size->size_quantity > 0;
    });
}
     
     // ALL SIZES AVAILABLE CHECK
$allSizesAvailableA = true;
$allSizesAvailableB = true;

// ONLY check variation products
if ($a->sizes->count() > 0) {
    $allSizesAvailableA = $a->sizes->every(function ($size) {
        return $size->size_quantity > 0;
    });
}

if ($b->sizes->count() > 0) {
    $allSizesAvailableB = $b->sizes->every(function ($size) {
        return $size->size_quantity > 0;
    });
}
        // OUT OF STOCK LAST
        if ($a->stock_status == 'outofstock' && $b->stock_status != 'outofstock') {
            return 1;
        }

        if ($b->stock_status == 'outofstock' && $a->stock_status != 'outofstock') {
            return -1;
        }
    // LOWEST PRICE FIRST
        if ($priceA != $priceB) {
            return $priceA <=> $priceB;
        }
        
        // ALL SIZES AVAILABLE FIRST
if ($allSizesAvailableA && !$allSizesAvailableB) {
    return -1;
}

if ($allSizesAvailableB && !$allSizesAvailableA) {
    return 1;
}
    

        // HIGHER STOCK FIRST INSIDE SAME PRICE
        return $stockB <=> $stockA;
    });
$products = $products->values();
$products = new \Illuminate\Pagination\LengthAwarePaginator(
    $products->forPage($this->page, 24),
    $products->count(),
    24,
    $this->page,
    ['path' => request()->url()]
);

                $subcategory = Subcategory::where('category_id', $categories_name->id)->get();
                $subcategorys = Subcategory::where('category_id', $categories_name->id)->get();
            }

            return view('livewire.product-component', [
                'products' => $products,
                'categories' => $categories_name,
                'subcategory' => $subcategory,
                'subcategorys' => $subcategorys,
                'categories_name' => $categories_name,
                'slug' => $this->slug,
                'mobslug' => $this->slug,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage());
            return view('livewire.error-page-component');
        }
    }
}
