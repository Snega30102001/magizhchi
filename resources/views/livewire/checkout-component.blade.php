<div>
    
 @push('styles')
        <style>
            .is-invalid {
            border: 2px solid red !important;
            }

            .is-valid {
            border: 2px solid green !important;
            }
        </style>
@endpush
    <?php
    use App\Models\Cart;
    use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;
    $cartsCount = Auth::check() ? Cart::where('user_id', auth()->user()->id)->sum('qty') : 0;
    ?>

    <?php
        // ---------- META/PIXEL HELPERS (SKU-FIRST NORMALIZATION + NAMES) ----------
        // Build a robust list of items for Meta Pixel events that works for both
        // guest cart (ShoppingCart) and logged-in DB cart ($carts).
        $scItems = collect(ShoppingCart::instance('cart')->content() ?? []);
        $dbItems = collect(isset($carts) ? $carts : []);

        // ShoppingCart item -> try to pull a SKU first
        $pickSkuFromSc = function ($it) {
            $m = $it->model ?? null;
            $candidates = [
                $m->sku ?? null, $m->SKU ?? null, $m->product_sku ?? null, $m->productSKU ?? null,
                $m->sku_code ?? null, $m->product_code ?? null, $m->code ?? null, $m->variant_sku ?? null,
                $it->options->sku ?? null, $it->options->SKU ?? null, $it->id ?? null, $m->slug ?? null, $m->id ?? null,
            ];
            foreach ($candidates as $c) { if (!empty($c)) return (string)$c; }
            return 'unknown';
        };

        // DB cart item -> try to pull a SKU first
        $pickSkuFromDb = function ($it) {
            $candidates = [
                $it->sku ?? null, $it->SKU ?? null, $it->product_sku ?? null, $it->productSKU ?? null,
                $it->sku_code ?? null, $it->product_code ?? null, $it->code ?? null, $it->variant_sku ?? null,
                $it->slug ?? null, $it->id ?? null,
            ];
            foreach ($candidates as $c) { if (!empty($c)) return (string)$c; }
            return 'unknown';
        };

        $getNameSc = function ($it) {
            $m = $it->model ?? null;
            $candidates = [
                $it->name ?? null,                      // cart line name (if set)
                $m->name ?? null,                       // product model name
                $it->options->name ?? null,             // option-provided name
                $m->title ?? null, $m->product_name ?? null,
            ];
            foreach ($candidates as $c) { if (!empty($c)) return (string)$c; }
            return 'Unknown Item';
        };

        $getNameDb = function ($it) {
            $candidates = [
                $it->name ?? null, $it->title ?? null, $it->product_name ?? null, $it->slug ?? null
            ];
            foreach ($candidates as $c) { if (!empty($c)) return (string)$c; }
            return 'Unknown Item';
        };

        $pixelContents = [];
        $nameList = [];

        if (Auth::check()) {
            foreach ($dbItems as $it) {
                $sku   = $pickSkuFromDb($it);
                $qty   = (int)($it->qty ?? 1);
                $price = floatval(str_replace(',', '', $it->price ?? 0));
                $name  = $getNameDb($it);
                $nameList[] = $name;
                $pixelContents[] = ['id' => $sku, 'quantity' => $qty, 'item_price' => $price, 'title' => $name];
            }
        } else {
            foreach ($scItems as $it) {
                $sku   = $pickSkuFromSc($it);
                $qty   = (int)($it->qty ?? 1);
                $price = floatval(str_replace(',', '', ($it->price ?? ($it->model->price ?? 0))));
                $name  = $getNameSc($it);
                $nameList[] = $name;
                $pixelContents[] = ['id' => $sku, 'quantity' => $qty, 'item_price' => $price, 'title' => $name];
            }
        }

        $pixelContentIds = array_values(array_filter(array_map(fn($c) => $c['id'] ?? null, $pixelContents)));

        // Build a concise content_name (first 5 names joined)
        $nameList = array_values(array_filter($nameList, fn($n) => !empty($n)));
        $pixelContentName = implode(', ', array_slice($nameList, 0, 5));
        if (count($nameList) > 5) {
            $pixelContentName .= ' +' . (count($nameList) - 5) . ' more';
        }

        // These are already present in your page; we just compute a safe numeric
        $pixelSubtotal  = floatval(str_replace(',', '', $total ?? 0));
        $pixelShipping  = floatval(str_replace(',', '', $shippingCost ?? 0));
        $pixelDiscount  = floatval(str_replace(',', '', $discount ?? 0));
        $pixelValue     = max(0, $pixelSubtotal + $pixelShipping - $pixelDiscount); // final payable estimate

        // Pre-encode for JS
        $PIXEL_CONTENTS_JSON     = json_encode($pixelContents, JSON_UNESCAPED_UNICODE);
        $PIXEL_CONTENT_IDS_JSON  = json_encode($pixelContentIds, JSON_UNESCAPED_UNICODE);
        $PIXEL_VALUE             = $pixelValue;
        $PIXEL_CONTENT_NAME_SAFE = json_encode($pixelContentName, JSON_UNESCAPED_UNICODE);
    ?>

    @if(!Auth::check() && ShoppingCart::instance('cart')->count() == 0)
    <div class="py-5">
        <div class="d-flex justify-content-center align-items-center">
            <img src="{{ asset('images/magizhchi-shopping.png') }}" alt="Your cart is empty" class="img-fluid">
        </div>
        <h4 class="text-center fw-bold">Your cart is empty.</h4>
        <p class="text-center">There is nothing in your cart. Let’s add some items.</p>
        <p class="text-center">
            <a href="{{url('/')}}" class="btn btn-sm btn-success text-uppercase"><strong>Continue Shopping</strong></a>
        </p>
    </div>
    @elseif(!Auth::check() && ShoppingCart::instance('cart')->count() > 0)
    <div class="container mb-5 mt-5">
        <div class="row">
            <div class="col-lg-8 ">

                <div class="row w-100 p-0 border m-0 p-3">
                    <h5 class="c2 heading fw-bold">SHIPPING DETAILS</h5>

                    <div class="col-12">
                        <div id="new-address" class="pt-3">
                            <form method="get" action="{{ route('phonepe') }}" class="row g-3" target="_blank"
                                onsubmit="return validateForm()">
                                @csrf
                                <div class="col-12">
                                    <label for="validationCustom03" class="form-label">Email Id <span style="color: red;">*</span></label>
                                    <div class="input-group has-validation">
                                        <input wire:model="email" name="email" type="email" class="form-control"
                                            id="validationCustom03" required>
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                        <div class="invalid-feedback">
                                            Please enter your Email.
                                        </div>
                                    </div>
                                </div>

                                <!-- Full Name Input -->
                                <div class="col-md-4">
                                    <label for="validationCustom01" class="form-label">Full Name <span style="color: red;">*</span></label>
                                    <input wire:model="name" name="name" type="text" class="form-control"
                                        id="validationCustom01" required>
                                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your full name.
                                    </div>
                                </div>

                                <!-- Phone Number Input -->
                                <div class="col-md-4">
                                    <label for="validationCustom02" class="form-label">Phone Number <span style="color: red;">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text" id="inputGroupPrepend">+91</span>
                                        <input wire:model="phoneno" name="phoneno" type="tel" class="form-control
                                            @error('phoneno') is-invalid 
                                                @elseif(strlen($phoneno)==10) is-valid 
                                            @enderror"
                                            pattern="^\d{10}$" maxlength="10" title="Phone number must be exactly 10 digits long." required>
                                        @error('phoneno') <span class="text-danger">{{ $message }}</span> @enderror
                                        <div class="invalid-feedback">
                                            Please enter your phone number.
                                        </div>
                                    </div>
                                </div>

                                <!-- Alternate Phone Number Input -->
                                <div class="col-md-4">
                                    <label for="validationCustom03" class="form-label">Alternate No (Optional)</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text" id="inputGroupPrepend">+91</span>
                                        <input wire:model="alt_phoneno" name="alt_phoneno" type="tel"
                                            class="form-control" pattern="^\d{10}$" title="Phone number must be exactly 10 digits long." >
                                        @error('alt_phoneno') <span class="text-danger">{{ $message }}</span> @enderror
                                        <div class="invalid-feedback">
                                            Please enter your phone number.
                                        </div>
                                    </div>
                                </div>

                                <!-- Address Input -->
                                <div class="col-md-12">
                                    <label for="validationCustom05" class="form-label">Address <span style="color: red;">*</span></label>
                                    <textarea wire:model="address" name="address" class="form-control"
                                        id="validationCustom05" required></textarea>
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your Address.
                                    </div>
                                </div>

                                <!-- Town Input -->
                                <div class="col-md-6">
                                    <label for="validationCustom06" class="form-label">Locality/Town <span style="color: red;">*</span></label>
                                    <input wire:model="town" type="text" name="town" class="form-control"
                                        id="validationCustom06" required>
                                    @error('town') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your Locality/Town.
                                    </div>
                                </div>

                                <!-- City Input -->
                                <div class="col-md-6">
                                    <label for="validationCustom07" class="form-label">City <span style="color: red;">*</span></label>
                                    <input wire:model="city" name="city" type="text" class="form-control"
                                        id="validationCustom07" required>
                                    @error('city') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your city.
                                    </div>
                                </div>

                                <!-- State Input -->
                                <div class="col-md-6">
                                    <label for="validationCustom08" class="form-label">State <span style="color: red;">*</span></label>
                                    <select name="state" wire:model.lazy="state" class="text_color bg-white form-control"
                                        required>
                                        <option value="" selected disabled>Choose...</option>
                                        @if($states)
                                        @foreach($states as $singleState)
                                        <option value="{{ $singleState->state_name }}">{{ $singleState->state_name }}
                                        </option>
                                        @endforeach
                                        @else
                                        <option value="" disabled>Loading...</option>
                                        @endif
                                    </select>
                                    @error('state') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your state.
                                    </div>
                                </div>

                                <!-- Pin Code Input -->
                                <div class="col-md-6">
                                    <label for="validationCustom04" class="form-label">Pin Code <span style="color: red;">*</span></label>
                                    <input wire:model="pincode" name="pincode" type="text" class="form-control"
                                        pattern="\d{6}" title="Pincode must be exactly 6 digits long." required>
                                    @error('pincode') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please provide a valid pin code.
                                    </div>
                                </div>


                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-12">
                <div class="ms-lg-4 mt-4 mt-lg-0 px-2">

                    <div class="col-md-12">
                        <label for="validationCustom05" class="form-label fw-bold c2"><i
                                class="fa-solid fa-money-bill"></i> Offers & Benefits</label>
                        <div class="d-flex">
                            <input type="text" class="form-control" placeholder="Enter Coupon Code" name="coupon_code"
                                wire:model.prevent="coupon_code" @if($discount) readonly @endif />

                            @if($discount)
                            <span class="btn btn-sm b-btn2 border radius" wire:click="removeCoupon">Remove</span>
                            @else
                            <span class="btn btn-sm b-btn2 border radius" wire:click="applyCoupon">Apply</span>
                            @endif
                        </div>
                        @if($couponSuccess)
                        <span class="text-success">{{ $couponSuccess }}</span>
                        @endif

                        @if($couponError)
                        <span class="text-danger">{{ $couponError }}</span>
                        @endif
                    </div>
                    <hr />
                    <p class="mb-1 fw-bold" style="font-size:14px; line-height:1.35; white-space:normal; word-break:break-word;">
                         Flat ₹100 off on orders above ₹1000.<br>
                         Type code <span class="text-uppercase">WELCOME100</span> and click Apply
                    </p>
                    <hr />

                    <h6 class="my-4 y-color"><span style="text-decoration: underline;">Item You Order</span></h6>

                    @foreach(ShoppingCart::instance('cart')->content() as $item)
                    <div class="row">
                        <div class="col-10">
                            <p class="name mb-1" style="text-align:start;">{{$item->model->name}}</p>
                        </div>
                        <div class="col-2"><a href="#" wire:click.prevent="destroyCart('{{$item->rowId}}')"
                                style="color: #cecece;"><i class="fas fa-trash-alt"></i></a></div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="me-3 position-relative">
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill badge-secondary">
                                {{$item->qty}}
                            </span>
                            @if (!empty($item->model->image))
                            @php
                            $images = json_decode($item->model->image);
                            $firstImage = array_slice($images, 0, 1);
                            @endphp
                            <a href="{{route('product.detail',['slug'=>$item->model->slug])}}">
                                <img src="{{ asset('category/product/' . $firstImage[0]) }}" alt="" width="100"
                                    class="img-sm rounded border"></a>
                            @endif
                        </div>
                        <div class="">
                            <div class="d-flex justify-content-end wish-qty-bx pt-2" style="width: 143px;">
                                <button class="btn wish-qty-btn cart-qty border"
                                    onclick="this.parentNode.querySelector('.cqty').stepDown(1)"
                                    wire:click.prevent="decreaseQuantityCart('{{$item->rowId}}')">
                                    <i class="fas fa-minus"></i>
                                </button>

                                <div class="form-outline border">
                                    <input id="form1" min="1" name="quantity" value="{{$item->qty}}" type="text"
                                        class="form-control text-center cqty" readonly />
                                </div>

                                <button class="btn wish-qty-btn border cart-qty "
                                    onclick="this.parentNode.querySelector('.cqty').stepUp(1)"
                                    wire:click.prevent="increaseQuantityCart('{{$item->rowId}}')">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            @if (isset($maxQuantityReached[$item->rowId]))
                            <div class="">
                                <span class="text-danger text-center my-2">{{ $maxQuantityReached[$item->rowId]
                                    }}</span>
                            </div>
                            @endif
                            @if($item->options->size != '')
                            <p class="mb-1"> Size : {{$item->options->size}}</p>
                            @endif
                            <p class="mb-1">Total : Rs. {{$item->subtotal() }}</p>
                        </div>
                    </div>
                    <hr>
                    @endforeach

                    <h6 class="mb-3 c2 heading fw-bold">Price Details ( {{ShoppingCart::instance('cart')->count()}}
                        items)</h6>
                    <div class="d-flex justify-content-between">
                        <p class="mb-2">Total price:</p>
                        <p class="mb-2">₹ {{$total}}</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <p class="mb-2">Shipping cost:</p>
                        <p class="mb-2 text-success">₹ {{ number_format($shippingCost, 2) }}</p>
                    </div>
                    @if($discount > 0)
                    <div class="d-flex justify-content-between">
                        <p class="mb-2">Coupon Discount:</p>
                        <p class="mb-2">₹ {{ number_format($discount) }}</p>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between">
                        <p class="mb-2">Total Weight:</p>
                        <p class="mb-2 text-success">{{ $weight }} KG</p>
                    </div>
                    <hr />
                    <div class="d-flex justify-content-between">

                        <p class="mb-2">Total price:</p>
                        <p class="mb-2 fw-bold">₹{{ number_format(floatval(str_replace(',', '', $total)) +
                            floatval(str_replace(',', '', $shippingCost)) - floatval(str_replace(',', '', $discount)),
                            2) }}</p>
                    </div>


                    <hr />
                    <h6 class="c2 heading fw-bold">Note :</h6>
                    <p><span class="fw-bold text-success">*</span> Expected shipping within 24- 48 hrs of order
                        confirmation.</p>
                    <p><span class="fw-bold text-success">*</span> Delivery time subject to location distance from
                        coimbatore.</p>
                    <p><span class="fw-bold text-success">*</span> Free shipping on orders above ₹3500</p>


                    <input type="hidden" name="order_id" value="{{ $order_id }}" />
                   <input type="hidden" name="shipping_cost"
                            value="{{ number_format(floatval(str_replace(',', '', $shippingCost)), 2, '.', '') }}" />
                   <input type="hidden" name="amount"
                            value="{{ number_format(
                            floatval(str_replace(',', '', $total)) + 
                            floatval(str_replace(',', '', $shippingCost)) - 
                            floatval(str_replace(',', '', $discount)),
                            2, '.', ''
                            ) }}" />
                    <div class="col-12">
                        <button type="submit" id="paymentButton" class="btn b-btn2 border radius"
                            style="border-radius: 5px;width:100%">Place Order</button>
                    </div>
                    </form>

                    <div class="col-12 pt-3">
                        <a href="{{url('/')}}" class="w-100 btn btn-sm cart-home btn-lg btn-block">
                            CONTINUE SHOPPING
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @elseif($cartsCount == 0)
    <div class="py-5">
        <div class="d-flex justify-content-center align-items-center">
            <img src="{{ asset('images/magizhchi-shopping.png') }}" alt="Your cart is empty" class="img-fluid">
        </div>
        <h4 class="text-center fw-bold">Your cart is empty.</h4>
        <p class="text-center">There is nothing in your cart. Let’s add some items.</p>
        <p class="text-center">
            <a href="{{url('/')}}" class="btn btn-sm btn-success text-uppercase"><strong>Continue Shopping</strong></a>
        </p>
    </div>
    @else
    <div class="container mb-5 mt-5">
        <div class="row">
            <div class="col-lg-8 ">

                <div class="row w-100 p-0 border m-0 p-3">
                    <h5 class="c2 heading fw-bold">SHIPPING DETAILS</h5>

                    <div class="px-lg-0 my-2 height-full">
                        <div class="row">
                            @foreach($old_address as $address)
                            <div class="col-12 p-2">
                                <div class="adress-card border p-3"
                                    style="border-radius: 1% !important;background-color: unset">
                                    <div class="col-12 d-flex mt-1">
                                        <div>
                                            @if($address->is_updated == '1')
                                            <input type="radio" name="selected_address"
                                                wire:click="selectAddress({{ $address->id }})" checked>
                                            @else
                                            <input type="radio" name="selected_address"
                                                wire:click="selectAddress({{ $address->id }})">
                                            @endif
                                        </div>
                                        <div class="px-2">
                                            <p class="mb-3">
                                                {{$address->address}},
                                                {{$address->town}},
                                                {{$address->city}},
                                                {{$address->state}} - {{$address->pincode}}.
                                            </p>
                                            <p class="mb-0">
                                                <span>Contact Number:</span> <span>{{$address->phoneno}}</span>
                                            </p>
                                        </div>
                                    </div>
                                    @if($address->is_updated == '1')
                                    <div class="row align-items-center mt-3">
                                        <div class="col-6">
                                            <p class="fw-medium m-0">
                                                <a href="{{ route('address.edit', ['id' => $address->id]) }}"
                                                    class="text-dark"><i class="fa-solid fa-pen-to-square c1"></i>
                                                    Edit</a>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex justify-content-end">
                                            <button wire:click="deleteAddress({{ $address->id }})"
                                                class="btn text-danger">
                                                <i class="fa-regular fa-trash-can c1"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <h6 class="fw-bold mt-2">
                            <a href="{{route('add_new_address')}}" class="text-dark border-2"></a>
                        </h6>
                    </div>

                    @if(Auth::check())
                    <div class="col-12">
                        <div id="">
                            <h6 class="fw-bold mt-2" id="addNewAddress" style="cursor: pointer;">+ Add New Address</h6>
                        </div>
                        <div id="new-address" class="pt-3">
                            <form wire:submit.prevent="save" class="row g-3">
                                @csrf
                                <!-- Full Name Input -->
                                <div class="col-md-4">
                                    <label for="validationCustom01" class="form-label">Full Name</label>
                                    <input wire:model="name" type="text" class="form-control" id="validationCustom01"
                                        required>
                                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your full name.
                                    </div>
                                </div>

                                <!-- Phone Number Input -->
                                <div class="col-md-4">
                                    <label for="validationCustom02" class="form-label">Phone Number</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text" id="inputGroupPrepend">+91</span>
                                        <input wire:model="phoneno" type="tel" class="form-control"
                                            id="validationCustom02" aria-describedby="inputGroupPrepend" required>
                                        @error('phoneno') <span class="text-danger">{{ $message }}</span> @enderror
                                        <div class="invalid-feedback">
                                            Please enter your phone number.
                                        </div>
                                    </div>
                                </div>

                                <!-- Alternate Phone Number Input -->
                                <div class="col-md-4">
                                    <label for="validationCustom03" class="form-label">Alternate No (Optional)</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text" id="inputGroupPrepend">+91</span>
                                        <input wire:model="alt_phoneno" type="tel" class="form-control"
                                            id="validationCustom03" aria-describedby="inputGroupPrepend">
                                        @error('alt_phoneno') <span class="text-danger">{{ $message }}</span> @enderror
                                        <div class="invalid-feedback">
                                            Please enter your phone number.
                                        </div>
                                    </div>
                                </div>

                                <!-- Address Input -->
                                <div class="col-md-12">
                                    <label for="validationCustom05" class="form-label">Address</label>
                                    <textarea wire:model="address" class="form-control" id="validationCustom05"
                                        required></textarea>
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your Address.
                                    </div>
                                </div>

                                <!-- Town Input -->
                                <div class="col-md-6">
                                    <label for="validationCustom06" class="form-label">Locality/Town</label>
                                    <input wire:model="town" type="text" class="form-control" id="validationCustom06"
                                        required>
                                    @error('town') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your Locality/Town.
                                    </div>
                                </div>

                                <!-- City Input -->
                                <div class="col-md-6">
                                    <label for="validationCustom07" class="form-label">City</label>
                                    <input wire:model="city" type="text" class="form-control" id="validationCustom07"
                                        required>
                                    @error('city') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your city.
                                    </div>
                                </div>

                                <!-- State Input -->
                                <div class="col-md-6">
                                    <label for="validationCustom08" class="form-label">State</label>
                                    <select name="state" wire:model.lazy="state" class="text_color bg-white form-control"
                                        required>
                                        <option value="" selected disabled>Choose...</option>
                                        @if($states)
                                        @foreach($states as $singleState)
                                        <option value="{{ $singleState->state_name }}">{{ $singleState->state_name }}
                                        </option>
                                        @endforeach
                                        @else
                                        <option value="" disabled>Loading...</option>
                                        @endif
                                    </select>
                                    @error('state') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please enter your state.
                                    </div>
                                </div>

                                <!-- Pin Code Input -->
                                <div class="col-md-6">
                                    <label for="validationCustom04" class="form-label">Pin Code</label>
                                    <input wire:model="pincode" type="number" class="form-control"
                                        id="validationCustom04" required>
                                    @error('pincode') <span class="text-danger">{{ $message }}</span> @enderror
                                    <div class="invalid-feedback">
                                        Please provide a valid pin code.
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12 text-center mt-4">
                                    <button class="btn btn-success col-6 col-lg-3" type="submit">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @else
                    <div class="col-12">
                        <div id="">
                            <h6 class="fw-bold mt-2" id="addNewAddress" style="cursor: pointer;"><a class="text-black"
                                    data-bs-toggle="modal" data-bs-target="#staticBackdrop">+ Add New Address</a></h6>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-4 col-12">
                <div class="ms-lg-4 mt-4 mt-lg-0 px-2">

                    <div class="col-md-12">
                        <label for="validationCustom05" class="form-label fw-bold c2"><i
                                class="fa-solid fa-money-bill"></i> Offers & Benefits</label>
                        <div class="d-flex">
                            <input type="text" class="form-control" placeholder="Enter Coupon Code" name="coupon_code"
                                wire:model.prevent="coupon_code" @if($discount) readonly @endif />

                            @if($discount)
                            <span class="btn btn-sm b-btn2 border radius" wire:click="removeCoupon">Remove</span>
                            @else
                            <span class="btn btn-sm b-btn2 border radius" wire:click="applyCoupon">Apply</span>
                            @endif
                        </div>
                        @if($couponSuccess)
                        <span class="text-success">{{ $couponSuccess }}</span>
                        @endif

                        @if($couponError)
                        <span class="text-danger">{{ $couponError }}</span>
                        @endif
                    </div>
                    <hr />
                    <p class="mb-1 fw-bold" style="font-size:14px; line-height:1.35; white-space:normal; word-break:break-word;">
                        Flat ₹100 off on orders above ₹1000.<br>
                        Type code <span class="text-uppercase">WELCOME100</span> and click Apply
                    </p>
                    <hr />

                    <h6 class="my-4 y-color"><span style="text-decoration: underline;">Item You Order</span></h6>

                    @foreach($carts as $item)
                    <div class="row">
                        <div class="col-10">
                            <p class="name mb-1" style="text-align:start;">{{$item->name}}</p>
                        </div>
                        <div class="col-2"><a href="#" wire:click.prevent="destroy('{{$item->id}}')"
                                style="color: #cecece;"><i class="fas fa-trash-alt"></i></a></div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="me-3 position-relative">
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill badge-secondary">
                                {{$item->qty}}
                            </span>
                            @if (!empty($item->image))
                            @php
                            $images = json_decode($item->image);
                            $firstImage = array_slice($images, 0, 1);
                            @endphp
                            <a href="{{route('product.detail',['slug'=>$item->slug])}}">
                                <img src="{{ asset('category/product/' . $firstImage[0]) }}" alt="" width="100"
                                    class="img-sm rounded border"></a>
                            @endif
                        </div>
                        <div class="">
                            <div class="d-flex justify-content-end wish-qty-bx pt-2" style="width: 143px;">
                                <button class="btn wish-qty-btn cart-qty border"
                                    onclick="this.parentNode.querySelector('.cqty').stepDown(1)"
                                    wire:click.prevent="decreaseQuantity('{{$item->id}}')">
                                    <i class="fas fa-minus"></i>
                                </button>

                                <div class="form-outline border">
                                    <input id="form1" min="1" name="quantity" value="{{$item->qty}}" type="text"
                                        class="form-control text-center cqty" readonly />
                                </div>

                                <button class="btn wish-qty-btn border cart-qty "
                                    onclick="this.parentNode.querySelector('.cqty').stepUp(1)"
                                    wire:click.prevent="increaseQuantity('{{$item->id}}')">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            @if (isset($maxQuantityReached[$item->id]))
                            <div class="">
                                <span class="text-danger text-center my-2">{{ $maxQuantityReached[$item->id] }}</span>
                            </div>
                            @endif
                            @if($item->size != '')
                            <p class="mb-1"> Size : {{$item->size}}</p>
                            @endif
                            <p class="mb-1">Total : ₹{{ $item->qty * floatval(str_replace(',', '', $item->price)) }}</p>
                        </div>
                    </div>
                    <hr>
                    @endforeach

                    <h6 class="mb-3 c2 heading fw-bold">Price Details ( {{$cartsCount}} items)</h6>
                    <div class="d-flex justify-content-between">
                        <p class="mb-2">Total price:</p>
                        <p class="mb-2">₹ {{$total}}</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <p class="mb-2">Shipping cost:</p>
                        <p class="mb-2 text-success">₹ {{ number_format($shippingCost, 2) }}</p>
                    </div>
                    @if($discount > 0)
                    <div class="d-flex justify-content-between">
                        <p class="mb-2">Coupon Discount:</p>
                        <p class="mb-2">₹ {{ number_format($discount) }}</p>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between">
                        <p class="mb-2">Total Weight:</p>
                        <p class="mb-2 text-success">{{ $weight }} KG</p>
                    </div>
                    <hr />
                    <div class="d-flex justify-content-between">

                        <p class="mb-2">Total price:</p>
                        <p class="mb-2 fw-bold">₹{{ number_format(floatval(str_replace(',', '', $total)) +
                            floatval(str_replace(',', '', $shippingCost)) - floatval(str_replace(',', '', $discount)),
                            2) }}</p>
                    </div>


                    <hr />
                    <h6 class="c2 heading fw-bold">Note :</h6>
                    <p><span class="fw-bold text-success">*</span> Expected shipping within 24- 48 hrs of order
                        confirmation.</p>
                    <p><span class="fw-bold text-success">*</span> Delivery time subject to location distance from
                        coimbatore.</p>
                    <p><span class="fw-bold text-success">*</span> Free shipping on orders above ₹3500</p>

                    <form id="paymentForm" method="get" action="{{ route('phonepe') }}"
                        class="row g-3 needs-validation buy-form" novalidate target="_blank"
                        onsubmit="return validateForm()">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order_id }}" />
                        <input type="hidden" name="shipping_cost"
                          value="{{ number_format(floatval(str_replace(',', '', $shippingCost)), 2, '.', '') }}"/>
                        <input type="hidden" name="amount"
                            value="{{ number_format(
                                floatval(str_replace(',', '', $total)) + 
                                floatval(str_replace(',', '', $shippingCost)) - 
                                floatval(str_replace(',', '', $discount)),
                                2, '.', ''
                                ) }}"/>
                        <div class="col-12">
                            <button type="submit" id="paymentButton" class="btn b-btn2 border radius"
                                style="border-radius: 5px;width:100%">Place Order</button>
                        </div>
                    </form>

                    <div class="col-12 pt-3">
                        <a href="{{url('/')}}" class="w-100 btn btn-sm cart-home btn-lg btn-block">
                            CONTINUE SHOPPING
                        </a>
                    </div>

                    <!-- (kept your commented block as-is) -->
                </div>
            </div>

        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    function validateForm() {
        var total = {{ floatval(str_replace(',', '', $total ?? 0)) }};
        var shippingCost = {{ floatval(str_replace(',', '', $shippingCost ?? 0)) }};

        if (total === 0) {
            showToasterMessage();
            return false; // Prevent form submission
        }

        return true; // Allow form submission
    }

    function showToasterMessage() {
        toastr.error('Order cannot be placed with no items in your cart');
    }
