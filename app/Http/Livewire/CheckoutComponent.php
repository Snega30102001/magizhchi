<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Redirect;
use Livewire\Component;
use App\Models\Cart;
use App\Models\Product;
use App\Models\State;
use App\Models\Address;
use Illuminate\Support\Facades\Log;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;
use Auth;
use Exception;

class CheckoutComponent extends Component
{
    public $coupon_code;
    public $couponError; 
    public $couponSuccess;
    public $order_id;

    // Keep these for compatibility, but default them to blank so they don't override UI
    public $billing_state = ''; // kept for compatibility
    public $billing_city  = '';  // kept for compatibility

    public $shippingCost = 0.0;
    public $discount = 0.0;
    public $weight = 0.0; // total weight in KG

    // Address fields
    public $name;
    public $phoneno;
    public $alt_phoneno;
    public $pincode;
    public $address;
    public $town;
    public $city = '';
    public $state = '';   // << force blank on load so dropdown doesn't auto-pick any state
    public $email;

    public $maxQuantityReached = [];

    /**
     * Make 100% sure no code path pre-fills a state
     */
    public function mount()
    {
        // DO NOT prefill from DB here; state must be chosen by the user.
        $this->state         = '';
        $this->billing_state = '';
        $this->billing_city  = '';
        $this->email = auth()->user()->email ?? '';
        // Keep shipping at 0 until a valid state is chosen
        $this->shippingCost  = 0.0;
    }

    /* ===========================
     * Helpers
     * =========================== */

    /** Strip non-numeric and cast to float */
    private function toFloat($value): float
    {
        if ($value === null) return 0.0;
        if (is_numeric($value)) return (float)$value;
        return (float)preg_replace('/[^0-9.]/', '', (string)$value);
    }

    /**
     * Convert legacy weights to KG.
     * Heuristic: values >= 20 are grams (e.g., 250, 500) → /1000;
     * smaller values (e.g., 0.25, 1, 1.5) are already KG.
     */
    private function toKg($value): float
    {
        $v = $this->toFloat($value);
        if ($v <= 0) return 0.0;
        return $v >= 20 ? $v / 1000.0 : $v;
    }

    private function normalizeState(?string $stateInput): ?string
    {
        if (!$stateInput) return null;
        $s = strtolower(trim(preg_replace('/\s+/', ' ', $stateInput)));
        $s = str_replace(['.', '-', '_'], ' ', $s);
        $s = preg_replace('/\s+/', ' ', $s);

        $aliases = [
            'tn' => 'tamil nadu', 'tamilnadu' => 'tamil nadu',
            'ka' => 'karnataka', 'karnatak' => 'karnataka',
            'kl' => 'kerala',
            'ts' => 'telangana', 'tg' => 'telangana', 'telengana' => 'telangana',
            'ap' => 'andhra pradesh', 'andra pradesh' => 'andhra pradesh',
            'dl' => 'delhi', 'nct of delhi' => 'delhi',
            'mh' => 'maharashtra', 'gj' => 'gujarat',
            'up' => 'uttar pradesh',
            'uk' => 'uttarakhand', 'ua' => 'uttarakhand', 'uttaranchal' => 'uttarakhand',
            'mp' => 'madhya pradesh', 'cg' => 'chhattisgarh', 'ct' => 'chhattisgarh',
            'rj' => 'rajasthan', 'pb' => 'punjab', 'hr' => 'haryana',
            'hp' => 'himachal pradesh',
            'jk' => 'jammu and kashmir', 'j&k' => 'jammu and kashmir',
            'wb' => 'west bengal', 'od' => 'odisha', 'or' => 'odisha', 'orissa' => 'odisha',
            'br' => 'bihar', 'jh' => 'jharkhand', 'as' => 'assam', 'sk' => 'sikkim',
            'ar' => 'arunachal pradesh', 'nl' => 'nagaland', 'mn' => 'manipur',
            'mz' => 'mizoram', 'tr' => 'tripura', 'ml' => 'meghalaya',
            'ga' => 'goa', 'ld' => 'lakshadweep', 'py' => 'puducherry', 'pondicherry' => 'puducherry',
            'an' => 'andaman and nicobar islands',
            'dn' => 'dadra and nagar haveli and daman and diu', 'dd' => 'daman and diu',
            'ch' => 'chandigarh', 'la' => 'ladakh',
        ];

        return $aliases[$s] ?? $s;
    }

