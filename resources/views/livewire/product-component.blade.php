<div>
    <style>
        .form-check-input:checked {
            background-color: #e72e77;
            border-color: #e72e77;
        }
        .a {
            background-color: var(--c1) !important;
            color: #fff !important;
        }
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
        }
        .pagination-links {
            list-style: none;
            display: flex;
            gap: 8px;
        }
        .pagination-link {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #ccc;
            background-color: #fff;
            color: #333;
            text-decoration: none;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .pagination-link:hover {
            background-color: #333;
            color: #fff;
        }
        .active > .page-link, .page-link.active {
            z-index: 3;
            color: var(--bs-pagination-active_color);
            background-color: var(--c1) !important;
            border-color: var(--c1) !important;
        }

        /* === FIX: Product Name (force theme color, not blue) === */
        .pro-txt .name a,
        .pro-txt .name a:visited,
        .pro-txt .name a:active,
        .pro-txt .name a:focus {
            color: var(--c1, #a22a2a) !important;
            font-weight: 600;
            text-decoration: none;
        }
        .pro-txt .name a:hover {
            color: #8b1f1f !important;
            text-decoration: none;
        }
        /* ======================================================= */
    </style>

    <div class="container-fluid filter-mobile-box p-2">
        <button class="btn filter-open" onclick="f_open()">
            <i class="fa-solid fa-filter"></i> Filter
        </button>
    </div>

    <div class="sile-filter-mobile" id="sile-filter-mobile">
        <div class="offcanvas-header p-3">
            <img src="{{ asset('images/magizhchi.png') }}" id="offcanvasNavbarLabel" class="logo" alt="Logo">
            <button type="button" onclick="f_close()" class="btn-close border-0 btn-close-white" aria-label="Close"></button>
        </div>
        <div class="filter-box pb-3">
            <div class="fil-bx-new w-100 border-bottom border-top-0 p-3">
                <h5 class="border-bottom pb-2 c1 fw-bold">{{ $categories_name->name }}</h5>
                @foreach($subcategory as $subcategorysInfo)
                <div class="form-check">
                    <input class="form-check-input categorys" type="radio" name="flexRadioMobile" id="flexRadioMobile{{ $subcategorysInfo->id }}" @if($subcategorysInfo->slug === $mobslug) checked @endif>
                    <label class="form-check-label small" for="flexRadioMobile{{ $subcategorysInfo->id }}">
                        <a href="{{ route('shop.category', ['slug' => $subcategorysInfo->slug]) }}" style="color: unset !important">{{ $subcategorysInfo->name }}</a>
                    </label>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-fluid mb-5 mt-md-5 top-2">
        <div class="row" style="position: relative;">
            <!-- Filter column -->
            <div class="col-lg-3 left-filter">
                <div class="filter-box py-3 border">
                    <div class="fil-bx-new w-100 border-bottom border-top-0 p-3">
                        <h5 class="border-bottom pb-2 c1 fw-bold">{{ $categories_name->name }}</h5>
                        @foreach($subcategorys as $categoryInfo)
                        <div class="form-check">
                            <input class="form-check-input category" type="radio" name="flexRadioDesktop" id="flexRadioDesktop{{ $categoryInfo->id }}" @if($categoryInfo->slug === $slug) checked @endif>
                            <label class="form-check-label small" for="flexRadioDesktop{{ $categoryInfo->id }}">
                                <a href="{{ route('shop.category', ['slug' => $categoryInfo->slug]) }}" style="color: unset !important">{{ $categoryInfo->name }}</a>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- Content column -->
            <div class="col-lg-9 right-content">
                <div class="all-items row px-lg-3 mx-0">
                    @php
                        use App\Models\Wishlist;
                    @endphp
                    @foreach($products as $product)
                    @php
                        $wishlist = null;
                        if (Auth::check()) {
                            $wishlist = Wishlist::where('user_id', auth()->user()->id)
                                                ->where('product_id', $product->id)
                                                ->first();
                        }
                        $images = !empty($product->image) ? json_decode($product->image, true) : [];
                        $imagePath = is_array($images) && count($images) > 0 ? asset('category/product/' . reset($images)) : '';

                        // Prepare numeric price safely
                        $regRaw = is_string($product->regular_price) ? explode(',', $product->regular_price)[0] : $product->regular_price;
                        $regPrice = floatval(preg_replace('/[^0-9.]/', '', (string)$regRaw));
                        $fullRaw = is_string($product->full_price) ? explode(',', $product->full_price)[0] : $product->full_price;
                        $fullPrice = floatval(preg_replace('/[^0-9.]/', '', (string)$fullRaw));
                    @endphp
                    <div class="col-lg-4 col-6 p-1 p-lg-2">
                        <div class="pro-card" 
                             data-px-id="{{ $product->id }}"
                             data-px-name="{{ e($product->name) }}"
                             data-px-price="{{ $regPrice }}"
                             data-px-brand="{{ e($product->brand ?? 'Magizhchi') }}"
                             data-px-category="{{ e($categories_name->name ?? '') }}">
                            <a href="{{ route('product.detail', ['slug' => $product->slug]) }}" class="px-view-link" data-px-viewcontent="1" data-px-id="{{ $product->id }}" data-px-name="{{ e($product->name) }}" data-px-price="{{ $regPrice }}" data-px-category="{{ e($categories_name->name ?? '') }}">
                                <div class="pro-img-box">
                                    <img src="{{ $imagePath ?: asset('images/default-product.jpg') }}" class="pro-img"  loading="lazy" alt="Product Image">
                                </div>
                            </a>
                            <div class="pro-txt p-2 p-lg-3">
                                <h5 class="name">
                                    <a href="{{ route('product.detail', ['slug' => $product->slug]) }}" class="text-decoration-none px-view-link" data-px-viewcontent="1" data-px-id="{{ $product->id }}" data-px-name="{{ e($product->name) }}" data-px-price="{{ $regPrice }}" data-px-category="{{ e($categories_name->name ?? '') }}">
                                        {{ $product->name }}
                                    </a>
                                </h5>
                                <p class="price ls fw-bold mt-2 mb-3">
                                    @if($product->discount != '0')
                                    <span class="text-danger text-decoration-line-through">₹ {{ strtoupper(explode(',', $product->full_price)[0]) }}</span>
                                    @endif
                                    ₹ {{ strtoupper(explode(',', $product->regular_price)[0]) }}
                                    @if($product->discount != '0')
                                    <span class="text-success fw-bold small">{{ $product->discount }}% OFF</span>
                                    @endif
                                </p>
                                @if($product->sizes()->count() > 0)
                                    @if($product->sizes()->count() == 1 && $product->sizes()->first()->sizes == '')
                                        {{-- No action needed --}}
                                    @else
                                        <a href="{{ route('product.detail', ['slug' => $product->slug]) }}"
                                           class="btn pro-cart-btn mb-2 px-view-variation"
                                           data-px-id="{{ $product->id }}"
                                           data-px-name="{{ e($product->name) }}"
                                           data-px-price="{{ $regPrice }}"
                                           data-px-category="{{ e($categories_name->name ?? '') }}">
                                            <img src="{{ asset('images/select-size.png') }}" class="btn-gif" alt="">
                                            Select Variation
                                        </a>
                                    @endif
                                @else
                                    @if(!Auth::user())
                                        <a href="#"
                                           wire:click.prevent="store({{ $product->id }},'{{ $product->name }}',{{ $regPrice }})"
                                           class="btn pro-cart-btn mb-2 px-add-to-cart"
                                           data-px-id="{{ $product->id }}"
                                           data-px-name="{{ e($product->name) }}"
                                           data-px-price="{{ $regPrice }}"
                                           data-px-category="{{ e($categories_name->name ?? '') }}">
                                            <img src="{{ asset('images/cart2.png') }}" class="btn-gif" alt="">
                                            Add To Cart
                                        </a>
                                    @else
                                        <a wire:click.prevent="addCart({{ $product->id }},'{{ $regPrice }}')"
                                           href="#"
                                           class="btn pro-cart-btn mb-2 px-add-to-cart"
                                           data-px-id="{{ $product->id }}"
                                           data-px-name="{{ e($product->name) }}"
                                           data-px-price="{{ $regPrice }}"
                                           data-px-category="{{ e($categories_name->name ?? '') }}">
                                            <img src="{{ asset('images/cart2.png') }}" class="btn-gif" alt="">
                                            Add To Cart
                                        </a>
                                    @endif
                                @endif

                                @if(!Auth::user())
                                    <button class="btn pro-like" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                        <img src="{{ asset('images/like-1.png') }}" alt="">
                                    </button>
                                @else
                                    @if($wishlist)
                                        <button class="btn pro-like px-add-to-wishlist"
                                                wire:click="removeFromWishlist({{ $product->id }})"
                                                data-px-id="{{ $product->id }}"
                                                data-px-name="{{ e($product->name) }}"
                                                data-px-price="{{ $regPrice }}"
                                                data-px-category="{{ e($categories_name->name ?? '') }}">
                                            <img src="{{ asset('images/like-2.png') }}" alt="">
                                        </button>
                                    @else
                                        <button class="btn pro-like px-add-to-wishlist"
                                                wire:click="addToWishlist({{ $product->id }})"
                                                data-px-id="{{ $product->id }}"
                                                data-px-name="{{ e($product->name) }}"
                                                data-px-price="{{ $regPrice }}"
                                                data-px-category="{{ e($categories_name->name ?? '') }}">
                                            <img src="{{ asset('images/like-1.png') }}" alt="">
                                        </button>
                                    @endif
                                @endif
                            </div>

                            @if($product->stock_status === 'outofstock')
                            <div class="stock-bx p-2">
                                <p class="fw-bold ls w m-0">Sold&nbsp;Out</p>
                            </div>
                            <div class="un-click"></div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="pagination-container py-4">
                    <div class="pagination-links">
                        {{ $products->links('livewire.custom-pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    // ---------- existing navigation handlers ----------
    $(document).ready(function () {
        $('.category, .categorys').click(function () {
            window.location = $(this).siblings('label').find('a').attr('href');
        });
    });

    function f_open() {
        document.getElementById("sile-filter-mobile").style.left = "0%";
    }

    function f_close() {
        document.getElementById("sile-filter-mobile").style.left = "-100%";
    }

    // ---------- META PIXEL ENHANCEMENTS (safe-guarded) ----------
    (function () {
        if (typeof fbq !== 'function') return;

        // Build batched contents from product cards currently rendered
        var cards = document.querySelectorAll('.pro-card');
        var contents = [];
        cards.forEach(function(card){
            var id = card.getAttribute('data-px-id');
            var name = card.getAttribute('data-px-name') || '';
            var price = parseFloat(card.getAttribute('data-px-price') || '0') || 0;
            var brand = card.getAttribute('data-px-brand') || '';
            var cat   = card.getAttribute('data-px-category') || '';

            contents.push({
                id: id,
                quantity: 1,
                item_price: price,
                content_name: name,          // included inside contents
                item_brand: brand,
                item_category: cat
            });
        });

        // ViewCategory (category page load)
        try {
            var categoryName = "{{ $categories_name->name ?? '' }}";
            fbq('trackCustom', 'ViewCategory', {
                content_name: categoryName,
                content_type: 'product_group',
                contents: contents,
                currency: 'INR'
            });
        } catch(e) {}

        // Batched ViewContent for all visible products (impressions)
        {{-- //commented this full bloack as view content is not necessary here
        
        try {
            if (contents.length) {
                fbq('track', 'ViewContent', {
                    content_name: "{{ $categories_name->name ?? '' }} - Grid",
                    content_type: 'product',
                    contents: contents,
                    currency: 'INR'
                });
            }
        } catch(e) {}*/
        
        --}}

        // Single-item ViewContent when user clicks image/name/variation
        function fireSingleViewContent(el) {
            var id = el.getAttribute('data-px-id');
            var name = el.getAttribute('data-px-name') || '';
            var price = parseFloat(el.getAttribute('data-px-price') || '0') || 0;
            var cat = el.getAttribute('data-px-category') || '';
            try {
                fbq('track', 'ViewContent', {
                    content_name: name,
                    content_type: 'product',
                    contents: [{
                        id: id,
                        quantity: 1,
                        item_price: price,
                        content_name: name,
                        item_category: cat
                    }],
                    value: price || 0,
                    currency: 'INR'
                });
            } catch(e) {}
        }

        document.querySelectorAll('.px-view-link').forEach(function(a){
            a.addEventListener('click', function(){ fireSingleViewContent(this); }, { passive: true });
        });
        document.querySelectorAll('.px-view-variation').forEach(function(a){
            a.addEventListener('click', function(){ fireSingleViewContent(this); }, { passive: true });
        });

        // AddToCart on click
        document.querySelectorAll('.px-add-to-cart').forEach(function(btn){
            btn.addEventListener('click', function(){
                var id = this.getAttribute('data-px-id');
                var name = this.getAttribute('data-px-name') || '';
                var price = parseFloat(this.getAttribute('data-px-price') || '0') || 0;
                var cat = this.getAttribute('data-px-category') || '';
                try {
                    fbq('track', 'AddToCart', {
                        content_name: name,
                        content_type: 'product',
                        contents: [{
                            id: id,
                            quantity: 1,
                            item_price: price,
                            content_name: name,
                            item_category: cat
                        }],
                        value: price || 0,
                        currency: 'INR'
                    });
                } catch(e) {}
            }, { passive: true });
        });

        // AddToWishlist on click
        document.querySelectorAll('.px-add-to-wishlist').forEach(function(btn){
            btn.addEventListener('click', function(){
                var id = this.getAttribute('data-px-id');
                var name = this.getAttribute('data-px-name') || '';
                var price = parseFloat(this.getAttribute('data-px-price') || '0') || 0;
                var cat = this.getAttribute('data-px-category') || '';
                try {
                    fbq('track', 'AddToWishlist', {
                        content_name: name,
                        content_type: 'product',
                        contents: [{
                            id: id,
                            quantity: 1,
                            item_price: price,
                            content_name: name,
                            item_category: cat
                        }],
                        value: price || 0,
                        currency: 'INR'
                    });
                } catch(e) {}
            }, { passive: true });
        });

    })();
</script>
@endpush
