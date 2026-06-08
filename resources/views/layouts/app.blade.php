<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Welcome to Magizhchi, your premier destination for high-quality Baby products, Mom goods, Kids' Clothing and Toys in Coimbatore. Explore our wide selection of baby essentials, stylish kids' clothing, educational toys, accessories, and more. Shop conveniently online or visit our offline store in Coimbatore for a hands-on shopping experience. Find everything you need for your little ones at Magizhchi, where quality meets affordability. Discover the joy of parenting with our curated collection of baby products, kids' clothing, toys, and mom essentials">
    <title>Magizhchi - Buy Baby Products, Mom Goods, Kids' Clothing & Toys Online with its Offline Store at Coimbatore, Tamil Nadu</title>

    <!-- ✅ FIX: Open Graph tags (used by Instagram/FB/WhatsApp link preview image) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Magizhchi">
    <meta property="og:title" content="Magizhchi - Buy Baby Products, Mom Goods, Kids' Clothing & Toys Online with its Offline Store at Coimbatore, Tamil Nadu">
    <meta property="og:description" content="Welcome to Magizhchi, your premier destination for high-quality Baby products, Mom goods, Kids' Clothing and Toys in Coimbatore. Explore our wide selection of baby essentials, stylish kids' clothing, educational toys, accessories, and more. Shop conveniently online or visit our offline store in Coimbatore for a hands-on shopping experience. Find everything you need for your little ones at Magizhchi, where quality meets affordability. Discover the joy of parenting with our curated collection of baby products, kids' clothing, toys, and mom essentials">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/magizhchi.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('images/magizhchi.png') }}">
    <meta property="og:image:alt" content="Magizhchi">
    <!-- ✅ END FIX -->

    <link rel="shortcut icon" href="{{asset('images/magizhchi.png')}}" type="image/png">
     <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Meta Pixel Code -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1537295850549861', {
            em: '{{ Auth::check() ? hash("sha256", strtolower(trim(auth()->user()->email))) : "" }}',
            ph: '{{ Auth::check() ? hash("sha256", preg_replace("/[^0-9]/","",auth()->user()->phone)) : "" }}'
        });
        fbq('track', 'PageView');
    </script>
    <!-- Google analytics code -->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-8D5GJTGKB1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-8D5GJTGKB1');
    </script>
   
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1537295850549861&ev=PageView&noscript=1" loading="lazy" decoding="async"
    /></noscript>
    <!-- End Meta Pixel Code -->
    
    <!-- css -->
    @php
        $timestamp = time();
    @endphp
    
    <link rel="stylesheet" href="{{asset('css/index.css')}}">
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/swiper-bundle.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/owl.theme.default.min.css')}}">

   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    

    <!-- Fontawsome icons Elements -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    @livewireStyles
</head>
<body>
<div class="container">
    @yield('content')