    /**
     * Prefer live form values; fallback to active saved address if needed.
     * If you want to forbid fallback for guests/new address, keep billing_* blank (done in mount()).
     */
    private function currentDestination(): array
    {
        $state   = $this->state ?: $this->billing_state;
        $city    = $this->city ?: $this->billing_city;
        $pincode = $this->pincode;

        if ((!$state || !$pincode) && auth()->check()) {
            $active = Address::where('user_id', auth()->id())->where('is_updated', 1)->first();
            $state   = $state   ?: optional($active)->state;
            $city    = $city    ?: optional($active)->city;
            $pincode = $pincode ?: optional($active)->pincode;
        }

        return [$state, $city, $pincode];
    }

    /**
     * Shipping:
     * - Free ≥ ₹3500
     * - Otherwise per-kg using states.less (≤1kg) or states.high (>1kg),
     *   multiplied by ceil(total kg), minimum 1 kg.
     * - If state is blank, return 0 (until user selects).
     */
    private function computeShipping(float $subtotal, float $weightKg, ?string $stateRaw): float
    {
        if ($subtotal >= 3500.0) return 0.0;

        $stateNorm = $this->normalizeState($stateRaw);
        if (!$stateNorm) return 0.0;

        $row = State::whereRaw('LOWER(TRIM(state_name)) = ?', [$stateNorm])->first();
        if (!$row) {
            $row = State::where('state_name', 'LIKE', '%' . $stateRaw . '%')->first();
            if (!$row) return 0.0;
        }

        $kg   = (int) ceil(max(1.0, $weightKg));
        $rate = ($weightKg <= 1.0) ? $this->toFloat($row->less) : $this->toFloat($row->high);

        if ($rate <= 0) {
            $alt = ($weightKg <= 1.0) ? $this->toFloat($row->high) : $this->toFloat($row->less);
            $rate = $alt > 0 ? $alt : 0.0;
        }

        return $kg * $rate;
    }

    public function recomputeShipping(): void
    {
        try {
            $subtotal   = 0.0;
            $totalKg    = 0.0;

            if (auth()->check()) {
                $rows = Product::leftJoin('carts', 'carts.products_id', '=', 'products.id')
                    ->select('products.weight', 'carts.qty', 'carts.price')
                    ->where('carts.user_id', auth()->id())
                    ->get();

                foreach ($rows as $r) {
                    $qty      = (int) $r->qty;
                    $subtotal += $this->toFloat($r->price) * $qty;
                    $totalKg  += $this->toKg($r->weight) * $qty;
                }
            } else {
                foreach (ShoppingCart::instance('cart')->content() as $c) {
                    $qty      = (int) $c->qty;
                    $subtotal += $this->toFloat($c->price) * $qty;
                    $totalKg  += $this->toKg(optional($c->model)->weight) * $qty;
                }
            }

            [$state] = $this->currentDestination();

            $this->weight       = $totalKg; // for UI
            $this->shippingCost = $this->computeShipping($subtotal, $totalKg, $state);
        } catch (\Throwable $e) {
            Log::error('Shipping recompute failed: '.$e->getMessage());
            $this->shippingCost = 0.0;
        }
    }

    /* ===========================
     * Quantity changes
     * =========================== */

