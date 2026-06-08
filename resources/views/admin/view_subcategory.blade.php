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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet" />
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
                        <h1 class="h3 mb-0 text-gray-800">SubCategory</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col-lg-12">
                        <form action="{{route('store_subcategory')}}" method="POST" enctype="multipart/form-data">
                           @csrf
                           <div class="row mb-3 px-5">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Category</label>
                                <div class="col-sm-6">
                                    <select name="category_id" id="category_id" class="form-control text_color bg-white">
                                        <option selected disabled value="">Choose...</option>
                                        @foreach ($category as $category)
                                        <option for=size value="{{ $category->id }}">{{ $category->name }}</option>           
                                        @endforeach
                                    </select>       
                                </div>
                            </div>
                            <div class="row mb-3 px-5">
                                <label for="inputEmail" class="col-sm-4 col-form-label">SubCategory</label>
                                <div class="col-sm-6">
                                    <select class="form-control" id="brand" name="subcategory_id" required>
                                        <option selected disabled value="">Choose...</option>
                                    </select>       
                                </div>
                            </div>
                            <div class="row mb-3 px-5">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Another SubCategory Name</label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="name" id="name"  required>
                                </div>
                            </div>
                            <div class="row mb-3 px-5">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Slug</label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="slug" id="slug" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-sm-6 offset-sm-2">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                        </div>
                        <div class="col-md-12">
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
                                    <h4 align="center" style="margin:0;">Are you sure you want to delete SubCategory Data?</h4>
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

                        <div class="container-fluid">
                            <!-- Page Heading -->

                            <p class="mb-4"></p>
                            <!-- DataTales Example -->
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" style="text-align:center">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Category Name</th>
                                                    <th>SubCategory Name</th>
                                                    <th> Name</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i=0; ?>
                                                @foreach($subcategory as $category)
                                                <tr>
                                                    <td>{{++$i}}</td>
                                                    <td>{{$category->category_id}}</td>
                                                    <td>{{$category->subcategory_id}}</td>
                                                    <td>{{$category->name}}</td>
                                                    <td>
                                                        <div class="d-flex">
                                                            <a id="{{ $category->id }}" href="#" class="delete btn btn btn-danger btn-circle btn-sm"><i class="  fas fa-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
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
<script>
        $('#name').change(function(e){
           $.ajax({
            url:'{{route("subCategorySlug")}}',
            type:'get',
            data:{name:$(this).val()},
            dataType:'json',
            success:function(response){
                $("#slug").val(response.slug);
            }
           })
        });
      </script>
  <script>
        var category_id;

        $(document).on('click', '.delete', function() {
            category_id = $(this).attr('id');
            // alert(category_id);
            $('#confirmModal').modal('show');
        });

        $('#ok_button').click(function() {
            $.ajax({
                url: "delete_another_subcategory/" + category_id,
                success: function(data) {
                    setTimeout(function() {
                        $('#confirmModal').modal('hide');
                        toastr.success('Data Deleted Successfully');
                    }, 1000);
                    location.reload();
                    toastr.success('Data Deleted Successfully');
                }
            });
        });
    </script>

<script>
    $(document).ready(function () {
    $('#category_id').on('change', function () {
                var idState = this.value;
                $("#brand").html('');
                $.ajax({
                    url: "{{url('api/fetch-cities')}}",
                    type: "POST",
                    data: {
                        category_id: idState,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        console.log(res),
                        $('#brand').html('<option value="">Select Brand</option>');
                        $.each(res.brands, function (key, value) {
                            $("#brand").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                    }
                });
            });
        });
</script>
</body>

</html>