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

        .active>.page-link,
        .page-link.active {
            z-index: 3;
            color: var(--bs-pagination-active-color);
            background-color: var(--c1) !important;
            border-color: var(--c1) !important;
        }
    </style>

    <?php
        use App\Models\Wishlist;
        $cartsCount = Auth::check() ? Wishlist::where('user_id', auth()->user()->id)->sum('qty') : 0;
    ?>

    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    <!-- nav end -->

    @if (!Auth::check())
        <div class="py-5">
            <div class="d-flex justify-content-center align-items-center">
                <img src="{{ asset('images/magizhchi-wishlist.png') }}" alt="Your cart is empty" class="img-fluid">
            </div>
            <h3 class="text-center fw-bold">You are not logged in.</h3>
            <p class="text-center">Please log in to view your cart.</p>
            <p class="text-center">
                <a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop" class="btn btn-sm btn-success text-uppercase">
                    <strong>Log In</strong>
                </a>
            </p>
        </div>
    @elseif ($cartsCount == 0)
        <div class="py-5">
            <div class="d-flex justify-content-center align-items-center">
                <img src="{{ asset('images/magizhchi-wishlist.png') }}" alt="Your wishlist is empty" class="img-fluid">
            </div>
            <h3 class="text-center fw-bold">Your wishlist is empty.</h3>
            <p class="text-center">There is nothing in your wishlist. Let’s add some items.</p>
            <p class="text-center">
                <a href="{{ url('/') }}" class="btn btn-sm btn-success text-uppercase">
                    <strong>Continue Shopping</strong>
                </a>
            </p>
        </div>
    @else
        <div class="container-fluid mb-5 mt-md-5 top-2">
            <div class="txt-head col-12 mb-3">
                <img src="{{ asset('images/txt-ribben-left.png') }}" class="tx-rib-img" alt="">
                <h3 class="c2 heading mx-2">WISHLIST PRODUCTS</h3>
                <img src="{{ asset('images/txt-ribben-right.png') }}" class="tx-rib-img" alt="">
            </div>

            <div class="row pt-3" style="position: relative;">
                <!-- content column -->
                <div class="col-lg-12 right-content">
                    <div class="all-items row px-lg-3 mx-0">
                        @foreach ($wishlists as $product)
                            @php
                                $images = !empty($product->image) ? json_decode($product->image, true) : [];
                                $imagePath = '';
                                if (is_array($images) && count($images) > 0) {
                                    $firstImage = reset($images);
                                    $imagePath = asset('category/product/' . $firstImage);
                                }
                            @endphp

                            <div class="col-lg-4 col-xl-3 col-6 p-1 p-lg-2">
                                <div class="pro-card">
                                    <a href="{{ route('product.detail', ['slug' => $product->slug]) }}">
                                        <div class="pro-img-box">
                                            @if ($imagePath)
                                                <img src="{{ $imagePath }}" class="pro-img" alt="Product Image">
                                            @else
                                                <img src="{{ asset('images/placeholder.png') }}" class="pro-img" alt="Default Product Image">
                                            @endif
                                        </div>
                                    </a>
                                    <div class="pro-txt p-2 p-lg-3">
                                        <h5 class="name">{{ $product->name }}</h5>
                                        <p class="price ls fw-bold mt-2 mb-3">
                                            @if ($product->discount != '0')
                                                <span class="text-danger text-decoration-line-through">
                                                    ₹ {{ strtoupper(explode(',', $product->full_price)[0]) }}
                                                </span>
                                            @endif
                                            ₹ {{ strtoupper(explode(',', $product->regular_price)[0]) }}
                                            <span class="text-success fw-bold small">
                                                @if ($product->discount != '0'){{ $product->discount }}% OFF @endif
                                            </span>
                                        </p>
                                        <a href="{{ route('product.detail', ['slug' => $product->slug]) }}" class="btn pro-cart-btn mb-2">
                                            <img src="{{ asset('images/select-size.png') }}" class="btn-gif" alt="">
                                            View Products
                                        </a>
                                        <button class="btn pro-like" wire:click="removeFromWishlist({{ $product->id }})">
                                            <img src="{{ asset('images/like-2.png') }}" alt="Remove from Wishlist">
                                        </button>
                                    </div>

                                    @if ($product->stock_status === 'outofstock')
                                        <div class="stock-bx p-2">
                                            <p class="fw-bold ls w m-0">Sold Out</p>
                                        </div>
                                        <div class="un-click"></div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {
        // Click on the radio button will navigate to the associated anchor link
        $('.category').click(function() {
            window.location = $(this).siblings('label').find('a').attr('href');
        });
    });

    function f_open() {
        document.getElementById("sile-filter-mobile").style.left = "0%";
    }

    function f_close() {
        document.getElementById("sile-filter-mobile").style.left = "-110%";
    }
</script>
@endpush
