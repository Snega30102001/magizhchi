<div style="min-height:80vh !important">
    {{-- Be like water. --}}
    <div class="container-fluid mob-bg pt-5 px-0 height-full d-flex flex-column justify-content-end d-lg-block">
        <div class="container in-div d-flex flex-column justify-content-between d-lg-block px-0">
          <!-- profile image -->
          <div class="col-12 d-flex flex-column align-items-center">
              <div class="profile-new mb-4">
                  <h2 class="fw-bold text-white mb-0">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</h2>
              </div>
              <div class="h5 fw-medium fs-2">{{auth()->user()->name}}</div>
          </div>

          <div class="d-flex justify-content-center align-items-center">
            <div class="w-50 d-lg-flex d-none col-12 px-4 justify-content-center align-items-center mt-4 under-profile py-5 py-lg-0 mb-lg-5">
                <div class="row">
        
                    <!-- my order -->
                    <div class="col-12 mt-3">
                        <a href="{{route('order_history')}}">
                            <div class="bo-bot pb-3 border-last">
                                <div class="option-div ">
                                    <h5 class="mb-0 d-flex align-items-center head-option">
                                        <div class="me-2 outer-icon"><i class="fa-regular fa-clipboard "></i></div>
                                        <span class="px-2">Track Order</span>
                                    </h5>
                                    <h5 class="mb-0 head-option ms-lg-4">
                                        <i class="fa-solid fa-angle-right"></i>
                                    </h5>
                                </div>
                                <p class="d-none d-lg-block mb-0 text-dark mt-2">View, modify and track orders</p>
                            </div>
                        </a>
                    </div>
        
                    <!-- address -->
                    <div class="col-12 mt-3">
                        <a href="{{route('address')}}">
                            <div class="bo-bot pb-3 border-last">
                                <div class="option-div ">
                                    <h5 class="mb-0 d-flex align-items-center head-option">
                                        <div class="me-2 outer-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                                        <span class="px-2">Address</span>
                                    </h5>
                                    <h5 class="mb-0 head-option ms-lg-4">
                                        <i class="fa-solid fa-angle-right"></i>
                                    </h5>
                                </div>
                                <p class="d-none d-lg-block mb-0 text-dark mt-2">Edit, add or remove addresses</p>
                            </div>
                        </a>
                    </div>
        
                    <!-- profile -->
                    <div class="col-12 mt-3">
                        <a href="{{route('profile_info')}}">
                            <div class="bo-bot pb-3 border-last">
                                <div class="option-div">
                                    <h5 class="mb-0 d-flex align-items-center head-option">
                                        <div class="me-2 outer-icon"><i class="fa-solid fa-user"></i></div>
                                        <span class="px-2">Profile</span>
                                    </h5>
                                    <h5 class="mb-0 head-option ms-lg-4">
                                        <i class="fa-solid fa-angle-right"></i>
                                    </h5>
                                </div>
                                <p class="d-none d-lg-block mb-0 text-dark mt-2">Edit personal info, change password</p>
                            </div>
                        </a>
                    </div>
        
                    <!-- Wishlist -->
                    <div class="col-12 mt-3">
                        <a href="{{route('product.wishlist')}}">
                            <div class="bo-bot pb-3">
                                <div class="option-div">
                                    <h5 class="mb-0 d-flex align-items-center head-option">
                                        <div class="me-2 outer-icon"><i class="fa-solid fa-heart"></i></div>
                                        <span class="px-2">Wishlist</span>
                                    </h5>
                                    <h5 class="mb-0 head-option ms-lg-4">
                                        <i class="fa-solid fa-angle-right"></i>
                                    </h5>
                                </div>
                                <p class="d-none d-lg-block mb-0 text-dark mt-2">Edit personal info, change password</p>
                            </div>
                        </a>
                    </div>
        
                    <div class="col-12 d-flex justify-content-center p-3 mt-3">
                        
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn cart-check-out btn-lg btn-block">
                        LOGOUT
                        </a>
                    </div>
        
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>	
        
                </div>
            </div>
          </div>

          <div class="d-lg-none col-12 px-4 mt-4 under-profile py-5 py-lg-0 mb-lg-5">
              <div class="row">
      
                <!-- my order -->
                  <div class="col-lg-4 px-lg-4">
                      <a href="{{route('order_history')}}">
                          <div class="bo-bot pb-3 border-last">
                              <div class="option-div ">
                                  <h5 class="mb-0 d-flex align-items-center head-option">
                                      <div class="me-2 outer-icon"><i class="fa-regular fa-clipboard "></i></div>
                                      <span class="px-2">Track Order</span>
                                  </h5>
                                  <h5 class="mb-0 head-option ms-lg-4">
                                      <i class="fa-solid fa-angle-right"></i>
                                  </h5>
                              </div>
                              <p class="d-none d-lg-block mb-0 text-dark mt-2">View, modify and track orders</p>
                          </div>
                      </a>
                  </div>
      
                  <!-- address -->
                  <div class="col-lg-4 px-lg-4 mt-3 mt-lg-0">
                      <a href="{{route('address')}}">
                          <div class="bo-bot pb-3 border-last">
                              <div class="option-div ">
                                  <h5 class="mb-0 d-flex align-items-center head-option">
                                      <div class="me-2 outer-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                                      <span class="px-2">Address</span>
                                  </h5>
                                  <h5 class="mb-0 head-option ms-lg-4">
                                      <i class="fa-solid fa-angle-right"></i>
                                  </h5>
                              </div>
                              <p class="d-none d-lg-block mb-0 text-dark mt-2">Edit, add or remove addresses</p>
                          </div>
                      </a>
                  </div>
      
                  <!-- profile -->
                  <div class="col-lg-4 px-lg-4 mt-3 mt-lg-0">
                      <a href="{{route('profile_info')}}">
                          <div class="bo-bot pb-3 border-last">
                              <div class="option-div">
                                  <h5 class="mb-0 d-flex align-items-center head-option">
                                      <div class="me-2 outer-icon"><i class="fa-solid fa-user"></i></div>
                                      <span class="px-2">Profile</span>
                                  </h5>
                                  <h5 class="mb-0 head-option ms-lg-4">
                                      <i class="fa-solid fa-angle-right"></i>
                                  </h5>
                              </div>
                              <p class="d-none d-lg-block mb-0 text-dark mt-2">Edit personal info, change password</p>
                          </div>
                      </a>
                  </div>
    
                  <!-- Wishlist -->
                  <div class="col-lg-4 px-lg-4 mt-3 mt-lg-0">
                      <a href="{{route('product.wishlist')}}">
                          <div class="bo-bot pb-3 border-last">
                              <div class="option-div">
                                  <h5 class="mb-0 d-flex align-items-center head-option">
                                      <div class="me-2 outer-icon"><i class="fa-solid fa-heart"></i></div>
                                      <span class="px-2">Wishlist</span>
                                  </h5>
                                  <h5 class="mb-0 head-option ms-lg-4">
                                      <i class="fa-solid fa-angle-right"></i>
                                  </h5>
                              </div>
                              <p class="d-none d-lg-block mb-0 text-dark mt-2">Edit personal info, change password</p>
                          </div>
                      </a>
                  </div>
    
                  <div class="col-12 d-flex justify-content-center px-3 mt-5">
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn cart-check-out btn-lg btn-block">
                      LOGOUT
                    </a>
                  </div>
    
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>	
      
              </div>
      
          </div>
      
        </div>
  </div>
</div>

@push('scripts')
    <script>
        $(window).scroll(function () {
            $('.navbar').toggleClass('newnav', $(this).scrollTop() > 5);
        });
    </script>
@endpush
