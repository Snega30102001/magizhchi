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
        /* Pagination links */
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
        .active>.page-link,
        .page-link.active {
            z-index: 3;
            color: var(--bs-pagination-active_color);
            background-color: var(--c1) !important;
            border-color: var(--c1) !important;
        }

        /* ✅ Product name color fix */
        .pro-card .pro-txt .name,
        .pro-card .pro-txt .name a {
            color: #000 !important;
            text-decoration: none;
        }
    </style>

    <div class="container-fluid filter-mobile-box p-2">
        <button class="btn filter-open" onclick="toggleFilter(true)">
            <i class="fa-solid fa-filter"></i> Filter
        </button>
    </div>
    
    <div class="sile-filter-mobile" id="sile-filter-mobile">
        <div class="offcanvas-header p-3">
            <img src="{{ asset('images/magizhchi.png') }}" id="offcanvasNavbarLabel" class="logo" alt="">
            <button type="button" onclick="toggleFilter(false)" class="btn-close border-0 btn-close-white" aria-label="Close"></button>
        </div>
        <div class="filter-box pb-3">
            @if($categories->slug == 'baby-store')
                <div class="fil-bx-new w-100 border border-top-0 p-3">
                    <h5 class="border-bottom pb-2 c1 fw-bold">For Baby's Store</h5>
                    @foreach($categoryBaby as $category)
                        <div class="form-check">
                            <input class="form-check-input category" type="radio" name="flexRadioDefault" id="category-{{ $category->id }}" @if($category->slug === $categories->slug) checked @endif>
                            <label class="form-check-label small" for="category-{{ $category->id }}">
                                <a href="{{ route('shop.category', ['slug' => $category->slug]) }}" style="color: unset !important">{{ $category->name }}</a>
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif
            @if($categories->slug == 'mom-store')
                <div class="fil-bx-new w-100 border-top-0 p-3">
                    <h5 class="border-bottom pb-2 c1 fw-bold">For Mom's Store</h5>
                    @foreach($categoryMom as $category)
                        <div class="form-check">
                            <input class="form-check-input category" type="radio" name="flexRadioDefault" id="category-{{ $category->id }}" @if($category->slug === $categories->slug) checked @endif>
                            <label class="form-check-label small" for="category-{{ $category->id }}">
                                <a href="{{ route('shop.category', ['slug' => $category->slug]) }}" style="color: unset !important">{{ $category->name }}</a>
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif
            @if($categories->slug == 'gift-store')
                <div class="fil-bx-new w-100 border-top-0 p-3">
                    <h5 class="border-bottom pb-2 c1 fw-bold">For Gift's Store</h5>
                    @foreach($homeDecor as $category)
                        <div class="form-check">
                            <input class="form-check-input category" type="radio" name="flexRadioDefault" id="category-{{ $category->id }}" @if($category->slug === $categories->slug) checked @endif>
                            <label class="form-check-label small" for="category-{{ $category->id }}">
                                <a href="{{ route('shop.category', ['slug' => $category->slug]) }}" style="color: unset !important">{{ $category->name }}</a>
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="container-fluid mb-5 mt-md-5 top-2">
        <div class="row" style="position: relative;">
            <!-- Filter column -->
            <div class="col-lg-3 left-filter">
                <div class="filter-box py-3 border">
                    @if($categories->slug == 'baby-store')
                        <div class="fil-bx-new w-100 border-top-0 p-3">
                            <h5 class="border-bottom pb-2 c1 fw-bold">For Baby's Store</h5>
                            @foreach($categoryBaby as $category)
                                <div class="form-check">
                                    <input class="form-check-input category" type="radio" name="flexRadioMobileDefault" id="category-{{ $category->id }}" @if($category->slug === $categories->slug) checked @endif>
                                    <label class="form-check-label small" for="category-{{ $category->id }}">
                                        <a href="{{ route('shop.category', ['slug' => $category->slug]) }}" style="color: unset !important">{{ $category->name }}</a>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($categories->slug == 'mom-store')
                        <div class="fil-bx-new w-100 border-top-0 p-3">
                            <h5 class="border-bottom pb-2 c1 fw-bold">For Mom's Store</h5>
                            @foreach($categoryMom as $category)
                                <div class="form-check">
                                    <input class="form-check-input category" type="radio" name="flexRadioDefault" id="category-{{ $category->id }}" @if($category->slug === $categories->slug) checked @endif>
                                    <label class="form-check-label small" for="category-{{ $category->id }}">
                                        <a href="{{ route('shop.category', ['slug' => $category->slug]) }}" style="color: unset !important">{{ $category->name }}</a>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($categories->slug == 'gift-store')
                        <div class="fil-bx-new w-100 border-top-0 p-3">
                            <h5 class="border-bottom pb-2 c1 fw-bold">For Gift's Store</h5>
                            @foreach($homeDecor as $category)
                                <div class="form-check">
                                    <input class="form-check-input category" type="radio" name="flexRadioDefault" id="category-{{ $category->id }}" @if($category->slug === $categories->slug) checked @endif>
                                    <label class="form-check-label small" for="category-{{ $category->id }}">
                                        <a href="{{ route('shop.category', ['slug' => $category->slug]) }}" style="color: unset !important">{{ $category->name }}</a>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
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
                            $imagePath = '';
                            if (is_array($images) && count($images) > 0) {
                                $firstImage = reset($images);
                                $imagePath = asset('category/product/' . $firstImage);
                            }

                            // Precompute a numeric price for pixel (first price before comma; strip anything non-numeric)
                            $pixelPrice = (float) preg_replace('/[^\d.]/', '', explode(',', $product->regular_price)[0]);
                        @endphp

                        <div class="col-lg-4 col-6 p-1 p-lg-2">
                            <div class="pro-card">
                                <a href="{{ route('product.detail', ['slug' => $product->slug]) }}">
                                    <div class="pro-img-box">
                                        @if ($imagePath)
                                            <img src="{{ $imagePath }}" class="pro-img" loading="lazy"  alt="Product Image">
                                        @else
                                            <img src="" loading="lazy" alt="Upload image" class="pro-img">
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

                                    @if($product->sizes()->count() > 0)
                                        @if($product->sizes()->count() == 1 && $product->sizes()->first()->sizes == '')
                                            {{-- No action needed --}}
                                        @else
                                            <a href="{{ route('product.detail', ['slug' => $product->slug]) }}"
                                               class="btn pro-cart-btn mb-2"
                                               data-pid="{{ $product->id }}"
                                               data-pname="{{ e($product->name) }}"
                                               data-price="{{ $pixelPrice }}">
                                                <img src="{{ asset('images/select-size.png') }}" class="btn-gif" alt="">
                                                Select Variation
                                            </a>
                                        @endif
                                    @else
                                        @if(!Auth::user())
                                            <a href="#"
                                               wire:click.prevent="store({{ $product->id }},'{{ $product->name }}',{{ $product->regular_price }})"
                                               class="btn pro-cart-btn mb-2"
                                               data-pid="{{ $product->id }}"
                                               data-pname="{{ e($product->name) }}"
                                               data-price="{{ $pixelPrice }}">
                                                <img src="{{ asset('images/cart2.png') }}" class="btn-gif" alt="">
                                                Add To Cart
                                            </a>
                                        @else
                                            <a wire:click.prevent="addCart({{ $product->id }},'{{ $product->regular_price }}')"
                                               href="#"
                                               class="btn pro-cart-btn mb-2"
                                               data-pid="{{ $product->id }}"
                                               data-pname="{{ e($product->name) }}"
                                               data-price="{{ $pixelPrice }}">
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
                                            <button class="btn pro-like" wire:click="removeFromWishlist({{ $product->id }})">
                                                <img src="{{ asset('images/like-2.png') }}" alt="">
                                            </button>
                                        @else
                                            <button class="btn pro-like" wire:click="addToWishlist({{ $product->id }})">
                                                <img src="{{ asset('images/like-1.png') }}" alt="">
                                            </button>
                                        @endif
                                    @endif
                                </div>

                                @if($product->stock_status === 'outofstock')
                                    <div class="stock-bx p-2">
                                        <p class="fw-bold ls w m-0">Sold Out</p>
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

