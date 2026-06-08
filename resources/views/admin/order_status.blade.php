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
    <!-- Custom fonts for this template -->
    <link href="{{asset('dashboard/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="{{asset('dashboard/css/sb-admin-2.min.css')}}" rel="stylesheet">
    <!-- Custom styles for this page -->
    <link href="{{asset('dashboard/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet" />
</head>
<body class="table-another-scroll" id="page-top">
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
        <!-- Sidebar -->
        @include('admin.sidebar')
        <!-- End of Sidebar -->
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                @include('admin.header')
                <!-- End of Topbar -->


<div class="modal fade" id="order_update_model" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
      <h3 class="text-center py-2">Update Order Status</h3>
        <div class="modal-body ">
        <form method="post" action="{{ url('order_status_info', ['order_status_info' => '0']) }}" class="row g-3 needs-validation" novalidate>
          @csrf
          @method('PUT')
          
          <input class="form-control" type="hidden" name="id" id="id_status" >

            
                    <div class="col-lg-12 col-sm-6 col-12">
                        <div class="form-group">
                            <label>ORDER STATUS</label>
                            <select class="form-control" name="order_status" id="delivery_status" required>
                            <option selected disabled value="">Choose Status</option>
                            <option value="processing">In Process </option>
                            <option value="In Transit">In Transit</option>
                            <option value="Out For Delivery">Out For Delivery</option>
                            <option value="Delivered">Delivered </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-12 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Tracking Id</label>
                            <input class="form-control" name="tracking_id" id="tracking_id">
                        </div>
                    </div>
                    <div class="col-lg-12 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Tracking Id</label>
                            <input class="form-control" name="courier" id="courier">
                        </div>
                    </div>
                <div class="col-12">
                  <button class="btn btn-primary" id="save_customer" type="submit">Submit form</button>
                </div>
              </form>
        </div>
      </div>
    </div>
  </div>
  
            <!-- End -->
                <!--Delete Model-->
                <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="post" id="sample_form" class="form-horizontal">
                                @csrf
                                @method('DELETE')
                                <div class="modal-header">
                                    <h5 class="modal-title" id="ModalLabel">Confirmation</h5>
                                </div>
                                <div class="modal-body">
                                    <h4 align="center" style="margin:0;">Are you sure you want to delete order?</h4>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" onclick="location.reload()" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" name="ok_button" id="ok_button" class="btn btn-danger">OK</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- End -->


                <div class="modal fade" id="removeOrderInfoModals_info" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form method="post" id="sample_form" class="form-horizontal">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="ModalLabel">Confirmation</h5>
            </div>
            <div class="modal-body">
                <h4 align="center" style="margin:0;">Remove Old Orders</h4>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="location.reload()" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" name="remove-order-info" id="remove-order-info" class="btn btn-danger">OK</button>
            </div>
        </form>  
        </div>
    </div>
