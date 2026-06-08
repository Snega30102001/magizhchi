<div>
    <?php
    use App\Models\Cart;
    use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;

    $cartsCount = Auth::check() ? Cart::where('user_id', auth()->user()->id)->sum('qty') : 0;
    ?>

    @if (!Auth::check() && ShoppingCart::instance('cart')->count() == 0)
        <div class="py-5">
            <div class="d-flex justify-content-center align-items-center">
                <img src="{{ asset('images/magizhchi-shopping.png') }}" alt="Your cart is empty" class="img-fluid">
            </div>
            <h4 class="text-center fw-bold">Your cart is empty.</h4>
            <p class="text-center">There is nothing in your cart. Let’s add some items.</p>
            <p class="text-center">
                <a href="{{ url('/') }}" class="btn btn-sm btn-success text-uppercase"><strong>Continue Shopping</strong></a>
            </p>
        </div>

    @elseif (!Auth::check() && ShoppingCart::instance('cart')->count() > 0)
        <section class="h-100 gradient-custom">
            <div class="container py-5">
                <div class="row d-flex justify-content-center my-4">
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header py-3">
                                <h5 class="mb-0">Shopping Cart</h5>
                            </div>

                            @foreach (ShoppingCart::instance('cart')->content() as $item)
                                @php
                                    $unitPrice = floatval(str_replace(',', '', $item->price));
                                    $lineTotal = $item->qty * $unitPrice;
                                @endphp
                                <div class="card-body cart-line"
                                     data-pid="{{ $item->model->sku ?? $item->model->id ?? $item->id }}"
                                     data-pname="{{ $item->model->name }}"
                                     data-pprice="{{ $unitPrice }}">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                                            <div class="bg-image wish-img hover-overlay hover-zoom ripple rounded" data-mdb-ripple-color="light">
                                                @if (!empty($item->model->image))
                                                    @php
                                                        $images = json_decode($item->model->image);
                                                        $firstImage = array_slice($images, 0, 1);
                                                    @endphp
                                                    <a href="{{ route('product.detail', ['slug' => $item->model->slug]) }}">
                                                        <img src="{{ asset('category/product/' . $firstImage[0]) }}" alt="{{ $item->model->name }}" class="w-100">
                                                    </a>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="d-lg-none col-lg-4 col-md-6 mb-2 mb-lg-0 main-qty-bx pe-4">
                                            <button type="button" wire:click.prevent="destroyCart('{{ $item->rowId }}')" class="btn btn-danger btn-sm me-1 mb-2" title="Remove item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                                            <p><strong>{{ $item->model->name }}</strong></p>
                                            <p><span class="fw-bold">Unit Price: </span><span class="fw-bold">₹ {{ $item->price }}</span></p>
                                            <p><span class="fw-bold">Price: </span><span class="text-success fw-bold">₹ {{ $lineTotal }}</span></p>
                                            @if ($item->options->size != '')
                                                <p><span class="fw-bold">Size: </span><span class="text-success fw-bold">{{ $item->options->size }}</span></p>
                                            @endif
                                        </div>

                                        @php
                                            $product = \App\Models\Product::find($item->model->id);
                                            $selectedSize = $product->sizes->firstWhere('sizes', $item->options->size);
                                            $maxQty = $selectedSize ? $selectedSize->size_quantity : $item->model->quantity;
                                        @endphp

                                        <div class="d-lg-none">
                                            <div class="d-flex wish-qty-bx">
                                                <button class="btn wish-qty-btns me-2" onclick="this.parentNode.querySelector('input[type=number]').stepDown()" wire:click="decreaseQuantityCart('{{ $item->rowId }}')" href="#">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <div class="form-outlines">
                                                    <input id="form1" name="quantity" min="1" value="{{ number_format($item->qty >= $maxQty ? $maxQty : $item->qty, 0) }}" type="text" class="form-control px-1 text-center" readonly />
                                                </div>
                                                <button class="btn wish-qty-btns ms-2" onclick="this.parentNode.querySelector('input[type=number]').stepUp()" wire:click="increaseQuantityCart('{{ $item->rowId }}')" href="#" @if ($item->qty >= $maxQty) disabled @endif>
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="d-lg-flex d-none col-lg-4 col-md-6 mb-2 mb-lg-0 main-qty-bx pe-4">
                                            <button type="button" wire:click.prevent="destroyCart('{{ $item->rowId }}')" class="btn btn-danger btn-sm me-1 mb-2" title="Remove item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <div class="d-flex justify-content-end wish-qty-bx pt-5">
                                                <button class="btn wish-qty-btns me-2" onclick="this.parentNode.querySelector('input[type=number]').stepDown()" wire:click="decreaseQuantityCart('{{ $item->rowId }}')" href="#">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <div class="form-outlines">
                                                    <input id="form1" name="quantity" min="1" value="{{ number_format($item->qty >= $maxQty ? $maxQty : $item->qty, 0) }}" type="text" class="form-control px-1 text-center" readonly />
                                                </div>
                                                <button class="btn wish-qty-btns ms-2" onclick="this.parentNode.querySelector('input[type=number]').stepUp()" wire:click="increaseQuantityCart('{{ $item->rowId }}')" href="#" @if ($item->qty >= $maxQty) disabled @endif>
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    @if (isset($maxQuantityReached[$item->rowId]))
                                        <div class="d-lg-flex d-none justify-content-center laign-items-center ">
                                            <span class="text-danger text-center my-2">{{ $maxQuantityReached[$item->rowId] }}</span>
                                        </div>
                                        <div class="d-lg-none">
                                            <span class="text-danger text-center my-2">{{ $maxQuantityReached[$item->rowId] }}</span>
                                        </div>
                                    @endif

                                    <hr class="my-4" />
                                </div>
                            @endforeach
                        </div>

                        <div class="card mb-4">
                            <div class="card-body">
                                <p><strong>Expected shipping delivery</strong></p>
                                <p class="mb-0">Within 4 to 5 days</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-header py-3">
                                <h5 class="mb-0">Summary</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                                        Sub Total
                                        <span>₹ {{ ShoppingCart::subtotal() }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        Quantity
                                        <span>{{ ShoppingCart::instance('cart')->count() }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                                        <div>
                                            <strong>Total amount</strong>
                                            <strong>
                                                <p class="mb-0">(including Tax)</p>
                                            </strong>
                                        </div>
                                        <span class="text-success"><strong>₹ {{ ShoppingCart::subtotal() }}</strong></span>
                                    </li>
                                </ul>

                                <div class="col-12">
                                    <a href="{{route('product.checkout')}}" class="w-100 btn btn-sm cart-check-out btn-lg btn-block">
                                        GO TO CHECKOUT
                                    </a>
                                </div>

                                <div class="col-12 pt-3">
                                    <a href="{{url('/')}}" class="w-100 btn btn-sm cart-home btn-lg btn-block">
                                        CONTINUE SHOPPING
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    @elseif ($cartsCount == 0)
        <div class="py-5">
            <div class="d-flex justify-content-center align-items-center">
                <img src="{{ asset('images/magizhchi-shopping.png') }}" alt="Your cart is empty" class="img-fluid">
            </div>
            <h4 class="text-center fw-bold">Your cart is empty.</h4>
            <p class="text-center">There is nothing in your cart. Let’s add some items.</p>
            <p class="text-center">
                <a href="{{ url('/') }}" class="btn btn-sm btn-success text-uppercase"><strong>Continue Shopping</strong></a>
            </p>
        </div>

    @else
    <section class="h-100 gradient-custom">
        <div class="container py-5">
          <div class="row d-flex justify-content-center my-4">
            <div class="col-md-8">
              <div class="card mb-4">
                <div class="card-header py-3">
                  <h5 class="mb-0">Shopping Cart </h5>
                </div>

                @foreach($carts as $item)
                  @php
                      $unitPrice = floatval(str_replace(',', '', $item->price));
                      $lineTotal = $item->qty * $unitPrice;
                  @endphp
                  <div class="card-body cart-line"
                       data-pid="{{ $item->sku ?? $item->products_id ?? $item->id }}"
                       data-pname="{{ $item->name }}"
                       data-pprice="{{ $unitPrice }}">
                      <div class="row">
                          <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                              <div class="bg-image wish-img hover-overlay hover-zoom ripple rounded" data-mdb-ripple-color="light">
                                  @if (!empty($item->image))
                                      @php
                                          $images = json_decode($item->image);
                                          $firstImage = array_slice($images, 0, 1);
                                      @endphp
                                      <a href="{{ route('product.detail', ['slug' => $item->slug]) }}">
                                          <img src="{{ asset('category/product/' . $firstImage[0]) }}" alt="" class="w-100">
                                      </a>
                                  @endif
                              </div>
                          </div>

                          <div class="d-lg-none col-lg-4 col-md-6 mb-2 mb-lg-0 main-qty-bx pe-4">
                              <button type="button" wire:click.prevent="destroy('{{$item->id}}')" class="btn btn-danger btn-sm me-1 mb-2" title="Remove item">
                                  <i class="fas fa-trash"></i>
                              </button>
                          </div>

                          <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                              <p><strong>{{ $item->name }}</strong></p>
                              <p><span class="fw-bold">Unit Price: </span><span class="fw-bold">₹ {{ $item->price }}</span></p>
                              <p><span class="fw-bold">Price: </span><span class="text-success fw-bold">₹ {{ $lineTotal }}</span></p>
                              @if($item->size != '')
                                <p><span class="fw-bold">Size : </span><span class="text-success fw-bold">{{$item->size}}</span></p>
                              @endif
                          </div>

                          <?php
                              $product = \App\Models\Product::find($item->products_id);
                              $cart = \App\Models\Cart::find($item->id);
                              $selectedSize = $product->sizes->firstWhere('sizes', $item->size);
                              $maxQty = $selectedSize ? $selectedSize->size_quantity : $item->quantity;
                              if (empty($product->sizes) || count($product->sizes) == 0) {
                                  if ($cart->qty >= $product->quantity) {
                                    $cart->qty = $maxQty;
                                    $cart->save();
                                  }
                              } else {
                                  if ($selectedSize) {
                                      $availableQuantity = $selectedSize->size_quantity;
                                      if ($cart->qty >= $availableQuantity) {
                                          $cart->qty = $maxQty;
                                          $cart->save();
                                      }
                                  }
                              }
                          ?>

                          <div class="d-lg-none">
                              <div class="d-flex wish-qty-bx">
                                  <button class="btn wish-qty-btns me-2" onclick="this.parentNode.querySelector('input[type=number]').stepDown()" wire:click="decreaseQuantity({{ $item->id }})" href="#">
                                      <i class="fas fa-minus"></i>
                                  </button>
                                  <div class="form-outlines">
                                      <input id="form1" name="quantity" min="1" value="{{ number_format($item->qty >= $maxQty ? $maxQty : $item->qty, 0) }}" type="text" class="form-control px-1 text-center" readonly />
                                  </div>
                                  <button class="btn wish-qty-btns ms-2" onclick="this.parentNode.querySelector('input[type=number]').stepUp()" wire:click="increaseQuantity({{ $item->id }})" href="#" @if($item->qty >= $maxQty) disabled @endif>
                                      <i class="fas fa-plus"></i>
                                  </button>
                              </div>
                          </div>

                          <div class="d-lg-flex d-none col-lg-4 col-md-6 mb-2 mb-lg-0 main-qty-bx pe-4">
                              <button type="button" wire:click.prevent="destroy('{{$item->id}}')" class="btn btn-danger btn-sm me-1 mb-2" title="Remove item">
                                  <i class="fas fa-trash"></i>
                              </button>
                              <div class="d-flex justify-content-end wish-qty-bx pt-5">
                                  <button class="btn wish-qty-btns me-2" onclick="this.parentNode.querySelector('input[type=number]').stepDown()" wire:click="decreaseQuantity({{ $item->id }})" href="#">
                                      <i class="fas fa-minus"></i>
                                  </button>
                                  <div class="form-outlines">
                                      <input id="form1" name="quantity" min="1" value="{{ number_format($item->qty >= $maxQty ? $maxQty : $item->qty, 0) }}" type="text" class="form-control px-1 text-center" readonly />
                                  </div>
                                  <button class="btn wish-qty-btns ms-2" onclick="this.parentNode.querySelector('input[type=number]').stepUp()" wire:click="increaseQuantity({{ $item->id }})" href="#" @if($item->qty >= $maxQty) disabled @endif>
                                      <i class="fas fa-plus"></i>
                                  </button>
                              </div>
                          </div>
                      </div>

                      @if (isset($maxQuantityReached[$item->id]))
                            <div class="d-lg-flex d-none justify-content-center align-items-center">
                                <span class="text-danger text-center my-2">{{ $maxQuantityReached[$item->id] }}</span>
                            </div>
                            <div class="d-lg-none">
                                <span class="text-danger text-center my-2">{{ $maxQuantityReached[$item->id] }}</span>
                            </div>
                        @endif

                      <hr class="my-4" />
                  </div>
                @endforeach
              </div>

              <div class="card mb-4">
                <div class="card-body">
                  <p><strong>Expected shipping delivery</strong></p>
                  <p class="mb-0">Within 4 to 5 days</p>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card mb-4">
                <div class="card-header py-3">
                  <h5 class="mb-0">Summary</h5>
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                      Sub Total
                      <span>₹ {{$total}}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                      Quantity
                      @if(Auth::check() && $cartsCount > 0)
                        <span>{{ $cartsCount }}</span>
                      @else
                        <span>0</span>
                      @endif
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                      <div>
                        <strong>Total amount</strong>
                        <strong><p class="mb-0">(including Tax)</p></strong>
                      </div>
                      <span class="text-success"><strong>₹ {{$total}}</strong></span>
                    </li>
                  </ul>

                  <div class="col-12">
                      <a href="{{route('product.checkout')}}" class="w-100 btn btn-sm cart-check-out btn-lg btn-block">
                          GO TO CHECKOUT
                      </a>
                  </div>

                  <div class="col-12 pt-3">
                      <a href="{{url('/')}}" class="w-100 btn btn-sm cart-home btn-lg btn-block">
                          CONTINUE SHOPPING
                      </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </section>
    @endif

    {{-- ===== Meta Pixel events for Cart page ===== --}}
    @php
        // Build a clean items array and value for Pixel (add name fields)
        $pixelItems = [];
        $pixelValue = 0.0;
        $pixelQty = 0;

        if (!Auth::check() && ShoppingCart::instance('cart')->count() > 0) {
            foreach (ShoppingCart::instance('cart')->content() as $i) {
                $id   = $i->model->sku ?? $i->model->id ?? $i->id;
                $name = $i->model->name ?? '';
                $price= (float) str_replace(',', '', $i->price);
                $pixelItems[] = [
                    'id'           => (string) $id,
                    'quantity'     => (int) $i->qty,
                    'item_price'   => $price,
                    // names included inside contents (as requested)
                    'content_name' => $name,
                    'item_name'    => $name,
                ];
            }
            // $pixelValue = (float) str_replace(',', '', ShoppingCart::subtotal());
            $pixelValue = (float) ShoppingCart::subtotal(2,'.','');
            $pixelQty   = (int) ShoppingCart::instance('cart')->count();
        } elseif (Auth::check() && ($cartsCount ?? 0) > 0 && isset($carts)) {
            foreach ($carts as $i) {
                $id   = $i->sku ?? $i->products_id ?? $i->id;
                $name = $i->name ?? '';
                $price= (float) str_replace(',', '', $i->price);
                $pixelItems[] = [
                    'id'           => (string) $id,
                    'quantity'     => (int) $i->qty,
                    'item_price'   => $price,
                    'content_name' => $name,
                    'item_name'    => $name,
                ];
            }
            $pixelValue = (float) ($total ?? 0);
            $pixelQty   = (int) ($cartsCount ?? 0);
        }
    @endphp

<script>

/* =========================
   PREVENT DUPLICATE EXECUTION
========================= */

if (window.cartPixelLoaded) return;
window.cartPixelLoaded = true;


/* =========================
   GET PRODUCT DATA FROM ROW
========================= */

function getCartLineData(el)
{
    const row = el.closest('.cart-line');
    if(!row) return null;

    return {
        id: String(row.dataset.pid || ''),
        name: row.dataset.pname || '',
        price: parseFloat(row.dataset.pprice || 0)
    };
}


/* =========================
   CART PAGE VIEW EVENT
========================= */

if (window.fbq && !window.cartViewTracked)
{
    window.cartViewTracked = true;

    fbq('track','ViewContent',{
        content_name: 'Cart Page',
        content_category: 'Cart',
        content_type: 'product',
        content_ids: @json(collect($pixelItems)->pluck('id')->values()),
        contents: @json($pixelItems),
        value: {{ $pixelValue ?: 0 }},
        currency: 'INR'
    });
}


/* =========================
   GLOBAL CLICK HANDLER
========================= */

document.body.addEventListener('click', function(e){

    const target = e.target;


/* ------------------------
   ADD TO CART (+)
------------------------ */

    const plusBtn = target.closest('.wish-qty-btns');
    const plusIcon = target.closest('.fa-plus');

    if (plusIcon && plusBtn && window.fbq)
    {
        const d = getCartLineData(plusBtn);

        if(d)
        {
            fbq('track','AddToCart',{
                content_ids:[d.id],
                content_type:'product',
                contents:[{
                    id:d.id,
                    quantity:1,
                    item_price:d.price,
                    content_name:d.name
                }],
                value:d.price,
                currency:'INR'
            });
        }
    }


/* ------------------------
   REMOVE FROM CART (-)
------------------------ */

    const minusBtn = target.closest('.wish-qty-btns');
    const minusIcon = target.closest('.fa-minus');

    if (minusIcon && minusBtn && window.fbq)
    {
        const d = getCartLineData(minusBtn);

        if(d)
        {
            fbq('track','RemoveFromCart',{
                content_ids:[d.id],
                content_type:'product',
                contents:[{
                    id:d.id,
                    quantity:1,
                    item_price:d.price,
                    content_name:d.name
                }],
                value:d.price,
                currency:'INR'
            });
        }
    }


/* ------------------------
   DELETE ITEM
------------------------ */

    const trashBtn = target.closest('button');
    const trashIcon = target.closest('.fa-trash');

    if (trashIcon && trashBtn && window.fbq)
    {
        const d = getCartLineData(trashBtn);

        if(d)
        {
            fbq('track','RemoveFromCart',{
                content_ids:[d.id],
                content_type:'product',
                contents:[{
                    id:d.id,
                    quantity:1,
                    item_price:d.price,
                    content_name:d.name
                }],
                value:d.price,
                currency:'INR'
            });
        }
    }


/* ------------------------
   CHECKOUT CLICK
------------------------ */

    const checkoutBtn = target.closest('.cart-check-out');

    if (checkoutBtn && window.fbq)
    {
        fbq('track','InitiateCheckout',{
            contents: @json($pixelItems),
            content_ids: @json(collect($pixelItems)->pluck('id')->values()),
            value: {{ $pixelValue ?: 0 }},
            currency: 'INR',
            num_items: {{ $pixelQty ?: 0 }}
        });
    }

},{ passive:true });

</script>
</div>