{{-- ========= META PIXEL (CATEGORY + CONTENT + ADDTOCART) ========= --}}
@php
    // Build a minimal safe payload for Meta Pixel
    $pixelCategoryName = $categories->name ?? '';
    $pixelProducts = $products->map(function($p) {
        $price = (float) preg_replace('/[^\d.]/', '', explode(',', $p->regular_price)[0] ?? '0');
        return [
            'id'    => $p->id,
            'name'  => $p->name,
            'sku'   => $p->sku ?? '',
            'price' => $price,
        ];
    })->values();
@endphp
<script>
    document.addEventListener('DOMContentLoaded', function () {
        try {
            if (typeof fbq !== 'undefined') {
                const categoryName = @json($pixelCategoryName);
                const products = @json($pixelProducts);

                // Custom: ViewCategory (once)
                fbq('trackCustom', 'ViewCategory', {
                    category_name: categoryName,
                    contents: products.map(p => ({
                        id: p.id,
                        name: p.name,
                        sku: p.sku,
                        item_price: p.price
                    })),
                    content_type: 'product_group'
                });

                // Standard: ViewContent (once with multiple items)
                const totalValue = products.reduce((sum, p) => sum + (Number(p.price) || 0), 0);
                fbq('track', 'ViewContent', {
                    content_ids: products.map(p => p.id),
                    contents: products.map(p => ({id: p.id, title: p.name, item_price: p.price})),
                    content_type: 'product_group',
                    value: totalValue,
                    currency: 'INR'
                });

                // AddToCart on button clicks (both "Add To Cart" and "Select Variation")
                $(document).on('click', '.pro-cart-btn', function () {
                    try {
                        const pid = $(this).data('pid');
                        const pname = $(this).data('pname');
                        const price = Number($(this).data('price')) || 0;

                        if (pid) {
                            fbq('track', 'AddToCart', {
                                content_ids: [pid],
                                content_name: pname,
                                content_type: 'product',
                                value: price,
                                currency: 'INR'
                            });
                        }
                    } catch (e) {
                        console.error('AddToCart pixel error:', e);
                    }
                });

                console.log('Meta Pixel: ViewCategory, ViewContent wired; AddToCart bound.');
            }
        } catch (e) {
            console.error('Meta Pixel block error:', e);
        }
    });
</script>
{{-- ========= /META PIXEL ========= --}}

<script>
    $(document).ready(function () {
        // Click on radio button navigates to the link
        $('.category').click(function () {
            window.location = $(this).siblings('label').find('a').attr('href');
        });
    });

    // Toggle filter visibility
    function toggleFilter(open) {
        document.getElementById("sile-filter-mobile").style.left = open ? "0%" : "-110%";
    }

    // Bootstrap validation
    (() => {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })();
</script>
@endpush