</script>
<script>
    $(document).ready(function () {
        $('#new-address').show();
        $('#addNewAddress').click(function (e) {
            e.preventDefault();
            $('#new-address').toggle();
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        // Show the checkbox initially
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');

                // Keep the form visible after submission
                $('#new-address').show();
            }, false);
        });
    });
</script>

{{-- ========== META PIXEL: Checkout Events (with content_name) ========== --}}
<script>
(function(){
    // Only run if Meta Pixel is available
    if (typeof window.fbq !== 'function') return;

    // Data prepared in PHP (robust SKU-first extraction + names)
    var contents     = {!! $PIXEL_CONTENTS_JSON !!} || [];
    var content_ids  = {!! $PIXEL_CONTENT_IDS_JSON !!} || [];
    var value        = {{ $PIXEL_VALUE }};
    var currency     = 'INR';
    var content_name = {!! $PIXEL_CONTENT_NAME_SAFE !!}; // e.g., "Item A, Item B, Item C +2 more"

    // 1) Fire on page load: InitiateCheckout (primary event for this page)
    fbq('track', 'InitiateCheckout', {
        value: value,
        currency: currency,
        contents: contents,
        content_ids: content_ids,
        content_type: 'product',
        content_name: content_name
    });

    // (Optional) Also log a lightweight ViewContent for the checkout page itself
    fbq('track', 'ViewContent', {
        content_name: 'Checkout: ' + content_name,
        value: value,
        currency: currency,
        contents: contents,
        content_ids: content_ids,
        content_type: 'product'
    });

    // 2) Fire AddPaymentInfo when user clicks "Place Order"
    // Works for both guest & logged-in variants (they share #paymentButton id)
   function bindAddPaymentInfoOnSubmit() {
    // This checkout has 2 different payment forms:
    // 1) Guest checkout form (no id)
    // 2) Logged-in checkout form (#paymentForm)
    var forms = [];
    var f1 = document.getElementById('paymentForm');
    if (f1) forms.push(f1);

    // Guest form = first <form> that posts to phonepe route
    document.querySelectorAll('form[action*="phonepe"]').forEach(function (f) {
        forms.push(f);
    });

    forms.forEach(function (form) {
        if (!form || form._fbqSubmitBound) return;
        form._fbqSubmitBound = true;

        form.addEventListener('submit', function (event) {
            // If your validateForm() returns false or bootstrap prevents submit, stop
            if (event.defaultPrevented) return;

            // Browser validity check (safe)
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

            // Fire only once per page load
            if (window.__magizhchi_add_payment_tracked) return;
            window.__magizhchi_add_payment_tracked = true;

            fbq('track', 'AddPaymentInfo', {
                value: value,
                currency: currency,
                contents: contents,
                content_ids: content_ids,
                content_type: 'product',
                content_name: content_name
            });
        });
    });
}

// Initial bind
bindAddPaymentInfoOnSubmit();

// Re-bind if Livewire re-renders
document.addEventListener('livewire:load', function () {
    bindAddPaymentInfoOnSubmit();
});
document.addEventListener('DOMContentLoaded', function () {
    bindAddPaymentInfoOnSubmit();
});
})();
</script>
@endpush
