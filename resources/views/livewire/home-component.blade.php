<div>

    <!-- ----shop by category------- -->
    <div class="container-fluid mb-5 px-3 px-lg-0">            
        <div class="row">

            <!-- 🔥 ONLY THIS IMAGE SHOULD BE EAGER (LCP FIX) -->
           <div class="col-lg-6 px-0 mt-lg-0 position-relative cat-box">

    <!-- IMAGE -->
    <img src="{{asset('images/baby-cat.webp')}}"
         width="600"
         height="400"
         loading="eager"
         fetchpriority="high"
         decoding="async"
         alt="Buy baby products online"
         style="width:100%; height:100%; object-fit:cover; display:block;">

    <!-- TEXT OVERLAY -->
    <div class="position-absolute top-0 end-0 p-5 text-end">
        <h3 class="cat-name c2">Baby products</h3>
        <a href="{{route('shop',['slug'=>'baby-store'])}}" class="btn cat-btn mt-3">SHOP NOW</a>
    </div>

</div>

            <div class="col-lg-6 px-0 mt-lg-0 position-relative cat-box">

    <img src="{{asset('images/mom3.webp')}}"
         width="600"
         height="400"
         loading="lazy"
         decoding="async"
         alt="Buy maternity products online"
         style="width:100%; height:100%; object-fit:cover; display:block;">

    <div class="position-absolute top-0 start-0 p-5">
        <h3 class="cat-name mb-lg-3 c2">Mom products</h3>
        <a href="{{route('shop',['slug'=>'mom-store'])}}" class="btn cat-btn mt-3">SHOP NOW</a>
    </div>

</div>

        </div>
    </div>

    <!-- 🔽 BELOW FOLD CONTENT (SAFE TO KEEP LAZY) -->

    <div class="container products mb-5">

      @if($recentlyViewedProducts->isNotEmpty())
      <div class="txt-head col-12 mb-3">
          <img src="{{asset('images/txt-ribben-left.png')}}" class="tx-rib-img" loading="lazy" alt="">
          <h3 class="c2 heading mx-2">RECENTLY VIEWED</h3>
          <img src="{{asset('images/txt-ribben-right.png')}}" class="tx-rib-img" loading="lazy" alt="">
      </div>
      @endif

      <div class="row">

          @foreach($recentlyViewedProducts as $product)

              @php
                  $images = !empty($product->image) ? json_decode($product->image, true) : [];
                  $imagePath = (is_array($images) && count($images) > 0)
                      ? asset('category/product/' . reset($images))
                      : '';
              @endphp

              <div class="col-lg-4 col-xl-3 col-6 p-1 p-lg-2">
                  <div class="pro-card">

                      <a href="{{ route('product.detail', ['slug' => $product->slug]) }}">
                          <div class="pro-img-box">
                              <img src="{{ $imagePath }}"
                                   class="pro-img"
                                   loading="lazy"
                                   width="300"
                                   height="300"
                                   decoding="async"
                                   alt="{{ $product->name }}">
                          </div>
                      </a>

                      <div class="pro-txt p-2 p-lg-3">
                          <h5 class="name">{{ $product->name }}</h5>

                          <p class="price fw-bold mt-2 mb-3">
                              @if($product->discount != '0')
                                  <span class="text-danger text-decoration-line-through">
                                      ₹ {{ explode(',', $product->full_price)[0] }}
                                  </span>
                              @endif

                              ₹ {{ explode(',', $product->regular_price)[0] }}

                              @if($product->discount != '0')
                              <span class="text-success small">
                                  {{ $product->discount }}% OFF
                              </span>
                              @endif
                          </p>

                          <a href="{{ route('product.detail', ['slug' => $product->slug]) }}"
                             class="btn pro-cart-btn mb-2">
                              View Product
                          </a>

                      </div>

                      @if($product->stock_status === 'outofstock')
                          <div class="stock-bx p-2">
                              <p class="fw-bold m-0">Sold Out</p>
                          </div>
                      @endif

                  </div>
              </div>

          @endforeach

      </div>
    </div>

</div>