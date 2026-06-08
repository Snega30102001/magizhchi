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
                        <h1 class="h3 mb-0 text-gray-800">Add Product</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                    <div class="col-lg-2 mt-3 mt-lg-0">
                        </div>
                        <div class="col-lg-8">
                        <form method="POST" action="{{route('store_product')}}" enctype="multipart/form-data">
                          @csrf
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">SKU</label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="sku" id="sku"  required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Product Name</label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="name" id="name"  required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Product Description</label>
                                <div class="col-sm-6">
                                <textarea id="descriptions" class="form-control" name="descriptions[]" rows="4" required></textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label"></label>
                                <div class="col-sm-6">
                                    <div id="textareas-container"></div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label"></label>
                                <div class="col-sm-6">
                                <button type="button" class="btn btn-success btn-sm add-textarea">+ Add Description</button>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">MRP Price</label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="full_price" id="full_price"  required>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Sales Price</label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="regular_price" id="regular_price"  required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Discount % </label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="discount" id="discount"  required>
                                </div>
                            </div>
                            <!-- <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Sizes</label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="sizes" id="sizes"  >
                                </div>
                            </div> -->
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Variation</label>
                            </div>
                            
                            <div id="textareas-containerss"></div>

                            <div class="row m-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label"></label>
                                <div class="col-sm-6">
                                <button type="button" class="btn btn-success add-textareass">+ Add Variation</button>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Quantity</label>
                                <div class="col-sm-6">
                                <input type="number" class="form-control" name="quantity" id="quantity" value=""  required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Stock</label>
                                <div class="col-sm-6">
                                <select name="stock_status" class="text_series bg-white form-control" required>
                                    <option selected disabled value="">Choose...</option>
                                    <option value="instock">InStock</option>
                                    <option value="outofstock">Out of Stock</option>
                                </select> 
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Top Trends</label>
                                <div class="col-sm-6">
                                <select name="top_trend" class="text_series bg-white form-control" required>
                                    <option selected disabled value="">Choose...</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select> 
                                </div>
                            </div>
                           
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Product Image</label>
                                <div class="col-sm-6">
                                <input type="file" class="form-control" name="image[]" id="image" multiple required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Product Category</label>
                                <div class="col-sm-6">
                                <select name="category_id" id="category_id" class="form-control text_series bg-white" required>
                                    <option selected disabled value="">Choose...</option>
                                    @foreach ($categories as $category)
                                      <option for=categories value="{{ $category->id }}">{{ $category->name }}</option>           
                                    @endforeach
                                </select>                               
                            </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label"> SubCategory</label>
                                <div class="col-sm-6">
                                    <select class="form-control" id="brand" name="brand" required>
                                        <option selected disabled value="">Choose...</option>
                                    </select>  
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Product SubCategory</label>
                                <div class="col-sm-6">
                                    <select class="form-control" id="another_subcategory" name="another_subcategory" required>
                                        <option selected disabled value="">Choose...</option>
                                    </select>  
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Weight</label>
                                <div class="col-sm-3">
                                <input type="text" class="form-control" name="weight" id="weight"  required>
                                </div>
                                <div class="col-sm-3">
                                    <select name="weight_value" class="text_color bg-white form-control">
                                        <option value="kg">KG</option>
                                    </select> 
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-4 col-form-label">Additional Information :</label>
                                <div class="col-sm-6">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-1 col-form-label"></label>
                                <div class="col-sm-5">
                                <input type="text" class="form-control" name="field" id="field" required>
                                </div>
                                <div class="col-sm-4">
                                <input type="text" class="form-control" name="field1" id="field1" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-1 col-form-label"></label>
                                <div class="col-sm-5">
                                <input type="text" class="form-control" name="field2" id="field2" >
                                </div>
                                <div class="col-sm-4">
                                <input type="text" class="form-control" name="field3" id="field3" >
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputEmail" class="col-sm-1 col-form-label"></label>
                                <div class="col-sm-5">
                                <input type="text" class="form-control" name="field4" id="field4" >
                                </div>
                                
                            </div>
                            
                            <div class="row">
                                <div class="col-sm-6 offset-sm-2">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                            </form>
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
<script>
    $(document).ready(function() {
        // Function to update regular price based on full price and discount
        function updateRegularPrice() {
            var fullPrice = parseFloat($('#full_price').val()) || 0;
            var regularPrice = parseFloat($('#regular_price').val()) || 0;

            var discount = ((fullPrice - regularPrice) / fullPrice) * 100;
            discount = Math.floor(discount); // rounding down to the nearest integer

            $('#discount').val(discount); // Set discount value without decimal places
        }

        $('#full_price, #regular_price').on('input', function() {
            updateRegularPrice();
        });

        $('#discount').on('input', function() {
            var fullPrice = parseFloat($('#full_price').val()) || 0;
            var discount = parseFloat($('#discount').val()) || 0;

            var regularPrice = fullPrice * (1 - discount / 100);
            regularPrice = Math.round(regularPrice * 100) / 100; // rounding to two decimal places

            $('#regular_price').val(regularPrice.toFixed(2)); // Round regular price value to two decimal places
        });

        updateRegularPrice(); // Initialize discount percentage
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
<script>
    $(document).ready(function () {
        $('#brand').on('change', function () {
            var idState = $(this).val(); // Simplified way to get selected value
            $("#another_subcategory").html('');
            $.ajax({
                url: "{{url('api/fetch-data')}}",
                type: "POST",
                data: {
                    brand: idState,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (res) {
                    console.log(res);
                    $('#another_subcategory').html('<option value="">Choose...</option>');
                    $.each(res.another_subcategory, function (key, value) {
                        $("#another_subcategory").append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                    // Set required attribute based on whether options are available or not
                    if (res.another_subcategory.length === 0) {
                        $('#another_subcategory').removeAttr('required');
                    } else {
                        $('#another_subcategory').attr('required', 'required');
                    }
                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText); // Log any errors for debugging
                }
            });
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const addButtonDescriptions = document.querySelector('.add-textarea');
    const textAreasContainerDescriptions = document.getElementById('textareas-container');

    addButtonDescriptions.addEventListener('click', function (e) {
        e.preventDefault();
        const newTextArea = document.createElement('div');
        newTextArea.classList.add('row', 'textarea-group');
        newTextArea.style.paddingTop = '10px';

        const textareaCol = document.createElement('div');
        textareaCol.classList.add('col-10', 'col-md-11'); 

        const textarea = document.createElement('textarea');
        textarea.classList.add('form-control'); 
        textarea.setAttribute('name', 'descriptions[]');
        textarea.setAttribute('required', ''); // Add required attribute

        const removeButtonCol = document.createElement('div');
        removeButtonCol.classList.add('col-1', 'col-md-1'); 

        const removeButton = document.createElement('button');
        removeButton.innerText = 'X';
        removeButton.setAttribute('type', 'button');
        removeButton.classList.add('btn', 'btn-danger', 'remove-textarea');

        removeButton.addEventListener('click', function (e) {
            e.preventDefault();
            newTextArea.remove();
        });

        textareaCol.appendChild(textarea);
        newTextArea.appendChild(textareaCol);

        removeButtonCol.appendChild(removeButton);
        newTextArea.appendChild(removeButtonCol);

        textAreasContainerDescriptions.appendChild(newTextArea);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const addButtonSizes = document.querySelector('.add-textareass');
    const textAreasContainerSizes = document.getElementById('textareas-containerss');
    const totalbalance = document.getElementById('quantity');
    let totalQuantity = 0;

    function recalculateTotalQuantity() {
        totalQuantity = 0;
        const quantityInputs = document.querySelectorAll('.size_quantity');
        quantityInputs.forEach(input => {
            totalQuantity += parseFloat(input.value) || 0;
        });
        totalbalance.value = totalQuantity.toFixed(2);
    }

    textAreasContainerSizes.addEventListener('click', function (event) {
        if (event.target && event.target.classList.contains('remove-input')) {
            const textareaGroup = event.target.closest('.input-group');
            if (textareaGroup) {
                textareaGroup.remove();
                recalculateTotalQuantity();
            }
        }
    });

    textAreasContainerSizes.addEventListener('input', function (event) {
        if (event.target && event.target.classList.contains('size_quantity')) {
            recalculateTotalQuantity();
        }
    });

    addButtonSizes.addEventListener('click', function (e) {
        e.preventDefault(); // Prevent the default form submission behavior

        const newInputField = document.createElement('div');
        newInputField.classList.add('row', 'input-group');
        newInputField.style.paddingTop = '10px';

        const inputCol = document.createElement('div');
        inputCol.classList.add('col-5');

        const input = document.createElement('input');
        input.setAttribute('type', 'text');
        input.setAttribute('class', 'form-control');
        input.setAttribute('name', 'sizes[]');
        input.setAttribute('placeholder', 'Enter Sizes');
        input.setAttribute('required', ''); // Add required attribute

        inputCol.appendChild(input);
        newInputField.appendChild(inputCol);

        const quantityCol = document.createElement('div');
        quantityCol.classList.add('col-5');

        const quantityInput = document.createElement('input');
        quantityInput.setAttribute('type', 'text');
        quantityInput.setAttribute('class', 'form-control size_quantity');
        quantityInput.setAttribute('name', 'size_quantity[]');
        quantityInput.setAttribute('placeholder', 'Enter Quantity');
        quantityInput.setAttribute('required', ''); // Add required attribute

        quantityCol.appendChild(quantityInput);
        newInputField.appendChild(quantityCol);

        const removeButtonCol = document.createElement('div');
        removeButtonCol.classList.add('col-1');

        const removeButton = document.createElement('button');
        removeButton.innerText = 'X';
        removeButton.setAttribute('type', 'button');
        removeButton.classList.add('btn', 'btn-danger', 'remove-input');

        removeButtonCol.appendChild(removeButton);
        newInputField.appendChild(removeButtonCol);

        textAreasContainerSizes.appendChild(newInputField);

        // Attach input event listener to the new quantity input
        quantityInput.addEventListener('input', recalculateTotalQuantity);
    });
});
</script>
</body>

</html>