</div>


                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">View Order Info</h1>
                    <p class="mb-4"></p>
                    <div class="d-flex justify-content-end pb-3">
                        <div class="px-2"><a href="{{ route('downloadExcel') }}" class="btn btn-success ml-auto">Export to Excel</a></div>
                        <div>
                        <button id="openRemoveOrderInfoModal" class="openRemoveOrderInfoModal btn btn-danger ml-auto" data-bs-toggle="modal" data-bs-target="#removeOrderInfoModal">Remove Order</button>
                        </div>
                    </div>
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4 ">
                        <div class="card-body ">
                            <div class="table-responsive table-scroll">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" style="text-align:center">
                                    <thead>
                                        <tr>
                                            <th>
                                                <label class="checkboxs">
                                                    <input type="checkbox" id="select-all">
                                                    <span class="checkmarks"></span>
                                                </label>
                                            </th>
                                            <th><p class="text-center">Date</p></th>
                                            <th><p class="text-center">Order Id</p></th>
                                            <th><p class="text-center">Tracking Id</p></th>
                                            <th><p class="text-center">Name</p></th>
                                            <th><p class="text-center">Phone</p></th>
                                            <th><p class="text-center">Email</p></th>
                                            <th ><p class="text-center">Quantity</p></th>
                                            <th ><p class="text-center">Price</p></th>
                                            <th ><p class="text-center">Payment</p></th>
                                            <th ><p class="text-center">Delivery</p></th>
                                            <th ><p class="text-center">Action</p></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order as $order)

                                        <?php
                                            $orders_info = App\Models\Order::where('order_id', $order->order_id)->get();
                                            $totalQuantity = $orders_info->sum('quantity');
                                        ?>

                                        <tr>
                                            <td>
                                                <label class="checkboxs">
                                                    <input type="checkbox" class="order-checkbox" value="{{$order->id}}">
                                                    <span class="checkmarks"></span>
                                                </label>
                                            </td>
                                            <td> <p class="text-center">{{ $order->created_at->format('d/m/y g:i A') }}</p> </td>
                                            <td> <p class="text-center">{{$order->order_id}}</p> </td>
                                            <td> <p class="text-center">{{$order->tracking_id}}</p> </td>
                                            <td> <p class="text-center">{{$order->name}}</p> </td>
                                            <td> <p class="text-center">{{$order->phone}}</p> </td>
                                            <td> <p class="text-center">{{$order->email}}</p> </td>
                                            <td> <p class="text-center">{{$totalQuantity}}</td>
                                            <td> <p class="text-center">{{$order->total_cost}}</p> </td>
                                            <td> <p class="text-center">{{$order->payment_status}}</p> </td>
                                            <td> <p class="text-center">{{$order->delivery_status}}</p> </td>
                                            <td> <p class="text-center d-flex">
                                                @if ($order->delivery_status == 'processing')
                                                    <a href="{{route('view_order', ['id' => $order->id])}}"  id="{{ $order->id }}" class="edit btn btn-success btn-sm"><i class="fas fa-eye"></i></a>
                                                    <button type="button" name="edit" id="{{ $order->id }}" class="order_status btn btn-primary btn-sm"><i class="fas fa-pen" style="color:white"></i></button>
                                                    <button type="button" name="edit" id="{{ $order->id }}" class="delete btn btn-danger btn-sm"> <i class="fas fa-trash"></i></button>
                                                @elseif ($order->delivery_status == 'Delivered')
                                                    <a href="{{route('view_order', ['id' => $order->id])}}"  id="{{ $order->id }}" class="edit btn btn-success btn-sm"><i class="fas fa-eye"></i></a>
                                                    <button type="button" name="edit" id="{{ $order->id }}" class="delete btn btn-danger btn-sm"> <i class="fas fa-trash"></i></button>
                                                @elseif ($order->delivery_status == 'Order Canceled')
                                                    <a href="{{route('view_order', ['id' => $order->id])}}"  id="{{ $order->id }}" class="edit btn btn-success btn-sm"><i class="fas fa-eye"></i></a>
                                                @else
                                                    <a href="{{route('view_order', ['id' => $order->id])}}"  id="{{ $order->id }}" class="edit btn btn-success btn-sm"><i class="fas fa-eye"></i></a>
                                                    <button type="button" name="edit" id="{{ $order->id }}" class="order_status btn btn-primary btn-sm"><i class="fas fa-pen" style="color:white"></i></button>
                                                    <button type="button" name="edit" id="{{ $order->id }}" class="delete btn btn-danger btn-sm"> <i class="fas fa-trash"></i></button>
                                                @endif
                                                </p>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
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
                        <span>&copy; 2023 All Rights Reserved by <a href="https://findwaydigital.com/" target="_blank" class="w">Findway Digital</a></span>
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
    <script src="{{asset('dashboard/vendor/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('dashboard/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
    <!-- Page level custom scripts -->
    <script src="{{asset('dashboard/js/demo/datatables-demo.js')}}"></script>
    <script>
    $(document).ready(function(){
        $('#orderTable').DataTable({
            "columnDefs": [
                { "type": "date", "targets": 1 }  
            ],
            "order": [
                [9, 'desc'],  
                [1, 'desc'],  
            ],
        });
    });
</script>
<script>
    $(document).ready(function () {
        // Check or uncheck all checkboxes when "Select All" is clicked
        $('#select-all').change(function () {
            $('.order-checkbox').prop('checked', $(this).prop('checked'));
        });

        // Update "Select All" when individual checkboxes are clicked
        $('.order-checkbox').change(function () {
            if ($('.order-checkbox:checked').length === $('.order-checkbox').length) {
                $('#select-all').prop('checked', true);
            } else {
                $('#select-all').prop('checked', false);
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('remove-order-info').addEventListener('click', function () {
            var selectedIds = [];
            var checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');

            checkboxes.forEach(function (checkbox) {
                selectedIds.push(checkbox.value);
            });

            if (selectedIds.length > 0) {
                var url = "{{ route('order_info_remove') }}?selectedIds=" + selectedIds.join(',');
                window.location.href = url;
            } else {
                toastr.warning('Select orders to remove.');
            }
        });
    });

    $(document).on('click', '.openRemoveOrderInfoModal', function () {
            $('#removeOrderInfoModals_info').modal('show');
    });
</script>
    <script>
        var product_id;

        $(document).on('click', '.delete', function() {
            product_id = $(this).attr('id');
            $('#confirmModal').modal('show');
        });

        $('#ok_button').click(function() {
            $.ajax({
                url: "order_destroy/" + product_id,
                success: function(data) {
                    setTimeout(function() {
                        $('#confirmModal').modal('hide');
                        toastr.success('Order Status Updated Successfully');
                    }, 1000);
                    location.reload();
                    toastr.success('Order Status Updated Successfully');
                }
            });
        });

    </script>
<script>
        $(document).on('click', '.order_status', function() {
            var product_id = $(this).attr('id');
            $.get("{{ url('order_status_update') }}" + "/" + product_id , function (data) {
                console.log(data);
                $('#save_button').val("edit-users");
                $('#order_update_model').modal('show');
                $('#id_status').val(data.data.id);
                $('#delivery_status').val(data.data.delivery_status);
                $('#courier').val(data.data.courier);
                $('#tracking_id').val(data.data.tracking_id);
            });
        });
    </script>
</body>

</html>
