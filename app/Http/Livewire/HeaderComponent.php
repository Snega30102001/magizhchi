<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use Livewire\WithPagination;
use App\Models\MostRecentProduct;
use App\Models\Wishlist;
use App\Models\Cart;
use Auth;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;

class HeaderComponent extends Component
{
    use WithPagination;
    public $slug;

    public $q;
    public $search_term;
    public $selectedPriceRange=[];
    public $selectedBrand=[];
    public $selectedColor;
    
    public function mount(){
        $this->fill(request()->only('q'));
        $this->search_term='%'.$this->q. '%';
    }

    public function store($product_id,$product_name,$product_price){
        ShoppingCart::instance('cart')->add($product_id,$product_name,1,$product_price)->associate('\App\Models\Product');
        session()->flash('success','Item added in in cart');
        $this->emitTo('cart-icon-component','refreshComponent');
        return redirect()->route('shop.cart');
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
                $recent->user_id = Auth()->user()->id;  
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

    public function render()
    {
        try{
            // ✅ SOLD OUT logic: quantity <= 0 OR (stock_status says out of stock, if column exists)
            $soldOutConditions = [];
            $soldOutConditions[] = "CAST(COALESCE(NULLIF(TRIM(quantity), ''), '0') AS DECIMAL(10,2)) <= 0";

            if (Schema::hasColumn('products', 'stock_status')) {
                $soldOutConditions[] = "LOWER(TRIM(stock_status)) IN ('outofstock','out-of-stock','out of stock','soldout','sold out')";
            }

            $soldOutSql = implode(' OR ', $soldOutConditions);

            // ✅ PRICE for sorting: FIRST variation price only (before first comma)
            // regular_price is VARCHAR like: "190,190,210,210"
            $firstPriceSql = "
                CAST(
                    NULLIF(
                        REPLACE(REPLACE(REPLACE(TRIM(SUBSTRING_INDEX(COALESCE(regular_price,''), ',', 1)), '₹', ''), 'Rs.', ''), ' ', ''),
                        ''
                    ) AS DECIMAL(10,2)
                )
            ";

            $query = Product::where(function ($q) {
                        $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($this->search_term) . '%'])
                          ->orWhereRaw('LOWER(description) LIKE ?', ['%' . strtolower($this->search_term) . '%'])
                          ->orWhereRaw('LOWER(colour) LIKE ?', ['%' . strtolower($this->search_term) . '%']);
                    })
            // ✅ AVAILABLE first, SOLD OUT last
            ->orderByRaw("
                CASE
                    WHEN ($soldOutSql) THEN 1
                    ELSE 0
                END ASC
            ")
            // ✅ Sort by first variation price (ascending)
            ->orderByRaw("COALESCE($firstPriceSql, 999999999) ASC")
            // ✅ Stable pagination
            ->orderBy('id', 'ASC');

            $products = $query->paginate(24);

            $home_decor = Subcategory::where('category_id','=','2')->get();
            $category_baby = Subcategory::where('category_id','=','1')->get();
            $category_mom = Subcategory::where('category_id','=','3')->get();

            return view('livewire.header-component',[
                'products'=>$products,
                'home_decor' => $home_decor,
                'home_decors' => $home_decor,
                'category_baby'=>$category_baby,
                'category_babys'=>$category_baby,
                'category_moms'=>$category_mom,
                'category_mom'=>$category_mom,
            ]);
        } catch (Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage());
            return view('livewire.error-page-component');
        }
    }
}
