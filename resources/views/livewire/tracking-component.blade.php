<div>
    <div class="container mb-5 mt-5">
        <div class="row">
            <!-- search bar -->
            <div class="col-12 mb-3"><div class=" d-flex justify-content-center align-items-center">
            <form action="" class="home-search">
                    <div class="input-group hero-input ">
                      <input type="search" wire:model="searchTerm" class="form-control rounded" placeholder="Search here" aria-label="Search" aria-describedby="search-addon" />
                      <button type="button btn-success" class="btn ms-3" ><i class="fa-solid fa-magnifying-glass nav-i  me-2" ></i> <span class="d-none d-lg-block" >search</span></button>
                    </div>
            </form>
            </div></div>

        </div>
    </div>

    <!-- new Design -->

    
    @forelse ($orders_tacking as $order)
    <div class="container mb-3 mt-5">
    <div class="row">
        
        <!-- track order -->
        <div class="col-12">
            <div class="track-main border ">
                <div class="row p-4 p-lg-5">

                    <div class="col-lg-3 p-0">

                        <div class="track-box ">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="track-line"></div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    Order Received
                                </p>
                               
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3 p-0">

                    @if($order->delivery_status==='In Transit')
                        <div class="track-box ">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="track-line"></div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    In Process
                                </p>
                               
                            </div>
                        </div>
                    @elseif($order->delivery_status==='Out For Delivery')
                        <div class="track-box ">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="track-line"></div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    In Process
                                </p>
                               
                            </div>
                        </div>
                    @elseif($order->delivery_status==='Delivered')
                        <div class="track-box ">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="track-line"></div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    In Process
                                </p>
                               
                            </div>
                        </div>
                    @else
                        <div class="track-box before-reach">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-shop"></i>
                                </div>
                                <div class="track-line"></div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    In Process
                                </p>
                               
                            </div>
                        </div>
                    @endif

                    </div>


                    <div class="col-lg-3 p-0">
                    @if($order->delivery_status==='Out For Delivery')
                        <div class="track-box">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="track-line"></div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    Out For Delivery
                                </p>
                               
                            </div>
                        </div>
                    @elseif($order->delivery_status==='Delivered')
                        <div class="track-box">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="track-line"></div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    Out For Delivery
                                </p>
                               
                            </div>
                        </div>
                    @else
                        <div class="track-box before-reach">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </div>
                                <div class="track-line"></div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    Out For Delivery
                                </p>
                               
                            </div>
                        </div>
                    @endif

                    </div>

                    <div class="col-lg-3 p-0">
                    @if($order->delivery_status==='Delivered')
                        <div class="track-box">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    Delivered Succesfully
                                </p>
                               
                            </div>
                        </div>
                    @else
                        <div class="track-box before-reach">
                            <div class="track-icon-bx">
                                <div class="track-icon">
                                    <i class="fa-solid fa-truck-ramp-box"></i>
                                </div>
                            </div>
                            <div class="track-txt mt-2 mt-lg-3">
                                <p class="track-head mt-lg-3 mb-1">
                                    Delivered Succesfully
                                </p>
                               
                            </div>
                        </div>
                    @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@empty
           
@endforelse

    <!-- new design end -->
    <div class="container pt-0 p-4 p-lg-3 mb-5">
    <div class="row px-3 px-lg-0 justify-content-center">

        @forelse ($orders as $order)
        <div class="col-md-6">
                <div class="col-lg-12 col-md-12 ">
                        <div class="ordeer-bx-2 p-3 ">
        
                            <div class="row mb-3 align-items-center border-bottom pb-2">
                                <p class=" col-6 mb-0 small"><span>Order</span> <span>#{{$order->order_id}}</span></p>
                                <!-- <p class="col-6 mb-0 text-end small">16 APR 2024</p> -->
                            </div>
            
                            <div class="row">
                                <div class="col-4">
                                    @if (!empty($order->image))
                                        @php
                                            $images = json_decode($order->image);
                                            $firstImage = array_slice($images, 0, 1);
                                        @endphp

                                        <img src="{{ asset('category/product/' . $firstImage[0]) }}" class="order-new-img-2" alt="">
                                    @endif
                                </div>
                                <div class="col-8 ps-3">
                                    <h6 class="order-head fw-medium">{{$order->product_title}}</h6>
                                    <p class="mb-1 small">Color: <span>{{$order->colour}}</span></p>
                                    <p class="mb-1 small">Material: <span>{{$order->material}}</span></p>
                                    <p class="mb-1 small">Qty: <span>{{$order->quantity}}</span></p>
                                    @if( $order->size != '')
                                    <p class="mb-1 small">Size: <span>{{$order->size}}</span></p>
                                    @endif
                                    <h5 class="mb-0 fw-bold mt-3 text-success">₹ {{$order->price}}</h5>
                                </div>
                            </div>
    
                            <div class="row mt-3 border-top border-bottom pt-3 pb-3 pb-lg-0 align-items-center">
                                <div class="col-6">
                                      @if($order->delivery_status === 'processing')
                                      <div class="order-status deleverd-status p-2 col-12 ">
                                        <p class="m-0">
                                          <i class="fa-solid fa-truck-fast"></i>
                                          Undelivered
                                        </p>
                                      </div>
                                    @else
                                    <div class="order-status deleverd-status p-2 col-12">
                                        <p class="m-0">
                                        <i class="fa-solid fa-truck-fast"></i>
                                        Delivered
                                        </p>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-6">
                                    <p class="small mb-1 text-end"><span>{{$order->created_at->format('d M Y')}}</span> <span>{{$order->created_at->format('h:i A')}}</span></p>
                                    <!-- <p class="small text-end"><span>Traking ID:</span> <span>#{{$order->tracking_id}}</span></p> -->
                                </div>
                            </div>
            
                        </div>
                </div>
            </div>
        @empty
            <div class="col-12 p-5 border-bottom text-center">
                No orders available. Your Order ID is in your order placed mail. Please check.
            </div>
        @endforelse

    </div>
</div>

</div>