@extends('master')
@section('content')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

@if(session('Success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('Success') }}",
        });
    </script>
@endif

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="row justify-content-center"></div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h4>Add Product</h4>
                </div>
                <div class="card-body">
                    <form action="/pro_submit" method="POST" enctype='multipart/form-data'>
                        @csrf
                        <div class="form-group">
                            <label for="pro_name">Product Name</label>
                            <input type="text" name="pro_name" class="form-control" placeholder="Enter your Name :" required>
                        </div>
                        <div class="form-group">
                            <label for="pro_price">Product Price</label>
                            <input type="text" name="pro_price" class="form-control" placeholder="Enter Product Price :" required>
                        </div>
                        <div class="form-group">
                            <label for="pro_img">Product Image</label>
                            <input type="file" name="pro_img" class="form-control-file" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
