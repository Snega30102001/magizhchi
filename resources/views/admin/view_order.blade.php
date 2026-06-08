<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Magizhchi</title>
    <link rel="shortcut icon" href="{{asset('images/logo.png')}}" type="image/png">
        <!-- Favicon -->
        <link href="{{asset('image/fav.png')}}" rel="icon">
    <!-- Custom fonts for this template-->
    <link href="{{asset('dashboard/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
        <!-- bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
        <link rel="stylesheet" href="{{asset('dashboard/css/bootstrap.min.css')}}">

    <!-- Custom styles for this template-->
    <link href="{{asset('dashboard/css/sb-admin-2.min.css')}}" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
</head>

<body id="page-top">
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
    <!-- Page Wrapper -->
    <div id="wrapper">

    @include('admin.sidebar')
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                @include('admin.header')
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Order Details</h1>
                    </div>
                    <div class="row">
                        <div class="col-10"></div>
                        <div class="col-2"><a href="{{route('order_status', ['slug' => 'all-orders'])}}" class="btn btn-success">Back</a></div>
                    </div>
                    

                    <!-- Content Row -->
                    <div class="row">
                    <div class="col-lg-2 mt-3 mt-lg-0">
                        </div>
                        <div class="col-lg-8">


                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Tracking Id</label>
                                <div class="col-sm-6">
                                <p >: {{$order->tracking_id}}</p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Courier</label>
                                <div class="col-sm-6">
                                <p >: {{$order->courier}}</p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Order Id</label>
                                <div class="col-sm-6">
                                <p >: {{$order->order_id}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Name</label>
                                <div class="col-sm-6">
                                <p >: {{$order->name}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Email</label>
                                <div class="col-sm-6">
                                <p >: {{$order->email}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Phone</label>
                                <div class="col-sm-6">
                                <p >: {{$order->phone}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Address</label>
                                <div class="col-sm-6">
                                <p >: {{$order->billing_address}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">City</label>
                                <div class="col-sm-6">
                                <p >: {{$order->city_name}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">State</label>
                                <div class="col-sm-6">
                                <p >: {{$order->state}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Pincode</label>
                                <div class="col-sm-6">
                                <p >: {{$order->pincode}}</p>
                                </div>
                            </div>
                            <?php
                                $orders_info = App\Models\Order::where('order_id', $order->order_id)->get();
                                $totalQuantity = $orders_info->sum('quantity');
                            ?>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Total Price</label>
                                <div class="col-sm-6">
                                <p >: {{$order->total_cost}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Shipping Price</label>
                                <div class="col-sm-6">
                                <p >: {{$order->shipping_cost}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Total Quantity</label>
                                <div class="col-sm-6">
                                <p >: {{$totalQuantity}}</p>
                                </div>
                            </div>

                            @foreach($orders_info as $order )
                                <div class="row mb-3">
                                    <label for="inputEmail" class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-6">
                                        @if (empty($order->image))
                                        @else
                                            @php
                                                $images = json_decode($order->image, true); // Decode as associative array
                                                if (is_array($images) && count($images) > 0) {
                                                    $firstImage = reset($images); // Get the first image filename
                                                    $imagePath = asset('category/product/' . $firstImage);
                                                } else {
                                                    // Handle case where decoded image data is not an array or is empty
                                                    $imagePath = ''; // Set a default path or empty string
                                                }
                                            @endphp

                                            @if ($imagePath)
                                                <img src="{{ $imagePath }}" alt="Product Image" style="height:150px;width:150px">
                                                @else
                                                <img src="" alt="Upload image" srcset="">
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                
                                <div class="row mb-3">
                                    <label for="inputEmail" class="col-sm-4 col-form-label">Product Name</label>
                                    <div class="col-sm-6">
                                    <p >: {{$order->product_title}}</p>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputEmail" class="col-sm-4 col-form-label">Product SKU</label>
                                    <div class="col-sm-6">
                                    <p >: {{$order->sku}}</p>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label for="inputEmail" class="col-sm-4 col-form-label">Quantity</label>
                                    <div class="col-sm-6">
                                    <p >: {{$order->quantity}}</p>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputEmail" class="col-sm-4 col-form-label">Color</label>
                                    <div class="col-sm-6">
                                    <p >: 
                                        @if($order->colour)
                                            {{ $order->colour }}
                                        @else
                                            -
                                        @endif
                                    </p>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputEmail" class="col-sm-4 col-form-label">Size</label>
                                    <div class="col-sm-6">
                                    <p >: 
                                        @if($order->size)
                                            {{ $order->size }}
                                        @else
                                            -
                                        @endif
                                    </p>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label for="inputEmail" class="col-sm-4 col-form-label">Price</label>
                                    <div class="col-sm-6">
                                    <p >: {{$order->price}}</p>
                                    </div>
                                </div>
                            @endforeach

                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Payment Status</label>
                                <div class="col-sm-6">
                                <p >{{$order->payment_status}}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Delivery Status</label>
                                <div class="col-sm-6">
                                <p >{{$order->delivery_status}}</p>
                                </div>
                            </div>

                           


                        </div>
                        <div class="col-lg-2 mt-3 mt-lg-0">
                        </div>
                        
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy;2023 All Rights Reserved by <a href="https://findwaydigital.com/" target="_blank" class="w">Findway Digital</a>

                        </span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="{{asset('dashboard/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('dashboard/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{asset('dashboard/vendor/jquery-easing/jquery.easing.min.js')}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{asset('dashboard/js/sb-admin-2.min.js')}}"></script>

    <!-- Page level plugins -->
    <script src="{{asset('dashboard/vendor/chart.js/Chart.min.js')}}"></script>

    <!-- Page level custom scripts -->
    <script src="{{asset('dashboard/js/demo/chart-area-demo.js')}}"></script>
    <script src="{{asset('dashboard/js/demo/chart-pie-demo.js')}}"></script>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (() => {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            const forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>

</body>

</html>