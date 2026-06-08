<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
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
            em: '{{ Auth::check() ? strtolower(trim(Auth::user()->email)) : "" }}'
        });
        fbq('track', 'PageView');
    </script>
    <title>Magizhchi</title>
    <link rel="shortcut icon" href="{{asset('images/logo.png')}}" type="image/png">
    <link rel="stylesheet" href="{{asset('css/index.css')}}">
    <link rel="stylesheet" href="{{asset('css/new.css')}}">
    <link rel="stylesheet" href="{{asset('css/other.css')}}">
    <!-- other links -->
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/owl.theme.default.min.css')}}">
     <!-- font awsome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container thank-main">

        <div class="col-lg-9 d-flex succes-box">

                <img src="{{asset('images/Successful purchase.gif')}}" alt="">
                <div class="succes-text">
                    <!-- <img src="{{asset('images/succes.png')}}" alt=""> -->
                    <h3 class="fw-bold">Order placed Successfuly </h3>
                    <p>congratulations! Your order has been Placed Successfuly</p>

                    {{-- ✅ Added message block --}}
                    <div class="mt-3">
                        <p class="mb-2">
                            You will recieve Whatsapp notification from our team Number:
                            <strong>+91 9994036678</strong> or from <strong>+91 8870264447</strong>.
                        </p>
                        <p class="mb-0">
                            Your order will be shipped from our Coimbatore store on same day or the next!
                        </p>
                    </div>

                    @if (Auth::check())
                        <a href="{{ route('order_history') }}" class="btn btn-success mt-3" type="button">View Orders</a>
                    @else
                        <a href="{{ url('/') }}" class="btn btn-success mt-3" type="button">Go back</a>
                    @endif
                </div>
        </div>
    </div>


    <script src="{{asset('js/jquery.js')}}"></script>
    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
    
    <script>

     document.addEventListener("DOMContentLoaded", function () {

     if (typeof fbq === "function") {
    
        fbq('track', 'Purchase', {
            value: {{ session('order_total', 0) }},
            currency: 'INR'
            },{
             eventID: 'order_{{ session("phonepe_order_id") }}'
            });

        console.log("Meta Purchase Event Fired - Value:", {{ session('order_total', 0) }});

     }

     });

    </script>
    
</body>
</html>
