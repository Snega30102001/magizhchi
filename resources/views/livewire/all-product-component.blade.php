<div>
    @once
    <style>
        .form-check-input:checked { background-color: #e72e77; border-color: #e72e77; }
        .a { background-color: var(--c1) !important; color: #fff !important; }
        .pagination-container { display:flex; justify-content:center; align-items:center; margin-top:20px; }
        .pagination-links { list-style:none; display:flex; gap:8px; }
        .pagination-link { display:inline-block; padding:8px 12px; border:1px solid #ccc; background:#fff; color:#333; text-decoration:none; transition: background-color .2s ease, color .2s ease; }
        .pagination-link:hover { background:#333; color:#fff; }
        .active>.page-link, .page-link.active { z-index:3; color:var(--bs-pagination-active_color); background-color:var(--c1) !important; border-color:var(--c1) !important; }
        /* small CLS win for product image boxes */
        .pro-img-box { aspect-ratio: 1/1; overflow:hidden; }
        .pro-img { width:100%; height:100%; object-fit:cover; display:block; }
        .filter-mobile-box .btn.filter-open { display:inline-flex; align-items:center; gap:.5rem; }
        .sile-filter-mobile { position:fixed; top:0; left:-110%; width:80%; max-width:360px; height:100%; background:#fff; z-index:1050; transition:left .2s ease; overflow:auto; }
        .sile-filter-mobile.open { left:0; }
    </style>
    @endonce

    @php
        // ONE wishlist query instead of N
        $userId = Auth::id();
        $wishlistIds = $userId
            ? \App\Models\Wishlist::where('user_id', $userId)->pluck('product_id')->all()
            : [];
    @endphp

    <div class="container-fluid filter-mobile-box p-2">
        <button class="btn filter-open" type="button" onclick="f_open()">
            <i class="fa-solid fa-filter" aria-hidden="true"></i> <span>Filter</span>
        </button>
    </div>

    <div class="sile-filter-mobile" id="sile-filter-mobile" aria-hidden="true">
        <div class="offcanvas-header p-3">
            <img src="{{ asset('images/magizhchi.png') }}" id="offcanvasNavbarLabel" class="logo" alt="Magizhchi logo" loading="lazy" decoding="async">
            <button type="button" onclick="f_close()" class="btn-close border-0 btn-close-white" aria-label="Close"></button>
        </div>

        <div class="filter-box pb-3">
            <div class="fil-bx-new w-100 border border-top-0 p-3">
                <h5 class="border-bottom pb-2 c1 fw-bold">For Baby</h5>
                @foreach($category_baby as $category)
                    <div class="form-check">
                        <input class="form-check-input category" type="radio" name="category_baby"
                               id="category_baby_{{ $category->id }}"
                               data-href="{{ route('shop.category', ['slug' => $category->slug]) }}"
                               onchange="location.href=this.dataset.href">
                        <label class="form-check-label small" for="category_baby_{{ $category->id }}">{{ $category->name }}</label>
                    </div>
                @endforeach
            </div>

            <div class="fil-bx-new w-100 border-bottom border-top-0 p-3">
                <h5 class="border-bottom pb-2 c1 fw-bold">For Moms</h5>
                @foreach($category_mom as $category)
                    <div class="form-check">
                        <input class="form-check-input category" type="radio" name="category_moms"
                               id="category_moms_{{ $category->id }}"
                               data-href="{{ route('shop.category', ['slug' => $category->slug]) }}"
                               onchange="location.href=this.dataset.href">
                        <label class="form-check-label small" for="category_moms_{{ $category->id }}">{{ $category->name }}</label>
                    </div>
                @endforeach
            </div>

            <div class="fil-bx-new w-100 border-bottom border-top-0 p-3">
                <h5 class="border-bottom pb-2 c1 fw-bold">Home Decors</h5>
                @foreach($home_decor as $category)
                    <div class="form-check">
                        <input class="form-check-input category" type="radio" name="home_decor"
                               id="home_decor_{{ $category->id }}"
                               data-href="{{ route('shop.category', ['slug' => $category->slug]) }}"
                               onchange="location.href=this.dataset.href">
                        <label class="form-check-label small" for="home_decor_{{ $category->id }}">{{ $category->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-fluid mb-5 mt-md-5 top-2">
        <div class="row" style="position: relative;">
            <!-- filter column -->
            <div class="col-lg-3 left-filter">
                <div class="filter-box py-3 border">
                    <div class="fil-bx-new w-100 border-bottom border-top-0 p-3">
                        <h5 class="border-bottom pb-2 c1 fw-bold">For Baby</h5>
                        @foreach($category_baby as $category)
                            <div class="form-check">
                                <input class="form-check-input category" type="radio" name="category_babys"
                                       id="category_babys_{{ $category->id }}"
                                       data-href="{{ route('shop.category', ['slug' => $category->slug]) }}"
                                       onchange="location.href=this.dataset.href">
                                <label class="form-check-label small" for="category_babys_{{ $category->id }}">{{ $category->name }}</label>
                            </div>
                        @endforeach
                    </div>

                    <div class="fil-bx-new w-100 border-bottom border-top-0 p-3">
                        <h5 class="border-bottom pb-2 c1 fw-bold">For Moms</h5>
                        @foreach($category_mom as $category)
                            <div class="form-check">
                                <input class="form-check-input category" type="radio" name="category_mom"
                                       id="category_mom_{{ $category->id }}"
                                       data-href="{{ route('shop.category', ['slug' => $category->slug]) }}"
                                       onchange="location.href=this.dataset.href">
                                <label class="form-check-label small" for="category_mom_{{ $category->id }}">{{ $category->name }}</label>
                            </div>
                        @endforeach
                    </div>

                    <div class="fil-bx-new w-100 border-bottom border-top-0 p-3">
                        <h5 class="border-bottom pb-2 c1 fw-bold">Home Decors</h5>
                        @foreach($home_decor as $category)
                            <div class="form-check">
                                <input class="form-check-input category" type="radio" name="home_decors"
                                       id="home_decors_{{ $category->id }}"
                                       data-href="{{ route('shop.category', ['slug' => $category->slug]) }}"
                                       onchange="location.href=this.dataset.href">
                                <label class="form-check-label small" for="home_decors_{{ $category->id }}">{{ $category->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- content column -->
            <div class="col-lg-9 right-content">
                <div class="all-items row px-lg-3 mx-0">
                    @foreach($products as $product)
                        @php
                            // Avoid N calls to sizes(): use relation once; Livewire component should eager-load if possible
                            $sizes = $product->sizes ?? collect();
                            $sizesCount = $sizes->count();
                            $firstSize  = $sizesCount ? ($sizes->first()->sizes ?? '') : '';

                            // Image (first from JSON)
                            $images    = !empty($product->image) ? json_decode($product->image, true) : [];
                            $imagePath = (is_array($images) && count($images) > 0)
                                ? asset('category/product/' . reset($images))
                                : null;

                            $inWishlist = in_array($product->id, $wishlistIds, true);
                            $userLogged = (bool) $userId;
                        @endphp

                        <div class="col-lg-4 col-6 p-1 p-lg-2">
                            <div class="pro-card">
                                <a href="{{ route('product.detail', ['slug' => $product->slug]) }}">
                                    <div class="pro-img-box">
                                        @if ($imagePath)
                                            <img src="{{ $imagePath }}" class="pro-img"
                                                 alt="{{ $product->name }}"
                                                 loading="lazy" decoding="async" />
                                        @else
                                            <img src="{{ asset('images/placeholder.png') }}" class="pro-img"
                                                 alt="No image" loading="lazy" decoding="async" />
                                        @endif
                                    </div>
                                </a>

                                <div class="pro-txt p-2 p-lg-3">
                                    <h5 class="name">{{ $product->name }}</h5>

                                    <p class="price ls fw-bold mt-2 mb-3">
                                        @if($product->discount != '0')
                                            <span class="text-danger text-decoration-line-through">
                                                ₹ {{ strtoupper(explode(',', $product->full_price)[0]) }}
                                            </span>
                                        @endif
                                        ₹ {{ strtoupper(explode(',', $product->regular_price)[0]) }}
                                        <span class="text-success fw-bold small">
                                            @if($product->discount != '0'){{ $product->discount }}% OFF @endif
                                        </span>
                                    </p>

                                    @if($sizesCount > 0 && !($sizesCount === 1 && $firstSize === ''))
                                        <a href="{{ route('product.detail', ['slug' => $product->slug]) }}" class="btn pro-cart-btn mb-2">
                                            <img src="{{ asset('images/select-size.png') }}" class="btn-gif" alt="" loading="lazy" decoding="async">
                                            Select Variation
                                        </a>
                                    @else
                                        @if(!$userLogged)
                                            <a href="#"
                                               wire:click.prevent="store({{ $product->id }},'{{ addslashes($product->name) }}',{{ $product->regular_price }})"
                                               class="btn pro-cart-btn mb-2">
                                                <img src="{{ asset('images/cart2.png') }}" class="btn-gif" alt="" loading="lazy" decoding="async">
                                                Add To Cart
                                            </a>
                                        @else
                                            <a href="#"
                                               wire:click.prevent="addCart({{ $product->id }},'{{ $product->regular_price }}')"
                                               class="btn pro-cart-btn mb-2">
                                                <img src="{{ asset('images/cart2.png') }}" class="btn-gif" alt="" loading="lazy" decoding="async">
                                                Add To Cart
                                            </a>
                                        @endif
                                    @endif

                                    @if(!$userLogged)
                                        <button class="btn pro-like" data-bs-toggle="modal" data-bs-target="#staticBackdrop" type="button" aria-label="Open login">
                                            <img src="{{ asset('images/like-1.png') }}" alt="" loading="lazy" decoding="async">
                                        </button>
                                    @else
                                        @if($inWishlist)
                                            <button class="btn pro-like" wire:click="removeFromWishlist({{ $product->id }})" type="button" aria-label="Remove from wishlist">
                                                <img src="{{ asset('images/like-2.png') }}" alt="" loading="lazy" decoding="async">
                                            </button>
                                        @else
                                            <button class="btn pro-like" wire:click="addToWishlist({{ $product->id }})" type="button" aria-label="Add to wishlist">
                                                <img src="{{ asset('images/like-1.png') }}" alt="" loading="lazy" decoding="async">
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

@once
@push('scripts')
<script>
    // simple, no-jQuery: slide-in mobile filter
    function f_open(){ document.getElementById('sile-filter-mobile').classList.add('open'); }
    function f_close(){ document.getElementById('sile-filter-mobile').classList.remove('open'); }
    // accessibility
    (function(){
        const panel = document.getElementById('sile-filter-mobile');
        if(!panel) return;
        panel.addEventListener('transitionend', () => {
            panel.setAttribute('aria-hidden', panel.classList.contains('open') ? 'false' : 'true');
        });
    })();
</script>
@endpush
@endonce
