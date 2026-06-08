<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;

class CartComponent extends Component
{
    public $item;
    public $maxQuantityReached = [];

    public function increaseQuantity($id)
    {
        try {
            $cart = Cart::find($id);
            $real_product = Product::where('id', $cart->products_id)->first();

            if (empty($real_product->sizes) || count($real_product->sizes) == 0) {
                // General stock quantity
                $maxQty = $real_product->quantity;

                // Check if the current quantity is at max
                if ($cart->qty >= $maxQty) {
                    $this->maxQuantityReached[$id] = 'Maximum stock reached!';
                } else {
                    $cart->qty++;
                    $cart->save();
                    unset($this->maxQuantityReached[$id]); // Clear any previous message
                }
            } else {
                // Check stock for selected size
                $selectedSize = $real_product->sizes->firstWhere('sizes', $cart->size);

                if ($selectedSize) {
                    $availableQuantity = $selectedSize->size_quantity;

                    if ($cart->qty >= $availableQuantity) {
                        $this->maxQuantityReached[$id] = 'Maximum stock reached for this size!';
                    } else {
                        $cart->qty++;
                        $cart->save();
                        unset($this->maxQuantityReached[$id]); // Clear any previous message
                    }
                } else {
                    $this->maxQuantityReached[$id] = 'Please select a valid size!';
                }
            }
        } catch (\Exception $e) {
            Log::error('Error increasing cart quantity: ' . $e->getMessage());
            session()->flash('error', 'An error occurred while updating the cart quantity.');
        }
    }

    public function increaseQuantityCart($rowId)
    {
        try {
            $product = ShoppingCart::instance('cart')->get($rowId);
            $real_product = Product::where('slug', $product->model->slug)->first();

            if (empty($real_product->sizes) || count($real_product->sizes) == 0) {
                // General stock quantity
                $maxQty = $real_product->quantity;

                // Check if the current quantity is at max
                if ($product->qty >= $maxQty) {
                    $this->maxQuantityReached[$rowId] = 'Maximum stock reached!';
                } else {
                    $qty = $product->qty + 1;
                    ShoppingCart::instance('cart')->update($rowId, $qty);
                    unset($this->maxQuantityReached[$rowId]); // Clear any previous message
                }
            } else {
                // Check stock for selected size
                $selectedSize = $real_product->sizes->firstWhere('sizes', $product->options->size);

                if ($selectedSize) {
                    $availableQuantity = $selectedSize->size_quantity;

                    if ($product->qty >= $availableQuantity) {
                        $this->maxQuantityReached[$rowId] = 'Maximum stock reached for this size!';
                    } else {
                        $qty = $product->qty + 1;
                        ShoppingCart::instance('cart')->update($rowId, $qty);
                        unset($this->maxQuantityReached[$rowId]); // Clear any previous message
                    }
                } else {
                    $this->maxQuantityReached[$rowId] = 'Please select a valid size!';
                }
            }

            // Emit event to refresh the cart icon component
            $this->emitTo('cart-icon-component', 'refreshComponent');
        } catch (\Exception $e) {
            Log::error('Error increasing cart quantity in ShoppingCart: ' . $e->getMessage());
            session()->flash('error', 'An error occurred while updating the cart quantity.');
        }
    }

    public function decreaseQuantity($id)
    {
        try {
            $cart = Cart::find($id);
            if ($cart) {
                if ($cart->qty > 1) {
                    $cart->qty -= 1;
                    $cart->save();

                    // Remove the maxQuantityReached intimation if it exists after quantity decrease
                    if (isset($this->maxQuantityReached[$id])) {
                        unset($this->maxQuantityReached[$id]);
                    }

                    $this->emitTo('cart-icon-component', 'refreshComponent');

                    // Remove the coupon as per your existing logic
                    $this->removeCoupon();
                } else {
                    session()->flash('error', 'Minimum quantity reached for this item');
                }
            } else {
                session()->flash('error', 'Cart item not found.');
            }
        } catch (\Exception $e) {
            Log::error('Error decreasing cart quantity: ' . $e->getMessage());
            session()->flash('error', 'An error occurred while updating the cart quantity.');
        }
    }

    public function decreaseQuantityCart($rowId)
    {
        try {
            $product = ShoppingCart::instance('cart')->get($rowId);
            $qty = max(1, $product->qty - 1); // Ensure quantity doesn't go below 1
            ShoppingCart::instance('cart')->update($rowId, $qty);

            // Remove the maxQuantityReached intimation if it exists after quantity decrease
            if (isset($this->maxQuantityReached[$rowId])) {
                unset($this->maxQuantityReached[$rowId]);
            }

            $this->emitTo('cart-icon-component', 'refreshComponent');
        } catch (\Exception $e) {
            Log::error('Error decreasing cart quantity in ShoppingCart: ' . $e->getMessage());
            session()->flash('error', 'An error occurred while updating the cart quantity.');
        }
    }

    public function destroy($id)
    {
        try {
            $cart = Cart::find($id);
            if ($cart) {
                $cart->delete();
                $this->emitTo('cart-icon-component', 'refreshComponent');
                session()->flash('message', 'Item has been removed!');
            } else {
                session()->flash('error', 'Item not found in the cart.');
            }
        } catch (\Exception $e) {
            Log::error('Error removing item from cart: ' . $e->getMessage());
            session()->flash('error', 'An error occurred while removing the item from the cart.');
        }
    }

    public function destroyCart($id)
    {
        try {
            ShoppingCart::instance('cart')->remove($id);
            $this->emitTo('cart-icon-component', 'refreshComponent');
            session()->flash('success', 'Item has been removed!');
        } catch (\Exception $e) {
            Log::error('Error removing item from ShoppingCart: ' . $e->getMessage());
            session()->flash('error', 'An error occurred while removing the item from the cart.');
        }
    }

    public function render()
    {
        try {
            if (Auth::check()) {
                $carts = Product::leftJoin('carts', 'carts.products_id', '=', 'products.id')
                    ->select('products.*', 'carts.id', 'carts.user_id', 'carts.price', 'carts.products_id', 'carts.size', 'carts.qty')
                    ->where('carts.user_id', Auth::user()->id)
                    ->latest()
                    ->get();

                $subtotal = $carts->sum(function ($cart) {
                    return $cart->qty * floatval(str_replace(',', '', $cart->price));
                });
                $total = floatval(str_replace(',', '', $subtotal));

                return view('livewire.cart-component', ['carts' => $carts, 'total' => $total]);
            } else {
                $carts = [];
                $total_mrp = 0;
                $total_discount = 0;
                $total_cart = 0;

                foreach (ShoppingCart::instance('cart')->content() as $cart) {
                    $full_price = floatval(str_replace(',', '', $cart->model->full_price));
                    $regular_price = floatval(str_replace(',', '', $cart->model->regular_price));

                    $total_mrp += $cart->qty * $full_price;
                    $total_discount += $cart->qty * ($full_price - $regular_price);
                    $total_cart += $cart->qty * $regular_price;
                }
                $total = floatval(str_replace(',', '', $total_cart));

                return view('livewire.cart-component', ['carts' => $carts, 'total' => $total]);
            }
        } catch (\Exception $e) {
            Log::error('Error fetching cart data: ' . $e->getMessage());
            return view('livewire.error-page-component');
        }
    }
}
