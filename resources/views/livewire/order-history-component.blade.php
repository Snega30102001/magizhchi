<div style="min-height:60vh !important">
<style>
    .active>.page-link, .page-link.active {
        z-index: 3;
        color: var(--bs-pagination-active-color);
        background-color: #800000;
        border-color: #800000;
    }
    .page-link {
        color: #000;
    }
</style>

@if(!Auth::check())
    <div class="py-5">
        <div class="d-flex justify-content-center align-items-center">
            <img src="{{ asset('images/shopping-basket.png') }}" alt="Your cart is empty" class="img-fluid">
        </div>
        <h4 class="text-center fw-bold">You are not logged in.</h4>
        <p class="text-center">Please log in to view your orders.</p>
        <p class="text-center">
            <a href="https://magizhchi.co.in/login" class="btn btn-sm btn-success text-uppercase"><strong>Log In</strong></a>
        </p>
    </div>
@else
    <div class="container mb-5 mt-5 px-4 px-lg-0">
        <div class="row">
            <!-- oreder itemsm card -->
            @php
                $sortedOrders = $orders->sortByDesc('created_at');
            @endphp

            @forelse($sortedOrders as $order)
                <div class="col-lg-4 col-md-6 p-2">
                    <a href="{{ url('order-info/'.$order->id) }}">
                        <div class="order-item-bx p-3 ">

                            <div class="row mb-3 align-items-center pb-2">
                                @if($order->tracking_id == '')
                                    <p class="col-12 mb-0 small pb-3 text-center text-danger">Note: Tracking Id will be updated soon!</p>
                                @endif
                                <p class=" col-6 mb-0 small"><span>Tracking ID</span> <span>#{{ $order->tracking_id }}</span></p>
                                <p class="col-6 mb-0 text-end small">{{ $order->created_at->format('d M Y') }}</p>
                            </div>

                            <div class="row mb-3 align-items-center border-bottom">
                                <h6 class="fw-bold text-center pt-2">Total Price: {{ $order->total_cost }}</h6>
                            </div>

                            <div class="row">
                                <div class="col-4">
                                    @php
                                        $rawImage = $order->image ?? null;
                                        $firstImage = null;

                                        // $order->image can be:
                                        // 1) JSON string: ["a.jpg","b.jpg"]
                                        // 2) Single filename: "a.jpg"
                                        // 3) null
                                        if (is_string($rawImage) && $rawImage !== '') {
                                            $decoded = json_decode($rawImage, true);

                                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                                $firstImage = $decoded[0] ?? null;
                                            } else {
                                                $firstImage = $rawImage;
                                            }
                                        } elseif (is_array($rawImage)) {
                                            $firstImage = $rawImage[0] ?? null;
                                        }

                                        $imgUrl = $firstImage ? asset('category/product/' . ltrim($firstImage, '/')) : null;
                                    @endphp

                                    @if($imgUrl)
                                        <img src="{{ $imgUrl }}" class="order-new-img" alt="">
                                    @endif
                                </div>

                                <div class="col-8 ps-3">
                                    <h6 class="order-head fw-medium">{{ $order->product_title }}</h6>

                                    {{-- FIX: field name is "colour" in your DB/code --}}
                                    <p class="mb-1 small">Color: <span>{{ $order->colour }}</span></p>

                                    <p class="mb-1 small">Size: <span>{{ $order->size }}</span></p>
                                    <p class="mb-1 small">Qty: <span>{{ $order->quantity }}</span></p>

                                    <div class="order-status p-1 col-9 col-lg-8 mt-2">
                                        <p class="m-0">
                                            <i class="fa-solid fa-truck-fast"></i>
                                            More Details..
                                        </p>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </a>
                </div>

            @empty
                <div class="py-5">
                    <div class="d-flex justify-content-center align-items-center">
                        <img src="{{ asset('images/shopping-basket.png') }}" alt="Your cart is empty" class="img-fluid">
                    </div>
                    <h4 class="text-center fw-bold">Your order history is empty.</h4>
                    <p class="text-center">There is nothing in your order history. Let’s add some items.</p>
                    <p class="text-center">
                        <a href="{{ url('/') }}" class="btn btn-sm btn-success text-uppercase"><strong>Continue Shopping</strong></a>
                    </p>
                </div>
           @endforelse

        </div>
    </div>
@endif
</div>
