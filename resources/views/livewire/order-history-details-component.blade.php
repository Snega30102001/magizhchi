<div>
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
    <div class="container-fluid py-5 px-2 px-lg-0 bg-f6">
        <div class="container">
            <!-- <p class="border-bottom pb-2 mb-3"><span>Order</span> <span>#100221</span></p> -->
            <div class="row">
                <div class="col-md-6">
                    <div class="col-lg-12 col-md-12">
                        <div class="ordeer-bx-2 p-3">
                            <div class="row mb-3 align-items-center pb-2">
                                @if(empty($order->tracking_id))
                                    <p class="col-12 mb-0 small pb-3 border-bottom text-center text-danger">Note: Tracking Id will be updated soon!</p>
                                @endif
                                <p class="col-md-6 col-12 mb-0 small"><span>Order#</span> <span>{{$order->order_id}}</span></p>
                                <p class="col-md-6 col-12 mb-0 small"><span>Tracking ID#</span> <span>{{$order->tracking_id}}</span></p>
                            </div>

                            <div class="row mb-3 align-items-center border-bottom pb-2">
                                <h6 class="fw-bold text-center pt-2">Total Price: {{ $order->total_cost }}</h6>
                            </div>

                            @php
                                use App\Models\Order;

                                $orders_info = Order::where('order_id', $order->order_id)->get();
                            @endphp

                            @foreach($orders_info as $orders)
                                <div class="row  border-bottom py-2">
                                    <div class="col-4">
                                        @if (!empty($orders->image))
                                            @php
                                                $images = json_decode($orders->image);
                                                $firstImage = array_slice($images, 0, 1);
                                            @endphp

                                            @if (!empty($firstImage))
                                                <img src="{{ asset('category/product/' . $firstImage[0]) }}" class="order-new-img-2" alt="">
                                            @endif
                                        @endif
                                    </div>
                                    <div class="col-8 ps-3">
                                        <h6 class="order-head fw-medium">{{$orders->product_title}}</h6>
                                        <p class="mb-1 small">Color: <span>{{$orders->colour}}</span></p>
                                        <p class="mb-1 small">Qty: <span>{{$orders->quantity}}</span></p>
                                        @if(!empty($orders->size))
                                            <p class="mb-1 small">Size: <span>{{$orders->size}}</span></p>
                                        @endif
                                        <p class="pt-3 mb-1 small"><strong>Courier Link: <span><a href="{{$orders->courier}}" target="_blank">{{$orders->courier}}</a></span></strong></p>
                                        <h5 class="mb-0 fw-bold mt-3 text-success"> Price : ₹{{$orders->price}}</h5>
                                    </div>
                                </div>
                            @endforeach

                            <div class="row mt-3 border-top border-bottom pt-3 pb-3 pb-lg-0 align-items-center">
                                <div class="col-6">
                                    <div class="order-status deleverd-status p-2 col-12">
                                        <p class="m-0">
                                            <i class="fa-solid fa-truck-fast"></i>
                                            {{$order->delivery_status ?? $order->order_response}}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <p class="small mb-1 text-end">
                                        <span>{{$order->created_at->format('d M Y')}}</span>
                                        <span>{{$order->created_at->format('h:i A')}}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 p-lg-2 mt-3 mt-lg-0">
                    <div class="col-12 bg-w p-3 mb-3">
                        <div class="col-12">
                            <p class="fw-medium mb-2">Shipping Details</p>
                            <p class="small fw-bold text-success mb-1">
                                {{$order->name}}
                            </p>
                            <p class="small mb-0">
                                {{ $order->billing_address ?? $order->address }},<br>
                                {{ $order->city_name ?? $order->city }},<br>
                                {{ $order->state }}, {{ $order->pincode }}.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 bg-w p-3">
                        <p class="fw-bold mb-2 c1">Payment Method</p>
                        <p class="mb-0 fw-bold border-bottom pb-2">
                            <span class="ms-1">
                                <img src="{{ asset('images/phone-pay.png') }}" width="100" height="40" alt="">
                            </span>
                        </p>
                        <p class="fw-bold mb-2 text-success mt-3">Contact Number</p>
                        <p class="mb-0 fw-bold">
                            <span>Phone:</span>
                            <span class="ms-2">{{$order->phone ?? $order->phoneno}}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
