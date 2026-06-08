<div>
    <main class="main">
      <style>
        .text-muted {
              color: rgb(113 116 120 / 75%)!important;
          }
          /* .pro-colors.selected {
              border: 1px solid #212529  !important;
          } */
          .accordion-button:not(.collapsed) {
              color: white !important;
              background-color: #a22a2a !important;
          }
          
          .variation-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px; /* spacing handled here instead of margin */
            
          }

         .variation-grid .s-btn {
          width: 100%;
          text-align: center;
          padding: 10px 4px;
          font-size: 13px;
          white-space: nowrap; /* prevent text breaking */
         }

        @media (min-width: 768px) {
              .variation-grid {
              grid-template-columns: repeat(6, 1fr);
        }

}
      </style>
    <!-- main content -->
  <!-- product details -->
  <div class="container mb-5">
        <div class="row new-top-fix">
    <!-- slider column -->
    <livewire:slider-component :slug="$product->slug" />

    <!-- prodect details -->
    <div class="col-lg-6  p-3 p-lg-5">
                <div id='result'></div>
                <p> <span class="fw-bold">{{$product->name}}</span></p>
                <p> <span class="fw-bold">SKU :  <span>{{$product->sku}}</span></span></p>
                <p> <span class="fw-bold">Weight :  <span>{{$product->weight}} KG</span></span></p>
                <div class="w-100 border-bottom mb-3"></div>
                  @php
                      // Find the selected size object
                      $selectedSize = $product->sizes->firstWhere('sizes', $this->selectedSize);

                      // Find the index of the selected size
                      $selectedSizeIndex = $selectedSize ? $product->sizes->search(function ($size) {
                          return $size->sizes == $this->selectedSize;
                      }) : 0;

                      // Extract prices into arrays
                      $regularPrices = explode(',', $product->regular_price);
                      $fullPrices = explode(',', $product->full_price);
                      
                      // Determine the selected price
                      $selectedRegularPrice = $this->getPrice($product);
                      $selectedFullPrice = isset($fullPrices[$selectedSizeIndex]) ? strtoupper($fullPrices[$selectedSizeIndex]) : strtoupper($product->full_price);
                  @endphp

                  <div class="price-box">
                      <h2 class="fw-bold">
                          <span class="text-danger">
                              Rs.{{ $selectedRegularPrice }}
                          </span>
                          <span class="txt-small text-secondary text-decoration-line-through">
                              @if($product->discount)
                                  Rs. {{ $selectedFullPrice }}
                              @endif
                          </span>
                          <span class="txt-small">per product</span>
                      </h2>
                      @if($product->stock_status == 'instock')
                          <p class="text-success fw-bold">In Stock</p>
                      @else
                          <p class="fw-bold text-danger">Out Of Stock</p>
                      @endif
                  </div>

                <p class="small text-secondary">Inclusive of all taxes.</p>
            
                <?php
                // Assuming $colorproduct is an array or a countable object
                $colorProductCount = count($colorproduct);
                ?>
                <!-- {{$colorProductCount}} -->

                @if($colorProductCount > 1)
                <div class="w-100 py-3 mb-1">
                  <div class="row">
                    <div class="col-lg-2 col-4"><h6 class=" my-4" >Colour</h6></div>
                    <div class="col-lg-10 col-8">
                    <div class="colr-box">
                    @foreach($colorproduct as $color)
                      <div class="pro-color p-1 m-1">
                      <a href="{{ route('product.detail', ['slug' => $color->slug]) }}">
                          <div class="img-pro-colr border pro-colors @if($color->slug == $product->slug) selected @endif">
                            @if (empty($color->image))
                            @else
                                @php
                                    $images = json_decode($color->image, true); // Decode as associative array
                                    if (is_array($images) && count($images) > 0) {
                                        $firstImage = reset($images); // Get the first image filename
                                        $imagePath = asset('category/product/' . $firstImage);
                                    } else {
                                        // Handle case where decoded image data is not an array or is empty
                                        $imagePath = ''; // Set a default path or empty string
                                    }
                                @endphp

                                @if ($imagePath)
                                    <img src="{{ $imagePath }}" loading="lazy"  alt="Product Image">
                                    @else
                                    <img src="" loading="lazy" alt="Upload image" srcset="">
                                @endif
                            @endif
                          </div>     
                        </a>
                      </div>
                      @endforeach
                    </div>
                    </div>
                  </div>
                  </div>
                  @endif

                  @if($product->sizes->count() > 0)
                      @if(!($product->sizes->count() == 1 && $product->sizes->first()->sizes == ''))
                          <div>
                              <p class="fw-bold">
                                 @if($this->selectedSize)
                                     {{ $this->selectedSize }} selected
                                 @else
                                      Select Variation
                                 @endif
                              </p>
                              <div class="variation-grid mb-3">
                                  @foreach($product->sizes as $size)
                                      <button
                                        @if($size->size_quantity > 0)
                                              wire:click.prevent="selectSize('{{ $size->sizes }}')"
                                        @endif
                                        class="btn s-btn main-size-btn {{ $this->selectedSize == $size->sizes ? 'selected' : '' }} {{ $size->size_quantity == 0 ? 'disabled' : '' }}"
                                        @if($size->size_quantity == 0) disabled @endif
                                    >
                                {{ $size->sizes }}

                                 @if($size->size_quantity == 0)
                                             <div class="out-of-stock"></div>
                                 @endif
                                    </button>
                                  @endforeach
                              </div>
                          </div>
                          <span class="text-danger my-2"><strong>{{$errorSizeMessage}}</strong></span>
                      @endif
                  @endif

                <div class="row d-flex align-items-lg-center">
                  
                <h6 class=" my-2" >Quantity</h6>
                <!-- Quantity -->
                <div class="d-flex justify-content-center align-items-center wish-qty-bx col-lg-4 col-5 mb-3 mb-lg-0" >
                  <button class="btn wish-qty-btn border p-2 "
                      onclick="this.parentNode.querySelector('.cqty').stepDown(1)" wire:click.prevent="decreaseQuantity('{{ $product->id }}')">
                      <i class="fas fa-minus"></i>
                  </button>

                  <div class="form-outline">
                      <input id="form1" min="1" name="quantity" value="{{ $quantity >= $product->quantity ? $product->quantity : $quantity }}" type="text" class="form-control px-1 pb-2 cqty text-center" readonly />
                  </div>
                  <button class="btn wish-qty-btn border  p-2 "
                      onclick="this.parentNode.querySelector('.cqty').stepUp(1)" wire:click.prevent="increaseQuantity('{{ $product->id }}')">
                      <i class="fas fa-plus"></i>
                  </button>
                </div>

                  @if(!Auth::user())
                      @if($product->sizes->count() > 0 && !($product->sizes->count() == 1 && $product->sizes->first()->sizes == ''))
                          <div class="pro-btn-box p-2 p-lg-0 col-lg-8">
                              <a data-meta-action="add_to_cart"
                                 wire:click.prevent="addToCart({{ $product->id }})"
                                 href="#"
                                 class="btn pro-btn col-5 col-lg-5 py-2 m-lg-1 mx-2"
                                 >
                                    ADD TO CART
                              </a>
                              <a data-meta-action="buy_now"
                                 wire:click.prevent="buyNow({{ $product->id }})"
                                 href="#"
                                class="btn pro-btn pbtn-2 col-5 col-lg-5 px-lg-1 py-2 mx-2 m-lg-1"
                                >
                                  BUY NOW
                              </a>
                          </div>
                      @else
                          <div class="pro-btn-box p-2 p-lg-0 col-lg-8">
                              <a data-meta-action="add_to_cart"
                                 wire:click.prevent="addToCart({{ $product->id }})"
                                 href="#"
                                class="btn pro-btn col-5 col-lg-5 py-2 m-lg-1 mx-2"
                               >
                                  ADD TO CART
                              </a>
                              <a data-meta-action="buy_now"
                                 wire:click.prevent="buyNow({{ $product->id }})"
                                 href="#"
                                 class="btn pro-btn pbtn-2 col-5 col-lg-5 px-lg-1 py-2 mx-2 m-lg-1"
                                 >
                                  BUY NOW
                              </a>
                          </div>
                      @endif
                  @else
                      @if($product->sizes->count() > 0 && !($product->sizes->count() == 1 && $product->sizes->first()->sizes == ''))
                          <div class="pro-btn-box p-2 p-lg-0 col-lg-8">
                              <a data-meta-action="add_to_cart"
                                 wire:click.prevent="addCart({{ $product->id }})"
                                 href="#"
                                 class="btn pro-btn col-5 col-lg-5 py-2 m-lg-1 mx-2"
                                 > 
                                  ADD TO CART
                              </a>
                              <a data-meta-action="buy_now"
                                 wire:click.prevent="addCarts({{ $product->id }})"
                                 href="#"
                                 class="btn pro-btn pbtn-2 col-5 col-lg-5 px-lg-1 py-2 mx-2 m-lg-1"
                               >
                                  BUY NOW
                              </a>
                          </div>
                      @else
                          <div class="pro-btn-box p-2 p-lg-0 col-lg-8">
                              <a data-meta-action="add_to_cart"
                                 wire:click.prevent="addCart({{ $product->id }})"
                                 href="#"
                                 class="btn pro-btn col-5 col-lg-5 py-2 m-lg-1 mx-2"
                                 >
                                  ADD TO CART
                              </a>
                              <a data-meta-action="buy_now"
                                 wire:click.prevent="addCarts({{ $product->id }})"
                                 href="#"
                                class="btn pro-btn pbtn-2 col-5 col-lg-5 px-lg-1 py-2 mx-2 m-lg-1"
                                >
                                    BUY NOW
                              </a>
                          </div>
                      @endif
                  @endif
                </div>

                <span class="text-danger my-2">{{$errorMessage}}</span>

                <p class="mt-4">
                  Shipping cost is extra. It is dependent on your location and nature of shipping.
                </p>
                <p>
                  Express Shipping and International Shipping cost details available at check-out page.
                </p>

                <div class="details mt-3 border-top py-3 w-100">

                  <!--<div class="row">-->
                  <!--  <div class="col-4 detail-bx">-->
                  <!--    <p class="fw-bold">Material</p>-->
                  <!--  </div>-->
                  <!--  <div class="col-8 detail-bx">-->
                  <!--    <p>{{$product->material}}</p>-->
                  <!--  </div>-->
                  <!--</div>-->

                  <!--<div class="row">-->
                  <!--  <div class="col-4 detail-bx">-->
                  <!--    <p class="fw-bold">Brand</p>-->
                  <!--  </div>-->
                  <!--  <div class="col-8 detail-bx">-->
                  <!--    <p>{{$product->brand}}</p>-->
                  <!--  </div>-->
                  <!--</div>-->

                  <!--<div class="row">-->
                  <!--  <div class="col-4 detail-bx">-->
                  <!--    <p class="fw-bold">Colour</p>-->
                  <!--  </div>-->
                  <!--  <div class="col-8 detail-bx">-->
                  <!--    <p>{{$product->colour}}</p>-->
                  <!--  </div>-->
                  <!--</div>-->

                </div>

                <!-- accrodian -->
                <div class="accordion" id="accordionPanelsStayOpenExample">
                  <div class="accordion-item mb-3 border">
                    <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                        Description
                      </button>
                    </h2>
                    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                      <div class="accordion-body">
                  
                            <ul class="gold-mark">

                              @foreach($product->descriptions as $descriptions)                         
                              <li>
                                <p class=" mb-2 sm-js">{{$descriptions->description}}</p>
                              </li>
                              @endforeach
            
                            </ul>
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item border">
                    <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
                      <button class="accordion-button " type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                        Product Information
                      </button>
                    </h2>
                    <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingTwo">
                      <div class="accordion-body">
                      <ul>
                        @if($product->field != '')
                          <li>{{$product->field}}</li>
                        @endif
                        @if($product->field1 != '')
                          <li>{{$product->field1}}</li>
                        @endif
                        @if($product->field2 != '')
                          <li>{{$product->field2}}</li>
                        @endif
                        @if($product->field3 != '')
                          <li>{{$product->field3}}</li>
                        @endif
                        @if($product->field4 != '')
                          <li>{{$product->field4}}</li>
                        @endif
                        </ul>
                       
        
                      </div>
                    </div>
                  </div>
                </div>
                <!-- accrodian end -->
            </div>   
        </div>
    </div>


    <!-- RELATED PRODUCTS -->
        <livewire:similar-component :slug="$product->slug" />

   
    </main>