    public function increaseQuantity($id)
    {
        try {
            $cart = Cart::find($id);
            $real_product = Product::where('id', $cart->products_id)->first();

            if (empty($real_product->sizes) || count($real_product->sizes) == 0) {
                $maxQty = $real_product->quantity;

                if ($cart->qty >= $maxQty) {
                    $this->maxQuantityReached[$id] = 'Maximum stock reached!';
                } else {
                    $cart->qty++;
                    $cart->save();
                    unset($this->maxQuantityReached[$id]);
                    $this->removeCoupon();
                    $this->recomputeShipping();
                }
            } else {
                $selectedSize = $real_product->sizes->firstWhere('sizes', $cart->size);

                if ($selectedSize) {
                    $availableQuantity = $selectedSize->size_quantity;

                    if ($cart->qty >= $availableQuantity) {
                        $this->maxQuantityReached[$id] = 'Maximum stock reached for this size!';
                    } else {
                        $cart->qty++;
                        $cart->save();
                        unset($this->maxQuantityReached[$id]);
                        $this->removeCoupon();
                        $this->recomputeShipping();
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
                $maxQty = $real_product->quantity;

                if ($product->qty >= $maxQty) {
                    $this->maxQuantityReached[$rowId] = 'Maximum stock reached!';
                } else {
                    $qty = $product->qty + 1;
                    ShoppingCart::instance('cart')->update($rowId, $qty);
                    unset($this->maxQuantityReached[$rowId]);
                    $this->removeCoupon();
                    $this->recomputeShipping();
                }
            } else {
                $selectedSize = $real_product->sizes->firstWhere('sizes', $product->options->size);

                if ($selectedSize) {
                    $availableQuantity = $selectedSize->size_quantity;

                    if ($product->qty >= $availableQuantity) {
                        $this->maxQuantityReached[$rowId] = 'Maximum stock reached for this size!';
                    } else {
                        $qty = $product->qty + 1;
                        ShoppingCart::instance('cart')->update($rowId, $qty);
                        unset($this->maxQuantityReached[$rowId]);
                        $this->removeCoupon();
                        $this->recomputeShipping();
                    }
                } else {
                    $this->maxQuantityReached[$rowId] = 'Please select a valid size!';
                }
            }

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

                    if (isset($this->maxQuantityReached[$id])) {
                        unset($this->maxQuantityReached[$id]);
                    }

                    $this->emitTo('cart-icon-component', 'refreshComponent');
                    $this->removeCoupon();
                    $this->recomputeShipping();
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
            $qty = max(1, $product->qty - 1);
            ShoppingCart::instance('cart')->update($rowId, $qty);

            if (isset($this->maxQuantityReached[$rowId])) {
                unset($this->maxQuantityReached[$rowId]);
            }

            $this->emitTo('cart-icon-component', 'refreshComponent');
            $this->removeCoupon();
            $this->recomputeShipping();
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
                $this->emitTo('cart-icon-component','refreshComponent');
                session()->flash('message','Item has been removed!');
                $this->removeCoupon();
                $this->recomputeShipping();
                return redirect()->back();
            } else {
                return redirect()->back()->with('error', 'Item not found in the cart.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while removing the item from the cart.');
        }
    }    

    public function destroyCart($id)
    {
        try {
            ShoppingCart::instance('cart')->remove($id);
            $this->emitTo('cart-icon-component', 'refreshComponent');
            $this->removeCoupon();
            $this->recomputeShipping();
            session()->flash('success', 'Item has been removed!');
        } catch (\Exception $e) {
            Log::error('Error removing item from ShoppingCart: ' . $e->getMessage());
            session()->flash('error', 'An error occurred while removing the item from the cart.');
        }
    }

    /* ===========================
     * Livewire field hooks
     * =========================== */

    public function updatedState()         { $this->recomputeShipping(); }
    public function updatedBillingState()  { $this->recomputeShipping(); }
   // public function updatedCity()          { $this->recomputeShipping(); }
    //public function updatedBillingCity()   { $this->recomputeShipping(); }
    public function updatedPincode()       { $this->recomputeShipping(); }

    public function selectAddress($id)
    {
        $selectedAddress = Address::where('id', $id)->first();
        if ($selectedAddress) {
            $selectedAddress->is_updated = 1;
            $selectedAddress->save();

            Address::where('user_id', auth()->user()->id)
                ->where('id', '<>', $id)
                ->update(['is_updated' => 0]);

            // sync form (this is OK, because user explicitly selected an address)
            $this->state   = $selectedAddress->state ?? '';
            $this->city    = $selectedAddress->city ?? '';
            $this->pincode = $selectedAddress->pincode ?? null;

            $this->recomputeShipping();
        }
    }

    /* ===========================
     * Render
     * =========================== */

    public function render()
    {
        try{
            if (Auth()->user()) {
                $carts = Product::leftJoin('carts', 'carts.products_id', '=', 'products.id')
                    ->select('products.*', 'carts.id', 'carts.user_id', 'carts.price', 'carts.products_id', 'carts.size', 'carts.qty')
                    ->where('carts.user_id', Auth::user()->id)
                    ->latest()
                    ->get();
    
                $subtotal   = 0.0;
                $totalKg    = 0.0;
    
                foreach ($carts as $cart) {
                    $qty      = (int) $cart->qty;
                    $subtotal += $this->toFloat($cart->price) * $qty;
                    $totalKg  += $this->toKg($cart->weight) * $qty; // ✅ correct
                }
                $total = (float)$subtotal;
                $this->weight = (float)$totalKg;
    
                $randomNumber = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
                $this->order_id = 'MAGIZHCHI' . $randomNumber;
    
                $this->recomputeShipping();
    
                $states = State::orderBy('state_name')->get();
                $old_address = Address::where('user_id','=',auth()->user()->id)->get();
               
                return view('livewire.checkout-component', compact('carts', 'total', 'states','old_address'));
            } else {
                $subtotal = 0.0;
                $totalKg  = 0.0;
    
                foreach (ShoppingCart::instance('cart')->content() as $cart) {
                    $qty      = (int) $cart->qty;
                    $subtotal += $this->toFloat($cart->price) * $qty;
                    $totalKg  += $this->toKg(optional($cart->model)->weight) * $qty; // ✅ correct
                }
                $total = (float)$subtotal;
                $this->weight = (float)$totalKg;
    
                $randomNumber = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
                $this->order_id = 'MAGIZHCHI' . $randomNumber;
    
                $this->recomputeShipping();
    
                $states = State::orderBy('state_name')->get();
                $old_address = [];
               
                return view('livewire.checkout-component', compact('total','states','old_address'));
            }
        } catch (Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage());
            return view('livewire.error-page-component');
        }
    }

    /* ===========================
     * Coupons (unchanged)
     * =========================== */

    public function updatedCouponCode()
    {
        if (!Auth::check()) {
            $this->discount = 0;
        }
    }

    public function applyCoupon()
    {
        if (Auth::check()) {
            $this->updatedCouponCode(); 

            $validCouponCodes = ['welcome100' => 100];
            $enteredCouponCode = strtolower(trim($this->coupon_code));

            if (array_key_exists($enteredCouponCode, $validCouponCodes)) {
                $carts = Product::leftJoin('carts', 'carts.products_id', '=', 'products.id')
                                ->select('products.*', 'carts.id', 'carts.user_id', 'carts.price', 'carts.products_id', 'carts.size', 'carts.qty')
                                ->where('carts.user_id', Auth::id())
                                ->latest()
                                ->get();

                $subtotal = 0.0;
                foreach ($carts as $cart) {
                    $subtotal += $this->toFloat($cart->price) * (int)$cart->qty;
                }

                if ($subtotal > 1000) {
                    $this->discount = $validCouponCodes[$enteredCouponCode];
                    $this->couponError = '';
                    $this->couponSuccess = 'Successfully applied coupon code';
                } else {
                    $this->discount = 0;
                    $this->couponError = 'Coupon is valid on orders above ₹1000 only.';
                    $this->couponSuccess = '';
                }
            } else {
                $this->discount = 0;
                $this->couponError = 'Invalid coupon code.';
                $this->couponSuccess = '';
            }
        } else {
            $this->updatedCouponCode(); 

            $validCouponCodes = ['welcome100' => 100];
            $enteredCouponCode = strtolower(trim($this->coupon_code));

            if (array_key_exists($enteredCouponCode, $validCouponCodes)) {
                $subtotal = 0.0;
                foreach (ShoppingCart::instance('cart')->content() as $cart) {
                    $subtotal += $this->toFloat($cart->price) * (int)$cart->qty;
                }

                if ($subtotal > 1000) {
                    $this->discount = $validCouponCodes[$enteredCouponCode];
                    $this->couponError = '';
                    $this->couponSuccess = 'Successfully applied coupon code';
                } else {
                    $this->discount = 0;
                    $this->couponError = 'Coupon is valid on orders above ₹1000 only.';
                    $this->couponSuccess = '';
                }
            } else {
                $this->discount = 0;
                $this->couponError = 'Invalid coupon code.';
                $this->couponSuccess = '';
            }
        }
    }

    public function removeCoupon()
    {
        $this->coupon_code = '';
        $this->discount = 0;
        $this->couponError = '';
        $this->couponSuccess = '';
    }

    /* ===========================
     * Address save / delete
     * =========================== */

    public function deleteAddress($addressId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                throw new \Exception('User not authenticated');
            }

            $address = Address::findOrFail($addressId);
            $address->delete();

            $existingAddress = Address::where('user_id', $user->id)->first();
            if ($existingAddress) {
                $existingAddress->update(['is_updated' => 1]);
                $this->state   = $existingAddress->state ?? '';
                $this->city    = $existingAddress->city ?? '';
                $this->pincode = $existingAddress->pincode ?? null;
            } else {
                $this->state = '';
                $this->city = '';
                $this->pincode = null;
            }

            $this->addresses = $user->addresses()->get();
            $this->emit('refreshComponent', 'Address deleted successfully!');
            $this->recomputeShipping();
        } catch (\Exception $e) {
            $this->emit('refreshComponent', 'Failed to delete the address: ' . $e->getMessage());
        }
    }

    public function save()
    {
        if(auth()->check()){
            $validatedData = $this->validate([
                'name'        => 'required|string',
                'phoneno'     => 'required|numeric|digits:10',
                'alt_phoneno' => 'nullable|numeric|digits:10',
                'pincode'     => 'required|numeric|digits:6',
                'address'     => 'required|string',
                'town'        => 'required|string',
                'city'        => 'required|string',
                'state'       => 'required|string', // state must be chosen
                'email' => 'required|email',
            ]);
            $validatedData['user_id']    = auth()->user()->id;
            $validatedData['is_updated'] = 1;
            $address = Address::create($validatedData);
            Address::where('user_id', auth()->user()->id)
                ->where('id', '<>', $address->id)
                ->update(['is_updated' => 0]);

            // sync form
            $this->state   = $address->state ?? '';
            $this->city    = $address->city ?? '';
            $this->pincode = $address->pincode ?? null;

            $this->recomputeShipping();
            return redirect()->route('product.checkout')->with('message', 'Address saved successfully!');
        }
    }
}
