<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cart;
use App\Models\MostRecentProduct;
use Illuminate\Support\Facades\Session;
use Auth;
use Exception;
use Illuminate\Support\Facades\Log;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;

class DetailComponent extends Component
{
    public $slug;
    public $quantity = 1;
    public $selectedSize;
    public $errorMessage;
    public $errorSizeMessage;
    
    public function mount($slug){
        $this->slug=$slug;
    }

    // ✅ ONLY ADDITION (price mapping)
    private function getPrice($product)
    
    {
        $prices = array_map('floatval', explode(',', $product->regular_price));
    $sizes = $product->sizes->pluck('sizes')->values()->toArray();

    if (!$this->selectedSize) {
        return $prices[0] ?? 0;
    }

    foreach ($sizes as $index => $size) {
        if ($size == $this->selectedSize) {
            return $prices[$index] ?? ($prices[0] ?? 0);
        }
    }

    return $prices[0] ?? 0;
    }

    public function increaseQuantity()
    {
        $product = Product::where('slug', $this->slug)->first();

        if(empty($product->sizes) || count($product->sizes) == 0){
            if ($this->quantity >= $product->quantity) {
                $this->quantity = $product->quantity;
                $this->errorMessage = 'Maximum stock reached!';
            } else {
                $this->quantity++;
                $this->errorMessage = '';
            }
        } else {
            $selectedSize = $product->sizes->firstWhere('sizes', $this->selectedSize);

            if ($selectedSize) {
                $availableQuantity = $selectedSize->size_quantity;

                if ($this->quantity >= $availableQuantity) {
                    $this->quantity = $availableQuantity;
                    $this->errorMessage = 'Maximum stock reached for this size!';
                } else {
                    $this->quantity++;
                    $this->errorMessage = '';
                }
            } else {
                $this->errorSizeMessage = 'Select a Variant!';
            }
        }
    }

    public function decreaseQuantity(){
        if ($this->quantity > 1) {
            $this->quantity--;
            $this->errorMessage = '';
        }
    }

    public function selectSize($size)
    {
        $this->selectedSize = $size;
        
        if ($this->selectedSize) {
            $this->errorSizeMessage = null;
            $this->errorMessage = null;
        }
    }

    public function addCart($id) {
        try {
            
           $product = Product::where('slug', $this->slug)->first();

if ($product->sizes->count() > 0 && !$this->selectedSize) {
    $this->errorSizeMessage = 'Please select variation';
    return;
}

           
            // ✅ FIXED PRICE (ONLY CHANGE)
            $product_price = $this->getPrice($product);

            $carts = Cart::where('user_id',auth()->user()->id)->where('products_id',$id)->where('size',$this->selectedSize)->first();
            if($carts){ 
                if($carts->qty >= $product->quantity){
                    $cart = Cart::find($carts->id);
                    $cart->qty = $product->quantity;
                    $cart->save();
                }else{
                    $cart = Cart::find($carts->id);
                    $cart->qty += $this->quantity;
                    $cart->save();
                }
            }else{
                $cart = new Cart;
                $cart->user_id = Auth::user()->id;  
                $cart->products_id = $id;
                $cart->price = $product_price;
                $cart->size = $this->selectedSize;
                $cart->qty = $this->quantity;
                $cart->save();
            }
            $this->errorSizeMessage = null;
            $this->emitTo('cart-icon-component', 'refreshComponent');
            return redirect()->route('shop.cart')->with('message', 'Product Info Added in your Cart');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the item to the cart.'); 
        }
    }    


    public function addCarts($id) {
        try {
            
           $product = Product::where('slug', $this->slug)->first();

if ($product->sizes->count() > 0 && !$this->selectedSize) {
    $this->errorSizeMessage = 'Please select variation';
    return;
}

           
            // ✅ FIXED PRICE
            $product_price = $this->getPrice($product);

            $carts = Cart::where('user_id',auth()->user()->id)->where('products_id',$id)->where('size',$this->selectedSize)->first();
            if($carts){ 
                if($carts->qty >= $product->quantity){
                    $cart = Cart::find($carts->id);
                    $cart->qty = $product->quantity;
                    $cart->save();
                }else{
                    $cart = Cart::find($carts->id);
                    $cart->qty += $this->quantity;
                    $cart->save();
                }
            }else{
                $cart = new Cart;
                $cart->user_id = Auth::user()->id;  
                $cart->products_id = $id;
                $cart->price = $product_price;
                $cart->size = $this->selectedSize;
                $cart->qty = $this->quantity;
                $cart->save();
            }
            $this->errorSizeMessage = null;
            $this->emitTo('cart-icon-component', 'refreshComponent');
            return redirect()->route('product.checkout')->with('message', 'Product Info Added in your Cart');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the item to the cart.'); 
        }
    }    

