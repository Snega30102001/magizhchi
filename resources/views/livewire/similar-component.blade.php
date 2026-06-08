<div>
<div class="container px-2 px-lg-2 mb-5 similar-product">
          <div class="row mb-5 px-lg-3 px-2">
   <div class="col-6 text-start">
       <h3 class="title ">SIMILAR PRODUCTS</h3>
       <div class="line mt-2"></div>
   </div>
   <div class="col-6 text-end pe-lg-3">
       <a href="{{ route('shop.category', ['slug' => $similar_category->slug]) }}" type="button" class="custom-btn c2 text-center  btn-5"><span>More <i class="fa-solid fa-arrow-right-long"></i></span></a>
   </div>
</div>
   
         <div class="">
           <div class="owl-carousel sim-pro owl-theme owl-loaded">
             <div class="owl-stage-outer ">
               <div class="owl-stage pb-4">
              
               @php
                  use App\Models\Wishlist;
              @endphp
              @foreach($products as $product)
                @php
                $wishlist = null;
                if (Auth::check()) {
                  $wishlist = Wishlist::where('user_id', auth()->user()->id)->where('product_id',$product->id)->first();
                }
                @endphp
                 <div class="owl-item col-lg-4">
                   <div class="pro-card">
                      <a href="{{route('product.detail',['slug'=>$product->slug])}}">
                        <div class="pro-img-box">      
                        <a href="{{route('product.detail',['slug'=>$product->slug])}}">
                        @if (empty($product->image))
                            @else
                                @php
                                    $images = json_decode($product->image, true); // Decode as associative array
                                    if (is_array($images) && count($images) > 0) {
                                        $firstImage = reset($images); // Get the first image filename
                                        $imagePath = asset('category/product/' . $firstImage);
                                    } else {
                                        // Handle case where decoded image data is not an array or is empty
                                        $imagePath = ''; // Set a default path or empty string
                                    }
                                @endphp

                                @if ($imagePath)
                                    <img src="{{ $imagePath }}" class="pro-img"  loading="lazy"  alt="Product Image">
                                    @else
                                    <img src=""  loading="lazy" alt="Upload image" class="pro-img" srcset="">
                                @endif
                            @endif
                          </a>
                        </div>
                        </a>
                        <div class="pro-txt p-2 p-lg-3">
                          <h5 class="name">{{$product->name}}</h5>
                          <p class="price ls fw-bold mt-2 mb-3">
                              @if($product->discount != '0')
                                  <span class="text-danger text-decoration-line-through">₹ {{ strtoupper(explode(',', $product->full_price)[0]) }}</span>
                              @endif
                              ₹ {{ strtoupper(explode(',', $product->regular_price)[0]) }}
                              <span class="text-success fw-bold small">@if($product->discount != '0'){{$product->discount}}% OFF @endif</span>
                          </p>

                        @if($product->sizes()->count() > 0)
                            @if($product->sizes()->count() == 1 && $product->sizes()->first()->sizes == '')
                                
                            @else
                            <a href="{{route('product.detail',['slug'=>$product->slug])}}" class="btn pro-cart-btn mb-2">
                              <img src="{{asset('images/select-size.png')}}" class="btn-gif" alt="">
                              Select Variation
                            </a>
                            @endif
                        @else
                            @if(!Auth::user())
                                <button type="button" class="btn pro-cart-btn mb-2" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                Add To Cart
                                </button>
                            @else
                                <!-- <a href="#" wire:click.prevent="store({{ $product->id }},'{{ $product->name }}',{{ $product->regular_price }})" class="btn pro-cart-btn mb-2">
                                    <img src="{{ asset('images/cart2.png') }}" class="btn-gif" alt="">
                                    Add To Cart
                                </a> -->
                                <a wire:click.prevent="addCart({{ $product->id }},'{{ $product->regular_price }}')" href="#" class="btn pro-cart-btn mb-2">
                                    <img src="{{ asset('images/cart2.png') }}" class="btn-gif" alt="">
                                    Add To Cart
                                </a>
                            @endif
                        @endif

                          <!-- @if(!Auth::user())
                                <button class="btn pro-like" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                    <img src="{{asset('images/like-1.png')}}" alt="">
                                </button>
                            @else
                                @if($wishlist)
                                    <button class="btn pro-like" wire:click="removeFromWishlist({{$product->id}})">
                                    <img src="{{asset('images/like-2.png')}}" alt="">
                                    </button>
                                @else
                                    <button class="btn pro-like"  wire:click="addToWishlist({{$product->id}})">
                                    <img src="{{asset('images/like-1.png')}}" alt="">
                                    </button>
                                @endif
                            @endif -->
                            <livewire:wishlist-detail-component :rproducts="$product" />  
                        </div>
                        @if($product->stock_status==='outofstock')
                        <div class="stock-bx p-2">
                          <p class="fw-bold ls w m-0">OUT OF STOCK </p>
                        </div>
                        <div class="un-click"></div>
                        @endif
                      </div>
                 </div>
                @endforeach
                 
               </div>
             </div>
             <div class="owl-nav">
               <div class="owl-prev sim-arrow">
                 <i class="fa-solid fa-arrow-left-long"></i>
               </div>
               <div class="owl-next sim-arrow">
                 <i class="fa-solid fa-arrow-right-long"></i>
               </div>
             </div>
           </div>
         </div>
       </div>

</div>