</div>

@push('scripts')
@once
<script>
(function(){
  if (typeof fbq !== 'function') return;

  // --- Helper to sanitize numeric prices safely ---
  function numberFrom(raw) {
    const cleaned = (raw || "0").toString().replace(/[^0-9.]/g, '');
    const val = Number(cleaned);
    return isNaN(val) ? 0 : val;
  }

  function bindMetaEvents(){
    const prod = {
      id: String({!! json_encode($product->sku ?? $product->id) !!}),
      name: {!! json_encode($product->name) !!},
      category: {!! json_encode($product->category_name ?? ($product->category->name ?? '')) !!},
      price: numberFrom(document.querySelector('.price-box .text-danger')?.innerText || "0"),
      currency: 'INR'
    };

    // --- ViewContent event (fires once per product view) ---
    if (!window.__vcFired) {
      fbq('track', 'ViewContent', {
        content_ids: [prod.id],
        content_type: 'product',
        content_name: prod.name,        // top-level for visibility
        content_category: prod.category,
        contents: [{
          id: prod.id,
          quantity: 1,
          item_price: prod.price,
          content_name: prod.name,      // inside contents[] for full detail
          item_category: prod.category
        }],
        value: prod.price,
        currency: prod.currency
      });
      window.__vcFired = true;
    }

    // --- Utility: Get quantity field ---
    function getQty(){
      const el = document.querySelector('.cqty');
      const n = el ? parseInt(el.value, 10) : 1;
      return isNaN(n) ? 1 : Math.max(1, n);
    }

    // --- AddToCart event binding ---
    document.querySelectorAll('[data-meta-action="add_to_cart"]').forEach(el=>{
      if (el && el.__meta_atc) {
    el.removeEventListener('click', el.__meta_atc);
}
      el.__meta_atc = function(){
        const qty = getQty();
        const price = numberFrom(document.querySelector('.price-box .text-danger')?.innerText || "0");
        const evtId = 'atc_{{ $product->id }}_' + Date.now();
        fbq('track', 'AddToCart', {
          content_ids: [prod.id],
          content_type: 'product',
          content_name: prod.name,
          content_category: prod.category,
          contents: [{
            id: prod.id,
            quantity: qty,
            item_price: price,
            content_name: prod.name,
            item_category: prod.category
          }],
          num_items: qty,
          value: price* qty,
          currency: prod.currency,
          event_id: evtId
        });
      };
     if (el) {
    el.addEventListener('click', el.__meta_atc);
}
    });

    // --- InitiateCheckout / BuyNow event binding ---
    document.querySelectorAll('[data-meta-action="buy_now"]').forEach(el=>{
     if (el && el.__meta_ic) {
    el.removeEventListener('click', el.__meta_ic);
}
      el.__meta_ic = function(){
        const qty = getQty();
        const price = numberFrom(document.querySelector('.price-box .text-danger')?.innerText || "0");
        const evtId = 'ic_{{ $product->id }}_' + Date.now();
        fbq('track', 'InitiateCheckout', {
          content_ids: [prod.id],
          content_type: 'product',
          content_name: prod.name,
          content_category: prod.category,
          contents: [{
            id: prod.id,
            quantity: qty,
            item_price: price,
            content_name: prod.name,
            item_category: prod.category
          }],
          num_items: qty,
          value: price * qty,
          currency: prod.currency,
          event_id: evtId
        });
      };
     if (el) {
    el.addEventListener('click', el.__meta_ic);
}
    });

    // --- Optional AddToWishlist (if you have a wishlist button) ---
    document.querySelectorAll('.wishlist-btn').forEach(el=>{
      el.removeEventListener('click', el.__meta_awl, true);
      el.__meta_awl = function(){
        fbq('track', 'AddToWishlist', {
          content_ids: [prod.id],
          content_type: 'product',
          content_name: prod.name,
          content_category: prod.category,
          contents: [{
            id: prod.id,
            quantity: 1,
            item_price: prod.price,
            content_name: prod.name,
            item_category: prod.category
          }],
          value: prod.price,
          currency: prod.currency
        });
      };
      el.addEventListener('click', el.__meta_awl, true);
    });
  }

  document.addEventListener('DOMContentLoaded', bindMetaEvents);

  // Re-bind after Livewire DOM updates
  if (window.Livewire) {
    Livewire.hook('message.processed', bindMetaEvents);
  }
})();
</script>
@endonce
@endpush