    public function addToCart($product_id){
        try {
               $product = Product::where('slug', $this->slug)->first();
            if ($product->sizes->count() > 0 && !$this->selectedSize) {
    $this->errorSizeMessage = 'Please select variation';
    return;
}
           


            // ✅ FIXED PRICE
            $product_price = $this->getPrice($product);

            ShoppingCart::instance('cart')->add([
                'id' => $product_id,
                'name' => $product->name,
                'qty' => $this->quantity,
                'price' => $product_price,
                'options' => ['size' => $this->selectedSize]
            ])->associate('\App\Models\Product');  
            $this->errorSizeMessage = null;
            $this->emitTo('cart-icon-component', 'refreshComponent');
            return redirect()->route('shop.cart')->with('message', 'Product Info Added in your Cart');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the item to the cart.'); 
        }
    }

    public function buyNow($product_id){
        try {
            
            $product = Product::where('slug', $this->slug)->first();
           if ($product->sizes->count() > 0 && !$this->selectedSize) {
    $this->errorSizeMessage = 'Please select variation';
    return;
}
            

            

            // ✅ FIXED PRICE
            $product_price = $this->getPrice($product);

            ShoppingCart::instance('cart')->add([
                'id' => $product_id,
               'name' => $product->name,
                'qty' => $this->quantity,
                'price' => $product_price,
                'options' => ['size' => $this->selectedSize]
            ])->associate('\App\Models\Product');  
            $this->errorSizeMessage = null;
            $this->emitTo('cart-icon-component', 'refreshComponent');
            return redirect()->route('product.checkout')->with('message', 'Product Info Added in your Cart');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the item to the cart.'); 
        }
    }

    public function addToWishlist($product_id, $product_name, $product_price)
    {
        Cart::instance('wishlist')->add($product_id, $product_name, 1, $product_price)->associate('\App\Models\Product');
        $this->emitTo('whislist-icon-component', 'refreshComponent');
    }

    public function addToWishlist1($product_id, $product_name, $product_price)
    {
        Cart::instance('wishlist')->add($product_id, $product_name, 1, $product_price)->associate('\App\Models\Product');
        $this->emitTo('whislist-icon-component', 'refreshComponent');
    }

    public function removeFromWishlist($product_id)
    {
        try {
            foreach (Cart::instance('wishlist')->content() as $witem) {
                if ($witem->id == $product_id) {
                    Cart::instance('wishlist')->remove($witem->rowId);
                    $this->emitTo('whislist-icon-component', 'refreshComponent');
                    
                    session()->flash('success', 'Item removed from wishlist');
                    return;
                }
            }
            session()->flash('error', 'Item not found in wishlist');
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while removing the item from wishlist: ' . $e->getMessage());
        }
    }

    public function render()
    {
        try{
            $product = Product::leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('products.slug', $this->slug)
            ->select('products.*', 'categories.name as category_name')
            ->first();
            
            if (!$product) {
                return view('livewire.error-page-component');
            }
            
            $recentlyViewedProducts = Session::get('recently_viewed_products', []);
    
            if (!in_array($product->id, $recentlyViewedProducts)) {
                array_unshift($recentlyViewedProducts, $product->id);
                $recentlyViewedProducts = array_slice($recentlyViewedProducts, 0, 4);
                Session::put('recently_viewed_products', $recentlyViewedProducts);
            }
    
            $categories=Category::orderBy('name','ASC')->get();
            $products=Product::where('category_id','=',$product->category_id)->get();
    
            $colorproduct=Product::where('category_id',$product->category_id)->where('sku',$product->sku)->latest()->take(8)->get();
    
            return view('livewire.detail-component',['colorproduct'=>$colorproduct,'product'=>$product,'products'=>$products,'categories'=>$categories]);
        } catch (Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage());
            return view('livewire.error-page-component');
        }
    }
}