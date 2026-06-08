<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
      <title>Magizhchi</title>
    <link rel="shortcut icon" href="{{asset('images/logo.png')}}" type="image/png">
	    <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{asset('admin/css/bootstrap.min.css')}}">
	    <!----css3---->
        <link rel="stylesheet" href="{{asset('admin/css/custom.css')}}">
		<!-- SLIDER REVOLUTION 4.x CSS SETTINGS -->
	
	<link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">

	<!--google material icon-->
  <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
  </head>
  <body>
  



<div class="wrapper">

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
<div class="body-overlay"></div>

@include('admin.sidebar')

        <!-- Page Content  -->
        <div id="content">
		
		<div class="top-navbar">
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">

                    <button type="button" id="sidebarCollapse" class="d-xl-block d-lg-block d-md-mone d-none">
                        <span class="material-icons">arrow_back_ios</span>
                    </button>
					
					<a class="navbar-brand" href="#"> Edit Products </a>
					
                    <button class="d-inline-block d-lg-none ml-auto more-button" type="button" data-toggle="collapse"
					data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="material-icons">more_vert</span>
                    </button>

                    <div class="collapse navbar-collapse d-lg-block d-xl-block d-sm-none d-md-none d-none" id="navbarSupportedContent">
                        <ul class="nav navbar-nav ml-auto">   
                            <li class="dropdown nav-item ">
                                <a href="#" class="nav-link" data-toggle="dropdown">
                                   <span class="material-icons">settings</span>
								 
                               </a>
                                <ul class="dropdown-menu ">
                                    <li class="d-flex justify-content-end">
                                    <a href="{{ route('logout') }}" class="btn-danger col-6 "
                                      onclick="event.preventDefault();
                                      document.getElementById('logout-form').submit();"><span>Log out</span></a> 
                                </li>
                                    </li>
                                
                                  
                                </ul>
                            </li>

                            <!-- <li class="nav-item">
                                <a class="nav-link" href="#">
								<span class="material-icons">apps</span>
								</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
								<span class="material-icons">person</span>
								</a>
                            </li>
							<li class="nav-item">
                                <a class="nav-link" href="#">
								<span class="material-icons">settings</span>
								</a>
                            </li> -->
                        </ul>
                    </div>
                </div>
            </nav>
	    </div>
			
			
			<!-- <div class="main-content">
			
			<div class="row"> -->
                        
            <div class="m-4">
                <div class="row">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <form method="POST" action="{{url('update-stock/'.$product->id)}}" enctype="multipart/form-data">
                          @csrf
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Product Name</label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="name" id="name" value="{{$product->name}}" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Product Image</label>
                                <div class="col-sm-6">
                                    <input type="file" class="form-control" name="image[]" id="image" multiple>
                                </div>
                            </div>

                            @if($product->image)
                                <div class="row">
                                    @foreach(json_decode($product->image, true) as $image)
                                        <div class="col-md-2 mb-2">
                                            <img src="{{ asset('assets/imgs/products/' . $image) }}" height="50" width="50" class="img-fluid" alt="{{ $image }}">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Quantity</label>
                                <div class="col-sm-6">
                                <input type="number" class="form-control" name="quantity" id="quantity" value="{{$product->quantity}}" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Stock</label>
                                <div class="col-sm-6">
                                <select name="stock_status" class="text_color bg-white form-control">
                                    <option selected disabled value="">Choose...</option>
                                    <option value="instock" @selected($product->stock_status == 'instock')>InStock</option>
                                    <option value="outofstock" @selected($product->stock_status == 'outofstock')>Out of Stock</option>
                                </select> 
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 offset-sm-2">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

                       
            <!-- </div>
					
			</div> -->
					
        </div>
    </div>


  
     <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
   <script src="{{asset('admin/js/jquery-3.3.1.slim.min.js')}}"></script>
   <script src="{{asset('admin/js/popper.min.js')}}"></script>
   <script src="{{asset('admin/js/bootstrap.min.js')}}"></script>
   <script src="{{asset('admin/js/jquery-3.3.1.min.js')}}"></script>
  
  
  <script type="text/javascript">
  $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
				$('#content').toggleClass('active');
            });
			
			 $('.more-button,.body-overlay').on('click', function () {
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });
			
        });
  
</script>
<script>
    $(document).ready(function() {
    $('#discount').on('input', function() {
        var originalPrice = parseFloat($('#full_price').val());
        var discountPercentage = parseFloat($('#discount').val());
        var discountedPrice = originalPrice - (originalPrice * discountPercentage / 100);
        $('#regular_price').val(Math.round(discountedPrice));
    });
});

</script>
  </body>
  
  </html>