</div>


        <div class="container-fluid text-center top-first py-1">
       <div class="offer-bar">
            USE WELCOME100 FOR ORDER > ₹1000 | Free shipping ₹3500+ | Call 9994036678
        </div>
        </div>

            <nav class="navbar navbar-expand-lg  p-lg-0 py-lg-2">
              <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                  <!-- <span class="navbar-toggler-icon w"></span> -->
                  <i class="fa-solid fa-bars w"></i>
                </button>
                <a class="navbar-brand" href="{{url('/')}}">
                  <img src="{{asset('images/magizhchi.png')}}?v=1" class="logo" alt="" loading="eager">
                </a>
    
                <div class="d-flex justify-content-center align-items-center d-lg-none">
                
                  @livewire('header-icon-component')
                  <!-- wish list -->
                  @livewire('wishlist-icon-component')
    
                  <!-- cart -->
                  @livewire('cart-icon-component')
                  
                  @if(!Auth::user())
                      <div class="nv-icon ms-3  ms-lg-3">
                        <div class="dropdown nav-user-new icon-div">
                          <button class="btn btn-log rounded-circle dropdown-toggle" type="button" id="dropdownMenuButton" aria-haspopup="true" aria-expanded="false">
                            <img src="{{ asset('images/user.png') }}" alt="" loading="lazy" decoding="async">
                          </button>
                          <div class="dropdown-menu dropdown-menu-right user-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item border-bottom pb-2" href="https://magizhchi.co.in/login" target="_blank">Login</a>
                            <a class="dropdown-item border-bottom pb-2" href="https://magizhchi.co.in/register">Register</a>
                            @if (Route::has('password.request'))
                            <a class="dropdown-item" href="{{ route('password.request') }}">Forgot Password</a>
                            @endif
                          </div>
                        </div>
                      </div>
                      @else
                        @if(auth()->user()->role == 'admin')
                          <div class="nv-icon icon-div ms-3">
                              <a href="https://magizhchi.co.in/login" target="_blank" class=" btn btn-log" aria-current="page" href=""><img src="{{ asset('images/user.png') }}" alt="" loading="lazy" decoding="async"></a>
                          </div>
                        @else
                          <div class="nv-icon icon-div ms-3">
                              <a href="{{route('my_account')}}" class=" btn btn-log" aria-current="page" href=""><img src="{{ asset('images/user.png') }}" alt="" loading="lazy" decoding="async"></a>
                          </div>
                          @endif
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                      @endif

                  
                </div>
                
                
                <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                  <div class="offcanvas-header">
                    <!-- <h5 class="offcanvas-title" ></h5> -->
                    <a href="{{url('/')}}"><img src="{{asset('images/magizhchi.png')}}?v=1" id="offcanvasNavbarLabel" class="logo" alt="" loading="lazy"></a>
                    <button type="button " class="btn-close border-0 " data-bs-dismiss="offcanvas" aria-label="Close">
                      <i class="fa-solid fa-x w"></i>
  
                    </button>
                  </div>
                  <div class="offcanvas-body">
                  <ul class="navbar-nav nav-menus flex-grow-1 d-lg-flex justify-content-evenly w-100">
                      <li class="nav-item">
                          <a class="nav-link fs-5" aria-current="page" href="{{ url('/') }}">Home</a>
                      </li>

                      @php
                          use App\Models\Subcategory;
                          use App\Models\AnotherSubCategory;

                          $categoryss = Subcategory::where('category_id', '=', '2')->get();

                          $category_baby = Subcategory::where('category_id', '=', '1')->get();
                          $category_mom = Subcategory::where('category_id', '=', '3')->get();
                      @endphp 
                      <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle fs-5" href="#" role="button" data-bs-auto-close="outside" data-bs-toggle="dropdown" aria-expanded="false">
                          Baby Store
                          </a>
                          <ul class="dropdown-menu animate slideIn py-0">
                              <li><a class="dropdown-item p-2" href="{{ route('shop',['slug'=>'baby-store']) }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> All Baby Product</a></li>  
                              @foreach($category_baby->sortBy('name') as $category)
                                  @php
                                      $subcategories = AnotherSubCategory::where('subcategory_id', $category->id)->get();
                                  @endphp
                                  <li class="dropend arow-right">
                                      @if($subcategories->isNotEmpty())
                                      <a class="dropdown-item dropdown-toggle sub-dropdown-item p-2" data-bs-toggle="dropdown" href="#"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> {{ $category->name }}</a>
                                      <ul class="dropdown-menu animate slideIn accordion py-0">
                                          @foreach($subcategories->sortBy('name') as $subcategory)
                                          <li><a class="dropdown-item p-2" href="{{ route('shop.category',['slug'=>$subcategory->slug]) }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> {{ $subcategory->name }}</a></li>
                                          @endforeach
                                      </ul>
                                      @else
                                      <li><a class="dropdown-item p-2" href="{{ route('shop.category',['slug'=>$category->slug]) }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> {{ $category->name }}</a></li>
                                      @endif
                                  </li>
                              @endforeach
                          </ul>
                      </li>
                      
                      <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle fs-5" href="#" role="button" data-bs-auto-close="outside" data-bs-toggle="dropdown" aria-expanded="false">
                          Mom Store
                          </a>
                          <ul class="dropdown-menu animate slideIn py-0">
                              <li><a class="dropdown-item p-2" href="{{ route('shop',['slug'=>'mom-store']) }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> All Mom Product</a></li>  
                              @foreach($category_mom->sortBy('name') as $category)
                                  @php
                                      $subcategories = AnotherSubCategory::where('subcategory_id', $category->id)->get();
                                  @endphp
                                  <li class="dropend arow-right">
                                      @if($subcategories->isNotEmpty())
                                      <a class="dropdown-item dropdown-toggle sub-dropdown-item p-2" data-bs-toggle="dropdown" href="#"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> {{ $category->name }}</a>
                                      <ul class="dropdown-menu animate slideIn accordion py-0">
                                          @foreach($subcategories->sortBy('name') as $subcategory)
                                          <li><a class="dropdown-item p-2" href="{{ route('shop.category',['slug'=>$subcategory->slug]) }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> {{ $subcategory->name }}</a></li>
                                          @endforeach
                                      </ul>
                                      @else
                                      <li><a class="dropdown-item p-2" href="{{ route('shop.category',['slug'=>$category->slug]) }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> {{ $category->name }}</a></li>
                                      @endif
                                  </li>
                              @endforeach
                          </ul>
                      </li>
                      @if(false)
                      <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle fs-5" href="#" role="button" data-bs-auto-close="outside" data-bs-toggle="dropdown" aria-expanded="false">
                              Gift Store
                          </a>
                          <ul class="dropdown-menu animate slideIn py-0">
                              <li><a class="dropdown-item p-2" href="{{ route('shop',['slug'=>'gift-store']) }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> All Gift Product</a></li>  
                              @foreach($categoryss->sortBy('name') as $category)
                                  @php
                                      $subcategories = AnotherSubCategory::where('subcategory_id', $category->id)->get();
                                  @endphp
                                  <li class="dropend arow-right">
                                      @if($subcategories->isNotEmpty())
                                      <a class="dropdown-item dropdown-toggle sub-dropdown-item p-2" data-bs-toggle="dropdown" href="#"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> {{ $category->name }}</a>
                                      <ul class="dropdown-menu animate slideIn accordion py-0">
                                          @foreach($subcategories->sortBy('name') as $subcategory)
                                          <li><a class="dropdown-item p-2" href="{{ route('shop.category',['slug'=>$subcategory->slug]) }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> {{ $subcategory->name }}</a></li>
                                          @endforeach
                                      </ul>
                                      @else
                                      <li><a class="dropdown-item p-2" href="{{ route('shop.category',['slug'=>$category->slug]) }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> {{ $category->name }}</a></li>
                                      @endif
                                  </li>
                              @endforeach
                          </ul>
                      </li>
                      @endif
                      <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle fs-5" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                              More
                          </a>
                          <ul class="dropdown-menu animate slideIn">
                              <li><a class="dropdown-item p-2" href="{{ route('about') }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> About Us</a></li>
                              <li><a class="dropdown-item p-2" href="{{ route('contact') }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> Contact us</a></li>
                              <li><a class="dropdown-item p-2" href="{{ route('terms_and_condition') }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> Terms & Conditions</a></li>
                              <li><a class="dropdown-item p-2" href="{{ route('shipping_policy') }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> Shipping Policy</a></li>
                              <li><a class="dropdown-item p-2" href="{{ route('return_policy') }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> Return Policy</a></li>
                              <li><a class="dropdown-item p-2" href="{{ route('privacy_policy') }}"><img src="{{ asset('images/gift.png') }}" alt="gift-img" class="nav-gift me-1"> Privacy Policy</a></li>
                          </ul>
                      </li>
                  </ul>

    
                    <div class="d-lg-flex justify-content-center align-items-center d-none ms-lg-3">
                      
                      @livewire('header-icon-component')
                      <!-- wish list -->
                      @livewire('wishlist-icon-component')
    
                      <!-- cart -->
                      @livewire('cart-icon-component')

                      @if(!Auth::user())
                      <div class="nv-icon ms-3  ms-lg-3">
                        <div class="dropdown nav-user-new icon-div">
                          <button class="btn btn-log rounded-circle dropdown-toggle" type="button" id="dropdownMenuButton" aria-haspopup="true" aria-expanded="false">
                            <img src="{{ asset('images/user.png') }}" alt="">
                          </button>
                          <div class="dropdown-menu dropdown-menu-right user-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item border-bottom pb-2" href="https://magizhchi.co.in/login" target="_blank">Login</a>
                            <a class="dropdown-item border-bottom pb-2" href="https://magizhchi.co.in/register">Register</a>
                            @if (Route::has('password.request'))
                            <a class="dropdown-item" href="{{ route('password.request') }}">Forgot Password</a>
                            @endif
                          </div>
                        </div>
                      </div>
                      @else
                        @if(auth()->user()->role == 'admin')
                          <div class="nv-icon icon-div ms-3  ms-lg-3">
                              <a href="https://magizhchi.co.in/login" target="_blank" class=" btn btn-log" aria-current="page" href=""><img src="{{ asset('images/user.png') }}" alt="" loading="lazy" decoding="async"></a>
                          </div>
                        @else
                          <div class="nv-icon ms-3  ms-lg-3">
                            <div class="dropdown nav-user-new icon-div">
                              <button class="btn btn-log rounded-circle dropdown-toggle" type="button" id="dropdownMenuButton" aria-haspopup="true" aria-expanded="false">
                                <img src="{{ asset('images/user.png') }}" alt="" loading="lazy" decoding="async">
                              </button>
                              <div class="dropdown-menu dropdown-menu-right user-menu" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item border-bottom pb-2" href="{{route('profile_info')}}"><i class="fa-solid fa-user"></i> Edit Profile</a>
                                <a class="dropdown-item border-bottom pb-2" href="{{route('address')}}"><i class="fa-solid fa-address-book"></i> Address Info</a>
                                <a class="dropdown-item border-bottom pb-2" href="{{route('order_history')}}"><i class="fa-solid fa-cart-shopping"></i> Order History</a>
                                <a class="dropdown-item border-bottom pb-2" href="{{route('track_order')}}"><i class="fa-solid fa-cart-shopping"></i> Order Tracking</a>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                              </div>
                            </div>
                          </div>
                          @endif
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                      @endif
                    </div>
    
                  </div>
                </div>
              </div>
            </nav>
            @livewire('header-search-component')
            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">New User </h5>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdropregister">
          Register
        </button>
      </div>
      <div class="modal-body">
      <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('user_login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-success">
                                    {{ __('Login') }}
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <!-- @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
      </div>
    </div>
  </div>
</div>



<div class="modal fade" id="staticBackdropregister" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Already have an account? </h5>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
          Login
        </button>
      </div>
      <div class="modal-body">
      <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                <form method="POST" action="{{ route('user_register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
      </div>
    </div>
  </div>
</div>

      {{$slot}}
      <div class="container-fluid footer pt-5 px-0">
  <div class="container">
    <div class="row">
    <!-- logo -->
    <div class="col-lg-3 foot-box2">
      <img src="{{asset('images/magizhchi.png')}}?v=1" class="f-logo" alt="" loading="eager">
      <div class="col-12 foot-box mt-3">

        <a href="" class="f-btn btn ">
          <i class="fa-brands fa-instagram"></i>
        </a>
  
        <a href="" class="f-btn btn ms-3">
          <i class="fa-brands fa-facebook-f"></i>
        </a>
  
        <a href="" class="f-btn btn ms-3">
          <i class="fa-brands fa-twitter"></i>
        </a>
  
      </div>
    </div>

    <!-- menu -->
    <div class="col-lg-3 foot-box3  text-center text-lg-start d-none d-lg-flex">
      <h5 class="fw-bold ls w">Quick Link</h5>
      <a href="{{url('/')}}" class="f-txt mt-2">Home</a>
      <a href="{{route('about')}}" class="f-txt mt-2">About</a>
      <a href="{{route('contact')}}" class="f-txt mt-2">Contact Us</a>
      <a href="{{route('products')}}" class="f-txt mt-2">Products</a>
    </div>

    <!-- social icon -->
    <div class="col-lg-6 foot-box3 mt-3 text-center text-lg-start px-3 mt-5 mt-lg-0">

      <h5 class="fw-bold ls w mb-3">Contact Us</h5>

      <div class="d-flex align-items-start justify-content-center justify-content-lg-start">
        <img src="{{asset('images/f-location-img.png')}}" class="f-img " alt="" loading="lazy" decoding="async">
        <div class="ms-2">
          <p class="f-txt">
            Magizhchi,
            No.375,100 feet road,<br>
            Coimbatore -641012
          </p>
        </div>
      </div>

      <div class="d-flex align-items-start justify-content-center justify-content-lg-start">
        <img src="{{asset('images/f-call.png')}}" class="f-img " alt="" loading="lazy" decoding="async">
        <div class="ms-2">
          <p class="f-txt d-none d-lg-block">
            +91 8903915857/ +91 8870675975/ +91 9489859086
          </p>
          <p class="f-txt d-lg-none">
            +91 8903915857/ +91 8870675975/<br> +91 9489859086
          </p>
        </div>
      </div>

      <div class="d-flex align-items-start justify-content-center justify-content-lg-start">
        <img src="{{asset('images/@.png')}}" class="f-img " alt="" loading="lazy" decoding="async">
        <div class="ms-2">
          <p class="f-txt">
            magizhchi.swdata@gmail.com
          </p>
        </div>
      </div>

    </div>
  </div>
  </div>
  <div class="col-12 last-footer foot-box py-3 mt-4">
    <p class="w m-0 ls text-center">
      Copyright © 2022. All Rights Reserved by
      <a href="index.html" class="w bf fw-bold">MAGIZHCHI</a>
    </p>
  </div>
</div>
  <!-- ---------------------------scripts---------------------------------- -->
  <script src="{{asset('js/jquery.js')}}"></script>
  <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>

      <script src="{{asset('js/swiper-bundle.min.js')}}"></script>
      <script src="{{asset('js/owl.carousel.min.js')}}"></script>

      <script>
      // fon nav bar
      // $(window).scroll(function () {
      //   $('.navbar').toggleClass('newnav', $(this).scrollTop() > 10);
      // });

      $(document).ready(function() {
  $('.btn-log').on('click', function() {
    $('.user-menu').toggle();
  });
});

$(document).ready(function() {
    // Handle hover behavior
    // $('.nav-item.dropdown').hover(
    //     function() {
    //         $(this).addClass('show').children('.dropdown-menu').addClass('show');
    //     }, 
    //     function() {
    //         $(this).removeClass('show').children('.dropdown-menu').removeClass('show');
    //     }
    // );

    $('.sub-dropdown-item').hover(
        function() {
            $(this).next('.dropdown-menu').addClass('show');
        },
        function() {
            $(this).next('.dropdown-menu').removeClass('show');
        }
    );
});
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
  <script>
  @if(Session::has('message'))
  toastr.options =
  {
  	"closeButton" : true,
  	"progressBar" : true
  }
  		toastr.success("{{ session('message') }}");
  @endif

  @if(Session::has('error'))
  toastr.options =
  {
  	"closeButton" : true,
  	"progressBar" : true
  }
  		toastr.error("{{ session('error') }}");
  @endif
</script>
 @livewireScripts
	@stack('scripts')
</body>
</html>
