@extends('master')
@section('content')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('Success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('Success') }}",
        });
    </script>
@endif


@if(session('Fail'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'warning!',
            text: "{{ session('Fail') }}",
        });
    </script>
@endif

<div class="main-banner-2">

	</div>
<div class="breadcrumb-agile bg-light py-2">
		<ol class="breadcrumb bg-light m-0">
			<li class="breadcrumb-item">
				<a href="index.html">Home</a>
			</li>
			<li class="breadcrumb-item active" aria-current="page">Login Page</li>
		</ol>
	</div>
<div class="login-contect py-5">
		<div class="container py-xl-5 py-3">
			<div class="login-body">
				<div class="login p-4 mx-auto">
					<h5 class="text-center mb-4">Login Now</h5>
					<form method = "POST" action="/lgadmin">

@csrf
						<div class="form-group">
							<label>Your Email</label>
							<input type="text" class="form-control" name="user_email" placeholder="" required="">
						</div>
						<div class="form-group">
							<label class="mb-2">Password</label>
							<input type="password" class="form-control" name="password" placeholder="" required="">
						</div>
						<button type="submit" class="btn submit mb-4">Login</button>
						<p class="forgot-w3ls text-center mb-3">
							<a href="/forgotpassword" class="text-da">Forgot your password?</a>
						</p>
						<p class="account-w3ls text-center text-da">
							Don't have an account?
							<a href="/register">Create one now</a>
						</p>
					</form>
				</div>
			</div>
		</div>
	</div>


@stop